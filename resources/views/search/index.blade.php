@extends('layouts.app')

@section('title', 'Search Results')
@section('subtitle', 'Showing results for "' . $query . '"')

@section('content')
<div class="space-y-6">
    {{-- Root Accounts --}}
    <h2 class="text-xl font-semibold mb-4 dark:text-zinc-300">Root Accounts</h2>
    
    @if($rootAccounts->isEmpty())
    <p class="text-slate-500 dark:text-zinc-500">No root accounts found.</p>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($rootAccounts as $acc)
        @php
            $rootLinked = $allLinkedAccounts->where('root_id', $acc->id);
            $uniquePlatforms = $rootLinked->pluck('platform')->unique();
        @endphp
        <a 
            href="{{ route('accounts.show', $acc->id) }}"
            class="bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 p-5 rounded-2xl shadow-sm hover:shadow-md hover:border-primary-500/50 transition-all"
        >
            <div class="flex items-start gap-4 mb-3">
                <div class="w-10 h-10 bg-slate-50 dark:bg-zinc-900 rounded-lg flex items-center justify-center">
                    @include('partials.type-icon', ['type' => $acc->type])
                </div>
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-slate-900 dark:text-zinc-200 truncate">{{ $acc->identifier }}</h4>
                    <div class="inline-block px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider {{ $acc->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $acc->status }}
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>
    @endif
    
    {{-- Linked Accounts --}}
    <h2 class="text-xl font-semibold mb-4 mt-8 dark:text-zinc-300">Linked Accounts</h2>
    
    @if($linkedAccounts->isEmpty())
    <p class="text-slate-500 dark:text-zinc-500">No linked accounts found.</p>
    @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($linkedAccounts as $linked)
        <div class="bg-white dark:bg-zinc-800 p-4 rounded-xl border border-slate-200 dark:border-zinc-700 shadow-sm flex items-center justify-between">
            <div>
                <div class="font-semibold text-slate-900 dark:text-zinc-200">{{ $linked->platform }}</div>
                <div class="text-sm text-slate-500 dark:text-zinc-400">{{ $linked->username }}</div>
            </div>
            <a 
                href="{{ route('accounts.show', $linked->root_id) }}"
                class="text-primary-600 dark:text-primary-400 text-sm font-medium hover:underline"
            >
                Go to Root
            </a>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection
