<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'BREWORA — Coffee Shop Management System' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fraunces:600,700|plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-cream-100 text-espresso-900 antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        <!-- Brand Story Panel (Desktop) -->
        <aside class="relative hidden w-full flex-col justify-between overflow-hidden bg-sage-700 p-10 text-white lg:flex lg:w-5/12 xl:w-[44%]">
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-sage-600/50 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-terracotta-500/20 blur-2xl"></div>

            <div class="relative z-10">
                <x-brewora-logo size="lg" :inverted="true" />
            </div>

            <div class="relative z-10 my-auto max-w-md space-y-6 py-12">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-cream-100 ring-1 ring-white/15">
                    Specialty Coffee Management
                </span>
                <h1 class="font-display text-4xl font-bold leading-tight text-white">
                    Kelola Menu, Racikan, dan Stok Kedai Kopi dalam Satu Ruang Tenang.
                </h1>
                <p class="text-sm leading-relaxed text-sage-100/90">
                    BREWORA membantu barista dan pengelola kafe memantau ketersediaan menu, persediaan biji kopi hingga sirup, serta mencatat perubahan stok secara akurat.
                </p>

                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <div class="text-xs font-medium text-sage-100">Kontrol Menu</div>
                        <div class="mt-1 font-display text-lg font-semibold text-white">Real-time Livewire</div>
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <div class="text-xs font-medium text-sage-100">Pantau Bahan</div>
                        <div class="mt-1 font-display text-lg font-semibold text-white">Alert Stok Menipis</div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex items-center justify-between text-xs text-sage-100/80">
                <span>&copy; {{ date('Y') }} BREWORA Coffee System</span>
                <span>Crafted Coffee, Thoughtful Moments.</span>
            </div>
        </aside>

        <!-- Auth Form Area -->
        <main class="flex flex-1 flex-col items-center justify-center p-6 sm:p-10">
            <div class="mb-8 lg:hidden">
                <x-brewora-logo size="md" />
            </div>

            <div class="w-full max-w-md rounded-3xl border border-cream-200 bg-white p-7 shadow-sm sm:p-9">
                {{ $slot }}
            </div>
        </main>
    </div>

    @fluxScripts
</body>
</html>
