@extends('layouts.admin')

@section('title', 'لوحة التحكم - BloomEvents')
@section('page-title', 'لوحة التحكم')
@section('page-description', 'نظرة عامة على أداء المنصة')
@section('active-dashboard', 'bg-primary text-primary-foreground')

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@section('content')
<div x-data="dashboard()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak>
        {{-- Stats Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-card rounded-xl p-4" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-muted-foreground">الحجوزات</span>
                    <div class="w-9 h-9 rounded-lg bg-muted flex items-center justify-center text-primary">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-foreground" x-text="stats.totalBookings || '0'"></p>
                <p class="text-xs text-muted-foreground mt-1">إجمالي الحجوزات</p>
            </div>
            <div class="bg-card rounded-xl p-4" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-muted-foreground">العملاء</span>
                    <div class="w-9 h-9 rounded-lg bg-muted flex items-center justify-center text-primary">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-foreground" x-text="stats.totalCustomers || '0'"></p>
                <p class="text-xs text-muted-foreground mt-1">عملاء جدد</p>
            </div>
            <div class="bg-card rounded-xl p-4" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-muted-foreground">الإيرادات</span>
                    <div class="w-9 h-9 rounded-lg bg-muted flex items-center justify-center text-primary">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-foreground"><span x-text="(stats.totalRevenue || 0).toLocaleString()"></span> دج</p>
                <p class="text-xs text-muted-foreground mt-1">إجمالي الإيرادات</p>
            </div>
            <div class="bg-card rounded-xl p-4" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-sm font-medium text-muted-foreground">القادمة</span>
                    <div class="w-9 h-9 rounded-lg bg-muted flex items-center justify-center text-primary">
                        <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-foreground" x-text="stats.upcomingBookings || '0'"></p>
                <p class="text-xs text-muted-foreground mt-1">حجوزات هذا الشهر</p>
            </div>
        </div>

        {{-- Chart + Activity --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
            <div class="lg:col-span-2 bg-card rounded-xl p-5" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-foreground">نظرة عامة على الحجوزات</h3>
                    <select x-model="chartPeriod" x-on:change="updateChart" class="text-xs rounded-lg border-border bg-card text-muted-foreground px-2 py-1.5 focus:outline-none" style="border: 1px solid hsl(var(--border));">
                        <option value="weekly">أسبوعي</option>
                        <option value="monthly">شهري</option>
                    </select>
                </div>
                <div style="height: 240px;">
                    <canvas x-ref="bookingChart"></canvas>
                </div>
            </div>
            <div class="bg-card rounded-xl p-5" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-foreground">أحدث النشاطات</h3>
                </div>
                <div class="space-y-0">
                    <template x-for="(activity, i) in activities" :key="i">
                        <div class="flex items-start gap-3 py-3" x-bind:class="i > 0 ? 'border-t border-border' : ''">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 text-xs font-bold" x-bind:style="{ background: activity.color + '15', color: activity.color }" x-text="activity.initial"></div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-foreground truncate" x-text="activity.text"></p>
                                <p class="text-xs text-muted-foreground mt-0.5" x-text="activity.time"></p>
                            </div>
                        </div>
                    </template>
                </div>
                <p x-show="activities.length === 0" class="text-sm text-center py-8 text-muted-foreground">لا توجد نشاطات حديثة</p>
            </div>
        </div>

        {{-- Recent Bookings Table --}}
        <div class="bg-card rounded-xl" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="flex items-center justify-between px-5 py-4 border-b border-border">
                <h3 class="text-sm font-semibold text-foreground">أحدث الحجوزات</h3>
                <a href="/admin/bookings" class="text-sm font-medium text-primary hover:text-primary/80 transition-colors">عرض الكل</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-muted">
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">العميل</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">المناسبة</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">التاريخ</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">المبلغ</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(booking, i) in recentBookings" :key="booking.id">
                            <tr class="border-b border-border hover:bg-muted/50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-muted flex items-center justify-center text-xs font-bold text-muted-foreground shrink-0" x-text="(booking.customer?.fullName || '?')[0]"></div>
                                        <span class="text-sm font-medium text-foreground" x-text="booking.customer?.fullName || '—'"></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-muted-foreground" x-text="booking.event_type?.nameAr || '—'"></td>
                                <td class="px-4 py-3 text-sm text-muted-foreground" x-text="booking.eventDate || booking.event_date || '—'"></td>
                                <td class="px-4 py-3 text-sm font-medium text-foreground" x-text="booking.totalAmount ? booking.totalAmount.toLocaleString() + ' دج' : '—'"></td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                        x-bind:class="{
                                            'bg-emerald-50 text-emerald-700': booking.status === 'confirmed',
                                            'bg-amber-50 text-amber-700': booking.status === 'pending',
                                            'bg-gray-100 text-gray-500': booking.status === 'cancelled',
                                        }"
                                        x-text="booking.status === 'confirmed' ? 'مؤكد' : booking.status === 'pending' ? 'قيد الانتظار' : 'ملغي'"></span>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <p x-show="recentBookings.length === 0" class="text-sm text-center py-8 text-muted-foreground">لا توجد حجوزات حديثة</p>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dashboard', () => ({
            loading: true,
            stats: {},
            recentBookings: [],
            activities: [],
            chartPeriod: 'weekly',
            chartInstance: null,

            token() { return localStorage.getItem('token'); },
            authHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Accept': 'application/json' }; },

            init() { this.load(); },

            load() {
                this.loading = true;
                Promise.all([
                    fetch('/api/bookings/stats/all', { headers: this.authHeaders() }).then(r => r.json()),
                    fetch('/api/bookings?per_page=5', { headers: this.authHeaders() }).then(r => r.json()),
                ]).then(([stats, bookingsData]) => {
                    this.stats = stats;
                    const bookings = bookingsData.data || [];
                    this.recentBookings = bookings;
                    this.activities = bookings.map(b => ({
                        initial: (b.customer?.fullName || '?')[0],
                        text: 'حجز جديد من ' + (b.customer?.fullName || 'عميل'),
                        time: b.created_at ? new Date(b.created_at).toLocaleDateString('ar-DZ') : '—',
                        color: '#C5A065',
                    }));
                    this.loading = false;
                    this.$nextTick(() => this.initChart());
                }).catch(() => { this.loading = false; });
            },

            initChart() {
                if (this.chartInstance) { this.chartInstance.destroy(); }
                const ctx = this.$refs.bookingChart?.getContext('2d');
                if (!ctx) return;
                const isWeekly = this.chartPeriod === 'weekly';
                this.chartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: isWeekly ? ['السبت', 'الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'] : ['يناير', 'فبراير', 'مارس', 'أبريل', 'ماي', 'يونيو', 'يوليو', 'أوت', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'],
                        datasets: [{
                            label: 'الحجوزات',
                            data: isWeekly ? [3, 7, 5, 9, 6, 4, 2] : [5, 8, 12, 15, 20, 18, 22, 25, 19, 14, 10, 7],
                            borderColor: '#C5A065',
                            backgroundColor: 'rgba(197,160,101,0.08)',
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#C5A065',
                            pointRadius: 3,
                            borderWidth: 2,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, grid: { color: 'hsl(var(--muted))' }, ticks: { color: 'hsl(var(--muted-foreground))', font: { size: 10 } } },
                            x: { grid: { display: false }, ticks: { color: 'hsl(var(--muted-foreground))', font: { size: 10 } } }
                        }
                    }
                });
            },

            updateChart() { this.initChart(); },
        }));
    });
</script>
@endsection
