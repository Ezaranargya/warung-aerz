<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * ProductController - WITH BANNER IMAGE, UNIT SUPPORT & DISCOUNT
 */
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:products,code',
            'description' => 'nullable|string',
            'stock' => 'required|numeric|min:0',
            'unit' => 'required|in:pcs,kg,liter,gram,ml',
            'min_order' => 'required|numeric|min:0.01',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            
            // Discount validation
            'discount_type' => 'required|in:none,percentage,fixed',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        $data = $request->only(['category_id', 'name', 'code', 'description', 'stock', 'unit', 'min_order', 'price']);
        
        // Handle discount
        $data['discount_type'] = $request->discount_type;
        if ($request->discount_type === 'percentage') {
            $data['discount_percentage'] = $request->discount_percentage ?? 0;
            $data['discount_amount'] = 0;
        } elseif ($request->discount_type === 'fixed') {
            $data['discount_amount'] = $request->discount_amount ?? 0;
            $data['discount_percentage'] = 0;
        } else {
            $data['discount_percentage'] = 0;
            $data['discount_amount'] = 0;
        }

        // Upload regular product image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // Upload banner image
        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')->store('products/banners', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan!')
            ->with('action', 'add');
    }

    public function show(string $id)
    {
        $product = Product::with('category')->findOrFail($id);
        
        if (auth()->check()) {
            return view('products.show', compact('product'));
        } else {
            return view('products.show-public', compact('product'));
        }
    }

    public function showPublic($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('products.show-public', compact('product'));
    }

    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:products,code,' . $id,
            'description' => 'nullable|string',
            'stock' => 'required|numeric|min:0',
            'unit' => 'required|in:pcs,kg,liter,gram,ml',
            'min_order' => 'required|numeric|min:0.01',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            
            // Discount validation
            'discount_type' => 'required|in:none,percentage,fixed',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);
        
        // Handle discount
        $validated['discount_type'] = $request->discount_type;
        if ($request->discount_type === 'percentage') {
            $validated['discount_percentage'] = $request->discount_percentage ?? 0;
            $validated['discount_amount'] = 0;
        } elseif ($request->discount_type === 'fixed') {
            $validated['discount_amount'] = $request->discount_amount ?? 0;
            $validated['discount_percentage'] = 0;
        } else {
            $validated['discount_percentage'] = 0;
            $validated['discount_amount'] = 0;
        }

        // Update regular product image
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Update banner image
        if ($request->hasFile('banner_image')) {
            if ($product->banner_image && Storage::disk('public')->exists($product->banner_image)) {
                Storage::disk('public')->delete($product->banner_image);
            }
            $validated['banner_image'] = $request->file('banner_image')->store('products/banners', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diupdate!')
            ->with('action', 'edit');
    }

    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();
            
            $product = Product::with('transactionDetails')->findOrFail($id);
            
            Log::info('Attempting to delete product:', [
                'id' => $product->id,
                'code' => $product->code,
                'name' => $product->name,
                'image' => $product->image,
                'banner_image' => $product->banner_image
            ]);
            
            $transactionDetailsCount = $product->transactionDetails()->count();
            $ordersCount = DB::table('orders')->where('product_id', $product->id)->count();
            
            Log::info('Delete validation:', [
                'transaction_details_count' => $transactionDetailsCount,
                'orders_count' => $ordersCount
            ]);
            
            if ($transactionDetailsCount > 0 || $ordersCount > 0) {
                $message = 'Produk tidak dapat dihapus karena sudah ada ';
                
                if ($transactionDetailsCount > 0 && $ordersCount > 0) {
                    $message .= 'transaksi (' . $transactionDetailsCount . ') dan pesanan (' . $ordersCount . ')';
                } elseif ($transactionDetailsCount > 0) {
                    $message .= $transactionDetailsCount . ' transaksi';
                } else {
                    $message .= $ordersCount . ' pesanan';
                }
                
                $message .= ' yang terkait!';
                
                Log::warning('Cannot delete product - has orders/transactions:', [
                    'id' => $product->id,
                    'transaction_details' => $transactionDetailsCount,
                    'orders' => $ordersCount
                ]);
                
                return redirect()->route('products.index')
                    ->with('error', $message)
                    ->with('action', 'error');
            }
            
            if ($product->image) {
                $this->deleteProductImage($product->image);
            }
            
            if ($product->banner_image) {
                $this->deleteProductImage($product->banner_image);
            }
            
            $product->delete();
            
            DB::commit();
            
            Log::info('Product deleted successfully:', [
                'id' => $id,
                'code' => $product->code
            ]);
            
            return redirect()->route('products.index')
                ->with('success', 'Produk berhasil dihapus!')
                ->with('action', 'delete');
                
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            return $this->handleDatabaseError($e, $id);
                
        } catch (Exception $e) {
            DB::rollBack();
            return $this->handleGeneralError($e, $id);
        }
    }

    private function deleteProductImage(string $imagePath): bool
    {
        try {
            if (Storage::disk('public')->exists($imagePath)) {
                $deleted = Storage::disk('public')->delete($imagePath);
                
                Log::info('Image deletion result:', [
                    'path' => $imagePath,
                    'deleted' => $deleted
                ]);
                
                return $deleted;
            } else {
                Log::warning('Image file not found in storage:', [
                    'path' => $imagePath,
                    'full_path' => storage_path('app/public/' . $imagePath)
                ]);
                
                return true;
            }
        } catch (Exception $e) {
            Log::error('Error deleting image:', [
                'path' => $imagePath,
                'error' => $e->getMessage()
            ]);
            
            return false;
        }
    }

    private function handleDatabaseError(\Illuminate\Database\QueryException $e, string $id)
    {
        Log::error('Database error deleting product:', [
            'id' => $id,
            'error' => $e->getMessage(),
            'code' => $e->getCode()
        ]);
        
        $errorMessage = $e->getMessage();
        
        if ($e->getCode() == '23000' || 
            str_contains($errorMessage, 'foreign key constraint') ||
            str_contains($errorMessage, 'FOREIGN KEY')) {
            
            if (str_contains($errorMessage, 'orders')) {
                $message = 'Produk tidak dapat dihapus karena sudah ada pesanan yang terkait!';
            } elseif (str_contains($errorMessage, 'transaction_details')) {
                $message = 'Produk tidak dapat dihapus karena sudah ada transaksi yang terkait!';
            } else {
                $message = 'Produk tidak dapat dihapus karena masih ada data terkait!';
            }
            
            return redirect()->route('products.index')
                ->with('error', $message)
                ->with('action', 'error');
        }
        
        return redirect()->route('products.index')
            ->with('error', 'Terjadi kesalahan database. Silakan coba lagi.')
            ->with('action', 'error');
    }

    private function handleGeneralError(Exception $e, string $id)
    {
        Log::error('Error deleting product:', [
            'id' => $id,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()->route('products.index')
            ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
            ->with('action', 'error');
    }
}