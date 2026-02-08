<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * ✅ Helper: Generate unique order code
     */
    private function generateUniqueOrderCode()
    {
        do {
            $code = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_code', $code)->exists());
        
        return $code;
    }

    /**
     * ✅ Helper: Generate unique transaction code
     */
    private function generateUniqueTransactionCode()
    {
        do {
            $code = 'TRX-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Transaction::where('transaction_code', $code)->exists());
        
        return $code;
    }

    /**
     * Display all orders with filters
     */
    public function index(Request $request)
    {
        $query = Order::with('product');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by order type
        if ($request->filled('order_type')) {
            $query->where('order_type', $request->order_type);
        }

        // Search by order code, name, or phone
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(15);

        return view('orders.index', compact('orders'));
    }

    /**
     * ✅✅ FIXED: Display order details
     */
    public function show($orderCode)
    {
        $orders = Order::with(['product.category', 'approver'])
            ->where('order_code', $orderCode)
            ->get();

        if ($orders->isEmpty()) {
            abort(404, 'Order tidak ditemukan');
        }

        // ✅ PERBAIKAN: Ambil order pertama untuk info umum
        $firstOrder = $orders->first();

        // ✅ Hitung total dan diskon
        $subtotal = $orders->sum('total_amount');
        $totalQuantity = $orders->sum('quantity');
        
        $discount = 0;
        $discountPercentage = 0;
        if ($totalQuantity >= 5) {
            $discountPercentage = 5;
            $discount = $subtotal * 0.05;
        }
        
        $totalAmount = $subtotal - $discount;

        return view('orders.show', compact(
            'orders',
            'firstOrder',      // ✅ Ditambahkan
            'orderCode',
            'subtotal',
            'discount',
            'discountPercentage',
            'totalAmount',
            'totalQuantity'    // ✅ Ditambahkan
        ));
    }

    /**
     * ✅✅ UPDATED: Approve order and create transaction in history
     */
    public function approve($orderCode)
    {
        DB::beginTransaction();
        try {
            $orders = Order::where('order_code', $orderCode)->get();
            
            if ($orders->isEmpty()) {
                throw new \Exception('Order tidak ditemukan');
            }

            // Cek apakah sudah pernah di-approve
            if ($orders->first()->status === 'approved') {
                throw new \Exception('Order ini sudah pernah di-approve');
            }

            // ✅ Hitung total dan diskon
            $subtotal = $orders->sum('total_amount');
            $totalQuantity = $orders->sum('quantity');
            
            $discountPercent = 0;
            if ($totalQuantity >= 5) {
                $discountPercent = 5;
            }
            
            $discountAmount = ($subtotal * $discountPercent) / 100;
            $finalTotal = $subtotal - $discountAmount;
            
            // ✅ Buat transaksi baru di tabel transactions dengan UNIQUE CODE
            $transactionCode = $this->generateUniqueTransactionCode();
            
            $transaction = Transaction::create([
                'transaction_code' => $transactionCode,
                'user_id' => auth()->id(), // Admin yang approve
                'total_amount' => $finalTotal,
                'paid_amount' => $finalTotal,
                'change_amount' => 0,
                'discount_percent' => $discountPercent,
                'discount_amount' => $discountAmount,
                'customer_name' => $orders->first()->customer_name,
                'customer_phone' => $orders->first()->customer_phone,
                'order_type' => $orders->first()->order_type,
                'original_order_code' => $orderCode,
            ]);
            
            // ✅ Buat detail transaksi
            foreach ($orders as $order) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $order->product_id,
                    'quantity' => $order->quantity,
                    'price' => $order->price,
                    'subtotal' => $order->total_amount
                ]);
            }
            
            // ✅ Update status order menjadi approved
            Order::where('order_code', $orderCode)->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);
            
            DB::commit();
            
            return redirect()->route('orders.index')
                ->with('success', "Order {$orderCode} berhasil disetujui dan tercatat di history transaksi dengan kode {$transactionCode}!");
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal approve order: ' . $e->getMessage());
        }
    }

    /**
     * Reject order with reason
     */
    public function reject(Request $request, $orderCode)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        DB::beginTransaction();
        try {
            $orders = Order::where('order_code', $orderCode)->get();
            
            if ($orders->isEmpty()) {
                throw new \Exception('Order tidak ditemukan');
            }

            // ✅ KEMBALIKAN STOK PRODUK karena order ditolak
            foreach ($orders as $order) {
                $product = Product::find($order->product_id);
                if ($product) {
                    $product->increment('stock', $order->quantity);
                }
            }

            // Update status to rejected
            Order::where('order_code', $orderCode)->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason,
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'Order berhasil ditolak dan stok produk dikembalikan');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal reject order: ' . $e->getMessage());
        }
    }

    /**
     * Mark order as completed
     */
    public function complete($orderCode)
    {
        try {
            $updated = Order::where('order_code', $orderCode)
                ->where('status', 'approved')
                ->update(['status' => 'completed']);

            if ($updated) {
                return redirect()->route('orders.index')
                    ->with('success', 'Order berhasil diselesaikan');
            }

            return back()->with('error', 'Order tidak dapat diselesaikan');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyelesaikan order: ' . $e->getMessage());
        }
    }

    /**
     * Delete order
     */
    public function destroy($orderCode)
    {
        DB::beginTransaction();
        try {
            $orders = Order::where('order_code', $orderCode)->get();
            
            if ($orders->isEmpty()) {
                throw new \Exception('Order tidak ditemukan');
            }

            // ✅ KEMBALIKAN STOK jika order dihapus dan statusnya bukan 'completed'
            $firstOrder = $orders->first();
            if ($firstOrder->status !== 'completed') {
                foreach ($orders as $order) {
                    $product = Product::find($order->product_id);
                    if ($product) {
                        $product->increment('stock', $order->quantity);
                    }
                }
            }

            // Delete all orders with this order_code
            Order::where('order_code', $orderCode)->delete();

            DB::commit();

            return redirect()->route('orders.index')
                ->with('success', 'Order berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menghapus order: ' . $e->getMessage());
        }
    }
}