@extends('layouts.app')

@section('title', 'About Us — GrandService')
@section('meta_description', 'Learn about GrandService — our mission to connect communities with trusted, verified service providers across Kenya.')

@section('content')
<div class="pt-20">

    <!-- Hero -->
    <section class="relative py-24 overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-indigo-950/30 to-slate-950"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-violet-600/10 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <p class="text-violet-400 text-sm font-medium uppercase tracking-widest mb-4">Who we are</p>
                <h1 class="text-5xl sm:text-6xl font-extrabold text-white leading-tight mb-6" style="font-family: 'Outfit', sans-serif;">
                    Empowering Communities Through
                    <span class="bg-gradient-to-r from-violet-400 to-indigo-400 bg-clip-text text-transparent"> Better Connections</span>
                </h1>
                <p class="text-xl text-slate-400 leading-relaxed">
                    GrandService was born from a simple belief: finding a reliable service provider shouldn't be hard. We bridge the gap between quality professionals and the communities that need them.
                </p>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-20 bg-slate-900/50 border-y border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="bg-gradient-to-br from-violet-900/30 to-indigo-900/30 border border-violet-500/20 rounded-3xl p-8">
                    <div class="w-12 h-12 rounded-2xl bg-violet-600/30 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-4" style="font-family: 'Outfit', sans-serif;">Our Mission</h2>
                    <p class="text-slate-300 leading-relaxed">To create a trusted, accessible platform that connects individuals and businesses with verified service providers — making quality services discoverable, transparent, and easy to access for everyone across Kenya.</p>
                </div>
                <div class="bg-gradient-to-br from-indigo-900/30 to-violet-900/30 border border-indigo-500/20 rounded-3xl p-8">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600/30 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h2 class="text-2xl font-bold text-white mb-4" style="font-family: 'Outfit', sans-serif;">Our Vision</h2>
                    <p class="text-slate-300 leading-relaxed">A Kenya where every person can access professional services with confidence, and every service provider — regardless of size — can reach the clients who need them most.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Story -->
    <section class="py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <p class="text-violet-400 text-sm font-medium uppercase tracking-widest mb-2">Our story</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-white" style="font-family: 'Outfit', sans-serif;">How We Started</h2>
            </div>
            <div class="prose prose-invert prose-lg max-w-none">
                <div class="space-y-6 text-slate-400 leading-relaxed">
                    <p>GrandService started in 2022 when our founder experienced first-hand how difficult it was to find a trusted plumber after a burst pipe flooded their Nairobi apartment. Despite hours of searching online, most results were either outdated, fake, or led to unreachable numbers.</p>
                    <p>That frustration became a mission. We built GrandService to solve this problem — a directory where every listing is manually reviewed, contact information is current, and service quality is rated by the community.</p>
                    <p>Today, GrandService serves providers across 8+ counties in Kenya, spanning legal services, healthcare, financial advice, IT, education, landscaping, wellness, and more. Our platform protects contact privacy while ensuring logged-in members have full access to connect with professionals they can trust.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="py-20 bg-slate-900/50 border-y border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <p class="text-violet-400 text-sm font-medium uppercase tracking-widest mb-2">What drives us</p>
                <h2 class="text-3xl sm:text-4xl font-bold text-white" style="font-family: 'Outfit', sans-serif;">Our Core Values</h2>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Trust', 'desc' => 'Every provider is manually verified before appearing on our platform.'],
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Community', 'desc' => 'We exist to serve communities and the professionals within them.'],
                    ['icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z', 'title' => 'Privacy', 'desc' => 'Contact details are protected — only accessible to verified members.'],
                    ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'title' => 'Excellence', 'desc' => 'We continuously improve to deliver the best experience for everyone.'],
                ] as $value)
                <div class="bg-slate-900 border border-white/5 hover:border-violet-500/20 rounded-2xl p-6 text-center transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-2xl bg-violet-600/20 flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $value['icon'] }}"/></svg>
                    </div>
                    <h3 class="text-white font-semibold mb-2">{{ $value['title'] }}</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">{{ $value['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-20 text-center px-4">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-white mb-4" style="font-family: 'Outfit', sans-serif;">Ready to Get Started?</h2>
            <p class="text-slate-400 mb-8">Browse our directory and connect with trusted professionals near you today.</p>
            <div class="flex flex-wrap gap-4 justify-center">
                <a href="{{ route('providers.index') }}" class="px-8 py-4 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-semibold rounded-xl transition-all duration-300">Browse Providers</a>
                <a href="{{ route('team') }}" class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white font-semibold rounded-xl border border-white/10 transition-all duration-300">Meet the Team</a>
            </div>
        </div>
    </section>

</div>
@endsection
