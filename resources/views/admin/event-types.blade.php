@extends('layouts.admin')

@section('title', 'أنواع المناسبات - BloomEvents')
@section('page-title', 'المناسبات')
@section('page-description', 'إدارة أنواع المناسبات المتاحة')
@section('active-event-types', 'bg-primary text-primary-foreground')

@section('content')
<div x-data="eventTypesManager()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak>
        <div class="flex items-center justify-between mb-4">
            <p class="text-xs text-muted-foreground" x-text="eventTypes.length + ' نوع مناسبة'"></p>
            <button x-on:click="openCreateModal" class="bg-primary text-primary-foreground hover:bg-primary/90 transition-colors text-xs font-medium px-3 py-1.5 rounded">+ إضافة</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <template x-for="et in eventTypes" :key="et.id">
                <div class="bg-card rounded-xl p-5" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-10 h-10 rounded-lg gold-gradient flex items-center justify-center text-white shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        </div>
                        <div class="flex gap-1">
                            <button x-on:click="openEditModal(et)" class="p-1.5 rounded hover:bg-accent transition-all text-muted-foreground">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button x-on:click="confirmDelete(et)" class="p-1.5 rounded hover:bg-red-50 transition-all text-muted-foreground">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>
                    <h3 class="text-sm font-bold mb-0.5 text-foreground" x-text="et.nameAr || et.name"></h3>
                    <p class="text-xs line-clamp-2 text-muted-foreground" x-text="et.description"></p>
                    <div class="mt-3 flex items-center justify-between text-xs">
                        <span class="font-semibold text-primary" x-text="et.basePrice ? et.basePrice + ' دج' : '—'"></span>
                        <span class="text-muted-foreground">ترتيب: <span class="font-semibold text-muted-foreground" x-text="et.sortOrder || 0"></span></span>
                    </div>
                </div>
            </template>
            <div x-show="eventTypes.length === 0" class="col-span-full text-center py-12 text-muted-foreground">لا توجد أنواع مناسبات</div>
        </div>
    </div>

    {{-- Create/Edit Modal --}}
    <div x-show="modalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-on:click="modalOpen = false" class="absolute inset-0 bg-black/40"></div>
        <div class="relative bg-card rounded-xl max-w-md w-full p-6" style="box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <h3 class="text-base font-semibold mb-5 text-foreground" x-text="editing ? 'تعديل نوع مناسبة' : 'إضافة نوع مناسبة'"></h3>
            <form x-on:submit.prevent="save" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">الاسم (بالعربية)</label>
                    <input type="text" x-model="form.nameAr" required class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">الوصف</label>
                    <textarea x-model="form.description" rows="3" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">السعر الأساسي (دج)</label>
                    <input type="number" x-model="form.basePrice" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">ترتيب العرض</label>
                    <input type="number" x-model="form.sortOrder" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div class="flex gap-2">
                    <button type="submit" x-bind:disabled="saving" class="flex-1 py-2 rounded-lg text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 transition-colors disabled:opacity-50" x-text="saving ? 'جاري الحفظ...' : 'حفظ'"></button>
                    <button type="button" x-on:click="modalOpen = false" class="flex-1 py-2 rounded-lg text-sm font-medium bg-muted text-muted-foreground hover:bg-accent transition-colors" style="border: 1px solid hsl(var(--border));">إلغاء</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Delete confirmation --}}
    <div x-show="deleteTarget" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-on:click="deleteTarget = null" class="absolute inset-0 bg-black/40"></div>
        <div class="relative bg-card rounded-xl max-w-sm w-full p-6 text-center" style="box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <div class="w-12 h-12 mx-auto mb-3 rounded-full flex items-center justify-center" style="background: #fef2f2;">
                <svg class="w-6 h-6" style="color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <h3 class="text-base font-semibold mb-1 text-foreground">تأكيد الحذف</h3>
            <p class="text-xs mb-5 text-muted-foreground">هل أنت متأكد من حذف <span class="font-semibold" x-text="deleteTarget?.name"></span>؟</p>
            <div class="flex gap-2">
                <button x-on:click="deleteEventType" x-bind:disabled="saving" class="flex-1 py-2 rounded-lg text-sm font-medium text-white disabled:opacity-50" style="background: #ef4444;" x-text="saving ? 'جاري الحذف...' : 'حذف'"></button>
                <button x-on:click="deleteTarget = null" class="flex-1 py-2 rounded-lg text-sm font-medium bg-muted text-muted-foreground hover:bg-accent transition-colors" style="border: 1px solid hsl(var(--border));">إلغاء</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('eventTypesManager', () => ({
            eventTypes: [],
            loading: true,
            modalOpen: false,
            editing: false,
            saving: false,
            deleteTarget: null,
            editingId: null,
            form: { nameAr: '', description: '', basePrice: '', sortOrder: 0 },

            init() { this.load(); },

            token() { return localStorage.getItem('token'); },
            authHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Content-Type': 'application/json', 'Accept': 'application/json' }; },

            load() {
                this.loading = true;
                fetch('/api/event-types', { headers: this.authHeaders() })
                    .then(r => r.json())
                    .then(d => { this.eventTypes = d.data || d; this.loading = false; })
                    .catch(() => { this.loading = false; });
            },

            openCreateModal() {
                this.editing = false;
                this.editingId = null;
                this.form = { nameAr: '', description: '', basePrice: '', sortOrder: 0 };
                this.modalOpen = true;
            },

            openEditModal(et) {
                this.editing = true;
                this.editingId = et.id;
                this.form = { nameAr: et.nameAr, description: et.description || '', basePrice: et.basePrice || '', sortOrder: et.sortOrder || 0 };
                this.modalOpen = true;
            },

            save() {
                this.saving = true;
                const url = this.editing ? '/api/admin/event-types/' + this.editingId : '/api/admin/event-types';
                const method = this.editing ? 'PUT' : 'POST';
                fetch(url, {
                    method,
                    headers: this.authHeaders(),
                    body: JSON.stringify(this.form),
                }).then(r => r.json()).then(d => { this.saving = false; if (d.id) { this.modalOpen = false; this.load(); } });
            },

            confirmDelete(et) { this.deleteTarget = et; },

            deleteEventType() {
                this.saving = true;
                fetch('/api/admin/event-types/' + this.deleteTarget.id, {
                    method: 'DELETE',
                    headers: this.authHeaders(),
                }).then(r => r.json()).then(d => { this.saving = false; if (d.message) { this.deleteTarget = null; this.load(); } });
            },
        }));
    });
</script>
@endsection
