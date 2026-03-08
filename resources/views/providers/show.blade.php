@extends('layouts.app')

@section('title', $serviceProvider->name . ' — GrandService')
@section('meta_description', 'View details and contact information for ' . $serviceProvider->name . ' in ' . $serviceProvider->location)

@section('content')
<div class="pt-28 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Back -->
        <a href="{{ route('providers.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-white text-sm mb-8 transition-colors group">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Providers
        </a>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-slate-900 border border-white/5 rounded-2xl overflow-hidden">
                    <div class="h-2 bg-gradient-to-r from-violet-600 to-indigo-600"></div>
                    <div class="p-8">
                        <div class="flex flex-wrap items-start gap-4 justify-between mb-4">
                            <div>
                                <span class="inline-block px-3 py-1 text-xs font-semibold text-violet-300 bg-violet-500/10 border border-violet-500/20 rounded-full mb-3">
                                    {{ $serviceProvider->category }}
                                </span>
                                <h1 class="text-3xl font-bold text-white" style="font-family: 'Outfit', sans-serif;">{{ $serviceProvider->name }}</h1>
                            </div>
                            @if($serviceProvider->is_featured)
                            <span class="px-3 py-1.5 text-sm font-semibold text-amber-300 bg-amber-400/10 border border-amber-400/20 rounded-xl">⭐ Featured</span>
                            @endif
                        </div>

                        <!-- Rating -->
                        <div class="flex items-center gap-2 mb-5">
                            <div class="flex items-center gap-0.5">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-4 h-4 {{ $i <= $serviceProvider->rating ? 'text-amber-400' : 'text-slate-700' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>
                            <span class="text-slate-400 text-sm">{{ $serviceProvider->rating }}.0 rating</span>
                        </div>

                        <p class="text-slate-300 leading-relaxed">{{ $serviceProvider->description }}</p>
                    </div>
                </div>

                <!-- Working Days -->
                <!-- Working Days -->
@if($serviceProvider->working_days)
<div class="bg-slate-900 border border-white/5 rounded-2xl p-6">
    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        Working Hours
    </h3>
    <div class="flex flex-wrap gap-2 mb-4">
        @php $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday']; @endphp
        @foreach($days as $day)
            <span class="px-3 py-1.5 rounded-lg text-xs font-medium {{ in_array($day, $serviceProvider->working_days ?? []) ? 'bg-violet-600/20 text-violet-300 border border-violet-500/30' : 'bg-slate-800 text-slate-600 border border-transparent' }}">
                {{ substr($day, 0, 3) }}
            </span>
        @endforeach
    </div>
    
    {{-- Working Hours Display --}}
    @if($serviceProvider->opening_time && $serviceProvider->closing_time)
        @php
            // Format opening time safely
            try {
                $openingTime = \Carbon\Carbon::createFromFormat('H:i:s', $serviceProvider->opening_time)->format('g:i A');
            } catch (\Exception $e) {
                try {
                    $openingTime = \Carbon\Carbon::parse($serviceProvider->opening_time)->format('g:i A');
                } catch (\Exception $e) {
                    $openingTime = $serviceProvider->opening_time;
                }
            }
            
            // Format closing time safely
            try {
                $closingTime = \Carbon\Carbon::createFromFormat('H:i:s', $serviceProvider->closing_time)->format('g:i A');
            } catch (\Exception $e) {
                try {
                    $closingTime = \Carbon\Carbon::parse($serviceProvider->closing_time)->format('g:i A');
                } catch (\Exception $e) {
                    $closingTime = $serviceProvider->closing_time;
                }
            }
        @endphp
        <p class="text-slate-400 text-sm flex items-center gap-2">
            <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ $openingTime }} – {{ $closingTime }}
        </p>
    @else
        <p class="text-slate-500 text-sm italic">Hours not specified</p>
    @endif
</div>
@endif
            </div>

            <!-- Side Panel -->
            <div class="space-y-5">
                <!-- Location Card -->
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-6">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Location
                    </h3>
                    <p class="text-white font-medium">{{ $serviceProvider->location }}</p>
                    @if($serviceProvider->address)
                    <p class="text-slate-400 text-sm mt-1">{{ $serviceProvider->address }}</p>
                    @endif

                    @if($serviceProvider->latitude && $serviceProvider->longitude)
                    <a href="https://www.google.com/maps?q={{ $serviceProvider->latitude }},{{ $serviceProvider->longitude }}" target="_blank" class="mt-4 w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-violet-600/20 hover:bg-violet-600/30 text-violet-300 text-sm font-medium rounded-xl border border-violet-500/20 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        View on Google Maps
                    </a>
                    @endif
                </div>

                <!-- Contact Card -->
                <div class="bg-slate-900 border border-white/5 rounded-2xl p-6">
                    <h3 class="text-white font-semibold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        Contact Details
                    </h3>

                    @auth
                    <div class="space-y-3">
                        @if($serviceProvider->phone)
                        <a href="tel:{{ $serviceProvider->phone }}" class="flex items-center gap-3 p-3 rounded-xl bg-white/5 hover:bg-violet-600/10 hover:border-violet-500/20 border border-transparent transition-all duration-200 group">
                            <div class="w-8 h-8 rounded-lg bg-violet-600/20 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-wide">Phone</p>
                                <p class="text-white text-sm font-medium group-hover:text-violet-300 transition-colors">{{ $serviceProvider->phone }}</p>
                            </div>
                        </a>
                        @endif

                        @if($serviceProvider->email)
                        <a href="mailto:{{ $serviceProvider->email }}" class="flex items-center gap-3 p-3 rounded-xl bg-white/5 hover:bg-violet-600/10 border border-transparent transition-all duration-200 group">
                            <div class="w-8 h-8 rounded-lg bg-violet-600/20 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-wide">Email</p>
                                <p class="text-white text-sm font-medium group-hover:text-violet-300 transition-colors">{{ $serviceProvider->email }}</p>
                            </div>
                        </a>
                        @endif

                        @if($serviceProvider->website)
                        <a href="{{ $serviceProvider->website }}" target="_blank" class="flex items-center gap-3 p-3 rounded-xl bg-white/5 hover:bg-violet-600/10 border border-transparent transition-all duration-200 group">
                            <div class="w-8 h-8 rounded-lg bg-violet-600/20 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 uppercase tracking-wide">Website</p>
                                <p class="text-white text-sm font-medium group-hover:text-violet-300 transition-colors">Visit Site →</p>
                            </div>
                        </a>
                        @endif

                        @if(!$serviceProvider->phone && !$serviceProvider->email && !$serviceProvider->website)
                        <p class="text-slate-500 text-sm text-center py-4">No contact details available.</p>
                        @endif
                    </div>
                    @else
                    <div class="text-center py-6">
                        <div class="w-14 h-14 rounded-2xl bg-slate-800 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-7 h-7 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <p class="text-slate-400 text-sm mb-4">Contact details are only visible to registered members.</p>
                        <a href="{{ route('login') }}" class="block w-full text-center px-4 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-sm font-semibold rounded-xl mb-2">Sign In to View</a>
                        <a href="{{ route('register') }}" class="block w-full text-center px-4 py-3 bg-white/5 hover:bg-white/10 text-slate-300 text-sm font-medium rounded-xl border border-white/10 transition-all">Create Free Account</a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
