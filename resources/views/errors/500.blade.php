<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <h1 class="text-6xl font-bold text-gray-300">500</h1>
        <p class="mt-4 text-gray-600">Terjadi kesalahan server.</p>
        <a href="{{ route('login') }}" class="mt-6 inline-block px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Kembali ke Login</a>
    </div>
</body>
</html>
