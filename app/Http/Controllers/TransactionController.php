<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    /**
     * ✅ Helper: Generate unique transaction code
     */
    private function generateUniqueTransactionCode()
    {
        do {
            // Format: TRX-YYYYMMDD-XXXXXX (random 6 characters)
            $code = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Transaction::where('transaction_code', $code)->exists());
        
        return $code;
    }

    /**
     * ✅ UPDATED: Display all transactions with role-based access
     */
    public function index()
    {
        $user = auth()->user();
        
        // ✅ Query builder dengan role-based access (sama seperti history)
        $query = Transaction::with(['user', 'details.product']);
        
        // ✅ ROLE-BASED ACCESS: Operator hanya lihat transaksi sendiri
        if ($user->role === 'operator') {
            $query->where('user_id', $user->id);
        }
        
        // ✅ Order by latest
        $query->latest();
        
        $transactions = $query->paginate(10);
        
        return view('transactions.index', compact('transactions'));
    }

    /**
     * ✅ Method untuk menampilkan halaman pilih barang (single product)
     */
    public function create(Request $request)
    {
        // Cek apakah ada product_id dari query string
        if ($request->has('product_id')) {
            $product = Product::findOrFail($request->product_id);
            return view('transactions.create', compact('product'));
        }
        
        // Jika tidak ada product_id, redirect atau tampilkan error
        return redirect()->route('dashboard')->with('error', 'Pilih produk terlebih dahulu');
    }

    /**
     * ✅ Method untuk menyimpan transaksi (single product) - FIXED UNIQUE CODE
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'total_price' => 'required|numeric|min:0'
        ]);

        DB::beginTransaction();
        try {
            $product = Product::findOrFail($request->product_id);
            
            // Cek stok
            if ($product->stock < $request->quantity) {
                throw new \Exception("Stok {$product->name} tidak mencukupi! Stok tersedia: {$product->stock}");
            }

            // ✅ Generate UNIQUE transaction code
            $transactionCode = $this->generateUniqueTransactionCode();
            $totalAmount = $request->total_price;

            // Buat transaksi
            $transaction = Transaction::create([
                'transaction_code' => $transactionCode,
                'user_id' => auth()->id(),
                'total_amount' => $totalAmount,
                'paid_amount' => $totalAmount,
                'change_amount' => 0,
                'discount_percent' => 0,
                'discount_amount' => 0,
            ]);

            // Buat detail transaksi
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
                'subtotal' => $totalAmount
            ]);

            // Kurangi stok
            $product->decrement('stock', $request->quantity);

            DB::commit();

            return redirect()->route('transactions.show', $transaction->id)
                ->with('success', 'Transaksi berhasil!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * ✅ Method untuk menampilkan detail transaksi
     */
    public function show(Transaction $transaction)
    {
        $user = auth()->user();
        
        // ✅ AUTHORIZATION CHECK: Operator hanya bisa lihat transaksi sendiri
        if ($user->role === 'operator' && $transaction->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat transaksi ini.');
        }
        
        $transaction->load('details.product', 'user');
        return view('transactions.show', compact('transaction'));
    }

    /**
     * ✅ Method untuk transaksi multiple products - FIXED UNIQUE CODE
     */
    public function storeMultiple(Request $request)
    {
        $request->validate([
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'paid_amount' => 'required|numeric|min:0'
        ]);

        DB::beginTransaction();
        try {
            $totalAmount = 0;
            
            // ✅ Generate UNIQUE transaction code
            $transactionCode = $this->generateUniqueTransactionCode();

            // Hitung total
            foreach ($request->products as $item) {
                $product = Product::find($item['id']);
                $subtotal = $product->price * $item['quantity'];
                $totalAmount += $subtotal;
            }

            // Buat transaksi
            $transaction = Transaction::create([
                'transaction_code' => $transactionCode,
                'user_id' => auth()->id(),
                'total_amount' => $totalAmount,
                'paid_amount' => $request->paid_amount,
                'change_amount' => $request->paid_amount - $totalAmount,
                'discount_percent' => 0,
                'discount_amount' => 0,
            ]);

            // Buat detail transaksi dan kurangi stok
            foreach ($request->products as $item) {
                $product = Product::find($item['id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok {$product->name} tidak mencukupi!");
                }

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $item['quantity']
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();

            return redirect()->route('transactions.show', $transaction->id)
                ->with('success', 'Transaksi berhasil!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * ✅ Method untuk menampilkan halaman summary/total barang
     * Support GET dan POST method
     */
    public function summary(Request $request)
    {
        // ✅ Cek apakah user authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }
        
        // Handle GET request (dari URL langsung atau refresh page)
        if ($request->isMethod('get')) {
            $cartData = session('cart_items', []);
            
            if (empty($cartData)) {
                return redirect()->route('dashboard')->with('error', 'Keranjang belanja kosong!');
            }
        } 
        // Handle POST request (dari form submit)
        else {
            $cartData = json_decode($request->cart_data, true);
            
            if (empty($cartData)) {
                return redirect()->route('dashboard')->with('error', 'Keranjang belanja kosong!');
            }
            
            // Simpan ke session untuk bisa diakses via GET (refresh page)
            session(['cart_items' => $cartData]);
        }

        $totalAmount = 0;
        $totalQuantity = 0;
        
        // ✅ Decode HTML entities untuk setiap item
        foreach ($cartData as &$item) {
            $item['name'] = html_entity_decode($item['name'], ENT_QUOTES, 'UTF-8');
            $totalAmount += $item['price'] * $item['quantity'];
            $totalQuantity += $item['quantity'];
        }

        // ✅ Hitung diskon berdasarkan total quantity
        $discountPercent = 0;
        if ($totalQuantity >= 50) {
            $discountPercent = 20;
        } elseif ($totalQuantity >= 20) {
            $discountPercent = 15;
        } elseif ($totalQuantity >= 10) {
            $discountPercent = 10;
        } elseif ($totalQuantity >= 5) {
            $discountPercent = 5;
        }

        $discountAmount = ($totalAmount * $discountPercent) / 100;
        $finalTotal = $totalAmount - $discountAmount;

        return view('transactions.summary', [
            'cartItems' => $cartData,
            'totalAmount' => $totalAmount,
            'totalQuantity' => $totalQuantity,
            'discountPercent' => $discountPercent,
            'discountAmount' => $discountAmount,
            'finalTotal' => $finalTotal
        ]);
    }

    /**
     * ✅ Method untuk menyimpan dari cart - DENGAN WALLET DEDUCTION + DISCOUNT - FIXED UNIQUE CODE
     */
    public function storeCart(Request $request)
    {
        try {
            $cartData = json_decode($request->cart_data, true);
            
            // Validasi cart data
            if (empty($cartData)) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Keranjang belanja kosong!'
                    ], 400);
                }
                return back()->with('error', 'Keranjang belanja kosong!');
            }
            
            DB::beginTransaction();
            try {
                // ✅ Generate UNIQUE transaction code
                $transactionCode = $this->generateUniqueTransactionCode();
                
                // ✅ Ambil data diskon dari form
                $discountPercent = $request->discount_percent ?? 0;
                $discountAmount = $request->discount_amount ?? 0;
                $finalTotal = $request->final_total;
                $totalAmount = 0;
                
                // ✅ Decode HTML entities dan hitung total sebelum diskon
                foreach ($cartData as &$item) {
                    $item['name'] = html_entity_decode($item['name'], ENT_QUOTES, 'UTF-8');
                    $totalAmount += $item['price'] * $item['quantity'];
                }
                
                // ✅ CEK SALDO USER - gunakan finalTotal (setelah diskon)
                $user = auth()->user();
                if ($user->wallet_balance < $finalTotal) {
                    DB::rollback();
                    
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Saldo tidak mencukupi! Saldo Anda: Rp ' . number_format($user->wallet_balance, 0, ',', '.') . 
                                        ' | Total Belanja: Rp ' . number_format($finalTotal, 0, ',', '.')
                        ], 400);
                    }
                    
                    return back()->with('error', 'Saldo tidak mencukupi! Saldo Anda: Rp ' . number_format($user->wallet_balance, 0, ',', '.'));
                }
                
                // ✅ Buat transaksi dengan data diskon
                $transaction = Transaction::create([
                    'transaction_code' => $transactionCode,
                    'user_id' => auth()->id(),
                    'total_amount' => $finalTotal,
                    'paid_amount' => $finalTotal,
                    'change_amount' => 0,
                    'discount_percent' => $discountPercent,
                    'discount_amount' => $discountAmount,
                ]);
                
                // ✅ Simpan detail transaksi dan update stok
                foreach ($cartData as $item) {
                    $product = Product::find($item['id']);
                    
                    if (!$product) {
                        throw new \Exception("Produk {$item['name']} tidak ditemukan!");
                    }
                    
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stok {$product->name} tidak mencukupi! Stok tersedia: {$product->stock}");
                    }
                    
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $product->id,
                        'quantity' => $item['quantity'],
                        'price' => $product->price,
                        'subtotal' => $product->price * $item['quantity']
                    ]);
                    
                    $product->decrement('stock', $item['quantity']);
                }
                
                // ✅ KURANGI SALDO USER
                $previousBalance = $user->wallet_balance;
                $user->wallet_balance -= $finalTotal;
                $user->save();
                
                // ✅ Hapus session cart
                session()->forget('cart_items');
                
                DB::commit();
                
                // ✅ Response untuk AJAX request
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Transaksi berhasil! Saldo berkurang Rp ' . number_format($finalTotal, 0, ',', '.'),
                        'transaction_id' => $transaction->id,
                        'transaction_code' => $transaction->transaction_code,
                        'total_amount' => $transaction->total_amount,
                        'previous_balance' => $previousBalance,
                        'deducted_amount' => $finalTotal,
                        'remaining_balance' => $user->wallet_balance,
                        'discount_amount' => $discountAmount,
                        'redirect_url' => route('dashboard')
                    ]);
                }
                
                // ✅ Response untuk form biasa
                return redirect()->route('dashboard')
                    ->with('success', 'Transaksi berhasil! Saldo berkurang Rp ' . number_format($finalTotal, 0, ',', '.'));
                
            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }
            
        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Transaction error: ' . $e->getMessage());
            
            // ✅ Response error untuk AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
            
            // ✅ Response error untuk form biasa
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * ✅ Method untuk menampilkan halaman konfirmasi
     */
    public function confirmation()
    {
        return view('transactions.confirmation');
    }

    /**
     * ✅ Method untuk menampilkan riwayat transaksi dengan ROLE-BASED ACCESS + FILTER
     */
    public function history(Request $request)
    {
        $user = auth()->user();
        
        // ✅ Query builder for transactions (SAMA seperti index, tapi dengan filter tambahan)
        $query = Transaction::with(['user', 'details.product']);
        
        // ✅ ROLE-BASED ACCESS CONTROL
        if ($user->role === 'operator') {
            // Operator hanya bisa melihat transaksi miliknya sendiri
            $query->where('user_id', $user->id);
        } 
        elseif (in_array($user->role, ['admin', 'super_admin'])) {
            // Admin & Super Admin bisa melihat semua transaksi
            
            // Filter by User ID (if provided and not empty)
            if ($request->filled('user_id') && $request->user_id !== '') {
                $query->where('user_id', $request->user_id);
            }
            
            // Filter by Period (if provided and not empty)
            if ($request->filled('period') && $request->period !== '') {
                switch ($request->period) {
                    case 'today':
                        $query->whereDate('created_at', today());
                        break;
                    case 'week':
                        $query->whereBetween('created_at', [
                            now()->startOfWeek(),
                            now()->endOfWeek()
                        ]);
                        break;
                    case 'month':
                        $query->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year);
                        break;
                    case 'year':
                        $query->whereYear('created_at', now()->year);
                        break;
                }
            }
        }
        
        // ✅ Order by latest first
        $query->orderBy('created_at', 'desc');
        
        // ✅ Paginate results
        $transactions = $query->paginate(10)->appends($request->all());
        
        // ✅ Get all users for filter dropdown (only for admin & super_admin)
        $users = [];
        if (in_array($user->role, ['admin', 'super_admin'])) {
            $users = User::orderBy('name')->get();
        }
        
        return view('transactions.history', compact('transactions', 'users'));
    }

    /**
     * ✅ Method untuk print struk transaksi
     */
    public function printReceipt(Transaction $transaction)
    {
        $user = auth()->user();
        
        // ✅ AUTHORIZATION CHECK: Operator hanya bisa print transaksi sendiri
        if ($user->role === 'operator' && $transaction->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk print transaksi ini.');
        }
        
        $transaction->load('details.product', 'user');
        return view('transactions.receipt', compact('transaction'));
    }

    /**
     * ✅ Method untuk menghapus transaksi dengan ROLE-BASED ACCESS
     */
    public function destroy(Transaction $transaction)
    {
        $user = auth()->user();
        
        // ✅ AUTHORIZATION CHECK: Hanya Admin & Super Admin yang bisa hapus
        if (!in_array($user->role, ['admin', 'super_admin'])) {
            return redirect()
                ->route('transactions.history')
                ->with('error', 'Anda tidak memiliki akses untuk menghapus transaksi.');
        }

        DB::beginTransaction();
        try {
            // ✅ Optional: Log the deletion for audit trail
            \Log::info('Transaction deleted', [
                'transaction_id' => $transaction->id,
                'transaction_code' => $transaction->transaction_code,
                'deleted_by' => $user->name,
                'deleted_by_role' => $user->role,
                'original_user' => $transaction->user->name,
                'total_amount' => $transaction->total_amount,
            ]);
            
            // Hapus detail transaksi terlebih dahulu
            $transaction->details()->delete();
            
            // Hapus transaksi
            $transaction->delete();
            
            DB::commit();
            
            return redirect()->route('transactions.history')
                ->with('success', 'Transaksi berhasil dihapus!');
                
        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->route('transactions.history')
                ->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }
}