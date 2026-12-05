<meta name="display-secret" content="{{ config('display.api_secret') }}">

<link href="{{ asset('assets/plugins/sweet-alert/dist/sweetalert.css') }}" rel="stylesheet">
<link href="{{ asset('assets/plugins/swiper/swiper-bundle.css') }}" rel="stylesheet">

<script src="{{ asset('assets/plugins/sweet-alert/dist/sweetalert.min.js') }}"></script>
<script defer src="{{ asset('assets/plugins/alpinejs@3.x.x/dist/cdn.min.js') }}"></script>
<script src="{{ asset('assets/plugins/momentjs/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/plugins/momentjs/js/moment-with-locales.js') }}"></script>
<script src="{{ asset('assets/plugins/momentjs/js/id.js') }}"></script>
<script>moment.locale('id');</script>
<script src="{{ asset('assets/plugins/swiper/swiper-bundle.min.js') }}"></script>

<script>
    var BASE_URL = '{{ url("/") }}/';

    async function apiPost(endpoint, data = {}) {
        const formData = new URLSearchParams();
        for (const [key, val] of Object.entries(data)) {
            formData.append(key, val);
        }
        const headers = { 'Content-Type': 'application/x-www-form-urlencoded' };
        const secret = document.querySelector('meta[name="display-secret"]')?.getAttribute('content');
        if (secret) headers['X-Display-Secret'] = secret;
        const res = await fetch(BASE_URL + endpoint, {
            method: 'POST',
            headers: headers,
            body: formData.toString()
        });
        if (!res.ok) {
            throw new Error(`API error ${res.status}: ${res.statusText}`);
        }
        return res.json();
    }

    function fullClipBackgrounds(files) {
        if (!files.length) return;
        const bg = document.querySelector('.fullBackground');
        const isVideo = /\.(mp4|webm|ogg)$/i.test(files[0]);

        if (isVideo) {
            let current = 0;
            function playVideo() {
                bg.innerHTML = '';
                const vid = document.createElement('video');
                vid.src = files[current];
                vid.muted = true;
                vid.autoplay = true;
                vid.loop = false;
                vid.playsInline = true;
                vid.className = 'absolute inset-0 w-full h-full object-cover';
                vid.onended = () => { current = (current + 1) % files.length; playVideo(); };
                bg.appendChild(vid);
            }
            playVideo();
        } else {
            bg.innerHTML = '';
            const img = document.createElement('img');
            img.src = files[0];
            img.className = 'absolute inset-0 w-full h-full object-cover transition-opacity duration-700';
            bg.appendChild(img);

            let current = 0;
            if (files.length > 1) {
                setInterval(() => {
                    current = (current + 1) % files.length;
                    img.style.opacity = '0';
                    setTimeout(() => {
                        img.src = files[current];
                        img.style.opacity = '1';
                    }, 500);
                }, 30000);
            }
        }
    }
</script>
