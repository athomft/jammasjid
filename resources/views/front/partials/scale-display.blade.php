<script>
    (function() {
        const DESIGN_W = 1920;
        const DESIGN_H = 1080;
        const wrapper = document.getElementById('display-wrapper');

        function scaleDisplay() {
            const vw = window.innerWidth;
            const vh = window.innerHeight;
            const scale = Math.min(vw / DESIGN_W, vh / DESIGN_H);
            wrapper.style.transform = 'scale(' + scale + ')';
            wrapper.style.left = ((vw - DESIGN_W * scale) / 2) + 'px';
            wrapper.style.top = ((vh - DESIGN_H * scale) / 2) + 'px';
        }

        wrapper.style.position = 'absolute';
        wrapper.style.backfaceVisibility = 'hidden';
        wrapper.style.webkitFontSmoothing = 'antialiased';
        wrapper.style.willChange = 'transform';
        scaleDisplay();
        window.addEventListener('resize', scaleDisplay);
    })();
</script>
