{{-- Sidebar Navigation - Matches screenshot exactly --}}
<aside id="main-sidebar" class="fixed inset-y-0 left-0 w-64 bg-white dark:bg-zinc-800 border-r border-[#e2e8f0] dark:border-zinc-700 flex flex-col h-screen shrink-0 z-50 transition-transform duration-300 transform -translate-x-full lg:translate-x-0 lg:static lg:z-20">
    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 lg:hidden hidden z-[-1]" onclick="toggleSidebar()"></div>
    
    <!-- Logo & Close Section -->
    <div class="p-8 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center shadow-lg shadow-primary/30">
                <i class="fa-solid fa-fingerprint text-white text-[20px]"></i>
            </div>
            <span class="font-bold text-[#0f172a] dark:text-zinc-200 text-[20px] tracking-tight">RootID</span>
        </div>
        <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-slate-600">
            <i class="fa-solid fa-xmark text-xl"></i>
        </button>
    </div>
    
    <!-- Navigation -->
    <nav class="flex-1 px-4 space-y-1.5 mt-2">
        <a 
            href="{{ route('dashboard') }}" 
            class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-sm transition-all {{ request()->routeIs('dashboard') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/20' : 'text-[#64748b] dark:text-zinc-400 hover:bg-[#f8fafc] dark:hover:bg-zinc-700 font-medium' }}"
        >
            <i class="fa-solid fa-chart-pie w-5 text-center text-[16px]"></i>
            <span>Dashboard</span>
        </a>
        
        <a 
            href="{{ route('accounts.index') }}" 
            class="flex items-center gap-3.5 px-4 py-3 rounded-xl text-sm transition-all {{ request()->routeIs('accounts.*') ? 'bg-primary text-white font-semibold shadow-md shadow-primary/20' : 'text-[#64748b] dark:text-zinc-400 hover:bg-[#f8fafc] dark:hover:bg-zinc-700 font-medium' }}"
        >
            <i class="fa-solid fa-id-card-clip w-5 text-center text-[16px]"></i>
            <span>Identities</span>
        </a>
    </nav>
    
    <!-- Footer Actions -->
    <div class="px-4 pb-4 space-y-1 mt-auto">
        <button 
            id="theme-toggle"
            onclick="toggleDarkMode()" 
            class="w-full flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-sm font-medium text-[#64748b] dark:text-zinc-400 hover:bg-[#f8fafc] dark:hover:bg-zinc-700 transition-all"
        >
            <i class="fa-solid fa-moon w-5 text-center text-[16px] dark:hidden"></i>
            <i class="fa-solid fa-sun w-5 text-center text-[16px] hidden dark:inline-block text-amber-500"></i>
            <span class="dark:hidden">Dark Mode</span>
            <span class="hidden dark:inline-block">Light Mode</span>
        </button>
        
        <a 
            href="{{ route('export') }}" 
            class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-sm font-medium text-[#64748b] dark:text-zinc-400 hover:bg-[#f8fafc] dark:hover:bg-zinc-700 transition-all"
        >
            <i class="fa-solid fa-file-export w-5 text-center text-[16px]"></i>
            <span>Export Data</span>
        </a>
        
        <form action="{{ route('import') }}" method="POST" enctype="multipart/form-data" id="import-form">
            @csrf
            <label class="flex items-center gap-3.5 px-4 py-2.5 rounded-xl text-sm font-medium text-[#64748b] dark:text-zinc-400 hover:bg-[#f8fafc] dark:hover:bg-zinc-700 transition-all cursor-pointer">
                <i class="fa-solid fa-file-import w-5 text-center text-[16px]"></i>
                <span>Import Data</span>
                <input type="file" name="file" accept=".json" class="hidden" onchange="document.getElementById('import-form').submit()">
            </label>
        </form>
    </div>
    
    <!-- User Section -->
    <div class="px-4 py-6 border-t border-[#f1f5f9] dark:border-zinc-700">
        <div class="flex items-center gap-3.5 px-2">
            <div class="w-10 h-10 bg-[#f1f5f9] dark:bg-zinc-900 rounded-full flex items-center justify-center border-2 border-white dark:border-zinc-800 shadow-sm flex-shrink-0">
                <span class="text-[14px] font-bold text-[#94a3b8] dark:text-zinc-300">SA</span>
            </div>
            <div>
                <p class="text-[14px] font-bold text-[#0f172a] dark:text-zinc-200 leading-tight">System Admin</p>
                <p class="text-[10px] text-[#94a3b8] dark:text-zinc-500 font-bold uppercase tracking-widest mt-0.5">Security Mode</p>
            </div>
        </div>
    </div>
</aside>
