@extends('layouts.admin')

@section('title', 'الولايات - BloomEvents')
@section('page-title', 'الولايات')
@section('page-description', 'إدارة الولايات المتاحة للحجز')
@section('active-wilayas', 'bg-primary text-primary-foreground')

@section('content')
<div x-data="wilayasManager()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak>
        <div class="bg-card rounded-xl overflow-hidden" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
            <div class="px-4 py-3 border-b border-border">
                <p class="text-xs text-muted-foreground" x-text="wilayas.length + ' ولاية'"></p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-muted">
                            <th class="text-right px-4 py-2.5 text-xs font-medium text-muted-foreground">الرمز</th>
                            <th class="text-right px-4 py-2.5 text-xs font-medium text-muted-foreground">الولاية</th>
                            <th class="text-right px-4 py-2.5 text-xs font-medium text-muted-foreground">بالفرنسية</th>
                            <th class="text-center px-4 py-2.5 text-xs font-medium text-muted-foreground">الحالة</th>
                        </tr>
                    </thead>
                    <tbody class="border-t border-border">
                        <template x-for="w in wilayas" :key="w.id">
                            <tr class="border-b border-border hover:bg-muted/50 transition-colors">
                                <td class="px-4 py-3 text-xs font-semibold text-foreground" x-text="w.code"></td>
                                <td class="px-4 py-3 text-sm text-foreground" x-text="w.name"></td>
                                <td class="px-4 py-3 text-xs text-muted-foreground" x-text="w.nameFr"></td>
                                <td class="px-4 py-3 text-center">
                                    <button x-on:click="toggleActive(w)" class="relative inline-flex h-5 w-9 items-center rounded-full transition-all" x-bind:class="w.is_active ? 'bg-emerald-500' : 'bg-muted'">
                                        <span class="inline-block h-3.5 w-3.5 transform rounded-full bg-white transition-all" x-bind:class="w.is_active ? 'translate-x-[18px]' : 'translate-x-[2px]'"></span>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
                <p x-show="wilayas.length === 0" class="text-xs text-center py-8 text-muted-foreground">لا توجد ولايات</p>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('wilayasManager', () => ({
            wilayas: [],
            loading: true,

            init() {
                const token = localStorage.getItem('token');
                fetch('/api/wilayas', {
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(d => { this.wilayas = d || []; this.loading = false; })
                .catch(() => { this.loading = false; });
            },

            toggleActive(w) {
                const token = localStorage.getItem('token');
                fetch('/api/wilayas/' + w.id + '/toggle-active', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
                })
                .then(r => r.json())
                .then(d => { w.is_active = d.is_active; });
            },
        }));
    });
</script>
@endsection
