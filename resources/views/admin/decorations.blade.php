@extends('layouts.admin')

@section('title', 'الديكور - BloomEvents')
@section('page-title', 'الديكور')
@section('page-description', 'إدارة باقات وخيارات الديكور')
@section('active-decorations', 'bg-primary text-primary-foreground')

@section('content')
<div x-data="decorationsManager()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak>
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-1.5">
                <button x-on:click="categoryFilter = ''" x-bind:class="categoryFilter === '' ? 'bg-primary text-primary-foreground' : 'hover:bg-accent text-muted-foreground'" class="px-3 py-1.5 rounded text-xs font-medium transition-all">الكل</button>
                <template x-for="cat in categories" :key="cat">
                    <button x-on:click="categoryFilter = cat" x-bind:class="categoryFilter === cat ? 'bg-primary text-primary-foreground' : 'hover:bg-accent text-muted-foreground'" class="px-3 py-1.5 rounded text-xs font-medium transition-all" x-text="cat"></button>
                </template>
            </div>
            <button x-on:click="openCreateModal" class="bg-primary text-primary-foreground hover:bg-primary/90 transition-colors text-xs font-medium px-3 py-1.5 rounded">+ إضافة</button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <template x-for="dec in filteredDecorations" :key="dec.id">
                <div class="bg-card rounded-xl overflow-hidden" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                    <div class="aspect-[4/3] bg-muted">
                        <img x-bind:src="dec.image_url || '/placeholder.svg'" x-bind:alt="dec.name" class="w-full h-full object-cover">
                    </div>
                    <div class="p-4">
                        <div class="flex items-start justify-between mb-2">
                            <div>
                                <h3 class="text-sm font-bold text-foreground" x-text="dec.name"></h3>
                                <p class="text-[11px] font-medium text-primary" x-text="dec.category"></p>
                            </div>
                            <div class="flex gap-1">
                                <button x-on:click="openEditModal(dec)" class="p-1.5 rounded hover:bg-accent transition-all text-muted-foreground">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button x-on:click="confirmDelete(dec)" class="p-1.5 rounded hover:bg-red-50 transition-all text-muted-foreground">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                        <p class="text-xs line-clamp-2 text-muted-foreground" x-text="dec.description"></p>
                        <p class="mt-2 font-bold text-sm text-primary" x-text="dec.price ? dec.price + ' دج' : ''"></p>
                    </div>
                </div>
            </template>
            <div x-show="filteredDecorations.length === 0" class="col-span-full text-center py-12 text-muted-foreground">لا توجد ديكورات</div>
        </div>
    </div>

    {{-- Modal --}}
    <div x-show="modalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-on:click="modalOpen = false" class="absolute inset-0 bg-black/40"></div>
        <div class="relative bg-card rounded-xl max-w-md w-full p-6" style="box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <h3 class="text-base font-semibold mb-5 text-foreground" x-text="editing ? 'تعديل ديكور' : 'إضافة ديكور'"></h3>
            <form x-on:submit.prevent="save" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">الاسم</label>
                    <input type="text" x-model="form.name" required class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">نوع المناسبة</label>
                    <select x-model="form.event_type_id" required class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                        <option value="">-- اختر --</option>
                        <template x-for="et in eventTypes" :key="et.id">
                            <option x-bind:value="et.id" x-text="et.nameAr || et.name"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">الوصف</label>
                    <textarea x-model="form.description" rows="2" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-muted-foreground mb-1.5">التصنيف</label>
                        <input type="text" x-model="form.category" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-muted-foreground mb-1.5">السعر (دج)</label>
                        <input type="number" x-model="form.price" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">رابط الصورة</label>
                    <input type="url" x-model="form.image_url" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));" placeholder="https://...">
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
                <button x-on:click="deleteDecoration" x-bind:disabled="saving" class="flex-1 py-2 rounded-lg text-sm font-medium text-white disabled:opacity-50" style="background: #ef4444;" x-text="saving ? 'جاري الحذف...' : 'حذف'"></button>
                <button x-on:click="deleteTarget = null" class="flex-1 py-2 rounded-lg text-sm font-medium bg-muted text-muted-foreground hover:bg-accent transition-colors" style="border: 1px solid hsl(var(--border));">إلغاء</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('decorationsManager', () => ({
            decorations: [],
            eventTypes: [],
            categories: [],
            categoryFilter: '',
            loading: true,
            modalOpen: false,
            editing: false,
            saving: false,
            deleteTarget: null,
            editingId: null,
            form: { name: '', event_type_id: '', description: '', category: '', price: '', image_url: '' },

            get filteredDecorations() {
                if (!this.categoryFilter) return this.decorations;
                return this.decorations.filter(d => d.category === this.categoryFilter);
            },

            init() { this.loadEventTypes(); this.load(); },

            token() { return localStorage.getItem('token'); },
            authHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Content-Type': 'application/json', 'Accept': 'application/json' }; },

            loadEventTypes() {
                fetch('/api/event-types', { headers: this.authHeaders() })
                    .then(r => r.json())
                    .then(d => { this.eventTypes = d.data || d; });
            },

            load() {
                this.loading = true;
                fetch('/api/decorations', { headers: this.authHeaders() })
                    .then(r => r.json())
                    .then(d => {
                        const items = d.data || d;
                        this.decorations = items;
                        this.categories = [...new Set(items.map(i => i.category).filter(Boolean))];
                        this.loading = false;
                    })
                    .catch(() => { this.loading = false; });
            },

            openCreateModal() {
                this.editing = false;
                this.editingId = null;
                this.form = { name: '', event_type_id: '', description: '', category: '', price: '', image_url: '' };
                this.modalOpen = true;
            },

            openEditModal(dec) {
                this.editing = true;
                this.editingId = dec.id;
                this.form = { name: dec.name, event_type_id: dec.event_type_id || '', description: dec.description || '', category: dec.category || '', price: dec.price || '', image_url: dec.image_url || '' };
                this.modalOpen = true;
            },

            save() {
                this.saving = true;
                const url = this.editing ? '/api/decorations/' + this.editingId : '/api/decorations';
                const method = this.editing ? 'PUT' : 'POST';
                fetch(url, {
                    method,
                    headers: this.authHeaders(),
                    body: JSON.stringify(this.form),
                }).then(r => r.json()).then(d => { this.saving = false; if (d.id) { this.modalOpen = false; this.load(); } });
            },

            confirmDelete(dec) { this.deleteTarget = dec; },

            deleteDecoration() {
                this.saving = true;
                fetch('/api/decorations/' + this.deleteTarget.id, {
                    method: 'DELETE',
                    headers: this.authHeaders(),
                }).then(r => r.json()).then(d => { this.saving = false; if (d.message) { this.deleteTarget = null; this.load(); } });
            },
        }));
    });
</script>
@endsection
