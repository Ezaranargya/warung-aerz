<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Category;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ✅ Dashboard untuk Super Admin
        if ($user->isSuperAdmin()) {
            return $this->superAdminDashboard();
        }

        // ✅ Dashboard untuk Admin
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        }

        // ✅ Dashboard untuk Operator (Regular User)
        return $this->operatorDashboard();
    }

    /**
     * ✅ Super Admin Dashboard - Full Access
     */
    private function superAdminDashboard()
    {
        // Statistik Lengkap
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::sum('total_amount');
        $lowStockProducts = Product::where('stock', '<=', 10)->count();
        
        // User Statistics
        $totalUsers = User::count();
        $totalSuperAdmins = User::where('role', User::ROLE_SUPER_ADMIN)->count();
        $totalAdmins = User::where('role', User::ROLE_ADMIN)->count();
        $totalOperators = User::where('role', User::ROLE_OPERATOR)->count();
        $activeUsers = User::where('is_active', true)->count();
        
        // Recent Data
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(5)
            ->get();
        
        $categories = Category::withCount('products')->get();
        
        $recentUsers = User::latest()
            ->take(5)
            ->get();
        
        // Low Stock Products
        $lowStockProductsList = Product::where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalTransactions',
            'totalRevenue',
            'lowStockProducts',
            'totalUsers',
            'totalSuperAdmins',
            'totalAdmins',
            'totalOperators',
            'activeUsers',
            'recentTransactions',
            'categories',
            'recentUsers',
            'lowStockProductsList'
        ));
    }

    /**
     * ✅ Admin Dashboard - Manage Products & Categories
     */
    private function adminDashboard()
    {
        // Statistik untuk Admin
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalTransactions = Transaction::count();
        $totalRevenue = Transaction::sum('total_amount');
        $lowStockProducts = Product::where('stock', '<=', 10)->count();
        
        // Recent Data
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(5)
            ->get();
        
        $categories = Category::withCount('products')->get();
        
        // Low Stock Products
        $lowStockProductsList = Product::where('stock', '<=', 10)
            ->orderBy('stock', 'asc')
            ->take(10)
            ->get();

        // Top Selling Products (based on transaction details)
        $topProducts = Product::withCount(['transactionDetails as total_sold' => function($query) {
            $query->selectRaw('sum(quantity)');
        }])
        ->orderBy('total_sold', 'desc')
        ->take(5)
        ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalTransactions',
            'totalRevenue',
            'lowStockProducts',
            'recentTransactions',
            'categories',
            'lowStockProductsList',
            'topProducts'
        ));
    }

    /**
     * ✅ Operator Dashboard - Shopping & Personal Transactions
     */
    private function operatorDashboard()
    {
        $user = auth()->user();
        
        // User's Personal Data
        $walletBalance = $user->wallet_balance;
        
        // User's Transaction History
        $recentTransactions = Transaction::where('user_id', $user->id)
            ->with('details.product')
            ->latest()
            ->take(5)
            ->get();
        
        // Transaction Statistics
        $totalTransactions = Transaction::where('user_id', $user->id)->count();
        $totalSpent = Transaction::where('user_id', $user->id)->sum('total_amount');
        $totalSaved = Transaction::where('user_id', $user->id)->sum('discount_amount');
        
        // Categories untuk belanja
        $categories = Category::withCount('products')
            ->having('products_count', '>', 0)
            ->get();
        
        // Produk Terbaru
        $newProducts = Product::where('stock', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard', compact(
            'walletBalance',
            'recentTransactions',
            'totalTransactions',
            'totalSpent',
            'totalSaved',
            'categories',
            'newProducts'
        ));
    }
}