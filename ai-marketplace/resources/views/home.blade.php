@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-gray-50 to-gray-100 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold text-black mb-6">
                AI Automation Marketplace
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
                Discover and purchase powerful automation solutions for n8n, Make.com, AI Agents, and custom coding. 
                Connect with expert developers and streamline your workflows.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="btn-primary text-lg px-8 py-3">
                    Get Started
                </a>
                <a href="#featured-products" class="btn-secondary text-lg px-8 py-3">
                    Browse Products
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Search and Filter Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('home') }}" method="GET" class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-black mb-2">Search</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                           placeholder="Search products..." class="form-input">
                </div>
                <div>
                    <label for="software_type" class="block text-sm font-medium text-black mb-2">Software Type</label>
                    <select name="software_type" id="software_type" class="form-input">
                        <option value="all" {{ request('software_type') == 'all' ? 'selected' : '' }}>All Types</option>
                        <option value="n8n" {{ request('software_type') == 'n8n' ? 'selected' : '' }}>n8n</option>
                        <option value="make.com" {{ request('software_type') == 'make.com' ? 'selected' : '' }}>Make.com</option>
                        <option value="ai_agents" {{ request('software_type') == 'ai_agents' ? 'selected' : '' }}>AI Agents</option>
                        <option value="coding" {{ request('software_type') == 'coding' ? 'selected' : '' }}>Coding</option>
                    </select>
                </div>
                <div>
                    <label for="min_price" class="block text-sm font-medium text-black mb-2">Min Price</label>
                    <input type="number" name="min_price" id="min_price" value="{{ request('min_price') }}" 
                           placeholder="0" min="0" step="0.01" class="form-input">
                </div>
                <div>
                    <label for="max_price" class="block text-sm font-medium text-black mb-2">Max Price</label>
                    <input type="number" name="max_price" id="max_price" value="{{ request('max_price') }}" 
                           placeholder="1000" min="0" step="0.01" class="form-input">
                </div>
            </div>
            <div class="mt-4 flex justify-center">
                <button type="submit" class="btn-primary px-8">
                    Search
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Featured Products Section -->
<section id="featured-products" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-black mb-4">Featured Products</h2>
            <p class="text-gray-600">Discover the latest automation solutions from our expert sellers</p>
        </div>

        @if($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="card hover:shadow-lg transition-shadow">
                        @if($product->thumbnail)
                            <img src="{{ Storage::url($product->thumbnail) }}" alt="{{ $product->title }}" 
                                 class="w-full h-48 object-cover rounded-t-lg">
                        @else
                            <div class="w-full h-48 bg-gray-200 rounded-t-lg flex items-center justify-center">
                                <span class="text-gray-500">{{ $product->software_type }}</span>
                            </div>
                        @endif
                        
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs bg-black text-white px-2 py-1 rounded">{{ $product->software_type_label }}</span>
                                <span class="text-lg font-bold text-black">{{ $product->formatted_price }}</span>
                            </div>
                            
                            <h3 class="text-lg font-semibold text-black mb-2">{{ $product->title }}</h3>
                            <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $product->description }}</p>
                            
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-sm text-gray-500">by {{ $product->seller->user->full_name }}</span>
                                <div class="flex items-center">
                                    <span class="text-yellow-400">★</span>
                                    <span class="text-sm text-gray-600 ml-1">{{ $product->rating }}</span>
                                </div>
                            </div>
                            
                            <div class="flex gap-2">
                                <a href="{{ route('products.show', $product) }}" class="btn-primary flex-1 text-center">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No products found</h3>
                <p class="text-gray-500">Try adjusting your search criteria or browse all categories.</p>
            </div>
        @endif
    </div>
</section>

<!-- Featured Sellers Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-black mb-4">Featured Sellers</h2>
            <p class="text-gray-600">Connect with expert developers and automation specialists</p>
        </div>

        @if($sellers->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($sellers as $seller)
                    <div class="card hover:shadow-lg transition-shadow">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center text-white text-xl font-bold">
                                    {{ substr($seller->user->first_name, 0, 1) }}{{ substr($seller->user->last_name, 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-black">{{ $seller->user->full_name }}</h3>
                                    <p class="text-gray-600">{{ $seller->city }}, {{ $seller->country }}</p>
                                </div>
                            </div>
                            
                            <p class="text-gray-600 mb-4 line-clamp-3">{{ $seller->bio ?? 'No bio available' }}</p>
                            
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-black mb-2">Expertise:</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($seller->software_expertise as $expertise)
                                        <span class="text-xs bg-gray-100 text-black px-2 py-1 rounded">{{ $expertise }}</span>
                                    @endforeach
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <h4 class="text-sm font-medium text-black mb-2">Available Time:</h4>
                                <p class="text-sm text-gray-600">{{ $seller->available_time_range }}</p>
                            </div>
                            
                            <div class="flex gap-2">
                                <a href="{{ route('sellers.profile', $seller) }}" class="btn-primary flex-1 text-center">
                                    View Profile
                                </a>
                                <a href="{{ route('seller.messages.conversation', $seller->user_id) }}" class="btn-secondary flex-1 text-center">
                                    Message
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No sellers available</h3>
                <p class="text-gray-500">Check back later for new seller profiles.</p>
            </div>
        @endif
    </div>
</section>

<!-- Call to Action Section -->
<section class="py-20 bg-black">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
            Ready to Start Selling?
        </h2>
        <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
            Join our marketplace as a seller and start monetizing your automation expertise. 
            Reach thousands of potential customers worldwide.
        </p>
        <a href="{{ route('register') }}" class="bg-white text-black px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
            Become a Seller
        </a>
    </div>
</section>
@endsection