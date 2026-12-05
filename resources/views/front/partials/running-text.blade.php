<div class="absolute inset-x-0 bg-stone-950/95 border-t border-white/10 px-10 py-2 z-50 flex items-center gap-4" style="bottom:0; height:60px" x-data="runningTextBar" x-init="init()">
    <div class="flex-1 overflow-hidden">
        <marquee class="text-cream/80 text-[28px] font-light tracking-wide">
            <div class="flex space-x-6 items-center" x-html="runningText"></div>
        </marquee>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('runningTextBar', () => ({
            runningText: '',
            init() {
                this.loadText();
                setInterval(() => this.loadText(), 60000);
            },
            async loadText() {
                try {
                    const res = await apiPost('api/running-text');
                    if (res.status && res.data !== this.runningText) {
                        this.runningText = res.data;
                    }
                } catch (e) { console.error('Running text failed:', e); }
            }
        }));
    });
</script>
