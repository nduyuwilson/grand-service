@extends('layouts.admin')
@section('title', 'Edit Team Member')
@section('page_title', 'Edit: ' . $team->name)

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.team.index') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-white text-sm mb-6 transition-colors group">
        <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Back to Team
    </a>

    <form action="{{ route('admin.team.update', $team) }}" method="POST" class="space-y-6">
        @csrf @method('PUT')
        @include('admin.team._form', ['team' => $team])
        <div class="flex gap-3">
            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold rounded-xl transition-all">Save Changes</button>
            <a href="{{ route('admin.team.index') }}" class="px-6 py-3 bg-white/5 text-slate-300 font-medium rounded-xl border border-white/10">Cancel</a>
        </div>
    </form>
</div>
@endsection
