@extends('layouts.admin')

@section('title', 'حدود الحجز - BloomEvents')
@section('page-title', 'حدود الحجز')
@section('page-description', 'إدارة الحدود اليومية والمواسم المغلقة')
@section('active-daily-limits', 'bg-primary text-primary-foreground')

@section('content')
<div x-data="dailyLimitsManager()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak class="space-y-4">
        {{-- Add / Edit form --}}
        <div class="bg-card rounded-xl p-5" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <h3 class="text-sm font-semibold mb-4 text-foreground">إضافة حد لتاريخ</h3>
            <form x-on:submit.prevent="saveLimit" class="flex flex-col lg:flex-row items-end gap-3">
                <div>
                    <label class="block text-xs font-medium mb-1 text-muted-foreground">التاريخ</label>
                    <input type="date" x-model="form.date" required class="w-full lg:w-44 px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-muted-foreground">عدد الحجوزات</label>
                    <input type="number" x-model="form.max_bookings" required min="1" max="50" class="w-full lg:w-28 px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <button type="submit" class="bg-primary text-primary-foreground hover:bg-primary/90 transition-colors px-4 py-2 rounded-lg text-xs font-medium w-full lg:w-auto" x-text="editing ? 'تحديث' : 'إضافة'"></button>
                <button x-show="editing" type="button" x-on:click="cancelEdit" class="text-xs px-3 py-2 text-muted-foreground">إلغاء</button>
            </form>
        </div>

        {{-- Limits table --}}
        <div class="bg-card rounded-xl overflow-hidden" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="px-4 py-3.5 border-b border-border">
                <h3 class="text-sm font-semibold text-foreground">الحدود المحددة</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-muted">
                            <th class="text-right px-4 py-2.5 text-xs font-medium text-muted-foreground">التاريخ</th>
                            <th class="text-right px-4 py-2.5 text-xs font-medium text-muted-foreground">الحد الأقصى</th>
                            <th class="text-right px-4 py-2.5 text-xs font-medium text-muted-foreground">مغلق</th>
                            <th class="text-center px-4 py-2.5 text-xs font-medium text-muted-foreground"></th>
                        </tr>
                    </thead>
                    <tbody class="border-t border-border">
                        <template x-for="limit in limits" :key="limit.id">
                            <tr class="border-b border-border hover:bg-muted/50 transition-colors">
                                <td class="px-4 py-3 text-sm font-medium text-foreground" x-text="limit.date"></td>
                                <td class="px-4 py-3 text-sm text-muted-foreground" x-text="limit.max_bookings"></td>
                                <td class="px-4 py-3">
                                    <button x-on:click="toggleClosed(limit)" class="relative inline-flex h-5 w-9 items-center rounded-full transition-all" x-bind:class="limit.isClosed ? 'bg-red-400' : 'bg-emerald-400'">
                                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition-all" x-bind:class="limit.isClosed ? 'translate-x-[18px]' : 'translate-x-[2px]'"></span>
                                    </button>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <button x-on:click="editLimit(limit)" class="p-1.5 rounded hover:bg-accent transition-all text-muted-foreground">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button x-on:click="deleteLimit(limit)" class="p-1.5 rounded hover:bg-red-50 transition-all text-muted-foreground">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <p x-show="limits.length === 0" class="text-xs text-center py-8 text-muted-foreground">لم يتم تحديد أي حدود بعد. الحد الافتراضي هو 2 حجوزات في اليوم.</p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('dailyLimitsManager', () => ({
            limits: [],
            loading: true,
            editing: false,
            form: { date: '', max_bookings: 2 },
            editId: null,

            init() { this.loadLimits(); },

            headers() {
                return {
                    'Authorization': 'Bearer ' + localStorage.getItem('token'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                };
            },

            loadLimits() {
                this.loading = true;
                fetch('/api/booking-capacities', { headers: this.headers() })
                    .then(r => r.json())
                    .then(d => { this.limits = d || []; this.loading = false; })
                    .catch(() => { this.loading = false; });
            },

            saveLimit() {
                const url = this.editing ? '/api/booking-capacities/' + this.editId : '/api/booking-capacities';
                const method = this.editing ? 'PUT' : 'POST';
                fetch(url, { method, headers: this.headers(), body: JSON.stringify(this.form) })
                .then(r => r.json())
                .then(d => {
                    if (d.id || d.success) { this.form = { date: '', max_bookings: 2 }; this.editing = false; this.editId = null; this.loadLimits(); }
                });
            },

            editLimit(limit) {
                this.editing = true;
                this.editId = limit.id;
                this.form = { date: limit.date, max_bookings: limit.max_bookings };
            },

            cancelEdit() {
                this.editing = false;
                this.editId = null;
                this.form = { date: '', max_bookings: 2 };
            },

            toggleClosed(limit) {
                fetch('/api/booking-capacities/' + limit.id, {
                    method: 'PUT',
                    headers: this.headers(),
                    body: JSON.stringify({ isClosed: !limit.isClosed, max_bookings: limit.max_bookings }),
                })
                .then(r => r.json())
                .then(d => { limit.isClosed = d.isClosed; });
            },

            deleteLimit(limit) {
                if (!confirm('هل أنت متأكد من حذف هذا الحد؟')) return;
                fetch('/api/booking-capacities/' + limit.id, { method: 'DELETE', headers: this.headers() })
                .then(r => r.json())
                .then(d => { this.loadLimits(); });
            },
        }));
    });
</script>
@endsection
