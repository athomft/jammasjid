<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0" />
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="pragma" content="no-cache" />

    <title>Petugas Jumat - {{ $masjid->nama ?? '' }}</title>

    @vite(['resources/css/app.css', 'resources/js/front.js'])
    @include('front.partials.head-scripts')
</head>

<body
    class="h-full w-full m-0 p-0 overflow-hidden bg-black text-cream font-sans"
    x-data="petugasJumatDisplay({
        hari: '{{ $hari }}',
        maghrib: '{{ date("Y-m-d") . " " . substr($jadwal["maghrib"], 0, 5) . ":00" }}',
        isBackground: '{{ $general["Background"] ?? "0" }}',
        isBackgroundVideo: '{{ $general["Background Video"] ?? "0" }}',
        isBlackscreen: '{{ $general["Black Screen"] ?? "0" }}'
    })"
    x-init="init()">

    <div class="fullBackground absolute inset-0 -z-10 overflow-hidden bg-cover bg-center bg-no-repeat"></div>

    <div id="display-wrapper" style="width:1920px; height:1080px; transform-origin:top left;">

        {{-- HEADER --}}
        <header class="absolute top-0 inset-x-0 z-50 glass" style="height:130px;">
            <div class="flex items-center justify-between h-full px-10">
                <div class="flex flex-col items-center gap-1 w-[22%]">
                    <div class="flex items-baseline gap-2">
                        <span class="text-masjid text-[28px] font-bold tracking-wide" x-text="dayName + ','"></span>
                        <span class="text-masjid text-[28px] font-bold tracking-wide" x-text="dateMasehi"></span>
                    </div>
                    <span class="text-cream/70 text-[18px] font-normal tracking-wider" x-text="dateHijriah"></span>
                </div>

                <div class="flex flex-col items-center justify-center text-center w-[56%] h-full py-2">
                    <div class="text-masjid text-[60px] font-black tracking-tight text-glow leading-none mb-3">{{ $masjid->nama ?? '' }}</div>
                    <div class="text-cream/70 text-[20px] font-normal tracking-wider uppercase leading-snug">{!! nl2br(e($masjid->alamat ?? '')) !!}</div>
                </div>

                <div class="flex flex-col items-center w-[22%]">
                    <p class="text-masjid text-[64px] font-black leading-none tabular-nums tracking-tight" x-text="currentTime"></p>
                </div>
            </div>
            <div class="divider-glow"></div>
        </header>

        {{-- PETUGAS JUMAT --}}
        <main class="absolute inset-0 flex flex-col" style="top:130px; bottom:60px;">
            <div class="flex-1 flex flex-col items-center justify-center px-16">
                <h1 class="text-masjid text-[48px] font-black tracking-wider uppercase mb-10 text-glow">Petugas Jumat</h1>
                <div class="max-w-[1640px] w-full space-y-5">
                    <div class="bg-stone-950/85 border border-white/10 rounded-2xl px-10 py-6 flex items-center gap-8">
                        <span class="w-[220px] shrink-0 text-masjid text-[26px] font-bold uppercase tracking-wider border-r border-white/10 pr-6">Khatib</span>
                        <span class="flex-1 text-left text-green1 text-[36px] font-bold leading-snug" x-text="petugas.khatib || '-'"></span>
                    </div>
                    <div class="bg-stone-950/85 border border-white/10 rounded-2xl px-10 py-6 flex items-center gap-8">
                        <span class="w-[220px] shrink-0 text-masjid text-[26px] font-bold uppercase tracking-wider border-r border-white/10 pr-6">Imam</span>
                        <span class="flex-1 text-left text-green1 text-[36px] font-bold leading-snug" x-text="petugas.imam || '-'"></span>
                    </div>
                    <div class="bg-stone-950/85 border border-white/10 rounded-2xl px-10 py-6 flex items-center gap-8">
                        <span class="w-[220px] shrink-0 text-masjid text-[26px] font-bold uppercase tracking-wider border-r border-white/10 pr-6">Muadzin</span>
                        <span class="flex-1 text-left text-green1 text-[36px] font-bold leading-snug" x-text="petugas.muadzin_1 || '-'"></span>
                    </div>
                    <div class="bg-stone-950/85 border border-white/10 rounded-2xl px-10 py-6 flex items-center gap-8">
                        <span class="w-[220px] shrink-0 text-masjid text-[26px] font-bold uppercase tracking-wider border-r border-white/10 pr-6">Bilal</span>
                        <span class="flex-1 text-left text-green1 text-[36px] font-bold leading-snug" x-text="petugas.muadzin_2 || '-'"></span>
                    </div>
                </div>
            </div>
        </main>

        {{-- RUNNING TEXT --}}
        @include('front.partials.running-text')

    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('petugasJumatDisplay', (config) => ({
                dayName: '',
                currentTime: '',
                dateMasehi: '',
                dateHijriah: '',
                petugas: {},

                init() {
                    this.updateHeader();
                    setInterval(() => this.updateHeader(), 1000);
                    this.loadHijri();
                    setInterval(() => this.loadHijri(), 300000);

                    if (config.isBackgroundVideo == '1') {
                        this.loadBackgrounds('video');
                    } else if (config.isBackground == '1') {
                        this.loadBackgrounds('picture');
                    }

                    if (config.isBlackscreen == '1') {
                        window.location.href = BASE_URL + 'blackscreen';
                    }

                    this.loadPetugasJumat();
                    this.startBackRedirect();
                },

                async loadHijri() {
                    try {
                        const res = await apiPost('api/hijri', { maghrib: config.maghrib });
                        this.dateHijriah = res.hijri;
                    } catch (e) {
                        console.error('Hijri error:', e);
                    }
                },

                updateHeader() {
                    let day = moment().format('dddd');
                    this.dayName = (day === 'Minggu') ? 'Ahad' : day;
                    this.currentTime = moment().format('HH:mm:ss');
                    this.dateMasehi = moment().format('D MMMM YYYY');
                },

                async loadPetugasJumat() {
                    try {
                        const res = await apiPost('api/petugas-jumat', { hari: config.hari });
                        if (res && res.petugas1) {
                            this.petugas = res.petugas1;
                        }
                    } catch (e) {
                        console.error('Petugas jumat load failed:', e);
                    }
                },

                startBackRedirect() {
                    setInterval(() => {
                        const now = moment();
                        const day = now.format('dddd');
                        const hour = now.hour();
                        if (day !== 'Jumat' || hour < 10 || hour >= 13) {
                            window.location.href = BASE_URL;
                        }
                    }, 10000);
                },

                async loadBackgrounds(tipe) {
                    try {
                        const res = await apiPost('api/background', { tipe: tipe });
                        if (res.length > 0) {
                            fullClipBackgrounds(res);
                        }
                    } catch (e) {
                        console.error('Background error:', e);
                    }
                },
            }));
        });
    </script>

    @include('front.partials.scale-display')
</body>
</html>