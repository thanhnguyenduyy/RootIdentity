@extends('layouts.app')

@section('title', 'Account Manager')
@section('subtitle', $account->identifier)

@section('content')
<div class="space-y-6 animate-in fade-in duration-300">
    {{-- Navigation Header --}}
    <div class="flex items-center">
        <a 
            href="{{ route('accounts.index') }}"
            class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-zinc-800 text-slate-600 dark:text-zinc-400 font-bold text-sm rounded-xl border border-slate-200 dark:border-zinc-700 hover:bg-primary-50 hover:text-primary-600 dark:hover:bg-zinc-700 dark:hover:text-primary-400 transition-all shadow-sm"
        >
            <i class="fa-solid fa-arrow-left-long"></i>
            Back to List
        </a>
    </div>
    
    {{-- Profile Header Card --}}
    <div class="bg-white dark:bg-zinc-800 rounded-2xl border border-slate-200 dark:border-zinc-700 p-6 shadow-sm flex flex-col md:flex-row items-center gap-6">
        <div class="flex-shrink-0 flex flex-col items-center">
            <div class="w-20 h-20 bg-slate-50 dark:bg-zinc-900 rounded-2xl flex items-center justify-center text-3xl shadow-inner mb-3">
                @include('partials.type-icon', ['type' => $account->type, 'size' => 'text-3xl'])
            </div>
            <div class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider text-white {{ $account->status === 'active' ? 'bg-emerald-500 shadow-lg shadow-emerald-500/20' : ($account->status === 'restricted' ? 'bg-amber-500 shadow-lg shadow-amber-500/20' : ($account->status === 'banned' ? 'bg-rose-500 shadow-lg shadow-rose-500/20' : 'bg-slate-500 shadow-lg shadow-slate-500/20')) }}">
                {{ $account->status }}
            </div>
        </div>

        <div class="flex-1 min-w-0 text-center md:text-left">
            <div class="flex flex-col md:flex-row md:items-center gap-3 mb-2">
                <h2 class="text-2xl font-black text-slate-900 dark:text-zinc-100 truncate">{{ $account->identifier }}</h2>
                <div class="flex flex-wrap justify-center md:justify-start gap-1.5">
                    @foreach($account->purposes ?? [] as $p)
                    <span class="text-[10px] bg-primary-100 dark:bg-primary-900/40 text-primary-700 dark:text-primary-300 px-2 py-0.5 rounded-lg font-bold uppercase border border-primary-200 dark:border-primary-900/50">
                        {{ $p }}
                    </span>
                    @endforeach
                </div>
            </div>
            <div class="flex items-start gap-2 text-slate-500 dark:text-zinc-400 text-sm italic">
                <i class="fa-solid fa-quote-left text-[10px] mt-1 text-slate-300 dark:text-zinc-600"></i>
                <p class="line-clamp-2">{{ $account->notes ?: 'Main identity for organizing personal access.' }}</p>
            </div>
        </div>
    </div>
    
    {{-- Navigation Tabs --}}
    <div class="bg-slate-100/80 dark:bg-zinc-800/50 p-1 rounded-[20px] flex items-center gap-1 overflow-x-auto no-scrollbar border border-slate-200 dark:border-zinc-700/50 min-h-[48px]">
        <a 
            href="{{ route('accounts.show', ['account' => $account->id, 'tab' => 'linked']) }}"
            class="flex items-center gap-2 px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest transition-all whitespace-nowrap {{ $activeTab === 'linked' ? 'bg-[#0084c8] text-white shadow-lg shadow-[#0084c8]/20' : 'text-slate-500 hover:text-slate-700 dark:text-zinc-400 dark:hover:text-zinc-200 hover:bg-white/50 dark:hover:bg-zinc-700/30 font-bold' }}"
        >
            <i class="fa-solid fa-link"></i>
            <span>Linked Accounts</span>
            <span class="text-[9px] px-2 py-0.5 rounded-full {{ $activeTab === 'linked' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-zinc-900 text-slate-600 dark:text-zinc-400 font-black' }}">{{ $account->linkedAccounts->count() }}</span>
        </a>
        <a 
            href="{{ route('accounts.show', ['account' => $account->id, 'tab' => 'todos']) }}"
            class="flex items-center gap-2 px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest transition-all whitespace-nowrap {{ $activeTab === 'todos' ? 'bg-[#0084c8] text-white shadow-lg shadow-[#0084c8]/20' : 'text-slate-500 hover:text-slate-700 dark:text-zinc-400 dark:hover:text-zinc-200 hover:bg-white/50 dark:hover:bg-zinc-700/30 font-bold' }}"
        >
            <i class="fa-solid fa-list-check"></i>
            <span>Task Board</span>
            <span class="text-[9px] px-2 py-0.5 rounded-full {{ $activeTab === 'todos' ? 'bg-white/20 text-white' : 'bg-slate-200 dark:bg-zinc-900 text-slate-600 dark:text-zinc-400 font-black' }}">{{ $account->todos->count() }}</span>
        </a>
        <a 
            href="{{ route('accounts.show', ['account' => $account->id, 'tab' => 'notes']) }}"
            class="flex items-center gap-2 px-5 py-2 rounded-full text-xs font-black uppercase tracking-widest transition-all whitespace-nowrap {{ $activeTab === 'notes' ? 'bg-[#0084c8] text-white shadow-lg shadow-[#0084c8]/20' : 'text-slate-500 hover:text-slate-700 dark:text-zinc-400 dark:hover:text-zinc-200 hover:bg-white/50 dark:hover:bg-zinc-700/30 font-bold' }}"
        >
            <i class="fa-solid fa-note-sticky"></i>
            <span>Intelligence</span>
        </a>
    </div>
    
    {{-- Content Area --}}
    <div class="min-h-[400px]">
        {{-- Linked Accounts Tab --}}
        @if($activeTab === 'linked')
        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg text-slate-900 dark:text-zinc-100">Platform Accounts</h3>
                <button onclick="openModal('add-linked-modal')" class="bg-[#0084c8] text-white text-sm px-5 py-2.5 rounded-xl font-bold hover:bg-[#0073ae] shadow-lg shadow-[#0084c8]/20 transition-all active:scale-95">
                    Link New Account
                </button>
            </div>
            
            @if($account->linkedAccounts->isEmpty())
            <div class="text-center py-20 bg-white dark:bg-zinc-800 rounded-xl border-2 border-dashed border-slate-200 dark:border-zinc-700">
                <i class="fa-solid fa-link-slash text-4xl text-slate-200 dark:text-zinc-700 mb-3"></i>
                <p class="text-slate-500 dark:text-zinc-500 font-medium">No platform accounts linked yet.</p>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($account->linkedAccounts as $linked)
                <div class="bg-white dark:bg-zinc-800 p-4 rounded-xl border border-slate-200 dark:border-zinc-700 group hover:border-[#0084c8] transition-all shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <span class="font-bold text-primary-600 dark:text-primary-400 flex items-center gap-2">
                            @include('partials.platform-icon', ['platform' => $linked->platform])
                            {{ $linked->platform }}
                        </span>
                        <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <button onclick="openEditLinkedModal({{ json_encode($linked) }})" class="p-1.5 text-slate-400 hover:text-primary-600 transition-colors">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </button>
                            <form action="{{ route('linked.destroy', $linked->id) }}" method="POST" onsubmit="return confirm('Remove this link?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 transition-colors">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    <p class="font-bold text-slate-900 dark:text-zinc-100 truncate mb-2">{{ $linked->username }}</p>
                    <span class="inline-block px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wider text-white {{ $linked->status === 'active' ? 'bg-emerald-500 shadow-sm' : ($linked->status === 'restricted' ? 'bg-amber-500 shadow-sm' : ($linked->status === 'banned' ? 'bg-rose-500 shadow-sm' : 'bg-slate-500 shadow-sm')) }}">
                        {{ $linked->status }}
                    </span>
                </div>
                @endforeach
            </div>
            @endif
        </div>
        @endif
        
        {{-- Todos Tab --}}
        @if($activeTab === 'todos')
        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-lg text-slate-900 dark:text-zinc-100">Security Tasks</h3>
                <button onclick="openModal('add-todo-modal')" class="bg-[#0084c8] text-white text-sm px-5 py-2.5 rounded-xl font-bold hover:bg-[#0073ae] shadow-lg shadow-[#0084c8]/20 transition-all active:scale-95">
                    Add Task
                </button>
            </div>
            
            <div class="bg-white dark:bg-zinc-800 rounded-xl border border-slate-200 dark:border-zinc-700 overflow-hidden shadow-sm">
                @if($account->todos->isEmpty())
                <div class="p-20 text-center">
                    <i class="fa-solid fa-check-double text-4xl text-emerald-100 dark:text-emerald-900/20 mb-3"></i>
                    <p class="text-slate-500 dark:text-zinc-500 font-medium">No pending tasks.</p>
                </div>
                @else
                <div class="divide-y divide-slate-100 dark:divide-zinc-700">
                    @foreach($account->todos as $todo)
                    @php $overdue = $todo->isOverdue(); @endphp
                    <div class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-zinc-900 transition-colors">
                        <div class="flex items-center gap-4">
                            <form action="{{ route('todos.toggle', $todo->id) }}" method="POST">
                                @csrf
                                <button 
                                    type="submit"
                                    class="w-6 h-6 rounded-lg border-2 flex items-center justify-center transition-all {{ $todo->status === 'completed' ? 'bg-emerald-500 border-emerald-500 text-white' : ($overdue ? 'border-rose-400 bg-rose-50 dark:bg-rose-950/20' : 'border-slate-200 dark:border-zinc-600') }}"
                                >
                                    @if($todo->status === 'completed')
                                        <i class="fa-solid fa-check text-[10px]"></i>
                                    @elseif($overdue)
                                        <i class="fa-solid fa-exclamation text-[10px] text-rose-500"></i>
                                    @endif
                                </button>
                            </form>
                            <div>
                                <p class="font-bold text-sm {{ $todo->status === 'completed' ? 'line-through text-slate-400 dark:text-zinc-600' : ($overdue ? 'text-rose-600 dark:text-rose-400' : 'text-slate-900 dark:text-zinc-100') }}">
                                    {{ $todo->title }}
                                </p>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <i class="fa-regular fa-calendar text-[10px] {{ $overdue ? 'text-rose-500' : 'text-slate-400 dark:text-zinc-600' }}"></i>
                                    <span class="text-[10px] font-bold uppercase {{ $overdue ? 'text-rose-500' : 'text-slate-500 dark:text-zinc-500' }}">
                                        {{ $todo->deadline ? $todo->deadline->format('Y-m-d') : 'No deadline' }} @if($overdue) — OVERDUE! @endif
                                    </span>
                                </div>
                            </div>
                        </div>
                        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-8 h-8 rounded-lg text-slate-300 dark:text-zinc-600 hover:text-rose-600 transition-all">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </form>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
        @endif
        
        {{-- Notes/Intelligence Tab --}}
        @if($activeTab === 'notes')
        <div class="bg-white dark:bg-zinc-800 rounded-2xl border border-slate-200 dark:border-zinc-700 p-8 min-h-[300px] shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-amber-50 dark:bg-zinc-950 text-amber-500 rounded-xl flex items-center justify-center text-xl">
                        <i class="fa-solid fa-note-sticky"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-black text-slate-900 dark:text-zinc-100">Security Intelligence</h3>
                        <p class="text-xs text-slate-400 dark:text-zinc-500 font-bold uppercase tracking-widest">Confidential Workspace</p>
                    </div>
                </div>
                <button 
                    onclick="toggleIntelEdit()"
                    id="edit-intel-btn"
                    class="flex items-center gap-2 px-4 py-2 bg-slate-100 dark:bg-zinc-900 text-slate-700 dark:text-zinc-300 rounded-xl font-bold text-xs hover:bg-primary-50 hover:text-primary-600 dark:hover:bg-zinc-700 dark:hover:text-primary-400 transition-all border border-transparent dark:border-zinc-700"
                >
                    <i class="fa-solid fa-pen-fancy"></i>
                    Edit Intelligence
                </button>
            </div>

            <div class="flex-1">
                {{-- View Mode --}}
                <div id="intel-view" class="prose dark:prose-invert max-w-none">
                    <p class="whitespace-pre-wrap text-slate-700 dark:text-zinc-300 leading-relaxed font-medium">
                        {{ $account->intelligence ?: 'This secure space is reserved for long-form documentation of this identity.' }}
                    </p>
                </div>
                
                {{-- Edit Mode --}}
                <form id="intel-form" action="{{ route('accounts.update', $account->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('PUT')
                    <textarea
                        name="intelligence"
                        class="w-full h-full min-h-[200px] p-4 bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-700 rounded-xl outline-none focus:ring-2 focus:ring-primary-500 text-slate-900 dark:text-white font-medium transition-all"
                        placeholder="Document recovery procedures, history, and sensitive protocols here..."
                    >{{ $account->intelligence }}</textarea>
                    
                    <div class="flex gap-2 mt-4 justify-end">
                        <button type="button" onclick="toggleIntelEdit()" class="px-4 py-2 text-slate-500 font-bold text-xs hover:text-slate-700">
                            Cancel
                        </button>
                        <button type="submit" class="flex items-center gap-2 px-4 py-2 bg-[#0084c8] text-white rounded-xl font-bold text-xs hover:bg-[#0073ae] shadow-lg shadow-[#0084c8]/20 transition-all active:scale-95">
                            <i class="fa-solid fa-shield-check"></i>
                            Secure Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Add Linked Modal --}}
@include('accounts.partials.add-linked-modal')

{{-- Add Todo Modal --}}
@include('accounts.partials.add-todo-modal')

@push('scripts')
<script>
function toggleIntelEdit() {
    const view = document.getElementById('intel-view');
    const form = document.getElementById('intel-form');
    const btn = document.getElementById('edit-intel-btn');
    
    if (view.classList.contains('hidden')) {
        view.classList.remove('hidden');
        form.classList.add('hidden');
        btn.classList.remove('hidden');
    } else {
        view.classList.add('hidden');
        form.classList.remove('hidden');
        btn.classList.add('hidden');
    }
}

function openEditLinkedModal(linked) {
    document.getElementById('edit-linked-id').value = linked.id;
    updateCustomSelect('edit-linked-platform', linked.platform);
    document.getElementById('edit-linked-username').value = linked.username;
    updateCustomSelect('edit-linked-status', linked.status);
    document.getElementById('edit-linked-form').action = '/linked/' + linked.id;
    openModal('edit-linked-modal');
}
</script>
@endpush
@endsection
