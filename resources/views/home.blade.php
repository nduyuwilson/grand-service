@extends('layouts.app')

@section('title', 'GrandService — Find Trusted Service Providers Near You')
@section('meta_description', 'Discover verified service providers in your area. Legal, healthcare, financial, IT, beauty, and more. Sign up to access contact details.')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-20">
    <!-- Animated Background -->
    <div class="absolute inset-0">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-indigo-950/50 to-slate-950"></div>
        <!-- Glowing orbs -->
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-violet-600/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-indigo-600/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-violet-900/10 rounded-full blur-3xl"></div>
        <!-- Grid pattern -->
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=%2260%22 height=%2260%22 viewBox=%220 0 60 60%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cg fill=%22none%22 fill-rule=%22evenodd%22%3E%3Cg fill=%22%23ffffff%22 fill-opacity=%221%22%3E%3Cpath d=%22M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center py-20">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-violet-500/10 border border-violet-500/20 text-violet-300 text-sm font-medium mb-8 backdrop-blur-sm">
            <span class="w-2 h-2 bg-violet-400 rounded-full animate-pulse"></span>
            Trusted by thousands across Kenya
        </div>

        <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold text-white leading-tight mb-6" style="font-family: 'Outfit', sans-serif;">
            Find the Right
            <span class="block bg-gradient-to-r from-violet-400 via-indigo-400 to-purple-400 bg-clip-text text-transparent">
                Service Provider
            </span>
            Near You
        </h1>

        <p class="text-xl text-slate-400 max-w-2xl mx-auto mb-10 leading-relaxed">
            Browse verified professionals across legal, healthcare, finance, technology, and more.
            <span class="text-violet-300 font-medium">Sign in to unlock contact details</span> and connect directly.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-wrap gap-4 justify-center mb-16">
            <a href="{{ route('providers.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-semibold rounded-xl shadow-2xl shadow-violet-500/30 hover:shadow-violet-500/50 transition-all duration-300 hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Browse Providers
            </a>
            @guest
            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white/5 hover:bg-white/10 text-white font-semibold rounded-xl border border-white/10 hover:border-white/20 transition-all duration-300 hover:-translate-y-0.5 backdrop-blur-sm">
                Create Free Account
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
            @endguest
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-3 gap-6 max-w-lg mx-auto">
            <div class="text-center">
                <div class="text-3xl font-bold text-white">{{ $totalProviders }}+</div>
                <div class="text-slate-400 text-sm mt-1">Providers</div>
            </div>
            <div class="text-center border-x border-white/10">
                <div class="text-3xl font-bold text-white">{{ $categories->count() }}+</div>
                <div class="text-slate-400 text-sm mt-1">Categories</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-white">8+</div>
                <div class="text-slate-400 text-sm mt-1">Counties</div>
            </div>
        </div>
    </div>

    <!-- Scroll indicator -->
    <div class="absolute bottom-10 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 animate-bounce">
        <span class="text-slate-500 text-xs uppercase tracking-widest">Scroll</span>
        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
</section>

<!-- Categories Strip -->
@if($categories->count())
<section class="py-14 bg-slate-900/50 border-y border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <p class="text-slate-400 text-sm uppercase tracking-widest font-medium">Browse by category</p>
        </div>
        <div class="flex flex-wrap gap-3 justify-center">
            @foreach($categories as $cat)
            <a href="{{ route('providers.index', ['category' => $cat]) }}" class="px-5 py-2.5 rounded-full bg-white/5 hover:bg-violet-600/20 border border-white/10 hover:border-violet-500/40 text-slate-300 hover:text-violet-300 text-sm font-medium transition-all duration-200 hover:-translate-y-0.5">
                {{ $cat }}
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Providers -->
@if($featured->count())
<section class="py-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-violet-400 text-sm font-medium uppercase tracking-widest mb-2">Highlighted providers</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-white" style="font-family: 'Outfit', sans-serif;">Featured <span class="text-slate-400">Services</span></h2>
            </div>
            <a href="{{ route('providers.index') }}" class="hidden sm:flex items-center gap-2 text-violet-400 hover:text-violet-300 text-sm font-medium transition-colors">
                View all
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featured as $provider)
            <a href="{{ route('providers.show', $provider) }}" class="group relative bg-slate-900 border border-white/5 hover:border-violet-500/30 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-500/10">
                <!-- Color header bar -->
                <div class="h-2 bg-gradient-to-r from-violet-600 to-indigo-600"></div>
                <div class="p-6">
                    <!-- Category badge -->
                    <span class="inline-block px-3 py-1 text-xs font-semibold text-violet-300 bg-violet-500/10 border border-violet-500/20 rounded-full mb-4">
                        {{ $provider->category }}
                    </span>

                    <h3 class="text-lg font-bold text-white group-hover:text-violet-300 transition-colors mb-2">
                        {{ $provider->name }}
                    </h3>

                    <!-- Location -->
                    <div class="flex items-center gap-1.5 text-slate-400 text-sm mb-3">
                        <svg class="w-3.5 h-3.5 text-violet-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $provider->location }}
                    </div>

                    <p class="text-slate-400 text-sm leading-relaxed line-clamp-3 mb-4">
                        {{ $provider->description }}
                    </p>

                    <!-- Rating -->
                    <div class="flex items-center gap-1.5">
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-3.5 h-3.5 {{ $i <= $provider->rating ? 'text-amber-400' : 'text-slate-700' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <span class="text-slate-500 text-xs">({{ $provider->rating }}.0)</span>

                        <!-- Contact lock icon if not auth -->
                        @guest
                        <div class="ml-auto flex items-center gap-1 text-slate-500 text-xs">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Login for contacts
                        </div>
                        @endguest
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('providers.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white/5 hover:bg-white/10 text-white font-semibold rounded-xl border border-white/10 hover:border-white/20 transition-all duration-300">
                View All Providers
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- How It Works -->
<section class="py-20 bg-slate-900/50 border-y border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <p class="text-violet-400 text-sm font-medium uppercase tracking-widest mb-2">Simple process</p>
            <h2 class="text-3xl sm:text-4xl font-bold text-white" style="font-family: 'Outfit', sans-serif;">How It Works</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center group">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-violet-600/30 to-indigo-600/30 border border-violet-500/20 flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <div class="text-2xl font-bold text-violet-400 mb-1">01</div>
                <h3 class="text-lg font-semibold text-white mb-2">Browse Providers</h3>
                <p class="text-slate-400 text-sm leading-relaxed">Search by category, location, or name. View descriptions and ratings freely — no account needed.</p>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-violet-600/30 to-indigo-600/30 border border-violet-500/20 flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div class="text-2xl font-bold text-violet-400 mb-1">02</div>
                <h3 class="text-lg font-semibold text-white mb-2">Create an Account</h3>
                <p class="text-slate-400 text-sm leading-relaxed">Register for free to unlock full contact details including phone numbers, emails, and websites.</p>
            </div>
            <div class="text-center group">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-violet-600/30 to-indigo-600/30 border border-violet-500/20 flex items-center justify-center mx-auto mb-5 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <div class="text-2xl font-bold text-violet-400 mb-1">03</div>
                <h3 class="text-lg font-semibold text-white mb-2">Connect Directly</h3>
                <p class="text-slate-400 text-sm leading-relaxed">Call, email, or visit them directly. No middlemen, no commissions. Just real connections.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner -->
@guest
<section class="py-20 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="relative rounded-3xl overflow-hidden bg-gradient-to-br from-violet-900/60 to-indigo-900/60 border border-violet-500/20 p-12 text-center backdrop-blur-sm">
            <div class="absolute inset-0 bg-gradient-to-br from-violet-600/10 to-indigo-600/10"></div>
            <div class="absolute top-0 right-0 w-64 h-64 bg-violet-500/10 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4" style="font-family: 'Outfit', sans-serif;">
                    Ready to Connect?
                </h2>
                <p class="text-slate-300 text-lg mb-8">
                    Create your free account and get full access to contact details for all service providers.
                </p>
                <div class="flex flex-wrap gap-4 justify-center">
                    <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-semibold rounded-xl shadow-2xl shadow-violet-500/30 transition-all duration-300 hover:-translate-y-0.5">
                        Get Started for Free
                    </a>
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-xl border border-white/20 transition-all duration-300">
                        Sign In
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endguest

@endsection
