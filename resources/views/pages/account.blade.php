@extends('layouts.app')

@section('title', 'حسابي - BloomEvents')
@section('description', 'صفحة حساب العميل')

@section('content')

<div class="min-h-screen py-24 px-4" x-data="accountPage()" x-init="init()">
    <div class="max-w-5xl mx-auto">

        <div class="text-center mb-10">
            <p class="text-gold font-semibold text-sm tracking-widest mb-2">حسابي</p>
            <h1 class="text-3xl lg:text-4xl font-bold text-text-dark">مرحباً بعودتك</h1>
            <div class="gold-underline"></div>
        </div>

        {{-- Loading --}}
        <div x-show="loading" class="text-center py-12">
            <div class="w-8 h-8 border-2 border-gold border-t-transparent rounded-full animate-spin mx-auto"></div>
        </div>

        <div x-show="!loading" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg border border-border-color p-6 text-center">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full gold-gradient flex items-center justify-center text-white text-2xl font-bold" x-text="(customer.fullName || 'ع')[0]"></div>
                    <h3 class="text-lg font-bold text-text-dark" x-text="customer.fullName || 'عميل'"></h3>
                    <p class="text-text-muted text-sm" x-text="customer.phone"></p>
                    <hr class="my-4 border-border-color">
                    <nav class="space-y-2 text-right">
                        <a href="#" x-on:click.prevent="section = 'info'" x-bind:class="section === 'info' ? 'text-gold bg-gold/5' : 'text-text-muted'" class="block px-4 py-2 rounded-lg text-sm font-medium transition-all">معلوماتي</a>
                        <a href="#" x-on:click.prevent="section = 'bookings'" x-bind:class="section === 'bookings' ? 'text-gold bg-gold/5' : 'text-text-muted'" class="block px-4 py-2 rounded-lg text-sm font-medium transition-all">حجوزاتي</a>
                        <a href="#" x-on:click.prevent="section = 'password'" x-bind:class="section === 'password' ? 'text-gold bg-gold/5' : 'text-text-muted'" class="block px-4 py-2 rounded-lg text-sm font-medium transition-all">تغيير كلمة المرور</a>
                        <form method="POST" action="{{ route('logout') }}" class="pt-2">
                            @csrf
                            <button type="submit" class="w-full text-right px-4 py-2 rounded-lg text-sm font-medium text-red-500 hover:bg-red-50 transition-all">تسجيل الخروج</button>
                        </form>
                    </nav>
                </div>
            </div>

            {{-- Content --}}
            <div class="lg:col-span-2">

                {{-- Info --}}
                <div x-show="section === 'info'" x-cloak x-transition class="bg-white rounded-2xl shadow-lg border border-border-color p-6 lg:p-8">
                    <h3 class="text-xl font-bold text-text-dark mb-6">معلوماتي</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between py-3 border-b border-border-color">
                            <span class="text-text-muted">الاسم</span>
                            <span class="text-text-dark font-semibold" x-text="customer.fullName"></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-border-color">
                            <span class="text-text-muted">رقم الهاتف</span>
                            <span class="text-text-dark font-semibold" x-text="customer.phone"></span>
                        </div>
                        <div class="flex justify-between py-3 border-b border-border-color">
                            <span class="text-text-muted">اسم المستخدم</span>
                            <span class="text-text-dark font-semibold" x-text="customer.username"></span>
                        </div>
                        <div class="flex justify-between py-3">
                            <span class="text-text-muted">تاريخ التسجيل</span>
                            <span class="text-text-dark font-semibold" x-text="customer.created_at ? new Date(customer.created_at).toLocaleDateString('ar-DZ') : '—'"></span>
                        </div>
                    </div>
                </div>

                {{-- Bookings --}}
                <div x-show="section === 'bookings'" x-cloak x-transition class="space-y-4">
                    <div x-show="bookings.length === 0" class="bg-white rounded-2xl shadow-lg border border-border-color p-8 text-center">
                        <p class="text-text-muted">لا توجد حجوزات حتى الآن.</p>
                        <a href="{{ route('booking') }}" class="btn-gold mt-4">احجز الآن</a>
                    </div>
                    <template x-for="booking in bookings" :key="booking.id">
                        <div class="bg-white rounded-2xl shadow-lg border border-border-color p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="font-bold text-text-dark" x-text="'حجز #' + (booking.bookingNumber || booking.id)"></h4>
                                <span x-bind:class="booking.status === 'confirmed' ? 'bg-green-100 text-green-700' : booking.status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-gray-100 text-gray-700'" class="px-3 py-1 rounded-full text-xs font-semibold" x-text="booking.status === 'confirmed' ? 'مؤكد' : booking.status === 'pending' ? 'قيد الانتظار' : booking.status"></span>
                            </div>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div><span class="text-text-muted">نوع المناسبة:</span> <span class="text-text-dark font-semibold" x-text="booking.event_type?.nameAr || booking.event_type?.name || '—'"></span></div>
                                <div><span class="text-text-muted">التاريخ:</span> <span class="text-text-dark font-semibold" x-text="booking.eventDate"></span></div>
                                <div><span class="text-text-muted">الولاية:</span> <span class="text-text-dark font-semibold" x-text="booking.wilaya?.name || '—'"></span></div>
                                <div><span class="text-text-muted">المبلغ:</span> <span class="text-text-dark font-semibold" x-text="booking.totalAmount ? booking.totalAmount + ' دج' : '—'"></span></div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Change Password --}}
                <div x-show="section === 'password'" x-cloak x-transition class="bg-white rounded-2xl shadow-lg border border-border-color p-6 lg:p-8">
                    <h3 class="text-xl font-bold text-text-dark mb-6">تغيير كلمة المرور</h3>
                    <form x-on:submit.prevent="changePassword" class="space-y-5">
                        <div>
                            <label class="block text-text-dark text-sm font-semibold mb-2">كلمة المرور الحالية</label>
                            <input type="password" x-model="passwordForm.oldPassword" required class="w-full px-4 py-3 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold transition-all">
                        </div>
                        <div>
                            <label class="block text-text-dark text-sm font-semibold mb-2">كلمة المرور الجديدة</label>
                            <input type="password" x-model="passwordForm.newPassword" required class="w-full px-4 py-3 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold transition-all">
                        </div>
                        <div x-show="passwordError" x-cloak class="text-red-500 text-sm" x-text="passwordError"></div>
                        <div x-show="passwordSuccess" x-cloak class="text-green-600 text-sm" x-text="passwordSuccess"></div>
                        <button type="submit" class="btn-gold">تحديث كلمة المرور</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('accountPage', () => ({
            section: 'info',
            loading: true,
            customer: {},
            bookings: [],
            passwordForm: { oldPassword: '', newPassword: '' },
            passwordError: '',
            passwordSuccess: '',

            token() { return localStorage.getItem('token'); },
            authHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Accept': 'application/json' }; },
            authJsonHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Content-Type': 'application/json', 'Accept': 'application/json' }; },

            init() {
                this.loading = true;
                Promise.all([
                    fetch('/api/auth/customer/profile', { headers: this.authHeaders() }).then(r => r.json()).catch(() => ({})),
                    fetch('/api/bookings/my', { headers: this.authHeaders() }).then(r => r.json()).catch(() => ([])),
                ]).then(([profile, bookingsData]) => {
                    this.customer = profile.data || profile || {};
                    this.bookings = Array.isArray(bookingsData) ? bookingsData : (bookingsData.data || []);
                    this.loading = false;
                }).catch(() => { this.loading = false; });
            },

            changePassword() {
                this.passwordError = '';
                this.passwordSuccess = '';
                if (this.passwordForm.new_password !== this.passwordForm.new_password_confirmation) {
                    this.passwordError = 'كلمة المرور الجديدة غير متطابقة';
                    return;
                }
                fetch('/api/auth/customer/change-password', {
                    method: 'PUT',
                    headers: this.authJsonHeaders(),
                    body: JSON.stringify(this.passwordForm),
                })
                .then(r => r.json())
                .then(d => {
                    if (!d.errors) {
                        this.passwordSuccess = 'تم تغيير كلمة المرور بنجاح';
                        this.passwordForm = { current_password: '', new_password: '', new_password_confirmation: '' };
                    } else {
                        this.passwordError = d.message || 'فشل تغيير كلمة المرور';
                    }
                })
                .catch(() => { this.passwordError = 'حدث خطأ في الاتصال.'; });
            },
        }));
    });
</script>

@endsection
