@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-2 lg:grid-cols-3 gap-5 mb-8">
    @foreach([
        ['label' => 'Total Providers', 'value' => $stats['total_providers'], 'color' => 'from-violet-600 to-indigo-600', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
        ['label' => 'Active Providers', 'value' => $stats['active_providers'], 'color' => 'from-emerald-600 to-teal-600', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
        ['label' => 'Featured', 'value' => $stats['featured_providers'], 'color' => 'from-amber-500 to-orange-600', 'icon' => 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z'],
        ['label' => 'Categories', 'value' => $stats['categories'], 'color' => 'from-pink-600 to-rose-600', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
        ['label' => 'Team Members', 'value' => $stats['team_members'], 'color' => 'from-blue-600 to-cyan-600', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        ['label' => 'Total Users', 'value' => $stats['total_users'], 'color' => 'from-purple-600 to-violet-600', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
    ] as $stat)
    <div class="bg-slate-900 border border-white/5 rounded-2xl p-5 flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $stat['color'] }} flex items-center justify-center shrink-0 shadow-lg">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}"/></svg>
        </div>
        <div>
            <p class="text-2xl font-bold text-white">{{ $stat['value'] }}</p>
            <p class="text-slate-400 text-sm">{{ $stat['label'] }}</p>
        </div>
    </div>
    @endforeach
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-slate-900 border border-white/5 rounded-2xl p-6">
        <h3 class="text-white font-semibold mb-4">Quick Actions</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.providers.create') }}" class="flex items-center gap-3 px-4 py-3 bg-violet-600/10 hover:bg-violet-600/20 border border-violet-500/20 rounded-xl text-violet-300 hover:text-violet-200 text-sm font-medium transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add New Service Provider
            </a>
            <a href="{{ route('admin.team.create') }}" class="flex items-center gap-3 px-4 py-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-slate-300 hover:text-white text-sm font-medium transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                Add Team Member
            </a>
            <a href="{{ route('providers.index') }}" target="_blank" class="flex items-center gap-3 px-4 py-3 bg-white/5 hover:bg-white/10 border border-white/10 rounded-xl text-slate-300 hover:text-white text-sm font-medium transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Preview Public Site
            </a>
        </div>
    </div>

    <!-- Recent Providers -->
    <div class="bg-slate-900 border border-white/5 rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-white font-semibold">Recent Providers</h3>
            <a href="{{ route('admin.providers.index') }}" class="text-violet-400 hover:text-violet-300 text-xs transition-colors">View all →</a>
        </div>
        <div class="space-y-3">
            @forelse($recent as $p)
            <div class="flex items-center justify-between py-2 border-b border-white/5 last:border-0">
                <div class="min-w-0">
                    <p class="text-sm text-white font-medium truncate">{{ $p->name }}</p>
                    <p class="text-xs text-slate-500">{{ $p->category }} · {{ $p->location }}</p>
                </div>
                <span class="ml-3 shrink-0 px-2 py-0.5 rounded-full text-xs {{ $p->is_active ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                    {{ $p->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            @empty
            <p class="text-slate-500 text-sm text-center py-4">No providers yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
