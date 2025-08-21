<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the home page.
     */
    public function index(Request $request)
    {
        $query = Product::with('seller.user')->active();

        // Filter by software type
        if ($request->has('software_type') && $request->software_type !== 'all') {
            $query->bySoftwareType($request->software_type);
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Search by title or description
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(12);
        $sellers = Seller::with('user')->where('is_available', true)->take(6)->get();

        return view('home', compact('products', 'sellers'));
    }

    /**
     * Show the about page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Show the contact page.
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Show the terms page.
     */
    public function terms()
    {
        return view('terms');
    }

    /**
     * Show the privacy page.
     */
    public function privacy()
    {
        return view('privacy');
    }
}
