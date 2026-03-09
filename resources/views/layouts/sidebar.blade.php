<div x-data="{ open: false }" class="relative flex min-h-screen">
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="open" 
         x-transition:enter="transition-opacity ease-linear duration-300" 
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100" 
         x-transition:leave="transition-opacity ease-linear duration-300" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0" 
         @click="open = false"
         class="fixed inset-0 z-20 bg-gray-900/50 lg:hidden"></div>

    <!-- Sidebar -->
    <aside x-show="true" 
           :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-30 w-64 bg-indigo-900 text-white transition-transform duration-300 ease-in-out shadow-2xl">
        
        <!-- Logo Section -->
        <div class="flex items-center justify-between h-20 px-6 bg-indigo-950/50 border-b border-indigo-800">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                <x-application-logo class="w-10 h-10 fill-current text-white" />
                <span class="text-xl font-black tracking-tighter uppercase">Frenzy<span class="text-indigo-400">Bite</span></span>
            </a>
            <button @click="open = false" class="lg:hidden text-indigo-300 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="mt-6 px-4 space-y-1">
            <p class="text-[10px] font-bold text-indigo-400 uppercase tracking-widest px-3 mb-2">Main Menu</p>
            
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-indigo-700 text-white shadow-lg shadow-indigo-950/50' : 'text-indigo-100 hover:bg-indigo-800 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Dashboard
            </a>

            <div x-data="{ expanded: {{ request()->routeIs('inventory.*') ? 'true' : 'false' }} }">
                <button @click="expanded = !expanded" 
                        class="flex items-center justify-between w-full px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('inventory.*') ? 'text-white' : 'text-indigo-100 hover:bg-indigo-800 hover:text-white' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        Inventory
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="expanded" x-collapse class="ml-10 mt-1 space-y-1">
                    <a href="{{ route('inventory.products.index') }}" class="block px-4 py-2 text-xs font-medium {{ request()->routeIs('inventory.products.*') ? 'text-white' : 'text-indigo-300 hover:text-white' }}">Products</a>
                    <a href="{{ route('inventory.stock-movements.index') }}" class="block px-4 py-2 text-xs font-medium {{ request()->routeIs('inventory.stock-movements.*') ? 'text-white' : 'text-indigo-300 hover:text-white' }}">Stock Movements</a>
                </div>
            </div>

            <div x-data="{ expanded: {{ request()->routeIs('accounting.*') ? 'true' : 'false' }} }">
                <button @click="expanded = !expanded" 
                        class="flex items-center justify-between w-full px-4 py-3 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('accounting.*') ? 'text-white' : 'text-indigo-100 hover:bg-indigo-800 hover:text-white' }}">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Accounting
                    </div>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="expanded ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="expanded" x-collapse class="ml-10 mt-1 space-y-1">
                    <a href="{{ route('accounting.sales.index') }}" class="block px-4 py-2 text-xs font-medium {{ request()->routeIs('accounting.sales.*') ? 'text-white' : 'text-indigo-300 hover:text-white' }}">Sales Register</a>
                    <a href="{{ route('accounting.expenses.index') }}" class="block px-4 py-2 text-xs font-medium {{ request()->routeIs('accounting.expenses.*') ? 'text-white' : 'text-indigo-300 hover:text-white' }}">Expenses</a>
                    <a href="{{ route('accounting.cashflow.index') }}" class="block px-4 py-2 text-xs font-medium {{ request()->routeIs('accounting.cashflow.*') ? 'text-white' : 'text-indigo-300 hover:text-white' }}">Cashflow</a>
                </div>
            </div>
        </nav>

        <!-- User Section (Bottom) -->
        <div class="absolute bottom-0 w-full p-4 bg-indigo-950/30 border-t border-indigo-800">
            <div class="flex items-center px-4 py-3 bg-indigo-800/50 rounded-2xl border border-indigo-700/50">
                <div class="w-8 h-8 rounded-full bg-indigo-500 flex items-center justify-center text-xs font-bold text-white uppercase tracking-tighter">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
                <div class="ml-3 overflow-hidden">
                    <p class="text-sm font-bold truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-indigo-400 truncate uppercase tracking-tighter">{{ Auth::user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-2 text-xs font-bold text-indigo-300 hover:text-white transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout System
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col min-w-0 bg-gray-50 lg:ml-64">
        <!-- Top Bar (Mobile Only) -->
        <header class="lg:hidden flex items-center justify-between h-16 px-6 bg-white border-b border-gray-100">
            <button @click="open = true" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
            <span class="text-sm font-black text-indigo-900 uppercase">FrenzyBite</span>
            <div class="w-6"></div>
        </header>

        <!-- Page Header (Dynamic) -->
        @isset($header)
            <header class="bg-white border-b border-gray-100">
                <div class="max-w-7xl mx-auto py-8 px-6 lg:px-10">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Page Content -->
        <div class="flex-1 px-6 lg:px-10">
            {{ $slot }}
        </div>
    </main>
</div>
