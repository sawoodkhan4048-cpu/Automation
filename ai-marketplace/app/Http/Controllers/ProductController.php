<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Seller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Show a specific product.
     */
    public function show(Product $product)
    {
        $product->load(['seller.user']);
        $relatedProducts = Product::where('software_type', $product->software_type)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * Show the product creation form.
     */
    public function create()
    {
        $this->middleware('auth');
        $this->middleware('seller');

        return view('products.create');
    }

    /**
     * Store a new product.
     */
    public function store(Request $request)
    {
        $this->middleware('auth');
        $this->middleware('seller');

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:0.01',
            'software_type' => 'required|in:n8n,make.com,ai_agents,coding',
            'product_file' => 'required|file|mimes:json|max:10240', // 10MB max
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $seller = Auth::user()->seller;

        // Store the product file
        $filePath = $request->file('product_file')->store('products', 'public');

        // Store thumbnail if provided
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $product = Product::create([
            'seller_id' => $seller->id,
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'software_type' => $request->software_type,
            'file_path' => $filePath,
            'thumbnail' => $thumbnailPath,
            'tags' => $request->tags ?? [],
        ]);

        return redirect()->route('seller.products')->with('success', 'Product created successfully!');
    }

    /**
     * Show the product edit form.
     */
    public function edit(Product $product)
    {
        $this->middleware('auth');
        $this->middleware('seller');

        // Check if the product belongs to the authenticated seller
        if ($product->seller_id !== Auth::user()->seller->id) {
            abort(403);
        }

        return view('products.edit', compact('product'));
    }

    /**
     * Update a product.
     */
    public function update(Request $request, Product $product)
    {
        $this->middleware('auth');
        $this->middleware('seller');

        // Check if the product belongs to the authenticated seller
        if ($product->seller_id !== Auth::user()->seller->id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'price' => 'required|numeric|min:0.01',
            'software_type' => 'required|in:n8n,make.com,ai_agents,coding',
            'product_file' => 'nullable|file|mimes:json|max:10240',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:50',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'software_type' => $request->software_type,
            'tags' => $request->tags ?? [],
        ];

        // Update file if provided
        if ($request->hasFile('product_file')) {
            // Delete old file
            if ($product->file_path) {
                Storage::disk('public')->delete($product->file_path);
            }
            $data['file_path'] = $request->file('product_file')->store('products', 'public');
        }

        // Update thumbnail if provided
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail
            if ($product->thumbnail) {
                Storage::disk('public')->delete($product->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $product->update($data);

        return redirect()->route('seller.products')->with('success', 'Product updated successfully!');
    }

    /**
     * Delete a product.
     */
    public function destroy(Product $product)
    {
        $this->middleware('auth');
        $this->middleware('seller');

        // Check if the product belongs to the authenticated seller
        if ($product->seller_id !== Auth::user()->seller->id) {
            abort(403);
        }

        // Delete associated files
        if ($product->file_path) {
            Storage::disk('public')->delete($product->file_path);
        }
        if ($product->thumbnail) {
            Storage::disk('public')->delete($product->thumbnail);
        }

        $product->delete();

        return redirect()->route('seller.products')->with('success', 'Product deleted successfully!');
    }

    /**
     * Show seller profile with products.
     */
    public function sellerProfile(Seller $seller)
    {
        $seller->load('user');
        $products = $seller->products()->active()->paginate(12);

        return view('sellers.profile', compact('seller', 'products'));
    }

    /**
     * Show all products by software type.
     */
    public function bySoftwareType($type)
    {
        $products = Product::with('seller.user')
            ->bySoftwareType($type)
            ->active()
            ->latest()
            ->paginate(12);

        $softwareTypeLabel = match($type) {
            'n8n' => 'n8n',
            'make.com' => 'Make.com',
            'ai_agents' => 'AI Agents',
            'coding' => 'Coding',
            default => 'Unknown'
        };

        return view('products.by-type', compact('products', 'softwareTypeLabel', 'type'));
    }

    /**
     * Download a product file (after purchase).
     */
    public function download(Product $product)
    {
        $this->middleware('auth');

        // Check if user has purchased this product
        $order = Order::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->whereIn('status', ['paid', 'completed'])
            ->first();

        if (!$order) {
            abort(403, 'You must purchase this product to download it.');
        }

        // Increment download count
        $product->increment('downloads');

        // Return file download
        return Storage::disk('public')->download($product->file_path, $product->title . '.json');
    }
}
