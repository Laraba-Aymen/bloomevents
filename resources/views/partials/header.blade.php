<header x-data="{ mobileOpen: false }" class="fixed top-0 left-0 right-0 z-50 glass transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">

            {{-- Logo --}}
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 lg:w-10 lg:h-10 rounded-full gold-gradient flex items-center justify-center text-white font-bold text-sm lg:text-base">B</div>
                    <span class="font-['Great_Vibes'] text-xl lg:text-2xl gold-text-gradient">BloomEvents</span>
                </a>
            </div>

            {{-- Desktop nav --}}
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">الرئيسية</a>
                <a href="{{ route('home') }}#services" class="px-4 py-2 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">الخدمات</a>
                <a href="{{ url('/gallery') }}" class="px-4 py-2 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">المعرض</a>
                <a href="{{ route('home') }}#contact" class="px-4 py-2 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">اتصل بنا</a>
                <a href="{{ route('booking') }}" class="px-4 py-2 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">حجز</a>
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="hidden lg:inline-block btn-gold text-sm py-2 px-5">تسجيل الدخول</a>
                <button x-on:click="mobileOpen = !mobileOpen" class="lg:hidden text-text-dark p-2">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="mobileOpen" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" class="lg:hidden bg-white/95 backdrop-blur-lg border-t border-border-color">
        <nav class="px-4 py-4 space-y-1">
            <a href="{{ route('home') }}" class="block px-4 py-3 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">الرئيسية</a>
            <a href="{{ route('home') }}#services" class="block px-4 py-3 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">الخدمات</a>
            <a href="{{ url('/gallery') }}" class="block px-4 py-3 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">المعرض</a>
            <a href="{{ route('home') }}#contact" class="block px-4 py-3 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">اتصل بنا</a>
            <a href="{{ route('booking') }}" class="block px-4 py-3 rounded-lg text-text-muted hover:text-gold hover:bg-gold/10 transition-all text-sm font-medium">حجز</a>
            <a href="{{ route('login') }}" class="block px-4 py-3 mt-2 btn-gold text-center text-sm">تسجيل الدخول</a>
        </nav>
    </div>
</header>
