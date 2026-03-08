@extends('layouts.app')

@section('title', 'Contact Us — GrandService')
@section('meta_description', 'Get in touch with the GrandService team. We\'d love to hear from you.')

@section('content')
<div class="pt-20">
    <!-- Hero -->
    <section class="relative py-24 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-indigo-950/30 to-slate-950"></div>
        <div class="absolute bottom-0 left-1/4 w-96 h-96 bg-violet-600/10 rounded-full blur-3xl"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-violet-400 text-sm font-medium uppercase tracking-widest mb-4">We'd love to hear from you</p>
            <h1 class="text-5xl sm:text-6xl font-extrabold text-white mb-6" style="font-family: 'Outfit', sans-serif;">
                Get in <span class="bg-gradient-to-r from-violet-400 to-indigo-400 bg-clip-text text-transparent">Touch</span>
            </h1>
            <p class="text-xl text-slate-400 max-w-xl mx-auto">
                Have a question, feedback, or want to list your service? We're here to help.
            </p>
        </div>
    </section>

    <section class="py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">

                <!-- Contact Info -->
                <div class="lg:col-span-2 space-y-6">
                    <div>
                        <h2 class="text-2xl font-bold text-white mb-2" style="font-family: 'Outfit', sans-serif;">Let's Talk</h2>
                        <p class="text-slate-400 text-sm leading-relaxed">Fill in the form and our team will get back to you within 24 hours. Alternatively, reach us directly.</p>
                    </div>

                    @foreach([
                        ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Our Office', 'value' => 'Upperhill, Nairobi, Kenya'],
                        ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'label' => 'Phone', 'value' => '+254 700 000 000'],
                        ['icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'label' => 'Email', 'value' => 'hello@grandservice.co.ke'],
                    ] as $info)
                    <div class="flex items-start gap-4 p-5 bg-slate-900 border border-white/5 rounded-2xl">
                        <div class="w-10 h-10 rounded-xl bg-violet-600/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @foreach(explode(' ', $info['icon']) as $segment)
                                @endforeach
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $info['icon'] }}"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 uppercase tracking-wide mb-0.5">{{ $info['label'] }}</p>
                            <p class="text-white font-medium text-sm">{{ $info['value'] }}</p>
                        </div>
                    </div>
                    @endforeach

                    <!-- Office Hours -->
                    <div class="p-5 bg-slate-900 border border-white/5 rounded-2xl">
                        <p class="text-xs text-slate-500 uppercase tracking-wide mb-3">Office Hours</p>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-400">Monday – Friday</span>
                                <span class="text-white font-medium">8:00 AM – 5:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Saturday</span>
                                <span class="text-white font-medium">9:00 AM – 1:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400">Sunday</span>
                                <span class="text-slate-500">Closed</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-3">
                    <div class="bg-slate-900 border border-white/5 rounded-3xl p-8">
                        @if(session('success'))
                        <div class="mb-6 flex items-start gap-3 p-4 bg-green-500/10 border border-green-500/20 rounded-xl">
                            <svg class="w-5 h-5 text-green-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-green-300 text-sm">{{ session('success') }}</p>
                        </div>
                        @endif

                        <form action="{{ route('contact.submit') }}" method="POST" class="space-y-5">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Full Name <span class="text-violet-400">*</span></label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Your full name"
                                        class="w-full px-4 py-3 bg-slate-800 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors @error('name') border-red-500 @enderror">
                                    @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email Address <span class="text-violet-400">*</span></label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="your@email.com"
                                        class="w-full px-4 py-3 bg-slate-800 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors @error('email') border-red-500 @enderror">
                                    @error('email')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-medium text-slate-300 mb-2">Subject <span class="text-violet-400">*</span></label>
                                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required placeholder="What's this about?"
                                    class="w-full px-4 py-3 bg-slate-800 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors @error('subject') border-red-500 @enderror">
                                @error('subject')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="message" class="block text-sm font-medium text-slate-300 mb-2">Message <span class="text-violet-400">*</span></label>
                                <textarea name="message" id="message" rows="6" required placeholder="Tell us more..."
                                    class="w-full px-4 py-3 bg-slate-800 border border-white/10 hover:border-white/20 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors resize-none @error('message') border-red-500 @enderror">{{ old('message') }}</textarea>
                                @error('message')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <button type="submit" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-500 hover:to-indigo-500 text-white font-semibold rounded-xl shadow-lg shadow-violet-500/25 hover:shadow-violet-500/40 transition-all duration-300 hover:-translate-y-0.5">
                                Send Message
                                <svg class="inline-block w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
