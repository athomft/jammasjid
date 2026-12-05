<div class="flex flex-col w-full bg-stone-950/80 border-t border-white/5 py-2"
    x-data="footer({
        hari: '{{ $hari }}',
        csrf: '{{ csrf_token() }}'
    })"
    x-init="init()">

    @php
        $prayerColumns = [
            ['key' => 'subuh', 'label' => 'Subuh', 'color' => 'subuh'],
            ['key' => 'dzuhur', 'label' => 'Zuhur', 'color' => 'dzuhur'],
            ['key' => 'ashar', 'label' => 'Asar', 'color' => 'ashar'],
            ['key' => 'maghrib', 'label' => 'Magrib', 'color' => 'maghrib'],
            ['key' => 'isya', 'label' => 'Isya', 'color' => 'isya'],
        ];
    @endphp

    {{-- Prayer Times --}}
    <div class="flex px-2">
        @foreach($prayerColumns as $col)
            <div class="w-[20%] px-2">
                <div class="prayer-card rounded-xl overflow-hidden flex flex-col justify-between h-full" style="--accent: var(--color-{{ $col['color'] }});">
                    <div class="px-4 pt-3.5 pb-2.5 text-center">
                        <h2 class="text-cream/75 text-[20px] font-medium tracking-wider uppercase leading-none">{{ $col['label'] }}</h2>
                        <h1 class="text-white text-[60px] font-black leading-none mt-1.5 tabular-nums">{{ substr($jadwal[$col['key']], 0, 5) }}</h1>
                    </div>
                    <div class="border-t border-white/10 bg-white/[0.03] px-4 py-2 h-[64px] flex items-center justify-center text-center overflow-hidden">
                        <span
                            class="text-green1 font-semibold leading-snug line-clamp-2 text-balance"
                            :class="(imamToday.{{ $col['key'] }} || '').length > 30 ? 'text-[18px]' : ((imamToday.{{ $col['key'] }} || '').length > 18 ? 'text-[20px]' : 'text-[24px]')"
                            x-text="imamToday.{{ $col['key'] }} || '-'"></span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('footer', (config) => ({
        imamToday: { subuh: '', dzuhur: '', ashar: '', maghrib: '', isya: '' },

        init() {
            this.loadJadwalImam();
        },

        async loadJadwalImam() {
            try {
                const today = moment().format('dddd');
                const res = await apiPost('api/jadwal-imam', { today: today });
                if (res.today) this.imamToday = res.today;
            } catch (e) { console.error('Jadwal imam load failed:', e); }
        },
    }));
});
</script>
