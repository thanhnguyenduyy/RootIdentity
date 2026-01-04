@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Overview of your digital root accounts and linked platforms.')

@section('content')
<style>
    @keyframes shake-bell {
        0%, 100% { transform: rotate(0deg); }
        10%, 30%, 50%, 70%, 90% { transform: rotate(10deg); }
        20%, 40%, 60%, 80% { transform: rotate(-10deg); }
    }
    .animate-shake-bell {
        animation: shake-bell 2s ease-in-out infinite;
        transform-origin: top center;
    }
    .hover-scale-icon:hover i {
        transform: scale(1.15);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
</style>

<div class="space-y-6 pb-10">
    {{-- Top Stats Section --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        {{-- Root Identities --}}
        <div class="group hover-scale-icon bg-white dark:bg-zinc-800 p-5 rounded-[24px] border border-[#f1f5f9] dark:border-zinc-700 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-[10px] font-bold text-[#94a3b8] dark:text-zinc-500 uppercase tracking-widest mb-1">Root Identities</p>
                <h4 class="text-[26px] font-black text-[#0f172a] dark:text-zinc-100">{{ $rootAccounts->count() }}</h4>
            </div>
            <div class="w-10 h-10 bg-[#0084c8] text-white rounded-[14px] flex items-center justify-center shadow-lg shadow-[#0084c8]/20 transition-all group-hover:bg-[#0073ae]">
                <i class="fa-solid fa-fingerprint text-[18px] transition-transform duration-300"></i>
            </div>
        </div>
        
        {{-- Linked Accounts --}}
        <div class="group hover-scale-icon bg-white dark:bg-zinc-800 p-5 rounded-[24px] border border-[#f1f5f9] dark:border-zinc-700 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-[10px] font-bold text-[#94a3b8] dark:text-zinc-500 uppercase tracking-widest mb-1">Linked Accounts</p>
                <h4 class="text-[26px] font-black text-[#0f172a] dark:text-zinc-100">{{ $linkedAccounts->count() }}</h4>
            </div>
            <div class="w-10 h-10 bg-[#10b981] text-white rounded-[14px] flex items-center justify-center shadow-lg shadow-[#10b981]/20 transition-all group-hover:bg-[#059669]">
                <i class="fa-solid fa-link text-[16px] transition-transform duration-300"></i>
            </div>
        </div>
        
        {{-- Issues Detected --}}
        <div class="group hover-scale-icon bg-white dark:bg-zinc-800 p-5 rounded-[24px] border border-[#f1f5f9] dark:border-zinc-700 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-[10px] font-bold text-[#94a3b8] dark:text-zinc-500 uppercase tracking-widest mb-1">Issues Detected</p>
                <div class="flex items-center gap-2">
                    <h4 class="text-[26px] font-black text-[#0f172a] dark:text-zinc-100">{{ $restrictedCount }}</h4>
                    <span class="text-[9px] font-bold text-[#f43f5e]">Action needed</span>
                </div>
            </div>
            <div class="w-10 h-10 bg-[#f43f5e] text-white rounded-[14px] flex items-center justify-center shadow-lg shadow-[#f43f5e]/20 transition-all group-hover:bg-[#e11d48]">
                <i class="fa-solid fa-triangle-exclamation text-[16px] transition-transform duration-300"></i>
            </div>
        </div>
        
        {{-- Pending Tasks --}}
        <div class="group hover-scale-icon bg-white dark:bg-zinc-800 p-5 rounded-[24px] border border-[#f1f5f9] dark:border-zinc-700 shadow-sm flex items-center justify-between transition-all hover:shadow-md">
            <div>
                <p class="text-[10px] font-bold text-[#94a3b8] dark:text-zinc-500 uppercase tracking-widest mb-1">Pending Tasks</p>
                <h4 class="text-[26px] font-black text-[#0f172a] dark:text-zinc-100">{{ $todos->where('status', 'pending')->count() }}</h4>
            </div>
            <div class="w-10 h-10 bg-[#d97706] text-white rounded-[14px] flex items-center justify-center shadow-lg shadow-[#d97706]/20 transition-all group-hover:bg-[#b45309]">
                <i class="fa-solid fa-list-ul text-[16px] transition-transform duration-300"></i>
            </div>
        </div>
    </div>
    
    {{-- Priority Alert Banner --}}
    @if($latestOverdue)
    <div class="bg-[#fff1f2] dark:bg-rose-950/10 border border-[#fecdd3] dark:border-rose-900/30 rounded-[20px] p-3 flex items-center gap-4 relative overflow-hidden group">
        <div class="w-10 h-10 bg-[#f43f5e] text-white rounded-[14px] flex items-center justify-center flex-shrink-0 shadow-lg shadow-[#f43f5e]/30 relative">
            <i class="fa-solid fa-bell text-[18px] animate-shake-bell"></i>
            <div class="absolute top-2 right-2 w-2 h-2 bg-white rounded-full animate-ping"></div>
            <div class="absolute top-2 right-2 w-2 h-2 bg-white rounded-full"></div>
        </div>
        
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-0.5">
                <span class="text-[9px] font-black text-[#f43f5e] uppercase tracking-[1px]">Critical Security Alert</span>
                <span class="text-[8px] bg-[#f43f5e] text-white px-2 py-0.5 rounded-full font-black tracking-wide">+{{ $overdueTodos->count() }} Tasks Overdue</span>
            </div>
            <h4 class="text-[15px] font-black text-[#f43f5e] dark:text-rose-300 tracking-tight truncate">{{ $latestOverdue->title }}</h4>
        </div>

        <div class="flex items-center gap-4 mr-1">
            <div class="text-right pr-4 border-r border-[#fecdd3] dark:border-rose-900/30 hidden sm:block">
                <p class="text-[9px] font-black text-[#94a3b8] dark:text-zinc-500 uppercase tracking-widest leading-none mb-1">Deadline Passed</p>
                <p class="text-[12px] font-black text-[#f43f5e] dark:text-rose-400 leading-none">{{ $latestOverdue->deadline ? $latestOverdue->deadline->format('Y-m-d') : 'No Date' }}</p>
            </div>
            <a href="{{ route('accounts.show', ['account' => $latestOverdue->root_id, 'tab' => 'todos']) }}" class="w-9 h-9 bg-[#f43f5e] text-white rounded-full flex items-center justify-center shadow-lg shadow-[#f43f5e]/20 hover:scale-110 hover:rotate-12 transition-all cursor-pointer">
                <i class="fa-solid fa-chevron-right text-[11px]"></i>
            </a>
        </div>
    </div>
    @endif
    
    {{-- Main Content Section --}}
    <div class="flex flex-col lg:flex-row gap-6">
        {{-- Platform Distribution --}}
        <div class="flex-1 min-w-0 space-y-6">
            <div class="flex items-center justify-between px-2">
                <h3 class="text-[22px] font-black text-[#0f172a] dark:text-zinc-100 tracking-tight">Platform Distribution</h3>
                <span class="text-[10px] font-black text-slate-400 dark:text-zinc-500 uppercase tracking-[1.5px]">{{ count($platformData) }} Platforms</span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($platformData as $platform => $data)
                <div class="bg-white dark:bg-zinc-800 rounded-[20px] border border-[#e2e8f0] dark:border-zinc-700 p-5 shadow-sm transition-all group">
                    <div class="flex items-center gap-3.5 mb-4">
                        <div class="w-11 h-11 rounded-[12px] bg-[#f8fafc] dark:bg-zinc-900 flex items-center justify-center text-[22px] border border-[#f1f5f9] dark:border-zinc-800 group-hover:bg-[#0084c8]/5 transition-colors">
                            @include('partials.platform-icon', ['platform' => $platform, 'size' => 'text-[22px]'])
                        </div>
                        <div>
                            <h4 class="text-[16px] font-black text-[#0f172a] dark:text-zinc-100 tracking-tight leading-tight">{{ $platform }}</h4>
                            <p class="text-[11px] font-black text-[#0084c8] mt-0.5 tracking-wide">{{ $data['count'] }} accounts</p>
                        </div>
                    </div>
                    <div class="space-y-2">
                        @foreach(array_slice($data['rootIdentifiers'], 0, 3) as $identifier)
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-[9px] text-[#10b981]"></i>
                            <span class="text-[11px] font-bold text-[#64748b] dark:text-zinc-400 truncate tracking-tight">{{ $identifier }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        {{-- Right Sidebar - Restricted / Banned --}}
        <div class="w-full lg:w-[320px] lg:flex-shrink-0">
            <div class="bg-white dark:bg-zinc-800 rounded-[28px] border border-[#e2e8f0] dark:border-zinc-700 p-6 shadow-sm sticky top-10">
                <div class="flex items-center gap-2.5 mb-6 px-1">
                    <div class="w-2 h-2 rounded-full bg-[#f43f5e] animate-pulse"></div>
                    <h3 class="text-[12px] font-black text-[#f43f5e] uppercase tracking-[2px]">Restricted / Banned</h3>
                </div>
                
                <div class="space-y-3">
                    @foreach($restrictedAccounts as $acc)
                    <div class="flex items-center gap-3.5 p-3.5 rounded-[18px] bg-white dark:bg-zinc-900 border border-[#f1f5f9] dark:border-zinc-800 transition-all group">
                        <div class="w-10 h-10 bg-[#f8fafc] dark:bg-zinc-800 rounded-[14px] flex items-center justify-center text-[#94a3b8] dark:text-zinc-500 group-hover:bg-[#fff1f2] dark:group-hover:bg-rose-900/20 group-hover:text-[#f43f5e] transition-colors">
                            @include('partials.type-icon', ['type' => $acc->type, 'size' => 'text-lg'])
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-bold text-[#1e293b] dark:text-zinc-200 truncate">{{ $acc->identifier }}</p>
                            <p class="inline-flex items-center px-1.5 py-0.5 rounded text-[8px] font-black uppercase text-white tracking-wider mt-1 {{ $acc->status === 'banned' ? 'bg-rose-600 shadow-sm' : 'bg-amber-600 shadow-sm' }}">
                                {{ $acc->status }}
                            </p>
                        </div>
                    </div>
                    @endforeach

                    @foreach($restrictedLinked as $linked)
                    <div class="flex items-center gap-3.5 p-3.5 rounded-[18px] bg-white dark:bg-zinc-900 border border-[#f1f5f9] dark:border-zinc-800 transition-all group">
                        <div class="w-10 h-10 bg-[#f8fafc] dark:bg-zinc-800 rounded-[14px] flex items-center justify-center text-[#94a3b8] dark:text-zinc-500 group-hover:bg-[#fff1f2] dark:group-hover:bg-rose-900/20 group-hover:text-[#f43f5e] transition-colors">
                            @include('partials.platform-icon', ['platform' => $linked->platform, 'size' => 'text-lg'])
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-[13px] font-bold text-[#1e293b] dark:text-zinc-200 truncate">{{ $linked->username }}</p>
                            <p class="inline-flex items-center px-1.5 py-0.5 rounded text-[8px] font-black uppercase text-white tracking-wider mt-1 {{ $linked->status === 'banned' ? 'bg-rose-600 shadow-sm' : 'bg-amber-600 shadow-sm' }}">
                                {{ $linked->platform }} • {{ $linked->status }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
