{{-- Add Root Account Modal --}}
<div id="add-root-modal" class="modal hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('add-root-modal')"></div>
    <div class="relative bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl w-full max-w-md p-6 animate-in zoom-in-95 duration-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-black dark:text-zinc-100">New Root Identity</h3>
            <button onclick="closeModal('add-root-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        
        <form action="{{ route('accounts.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" id="add-redirect-type" name="redirect_type" value="all">
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Identity Type</label>
                    @include('partials.custom-select', [
                        'name' => 'type',
                        'value' => 'gmail',
                        'options' => [
                            ['value' => 'gmail', 'label' => 'Gmail', 'icon' => 'fa-solid fa-envelope', 'icon_color' => 'text-rose-500'],
                            ['value' => 'phone', 'label' => 'Phone', 'icon' => 'fa-solid fa-mobile-screen', 'icon_color' => 'text-emerald-500'],
                            ['value' => 'apple', 'label' => 'Apple', 'icon' => 'fa-brands fa-apple', 'icon_color' => 'text-slate-900 dark:text-white'],
                            ['value' => 'other', 'label' => 'Other', 'icon' => 'fa-solid fa-user-shield', 'icon_color' => 'text-blue-500'],
                        ]
                    ])
                </div>
                
                <div>
                    <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Status</label>
                    @include('partials.custom-select', [
                        'name' => 'status',
                        'value' => 'active',
                        'options' => [
                            ['value' => 'active', 'label' => 'Active', 'icon' => 'fa-solid fa-circle-check', 'icon_color' => 'text-blue-500'],
                            ['value' => 'restricted', 'label' => 'Restricted', 'icon' => 'fa-solid fa-triangle-exclamation', 'icon_color' => 'text-slate-600 dark:text-slate-400'],
                            ['value' => 'banned', 'label' => 'Banned', 'icon' => 'fa-solid fa-circle-minus', 'icon_color' => 'text-slate-500 dark:text-slate-400'],
                            ['value' => 'inactive', 'label' => 'Inactive', 'icon' => 'fa-solid fa-moon', 'icon_color' => 'text-slate-700 dark:text-slate-500'],
                        ]
                    ])
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Identifier (Email/Phone)</label>
                <input type="text" name="identifier" required placeholder="e.g. johndoe@gmail.com" class="w-full bg-slate-100 dark:bg-zinc-800 border-0 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary-500 dark:text-white font-bold">
            </div>
            
            <div>
                <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-3">Purposes</label>
                <div class="flex flex-wrap gap-2">
                    @foreach(['Personal', 'Work', 'Gaming', 'Finance', 'Social Media', 'Recovery', 'Testing'] as $purpose)
                    <label class="cursor-pointer">
                        <input type="checkbox" name="purposes[]" value="{{ $purpose }}" class="hidden peer">
                        <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider transition-all bg-slate-100 dark:bg-zinc-800 text-slate-500 dark:text-zinc-400 peer-checked:bg-primary-600 peer-checked:text-white peer-checked:shadow-md">
                            {{ $purpose }}
                        </span>
                    </label>
                    @endforeach
                </div>
            </div>
            
            <div>
                <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Brief Summary</label>
                <input type="text" name="notes" placeholder="e.g. Main business identity" class="w-full bg-slate-100 dark:bg-zinc-800 border-0 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary-500 dark:text-white font-medium">
            </div>
            
            <button type="submit" class="w-full bg-[#0084c8] text-white font-black py-4 rounded-2xl shadow-xl shadow-[#0084c8]/20 hover:bg-[#0073ae] transition-all active:scale-95 uppercase tracking-widest text-sm">
                Register Core Identity
            </button>
        </form>
    </div>
</div>
