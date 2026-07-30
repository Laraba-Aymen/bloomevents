@extends('layouts.admin')

@section('title', 'الصفحات - BloomEvents')
@section('page-title', 'الصفحات')
@section('page-description', 'إدارة صفحات الموقع الثابتة')
@section('active-pages', 'bg-primary text-primary-foreground')

@section('content')
<div x-data="pagesManager()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak>
        <div class="flex items-center justify-between mb-4">
            <p class="text-xs text-muted-foreground" x-text="pages.length + ' صفحة'"></p>
            <button x-on:click="openCreateModal" class="bg-primary text-primary-foreground hover:bg-primary/90 transition-colors text-xs font-medium px-3 py-1.5 rounded">+ إضافة</button>
        </div>

        <div class="bg-card rounded-xl overflow-hidden" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-muted">
                            <th class="text-right px-4 py-2.5 text-xs font-medium text-muted-foreground">العنوان</th>
                            <th class="text-right px-4 py-2.5 text-xs font-medium text-muted-foreground">الرابط</th>
                            <th class="text-right px-4 py-2.5 text-xs font-medium text-muted-foreground">الحالة</th>
                            <th class="text-center px-4 py-2.5 text-xs font-medium text-muted-foreground"></th>
                        </tr>
                    </thead>
                    <tbody class="border-t border-border">
                        <template x-for="page in pages" :key="page.id">
                            <tr class="border-b border-border hover:bg-muted/50 transition-colors">
                                <td class="px-4 py-3">
                                    <span class="text-sm font-medium text-foreground" x-text="page.title"></span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-xs text-muted-foreground" x-text="'/' + page.slug"></span>
                                </td>
                                <td class="px-4 py-3">
                                    <button x-on:click="togglePublish(page)" x-bind:class="page.status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-muted text-muted-foreground'" class="px-2 py-0.5 rounded text-[11px] font-medium transition-all" x-text="page.status === 'published' ? 'منشور' : 'مسودة'"></button>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <button x-on:click="openEditModal(page)" class="p-1.5 rounded hover:bg-accent transition-all text-muted-foreground">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button x-on:click="confirmDelete(page)" class="p-1.5 rounded hover:bg-red-50 transition-all text-muted-foreground">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <p x-show="pages.length === 0" class="text-xs text-center py-8 text-muted-foreground">لا توجد صفحات</p>
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div x-show="modalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-on:click="modalOpen = false" class="absolute inset-0 bg-black/40"></div>
        <div class="relative bg-card rounded-xl max-w-lg w-full p-6" style="box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <h3 class="text-base font-semibold mb-5 text-foreground" x-text="editing ? 'تعديل صفحة' : 'إضافة صفحة'"></h3>
            <form x-on:submit.prevent="save" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">العنوان</label>
                    <input type="text" x-model="form.title" required class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">الرابط (Slug)</label>
                    <input type="text" x-model="form.slug" required class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">المحتوى</label>
                    <textarea x-model="form.content" rows="6" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));"></textarea>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" x-model="form.publish" id="is_published" class="w-4 h-4 rounded bg-card" style="border: 1px solid hsl(var(--border));">
                    <label for="is_published" class="text-sm text-muted-foreground">نشر الصفحة</label>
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
            <p class="text-xs mb-5 text-muted-foreground">هل أنت متأكد من حذف <span class="font-semibold" x-text="deleteTarget?.title"></span>؟</p>
            <div class="flex gap-2">
                <button x-on:click="deletePage" x-bind:disabled="saving" class="flex-1 py-2 rounded-lg text-sm font-medium text-white disabled:opacity-50" style="background: #ef4444;" x-text="saving ? 'جاري الحذف...' : 'حذف'"></button>
                <button x-on:click="deleteTarget = null" class="flex-1 py-2 rounded-lg text-sm font-medium bg-muted text-muted-foreground hover:bg-accent transition-colors" style="border: 1px solid hsl(var(--border));">إلغاء</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('pagesManager', () => ({
            pages: [],
            loading: true,
            modalOpen: false,
            editing: false,
            saving: false,
            deleteTarget: null,
            editingId: null,
            form: { title: '', slug: '', content: '', publish: false },

            init() { this.load(); },

            token() { return localStorage.getItem('token'); },
            authHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Content-Type': 'application/json', 'Accept': 'application/json' }; },

            load() {
                this.loading = true;
                fetch('/api/admin/pages', { headers: this.authHeaders() })
                    .then(r => r.json())
                    .then(d => { this.pages = d.data || d; this.loading = false; })
                    .catch(() => { this.loading = false; });
            },

            openCreateModal() {
                this.editing = false;
                this.editingId = null;
                this.form = { title: '', slug: '', content: '', publish: false };
                this.modalOpen = true;
            },

            openEditModal(page) {
                this.editing = true;
                this.editingId = page.id;
                this.form = { title: page.title, slug: page.slug, content: page.content || '', publish: page.status === 'published' };
                this.modalOpen = true;
            },

            save() {
                this.saving = true;
                const payload = { title: this.form.title, slug: this.form.slug, status: this.form.publish ? 'published' : 'draft' };
                const url = this.editing ? '/api/admin/pages/' + this.editingId : '/api/admin/pages';
                const method = this.editing ? 'PUT' : 'POST';
                fetch(url, { method, headers: this.authHeaders(), body: JSON.stringify(payload) })
                    .then(r => r.json())
                    .then(d => { this.saving = false; if (d.id) { this.modalOpen = false; this.load(); } });
            },

            togglePublish(page) {
                const newStatus = page.status === 'published' ? 'draft' : 'published';
                fetch('/api/admin/pages/' + page.id, {
                    method: 'PUT',
                    headers: this.authHeaders(),
                    body: JSON.stringify({ status: newStatus }),
                }).then(r => r.json()).then(d => { if (d.id) this.load(); });
            },

            confirmDelete(page) { this.deleteTarget = page; },

            deletePage() {
                this.saving = true;
                fetch('/api/admin/pages/' + this.deleteTarget.id, {
                    method: 'DELETE',
                    headers: this.authHeaders(),
                }).then(r => r.json()).then(d => { this.saving = false; if (d.message) { this.deleteTarget = null; this.load(); } });
            },
        }));
    });
</script>
@endsection
