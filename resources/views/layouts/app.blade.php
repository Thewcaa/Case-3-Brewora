<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — BREWORA' : 'BREWORA — Coffee Shop Management System' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:600,700|plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-100 text-espresso-900 antialiased" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        <!-- Mobile Sidebar Backdrop -->
        <div
            x-cloak
            x-show="sidebarOpen"
            x-transition.opacity.duration.200ms
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-espresso-900/40 backdrop-blur-xs lg:hidden"
        ></div>

        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-40 flex w-72 shrink-0 flex-col border-r border-cream-200 bg-white transition-transform duration-200 ease-out lg:static"
        >
            <div class="flex items-center justify-between border-b border-cream-200/80 px-5 py-5">
                <a href="{{ route('dashboard') }}" class="focus:outline-none">
                    <x-brewora-logo size="md" />
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="rounded-lg p-1.5 text-espresso-500 hover:bg-cream-100 hover:text-espresso-900 lg:hidden"
                    aria-label="Tutup navigasi"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-5">
                <div class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-espresso-500">
                    Operasional Kafe
                </div>
                <nav class="space-y-1.5">
                    @php
                        $navItems = [
                            [
                                'label' => 'Dashboard',
                                'route' => 'dashboard',
                                'active' => request()->routeIs('dashboard'),
                                'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                            ],
                            [
                                'label' => 'Daftar Menu',
                                'route' => 'products.index',
                                'active' => request()->routeIs('products.*'),
                                'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                            ],
                            [
                                'label' => 'Kategori Menu',
                                'route' => 'categories.index',
                                'active' => request()->routeIs('categories.*'),
                                'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
                            ],
                            [
                                'label' => 'Bahan Baku',
                                'route' => 'ingredients.index',
                                'active' => request()->routeIs('ingredients.*'),
                                'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                            ],
                        ];

                        $systemItems = [
                            [
                                'label' => 'Data Terhapus (Trash)',
                                'route' => 'trash.index',
                                'active' => request()->routeIs('trash.*'),
                                'icon' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
                            ],
                            [
                                'label' => 'Akses REST API',
                                'route' => 'api-tokens.index',
                                'active' => request()->routeIs('api-tokens.*'),
                                'icon' => 'M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z',
                            ],
                        ];
                    @endphp

                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @click="sidebarOpen = false"
                            class="group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all {{ $item['active'] ? 'bg-terracotta-500 text-white shadow-sm' : 'text-espresso-700 hover:bg-sage-50 hover:text-sage-700' }}"
                        >
                            <svg class="h-5 w-5 shrink-0 {{ $item['active'] ? 'text-white' : 'text-sage-600 group-hover:text-sage-700' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>

                <div class="mb-2 mt-7 px-3 text-[11px] font-semibold uppercase tracking-wider text-espresso-500">
                    Pemulihan &amp; Integrasi
                </div>
                <nav class="space-y-1.5">
                    @foreach ($systemItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            @click="sidebarOpen = false"
                            class="group flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition-all {{ $item['active'] ? 'bg-terracotta-500 text-white shadow-sm' : 'text-espresso-700 hover:bg-sage-50 hover:text-sage-700' }}"
                        >
                            <svg class="h-5 w-5 shrink-0 {{ $item['active'] ? 'text-white' : 'text-sage-600 group-hover:text-sage-700' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                            </svg>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Sidebar Footer User Profile -->
            <div class="border-t border-cream-200/80 p-4" x-data="{ open: false }">
                <div class="relative">
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex w-full items-center justify-between rounded-2xl bg-cream-100 p-3 text-left transition hover:bg-cream-200/70"
                    >
                        <div class="flex min-w-0 items-center gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-sage-500 text-sm font-bold text-white">
                                {{ strtoupper(substr(auth()->user()->name ?? 'B', 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-espresso-900">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="truncate text-xs text-espresso-500">{{ auth()->user()->email ?? '' }}</p>
                            </div>
                        </div>
                        <svg class="h-4 w-4 shrink-0 text-espresso-500 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        x-cloak
                        x-show="open"
                        @click.outside="open = false"
                        x-transition.origin.bottom
                        class="absolute bottom-full left-0 right-0 z-20 mb-2 rounded-2xl border border-cream-200 bg-white p-2 shadow-lg"
                    >
                        <a href="{{ route('api-tokens.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-medium text-espresso-700 hover:bg-cream-100">
                            Kelola Token API
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-xs font-semibold text-terracotta-600 hover:bg-terracotta-50">
                                Keluar (Logout)
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex min-w-0 flex-1 flex-col">
            <!-- Top Bar -->
            <header class="sticky top-0 z-20 flex items-center justify-between border-b border-cream-200/80 bg-cream-50/90 px-4 py-3.5 backdrop-blur-md sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="inline-flex items-center justify-center rounded-xl border border-cream-200 bg-white p-2 text-espresso-700 shadow-2xs hover:bg-cream-100 lg:hidden"
                        aria-label="Buka menu"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="font-display text-lg font-bold text-espresso-900 sm:text-xl">
                            {{ $heading ?? ($title ?? 'Dashboard') }}
                        </h1>
                        @isset($subheading)
                            <p class="hidden text-xs text-espresso-500 sm:block">{{ $subheading }}</p>
                        @endisset
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <span class="hidden items-center gap-1.5 rounded-full bg-sage-50 px-3 py-1 text-xs font-medium text-sage-700 ring-1 ring-sage-200 sm:inline-flex">
                        <span class="h-2 w-2 rounded-full bg-sage-500"></span>
                        Laragon MySQL Aktif
                    </span>

                    <!-- Quick Dropdown Menu (Alpine.js) -->
                    <div class="relative" x-data="{ quickOpen: false }">
                        <button
                            type="button"
                            @click="quickOpen = !quickOpen"
                            class="inline-flex items-center gap-2 rounded-xl border border-cream-200 bg-white px-3 py-2 text-xs font-semibold text-espresso-700 shadow-2xs hover:bg-cream-100"
                        >
                            <span>Aksi Cepat</span>
                            <svg class="h-3.5 w-3.5 text-espresso-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div
                            x-cloak
                            x-show="quickOpen"
                            @click.outside="quickOpen = false"
                            x-transition.origin.top.right
                            class="absolute right-0 z-30 mt-2 w-48 rounded-2xl border border-cream-200 bg-white p-1.5 shadow-lg"
                        >
                            <a href="{{ route('products.index') }}" class="block rounded-xl px-3 py-2 text-xs font-medium text-espresso-700 hover:bg-sage-50 hover:text-sage-700">Kelola Menu</a>
                            <a href="{{ route('categories.index') }}" class="block rounded-xl px-3 py-2 text-xs font-medium text-espresso-700 hover:bg-sage-50 hover:text-sage-700">Kelola Kategori</a>
                            <a href="{{ route('ingredients.index') }}" class="block rounded-xl px-3 py-2 text-xs font-medium text-espresso-700 hover:bg-sage-50 hover:text-sage-700">Kelola Bahan Baku</a>
                            <a href="{{ route('trash.index') }}" class="block rounded-xl px-3 py-2 text-xs font-medium text-espresso-700 hover:bg-terracotta-50 hover:text-terracotta-600">Buka Trash</a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="mx-auto max-w-7xl">
                    {{ $slot }}
                </div>
            </main>

            <footer class="border-t border-cream-200/70 px-6 py-4 text-center text-xs text-espresso-500 sm:text-left">
                BREWORA &mdash; Crafted Coffee, Thoughtful Moments.
            </footer>
        </div>
    </div>

    <!-- Alpine.js Toast Notifications -->
    <div
        x-data="breworaToast()"
        x-init="
            @if (session('toast'))
                push(@js(session('toast')));
            @endif
        "
        class="pointer-events-none fixed bottom-5 right-5 z-50 flex w-full max-w-sm flex-col gap-2 px-4 sm:px-0"
    >
        <template x-for="toast in toasts" :key="toast.id">
            <div
                x-transition
                class="pointer-events-auto flex items-start justify-between gap-3 rounded-2xl border bg-white p-4 shadow-lg"
                :class="{
                    'border-sage-200 text-espresso-900': toast.type === 'success',
                    'border-terracotta-500/40 text-terracotta-700': toast.type === 'error',
                    'border-cream-300 text-espresso-900': toast.type === 'info'
                }"
            >
                <div class="flex items-start gap-2.5">
                    <span
                        class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full"
                        :class="{
                            'bg-sage-500': toast.type === 'success',
                            'bg-terracotta-500': toast.type === 'error',
                            'bg-espresso-500': toast.type === 'info'
                        }"
                    ></span>
                    <p class="text-sm font-medium leading-snug" x-text="toast.message"></p>
                </div>
                <button type="button" @click="dismiss(toast.id)" class="text-xs text-espresso-500 hover:text-espresso-900">&times;</button>
            </div>
        </template>
    </div>

    @fluxScripts
</body>
</html>
