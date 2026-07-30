@extends('layouts.app')

@section('title', 'BloomEvents | ديكور الأفراح والمناسبات في الجزائر')
@section('description', 'أفضل ديكور للأفراح والمناسبات في الجزائر - زفاف، خطوبة، حفلات')

@section('content')

{{-- ===================== HERO ===================== --}}
<section x-data="heroSection()" x-init="init()" class="relative min-h-screen flex items-center overflow-hidden" x-bind:style="{ background: bgStyle }">
    <div class="absolute inset-0" x-bind:style="{ opacity: overlayOpacity }" style="background: url('data:image/svg+xml,%3Csvg width='60' height='60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 0 L60 30 L30 60 L0 30 Z' fill='%23C5A065' /%3E%3C/svg%3E') repeat; background-size: 60px;"></div>
    <div x-show="imageUrl" class="absolute inset-0 bg-cover bg-center" x-bind:style="{ backgroundImage: 'url(' + imageUrl + ')' }"></div>
    <div class="absolute inset-0" x-bind:style="{ backgroundColor: overlayColor, opacity: overlayOpacity }"></div>
    <div class="relative z-10 max-w-5xl mx-auto px-4 lg:px-8 w-full py-20">
        <div class="max-w-3xl mx-auto text-center">
            <span x-show="badge" class="inline-block px-5 py-1.5 rounded-full border border-gold/30 text-gold-light text-xs tracking-widest mb-8 bg-gold/5" x-text="badge"></span>
            <h1 x-html="titleHtml" class="text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-6 leading-tight"></h1>
            <p class="text-gray-400 text-lg md:text-xl mb-10 max-w-2xl mx-auto leading-relaxed" x-text="description"></p>
            <div class="flex items-center justify-center gap-4 flex-wrap">
                <a x-bind:href="btnUrl" class="btn-gold text-base px-10 py-4 shadow-xl shadow-gold/20" x-text="btnText"></a>
                <a href="#services" class="inline-flex items-center gap-2 border border-white/20 text-white px-8 py-4 rounded-xl font-semibold hover:bg-gold hover:border-gold hover:text-white transition-all text-base">اكتشف خدماتنا</a>
            </div>
        </div>
    </div>
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <svg class="w-5 h-5 text-gold/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
    </div>
</section>

{{-- ===================== SERVICES (3 icon cards) ===================== --}}
<section id="services" class="py-24 lg:py-32">
    <div class="max-w-6xl mx-auto px-4 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold font-semibold text-sm tracking-[0.2em]">— ما نقدمه —</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-text-dark mt-4 mb-4">خدمات الديكور</h2>
            <p class="text-gray-400 max-w-xl mx-auto">نقدم مجموعة متكاملة من خدمات الديكور لجميع المناسبات، بلمسة عصرية وأنيقة</p>
        </div>

        <div x-data="{ services: [] }" x-init="fetch('/api/event-types').then(r => r.json()).then(d => { services = d.data || d })" class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <template x-for="(service, idx) in services" :key="service.id">
                <div class="group bg-white rounded-3xl p-10 text-center shadow-lg border border-border-color hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="w-20 h-20 mx-auto mb-8 rounded-2xl gold-gradient/10 flex items-center justify-center text-4xl group-hover:gold-gradient group-hover:text-white transition-all duration-300" x-text="service.icon || ['💍','🎓','🎉','🎊','🌟','🎭'][idx % 6]"></div>
                    <h3 class="text-xl font-bold text-text-dark mb-3" x-text="service.nameAr || service.name"></h3>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6" x-text="service.description || 'ديكورات راقية تناسب مناسبتك.'"></p>
                    <div class="pt-4 border-t border-border-color/50">
                        <span x-show="service.basePrice" class="text-gold font-bold text-lg" x-text="service.basePrice.toLocaleString() + ' دج'"></span>
                        <span x-show="!service.basePrice" class="text-gray-400 text-sm">قابل للتفاوض</span>
                    </div>
                </div>
            </template>
            <template x-if="services.length === 0">
                <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white rounded-3xl p-10 text-center shadow-lg border border-border-color">
                        <div class="w-20 h-20 mx-auto mb-8 rounded-2xl gold-gradient flex items-center justify-center text-white text-4xl">💍</div>
                        <h3 class="text-xl font-bold text-text-dark mb-3">حفلات الزفاف</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">ديكورات زفاف فاخرة تجعل يومك الخاص لا يُنسى.</p>
                    </div>
                    <div class="bg-white rounded-3xl p-10 text-center shadow-lg border border-border-color">
                        <div class="w-20 h-20 mx-auto mb-8 rounded-2xl gold-gradient flex items-center justify-center text-white text-4xl">🎓</div>
                        <h3 class="text-xl font-bold text-text-dark mb-3">حفلات التخرج</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">احتفل بتخرجك بديكور مميز يليق بإنجازك.</p>
                    </div>
                    <div class="bg-white rounded-3xl p-10 text-center shadow-lg border border-border-color">
                        <div class="w-20 h-20 mx-auto mb-8 rounded-2xl gold-gradient flex items-center justify-center text-white text-4xl">⭐</div>
                        <h3 class="text-xl font-bold text-text-dark mb-3">المناسبات الخاصة</h3>
                        <p class="text-gray-400 text-sm leading-relaxed">ننظم جميع مناسباتك بديكورات مميزة واحترافية.</p>
                    </div>
                </div>
            </template>
        </div>
        <div class="text-center mt-14">
            <a href="{{ route('booking') }}" class="btn-gold px-10 py-4">احجز ديكورك الآن</a>
        </div>
    </div>
</section>

{{-- ===================== ABOUT + STATS ===================== --}}
<section x-data="aboutSection()" x-init="init()" class="py-24 lg:py-32 bg-white">
    <div class="max-w-6xl mx-auto px-4 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="text-gold font-semibold text-sm tracking-[0.2em]" x-text="badge"></span>
                <h2 class="text-3xl lg:text-4xl font-bold text-text-dark mt-4 mb-6" x-html="titleHtml"></h2>
                <p class="text-gray-400 leading-relaxed mb-6" x-text="paragraph1"></p>
                <p class="text-gray-400 leading-relaxed mb-10" x-show="paragraph2" x-text="paragraph2"></p>
                <div class="grid grid-cols-2 gap-5">
                    <template x-for="(feature, i) in features" :key="i">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl gold-gradient/10 flex items-center justify-center text-gold shrink-0 text-lg" x-text="feature.icon || '✦'"></div>
                            <div>
                                <p class="font-bold text-text-dark" x-text="feature.title"></p>
                                <p class="text-gray-400 text-sm" x-text="feature.desc"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-6">
                <div class="rounded-3xl gold-gradient p-10 text-center">
                    <p class="text-5xl font-bold text-white" x-data="{ count: 0 }" x-init="let i = setInterval(() => { if (count < 500) { count += 5 } else { clearInterval(i) } }, 20)" x-text="count + '+'"></p>
                    <p class="text-white/70 text-sm mt-3">مناسبة منظمة</p>
                </div>
                <div class="rounded-3xl bg-[#1a1a2e] p-10 text-center">
                    <p class="text-5xl font-bold text-white">15+</p>
                    <p class="text-gray-400 text-sm mt-3">ولاية</p>
                </div>
                <div class="rounded-3xl bg-[#1a1a2e] p-10 text-center">
                    <p class="text-5xl font-bold text-white">8+</p>
                    <p class="text-gray-400 text-sm mt-3">سنوات خبرة</p>
                </div>
                <div class="rounded-3xl gold-gradient p-10 text-center">
                    <p class="text-5xl font-bold text-white" x-data="{ count: 0 }" x-init="let i = setInterval(() => { if (count < 300) { count += 3 } else { clearInterval(i) } }, 20)" x-text="count + '+'"></p>
                    <p class="text-white/70 text-sm mt-3">عميل سعيد</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===================== DECORATIONS (Party Sets) ===================== --}}
<section class="py-24 lg:py-32">
    <div class="max-w-6xl mx-auto px-4 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold font-semibold text-sm tracking-[0.2em]">— باقات الديكور —</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-text-dark mt-4 mb-4">اختر باقتك المفضلة</h2>
            <p class="text-gray-400 max-w-xl mx-auto">باقات ديكور متنوعة تناسب جميع الأذواق والميزانيات</p>
        </div>

        <div x-data="{ decorations: [] }" x-init="fetch('/api/decorations').then(r => r.json()).then(d => { decorations = (d.data || d).slice(0, 6) })" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <template x-for="dec in decorations" :key="dec.id">
                <div class="bg-white rounded-3xl overflow-hidden shadow-lg border border-border-color group hover:shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="h-56 gold-gradient/10 flex items-center justify-center relative overflow-hidden">
                        <span x-show="dec.isPopular" class="absolute top-4 right-4 z-10 bg-gold text-white text-xs px-4 py-1.5 rounded-full font-semibold shadow-lg">الأكثر مبيعاً</span>
                        <img x-show="dec.image_url" x-bind:src="dec.image_url" class="w-full h-full object-cover group-hover:scale-110 transition-all duration-500">
                        <span x-show="!dec.image_url" class="text-6xl opacity-50">🖼️</span>
                    </div>
                    <div class="p-7">
                        <div class="flex items-center justify-between mb-1">
                            <h3 class="text-lg font-bold text-text-dark" x-text="dec.nameAr || dec.name"></h3>
                            <span class="text-sm text-gray-400" x-text="dec.category || ''"></span>
                        </div>
                        <p class="text-gray-400 text-sm mb-5 leading-relaxed" x-text="dec.description || 'ديكور راقي'"></p>
                        <div class="flex items-center justify-between pt-4 border-t border-border-color/50">
                            <span class="text-gold font-bold text-lg" x-text="dec.price ? dec.price.toLocaleString() + ' دج' : 'قابل للتفاوض'"></span>
                            <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 text-gold font-semibold text-sm hover:gap-3 transition-all">احجز ←</a>
                        </div>
                    </div>
                </div>
            </template>
            <template x-if="decorations.length === 0">
                <div class="lg:col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="bg-white rounded-3xl overflow-hidden shadow-lg border border-border-color">
                        <div class="h-56 gold-gradient/20 flex items-center justify-center text-6xl">🏛️</div>
                        <div class="p-7">
                            <h3 class="text-lg font-bold text-text-dark mb-2">ديكور كلاسيكي</h3>
                            <p class="text-gray-400 text-sm mb-4">ديكور أنيق بنمط كلاسيكي راقي</p>
                            <span class="text-gold font-bold text-lg">350,000 دج</span>
                        </div>
                    </div>
                    <div class="bg-white rounded-3xl overflow-hidden shadow-lg border border-border-color">
                        <div class="h-56 gold-gradient/20 flex items-center justify-center text-6xl">✨</div>
                        <div class="p-7">
                            <h3 class="text-lg font-bold text-text-dark mb-2">ديكور عصري</h3>
                            <p class="text-gray-400 text-sm mb-4">ديكور بخطوط عصرية ونظيفة</p>
                            <span class="text-gold font-bold text-lg">450,000 دج</span>
                        </div>
                    </div>
                    <div class="bg-white rounded-3xl overflow-hidden shadow-lg border border-border-color">
                        <div class="h-56 gold-gradient/20 flex items-center justify-center text-6xl">👑</div>
                        <div class="p-7">
                            <h3 class="text-lg font-bold text-text-dark mb-2">ديكور فاخر</h3>
                            <p class="text-gray-400 text-sm mb-4">ديكور فاخر بأفخم المواد والتصاميم</p>
                            <span class="text-gold font-bold text-lg">650,000 دج</span>
                        </div>
                    </div>
                </div>
            </template>
        </div>
        <div class="text-center mt-14">
            <a href="{{ route('booking') }}" class="btn-gold-outline px-10 py-4">تصفح جميع الباقات</a>
        </div>
    </div>
</section>

{{-- ===================== HOW IT WORKS ===================== --}}
<section x-data="processSection()" x-init="init()" class="py-24 lg:py-32 bg-white">
    <div class="max-w-6xl mx-auto px-4 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold font-semibold text-sm tracking-[0.2em]" x-text="badge"></span>
            <h2 class="text-3xl lg:text-4xl font-bold text-text-dark mt-4 mb-4" x-text="title"></h2>
            <p class="text-gray-400 max-w-xl mx-auto" x-text="description"></p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
            <template x-for="(step, i) in steps" :key="i">
                <div class="text-center" x-bind:class="i < steps.length - 1 ? 'relative' : ''">
                    <div class="w-16 h-16 mx-auto mb-6 rounded-2xl gold-gradient flex items-center justify-center text-white text-2xl font-bold shadow-lg shadow-gold/20" x-text="step.number || (i + 1)"></div>
                    <div x-show="i < steps.length - 1" class="hidden md:block absolute top-8 left-[60%] w-full h-0.5 border-t-2 border-dashed border-gold/20"></div>
                    <h4 class="font-bold text-text-dark text-lg mb-2" x-text="step.title"></h4>
                    <p class="text-gray-400 text-sm leading-relaxed" x-text="step.desc"></p>
                </div>
            </template>
        </div>
    </div>
</section>

{{-- ===================== TESTIMONIALS ===================== --}}
<section x-data="testimonialsSection()" x-init="init()" class="py-24 lg:py-32">
    <div class="max-w-4xl mx-auto px-4 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-gold font-semibold text-sm tracking-[0.2em]" x-text="badge"></span>
            <h2 class="text-3xl lg:text-4xl font-bold text-text-dark mt-4" x-text="title"></h2>
        </div>
        <div class="relative">
            <div class="overflow-hidden rounded-3xl bg-white shadow-lg border border-border-color p-12 md:p-16">
                <div class="flex transition-all duration-500" x-bind:style="'transform: translateX(-' + (current * 100) + '%)'">
                    <template x-for="(t, i) in items" :key="i">
                        <div class="min-w-full text-center">
                            <div class="w-20 h-20 mx-auto mb-6 rounded-full gold-gradient flex items-center justify-center text-white text-2xl font-bold shadow-lg" x-text="t.name.charAt(0)"></div>
                            <div class="flex items-center justify-center gap-1 mb-6">
                                <template x-for="s in 5" :key="s">
                                    <svg x-bind:class="s <= t.rating ? 'text-gold' : 'text-gray-200'" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </template>
                            </div>
                            <p class="text-gray-500 leading-relaxed mb-8 text-lg italic" x-text="'\"' + t.text + '\"'"></p>
                            <p class="font-bold text-text-dark text-lg" x-text="t.name"></p>
                        </div>
                    </template>
                </div>
            </div>
            <button x-on:click="current = current > 0 ? current - 1 : items.length - 1" class="absolute right-0 top-1/2 -translate-y-1/2 -mr-6 w-12 h-12 rounded-full bg-white shadow-lg border border-border-color flex items-center justify-center text-gold hover:bg-gold hover:text-white transition-all text-xl">‹</button>
            <button x-on:click="current = current < items.length - 1 ? current + 1 : 0" class="absolute left-0 top-1/2 -translate-y-1/2 -ml-6 w-12 h-12 rounded-full bg-white shadow-lg border border-border-color flex items-center justify-center text-gold hover:bg-gold hover:text-white transition-all text-xl">›</button>
            <div class="flex items-center justify-center gap-3 mt-8">
                <template x-for="(t, i) in items" :key="i">
                    <button x-on:click="current = i" x-bind:class="current === i ? 'bg-gold w-8' : 'bg-gray-300 w-2'" class="h-2 rounded-full transition-all duration-300"></button>
                </template>
            </div>
        </div>
    </div>
</section>

{{-- ===================== CTA ===================== --}}
<section x-data="ctaSection()" x-init="init()" class="py-24 lg:py-32 relative bg-gradient-to-br from-[#0a0a1a] via-[#1a1a2e] to-[#0a0a1a]">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width='40' height='40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M20 0 L40 20 L20 40 L0 20 Z' fill='%23C5A065' /%3E%3C/svg%3E')] opacity-[0.03] bg-[length:40px]"></div>
    <div class="relative z-10 max-w-2xl mx-auto px-4 text-center">
        <span class="text-gold font-semibold text-sm tracking-[0.2em]" x-text="badge"></span>
        <h2 class="text-3xl lg:text-4xl font-bold text-white mt-4 mb-5" x-text="title"></h2>
        <p class="text-gray-400 mb-10 max-w-lg mx-auto leading-relaxed" x-text="description"></p>
        <div class="flex items-center justify-center gap-4 flex-wrap">
            <a x-bind:href="btnUrl" class="btn-gold text-base px-10 py-4 shadow-xl shadow-gold/20" x-text="btnText"></a>
            <a href="https://instagram.com/bloomevents.dz" target="_blank" class="inline-flex items-center gap-2.5 border border-white/20 text-white px-8 py-4 rounded-xl font-semibold hover:bg-white hover:text-[#1a1a2e] transition-all">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                إنستقرام
            </a>
        </div>
    </div>
</section>

{{-- ===================== CONTACT ===================== --}}
<section id="contact" class="py-24 lg:py-32 bg-white">
    <div class="max-w-2xl mx-auto px-4">
        <div class="text-center mb-14">
            <span class="text-gold font-semibold text-sm tracking-[0.2em]">— تواصل معنا —</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-text-dark mt-4 mb-4">هل لديك استفسار؟</h2>
            <p class="text-gray-400">نحن هنا للإجابة على جميع استفساراتك</p>
        </div>
        <form x-data="{ name: '', phone: '', message: '', sending: false, sent: false }" x-on:submit.prevent="sending = true; fetch('/api/contact', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ name, phone, message }) }).then(r => r.json()).then(d => { sending = false; if (d.success) { name = ''; phone = ''; message = ''; sent = true; } else { sending = false; sent = true; } }).catch(() => { sending = false; sent = true; })" class="space-y-6">
            @csrf
            <div x-show="!sent">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <input type="text" x-model="name" placeholder="الاسم" class="w-full px-5 py-4 rounded-2xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 transition-all">
                    <input type="tel" x-model="phone" placeholder="رقم الهاتف" class="w-full px-5 py-4 rounded-2xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 transition-all" dir="ltr">
                </div>
                <textarea x-model="message" rows="4" placeholder="رسالتك" class="w-full px-5 py-4 rounded-2xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 transition-all"></textarea>
                <button type="submit" x-bind:disabled="sending" class="btn-gold w-full py-4 mt-2" x-text="sending ? 'جاري الإرسال...' : 'إرسال'"></button>
            </div>
            <div x-show="sent" class="text-center py-12">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <p class="text-text-dark font-bold text-xl">شكراً لتواصلك معنا!</p>
                <p class="text-gray-400 text-sm mt-2">سنقوم بالرد عليك في أقرب وقت على إنستقرام</p>
                <button x-on:click="sent = false" class="text-gold font-semibold text-sm mt-6 hover:underline">إرسال رسالة أخرى</button>
            </div>
        </form>
    </div>
</section>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('heroSection', () => ({
            badge: '— ديكور الأفراح والمناسبات في الجزائر —',
            titleHtml: 'نصنع <span class="gold-text-gradient">الجمال</span><br>لمناسبتك',
            description: 'نقدم أفخم ديكورات الأفراح والمناسبات في الجزائر. من الزفاف إلى الخطوبة والتخرج — نصنع لحظاتك السعيدة بلمسة من الأناقة.',
            btnText: 'احجز ديكورك الآن',
            btnUrl: '{{ route('booking') }}',
            imageUrl: '',
            bgStyle: 'linear-gradient(135deg, #0a0a1a, #1a1a2e, #0a0a1a)',
            overlayColor: 'rgba(0,0,0,0)',
            overlayOpacity: 0,
            init() {
                fetch('/api/home-sections/hero')
                    .then(r => r.json())
                    .then(d => {
                        const section = d.section || d.data || d;
                        if (!section) return;
                        const s = section.settings || {};
                        if (section.subtitle) this.badge = section.subtitle;
                        if (section.title) this.titleHtml = section.title;
                        if (section.content) this.description = section.content;
                        if (section.button_text) this.btnText = section.button_text;
                        if (section.button_url) this.btnUrl = section.button_url;
                        if (section.image) this.imageUrl = '/uploads/sections/' + section.image;
                        if (s.background_color) this.overlayColor = s.background_color;
                        if (s.overlay_opacity) this.overlayOpacity = s.overlay_opacity / 100;
                        if (s.overlay_opacity && this.overlayOpacity > 0 && !s.background_color) this.overlayColor = '#0a0a1a';
                    });
            }
        }));
        Alpine.data('ctaSection', () => ({
            badge: '— لنبدأ —',
            title: 'احجز ديكور أحلامك اليوم',
            description: 'دعنا نحول مناسبتك القادمة إلى ذكرى لا تُنسى. تواصل معنا على إنستقرام أو احجز مباشرة.',
            btnText: 'احجز الآن',
            btnUrl: '{{ route('booking') }}',
            init() {
                fetch('/api/home-sections/cta')
                    .then(r => r.json())
                    .then(d => {
                        const section = d.section || d.data || d;
                        if (!section) return;
                        const s = section.settings || {};
                        if (section.subtitle) this.badge = section.subtitle;
                        if (section.title) this.title = section.title;
                        if (section.content) this.description = section.content;
                        if (section.button_text) this.btnText = section.button_text;
                        if (section.button_url) this.btnUrl = section.button_url;
                    });
            }
        }));
        Alpine.data('aboutSection', () => ({
            badge: '— من نحن —',
            titleHtml: 'شغف بالفن والتصميم<br>من الجزائر',
            paragraph1: 'انطلقنا في رحلة تقديم أفضل خدمات الديكور في الجزائر. ما بدأ كشغف بالفن والتصميم تحول إلى علامة متخصصة في تنظيم وتزيين الأفراح والمناسبات.',
            paragraph2: 'نؤمن أن كل مناسبة تستحق لمسة جمالية فريدة. نعمل مع أفضل المصممين لنقدم لكم ديكورات عصرية بأناقة جزائرية أصيلة.',
            features: [
                { icon: '✦', title: 'تصاميم حصرية', desc: 'كل تصميم فريد من نوعه' },
                { icon: '✦', title: 'فريق محترف', desc: 'أفضل المصممين في الجزائر' },
                { icon: '✦', title: 'أسعار منافسة', desc: 'جودة عالية بسعر مناسب' },
                { icon: '✦', title: 'توصيل للولاية', desc: 'نغطي جميع ولايات الجزائر' },
            ],
            init() {
                fetch('/api/home-sections/about')
                    .then(r => r.json())
                    .then(d => {
                        const section = d.section || d.data || d;
                        if (!section) return;
                        if (section.subtitle) this.badge = section.subtitle;
                        if (section.title) this.titleHtml = section.title;
                        if (section.content) {
                            const parts = section.content.split('\n');
                            this.paragraph1 = parts[0];
                            this.paragraph2 = parts.slice(1).join('\n');
                        }
                        const feats = section.additional_images || section.settings?.features;
                        if (feats && Array.isArray(feats)) this.features = feats;
                    });
            }
        }));
        Alpine.data('processSection', () => ({
            badge: '— خطوات العمل —',
            title: 'من الحجز إلى التنفيذ',
            description: 'نعمل معك خطوة بخطوة لتحقيق ديكور أحلامك',
            steps: [
                { number: 1, title: 'اختر ولايتك', desc: 'اختر الولاية التي تريد تنظيم المناسبة فيها' },
                { number: 2, title: 'اختر الديكور', desc: 'اختر نوع المناسبة والديكور المناسب لك' },
                { number: 3, title: 'اختر التاريخ', desc: 'اختر تاريخ المناسبة المتاح وتحقق من توفره' },
                { number: 4, title: 'تواصل معنا', desc: 'نحن نتواصل معك على إنستقرام لتأكيد التفاصيل' },
            ],
            init() {
                fetch('/api/home-sections/process')
                    .then(r => r.json())
                    .then(d => {
                        const section = d.section || d.data || d;
                        if (!section) return;
                        if (section.subtitle) this.badge = section.subtitle;
                        if (section.title) this.title = section.title;
                        if (section.content) this.description = section.content;
                        const st = section.additional_images || section.settings?.steps;
                        if (st && Array.isArray(st)) this.steps = st;
                    });
            }
        }));
        Alpine.data('testimonialsSection', () => ({
            badge: '— آراء العملاء —',
            title: 'ماذا قالوا عنا',
            current: 0,
            items: [
                { name: 'سارة', text: 'ديكور رائع وأنيق. كل الضيوف انبهرت بالجمال والذوق العالي. شكراً BloomEvents!', rating: 5 },
                { name: 'أمينة', text: 'تعاملت معاهم في حفل خطوبتي وكان الأداء احترافي جداً. أنصح الجميع.', rating: 5 },
                { name: 'كريم', text: 'أفضل منظم ديكور في الجزائر. العروض والأسعار مناسبة والنتيجة رائعة.', rating: 5 },
                { name: 'نورة', text: 'صراحة شيء خرافي. الديكور كان أحلى مما توقعت. ألف شكراً.', rating: 5 },
            ],
            init() {
                fetch('/api/home-sections/testimonials')
                    .then(r => r.json())
                    .then(d => {
                        const section = d.section || d.data || d;
                        if (!section) return;
                        if (section.subtitle) this.badge = section.subtitle;
                        if (section.title) this.title = section.title;
                        const tl = section.additional_images || section.settings?.testimonials;
                        if (tl && Array.isArray(tl)) this.items = tl;
                    });
            }
        }));
    });
</script>
@endsection
