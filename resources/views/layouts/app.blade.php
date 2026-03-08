<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Grand Service') — Find Trusted Service Providers</title>
    <meta name="description" content="@yield('meta_description', 'Grand Service connects you with trusted, verified service providers across Kenya. Find legal, healthcare, financial, and more.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-white" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    <!-- Navigation -->
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 py-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-violet-500/30 group-hover:shadow-violet-500/50 transition-all duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <span class="text-xl font-bold text-white tracking-tight">Grand<span class="text-violet-400">Service</span></span>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('home') ? 'text-white bg-white/10' : '' }}">Home</a>
                    <a href="{{ route('providers.index') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('providers.*') ? 'text-white bg-white/10' : '' }}">Providers</a>
                    <a href="{{ route('about') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('about') ? 'text-white bg-white/10' : '' }}">About</a>
                    <a href="{{ route('team') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('team') ? 'text-white bg-white/10' : '' }}">Our Team</a>
                    <a href="{{ route('contact') }}" class="nav-link px-4 py-2 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('contact') ? 'text-white bg-white/10' : '' }}">Contact</a>
                </div>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center gap-3">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-sm font-medium text-amber-400 hover:text-amber-300 border border-amber-400/30 hover:border-amber-400/60 rounded-lg transition-all duration-200">
                                Admin Panel
                            </a>
                        @endif
                        <span class="text-slate-400 text-sm">Hi, {{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white border border-slate-600 hover:border-slate-400 rounded-lg transition-all duration-200">
                                Sign Out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-slate-300 hover:text-white border border-slate-600 hover:border-slate-400 rounded-lg transition-all duration-200">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white rounded-lg shadow-lg shadow-violet-500/25 hover:shadow-violet-500/40 transition-all duration-200">
                            Get Started
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" class="md:hidden p-2 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden border-t border-white/10 bg-slate-900/95 backdrop-blur-xl">
            <div class="px-4 py-4 space-y-1">
                <a href="{{ route('home') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all">Home</a>
                <a href="{{ route('providers.index') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all">Providers</a>
                <a href="{{ route('about') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all">About</a>
                <a href="{{ route('team') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all">Our Team</a>
                <a href="{{ route('contact') }}" class="block px-4 py-3 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all">Contact</a>
                <div class="pt-3 border-t border-white/10 flex flex-col gap-2">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block text-center px-4 py-3 text-sm font-medium text-amber-400 border border-amber-400/30 rounded-lg">Admin Panel</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full px-4 py-3 text-sm font-medium text-slate-300 border border-slate-600 rounded-lg">Sign Out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-center px-4 py-3 text-sm font-medium text-slate-300 border border-slate-600 rounded-lg">Sign In</a>
                        <a href="{{ route('register') }}" class="block text-center px-4 py-3 text-sm font-semibold bg-gradient-to-r from-violet-600 to-indigo-600 text-white rounded-lg">Get Started</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-white/5 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div class="md:col-span-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">Grand<span class="text-violet-400">Service</span></span>
                    </a>
                    <p class="text-slate-400 text-sm leading-relaxed max-w-xs">
                        Connecting communities with trusted, verified service providers across Kenya and beyond.
                    </p>
                    <p class="text-slate-500 text-xs mt-4 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Nairobi, Kenya
                    </p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4 uppercase tracking-wider">Explore</h4>
                    <ul class="space-y-3">
                        <li><a href="{{ route('providers.index') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Service Providers</a></li>
                        <li><a href="{{ route('about') }}" class="text-slate-400 hover:text-white text-sm transition-colors">About Us</a></li>
                        <li><a href="{{ route('team') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Meet the Team</a></li>
                        <li><a href="{{ route('contact') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4 uppercase tracking-wider">Account</h4>
                    <ul class="space-y-3">
                        @guest
                            <li><a href="{{ route('login') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Sign In</a></li>
                            <li><a href="{{ route('register') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Create Account</a></li>
                        @else
                            <li><a href="{{ route('providers.index') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Browse Providers</a></li>
                            @if(auth()->user()->isAdmin())
                                <li><a href="{{ route('admin.dashboard') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Admin Panel</a></li>
                            @endif
                        @endguest
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-white/5 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-slate-500 text-sm">© {{ date('Y') }} GrandService. All rights reserved.</p>
                <p class="text-slate-600 text-xs">Built with ❤️ for communities across Kenya</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('bg-slate-900/95', 'backdrop-blur-xl', 'border-b', 'border-white/5', 'shadow-xl');
            } else {
                navbar.classList.remove('bg-slate-900/95', 'backdrop-blur-xl', 'border-b', 'border-white/5', 'shadow-xl');
            }
        });

        // Mobile menu
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

    @stack('scripts')
</body>
</html>
