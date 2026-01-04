{{-- Add Todo Modal --}}
<div id="add-todo-modal" class="modal hidden fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/50" onclick="closeModal('add-todo-modal')"></div>
    <div class="relative bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl w-full max-w-md p-6 animate-in zoom-in-95 duration-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-black dark:text-zinc-100">Add Intelligence Task</h3>
            <button onclick="closeModal('add-todo-modal')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>
        
        <form action="{{ route('todos.store', $account->id) }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Task Description</label>
                <input type="text" name="title" required placeholder="e.g. Rotate 2FA Keys" class="w-full bg-slate-100 dark:bg-zinc-800 border-0 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary-500 dark:text-white font-bold">
            </div>
            
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Target Date</label>
                <input type="date" name="deadline" class="w-full bg-slate-100 dark:bg-zinc-800 border-0 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-primary-500 dark:text-white font-bold">
            </div>
            
            <button type="submit" class="w-full bg-[#0084c8] text-white font-black py-4 rounded-2xl hover:bg-[#0073ae] shadow-xl shadow-[#0084c8]/20 transition-all active:scale-95 uppercase tracking-widest text-sm">
                Deploy Task
            </button>
        </form>
    </div>
</div>
