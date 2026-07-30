@extends('layouts.admin')

@section('title', 'الرأس والتذييل - BloomEvents')
@section('page-title', 'الرأس والتذييل')
@section('page-description', 'إدارة رأس وتذييل الموقع')
@section('active-header-footer', 'bg-primary text-primary-foreground')

@section('content')
<div x-data="headerFooterManager()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Header --}}
        <div class="bg-card rounded-xl p-5" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-8 h-8 rounded-lg gold-gradient flex items-center justify-center text-white shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </div>
                <h3 class="text-sm font-semibold text-foreground">الرأس (Header)</h3>
            </div>
            <form x-on:submit.prevent="saveHeader" class="space-y-3">
                <div>
                    <label class="block text-xs font-medium mb-1 text-muted-foreground">عنوان الموقع</label>
                    <input type="text" x-model="header.site_name" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-muted-foreground">الوصف</label>
                    <textarea x-model="header.site_description" rows="2" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));"></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="submit" x-bind:disabled="savingHeader" class="bg-primary text-primary-foreground hover:bg-primary/90 transition-colors text-xs font-medium px-3 py-1.5 rounded" x-text="savingHeader ? '...' : 'حفظ'"></button>
                    <button type="button" x-on:click="seedData" class="bg-muted text-muted-foreground hover:bg-accent transition-colors text-xs font-medium px-3 py-1.5 rounded" style="border: 1px solid hsl(var(--border));">تعبئة تجريبية</button>
                </div>
            </form>
        </div>

        {{-- Footer --}}
        <div class="bg-card rounded-xl p-5" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="flex items-center gap-2.5 mb-4">
                <div class="w-8 h-8 rounded-lg gold-gradient flex items-center justify-center text-white shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </div>
                <h3 class="text-sm font-semibold text-foreground">التذييل (Footer)</h3>
            </div>
            <form x-on:submit.prevent="saveFooter" class="space-y-3">
                <div>
                    <label class="block text-xs font-medium mb-1 text-muted-foreground">نص التذييل</label>
                    <input type="text" x-model="footer.copyright_text" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-muted-foreground">الوصف</label>
                    <textarea x-model="footer.description" rows="2" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-muted-foreground">رابط فيسبوك</label>
                    <input type="url" x-model="footer.facebook_url" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-muted-foreground">رابط إنستغرام</label>
                    <input type="url" x-model="footer.instagram_url" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1 text-muted-foreground">رابط واتساب</label>
                    <input type="url" x-model="footer.whatsapp_url" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                </div>
                <div class="flex gap-2">
                    <button type="submit" x-bind:disabled="savingFooter" class="bg-primary text-primary-foreground hover:bg-primary/90 transition-colors text-xs font-medium px-3 py-1.5 rounded" x-text="savingFooter ? '...' : 'حفظ'"></button>
                    <button type="button" x-on:click="seedData" class="bg-muted text-muted-foreground hover:bg-accent transition-colors text-xs font-medium px-3 py-1.5 rounded" style="border: 1px solid hsl(var(--border));">تعبئة تجريبية</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Seed confirmation --}}
    <div x-show="seedModal" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div x-on:click="seedModal = false" class="absolute inset-0 bg-black/40"></div>
        <div class="relative bg-card rounded-xl max-w-sm w-full p-6 text-center" style="box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
            <div class="w-12 h-12 mx-auto mb-3 rounded-full flex items-center justify-center" style="background: rgba(197,160,101,0.15);">
                <svg class="w-6 h-6" style="color: #C5A065;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </div>
            <h3 class="text-sm font-semibold mb-1 text-foreground">تعبئة بيانات تجريبية</h3>
            <p class="text-xs mb-5 text-muted-foreground">سيتم إنشاء بيانات تجريبية للرأس والتذييل. هل تريد المتابعة؟</p>
            <div class="flex gap-2">
                <button x-on:click="runSeed" x-bind:disabled="seeding" class="flex-1 py-2 rounded-lg text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 transition-colors disabled:opacity-50" x-text="seeding ? 'جاري...' : 'تأكيد'"></button>
                <button x-on:click="seedModal = false" class="flex-1 py-2 rounded-lg text-sm font-medium bg-muted text-muted-foreground hover:bg-accent transition-colors" style="border: 1px solid hsl(var(--border));">إلغاء</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('headerFooterManager', () => ({
            loading: true,
            savingHeader: false,
            savingFooter: false,
            seeding: false,
            seedModal: false,
            headerId: null,
            footerId: null,
            header: { site_name: 'BloomEvents', site_description: 'منظم حفلات و فعاليات في الجزائر' },
            footer: { copyright_text: 'جميع الحقوق محفوظة © BloomEvents', description: 'نصنع لحظاتك السعيدة بلمسة من الأناقة والإبداع', facebook_url: 'https://facebook.com/bloomevents', instagram_url: 'https://instagram.com/bloomevents', whatsapp_url: 'https://wa.me/21300000000' },

            token() { return localStorage.getItem('token'); },
            authHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Content-Type': 'application/json', 'Accept': 'application/json' }; },

            init() {
                Promise.all([
                    fetch('/api/admin/headers', { headers: this.authHeaders() }).then(r => r.json()).catch(() => []),
                    fetch('/api/admin/footers', { headers: this.authHeaders() }).then(r => r.json()).catch(() => []),
                ]).then(([headers, footers]) => {
                    const activeHeader = Array.isArray(headers) ? headers.find(h => h.isActive) : null;
                    const activeFooter = Array.isArray(footers) ? footers.find(f => f.isActive) : null;
                    if (activeHeader) {
                        this.headerId = activeHeader.id;
                        this.header.site_name = activeHeader.name || 'BloomEvents';
                        try { const d = JSON.parse(activeHeader.design); this.header.site_description = d.description || ''; } catch(e) {}
                    }
                    if (activeFooter) {
                        this.footerId = activeFooter.id;
                        try { const b = JSON.parse(activeFooter.bottom); this.footer.copyright_text = b.text || ''; } catch(e) {}
                        try { const d = JSON.parse(activeFooter.design); this.footer.description = d.description || ''; } catch(e) {}
                        try { const cols = JSON.parse(activeFooter.columns); cols.forEach(c => { if (c.links) c.links.forEach(l => { if (l.url?.includes('facebook')) this.footer.facebook_url = l.url; if (l.url?.includes('instagram')) this.footer.instagram_url = l.url; if (l.url?.includes('wa.me')) this.footer.whatsapp_url = l.url; }); }); } catch(e) {}
                    }
                    this.loading = false;
                }).catch(() => { this.loading = false; });
            },

            saveHeader() {
                if (!this.headerId) return;
                this.savingHeader = true;
                const payload = { name: this.header.site_name };
                fetch('/api/admin/headers/' + this.headerId, {
                    method: 'PUT',
                    headers: this.authHeaders(),
                    body: JSON.stringify(payload),
                }).then(r => r.json()).then(d => { this.savingHeader = false; }).catch(() => { this.savingHeader = false; });
            },

            saveFooter() {
                if (!this.footerId) return;
                this.savingFooter = true;
                const payload = { name: this.footer.copyright_text };
                fetch('/api/admin/footers/' + this.footerId, {
                    method: 'PUT',
                    headers: this.authHeaders(),
                    body: JSON.stringify(payload),
                }).then(r => r.json()).then(d => { this.savingFooter = false; }).catch(() => { this.savingFooter = false; });
            },

            seedData() { this.seedModal = true; },

            runSeed() {
                this.seeding = true;
                fetch('/api/admin/header-footer/seed', {
                    method: 'POST',
                    headers: this.authHeaders(),
                }).then(r => r.json()).then(d => {
                    this.seeding = false;
                    this.seedModal = false;
                    if (d.header && d.footer) this.init();
                }).catch(() => { this.seeding = false; this.seedModal = false; });
            },
        }));
    });
</script>
@endsection
