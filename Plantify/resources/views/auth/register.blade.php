<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Plantify</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-green-50 flex items-center justify-center h-screen">
    <div class="bg-white shadow-lg p-10 rounded-2xl w-96 border border-green-200">
        <h2 class="text-3xl font-bold text-green-700 text-center mb-5">Plantify Register</h2>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-3">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <label class="block text-green-700 font-semibold">Nama</label>
            <input type="text" name="name" required class="w-full p-3 border border-green-300 rounded-lg mb-4">

            <label class="block text-green-700 font-semibold">Email</label>
            <input type="email" name="email" required class="w-full p-3 border border-green-300 rounded-lg mb-4">

            <label class="block text-green-700 font-semibold">Password</label>
            <input type="password" name="password" required class="w-full p-3 border border-green-300 rounded-lg mb-4">

            <label class="block text-green-700 font-semibold">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required class="w-full p-3 border border-green-300 rounded-lg mb-4">

            <button class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded-lg font-bold">
                Register
            </button>
        </form>

        <p class="text-center mt-4 text-sm">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-green-700 font-semibold">Login</a>
        </p>
    </div>
</body>
</html>
