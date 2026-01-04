<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RootID - Dashboard</title>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- App Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Prevent theme flash
        (function() {
            const theme = localStorage.getItem('rim_dark_mode');
            if (theme === 'true' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();

        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#0084c8',
                    }
                }
            }
        }
    </script>
    <style>
        /* Smooth transitions for theme switch but avoid initial flash */
        .theme-transition * { 
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.1s ease !important; 
        }
    </style>
</head>
<body class="bg-[#f0f4f8] dark:bg-zinc-900 font-inter antialiased text-[#1e293b] dark:text-zinc-400 theme-transition">
    <div class="flex h-screen overflow-hidden relative">
        <!-- Sidebar -->
        @include('partials.sidebar')
        
        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto px-6 lg:px-12 py-8 lg:py-10">
            <!-- Mobile Header Bar -->
            <div class="flex lg:hidden items-center justify-between mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center shadow-lg shadow-primary/30">
                        <i class="fa-solid fa-fingerprint text-white text-[14px]"></i>
                    </div>
                    <span class="font-bold text-[#0f172a] dark:text-zinc-200 text-lg tracking-tight">RootID</span>
                </div>
                <button onclick="toggleSidebar()" class="w-10 h-10 bg-white dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 rounded-xl flex items-center justify-center text-slate-500 shadow-sm">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
            </div>

            <!-- Header -->
            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-6 lg:gap-0 mb-10">
                <div>
                    <h1 class="text-[32px] font-bold tracking-tight text-[#0f172a] dark:text-zinc-100">
                        @yield('title', 'Dashboard')
                    </h1>
                    <p class="text-[15px] text-[#64748b] dark:text-zinc-500 mt-1">
                        @yield('subtitle', 'Overview of your digital root accounts and linked platforms.')
                    </p>
                </div>
                
                <!-- Search Bar -->
                <div class="relative group w-full lg:w-auto">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-[#94a3b8] dark:text-zinc-600 text-sm transition-colors group-focus-within:text-primary"></i>
                    <input 
                        type="text" 
                        placeholder="Search identities..."
                        class="w-full lg:w-[320px] pl-11 pr-4 py-2.5 rounded-2xl bg-white dark:bg-zinc-800 border border-[#e2e8f0] dark:border-zinc-700 text-[14px] dark:text-zinc-200 outline-none shadow-sm focus:border-primary focus:ring-4 focus:ring-primary/5 transition-all placeholder:text-[#94a3b8] dark:placeholder:text-zinc-600"
                    >
                </div>
            </div>
            
            <!-- Page Content -->
            @yield('content')
        </main>
    </div>
    
    <!-- App Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('main-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
