<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('seller');
    }

    /**
     * Show the seller dashboard.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $seller = $user->seller;
        $products = $seller->products()->latest()->paginate(10);
        $orders = Order::whereHas('product', function ($query) use ($seller) {
            $query->where('seller_id', $seller->id);
        })->with(['user', 'product'])->latest()->paginate(10);

        // Get unread messages count
        $unreadMessages = Message::where('receiver_id', $user->id)
            ->where('is_read', false)
            ->count();

        // Get recent messages
        $recentMessages = Message::where('receiver_id', $user->id)
            ->with('sender')
            ->latest()
            ->take(5)
            ->get();

        return view('seller.dashboard', compact('seller', 'products', 'orders', 'unreadMessages', 'recentMessages'));
    }

    /**
     * Show the seller profile.
     */
    public function profile()
    {
        $seller = Auth::user()->seller;
        return view('seller.profile', compact('seller'));
    }

    /**
     * Update the seller profile.
     */
    public function updateProfile(Request $request)
    {
        $seller = Auth::user()->seller;

        $request->validate([
            'bio' => 'nullable|string|max:1000',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'software_expertise' => 'required|array',
            'software_expertise.*' => 'in:n8n,make.com,ai_agents,coding',
            'experience' => 'required|string|max:1000',
            'available_time_start' => 'nullable|date_format:H:i',
            'available_time_end' => 'nullable|date_format:H:i|after:available_time_start',
            'timezone' => 'nullable|string|max:50',
            'hourly_rate' => 'nullable|numeric|min:0',
            'is_available' => 'boolean',
        ]);

        $seller->update($request->all());

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Show the seller's products.
     */
    public function products()
    {
        $products = Auth::user()->seller->products()->latest()->paginate(15);
        return view('seller.products', compact('products'));
    }

    /**
     * Show the seller's orders.
     */
    public function orders()
    {
        $orders = Order::whereHas('product', function ($query) {
            $query->where('seller_id', Auth::user()->seller->id);
        })->with(['user', 'product'])->latest()->paginate(15);

        return view('seller.orders', compact('orders'));
    }

    /**
     * Show the seller's messages.
     */
    public function messages()
    {
        $user = Auth::user();
        $conversations = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender', 'receiver'])
            ->get()
            ->groupBy(function ($message) use ($user) {
                return $message->sender_id === $user->id ? $message->receiver_id : $message->sender_id;
            });

        return view('seller.messages', compact('conversations'));
    }

    /**
     * Show a specific conversation.
     */
    public function showConversation($userId)
    {
        $user = Auth::user();
        $otherUser = \App\Models\User::findOrFail($userId);
        
        $messages = Message::getConversation($user->id, $userId)->get();
        
        // Mark messages as read
        Message::where('sender_id', $userId)
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('seller.conversation', compact('messages', 'otherUser'));
    }

    /**
     * Send a message.
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent successfully!');
    }

    /**
     * Show seller analytics.
     */
    public function analytics()
    {
        $seller = Auth::user()->seller;
        
        // Get total products
        $totalProducts = $seller->products()->count();
        
        // Get total sales
        $totalSales = Order::whereHas('product', function ($query) use ($seller) {
            $query->where('seller_id', $seller->id);
        })->where('status', 'paid')->sum('amount');
        
        // Get total orders
        $totalOrders = Order::whereHas('product', function ($query) use ($seller) {
            $query->where('seller_id', $seller->id);
        })->count();
        
        // Get monthly sales data
        $monthlySales = Order::whereHas('product', function ($query) use ($seller) {
            $query->where('seller_id', $seller->id);
        })->where('status', 'paid')
        ->whereYear('created_at', now()->year)
        ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
        ->groupBy('month')
        ->get();

        return view('seller.analytics', compact('totalProducts', 'totalSales', 'totalOrders', 'monthlySales'));
    }
}
