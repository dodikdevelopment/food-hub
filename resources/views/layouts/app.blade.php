<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodHub - @yield('title', 'Dashboard')</title>
    <meta name="description" content="FoodHub dashboard.">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style type="text/tailwindcss">
        @theme inline {
    --color-primary: var(--primary);
    --color-primary-hover: var(--primary-hover);
    --color-foreground: var(--foreground);
    --color-muted: var(--muted);
    --color-border: var(--border);
    --color-accent-lime: var(--accent-lime);
    --color-accent-teal: var(--accent-teal);
    --color-accent-peach: var(--accent-peach);
    --color-success: var(--success);
    --color-success-light: var(--success-light);
    --color-success-dark: var(--success-dark);
    --color-error: var(--error);
    --color-error-light: var(--error-light);
    --color-error-lighter: var(--error-lighter);
    --color-error-dark: var(--error-dark);
    --color-warning: var(--warning);
    --color-warning-light: var(--warning-light);
    --color-warning-dark: var(--warning-dark);
    --color-info: var(--info);
    --color-info-light: var(--info-light);
    --color-info-dark: var(--info-dark);
    --color-alert: var(--alert);
    --color-alert-light: var(--alert-light);
    --color-alert-dark: var(--alert-dark);
    --color-gray-50: var(--gray-50);
    --color-gray-100: var(--gray-100);
    --color-gray-200: var(--gray-200);
    --color-gray-500: var(--gray-500);
    --color-gray-600: var(--gray-600);
    --color-gray-700: var(--gray-700);
    --font-sans: var(--font-sans);
    --radius-card: 20px;
    --radius-button: 16px;
    --radius-icon: 22px;
  }
  :root {
    --primary: #EF3F09;
    --primary-hover: #d63608;
    --foreground: #0C1C3C;
    --muted: #F7F7F7;
    --border: #DCDEDD;
    --accent-lime: #C5E151;
    --accent-teal: #82D9D7;
    --accent-peach: #FAAC7B;
    --success: #22C55E;
    --success-light: #DCFCE7;
    --success-dark: #166534;
    --error: #EF4444;
    --error-light: #FEE2E2;
    --error-lighter: #FEF2F2;
    --error-dark: #991B1B;
    --warning: #EAB308;
    --warning-light: #FEF9C3;
    --warning-dark: #854D0E;
    --info: #3B82F6;
    --info-light: #DBEAFE;
    --info-dark: #1E40AF;
    --alert: #F97316;
    --alert-light: #FFEDD5;
    --alert-dark: #9A3412;
    --gray-50: #F9FAFB;
    --gray-100: #F3F4F6;
    --gray-200: #E5E7EB;
    --gray-500: #6B7280;
    --gray-600: #4B5563;
    --gray-700: #374151;
    --font-sans: 'Plus Jakarta Sans', sans-serif;
  }
  select {
    @apply appearance-none bg-no-repeat cursor-pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-position: right 10px center;
    padding-right: 40px;
  }
  .scrollbar-hide::-webkit-scrollbar { display: none; }
  .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
</head>

<body class="font-sans bg-white min-h-screen overflow-x-hidden">

    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

    <div class="flex min-h-screen">
        <!-- SIDEBAR -->
        <aside id="sidebar" class="w-64 bg-muted fixed inset-y-0 left-0 flex flex-col z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <!-- Logo Section -->
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center">
                            <i data-lucide="utensils" class="w-7 h-7 text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-foreground text-lg font-bold">FoodHub</h1>
                            <p class="text-foreground text-xs font-normal">Manager Dashboard</p>
                        </div>
                    </div>
                    <button onclick="toggleSidebar()" aria-label="Close sidebar" class="lg:hidden p-2 rounded-lg hover:bg-gray-200 cursor-pointer transition-all duration-200">
                        <i data-lucide="x" class="w-5 h-5 text-gray-600"></i>
                    </button>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-6 py-4 space-y-6 overflow-y-auto">
                <div>
                    <h3 class="text-foreground text-xs font-semibold uppercase tracking-wider mb-3">Main</h3>
                    <div class="space-y-1">
                        <a href="{{ route('dashboard') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('dashboard') ? 'bg-[#276874] text-white' : 'hover:bg-gray-100' }}">
                                <i data-lucide="home" class="w-5 h-5 {{ request()->routeIs('dashboard') ? '' : 'text-gray-600 group-hover:text-primary' }}"></i>
                                <span class="{{ request()->routeIs('dashboard') ? '' : 'text-foreground group-hover:text-primary' }}">Dashboard</span>
                            </div>
                        </a>
                        <!-- Sales Overview links to Dashboard -->
                        <a href="{{ route('dashboard') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('dashboard') ? 'bg-primary text-white' : 'hover:bg-gray-100' }}">
                                <i data-lucide="trending-up" class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-600' }} group-hover:text-white"></i>
                                <span class="{{ request()->routeIs('dashboard') ? 'text-white' : 'text-foreground' }} group-hover:text-primary {{ request()->routeIs('dashboard') ? '!text-white' : '' }}">Sales Overview</span>
                            </div>
                        </a>
                        <a href="{{ route('orders.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('orders.*') ? 'bg-[#276874] text-white' : 'hover:bg-gray-100' }}">
                                <i data-lucide="shopping-bag" class="w-5 h-5 {{ request()->routeIs('orders.*') ? 'text-white' : 'text-gray-600' }} group-hover:text-primary"></i>
                                <span class="{{ request()->routeIs('orders.*') ? 'text-white' : 'text-foreground' }} group-hover:text-primary">Orders</span>
                            </div>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-foreground text-xs font-semibold uppercase tracking-wider mb-3">Management</h3>
                    <div class="space-y-1">
                        <div>
                            <button data-accordion="food-menu" class="flex items-center justify-between w-full px-4 py-3 rounded-card hover:bg-gray-50 cursor-pointer transition-all duration-200 group">
                                <div class="flex items-center gap-2.5">
                                    <i data-lucide="utensils" class="w-5 h-5 text-gray-600 group-hover:text-primary"></i>
                                    <span class="text-foreground group-hover:text-primary">Food Menu</span>
                                </div>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-600 group-hover:text-primary transition-transform duration-200 {{ (request()->routeIs('foods.*') || request()->routeIs('categories.*')) ? 'rotate-180' : '' }}"></i>
                            </button>
                            <div id="food-menu" class="ml-4 mt-2 space-y-1 {{ (request()->routeIs('foods.*') || request()->routeIs('categories.*')) ? '' : 'hidden' }}">
                                <a href="{{ route('foods.index') }}" class="group cursor-pointer">
                                    <div class="px-4 py-2 rounded-card {{ request()->routeIs('foods.index') ? 'bg-primary/10' : 'hover:bg-gray-50' }}">
                                        <span class="{{ request()->routeIs('foods.index') ? 'text-primary font-medium' : 'text-foreground' }} text-sm group-hover:text-primary">All Items</span>
                                    </div>
                                </a>
                                <a href="{{ route('foods.create') }}" class="group cursor-pointer">
                                    <div class="px-4 py-2 rounded-card {{ request()->routeIs('foods.create') ? 'bg-primary/10' : 'hover:bg-gray-50' }}">
                                        <span class="{{ request()->routeIs('foods.create') ? 'text-primary font-medium' : 'text-foreground' }} text-sm group-hover:text-primary">Add New Item</span>
                                    </div>
                                </a>
                                <a href="{{ route('categories.index') }}" class="group cursor-pointer">
                                    <div class="px-4 py-2 rounded-card {{ request()->routeIs('categories.*') ? 'bg-primary/10' : 'hover:bg-gray-50' }}">
                                        <span class="{{ request()->routeIs('categories.*') ? 'text-primary font-medium' : 'text-foreground' }} text-sm group-hover:text-primary">Categories</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <a href="{{ route('restaurants.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('restaurants.*') ? 'bg-gray-100' : 'hover:bg-gray-100' }}">
                                <i data-lucide="store" class="w-5 h-5 text-gray-600 group-hover:text-primary"></i>
                                <span class="text-foreground group-hover:text-primary">Restaurants</span>
                            </div>
                        </a>
                        <a href="{{ route('tables.index') }}" class="group cursor-pointer">
                            <div class="flex items-center gap-2.5 px-4 py-3 rounded-card {{ request()->routeIs('tables.*') ? 'bg-gray-100' : 'hover:bg-gray-100' }}">
                                <i data-lucide="layout-grid" class="w-5 h-5 text-gray-600 group-hover:text-primary"></i>
                                <span class="text-foreground group-hover:text-primary">Table Management</span>
                            </div>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-foreground text-xs font-semibold uppercase tracking-wider mb-3">Settings</h3>
                    <div class="space-y-1">
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="group cursor-pointer">
                                <div class="flex items-center gap-2.5 px-4 py-3 rounded-card hover:bg-gray-100">
                                    <i data-lucide="log-out" class="w-5 h-5 text-gray-600 group-hover:text-primary"></i>
                                    <span class="text-foreground group-hover:text-primary">Logout</span>
                                </div>
                            </a>
                        </form>
                    </div>
                </div>
            </nav>

            <!-- User Profile at Bottom -->
            <div class="px-6 pb-6 mt-auto">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gray-300 rounded-full flex items-center justify-center">
                        <span class="text-lg font-bold text-gray-600">{{ substr(Auth::user()->name ?? 'U', 0, 1) }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-foreground text-base font-semibold truncate">{{ Auth::user()->name ?? 'User' }}</p>
                        <p class="text-foreground text-sm font-normal truncate">{{ Auth::user()->email ?? '' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 lg:ml-64 p-4 md:p-5 bg-white min-h-screen overflow-x-hidden">
            <!-- Mobile Header -->
            <div class="lg:hidden flex items-center justify-between mb-6 bg-muted rounded-card p-4">
                <button onclick="toggleSidebar()" aria-label="Open menu" class="p-2 rounded-lg hover:bg-gray-200 cursor-pointer transition-all duration-200">
                    <i data-lucide="menu" class="w-6 h-6 text-foreground"></i>
                </button>
                <h1 class="text-foreground text-lg font-bold">FoodHub</h1>
                <div class="w-10"></div>
            </div>

            @yield('content')

        </main>
    </div>

    <!-- Page Not Found Modal -->
    <div id="page-not-found-modal" class="fixed inset-0 bg-black/50 z-[100] hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-card p-6 max-w-sm w-full text-center">
            <div class="w-16 h-16 bg-warning-light rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="alert-triangle" class="w-8 h-8 text-warning-dark"></i>
            </div>
            <h3 class="text-foreground text-xl font-bold mb-2">Page Not Available</h3>
            <p class="text-gray-500 text-sm mb-6">This page hasn't been created yet.</p>
            <button onclick="closePageNotFoundModal()" class="w-full px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
                Got it
            </button>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();

            // Accordion toggle
            document.querySelectorAll('[data-accordion]').forEach(button => {
                button.addEventListener('click', function() {
                    const target = document.getElementById(this.dataset.accordion);
                    const chevron = this.querySelector('[data-lucide="chevron-down"]');
                    target.classList.toggle('hidden');
                    chevron.classList.toggle('rotate-180');
                });
            });
        });

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            document.body.classList.toggle('overflow-hidden');
        }

        function closePageNotFoundModal() {
            document.getElementById('page-not-found-modal').classList.add('hidden');
        }
    </script>
    @stack('scripts')
</body>

</html>