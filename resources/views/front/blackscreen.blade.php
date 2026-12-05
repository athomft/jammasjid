<!DOCTYPE html>
<html>
<head>
    <title></title>
    <style>body { background-color: #000; }</style>
</head>
<body>
    <script>
        (function() {
            var BASE_URL = '{{ url("/") }}/';

            async function checkBlackscreen() {
                try {
                    const formData = new URLSearchParams();
                    formData.append('nama', 'Black Screen');
                    const res = await fetch(BASE_URL + 'api/general', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: formData.toString()
                    });
                    const data = await res.json();
                    if (data.status != '1') {
                        window.location.href = BASE_URL;
                    }
                } catch (e) { console.error('Blackscreen check failed:', e); }
            }

            setInterval(checkBlackscreen, 5000);
        })();
    </script>
</body>
</html>
