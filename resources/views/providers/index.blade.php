@extends('layouts.app')

@section('title', 'Browse Service Providers — GrandService')
@section('meta_description', 'Search and filter trusted service providers by category and location. Sign in to view contact details.')

@section('content')
<div class="pt-28 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Header -->
        <div class="mb-10">
            <p class="text-violet-400 text-sm font-medium uppercase tracking-widest mb-2">Discover</p>
            <h1 class="text-4xl font-bold text-white mb-3" style="font-family: 'Outfit', sans-serif;">Service Providers</h1>
            <p class="text-slate-400">Find trusted professionals near you. {{ auth()->check() ? 'Contact details are visible to all logged-in users.' : 'Sign in to view contact details.' }}</p>
        </div>

        <!-- Login Nudge (guests) -->
        @guest
        <div class="mb-8 flex items-start gap-4 p-4 rounded-xl bg-violet-600/10 border border-violet-500/20">
            <svg class="w-5 h-5 text-violet-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="flex-1">
                <p class="text-violet-200 text-sm font-medium">Contact details are hidden from guests.</p>
                <p class="text-slate-400 text-sm mt-0.5"><a href="{{ route('login') }}" class="text-violet-400 hover:text-violet-300 underline">Sign in</a> or <a href="{{ route('register') }}" class="text-violet-400 hover:text-violet-300 underline">create a free account</a> to view phone numbers, emails, and websites.</p>
            </div>
        </div>
        @endguest

        <!-- Filters -->
        <form method="GET" action="{{ route('providers.index') }}" class="mb-8">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search providers..." class="w-full pl-10 pr-4 py-3 bg-slate-900 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
                </div>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    <select name="category" class="pl-10 pr-8 py-3 bg-slate-900 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white text-sm outline-none transition-colors appearance-none cursor-pointer">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <select name="location" class="pl-10 pr-8 py-3 bg-slate-900 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white text-sm outline-none transition-colors appearance-none cursor-pointer">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-6 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-semibold rounded-xl transition-all duration-200 shrink-0">
                    Search
                </button>
                @if(request()->hasAny(['search','category','location']))
                    <a href="{{ route('providers.index') }}" class="px-6 py-3 bg-white/5 hover:bg-white/10 text-slate-300 font-medium rounded-xl border border-white/10 transition-all duration-200 shrink-0 text-center">
                        Clear
                    </a>
                @endif
            </div>
        </form>

        <!-- Results count -->
        <div class="flex items-center justify-between mb-6">
            <p class="text-slate-400 text-sm">
                Showing <span class="text-white font-medium">{{ $providers->total() }}</span> provider{{ $providers->total() !== 1 ? 's' : '' }}
                @if(request('search')) for "<span class="text-violet-300">{{ request('search') }}</span>"@endif
            </p>
        </div>

        <!-- Providers Grid -->
        @if($providers->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            @foreach($providers as $provider)
            <div class="group bg-slate-900 border border-white/5 hover:border-violet-500/30 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-500/10 flex flex-col">
                <!-- Top bar -->
                <div class="h-1.5 bg-gradient-to-r {{ $provider->is_featured ? 'from-violet-500 to-indigo-500' : 'from-slate-700 to-slate-600' }}"></div>

                <div class="p-6 flex flex-col flex-1">
                    <!-- Header -->
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div>
                            <span class="inline-block px-2.5 py-1 text-xs font-medium text-violet-300 bg-violet-500/10 border border-violet-500/20 rounded-full mb-2">
                                {{ $provider->category }}
                            </span>
                            <h2 class="text-base font-bold text-white group-hover:text-violet-300 transition-colors leading-snug">
                                <a href="{{ route('providers.show', $provider) }}">{{ $provider->name }}</a>
                            </h2>
                        </div>
                        @if($provider->is_featured)
                        <span class="shrink-0 px-2 py-1 text-xs font-semibold text-amber-300 bg-amber-400/10 border border-amber-400/20 rounded-lg">⭐ Featured</span>
                        @endif
                    </div>

                    <!-- Location -->
                    <div class="flex items-center gap-1.5 text-slate-400 text-sm mb-3">
                        <svg class="w-3.5 h-3.5 text-violet-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $provider->location }}
                        @if($provider->address)
                            <span class="text-slate-600">· {{ $provider->address }}</span>
                        @endif
                    </div>

                    <!-- Description -->
                    <p class="text-slate-400 text-sm leading-relaxed line-clamp-3 mb-4 flex-1">{{ $provider->description }}</p>

                    <!-- Hours -->
                   @if($provider->opening_time && $provider->closing_time)
    @php
        // Format opening time safely
        try {
            $openingTime = \Carbon\Carbon::createFromFormat('H:i:s', $provider->opening_time)->format('g:i A');
        } catch (\Exception $e) {
            try {
                $openingTime = \Carbon\Carbon::parse($provider->opening_time)->format('g:i A');
            } catch (\Exception $e) {
                $openingTime = $provider->opening_time;
            }
        }
        
        // Format closing time safely
        try {
            $closingTime = \Carbon\Carbon::createFromFormat('H:i:s', $provider->closing_time)->format('g:i A');
        } catch (\Exception $e) {
            try {
                $closingTime = \Carbon\Carbon::parse($provider->closing_time)->format('g:i A');
            } catch (\Exception $e) {
                $closingTime = $provider->closing_time;
            }
        }
    @endphp
    <div class="flex items-center gap-1.5 text-slate-500 text-xs mb-4">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ $openingTime }} – {{ $closingTime }}
    </div>
@endif

                    <!-- Contact Info (auth only) -->
                    @auth
                    <div class="mt-auto pt-4 border-t border-white/5 space-y-2">
                        @if($provider->phone)
                        <a href="tel:{{ $provider->phone }}" class="flex items-center gap-2 text-sm text-slate-300 hover:text-violet-300 transition-colors">
                            <svg class="w-4 h-4 text-violet-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            {{ $provider->phone }}
                        </a>
                        @endif
                        @if($provider->email)
                        <a href="mailto:{{ $provider->email }}" class="flex items-center gap-2 text-sm text-slate-300 hover:text-violet-300 transition-colors">
                            <svg class="w-4 h-4 text-violet-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ $provider->email }}
                        </a>
                        @endif
                        @if($provider->website)
                        <a href="{{ $provider->website }}" target="_blank" class="flex items-center gap-2 text-sm text-slate-300 hover:text-violet-300 transition-colors">
                            <svg class="w-4 h-4 text-violet-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            Visit Website
                        </a>
                        @endif
                    </div>
                    @else
                    <div class="mt-auto pt-4 border-t border-white/5">
                        <a href="{{ route('login') }}" class="flex items-center gap-2 text-sm text-slate-500 hover:text-violet-400 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Sign in to view contact details
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        {{ $providers->withQueryString()->links() }}

        @else
        <div class="text-center py-20">
            <div class="w-20 h-20 rounded-3xl bg-slate-800 flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <h3 class="text-xl font-semibold text-white mb-2">No providers found</h3>
            <p class="text-slate-400 mb-6">Try adjusting your search filters.</p>
            <a href="{{ route('providers.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-violet-600 hover:bg-violet-500 text-white font-medium rounded-xl transition-colors">
                Clear Filters
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
