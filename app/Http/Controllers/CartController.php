<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    /**
     * Display cart page
     */
    public function index()
    {
        $carts = Cart::with('product')->latest()->get();
        return view('public.cart', compact('carts'));
    }

    /**
     * Add product to cart
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        // Check stock availability
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        // Check if product already in cart
        $existingCart = Cart::where('product_id', $request->product_id)->first();

        if ($existingCart) {
            // Update quantity
            $newQuantity = $existingCart->quantity + $request->quantity;
            
            if ($product->stock < $newQuantity) {
                return back()->with('error', 'Stok tidak mencukupi untuk menambah quantity');
            }

            $existingCart->update([
                'quantity' => $newQuantity,
                'subtotal' => $newQuantity * $product->price
            ]);
        } else {
            // Add new cart item
            Cart::create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'subtotal' => $request->quantity * $product->price
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = $cart->product;

        // Check stock
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        $cart->update([
            'quantity' => $request->quantity,
            'subtotal' => $request->quantity * $cart->price
        ]);

        return back()->with('success', 'Keranjang berhasil diupdate');
    }

    /**
     * Remove item from cart
     */
    public function remove(Cart $cart)
    {
        $cart->delete();
        return back()->with('success', 'Item berhasil dihapus dari keranjang');
    }

    /**
     * Clear entire cart
     */
    public function clear()
    {
        Cart::truncate();
        return back()->with('success', 'Keranjang berhasil dikosongkan');
    }

    /**
     * Show checkout/summary page
     */
    public function summary()
    {
        $carts = Cart::with('product')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong');
        }

        // Calculate totals
        $subtotal = $carts->sum('subtotal');
        $totalQuantity = $carts->sum('quantity');
        
        // Apply discount if quantity >= 5
        $discount = 0;
        $discountPercentage = 0;
        if ($totalQuantity >= 5) {
            $discountPercentage = 5;
            $discount = $subtotal * 0.05;
        }
        
        $totalAmount = $subtotal - $discount;

        return view('public.summary', compact('carts', 'subtotal', 'discount', 'discountPercentage', 'totalAmount'));
    }

    /**
     * ✅ FIXED: Process checkout with proper variable naming
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'order_type' => 'required|in:offline,online',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:500'
        ]);

        $maxRetries = 5;
        $retryAttempt = 0; // ✅ GANTI NAMA: was $attempt, now $retryAttempt

        while ($retryAttempt < $maxRetries) {
            DB::beginTransaction();
            try {
                $carts = Cart::with('product')->lockForUpdate()->get();

                if ($carts->isEmpty()) {
                    DB::rollback();
                    return back()->with('error', 'Keranjang kosong');
                }

                // ✅ Generate unique order code
                $orderCode = null;
                $maxAttempts = 10; // ✅ Increase to 10 attempts
                
                for ($i = 0; $i < $maxAttempts; $i++) { // ✅ GANTI NAMA: use $i instead of $attempt
                    $microtime = str_replace('.', '', microtime(true));
                    $random = strtoupper(Str::random(4)); // ✅ 4 chars for more uniqueness
                    $tempCode = "ORD-{$microtime}-{$random}";
                    
                    $exists = DB::table('orders')
                        ->where('order_code', $tempCode)
                        ->exists();
                    
                    if (!$exists) {
                        $orderCode = $tempCode;
                        break;
                    }
                    
                    usleep(50000); // 50ms wait
                }
                
                // Fallback if still no code
                if (!$orderCode) {
                    $orderCode = 'ORD-' . uniqid() . '-' . strtoupper(Str::random(6));
                }

                // Create orders for each cart item
                foreach ($carts as $cart) {
                    $product = $cart->product;

                    // Final stock check
                    if ($product->stock < $cart->quantity) {
                        throw new \Exception("Stok {$product->name} tidak mencukupi");
                    }

                    // Create order
                    Order::create([
                        'order_code' => $orderCode,
                        'order_type' => $request->order_type,
                        'customer_name' => $request->customer_name,
                        'customer_phone' => $request->customer_phone,
                        'customer_email' => $request->customer_email,
                        'customer_address' => $request->customer_address,
                        'product_id' => $cart->product_id,
                        'quantity' => $cart->quantity,
                        'price' => $cart->price,
                        'total_amount' => $cart->subtotal,
                        'status' => 'pending',
                        'notes' => $request->notes,
                    ]);

                    // ✅ Reduce product stock
                    $product->decrement('stock', $cart->quantity);
                }

                // Clear cart after successful checkout
                Cart::truncate();

                DB::commit();

                return redirect()->route('checkout.success', ['orderCode' => $orderCode])
                    ->with('success', "Pesanan berhasil dibuat dengan kode: {$orderCode}");

            } catch (\Illuminate\Database\QueryException $e) {
                DB::rollback();
                
                // Check if it's a duplicate entry error
                if (in_array($e->getCode(), ['23000', 23000, '1062', 1062]) || 
                    strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    
                    $retryAttempt++; // ✅ FIXED: increment the retry counter
                    
                    // Wait before retry (exponential backoff)
                    usleep(100000 * $retryAttempt); // 100ms, 200ms, 300ms, etc.
                    
                    if ($retryAttempt < $maxRetries) {
                        continue; // Retry
                    }
                    
                    // If max retries reached
                    return back()
                        ->withInput()
                        ->with('error', 'Gagal membuat pesanan setelah ' . $maxRetries . ' percobaan. Silakan coba lagi.');
                }
                
                // For other database errors
                return back()
                    ->withInput()
                    ->with('error', 'Terjadi kesalahan database: ' . $e->getMessage());
                    
            } catch (\Exception $e) {
                DB::rollback();
                
                return back()
                    ->withInput()
                    ->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
            }
        }

        // If we've exhausted all retries
        return back()
            ->withInput()
            ->with('error', 'Gagal membuat pesanan setelah beberapa percobaan. Silakan coba lagi nanti.');
    }

    /**
     * Show checkout success page
     */
    public function success($orderCode)
    {
        $orders = Order::with('product')
            ->where('order_code', $orderCode)
            ->get();

        if ($orders->isEmpty()) {
            return redirect()->route('home')
                ->with('error', 'Order tidak ditemukan');
        }

        // Calculate totals
        $subtotal = $orders->sum('total_amount');
        $totalQuantity = $orders->sum('quantity');
        
        $discount = 0;
        $discountPercentage = 0;
        if ($totalQuantity >= 5) {
            $discountPercentage = 5;
            $discount = $subtotal * 0.05;
        }
        
        $totalAmount = $subtotal - $discount;

        return view('public.success', compact('orders', 'orderCode', 'subtotal', 'discount', 'discountPercentage', 'totalAmount'));
    }
}