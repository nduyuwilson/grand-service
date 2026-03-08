@if($errors->any())
<div class="p-4 bg-red-500/10 border border-red-500/20 rounded-xl">
    @foreach($errors->all() as $error)
    <p class="text-red-400 text-sm">{{ $error }}</p>
    @endforeach
</div>
@endif

<div class="bg-slate-900 border border-white/5 rounded-2xl p-6 space-y-5">
    <h3 class="text-white font-semibold border-b border-white/5 pb-3">Personal Information</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Full Name *</label>
            <input type="text" name="name" value="{{ old('name', $team?->name) }}" required placeholder="Jane Doe" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Role / Position *</label>
            <input type="text" name="role" value="{{ old('role', $team?->role) }}" required placeholder="CEO, Designer, etc." class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-300 mb-2">Bio</label>
        <textarea name="bio" rows="4" placeholder="Brief bio about this team member..." class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors resize-none">{{ old('bio', $team?->bio) }}</textarea>
    </div>
</div>

<div class="bg-slate-900 border border-white/5 rounded-2xl p-6 space-y-5">
    <h3 class="text-white font-semibold border-b border-white/5 pb-3">Contact & Social</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $team?->email) }}" placeholder="jane@grandservice.com" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $team?->phone) }}" placeholder="+254 700 000 000" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">LinkedIn URL</label>
            <input type="url" name="linkedin" value="{{ old('linkedin', $team?->linkedin) }}" placeholder="https://linkedin.com/in/..." class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Twitter / X URL</label>
            <input type="url" name="twitter" value="{{ old('twitter', $team?->twitter) }}" placeholder="https://twitter.com/..." class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
    </div>
</div>

<div class="bg-slate-900 border border-white/5 rounded-2xl p-6 space-y-5">
    <h3 class="text-white font-semibold border-b border-white/5 pb-3">Settings</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Sort Order</label>
            <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $team?->sort_order ?? 0) }}" placeholder="0" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
            <p class="text-slate-600 text-xs mt-1">Lower numbers appear first</p>
        </div>
    </div>

    <label class="flex items-center gap-3 cursor-pointer group">
        <div class="relative">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $team?->is_active ?? true) ? 'checked' : '' }} class="sr-only peer">
            <div class="w-11 h-6 bg-slate-700 peer-checked:bg-violet-600 rounded-full transition-colors"></div>
            <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
        </div>
        <span class="text-sm text-slate-300 group-hover:text-white">Visible on Team page</span>
    </label>
</div>
