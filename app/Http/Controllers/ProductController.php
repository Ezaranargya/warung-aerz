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
 * ProductController - WITH BANNER IMAGE SUPPORT
 * 
 * Features:
 * - Regular product image
 * - Banner image for carousel
 * - Checks transaction_details and orders before delete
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
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // max 5MB for banner
        ]);

        $data = $request->only(['category_id', 'name', 'code', 'description', 'stock', 'price']);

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
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);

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

    /**
     * ✅ COMPLETE DELETE METHOD
     * Deletes both product image and banner image
     */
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
            
            // ✅ CHECK 1: Transaction Details
            $transactionDetailsCount = $product->transactionDetails()->count();
            
            // ✅ CHECK 2: Orders
            $ordersCount = DB::table('orders')->where('product_id', $product->id)->count();
            
            Log::info('Delete validation:', [
                'transaction_details_count' => $transactionDetailsCount,
                'orders_count' => $ordersCount
            ]);
            
            // ❌ BLOCK DELETE if product has been ordered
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
            
            // ✅ DELETE IMAGES (both product and banner)
            if ($product->image) {
                $this->deleteProductImage($product->image);
            }
            
            if ($product->banner_image) {
                $this->deleteProductImage($product->banner_image);
            }
            
            // ✅ DELETE PRODUCT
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

    /**
     * Helper: Delete product image from storage
     */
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

    /**
     * Helper: Handle database errors
     */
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

    /**
     * Helper: Handle general errors
     */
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