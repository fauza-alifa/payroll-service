<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Register - RevPay</title>

    {{-- google font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sansita bg-cream min-h-screen flex items-center justify-center p-4">

    {{-- Picture --}}
    <div class="fixed top-0 right-0 w-175 bg-white rounded-bl-full shadow-lg hidden lg:block">
    <img class="w-full" src="{{ asset('assets/Revpay Right.png') }}" alt="">
</div>

    {{-- Card Register --}}
    <div class="absolute bg-white rounded-2xl shadow-lg w-full max-w-md lg:left-20">
        <div class="p-8">

            {{-- Header Card --}}
            <div class="text-center mb-6">
                <div class="w-20 h-20 flex rounded-full bg-cream items-center justify-center mx-auto mb-3 shadow-md">
                    <img class="rounded-full transition-all duration-300 hover:-translate-y-1 hover:shadow-lg"
                        src="{{ asset('assets/Logo RevPay.png') }}" alt="">
                </div>
                <h1 class="font-macondo text-3xl text-brown">RevPay</h1>
                <p class="text-gray-500 text-sm mt-1">Buat akun baru kamu</p>
            </div>

            <div class="space-y-4">
                {{-- Form Register --}}
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">
                            Nama Lengkap
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                            placeholder="Masukkan nama lengkap"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-900 text-sm focus:outline-none focus:border-brown transition-colors">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">
                            Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="contoh@email.com"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-900 text-sm focus:outline-none focus:border-brown transition-colors">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">
                            Password
                        </label>
                        <input type="password" id="password" name="password" required placeholder="Masukkan password"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-900 text-sm focus:outline-none focus:border-brown transition-colors">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">
                            Konfirmasi Password
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                            placeholder="Masukkan password lagi"
                            class="w-full px-4 py-2 rounded-lg border border-gray-300 text-gray-900 text-sm focus:outline-none focus:border-brown transition-colors">
                        @error('password_confirmation')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Button Register --}}
                    <button type="submit"
                        class="w-full py-3 mt-4 rounded-lg text-white font-bold text-sm shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-xl bg-brown">
                        Daftar
                    </button>
                </form>

                {{-- Login Link --}}
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-500">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-brown hover:opacity-80 ml-1">
                            Masuk
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>