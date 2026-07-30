<!DOCTYPE html>
<html lang="ar" dir="rtl" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BloomEvents')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full overflow-hidden" style="font-family: 'Cairo', sans-serif;">
<div class="grain-texture h-full flex" x-data="adminLayout()" x-init="init()" style="background-color: hsl(var(--background));">

    {{-- Sidebar --}}
    <aside class="h-full flex flex-col shrink-0 transition-all duration-300 z-50" x-bind:class="open ? 'w-60' : 'w-0 lg:w-16'" style="background-color: hsl(var(--sidebar-background)); border-left: 1px solid hsl(var(--sidebar-border));">
        {{-- Logo --}}
        <div class="h-14 flex items-center px-4 shrink-0" style="border-bottom: 1px solid hsl(var(--sidebar-border));">
            <div class="flex items-center gap-2.5 overflow-hidden">
                <div class="w-7 h-7 rounded-md gold-gradient flex items-center justify-center text-white text-xs font-bold shrink-0">B</div>
                <span class="text-sm font-bold whitespace-nowrap" x-show="open" style="color: hsl(var(--sidebar-foreground));">BloomEvents</span>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-0.5 custom-scrollbar">
            <a href="/admin/dashboard" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-dashboard')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span x-show="open" class="whitespace-nowrap">الرئيسية</span>
            </a>
            <a href="/admin/bookings" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-bookings')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span x-show="open" class="whitespace-nowrap">الحجوزات</span>
            </a>
            <a href="/admin/wilayas" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-wilayas')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span x-show="open" class="whitespace-nowrap">الولايات</span>
            </a>
            <a href="/admin/event-types" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-event-types')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                <span x-show="open" class="whitespace-nowrap">المناسبات</span>
            </a>
            <a href="/admin/decorations" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-decorations')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                <span x-show="open" class="whitespace-nowrap">الديكورات</span>
            </a>
            <a href="/admin/daily-limits" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-daily-limits')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span x-show="open" class="whitespace-nowrap">الحدود اليومية</span>
            </a>
            <a href="/admin/day-availability" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-day-availability')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span x-show="open" class="whitespace-nowrap">التوفر</span>
            </a>
            <a href="/admin/header-footer" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-header-footer')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                <span x-show="open" class="whitespace-nowrap">الرأس والتذييل</span>
            </a>
            <a href="/admin/pages" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-pages')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span x-show="open" class="whitespace-nowrap">الصفحات</span>
            </a>
            <a href="/admin/home-sections" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors @yield('active-home-sections')">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                <span x-show="open" class="whitespace-nowrap">تحرير الرئيسية</span>
            </a>
        </nav>

        {{-- Logout --}}
        <div class="px-3 py-3 shrink-0" style="border-top: 1px solid hsl(var(--sidebar-border));">
            <a href="#" x-on:click.prevent="localStorage.clear(); window.location.href='/'" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm transition-colors hover:bg-accent hover:text-accent-foreground" style="color: hsl(var(--sidebar-foreground));">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span x-show="open" class="whitespace-nowrap">تسجيل الخروج</span>
            </a>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 flex flex-col h-full overflow-hidden">
        {{-- Toggle --}}
        <div class="lg:hidden fixed bottom-4 right-4 z-50">
            <button x-on:click="toggle" class="w-10 h-10 rounded-full shadow-lg flex items-center justify-center" style="background-color: hsl(var(--primary)); color: hsl(var(--primary-foreground));">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        {{-- Header --}}
        <header class="h-14 shrink-0 flex items-center justify-between px-4 lg:px-6 bg-card" style="border-bottom: 1px solid hsl(var(--border));">
            <div class="flex items-center gap-3">
                <button x-on:click="toggle" class="hidden lg:flex w-8 h-8 items-center justify-center rounded-md hover:bg-accent transition-all text-muted-foreground">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <nav class="text-sm flex items-center gap-1.5 text-muted-foreground">
                    <span class="font-medium text-foreground">BloomEvents</span>
                    <span>/</span>
                    <span>@yield('page-title', 'لوحة التحكم')</span>
                </nav>
            </div>
            <div class="flex items-center gap-2">
                <a href="/" target="_blank" class="w-8 h-8 flex items-center justify-center rounded-md hover:bg-accent transition-all text-muted-foreground">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 overflow-y-auto p-4 lg:p-6 bg-background">
            @hasSection('page-header')
                <div class="mb-6">
                    <h1 class="text-lg font-bold text-foreground">@yield('page-title')</h1>
                    @hasSection('page-description')
                        <p class="text-sm text-muted-foreground mt-0.5">@yield('page-description')</p>
                    @endif
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('adminLayout', () => ({
            open: true,
            init() { this.open = localStorage.getItem('sidebarOpen') !== 'false'; },
            toggle() { this.open = !this.open; localStorage.setItem('sidebarOpen', this.open); },
        }));
    });
</script>
@stack('scripts')
</body>
</html>
