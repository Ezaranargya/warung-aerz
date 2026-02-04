<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class PublicController extends Controller
{
    /**
     * Display landing page with categories and featured products for carousel
     */
    public function index()
    {
        // Get all categories with product count
        $categories = Category::withCount('products')->get();
        
        // Get featured products from each category (2 products per category for carousel)
        $featuredProducts = collect();
        
        foreach ($categories as $category) {
            $categoryProducts = Product::where('category_id', $category->id)
                ->where('stock', '>', 0) // Only show products in stock
                ->orderBy('created_at', 'desc')
                ->take(2) // Take 2 products per category
                ->get();
            
            $featuredProducts = $featuredProducts->merge($categoryProducts);
        }
        
        // Shuffle the products so they appear in random order in carousel
        $featuredProducts = $featuredProducts->shuffle();
        
        return view('public.landing', compact('categories', 'featuredProducts'));
    }

    /**
     * ✅ Halaman cart untuk guest (tanpa login)
     */
    public function cart(Request $request)
    {
        // Cek apakah ada product_id
        if (!$request->has('product_id')) {
            return redirect()->route('public.home')->with('error', 'Pilih produk terlebih dahulu');
        }

        $product = Product::findOrFail($request->product_id);
        $quantity = $request->quantity ?? 1;
        
        return view('public.cart', compact('product', 'quantity'));
    }

    /**
     * ✅ Halaman summary untuk guest (total barang) - DENGAN DISKON 5% untuk ≥5 items
     * Support GET dan POST method
     */
    public function cartSummary(Request $request)
    {
        // Handle GET request (dari URL langsung atau refresh page)
        if ($request->isMethod('get')) {
            $cartData = session('cart_items', []);
            
            if (empty($cartData)) {
                return redirect()->route('public.home')->with('error', 'Keranjang belanja kosong!');
            }
        } 
        // Handle POST request (dari form submit)
        else {
            $cartData = json_decode($request->cart_data, true);
            
            if (empty($cartData)) {
                return redirect()->route('public.home')->with('error', 'Keranjang belanja kosong!');
            }
            
            // Simpan ke session untuk bisa diakses via GET (refresh page)
            session(['cart_items' => $cartData]);
        }

        $subtotal = 0;
        $totalQuantity = 0;
        
        foreach ($cartData as &$item) {
            $item['name'] = html_entity_decode($item['name'], ENT_QUOTES, 'UTF-8');
            $subtotal += $item['price'] * $item['quantity'];
            $totalQuantity += $item['quantity'];
        }

        // ✅ HITUNG DISKON 5% jika total item >= 5
        $discount = 0;
        $discountPercentage = 0;
        
        if ($totalQuantity >= 5) {
            $discountPercentage = 5;
            $discount = $subtotal * 0.05; // 5% dari subtotal
        }

        // ✅ TOTAL PEMBAYARAN setelah diskon
        $totalAmount = $subtotal - $discount;

        return view('public.cart-summary', [
            'cartItems' => $cartData,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'discountPercentage' => $discountPercentage,
            'totalAmount' => $totalAmount,
            'totalQuantity' => $totalQuantity,
        ]);
    }

    /**
     * ✅ Store order (customer creates order - TANPA LOGIN)
     * MENGURANGI STOK PRODUK
     */
    public function storeOrder(Request $request)
    {
        $orderType = $request->input('order_type', 'offline');
        
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => $orderType === 'online' ? 'required|string|max:20' : 'nullable|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => $orderType === 'online' ? 'required|string' : 'nullable|string',
            'notes' => 'nullable|string|max:500',
            'cart_data' => 'required|json',
        ]);

        $cartItems = json_decode($validated['cart_data'], true);
        $orderCode = 'ORD-' . strtoupper(Str::random(8));

        DB::beginTransaction();
        try {
            // ✅ HITUNG DISKON (jika ada)
            $subtotal = 0;
            $totalQuantity = 0;
            
            foreach ($cartItems as $item) {
                $subtotal += $item['price'] * $item['quantity'];
                $totalQuantity += $item['quantity'];
            }
            
            $discount = 0;
            if ($totalQuantity >= 5) {
                $discount = $subtotal * 0.05; // 5% discount
            }
            
            $finalTotal = $subtotal - $discount;

            foreach ($cartItems as $item) {
                // ✅ CEK STOK TERLEBIH DAHULU
                $product = Product::find($item['id']);
                
                if (!$product) {
                    throw new \Exception("Produk dengan ID {$item['id']} tidak ditemukan");
                }
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi. Stok tersedia: {$product->stock}");
                }
                
                // ✅ KURANGI STOK PRODUK
                $product->decrement('stock', $item['quantity']);
                
                // Create order
                Order::create([
                    'order_code' => $orderCode,
                    'order_type' => $orderType,
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'] ?? null,
                    'customer_email' => $validated['customer_email'] ?? null,
                    'customer_address' => $validated['customer_address'] ?? null,
                    'product_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total_amount' => $item['price'] * $item['quantity'],
                    'status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                    'rejection_reason' => null,
                ]);
            }

            DB::commit();
            
            // ✅ CLEAR SESSION CART
            session()->forget('cart_items');
            
            // ✅ Return JSON response untuk AJAX
            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil dibuat!',
                'order_code' => $orderCode
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pesanan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ Check order status
     */
    public function orderStatus($orderCode)
    {
        $orders = Order::with('product')
            ->where('order_code', $orderCode)
            ->get();

        if ($orders->isEmpty()) {
            abort(404, 'Order tidak ditemukan');
        }

        $totalAmount = $orders->sum('total_amount');
        $status = $orders->first()->status;

        return view('public.order-status', compact('orders', 'orderCode', 'totalAmount', 'status'));
    }
}