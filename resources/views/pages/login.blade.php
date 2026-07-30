@extends('layouts.app')

@section('title', 'تسجيل الدخول - BloomEvents')
@section('description', 'تسجيل الدخول إلى لوحة التحكم أو حساب العميل')

@section('content')

<div class="min-h-screen flex items-center justify-center py-24 px-4">
    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                <div class="w-10 h-10 rounded-full gold-gradient flex items-center justify-center text-white font-bold">B</div>
                <span class="font-['Great_Vibes'] text-2xl gold-text-gradient">BloomEvents</span>
            </a>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-lg border border-border-color p-8" x-data="loginForm()">
            {{-- Tab Switcher --}}
            <div class="flex bg-bg-cream rounded-xl p-1 mb-8">
                <button x-on:click="tab = 'admin'" x-bind:class="tab === 'admin' ? 'bg-white shadow-sm text-gold' : 'text-text-muted'" class="flex-1 py-2.5 text-sm font-semibold rounded-lg transition-all">الإدارة</button>
                <button x-on:click="tab = 'customer'" x-bind:class="tab === 'customer' ? 'bg-white shadow-sm text-gold' : 'text-text-muted'" class="flex-1 py-2.5 text-sm font-semibold rounded-lg transition-all">العميل</button>
            </div>

            {{-- Error --}}
            <div x-show="error" x-cloak x-transition class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-lg p-3 mb-6 text-center">
                <span x-text="error"></span>
            </div>

            {{-- Admin Form --}}
            <form x-show="tab === 'admin'" x-on:submit.prevent="login('admin')" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-text-dark text-sm font-semibold mb-2">اسم المستخدم</label>
                    <input type="text" x-model="username" required class="w-full px-4 py-3 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold transition-all" placeholder="أدخل اسم المستخدم">
                </div>
                <div>
                    <label class="block text-text-dark text-sm font-semibold mb-2">كلمة المرور</label>
                    <input type="password" x-model="password" required class="w-full px-4 py-3 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold transition-all" placeholder="أدخل كلمة المرور">
                </div>
                <button type="submit" x-bind:disabled="loading" class="btn-gold w-full" x-text="loading ? 'جاري تسجيل الدخول...' : 'تسجيل الدخول'"></button>
            </form>

            {{-- Customer Form --}}
            <form x-show="tab === 'customer'" x-on:submit.prevent="login('customer')" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-text-dark text-sm font-semibold mb-2">رقم الهاتف</label>
                    <input type="tel" x-model="phone" required class="w-full px-4 py-3 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold transition-all" placeholder="أدخل رقم الهاتف">
                </div>
                <div>
                    <label class="block text-text-dark text-sm font-semibold mb-2">كلمة المرور</label>
                    <input type="password" x-model="password" required class="w-full px-4 py-3 rounded-xl border border-border-color bg-bg-cream text-text-dark focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold transition-all" placeholder="أدخل كلمة المرور">
                </div>
                <button type="submit" x-bind:disabled="loading" class="btn-gold w-full" x-text="loading ? 'جاري تسجيل الدخول...' : 'تسجيل الدخول'"></button>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('loginForm', () => ({
            tab: 'admin',
            username: '',
            phone: '',
            password: '',
            error: '',
            loading: false,
            login(role) {
                this.error = '';
                this.loading = true;
                const payload = { password: this.password };
                if (role === 'admin') {
                    payload.username = this.username;
                } else {
                    payload.identifier = this.phone;
                }
                const endpoint = role === 'admin' ? '/api/auth/admin/login' : '/api/auth/customer/login';
                fetch(endpoint, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                })
                .then(r => r.json().catch(() => ({ message: 'خطأ في الخادم' })))
                .then(d => {
                    this.loading = false;
                    if (d.access_token) {
                        localStorage.setItem('token', d.access_token);
                        const user = d.admin || d.customer;
                        if (user) localStorage.setItem('user', JSON.stringify(user));
                        window.location.href = role === 'admin' ? '/admin' : '/account';
                    } else {
                        this.error = d.message || 'فشل تسجيل الدخول. تحقق من البيانات.';
                    }
                })
                .catch(() => { this.loading = false; this.error = 'حدث خطأ في الاتصال.'; });
            },
        }));
    });
</script>

@endsection
