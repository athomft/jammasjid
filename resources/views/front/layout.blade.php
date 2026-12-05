<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0" />
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="pragma" content="no-cache" />

    <title>Jadwal Shalat &amp; Informasi Masjid</title>

    @vite(['resources/css/app.css', 'resources/js/front.js'])
    @include('front.partials.head-scripts')
</head>

<body
    class="h-full w-full m-0 p-0 overflow-hidden bg-black text-cream font-sans"
    x-data="frontDisplay({
        subuh: '{{ date("Y-m-d") . " " . substr($jadwal["subuh"], 0, 5) . ":00" }}',
        dzuhur: '{{ date("Y-m-d") . " " . substr($jadwal["dzuhur"], 0, 5) . ":00" }}',
        ashar: '{{ date("Y-m-d") . " " . substr($jadwal["ashar"], 0, 5) . ":00" }}',
        maghrib: '{{ date("Y-m-d") . " " . substr($jadwal["maghrib"], 0, 5) . ":00" }}',
        isya: '{{ date("Y-m-d") . " " . substr($jadwal["isya"], 0, 5) . ":00" }}',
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

        {{-- MAIN CONTENT --}}
        <main class="absolute inset-0 text-slate-100" style="top:130px; bottom:420px;">
            <div class="flex justify-center items-center h-full w-full py-4 px-8 overflow-hidden text-center z-[1000]">
                <div class="content-data w-full h-full flex items-center justify-center"></div>
            </div>
        </main>

        {{-- FOOTER --}}
        <footer class="absolute inset-x-0 text-cream" style="bottom:60px">
            <div class="w-full" style="height:200px;">
                <div class="kajian h-full flex items-center" x-html="kajianHtml"></div>
            </div>
            <div class="w-full mt-6">
                @include('front.footer')
            </div>
        </footer>

        {{-- RUNNING TEXT --}}
        @include('front.partials.running-text')

    </div>

    <a id="direct" href="" class="hidden">load</a>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('frontDisplay', (config) => ({
                dayName: '',
                currentTime: '',
                dateMasehi: '',
                dateHijriah: '',
                kajianHtml: '',
                selanjutnya: '',
                subuh: config.subuh,
                dzuhur: config.dzuhur,
                ashar: config.ashar,
                maghrib: config.maghrib,
                isya: config.isya,

                init() {
                    this.updateHeader();
                    setInterval(() => this.updateHeader(), 1000);
                    this.findNextPrayer();
                    setInterval(() => this.findNextPrayer(), 1000);
                    this.loadHijri();
                    setInterval(() => this.loadHijri(), 300000);
                    this.checkCountdown();
                    setInterval(() => this.checkCountdown(), 1000);
                    this.loadKajian();
                    this.loadKontenTengah();
                    this.startReloadCheck();
                    this.startDailyReload();

                    if (config.isBackgroundVideo == '1') {
                        this.loadBackgrounds('video');
                    } else if (config.isBackground == '1') {
                        this.loadBackgrounds('picture');
                    }

                    if (config.isBlackscreen == '1') {
                        window.location.href = BASE_URL + 'blackscreen';
                    }

                    this.checkPetugasJumatRedirect();
                    setInterval(() => this.checkPetugasJumatRedirect(), 10000);
                },

                updateHeader() {
                    let day = moment().format('dddd');
                    this.dayName = (day === 'Minggu') ? 'Ahad' : day;
                    this.currentTime = moment().format('HH:mm:ss');
                    this.dateMasehi = moment().format('D MMMM YYYY');
                },

                findNextPrayer() {
                    const now = moment().unix();
                    const times = {
                        subuh: moment(this.subuh).unix(),
                        dzuhur: moment(this.dzuhur).unix(),
                        ashar: moment(this.ashar).unix(),
                        maghrib: moment(this.maghrib).unix(),
                        isya: moment(this.isya).unix()
                    };
                    const diffs = {};
                    for (const [key, val] of Object.entries(times)) {
                        diffs[key] = (val - now) < 0 ? 10000000 : val - now;
                    }
                    const min = Math.min(...Object.values(diffs));
                    for (const [key, val] of Object.entries(diffs)) {
                        if (val === min) {
                            this.selanjutnya = key;
                            document.getElementById('direct').href = BASE_URL + 'adzan/' + key;
                            break;
                        }
                    }
                },

                async loadHijri() {
                    try {
                        const res = await apiPost('api/hijri', { maghrib: this.maghrib });
                        this.dateHijriah = res.hijri;
                    } catch (e) {
                        console.error('Hijri error:', e);
                    }
                },

                checkCountdown() {
                    const next = this.selanjutnya;
                    if (!next) return;
                    const waktuMap = { subuh: this.subuh, dzuhur: this.dzuhur, ashar: this.ashar, maghrib: this.maghrib, isya: this.isya };
                    const nextTime = waktuMap[next];
                    if (!nextTime) return;
                    const now = moment().unix();
                    const oneMinBefore = moment(nextTime).subtract(1, 'minute').unix();
                    const atTime = moment(nextTime).unix();
                    if (oneMinBefore <= now && atTime >= now) {
                        window.location.href = document.getElementById('direct').href;
                    }
                },

                checkPetugasJumatRedirect() {
                    const now = moment();
                    const day = now.format('dddd');
                    const hour = now.hour();
                    const isOnPetugasPage = window.location.href.includes('/jumat');
                    if (day === 'Jumat' && hour >= 10 && hour < 13 && !isOnPetugasPage) {
                        window.location.href = BASE_URL + 'jumat';
                    }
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

                startReloadCheck() {
                    setInterval(async () => {
                        try {
                            const res = await apiPost('api/reload');
                            if (res.status) {
                                await apiPost('api/reset-reload');
                                Swal({
                                    type: 'success', title: 'Perubahan data disimpan.',
                                    width: 800, padding: '5em',
                                    backdrop: 'rgba(63, 81, 181, 0.3)',
                                    showConfirmButton: false, timer: 3000
                                });
                                setTimeout(() => { window.location.href = BASE_URL; }, 3500);
                            }
                        } catch (e) { console.error('Reload check failed:', e); }
                    }, 5000);
                },

                startDailyReload() {
                    const now = moment();
                    let targetTime = moment().startOf('day').add(5, 'seconds');
                    if (now.isAfter(targetTime)) targetTime = targetTime.add(1, 'day');
                    setInterval(() => {
                        if (moment().isSameOrAfter(targetTime)) window.location.reload();
                    }, 3000);
                },

                async loadKajian() {
                    try {
                        const res = await apiPost('api/kajian');
                        this.kajianHtml = res.html || '';
                        this.$nextTick(() => {
                            if (window.lucide) window.lucide.createIcons();
                            const el = document.getElementById('swiper_kajian');
                            if (el) {
                                const slideCount = el.querySelectorAll('.swiper-slide').length;
                                if (slideCount > 1) {
                                    new Swiper(el, {
                                        slidesPerView: 1,
                                        spaceBetween: 24,
                                        autoplay: { delay: 8000, disableOnInteraction: false },
                                        loop: true,
                                    });
                                }
                            }
                        });
                    } catch (e) { console.error('Kajian load failed:', e); }
                },

                async loadKontenTengah() {
                    try {
                        const res = await apiPost('api/konten-tengah');
                        const container = document.querySelector('.content-data');
                        if (!container) return;
                        if (!res || !res.length) {
                            container.innerHTML = '';
                            return;
                        }
                        let html = '<div class="swiper swiper-konten-tengah w-full h-full overflow-hidden"><div class="swiper-wrapper w-full h-full">';
                        res.forEach(k => {
                            const durasiMs = (k.durasi || 10) * 1000;
                            html += `<div class="swiper-slide w-full h-full flex flex-col items-center justify-center px-12" data-swiper-autoplay="${durasiMs}">`;
                            if (k.arab) {
                                html += `<p class="font-arabic text-arabic-xl font-bold text-white mb-6 drop-shadow-2xl text-center max-w-[1850px]" dir="rtl">${k.arab}</p>`;
                            }
                            if (k.teks) {
                                html += `<p class="text-cream text-terjemahan-xl font-medium text-justify max-w-[1850px] drop-shadow-xl tracking-wide">${k.teks}</p>`;
                            }
                            if (k.quoted_by) {
                                html += `<p class="text-cream/80 text-[38px] font-normal italic mt-4 drop-shadow-lg text-center max-w-[1850px] tracking-wide">(${k.quoted_by})</p>`;
                            }
                            html += '</div>';
                        });
                        html += '</div></div>';
                        container.innerHTML = html;
                        this.$nextTick(() => {
                            const swiperEl = container.querySelector('.swiper-konten-tengah');
                            if (swiperEl) {
                                new Swiper(swiperEl, {
                                    effect: 'fade',
                                    fadeEffect: { crossFade: true },
                                    autoplay: {
                                        delay: 10000,
                                        disableOnInteraction: false,
                                    },
                                    loop: res.length > 1,
                                    speed: 800,
                                });
                            }
                        });
                    } catch (e) { console.error('Konten tengah failed:', e); }
                }
            }));
        });
    </script>

    @include('front.partials.scale-display')
</body>
</html>
