@extends('layouts.admin')

@section('title', 'الحجوزات - BloomEvents')
@section('page-title', 'الحجوزات')
@section('page-description', 'إدارة ومتابعة حجوزات العملاء')
@section('active-bookings', 'bg-primary text-primary-foreground')

@section('content')
<div x-data="bookingsManager()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak>
        {{-- Filters --}}
        <div class="bg-card rounded-xl p-4 mb-4 flex items-center gap-3 flex-wrap" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="flex-1 min-w-[180px]">
                <input type="search" x-model="filters.search" placeholder="بحث باسم العميل..." class="w-full px-3 py-1.5 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
            </div>
            <select x-model="filters.status" class="px-3 py-1.5 rounded-lg text-sm bg-card text-muted-foreground" style="border: 1px solid hsl(var(--border));">
                <option value="">جميع الحالات</option>
                <option value="pending">قيد الانتظار</option>
                <option value="confirmed">مؤكد</option>
                <option value="cancelled">ملغي</option>
            </select>
            <button x-on:click="applyFilters" class="px-4 py-1.5 rounded-lg text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 transition-colors">بحث</button>
        </div>

        {{-- Table --}}
        <div class="bg-card rounded-xl overflow-hidden" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-muted">
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">العميل</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">الهاتف</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">المناسبة</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">التاريخ</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">المبلغ</th>
                            <th class="text-right px-4 py-3 text-xs font-medium text-muted-foreground">الحالة</th>
                            <th class="text-center px-4 py-3 text-xs font-medium text-muted-foreground">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="booking in filteredBookings" :key="booking.id">
                            <tr class="border-b border-border hover:bg-muted/50 transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-muted flex items-center justify-center text-xs font-bold text-muted-foreground shrink-0" x-text="(booking.customer?.fullName || '?')[0]"></div>
                                        <span class="text-sm font-medium text-foreground" x-text="booking.customer?.fullName || '—'"></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-muted-foreground" x-text="booking.customer?.phone || '—'"></td>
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
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <button x-on:click="viewDetails(booking)" class="p-1.5 rounded hover:bg-accent transition-all text-muted-foreground">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                        <button x-on:click="editBooking(booking)" class="p-1.5 rounded hover:bg-accent transition-all text-muted-foreground">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button x-on:click="confirmAction(booking, 'confirmed')" x-show="booking.status === 'pending'" class="p-1.5 rounded hover:bg-emerald-50 transition-all text-emerald-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                        <button x-on:click="confirmAction(booking, 'cancelled')" x-show="booking.status !== 'cancelled'" class="p-1.5 rounded hover:bg-red-50 transition-all text-red-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <p x-show="filteredBookings.length === 0" class="text-sm text-center py-8 text-muted-foreground">لا توجد حجوزات</p>
        </div>
    </div>

    {{-- View Details Modal --}}
    <div x-show="viewing" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-on:click="viewing = null" class="absolute inset-0 bg-black/40"></div>
        <div class="relative bg-card rounded-xl max-w-md w-full p-6" style="box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <h3 class="text-sm font-semibold text-foreground mb-4">تفاصيل الحجز</h3>
            <template x-if="selected">
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between pb-2 border-b border-border"><span class="text-muted-foreground">العميل</span><span class="font-medium text-foreground" x-text="selected.customer?.fullName"></span></div>
                    <div class="flex justify-between pb-2 border-b border-border"><span class="text-muted-foreground">الهاتف</span><span class="font-medium text-foreground" x-text="selected.customer?.phone"></span></div>
                    <div class="flex justify-between pb-2 border-b border-border"><span class="text-muted-foreground">المناسبة</span><span class="font-medium text-foreground" x-text="selected.event_type?.nameAr"></span></div>
                    <div class="flex justify-between pb-2 border-b border-border"><span class="text-muted-foreground">التاريخ</span><span class="font-medium text-foreground" x-text="selected.eventDate || selected.event_date"></span></div>
                    <div class="flex justify-between pb-2 border-b border-border"><span class="text-muted-foreground">المبلغ</span><span class="font-medium text-foreground" x-text="selected.totalAmount?.toLocaleString() + ' دج'"></span></div>
                    <div class="flex justify-between pb-2 border-b border-border"><span class="text-muted-foreground">الولاية</span><span class="font-medium text-foreground" x-text="selected.wilaya?.name || selected.wilaya_name || '—'"></span></div>
                    <div><span class="text-muted-foreground">الوصف</span><p class="mt-1 text-foreground" x-text="selected.description || 'لا يوجد'"></p></div>
                </div>
            </template>
            <button x-on:click="viewing = null" class="w-full mt-4 py-2 rounded-lg text-sm font-medium bg-muted text-muted-foreground hover:bg-accent transition-colors">إغلاق</button>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="editing" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-on:click="editing = false" class="absolute inset-0 bg-black/40"></div>
        <div class="relative bg-card rounded-xl max-w-md w-full p-6" style="box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <h3 class="text-sm font-semibold text-foreground mb-4">تعديل الحجز</h3>
            <form x-on:submit.prevent="updateBooking" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">المبلغ</label>
                    <input type="number" x-model="editForm.totalAmount" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">الحالة</label>
                    <select x-model="editForm.status" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                        <option value="pending">قيد الانتظار</option>
                        <option value="confirmed">مؤكد</option>
                        <option value="cancelled">ملغي</option>
                    </select>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" x-bind:disabled="saving" class="flex-1 py-2 rounded-lg text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 transition-colors disabled:opacity-50" x-text="saving ? 'جاري الحفظ...' : 'حفظ'"></button>
                    <button type="button" x-on:click="editing = false" class="flex-1 py-2 rounded-lg text-sm font-medium bg-muted text-muted-foreground hover:bg-accent transition-colors">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Confirm Action Modal --}}
    <div x-show="actionTarget" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-on:click="actionTarget = null" class="absolute inset-0 bg-black/40"></div>
        <div class="relative bg-card rounded-xl max-w-sm w-full p-6 text-center" style="box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <h3 class="text-sm font-semibold text-foreground mb-1">تأكيد</h3>
            <p class="text-sm text-muted-foreground mb-4">هل أنت متأكد من <span x-text="actionStatus === 'confirmed' ? 'تأكيد' : 'إلغاء'"></span> هذا الحجز؟</p>
            <div class="flex gap-2">
                <button x-on:click="performAction" x-bind:disabled="saving" class="flex-1 py-2 rounded-lg text-sm font-medium text-white" x-bind:style="{ backgroundColor: actionStatus === 'confirmed' ? '#10b981' : '#ef4444' }" x-text="saving ? 'جاري...' : 'تأكيد'"></button>
                <button x-on:click="actionTarget = null" class="flex-1 py-2 rounded-lg text-sm font-medium bg-muted text-muted-foreground hover:bg-accent transition-colors">إلغاء</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('bookingsManager', () => ({
            bookings: [],
            filteredBookings: [],
            loading: true,
            filters: { search: '', status: '' },
            viewing: false,
            editing: false,
            selected: null,
            editForm: { totalAmount: '', status: '' },
            editingId: null,
            saving: false,
            actionTarget: null,
            actionStatus: null,

            token() { return localStorage.getItem('token'); },
            authHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Accept': 'application/json', 'Content-Type': 'application/json' }; },

            init() { this.load(); },

            load() {
                this.loading = true;
                fetch('/api/bookings', { headers: this.authHeaders() })
                    .then(r => r.json())
                    .then(d => {
                        this.bookings = d.data || d;
                        this.filteredBookings = [...this.bookings];
                        this.loading = false;
                    }).catch(() => { this.loading = false; });
            },

            applyFilters() {
                this.filteredBookings = this.bookings.filter(b => {
                    const name = (b.customer?.fullName || '').toLowerCase();
                    const phone = (b.customer?.phone || '');
                    const q = this.filters.search.toLowerCase();
                    const matchesSearch = !q || name.includes(q) || phone.includes(q);
                    const matchesStatus = !this.filters.status || b.status === this.filters.status;
                    return matchesSearch && matchesStatus;
                });
            },

            viewDetails(booking) { this.selected = booking; this.viewing = true; },

            editBooking(booking) {
                this.editingId = booking.id;
                this.editForm = { totalAmount: booking.totalAmount || '', status: booking.status };
                this.editing = true;
            },

            updateBooking() {
                this.saving = true;
                fetch('/api/admin/bookings/' + this.editingId, {
                    method: 'PUT',
                    headers: this.authHeaders(),
                    body: JSON.stringify(this.editForm),
                }).then(r => r.json()).then(d => {
                    this.saving = false;
                    if (d.id) { this.editing = false; this.load(); }
                }).catch(() => { this.saving = false; });
            },

            confirmAction(booking, status) { this.actionTarget = booking; this.actionStatus = status; },

            performAction() {
                this.saving = true;
                fetch('/api/admin/bookings/' + this.actionTarget.id, {
                    method: 'PUT',
                    headers: this.authHeaders(),
                    body: JSON.stringify({ status: this.actionStatus }),
                }).then(r => r.json()).then(d => {
                    this.saving = false;
                    if (d.id) { this.actionTarget = null; this.load(); }
                }).catch(() => { this.saving = false; });
            },
        }));
    });
</script>
@endsection
