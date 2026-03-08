@php
    $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
    $selectedDays = old('working_days', $provider?->working_days ?? []);
@endphp

@if($errors->any())
<div class="p-4 bg-red-500/10 border border-red-500/20 rounded-xl">
    @foreach($errors->all() as $error)
    <p class="text-red-400 text-sm">{{ $error }}</p>
    @endforeach
</div>
@endif

<div class="bg-slate-900 border border-white/5 rounded-2xl p-6 space-y-5">
    <h3 class="text-white font-semibold border-b border-white/5 pb-3">Basic Information</h3>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Provider Name *</label>
            <input type="text" name="name" value="{{ old('name', $provider?->name) }}" required placeholder="e.g. BrightStar Legal" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Category *</label>
            <input type="text" name="category" value="{{ old('category', $provider?->category) }}" required placeholder="e.g. Legal Services" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-300 mb-2">Description *</label>
        <textarea name="description" rows="4" required placeholder="Describe this service provider..." class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors resize-none">{{ old('description', $provider?->description) }}</textarea>
    </div>
</div>

<div class="bg-slate-900 border border-white/5 rounded-2xl p-6 space-y-5">
    <h3 class="text-white font-semibold border-b border-white/5 pb-3">Location</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">City / Region *</label>
            <input type="text" name="location" value="{{ old('location', $provider?->location) }}" required placeholder="e.g. Nairobi, Kenya" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Street Address</label>
            <input type="text" name="address" value="{{ old('address', $provider?->address) }}" placeholder="e.g. Upper Hill, Nairobi" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Latitude</label>
            <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $provider?->latitude) }}" placeholder="-1.2921" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Longitude</label>
            <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $provider?->longitude) }}" placeholder="36.8219" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
    </div>
</div>

<div class="bg-slate-900 border border-white/5 rounded-2xl p-6 space-y-5">
    <h3 class="text-white font-semibold border-b border-white/5 pb-3">Contact Details</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Phone Number</label>
            <input type="text" name="phone" value="{{ old('phone', $provider?->phone) }}" placeholder="+254 700 000 000" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Email Address</label>
            <input type="email" name="email" value="{{ old('email', $provider?->email) }}" placeholder="info@provider.co.ke" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-sm font-medium text-slate-300 mb-2">Website URL</label>
            <input type="url" name="website" value="{{ old('website', $provider?->website) }}" placeholder="https://www.example.co.ke" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white placeholder-slate-500 text-sm outline-none transition-colors">
        </div>
    </div>
</div>

<div class="bg-slate-900 border border-white/5 rounded-2xl p-6 space-y-5">
    <h3 class="text-white font-semibold border-b border-white/5 pb-3">Hours & Settings</h3>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Opening Time</label>
            <input type="time" name="opening_time" value="{{ old('opening_time', substr($provider?->opening_time ?? '', 0, 5)) }}" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Closing Time</label>
            <input type="time" name="closing_time" value="{{ old('closing_time', substr($provider?->closing_time ?? '', 0, 5)) }}" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white text-sm outline-none transition-colors">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-300 mb-2">Rating (0-5)</label>
            <input type="number" name="rating" min="0" max="5" value="{{ old('rating', $provider?->rating ?? 0) }}" class="w-full px-4 py-3 bg-slate-800 border border-white/10 focus:border-violet-500 rounded-xl text-white text-sm outline-none transition-colors">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-300 mb-3">Working Days</label>
        <div class="flex flex-wrap gap-2">
            @foreach($days as $day)
            <label class="cursor-pointer">
                <input type="checkbox" name="working_days[]" value="{{ $day }}" class="sr-only peer" {{ in_array($day, $selectedDays) ? 'checked' : '' }}>
                <span class="px-3 py-2 rounded-lg text-xs font-medium border transition-all select-none peer-checked:bg-violet-600 peer-checked:border-violet-500 peer-checked:text-white bg-slate-800 border-white/10 text-slate-400 hover:border-white/20">
                    {{ substr($day, 0, 3) }}
                </span>
            </label>
            @endforeach
        </div>
    </div>

    <div class="flex flex-wrap gap-6 pt-2">
        <label class="flex items-center gap-3 cursor-pointer group">
            <div class="relative">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $provider?->is_active ?? true) ? 'checked' : '' }} class="sr-only peer">
                <div class="w-11 h-6 bg-slate-700 peer-checked:bg-violet-600 rounded-full transition-colors"></div>
                <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
            </div>
            <span class="text-sm text-slate-300 group-hover:text-white transition-colors">Active (visible on site)</span>
        </label>

        <label class="flex items-center gap-3 cursor-pointer group">
            <div class="relative">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('is_featured', $provider?->is_featured) ? 'checked' : '' }} class="sr-only peer">
                <div class="w-11 h-6 bg-slate-700 peer-checked:bg-amber-500 rounded-full transition-colors"></div>
                <div class="absolute top-0.5 left-0.5 w-5 h-5 bg-white rounded-full transition-transform peer-checked:translate-x-5"></div>
            </div>
            <span class="text-sm text-slate-300 group-hover:text-white transition-colors">Featured (shown on homepage)</span>
        </label>
    </div>
</div>
