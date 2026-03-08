@extends('layouts.app')

@section('title', 'Meet the Team — GrandService')
@section('meta_description', 'Meet the passionate team behind GrandService, dedicated to connecting communities with quality service providers.')

@section('content')
<div class="pt-20">

    <!-- Hero -->
    <section class="relative py-24 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-indigo-950/30 to-slate-950"></div>
        <div class="absolute top-0 left-1/3 w-96 h-96 bg-violet-600/10 rounded-full blur-3xl"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-violet-400 text-sm font-medium uppercase tracking-widest mb-4">The people behind the platform</p>
            <h1 class="text-5xl sm:text-6xl font-extrabold text-white mb-6" style="font-family: 'Outfit', sans-serif;">
                Meet Our <span class="bg-gradient-to-r from-violet-400 to-indigo-400 bg-clip-text text-transparent">Team</span>
            </h1>
            <p class="text-xl text-slate-400 max-w-2xl mx-auto">
                A passionate group of professionals united by a common goal — making quality services accessible to everyone across Kenya.
            </p>
        </div>
    </section>

    <!-- Team Grid -->
    <section class="py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            @if($members->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($members as $member)
                <div class="group bg-slate-900 border border-white/5 hover:border-violet-500/20 rounded-2xl overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-violet-500/10">
                    <!-- Avatar -->
                    <div class="h-48 bg-gradient-to-br from-violet-900/40 to-indigo-900/40 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20" style="background: radial-gradient(circle at 50% 120%, rgba(139,92,246,0.8), transparent 70%);"></div>
                        @if($member->photo)
                            <img src="{{ asset($member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-violet-600 to-indigo-700 flex items-center justify-center text-4xl font-bold text-white shadow-2xl">
                                {{ strtoupper(substr($member->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-white mb-1">{{ $member->name }}</h3>
                        <p class="text-violet-400 text-sm font-medium mb-3">{{ $member->role }}</p>
                        @if($member->bio)
                        <p class="text-slate-400 text-sm leading-relaxed mb-5 line-clamp-3">{{ $member->bio }}</p>
                        @endif
                        <!-- Social Links -->
                        <div class="flex items-center gap-3 pt-4 border-t border-white/5">
                            @if($member->email)
                            <a href="mailto:{{ $member->email }}" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-violet-600/20 flex items-center justify-center text-slate-400 hover:text-violet-300 transition-all duration-200" title="Email">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </a>
                            @endif
                            @if($member->linkedin)
                            <a href="{{ $member->linkedin }}" target="_blank" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-violet-600/20 flex items-center justify-center text-slate-400 hover:text-violet-300 transition-all duration-200" title="LinkedIn">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>
                            </a>
                            @endif
                            @if($member->twitter)
                            <a href="{{ $member->twitter }}" target="_blank" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-violet-600/20 flex items-center justify-center text-slate-400 hover:text-violet-300 transition-all duration-200" title="Twitter">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 01-3.14 1.53 4.48 4.48 0 00-7.86 3v1A10.66 10.66 0 013 4s-4 9 5 13a11.64 11.64 0 01-7 2c9 5 20 0 20-11.5a4.5 4.5 0 00-.08-.83A7.72 7.72 0 0023 3z"/></svg>
                            </a>
                            @endif
                            @if($member->phone)
                            <a href="tel:{{ $member->phone }}" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-violet-600/20 flex items-center justify-center text-slate-400 hover:text-violet-300 transition-all duration-200" title="Phone">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-20">
                <p class="text-slate-400">Team members coming soon.</p>
            </div>
            @endif
        </div>
    </section>

    <!-- Join Us -->
    <section class="py-20 bg-slate-900/50 border-t border-white/5">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-4" style="font-family: 'Outfit', sans-serif;">Want to Join Our Mission?</h2>
            <p class="text-slate-400 mb-8">We're always looking for passionate people who share our vision. Reach out to us.</p>
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-semibold rounded-xl transition-all duration-300">
                Get in Touch
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </section>
</div>
@endsection
