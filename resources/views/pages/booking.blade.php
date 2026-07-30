@extends('layouts.app')

@section('title', 'حجز ديكور - BloomEvents')
@section('description', 'احجز ديكور مناسبتك القادمة مع BloomEvents')

@section('content')

<div class="min-h-screen py-24 px-4" x-data="bookingForm()" x-init="init()">
    {{-- Hero --}}
    <div class="relative overflow-hidden rounded-3xl gold-gradient mb-12 max-w-5xl mx-auto p-8 lg:p-16 text-center">
        <div class="absolute inset-0 opacity-10" style="background: radial-gradient(circle at 20% 50%, #fff 0%, transparent 50%), radial-gradient(circle at 80% 50%, #fff 0%, transparent 50%);"></div>
        <div class="relative z-10">
            <p class="text-white/80 text-sm tracking-widest mb-2">احجز ديكور مناسبتك</p>
            <h1 class="font-['Great_Vibes'] text-4xl md:text-5xl text-white mb-3">احجز ديكور أحلامك</h1>
            <p class="text-white/70 text-lg max-w-xl mx-auto">اختر ولايتك، نوع المناسبة، والديكور المناسب لك. سنتواصل معك عبر إنستقرام لتأكيد التفاصيل.</p>
        </div>
    </div>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg border border-border-color p-6 lg:p-10">

            {{-- Steps progress --}}
            <div class="flex items-center justify-between mb-10 px-2">
                <template x-for="(step, index) in steps" :key="index">
                    <div class="flex items-center">
                        <div class="flex flex-col items-center">
                            <div x-bind:class="currentStep >= index + 1 ? 'gold-gradient text-white shadow-lg shadow-gold/30' : 'bg-gray-100 text-gray-400'" class="w-12 h-12 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-500" x-text="index + 1"></div>
                            <span x-show="currentStep >= index + 1" class="text-xs font-semibold text-gold mt-1.5 transition-all" x-text="step"></span>
                        </div>
                        <template x-if="index < steps.length - 1">
                            <div class="w-16 md:w-28 h-1 mx-3 mt-6 rounded-full transition-all duration-500" x-bind:class="currentStep > index + 1 ? 'bg-gold' : 'bg-gray-200'"></div>
                        </template>
                    </div>
                </template>
            </div>

            {{-- Error / Success --}}
            <div x-show="error" x-cloak x-transition class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg p-3 mb-6 text-center" x-text="error"></div>

            {{-- === STEP 1: Personal Info === --}}
            <div x-show="currentStep === 1" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-text-dark mb-2">معلوماتك الشخصية</h3>
                    <p class="text-text-muted">أدخل اسمك وولاية إقامتك</p>
                </div>
                <div class="space-y-5">
                    <div>
                        <label class="block text-text-dark text-sm font-semibold mb-2">الاسم الكامل</label>
                        <input type="text" x-model="form.fullName" required class="w-full px-5 py-3.5 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 transition-all" placeholder="أدخل اسمك الكامل">
                    </div>
                    <div>
                        <label class="block text-text-dark text-sm font-semibold mb-2">رقم الهاتف</label>
                        <input type="tel" x-model="form.phone" required class="w-full px-5 py-3.5 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 transition-all" placeholder="أدخل رقم هاتفك" dir="ltr">
                    </div>
                    <div>
                        <label class="block text-text-dark text-sm font-semibold mb-2">الولاية</label>
                        <select x-model="form.wilaya_id" required class="w-full px-5 py-3.5 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 transition-all">
                            <option value="">-- اختر ولايتك --</option>
                            <template x-for="w in wilayas" :key="w.id">
                                <option x-bind:value="w.id" x-text="w.name"></option>
                            </template>
                        </select>
                    </div>
                    <div class="flex justify-center">
                        <button type="button" x-on:click="nextStep(1)" class="btn-gold text-lg px-10 py-3.5">التالي</button>
                    </div>
                </div>
            </div>

            {{-- === STEP 2: Event Details === --}}
            <div x-show="currentStep === 2" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-text-dark mb-2">تفاصيل المناسبة</h3>
                    <p class="text-text-muted">اختر نوع المناسبة والديكور الذي تريده</p>
                </div>
                <div class="space-y-5">
                    <div>
                        <label class="block text-text-dark text-sm font-semibold mb-2">نوع المناسبة</label>
                        <select x-model="form.event_type_id" required class="w-full px-5 py-3.5 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 transition-all">
                            <option value="">-- اختر نوع المناسبة --</option>
                            <template x-for="et in eventTypes" :key="et.id">
                                <option x-bind:value="et.id" x-text="et.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-text-dark text-sm font-semibold mb-2">الديكور الذي تريده</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <template x-for="dec in decorations" :key="dec.id">
                                <label x-on:click="form.decoration_id = dec.id" x-bind:class="form.decoration_id === dec.id ? 'border-gold gold-gradient text-white' : 'border-border-color bg-bg-cream text-text-dark hover:border-gold/50'" class="block p-4 rounded-xl border-2 cursor-pointer transition-all text-center">
                                    <div class="font-semibold text-sm" x-text="dec.name"></div>
                                    <div x-show="dec.price" class="text-xs mt-1 opacity-80" x-text="dec.price + ' دج'"></div>
                                </label>
                            </template>
                        </div>
                    </div>
                    <div>
                        <label class="block text-text-dark text-sm font-semibold mb-2">وصف الحفل (ماذا تريد بالضبط؟)</label>
                        <textarea x-model="form.eventDetails" rows="3" class="w-full px-5 py-3.5 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 transition-all" placeholder="صف ما تريد في حفلتك..."></textarea>
                    </div>
                    <div class="flex justify-between">
                        <button type="button" x-on:click="prevStep" class="btn-gold-outline px-8 py-3">السابق</button>
                        <button type="button" x-on:click="nextStep(2)" class="btn-gold px-8 py-3">التالي</button>
                    </div>
                </div>
            </div>

            {{-- === STEP 3: Date & Confirm === --}}
            <div x-show="currentStep === 3" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-10" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-text-dark mb-2">تاريخ المناسبة</h3>
                    <p class="text-text-muted">اختر تاريخ مناسبتك</p>
                </div>
                <div class="space-y-5">
                    <div>
                        <label class="block text-text-dark text-sm font-semibold mb-2">تاريخ المناسبة</label>
                        <input type="date" x-model="form.eventDate" x-on:change="checkDateAvailability" required min="" class="w-full px-5 py-3.5 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-2 focus:ring-gold/20 transition-all">
                    </div>

                    {{-- Availability indicator --}}
                    <div x-show="dateChecked" x-cloak x-transition class="rounded-xl p-4 text-center" x-bind:class="dateAvailable ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'">
                        <template x-if="dateAvailable">
                            <div>
                                <p class="text-green-700 font-semibold">هذا التاريخ متاح!</p>
                                <p class="text-green-600 text-sm mt-1" x-text="'المتبقي: ' + dateRemaining + ' من ' + dateMax + ' حجوزات'"></p>
                            </div>
                        </template>
                        <template x-if="!dateAvailable && !dateClosed">
                            <p class="text-red-600 font-semibold">عذراً، هذا التاريخ ممتلئ. يرجى اختيار تاريخ آخر.</p>
                        </template>
                        <template x-if="dateClosed">
                            <p class="text-red-600 font-semibold">عذراً، هذا التاريخ غير متاح. يرجى اختيار تاريخ آخر.</p>
                        </template>
                    </div>

                    {{-- Summary --}}
                    <div class="bg-bg-cream rounded-xl p-6 space-y-3">
                        <h4 class="font-bold text-text-dark text-lg mb-2 text-center">ملخص الحجز</h4>
                        <div class="border-b border-border-color pb-3 mb-3">
                            <p class="flex justify-between"><span class="text-text-muted">الاسم:</span> <span class="text-text-dark font-semibold" x-text="form.fullName"></span></p>
                            <p class="flex justify-between"><span class="text-text-muted">الهاتف:</span> <span class="text-text-dark font-semibold" x-text="form.phone" dir="ltr"></span></p>
                            <p class="flex justify-between"><span class="text-text-muted">الولاية:</span> <span class="text-text-dark font-semibold" x-text="selectedWilayaName"></span></p>
                        </div>
                        <p class="flex justify-between"><span class="text-text-muted">نوع المناسبة:</span> <span class="text-text-dark font-semibold" x-text="selectedEventTypeName"></span></p>
                        <p class="flex justify-between"><span class="text-text-muted">الديكور:</span> <span class="text-text-dark font-semibold" x-text="selectedDecorationName || '—'"></span></p>
                        <p class="flex justify-between"><span class="text-text-muted">التاريخ:</span> <span class="text-text-dark font-semibold" x-text="form.eventDate"></span></p>
                        <template x-if="form.eventDetails">
                            <div class="border-t border-border-color pt-3 mt-3">
                                <p class="text-text-muted text-sm mb-1">تفاصيل الحفل:</p>
                                <p class="text-text-dark text-sm" x-text="form.eventDetails"></p>
                            </div>
                        </template>
                    </div>

                    <div class="flex justify-between">
                        <button type="button" x-on:click="prevStep" class="btn-gold-outline px-8 py-3">السابق</button>
                        <button type="button" x-on:click="submitBooking" x-bind:disabled="submitting || !dateAvailable" x-bind:class="!dateAvailable ? 'opacity-50 cursor-not-allowed' : ''" class="btn-gold px-8 py-3" x-text="submitting ? 'جاري الإرسال...' : 'تأكيد الحجز'"></button>
                    </div>
                </div>
            </div>

            {{-- === SUCCESS === --}}
            <div x-show="success" x-cloak x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100" class="text-center py-8">
                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center animate-bounce">
                    <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-text-dark mb-2">تم إرسال طلب الحجز بنجاح!</h3>
                <p class="text-text-muted mb-6">شكراً لك <span class="text-gold font-semibold" x-text="form.fullName"></span>!</p>
                <div x-show="tempPassword" x-cloak class="bg-blue-50 border border-blue-200 text-blue-700 rounded-xl p-4 mb-6 text-right">
                    <p class="text-sm font-semibold mb-1">تم إنشاء حساب لك. إليك معلومات تسجيل الدخول:</p>
                    <p class="text-sm">رقم الهاتف: <span class="font-bold" x-text="form.phone" dir="ltr"></span></p>
                    <p class="text-sm">كلمة المرور المؤقتة: <span class="font-bold" x-text="tempPassword" dir="ltr"></span></p>
                    <p class="text-xs text-blue-500 mt-2">يمكنك تسجيل الدخول من <a href="/login" class="underline">هنا</a> لتتبع حجوزاتك</p>
                </div>
                <p class="text-text-muted mb-8">للتواصل وتأكيد التفاصيل والأسعار، يرجى متابعتنا على إنستقرام. اضغط على الزر أدناه:</p>
                <a x-bind:href="instagramUrl" target="_blank" class="inline-flex items-center gap-3 bg-gradient-to-r from-purple-600 to-pink-500 text-white font-bold px-8 py-4 rounded-xl hover:shadow-xl transition-all hover:-translate-y-1">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    تواصل معنا على إنستقرام
                </a>
                <p class="text-text-muted text-sm mt-4">سيتم الرد عليك في أقرب وقت ممكن</p>
                <div class="mt-8">
                    <a href="{{ route('home') }}" class="text-gold font-semibold hover:underline">العودة للرئيسية</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('bookingForm', () => ({
            currentStep: 1,
            steps: ['المعلومات', 'التفاصيل', 'التاريخ'],
            form: {
                fullName: '',
                phone: '',
                wilaya_id: '',
                event_type_id: '',
                decoration_id: '',
                eventDetails: '',
                eventDate: '',
            },
            wilayas: [],
            eventTypes: [],
            decorations: [],
            error: '',
            submitting: false,
            success: false,
            instagramUrl: 'https://instagram.com/bloomevents.dz',
            tempPassword: null,

            // Date availability
            dateChecked: false,
            dateAvailable: false,
            dateClosed: false,
            dateRemaining: 0,
            dateMax: 2,

            get selectedWilayaName() {
                const w = this.wilayas.find(x => x.id == this.form.wilaya_id);
                return w ? w.name : '—';
            },

            get selectedEventTypeName() {
                const et = this.eventTypes.find(e => e.id == this.form.event_type_id);
                return et ? et.name : '—';
            },

            get selectedDecorationName() {
                const d = this.decorations.find(x => x.id == this.form.decoration_id);
                return d ? d.name : '';
            },

            init() {
                const today = new Date().toISOString().split('T')[0];
                document.querySelector('input[type="date"]')?.setAttribute('min', today);

                fetch('/api/wilayas/active').then(r => r.json()).then(d => { this.wilayas = d; });
                fetch('/api/event-types').then(r => r.json()).then(d => { this.eventTypes = (d.data || d).map(e => ({ id: e.id, name: e.nameAr || e.name })); });
                fetch('/api/decorations').then(r => r.json()).then(d => { this.decorations = (d.data || d).map(e => ({ id: e.id, name: e.name, price: e.price })); });
            },

            nextStep(step) {
                if (step === 1) {
                    if (!this.form.fullName || !this.form.phone || !this.form.wilaya_id) {
                        this.error = 'يرجى ملء جميع الحقول المطلوبة';
                        return;
                    }
                }
                if (step === 2) {
                    if (!this.form.event_type_id) {
                        this.error = 'يرجى اختيار نوع المناسبة';
                        return;
                    }
                }
                this.error = '';
                if (this.currentStep < 3) this.currentStep++;
            },

            prevStep() {
                this.error = '';
                if (this.currentStep > 1) this.currentStep--;
            },

            checkDateAvailability() {
                if (!this.form.eventDate) return;
                this.dateChecked = false;
                fetch('/api/bookings/check-availability?date=' + this.form.eventDate)
                    .then(r => r.json())
                    .then(d => {
                        this.dateChecked = true;
                        this.dateAvailable = d.available;
                        this.dateClosed = d.isClosed;
                        this.dateRemaining = d.remaining;
                        this.dateMax = d.max;
                    });
            },

            submitBooking() {
                if (!this.form.eventDate) { this.error = 'يرجى اختيار تاريخ المناسبة'; return; }
                this.error = '';
                this.submitting = true;
                const payload = {
                    fullName: this.form.fullName,
                    phone: this.form.phone,
                    wilayaId: this.form.wilaya_id ? parseInt(this.form.wilaya_id) : undefined,
                    eventTypeId: this.form.event_type_id ? parseInt(this.form.event_type_id) : undefined,
                    decorationId: this.form.decoration_id ? parseInt(this.form.decoration_id) : undefined,
                    eventDetails: this.form.eventDetails || undefined,
                    eventDate: this.form.eventDate,
                };
                fetch('/api/bookings/public', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                })
                .then(r => r.json().catch(() => ({ message: 'خطأ في الخادم' })))
                .then(d => {
                    this.submitting = false;
                    if (d.booking && d.booking.id) {
                        this.success = true;
                        if (d.instagramUrl) this.instagramUrl = d.instagramUrl;
                        if (d.tempPassword) this.tempPassword = d.tempPassword;
                        if (d.token) { localStorage.setItem('token', d.token); localStorage.setItem('user', JSON.stringify(d.customer || {})); }
                    } else {
                        this.error = d.message || d.error || 'حدث خطأ أثناء الحجز';
                    }
                })
                .catch(() => { this.submitting = false; this.error = 'حدث خطأ في الاتصال.'; });
            },
        }));
    });
</script>

@endsection