<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NM Water Testing Laboratory - Professional Water Testing Services')</title>
    <meta name="description" content="@yield('description', 'Professional water testing laboratory in Johannesburg. Fast, reliable, and affordable water testing services for municipalities, industries, and individuals.')">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-white text-charcoal-black font-sans">
    <!-- Header -->
    <header class="bg-white shadow-lg sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center">
                        <div class="w-10 h-10 bg-royal-blue rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-xl">NM</span>
                        </div>
                        <span class="ml-3 text-xl font-bold text-charcoal-black">Water Testing</span>
                    </a>
                </div>
                
                <!-- Desktop Navigation -->
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-8">
                        <a href="{{ route('home') }}" class="text-charcoal-black hover:text-royal-blue px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('home') ? 'text-royal-blue border-b-2 border-blue-600' : '' }}">Home</a>
                        <a href="{{ route('services') }}" class="text-charcoal-black hover:text-royal-blue px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('services') ? 'text-royal-blue border-b-2 border-blue-600' : '' }}">Our Services</a>
                        <a href="{{ route('sample-collection') }}" class="text-charcoal-black hover:text-royal-blue px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('sample-collection') ? 'text-royal-blue border-b-2 border-blue-600' : '' }}">Sample Collection</a>
                        <a href="{{ route('laboratory-results') }}" class="text-charcoal-black hover:text-royal-blue px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('laboratory-results') ? 'text-royal-blue border-b-2 border-blue-600' : '' }}">Laboratory Results</a>
                        <a href="{{ route('about') }}" class="text-charcoal-black hover:text-royal-blue px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('about') ? 'text-royal-blue border-b-2 border-blue-600' : '' }}">About Us</a>
                        <a href="{{ route('contact') }}" class="text-charcoal-black hover:text-royal-blue px-3 py-2 text-sm font-medium transition-colors duration-200 {{ request()->routeIs('contact') ? 'text-royal-blue border-b-2 border-blue-600' : '' }}">Contact</a>
                    </div>
                </div>
                
                <!-- CTA Button -->
                <div class="hidden md:block">
                    <a href="{{ route('contact') }}" class="btn-primary">
                        Get Quote
                    </a>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-charcoal-black hover:text-royal-blue focus:outline-none focus:text-royal-blue">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Navigation -->
            <div x-show="mobileMenuOpen" x-transition class="md:hidden">
                <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white border-t">
                    <a href="{{ route('home') }}" class="text-charcoal-black hover:text-royal-blue block px-3 py-2 text-base font-medium {{ request()->routeIs('home') ? 'text-royal-blue bg-light-blue' : '' }}">Home</a>
                    <a href="{{ route('services') }}" class="text-charcoal-black hover:text-royal-blue block px-3 py-2 text-base font-medium {{ request()->routeIs('services') ? 'text-royal-blue bg-light-blue' : '' }}">Our Services</a>
                    <a href="{{ route('sample-collection') }}" class="text-charcoal-black hover:text-royal-blue block px-3 py-2 text-base font-medium {{ request()->routeIs('sample-collection') ? 'text-royal-blue bg-light-blue' : '' }}">Sample Collection</a>
                    <a href="{{ route('laboratory-results') }}" class="text-charcoal-black hover:text-royal-blue block px-3 py-2 text-base font-medium {{ request()->routeIs('laboratory-results') ? 'text-royal-blue bg-light-blue' : '' }}">Laboratory Results</a>
                    <a href="{{ route('about') }}" class="text-charcoal-black hover:text-royal-blue block px-3 py-2 text-base font-medium {{ request()->routeIs('about') ? 'text-royal-blue bg-light-blue' : '' }}">About Us</a>
                    <a href="{{ route('contact') }}" class="text-charcoal-black hover:text-royal-blue block px-3 py-2 text-base font-medium {{ request()->routeIs('contact') ? 'text-royal-blue bg-light-blue' : '' }}">Contact</a>
                    <div class="px-3 py-2">
                        <a href="{{ route('contact') }}" class="btn-primary w-full text-center block">
                            Get Quote
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-charcoal-black text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-royal-blue rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-xl">NM</span>
                        </div>
                        <span class="ml-3 text-xl font-bold">Water Testing Laboratory</span>
                    </div>
                    <p class="text-gray-300 mb-4">
                        Professional water testing laboratory providing fast, reliable, and affordable water testing services across South Africa.
                    </p>
                    <div class="space-y-2">
                        <p class="text-gray-300">
                            <span class="font-semibold">Address:</span><br>
                            Unit 10, French Park<br>
                            90 Oxford Street, Ferndale<br>
                            Randburg, 2194
                        </p>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white transition-colors duration-200">Home</a></li>
                        <li><a href="{{ route('services') }}" class="text-gray-300 hover:text-white transition-colors duration-200">Our Services</a></li>
                        <li><a href="{{ route('sample-collection') }}" class="text-gray-300 hover:text-white transition-colors duration-200">Sample Collection</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-white transition-colors duration-200">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-300 hover:text-white transition-colors duration-200">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Contact Info</h3>
                    <div class="space-y-2">
                        <p class="text-gray-300">
                            <span class="font-semibold">Phone:</span><br>
                            <a href="tel:+27609462930" class="hover:text-white transition-colors duration-200">+27 60 946 2930</a>
                        </p>
                        <p class="text-gray-300">
                            <span class="font-semibold">Email:</span><br>
                            <a href="mailto:info@nmwatertesting.co.za" class="hover:text-white transition-colors duration-200">info@nmwatertesting.co.za</a>
                        </p>
                        <p class="text-gray-300">
                            <span class="font-semibold">WhatsApp:</span><br>
                            <a href="https://wa.me/27609462930" class="hover:text-white transition-colors duration-200">+27 60 946 2930</a>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                <p class="text-gray-300">
                    &copy; {{ date('Y') }} NM Water Testing Laboratory. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Alpine.js Data -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('app', () => ({
                mobileMenuOpen: false
            }))
        })
    </script>

    @stack('scripts')
</body>
</html>
