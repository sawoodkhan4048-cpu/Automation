<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Seller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        // Get statistics
        $totalUsers = User::count();
        $totalSellers = Seller::count();
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'paid')->sum('amount');

        // Get recent activities
        $recentUsers = User::latest()->take(5)->get();
        $recentProducts = Product::with('seller.user')->latest()->take(5)->get();
        $recentOrders = Order::with(['user', 'product'])->latest()->take(5)->get();

        // Get monthly revenue data
        $monthlyRevenue = Order::where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSellers',
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'recentUsers',
            'recentProducts',
            'recentOrders',
            'monthlyRevenue'
        ));
    }

    /**
     * Show all users.
     */
    public function users()
    {
        $users = User::with('seller')->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show a specific user.
     */
    public function showUser(User $user)
    {
        $user->load('seller', 'orders', 'sentMessages', 'receivedMessages');
        return view('admin.users.show', compact('user'));
    }

    /**
     * Edit a user.
     */
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update a user.
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:buyer,seller,admin',
            'is_verified' => 'boolean',
        ]);

        $user->update($request->all());

        return redirect()->route('admin.users.show', $user)->with('success', 'User updated successfully!');
    }

    /**
     * Delete a user.
     */
    public function deleteUser(User $user)
    {
        // Don't allow admin to delete themselves
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account!');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully!');
    }

    /**
     * Show all sellers.
     */
    public function sellers()
    {
        $sellers = Seller::with('user')->latest()->paginate(20);
        return view('admin.sellers.index', compact('sellers'));
    }

    /**
     * Show a specific seller.
     */
    public function showSeller(Seller $seller)
    {
        $seller->load(['user', 'products']);
        return view('admin.sellers.show', compact('seller'));
    }

    /**
     * Show all products.
     */
    public function products()
    {
        $products = Product::with(['seller.user'])->latest()->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show a specific product.
     */
    public function showProduct(Product $product)
    {
        $product->load(['seller.user', 'orders']);
        return view('admin.products.show', compact('product'));
    }

    /**
     * Toggle product status.
     */
    public function toggleProductStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);

        $status = $product->is_active ? 'activated' : 'deactivated';
        return back()->with('success', "Product {$status} successfully!");
    }

    /**
     * Delete a product.
     */
    public function deleteProduct(Product $product)
    {
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }

    /**
     * Show all orders.
     */
    public function orders()
    {
        $orders = Order::with(['user', 'product.seller.user'])->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Show a specific order.
     */
    public function showOrder(Order $order)
    {
        $order->load(['user', 'product.seller.user']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        if ($request->status === 'paid') {
            $order->markAsPaid();
        } elseif ($request->status === 'completed') {
            $order->markAsCompleted();
        }

        return back()->with('success', 'Order status updated successfully!');
    }

    /**
     * Show system settings.
     */
    public function settings()
    {
        return view('admin.settings');
    }

    /**
     * Update system settings.
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'site_description' => 'nullable|string|max:500',
            'contact_email' => 'required|email',
            'commission_rate' => 'required|numeric|min:0|max:100',
        ]);

        // Update settings logic here
        // You can use config files or database settings table

        return back()->with('success', 'Settings updated successfully!');
    }

    /**
     * Show system logs.
     */
    public function logs()
    {
        // Get system logs logic here
        return view('admin.logs');
    }

    /**
     * Show analytics and reports.
     */
    public function analytics()
    {
        // Get analytics data
        $totalRevenue = Order::where('status', 'paid')->sum('amount');
        $monthlyRevenue = Order::where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->get();

        $topProducts = Product::withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->take(10)
            ->get();

        $topSellers = Seller::withCount('products')
            ->orderBy('products_count', 'desc')
            ->take(10)
            ->get();

        return view('admin.analytics', compact('totalRevenue', 'monthlyRevenue', 'topProducts', 'topSellers'));
    }
}
