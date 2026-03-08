@extends('layouts.app')
@section('title', 'Create Account — GrandService')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-20">
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-slate-950"></div>
        <div class="absolute top-1/3 right-1/3 w-96 h-96 bg-indigo-600/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/3 left-1/4 w-80 h-80 bg-violet-600/10 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-md">
        <a href="{{ route('home') }}" class="flex items-center justify-center gap-3 mb-8">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-violet-500/30">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            </div>
            <span class="text-xl font-bold text-white">Grand<span class="text-violet-400">Service</span></span>
        </a>

        <div class="bg-slate-900/80 backdrop-blur-xl border border-white/10 rounded-3xl p-8 shadow-2xl">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-white mb-1" style="font-family: 'Outfit', sans-serif;">Create your account</h1>
                <p class="text-slate-400 text-sm">Join free and access all service provider contacts</p>
            </div>

            @if($errors->any())
            <div class="mb-5 p-4 bg-red-500/10 border border-red-500/20 rounded-xl">
                @foreach($errors->all() as $error)
                <p class="text-red-400 text-sm">{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="John Doe"
                        class="w-full px-4 py-3 bg-slate-800 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                        class="w-full px-4 py-3 bg-slate-800 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Min. 8 characters"
                        class="w-full px-4 py-3 bg-slate-800 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-2">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="Repeat password"
                        class="w-full px-4 py-3 bg-slate-800 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
                </div>

                <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-violet-500/25 transition-all duration-300 hover:-translate-y-0.5">
                    Create Account
                </button>
            </form>

            <p class="text-center text-slate-400 text-sm mt-6">
                Already have an account?
                <a href="{{ route('login') }}" class="text-violet-400 hover:text-violet-300 font-medium transition-colors">Sign in</a>
            </p>
        </div>
    </div>
</div>
@endsection
