<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'AI Automation Marketplace') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans antialiased bg-white">
    <div id="app">
        <!-- Navigation -->
        <nav class="bg-white border-b border-gray-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center">
                            <a href="{{ route('home') }}" class="text-2xl font-bold text-black">
                                AI Marketplace
                            </a>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                            <a href="{{ route('home') }}" class="text-black hover:text-gray-600 px-3 py-2 rounded-md text-sm font-medium">
                                Home
                            </a>
                            <a href="{{ route('products.by-type', 'n8n') }}" class="text-black hover:text-gray-600 px-3 py-2 rounded-md text-sm font-medium">
                                n8n
                            </a>
                            <a href="{{ route('products.by-type', 'make.com') }}" class="text-black hover:text-gray-600 px-3 py-2 rounded-md text-sm font-medium">
                                Make.com
                            </a>
                            <a href="{{ route('products.by-type', 'ai_agents') }}" class="text-black hover:text-gray-600 px-3 py-2 rounded-md text-sm font-medium">
                                AI Agents
                            </a>
                            <a href="{{ route('products.by-type', 'coding') }}" class="text-black hover:text-gray-600 px-3 py-2 rounded-md text-sm font-medium">
                                Coding
                            </a>
                        </div>
                    </div>

                    <!-- Right side -->
                    <div class="hidden sm:ml-6 sm:flex sm:items-center sm:space-x-4">
                        @guest
                            <a href="{{ route('login') }}" class="btn-secondary">
                                Login
                            </a>
                            <a href="{{ route('register') }}" class="btn-primary">
                                Register
                            </a>
                        @else
                            <!-- Messages -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="relative p-2 text-black hover:text-gray-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    @if(auth()->user()->receivedMessages()->where('is_read', false)->count() > 0)
                                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                            {{ auth()->user()->receivedMessages()->where('is_read', false)->count() }}
                                        </span>
                                    @endif
                                </button>
                                
                                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg border border-gray-200 z-50">
                                    <div class="py-2">
                                        <div class="px-4 py-2 border-b border-gray-200">
                                            <h3 class="text-sm font-medium text-black">Messages</h3>
                                        </div>
                                        @foreach(auth()->user()->receivedMessages()->where('is_read', false)->take(5)->get() as $message)
                                            <a href="{{ route('seller.messages.conversation', $message->sender_id) }}" class="block px-4 py-2 hover:bg-gray-50">
                                                <div class="text-sm text-black font-medium">{{ $message->sender->full_name }}</div>
                                                <div class="text-sm text-gray-600 truncate">{{ $message->message }}</div>
                                            </a>
                                        @endforeach
                                        <div class="px-4 py-2 border-t border-gray-200">
                                            <a href="{{ auth()->user()->isSeller() ? route('seller.messages') : '#' }}" class="text-sm text-black hover:text-gray-600">View all messages</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- User menu -->
                            <div class="relative" x-data="{ open: false }">
                                <button @click="open = !open" class="flex items-center text-black hover:text-gray-600">
                                    <span class="mr-2">{{ auth()->user()->full_name }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                                
                                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg border border-gray-200 z-50">
                                    <div class="py-1">
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-black hover:bg-gray-50">
                                                Admin Dashboard
                                            </a>
                                        @endif
                                        
                                        @if(auth()->user()->isSeller())
                                            <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 text-sm text-black hover:bg-gray-50">
                                                Seller Dashboard
                                            </a>
                                        @endif
                                        
                                        <a href="#" class="block px-4 py-2 text-sm text-black hover:bg-gray-50">
                                            Profile
                                        </a>
                                        
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-black hover:bg-gray-50">
                                                Logout
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endguest
                    </div>

                    <!-- Mobile menu button -->
                    <div class="flex items-center sm:hidden">
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-black hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile menu -->
            <div x-show="mobileMenuOpen" class="sm:hidden">
                <div class="pt-2 pb-3 space-y-1">
                    <a href="{{ route('home') }}" class="text-black hover:text-gray-600 block px-3 py-2 rounded-md text-base font-medium">
                        Home
                    </a>
                    <a href="{{ route('products.by-type', 'n8n') }}" class="text-black hover:text-gray-600 block px-3 py-2 rounded-md text-base font-medium">
                        n8n
                    </a>
                    <a href="{{ route('products.by-type', 'make.com') }}" class="text-black hover:text-gray-600 block px-3 py-2 rounded-md text-base font-medium">
                        Make.com
                    </a>
                    <a href="{{ route('products.by-type', 'ai_agents') }}" class="text-black hover:text-gray-600 block px-3 py-2 rounded-md text-base font-medium">
                        AI Agents
                    </a>
                    <a href="{{ route('products.by-type', 'coding') }}" class="text-black hover:text-gray-600 block px-3 py-2 rounded-md text-base font-medium">
                        Coding
                    </a>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="min-h-screen">
            @if(session('success'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div>
                        <h3 class="text-lg font-semibold mb-4">AI Marketplace</h3>
                        <p class="text-gray-300">Your one-stop destination for AI automation solutions.</p>
                    </div>
                    <div>
                        <h4 class="text-md font-semibold mb-4">Quick Links</h4>
                        <ul class="space-y-2">
                            <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Home</a></li>
                            <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-white">About</a></li>
                            <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white">Contact</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-md font-semibold mb-4">Categories</h4>
                        <ul class="space-y-2">
                            <li><a href="{{ route('products.by-type', 'n8n') }}" class="text-gray-300 hover:text-white">n8n</a></li>
                            <li><a href="{{ route('products.by-type', 'make.com') }}" class="text-gray-300 hover:text-white">Make.com</a></li>
                            <li><a href="{{ route('products.by-type', 'ai_agents') }}" class="text-gray-300 hover:text-white">AI Agents</a></li>
                            <li><a href="{{ route('products.by-type', 'coding') }}" class="text-gray-300 hover:text-white">Coding</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-md font-semibold mb-4">Legal</h4>
                        <ul class="space-y-2">
                            <li><a href="{{ route('terms') }}" class="text-gray-300 hover:text-white">Terms of Service</a></li>
                            <li><a href="{{ route('privacy') }}" class="text-gray-300 hover:text-white">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                    <p>&copy; {{ date('Y') }} AI Marketplace. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>

    <script>
        // Initialize Alpine.js data
        document.addEventListener('alpine:init', () => {
            Alpine.data('app', () => ({
                mobileMenuOpen: false
            }))
        })
    </script>
</body>
</html>