@extends('layouts.admin')

@section('title', 'تحرير الصفحة الرئيسية - BloomEvents')
@section('page-title', 'تحرير الصفحة الرئيسية')
@section('page-description', 'تعديل نصوص وصور أقسام الصفحة الرئيسية')
@section('active-pages', 'bg-primary text-primary-foreground')

@section('content')
<div x-data="pageBuilder()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak class="space-y-4">
        <div x-show="message" x-transition class="px-4 py-3 rounded-lg text-sm font-medium" x-bind:class="messageType === 'error' ? 'bg-red-50 text-red-700' : 'bg-emerald-50 text-emerald-700'" style="border: 1px solid hsl(var(--border));" x-text="message"></div>
        <div class="flex items-center justify-between">
            <p class="text-sm text-muted-foreground"><span x-text="sections.length"></span> قسم</p>
        </div>

        <template x-for="section in sections" :key="section.section_key">
            <div class="bg-card rounded-xl" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <button x-on:click="toggleSection(section.section_key)" class="w-full flex items-center justify-between px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg gold-gradient flex items-center justify-center text-white text-xs font-bold shrink-0" x-text="section.section_key.substring(0,2)"></div>
                        <div class="text-right">
                            <h3 class="text-sm font-semibold text-foreground" x-text="sectionKeyName(section.section_key)"></h3>
                            <p class="text-xs text-muted-foreground" x-text="section.title || 'بدون عنوان'"></p>
                        </div>
                    </div>
                    <svg class="w-4 h-4 text-muted-foreground transition-transform" x-bind:class="openSections.includes(section.section_key) ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="openSections.includes(section.section_key)" x-cloak class="px-5 pb-5 border-t border-border pt-4">
                    <form x-on:submit.prevent="saveSection(section)" class="space-y-4">
                        {{-- Common fields --}}
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1.5">العنوان</label>
                            <input type="text" x-model="section.title" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1.5">العنوان الفرعي</label>
                            <input type="text" x-model="section.subtitle" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-muted-foreground mb-1.5">المحتوى</label>
                            <textarea x-model="section.content" rows="4" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));"></textarea>
                        </div>

                        {{-- Hero-specific: background --}}
                        <template x-if="section.section_key === 'hero'">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">صورة الخلفية</label>
                                    <div class="flex items-center gap-3">
                                        <div class="flex-1">
                                            <input type="text" x-model="section.image" placeholder="رابط الصورة أو ارفع صورة" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                                        </div>
                                        <label class="shrink-0 px-4 py-2 rounded-lg text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 transition-colors cursor-pointer">
                                            رفع
                                            <input type="file" accept="image/*" class="hidden" x-on:change="uploadImage($event, section)">
                                        </label>
                                    </div>
                                    <div x-show="section.image" class="mt-2">
                                        <img x-bind:src="section.image" class="h-24 rounded-lg object-cover" style="border: 1px solid hsl(var(--border));">
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-sm font-medium text-muted-foreground mb-1.5">شفافية الطبقة</label>
                                        <input type="range" x-model="section.settings?.overlay_opacity" min="0" max="1" step="0.1" class="w-full">
                                        <span class="text-xs text-muted-foreground" x-text="section.settings?.overlay_opacity || 0.5"></span>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-muted-foreground mb-1.5">لون الخلفية</label>
                                        <input type="color" x-model="section.settings?.background_color" class="w-full h-9 rounded-lg cursor-pointer" style="border: 1px solid hsl(var(--border));">
                                    </div>
                                </div>
                            </div>
                        </template>

                        {{-- Button fields (hero, cta) --}}
                        <template x-if="['hero', 'cta'].includes(section.section_key)">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">نص الزر</label>
                                    <input type="text" x-model="section.button_text" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-muted-foreground mb-1.5">رابط الزر</label>
                                    <input type="text" x-model="section.button_url" class="w-full px-3 py-2 rounded-lg text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                                </div>
                            </div>
                        </template>

                        {{-- About: features editor --}}
                        <template x-if="section.section_key === 'about'">
                            <div>
                                <label class="block text-sm font-medium text-muted-foreground mb-1.5">المميزات</label>
                                <template x-for="(feat, fi) in (section.additional_images || [])" :key="fi">
                                    <div class="flex items-start gap-2 mb-2 p-3 rounded-lg" style="border: 1px solid hsl(var(--border)); background: hsl(var(--muted))">
                                        <div class="flex-1 space-y-2">
                                            <input type="text" x-model="feat.title" placeholder="العنوان" class="w-full px-3 py-1.5 rounded text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                                            <input type="text" x-model="feat.desc" placeholder="الوصف" class="w-full px-3 py-1.5 rounded text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                                            <input type="text" x-model="feat.icon" placeholder="الأيقونة" class="w-full px-3 py-1.5 rounded text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));" maxlength="2">
                                        </div>
                                        <button type="button" x-on:click="section.additional_images.splice(fi, 1)" class="shrink-0 mt-1 p-1.5 rounded text-muted-foreground hover:text-red-500 hover:bg-red-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </template>
                                <button type="button" x-on:click="(section.additional_images = section.additional_images || []).push({ icon: '✦', title: '', desc: '' })" class="text-sm text-primary hover:underline mt-1">+ إضافة ميزة</button>
                            </div>
                        </template>

                        {{-- Process: steps editor --}}
                        <template x-if="section.section_key === 'process'">
                            <div>
                                <label class="block text-sm font-medium text-muted-foreground mb-1.5">الخطوات</label>
                                <template x-for="(step, si) in (section.additional_images || [])" :key="si">
                                    <div class="flex items-start gap-2 mb-2 p-3 rounded-lg" style="border: 1px solid hsl(var(--border)); background: hsl(var(--muted))">
                                        <div class="flex-1 space-y-2">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-bold text-muted-foreground w-5 h-5 rounded gold-gradient flex items-center justify-center text-white" x-text="step.number || (si + 1)"></span>
                                                <input type="number" x-model="step.number" placeholder="الرقم" class="w-16 px-2 py-1.5 rounded text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                                            </div>
                                            <input type="text" x-model="step.title" placeholder="العنوان" class="w-full px-3 py-1.5 rounded text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                                            <input type="text" x-model="step.desc" placeholder="الوصف" class="w-full px-3 py-1.5 rounded text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                                        </div>
                                        <button type="button" x-on:click="section.additional_images.splice(si, 1)" class="shrink-0 mt-1 p-1.5 rounded text-muted-foreground hover:text-red-500 hover:bg-red-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </template>
                                <button type="button" x-on:click="(section.additional_images = section.additional_images || []).push({ number: (section.additional_images?.length || 0) + 1, title: '', desc: '' })" class="text-sm text-primary hover:underline mt-1">+ إضافة خطوة</button>
                            </div>
                        </template>

                        {{-- Testimonials: editor --}}
                        <template x-if="section.section_key === 'testimonials'">
                            <div>
                                <label class="block text-sm font-medium text-muted-foreground mb-1.5">الآراء</label>
                                <template x-for="(t, ti) in (section.additional_images || [])" :key="ti">
                                    <div class="flex items-start gap-2 mb-2 p-3 rounded-lg" style="border: 1px solid hsl(var(--border)); background: hsl(var(--muted))">
                                        <div class="flex-1 space-y-2">
                                            <input type="text" x-model="t.name" placeholder="الاسم" class="w-full px-3 py-1.5 rounded text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                                            <textarea x-model="t.text" rows="2" placeholder="النص" class="w-full px-3 py-1.5 rounded text-sm bg-card text-foreground" style="border: 1px solid hsl(var(--border));"></textarea>
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs text-muted-foreground">التقييم:</span>
                                                <template x-for="s in 5" :key="s">
                                                    <button type="button" x-on:click="t.rating = s" x-bind:class="s <= (t.rating || 5) ? 'text-gold' : 'text-gray-300'">
                                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                    </button>
                                                </template>
                                            </div>
                                        </div>
                                        <button type="button" x-on:click="section.additional_images.splice(ti, 1)" class="shrink-0 mt-1 p-1.5 rounded text-muted-foreground hover:text-red-500 hover:bg-red-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </template>
                                <button type="button" x-on:click="(section.additional_images = section.additional_images || []).push({ name: '', text: '', rating: 5 })" class="text-sm text-primary hover:underline mt-1">+ إضافة رأي</button>
                            </div>
                        </template>

                        <div class="flex items-center gap-3 pt-2">
                            <button type="submit" x-bind:disabled="saving === section.section_key" class="px-4 py-2 rounded-lg text-sm font-medium bg-primary text-primary-foreground hover:bg-primary/90 transition-colors disabled:opacity-50" x-text="saving === section.section_key ? 'جاري الحفظ...' : 'حفظ'"></button>
                            <label class="flex items-center gap-2 text-sm text-muted-foreground cursor-pointer">
                                <input type="checkbox" x-model="section.is_active" class="w-4 h-4 rounded" style="accent-color: #C5A065;">
                                مفعل
                            </label>
                        </div>
                    </form>
                </div>
            </div>
        </template>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('pageBuilder', () => ({
            sections: [],
            loading: true,
            openSections: [],
            saving: null,
            message: null,
            messageType: 'success',

            sectionKeyName(key) {
                const names = {
                    hero: 'القسم الرئيسي (Hero)',
                    services: 'الخدمات',
                    about: 'عن المنصة',
                    process: 'خطوات العمل',
                    testimonials: 'آراء العملاء',
                    cta: 'دعوة للإجراء',
                };
                return names[key] || key;
            },

            token() { return localStorage.getItem('token'); },
            authHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Accept': 'application/json', 'Content-Type': 'application/json' }; },

            init() {
                this.loading = true;
                fetch('/api/admin/home-sections', { headers: this.authHeaders() })
                    .then(r => r.json())
                    .then(d => {
                        this.sections = d.map(s => ({
                            ...s,
                            settings: s.settings || (s.section_key === 'hero' ? { overlay_opacity: 0.5, background_color: '#1a1a2e' } : {}),
                            additional_images: s.additional_images || []
                        }));
                        this.loading = false;
                    }).catch(() => { this.loading = false; });
            },

            showMessage(msg, type) {
                this.message = msg;
                this.messageType = type || 'success';
                setTimeout(() => { this.message = null; }, 3000);
            },

            toggleSection(key) {
                const i = this.openSections.indexOf(key);
                if (i > -1) this.openSections.splice(i, 1);
                else this.openSections.push(key);
            },

            saveSection(section) {
                this.saving = section.section_key;
                this.message = null;
                fetch('/api/admin/home-sections/' + section.section_key, {
                    method: 'PUT',
                    headers: this.authHeaders(),
                    body: JSON.stringify({
                        title: section.title,
                        subtitle: section.subtitle,
                        content: section.content,
                        image: section.image,
                        additional_images: section.additional_images,
                        button_text: section.button_text,
                        button_url: section.button_url,
                        is_active: section.is_active,
                        settings: section.settings,
                    }),
                }).then(async r => {
                    const body = await r.json();
                    if (!r.ok) {
                        const msg = body?.message || body?.error || JSON.stringify(body?.errors || body);
                        throw new Error(msg || 'خطأ من الخادم');
                    }
                    return body;
                }).then(d => {
                    this.saving = null;
                    section = Object.assign(section, d);
                    if (d.section_key) {
                        this.showMessage('تم الحفظ بنجاح ✅', 'success');
                    }
                }).catch(e => {
                    this.saving = null;
                    console.error('Save error:', e);
                    this.showMessage('خطأ: ' + e.message, 'error');
                });
            },

            uploadImage(event, section) {
                const file = event.target.files[0];
                if (!file) return;
                const formData = new FormData();
                formData.append('image', file);
                fetch('/api/admin/home-sections/upload-image', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + this.token(), 'Accept': 'application/json' },
                    body: formData,
                }).then(r => r.json()).then(d => {
                    if (d.url) section.image = d.url;
                });
            },
        }));
    });
</script>
@endsection
