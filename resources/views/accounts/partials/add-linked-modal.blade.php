{{-- Add Linked Account Modal --}}
<div id="add-linked-modal" class="modal hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('add-linked-modal')"></div>
    <div class="relative bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl w-full max-w-md p-6 animate-in zoom-in-95 duration-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-black dark:text-zinc-100">Secure Link Platform</h3>
            <button onclick="closeModal('add-linked-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        
        <form action="{{ route('linked.store', $account->id) }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Select Platform</label>
                @include('partials.custom-select', [
                    'name' => 'platform',
                    'value' => 'Facebook',
                    'options' => [
                        ['value' => 'Facebook', 'label' => 'Facebook', 'icon' => 'fa-brands fa-facebook', 'icon_color' => 'text-blue-600'],
                        ['value' => 'TikTok', 'label' => 'TikTok', 'icon' => 'fa-brands fa-tiktok', 'icon_color' => 'text-slate-900 dark:text-white'],
                        ['value' => 'Instagram', 'label' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'icon_color' => 'text-pink-600'],
                        ['value' => 'Twitter', 'label' => 'Twitter', 'icon' => 'fa-brands fa-x-twitter', 'icon_color' => 'text-slate-900 dark:text-white'],
                        ['value' => 'LinkedIn', 'label' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin', 'icon_color' => 'text-blue-700'],
                        ['value' => 'YouTube', 'label' => 'YouTube', 'icon' => 'fa-brands fa-youtube', 'icon_color' => 'text-red-600'],
                        ['value' => 'Snapchat', 'label' => 'Snapchat', 'icon' => 'fa-brands fa-snapchat', 'icon_color' => 'text-yellow-500'],
                        ['value' => 'Discord', 'label' => 'Discord', 'icon' => 'fa-brands fa-discord', 'icon_color' => 'text-indigo-500'],
                        ['value' => 'Telegram', 'label' => 'Telegram', 'icon' => 'fa-brands fa-telegram', 'icon_color' => 'text-sky-500'],
                        ['value' => 'WhatsApp', 'label' => 'WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'icon_color' => 'text-emerald-500'],
                        ['value' => 'Github', 'label' => 'Github', 'icon' => 'fa-brands fa-github', 'icon_color' => 'text-slate-900 dark:text-white'],
                        ['value' => 'AWS', 'label' => 'AWS', 'icon' => 'fa-brands fa-aws', 'icon_color' => 'text-orange-500'],
                        ['value' => 'Google Cloud', 'label' => 'Google Cloud', 'icon' => 'fa-brands fa-google', 'icon_color' => 'text-blue-500'],
                        ['value' => 'Slack', 'label' => 'Slack', 'icon' => 'fa-brands fa-slack', 'icon_color' => 'text-purple-600'],
                        ['value' => 'Binance', 'label' => 'Binance', 'icon' => 'fa-solid fa-coins', 'icon_color' => 'text-yellow-500'],
                    ]
                ])
            </div>
            
            <div>
                <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Username / Handle</label>
                <input type="text" name="username" required placeholder="e.g. @cyber_guardian" class="w-full bg-slate-100 dark:bg-zinc-800 border-0 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary-500 dark:text-white font-bold">
            </div>
            
            <div>
                <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Operational Status</label>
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
            
            <button type="submit" class="w-full bg-[#0084c8] text-white font-black py-4 rounded-2xl hover:bg-[#0073ae] shadow-xl shadow-[#0084c8]/20 active:scale-95 transition-all uppercase tracking-widest text-sm">
                Initialize Link
            </button>
        </form>
    </div>
</div>

{{-- Edit Linked Account Modal --}}
<div id="edit-linked-modal" class="modal hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('edit-linked-modal')"></div>
    <div class="relative bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl w-full max-w-md p-6 animate-in zoom-in-95 duration-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-black dark:text-zinc-100">Update Link</h3>
            <button onclick="closeModal('edit-linked-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        
        <form id="edit-linked-form" action="" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit-linked-id" name="id">
            
            <div>
                <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Select Platform</label>
                @include('partials.custom-select', [
                    'name' => 'platform',
                    'id' => 'edit-linked-platform',
                    'value' => 'Facebook',
                    'options' => [
                        ['value' => 'Facebook', 'label' => 'Facebook', 'icon' => 'fa-brands fa-facebook', 'icon_color' => 'text-blue-600'],
                        ['value' => 'TikTok', 'label' => 'TikTok', 'icon' => 'fa-brands fa-tiktok', 'icon_color' => 'text-slate-900 dark:text-white'],
                        ['value' => 'Instagram', 'label' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'icon_color' => 'text-pink-600'],
                        ['value' => 'Twitter', 'label' => 'Twitter', 'icon' => 'fa-brands fa-x-twitter', 'icon_color' => 'text-slate-900 dark:text-white'],
                        ['value' => 'LinkedIn', 'label' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin', 'icon_color' => 'text-blue-700'],
                        ['value' => 'YouTube', 'label' => 'YouTube', 'icon' => 'fa-brands fa-youtube', 'icon_color' => 'text-red-600'],
                        ['value' => 'Snapchat', 'label' => 'Snapchat', 'icon' => 'fa-brands fa-snapchat', 'icon_color' => 'text-yellow-500'],
                        ['value' => 'Discord', 'label' => 'Discord', 'icon' => 'fa-brands fa-discord', 'icon_color' => 'text-indigo-500'],
                        ['value' => 'Telegram', 'label' => 'Telegram', 'icon' => 'fa-brands fa-telegram', 'icon_color' => 'text-sky-500'],
                        ['value' => 'WhatsApp', 'label' => 'WhatsApp', 'icon' => 'fa-brands fa-whatsapp', 'icon_color' => 'text-emerald-500'],
                        ['value' => 'Github', 'label' => 'Github', 'icon' => 'fa-brands fa-github', 'icon_color' => 'text-slate-900 dark:text-white'],
                        ['value' => 'AWS', 'label' => 'AWS', 'icon' => 'fa-brands fa-aws', 'icon_color' => 'text-orange-500'],
                        ['value' => 'Google Cloud', 'label' => 'Google Cloud', 'icon' => 'fa-brands fa-google', 'icon_color' => 'text-blue-500'],
                        ['value' => 'Slack', 'label' => 'Slack', 'icon' => 'fa-brands fa-slack', 'icon_color' => 'text-purple-600'],
                        ['value' => 'Binance', 'label' => 'Binance', 'icon' => 'fa-solid fa-coins', 'icon_color' => 'text-yellow-500'],
                    ]
                ])
            </div>
            
            <div>
                <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Username / Handle</label>
                <input type="text" name="username" id="edit-linked-username" required placeholder="e.g. @cyber_guardian" class="w-full bg-slate-100 dark:bg-zinc-800 border-0 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary-500 dark:text-white font-bold">
            </div>
            
            <div>
                <label class="block text-xs font-black text-slate-400 dark:text-zinc-500 uppercase tracking-widest mb-2">Operational Status</label>
                @include('partials.custom-select', [
                    'name' => 'status',
                    'id' => 'edit-linked-status',
                    'value' => 'active',
                    'options' => [
                        ['value' => 'active', 'label' => 'Active', 'icon' => 'fa-solid fa-circle-check', 'icon_color' => 'text-blue-500'],
                        ['value' => 'restricted', 'label' => 'Restricted', 'icon' => 'fa-solid fa-triangle-exclamation', 'icon_color' => 'text-slate-600 dark:text-slate-400'],
                        ['value' => 'banned', 'label' => 'Banned', 'icon' => 'fa-solid fa-circle-minus', 'icon_color' => 'text-slate-500 dark:text-slate-400'],
                        ['value' => 'inactive', 'label' => 'Inactive', 'icon' => 'fa-solid fa-moon', 'icon_color' => 'text-slate-700 dark:text-slate-500'],
                    ]
                ])
            </div>
            
            <button type="submit" class="w-full bg-[#0084c8] text-white font-black py-4 rounded-2xl hover:bg-[#0073ae] shadow-xl shadow-[#0084c8]/20 active:scale-95 transition-all uppercase tracking-widest text-sm">
                Save Update
            </button>
        </form>
    </div>
</div>
