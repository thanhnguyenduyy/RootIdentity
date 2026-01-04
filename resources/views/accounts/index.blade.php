@extends('layouts.app')

@section('title', 'Root Identities')
@section('subtitle', 'Manage your core identities across different platforms.')

@section('content')
<div class="space-y-6">
    {{-- Filter & Add Section --}}
    {{-- Filter & Add Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        {{-- Type Tabs Container --}}
        <div class="bg-slate-100/80 dark:bg-zinc-800/50 p-1 rounded-[20px] flex items-center gap-1 overflow-x-auto no-scrollbar border border-slate-200 dark:border-zinc-700/50 min-h-[48px]">
            <a 
                href="{{ route('accounts.index', ['type' => 'all']) }}"
                class="flex items-center gap-2 px-5 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap {{ $type === 'all' ? 'bg-[#0084c8] text-white shadow-lg shadow-[#0084c8]/20' : 'text-slate-500 hover:text-slate-700 dark:text-zinc-400 dark:hover:text-zinc-200 hover:bg-white/50 dark:hover:bg-zinc-700/30' }}"
            >
                All <span class="ml-0.5 text-[10px] px-2 py-0.5 rounded-full {{ $type === 'all' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-zinc-800 text-slate-600 dark:text-zinc-400 font-black' }}">{{ $accounts->count() }}</span>
            </a>
            
            @foreach(['gmail', 'phone', 'apple', 'other'] as $t)
            <a 
                href="{{ route('accounts.index', ['type' => $t]) }}"
                class="flex items-center gap-2 px-5 py-2 rounded-full text-xs font-bold transition-all whitespace-nowrap {{ $type === $t ? 'bg-[#0084c8] text-white shadow-lg shadow-[#0084c8]/20' : 'text-slate-500 hover:text-slate-700 dark:text-zinc-400 dark:hover:text-zinc-200 hover:bg-white/50 dark:hover:bg-zinc-700/30' }}"
            >
                @include('partials.type-icon', ['type' => $t, 'size' => 'text-xs'])
                <span class="capitalize">{{ $t }}</span>
                <span class="ml-0.5 text-[10px] px-2 py-0.5 rounded-full {{ $type === $t ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-zinc-800 text-slate-600 dark:text-zinc-400 font-black' }}">
                    {{ $counts[$t] ?? 0 }}
                </span>
            </a>
            @endforeach
        </div>
        
        {{-- Add Button --}}
        <button 
            onclick="document.getElementById('add-redirect-type').value='{{ $type }}'; openModal('add-root-modal')"
            class="flex items-center justify-center gap-2 bg-[#0084c8] text-white px-6 py-3 rounded-2xl text-sm font-black hover:bg-[#0073ae] shadow-lg shadow-[#0084c8]/20 transition-all active:scale-95 whitespace-nowrap"
        >
            <i class="fa-solid fa-plus text-xs"></i>
            Register Identity
        </button>
    </div>
    
    {{-- Accounts Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($accounts as $acc)
        @php
            $rootLinked = $linkedAccounts->where('root_id', $acc->id);
            $uniquePlatforms = $rootLinked->pluck('platform')->unique();
        @endphp
        <div 
            onclick="window.location='{{ route('accounts.show', $acc->id) }}'"
            class="group bg-white dark:bg-zinc-800 border border-slate-100 dark:border-zinc-700/50 p-6 rounded-2xl hover:shadow-xl hover:shadow-slate-200/50 dark:hover:shadow-none hover:border-[#0084c8]/30 transition-all cursor-pointer relative overflow-hidden"
        >
            {{-- Type Icon --}}
            <div class="w-10 h-10 bg-slate-50 dark:bg-zinc-900 rounded-xl flex items-center justify-center mb-4 group-hover:bg-primary-50 dark:group-hover:bg-zinc-700 transition-colors border border-slate-100 dark:border-zinc-800">
                @include('partials.type-icon', ['type' => $acc->type, 'size' => 'text-lg'])
            </div>
            
            {{-- Identifier --}}
            <h4 class="font-black text-slate-900 dark:text-zinc-100 text-sm truncate mb-3" title="{{ $acc->identifier }}">{{ $acc->identifier }}</h4>
            
            {{-- Status & Platform Icons --}}
            <div class="flex items-center gap-3 flex-wrap mb-4">
                <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider text-white {{ $acc->status === 'active' ? 'bg-emerald-500 shadow-lg shadow-emerald-500/20' : ($acc->status === 'restricted' ? 'bg-amber-500 shadow-lg shadow-amber-500/20' : ($acc->status === 'banned' ? 'bg-rose-500 shadow-lg shadow-rose-500/20' : 'bg-slate-500 shadow-lg shadow-slate-500/20')) }}">
                    {{ $acc->status }}
                </span>
                
                <div class="flex items-center gap-1">
                    @foreach($uniquePlatforms->take(5) as $platform)
                    <div 
                        class="w-5 h-5 rounded bg-slate-50 dark:bg-zinc-900 flex items-center justify-center border border-slate-100 dark:border-zinc-800"
                        title="{{ $platform }}"
                    >
                        @include('partials.platform-icon', ['platform' => $platform, 'size' => 'text-[9px]'])
                    </div>
                    @endforeach
                </div>
            </div>
            
            {{-- Purpose Tags --}}
            <div class="flex flex-wrap gap-1.5 mt-auto">
                @foreach(array_slice($acc->purposes ?? [], 0, 2) as $p)
                <span class="text-[9px] bg-slate-50 dark:bg-zinc-900 text-slate-500 dark:text-zinc-400 px-2 py-0.5 rounded font-bold border border-slate-100 dark:border-zinc-700">
                    {{ $p }}
                </span>
                @endforeach
                @if(count($acc->purposes ?? []) > 2)
                <span class="text-[9px] text-slate-400 dark:text-zinc-500 font-bold">+{{ count($acc->purposes) - 2 }}</span>
                @endif
            </div>

            {{-- Hover Actions --}}
            <div class="absolute top-4 right-4 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-all transform translate-x-2 group-hover:translate-x-0 z-20">
                <button 
                    onclick="event.stopPropagation(); openEditModal({ id: {{ $acc->id }}, type: '{{ $acc->type }}', status: '{{ $acc->status }}', identifier: '{{ addslashes($acc->identifier) }}', notes: '{{ addslashes($acc->notes) }}', purposes: {{ json_encode($acc->purposes) }} }, '{{ $type }}')"
                    class="w-8 h-8 bg-white dark:bg-zinc-900 text-slate-400 dark:text-zinc-500 hover:text-[#0084c8] hover:bg-white dark:hover:bg-zinc-800 rounded-lg flex items-center justify-center shadow-sm border border-slate-100 dark:border-zinc-800 transition-all hover:scale-110 active:scale-95"
                    title="Edit Identity"
                >
                    <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                </button>
                <form action="{{ route('accounts.destroy', $acc->id) }}" method="POST" onsubmit="return confirm('Are you sure? This will remove the identity and all linked accounts.')" onclick="event.stopPropagation();">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="redirect_type" value="{{ $type }}">
                    <button 
                        type="submit"
                        class="w-8 h-8 bg-white dark:bg-zinc-900 text-slate-400 dark:text-zinc-500 hover:text-rose-500 hover:bg-white dark:hover:bg-zinc-800 rounded-lg flex items-center justify-center shadow-sm border border-slate-100 dark:border-zinc-800 transition-all hover:scale-110 active:scale-95"
                        title="Delete Identity"
                    >
                        <i class="fa-solid fa-trash text-[10px]"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Add Root Modal --}}
@include('accounts.partials.add-modal')

{{-- Edit Root Modal --}}
@include('accounts.partials.edit-modal')
@endsection

