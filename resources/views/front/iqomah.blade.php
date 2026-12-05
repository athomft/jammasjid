<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta http-equiv="cache-control" content="no-cache, must-revalidate, post-check=0, pre-check=0" />
    <meta http-equiv="cache-control" content="max-age=0" />
    <meta http-equiv="expires" content="0" />
    <meta http-equiv="pragma" content="no-cache" />
    <title>Iqomah - {{ $masjid->nama ?? 'Jadwal Shalat' }}</title>

    @vite('resources/css/app.css')
    @include('front.partials.head-scripts')
</head>
<body class="h-full w-full m-0 p-0 overflow-hidden bg-black text-cream font-sans">
    <audio id="iqomah"><source src="{{ asset('assets/sounds/beep-3.mp3') }}" type="audio/mpeg"></audio>

    <div id="display-wrapper" style="width:1920px; height:1080px; transform-origin:top left;"
        x-data="iqomahCountdown({
            waktuShalat: '{{ $waktuShalat }}',
            jedaIqomah: {{ $jedaIqomah }},
            waktuSleep: {{ $waktuSleep ?? 5 }}
        })"
        x-init="init()">
        <header class="absolute top-0 inset-x-0 z-50 glass" style="height:110px;">
            <div class="flex items-center justify-between h-full px-10">
                <div class="flex flex-col items-start w-[22%]">
                    <div class="flex items-baseline gap-2">
                        <span class="text-cream/60 text-[20px] font-normal tracking-wide" x-text="dayName + ','"></span>
                        <span class="text-cream/60 text-[20px] font-normal tracking-wide" x-text="dateMasehi"></span>
                    </div>
                    <span class="text-cream/40 text-[16px] font-light tracking-wider" x-text="dateHijriah"></span>
                </div>
                <div class="flex flex-col items-center text-center w-[56%]">
                    <span class="text-masjid text-[40px] font-black tracking-tight text-glow leading-none">{{ $masjid->nama ?? '' }}</span>
                    <span class="text-cream/50 text-[16px] font-light tracking-[0.15em] uppercase mt-1">{{ $shalat }}: Menuju Iqomah</span>
                </div>
                <div class="flex flex-col items-end w-[22%]">
                    <p class="text-cream/80 text-[56px] font-black leading-none tabular-nums tracking-tight" x-text="currentTime"></p>
                </div>
            </div>
            <div class="divider-glow"></div>
        </header>

        <main class="absolute inset-0 flex items-center justify-center" style="top:110px;bottom:0;">
            <div class="text-center">
                <div class="text-masjid text-[340px] font-black leading-none tracking-tight select-none tabular-nums" x-text="countdownText">00:00</div>
                <div class="mt-10 mx-auto max-w-[1600px] glass-card rounded-2xl px-14 py-8 overflow-hidden">
                    <div class="swiper">
                        <div class="swiper-wrapper">
                            @foreach($konten as $k)
                            <div class="swiper-slide text-cream/80 text-[38px] font-light leading-relaxed">
                                <p>{{ $k }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('iqomahCountdown', (config) => ({
                countdownText: '00:00',
                remaining: 0,
                currentTime: '',
                dayName: '',
                dateMasehi: '',
                dateHijriah: '',

                init() {
                    this.updateHeader();
                    setInterval(() => this.updateHeader(), 1000);
                    this.loadHijri();
                    setInterval(() => this.loadHijri(), 300000);

                    new Swiper('.swiper', { autoplay: { delay: 10000 }, loop: {{ count($konten) > 1 ? 'true' : 'false' }} });
                    const iqomahTime = moment(config.waktuShalat).add(config.jedaIqomah, 'minute').unix();
                    this.remaining = iqomahTime - Math.floor(Date.now() / 1000);
                    const interval = setInterval(() => {
                        const mins = Math.floor(Math.abs(this.remaining) / 60);
                        const secs = Math.abs(this.remaining) % 60;
                        this.countdownText = String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
                        if (this.remaining <= 3 && this.remaining > 0) {
                            document.getElementById('iqomah').play();
                        }
                        if (this.remaining <= 0) {
                            clearInterval(interval);
                            const el = document.querySelector('[x-text="countdownText"]');
                            el.classList.remove('text-[340px]');
                            el.classList.add('text-[100px]', 'text-red-500');
                            el.style.transition = 'font-size 0.5s ease';
                            this.countdownText = 'LURUS & RAPATKAN SHAF';
                            setTimeout(() => {
                                document.querySelector('main').style.display = 'none';
                                this.startWakeupTimer();
                            }, 6000);
                        }
                        this.remaining--;
                    }, 1000);
                },

                updateHeader() {
                    let day = moment().format('dddd');
                    this.dayName = (day === 'Minggu') ? 'Ahad' : day;
                    this.currentTime = moment().format('HH:mm:ss');
                    this.dateMasehi = moment().format('D MMMM YYYY');
                },

                async loadHijri() {
                    try {
                        const maghrib = '{{ date("Y-m-d") . " " . substr($jadwal["maghrib"] ?? "18:00", 0, 5) . ":00" }}';
                        const res = await apiPost('api/hijri', { maghrib });
                        this.dateHijriah = res.hijri;
                    } catch (e) { console.error('Hijri error:', e); }
                },

                startWakeupTimer() {
                    const wt = setInterval(() => {
                        const sleepTime = moment(config.waktuShalat).add(config.waktuSleep, 'minute').unix();
                        if (sleepTime <= Math.floor(Date.now() / 1000)) {
                            clearInterval(wt);
                            window.location.href = BASE_URL;
                        }
                    }, 3000);
                }
            }));
        });
    </script>

    @include('front.partials.scale-display')
</body>
</html>