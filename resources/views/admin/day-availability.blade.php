@extends('layouts.admin')

@section('title', 'أوقات العمل - BloomEvents')
@section('page-title', 'أوقات العمل')
@section('page-description', 'إعدادات أيام العمل وعدد الحجوزات المسموح بها')
@section('active-day-availability', 'bg-primary text-primary-foreground')

@section('content')
<div x-data="availabilityManager()" x-init="init()">
    <div x-show="loading" class="flex items-center justify-center py-24">
        <div class="w-6 h-6 border-2 border-[#C5A065] border-t-transparent rounded-full animate-spin"></div>
    </div>

    <div x-show="!loading" x-cloak class="max-w-2xl mx-auto space-y-3">
        <template x-for="(day, index) in days" :key="index">
            <div class="bg-card rounded-xl p-4" style="box-shadow: 0 1px 3px rgba(0,0,0,0.06);">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button x-on:click="toggleDay(index)" x-bind:class="day.isActive ? 'bg-emerald-500' : 'bg-muted'" class="relative w-9 h-5 rounded-full transition-all shrink-0">
                            <span x-bind:class="day.isActive ? 'translate-x-[18px]' : 'translate-x-[2px]'" class="absolute top-[3px] w-3.5 h-3.5 bg-white rounded-full transition-all"></span>
                        </button>
                        <div>
                            <h4 class="text-sm font-semibold text-foreground" x-text="dayNames[index]"></h4>
                            <p class="text-[11px] text-muted-foreground" x-text="day.isActive ? 'نشط' : 'غير نشط'"></p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="text-xs whitespace-nowrap text-muted-foreground">الحد الأقصى:</label>
                        <input type="number" x-model="day.maxBookings" min="0" class="w-16 px-2 py-1.5 rounded border text-xs text-center bg-card text-foreground" style="border: 1px solid hsl(var(--border));">
                        <button x-on:click="saveDay(index)" x-bind:disabled="saving" class="text-xs font-medium px-2.5 py-1.5 rounded transition-all bg-muted text-muted-foreground hover:bg-accent" x-text="saving ? '...' : 'حفظ'"></button>
                    </div>
                </div>
            </div>
        </template>

        <div class="flex justify-start pt-1">
            <button x-on:click="saveAll" x-bind:disabled="savingAll" class="bg-primary text-primary-foreground hover:bg-primary/90 transition-colors text-xs font-medium px-4 py-2 rounded" x-text="savingAll ? 'جاري الحفظ...' : 'حفظ الكل'"></button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('availabilityManager', () => ({
            dayNames: ['السبت', 'الأحد', 'الإثنين', 'الثلاثاء', 'الأربعاء', 'الخميس', 'الجمعة'],
            days: [],
            loading: true,
            saving: false,
            savingAll: false,

            token() { return localStorage.getItem('token'); },
            authHeaders() { return { 'Authorization': 'Bearer ' + this.token(), 'Content-Type': 'application/json', 'Accept': 'application/json' }; },

            init() {
                fetch('/api/day-availability', { headers: this.authHeaders() })
                    .then(r => r.json())
                    .then(d => {
                        const data = d.data || d;
                        if (Array.isArray(data) && data.length === 7) {
                            this.days = data;
                        } else {
                            this.days = this.dayNames.map((name, i) => ({
                                dayOfWeek: i + 1,
                                isActive: i < 5,
                                maxBookings: 5,
                            }));
                        }
                        this.loading = false;
                    })
                    .catch(() => { this.loading = false; });
            },

            toggleDay(index) { this.days[index].isActive = !this.days[index].isActive; },

            saveDay(index) {
                this.saving = true;
                fetch('/api/day-availability/' + this.days[index].dayOfWeek, {
                    method: 'PUT',
                    headers: this.authHeaders(),
                    body: JSON.stringify(this.days[index]),
                }).then(r => r.json()).then(d => { this.saving = false; });
            },

            saveAll() {
                this.savingAll = true;
                Promise.all(this.days.map(day =>
                    fetch('/api/day-availability/' + day.dayOfWeek, {
                        method: 'PUT',
                        headers: this.authHeaders(),
                        body: JSON.stringify(day),
                    }).then(r => r.json())
                )).then(() => { this.savingAll = false; }).catch(() => { this.savingAll = false; });
            },
        }));
    });
</script>
@endsection
