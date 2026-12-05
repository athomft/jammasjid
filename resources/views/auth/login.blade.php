<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jam Masjid</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-stone-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl border border-stone-200 shadow-sm w-full max-w-sm">
        <h1 class="text-2xl font-bold text-center text-blue-700 mb-2">Jam Masjid</h1>
        <p class="text-center text-stone-600 text-sm mb-6">Silakan masuk</p>

        @if($errors->any())
            <div class="mb-4 px-4 py-3 bg-red-100 border border-red-300 text-red-700 rounded text-sm">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">User ID</label>
                <input type="text" name="uid" value="{{ old('uid') }}" required
                    class="w-full px-3 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-3 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
            </div>
            <button type="submit"
                class="w-full bg-blue-700 text-white py-2.5 rounded-lg font-medium hover:bg-blue-800 transition">Masuk</button>
        </form>
    </div>
</body>
</html>
