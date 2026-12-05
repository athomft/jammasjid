<div class="swiper w-full h-full" id="swiper_kajian">
    <div class="swiper-wrapper">
        @foreach($kajianSlides as $item)
            <div class="swiper-slide w-full px-2 h-full flex items-center">
                <div style="background-color: rgba(12, 10, 9, 0.72) !important; backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);" class="rounded-2xl px-6 py-4 border border-white/15 w-full h-full flex flex-col justify-between items-center text-center shadow-2xl overflow-hidden">
                    <div class="flex items-center justify-center w-full">
                        <span class="text-masjid font-bold text-[24px] uppercase tracking-wider">Jadwal Kajian</span>
                    </div>

                    @if($item['ustadz'])
                        <div class="text-[24px] w-full px-4 text-center whitespace-nowrap truncate">
                            <span class="text-masjid font-bold mr-2">Penceramah:</span>
                            <span class="text-white font-extrabold">{{ $item['ustadz'] }}</span>
                        </div>
                    @endif

                    @if($item['materi'])
                        <div class="text-[24px] leading-snug w-full px-4 text-center whitespace-nowrap truncate">
                            <span class="text-masjid font-bold mr-2">Materi:</span><span class="font-light text-cream/95">{{ $item['materi'] }}</span>
                        </div>
                    @endif

                    @if($item['tanggal'] || $item['waktu'])
                        <div class="text-[24px] w-full px-4 text-center whitespace-nowrap truncate">
                            <span class="text-masjid font-bold mr-2">Tanggal &amp; Waktu:</span>
                            @if($item['tanggal'])
                                <span class="text-white font-bold">{{ $item['tanggal'] }}</span>
                            @endif
                            @if($item['tanggal'] && $item['waktu'])
                                <span class="text-white/40 font-normal mx-2">|</span>
                            @endif
                            @if($item['waktu'])
                                <span class="text-cream/90 font-semibold">{{ $item['waktu'] }} WIB</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
