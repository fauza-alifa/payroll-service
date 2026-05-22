<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>RevPay</title>
    <!-- Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet" />

    {{-- google font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-cream font-sansita">
    <!-- Navbar -->
    <nav class="fixed w-full bg-white shadow-md px-6 py-3 flex items-center justify-between z-50 top-0 left-0">
        <div class="flex items-center gap-2">
            <img src="{{ asset('assets/Logo RevPay.png') }}" alt="Logo"
                class="w-10 h-10 rounded-full object-contain shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300" />
            <p class="font-bold text-lg text-brown">RevPay</p>
        </div>

        <a href="{{ route('login') }}">
            <button
                class="bg-brown text-white px-5 py-2 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                Login
            </button>
        </a>
    </nav>

    <div class="h-12"></div>

    <!-- Hero -->
    <section class="relative px-6 py-12 md:py-16 lg:py-20 overflow-hidden">
        <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12 max-w-6xl mx-auto">
            <div class="flex-1 text-center lg:text-left">
                <h1 class="font-macondo font-bold text-5xl text-gray-800 mb-6 leading-tight">
                    Cerdas dalam sistem, <br />tepat dalam pembayaran.
                </h1>
                <p class="text-gray-600 text-lg md:text-xl mb-8">
                    Revolution.Review.Revenue
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="{{ route('register') }}">
                        <button
                            class="bg-brown text-white px-8 py-3 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300 font-semibold">
                            Mulai Sekarang
                        </button>
                    </a>
                </div>

                <!-- Stats dalam Card -->
                <div class="flex justify-center lg:justify-start gap-8 mt-12">
                    <div class="text-center">
                        <div
                            class="bg-white rounded-xl px-6 py-4 min-w-25 shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            <p class="font-bold text-3xl text-brown">500+</p>
                            <p class="text-gray-500 text-sm">Perusahaan</p>
                        </div>
                    </div>
                    <div class="text-center">
                        <div
                            class="bg-white rounded-xl px-6 py-4 min-w-25 shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            <p class="font-bold text-3xl text-brown">10K+</p>
                            <p class="text-gray-500 text-sm">Karyawan</p>
                        </div>
                    </div>
                    <div class="text-center">
                        <div
                            class="bg-white rounded-xl px-6 py-4 min-w-25 shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            <p class="font-bold text-3xl text-brown">100%</p>
                            <p class="text-gray-500 text-sm">Akurat</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image Content -->
            <div class="flex-1 hidden lg:flex justify-center">
                <div class="relative">
                    <div class="absolute -inset-4 bg-brown/10 rounded-3xl blur-xl"></div>
                    <img src="{{ asset('assets/Welcome.png') }}" alt=""
                        class="relative w-full max-w-md drop-shadow-md" />
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="px-6 py-20 bg-cream">
        <div class="max-w-6xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="font-macondo text-3xl md:text-4xl text-gray-800 mb-3">
                    Sistem & Fitur RevPay
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">
                    Solusi penggajian lengkap untuk memudahkan pengelolaan karyawan
                </p>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Item -->
                <div class="bg-white rounded-xl p-6 shadow-md hover:shadow-lg transition-all duration-300 group">
                    <div
                        class="w-12 h-12 bg-cream rounded-lg flex items-center justify-center mb-4 shadow-md group-hover:bg-brown transition-all duration-300">
                        <i class="ri-computer-line text-brown text-xl font-bold group-hover:text-white transition-all duration-300"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800 mb-2">
                        Dashboard Real-time
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Pantau semua data penggajian dalam satu tampilan dashboard yang
                        informatif dan mudah dipahami.
                    </p>
                </div>
                <!-- Item -->
                <div class="bg-white rounded-xl p-6 shadow-md hover:shadow-lg transition-all duration-300 group">
                    <div
                        class="w-12 h-12 bg-cream rounded-lg flex items-center justify-center mb-4 shadow-md group-hover:bg-brown transition-all duration-300">
                        <i class="ri-secure-payment-line text-brown text-xl font-bold group-hover:text-white transition-all duration-300"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800 mb-2">
                        Otomatis & Akurat
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Hitung gaji, tunjangan, potongan, dan BPJS secara otomatis dengan
                        sistem yang akurat.
                    </p>
                </div>
                <!-- Item -->
                <div class="bg-white rounded-xl p-6 shadow-md hover:shadow-lg transition-all duration-300 group">
                    <div
                        class="w-12 h-12 bg-cream rounded-lg flex items-center justify-center mb-4 shadow-md group-hover:bg-brown transition-all duration-300">
                        <i class="ri-file-copy-line text-brown text-xl font-bold group-hover:text-white transition-all duration-300"></i>
                    </div>
                    <h3 class="font-bold text-lg text-gray-800 mb-2">
                        Slip Gaji Digital
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Generate slip gaji otomatis yang bisa diunduh atau dikirim
                        langsung ke email karyawan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Us -->
    <section class="px-6 py-20">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col lg:flex-row gap-12 items-center">
                <!-- Left -->
                <div class="flex-1">
                    <h2 class="font-macondo text-3xl md:text-4xl text-gray-800 mb-4">
                        Tentang RevPay
                    </h2>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        RevPay adalah platform penggajian digital yang hadir untuk
                        memudahkan perusahaan dalam mengelola gaji karyawan secara
                        efisien, akurat, dan transparan.
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        Dengan teknologi modern dan sistem yang terintegrasi, RevPay
                        membantu bisnis Anda fokus pada pengembangan usaha tanpa khawatir
                        dengan perhitungan gaji yang rumit.
                    </p>
                    <h2 class="font-macondo text-3xl md:text-4xl text-gray-800 mb-4 pt-12">
                        Kenapa Namanya RevPay? ⬩➤
                    </h2>
                </div>

                <!-- Right -->
                <div class="flex-1">
                    <div class="space-y-4">
                        <!-- Item -->
                        <div
                            class="bg-white rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-300 group">
                            <div class="flex items-center gap-4">
                                <div>
                                    <h3 class="font-bold text-lg text-gray-800">Revolution</h3>
                                    <p class="text-gray-500 text-sm">
                                        Revolusi sistem penggajian dari manual menuju digital
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- Item -->
                        <div
                            class="bg-white rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-300 group">
                            <div class="flex items-center gap-4">
                                <div>
                                    <h3 class="font-bold text-lg text-gray-800">Review</h3>
                                    <p class="text-gray-500 text-sm">
                                        Transparansi dan kemudahan dalam mereview data gaji
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- Item -->
                        <div
                            class="bg-white rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-300 group">
                            <div class="flex items-center gap-4">
                                <div>
                                    <h3 class="font-bold text-lg text-gray-800">Revenue</h3>
                                    <p class="text-gray-500 text-sm">
                                        Optimalkan pendapatan dengan manajemen gaji yang tepat
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ready or not?? -->
    <section class="px-6 py-16">
        <div class="max-w-4xl mx-auto text-center">
            <div class="bg-brown rounded-2xl p-10 shadow-xl">
                <h2 class="font-macondo text-3xl md:text-4xl text-white mb-4">
                    Siap Mengelola Gaji dengan Lebih Mudah?
                </h2>
                <p class="text-white/80 mb-8">
                    Bergabunglah dengan ribuan perusahaan yang sudah menggunakan RevPay
                </p>
                <a href="{{ route('register') }}">
                    <button
                        class="bg-white text-brown px-8 py-3 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300 font-semibold">
                        Daftar Sekarang
                    </button>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 pt-12 pb-6 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- Logo & Description -->
                <div class="col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <img src="{{ asset('assets/Logo RevPay.png') }}" alt="Logo"
                            class="w-8 h-8 rounded-full object-contain" />
                        <p class="font-bold text-lg text-brown">RevPay</p>
                    </div>
                    <p class="text-gray-500 text-sm leading-relaxed">
                        Revolution.Review.Revenue
                    </p>
                </div>

                <!-- Navigation -->
                <div>
                    <h3 class="font-bold text-gray-800 mb-3">Navigasi</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="#" class="text-gray-500 text-sm hover:text-brown transition">Beranda</a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-500 text-sm hover:text-brown transition">Fitur</a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-500 text-sm hover:text-brown transition">Tentang</a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-500 text-sm hover:text-brown transition">Kontak</a>
                        </li>
                    </ul>
                </div>

                <!-- Layanan -->
                <div>
                    <h3 class="font-bold text-gray-800 mb-3">Layanan</h3>
                    <ul class="space-y-2">
                        <li>
                            <a href="#" class="text-gray-500 text-sm hover:text-brown transition">Penggajian</a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-500 text-sm hover:text-brown transition">Manajemen
                                Karyawan</a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-500 text-sm hover:text-brown transition">Laporan</a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-500 text-sm hover:text-brown transition">Slip Gaji
                                Digital</a>
                        </li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div>
                    <h3 class="font-bold text-gray-800 mb-3">Kontak</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-gray-500 text-sm">
                            <i class="ri-mail-line text-brown"></i>
                            <span>hello@revpay.com</span>
                        </li>
                        <li class="flex items-center gap-2 text-gray-500 text-sm">
                            <i class="ri-phone-line text-brown"></i>
                            <span>+62 812 3456 7890</span>
                        </li>
                        <li class="flex items-center gap-2 text-gray-500 text-sm">
                            <i class="ri-map-pin-line text-brown"></i>
                            <span>Jakarta, Indonesia</span>
                        </li>
                    </ul>

                    <!-- Sosial Media -->
                    <div class="flex gap-3 mt-4">
                        <a href="#"
                            class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-brown hover:text-white transition group">
                            <i class="ri-instagram-line text-sm text-gray-600 group-hover:text-white"></i>
                        </a>
                        <a href="#"
                            class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-brown hover:text-white transition group">
                            <i class="ri-linkedin-line text-sm text-gray-600 group-hover:text-white"></i>
                        </a>
                        <a href="#"
                            class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-brown hover:text-white transition group">
                            <i class="ri-facebook-line text-sm text-gray-600 group-hover:text-white"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom -->
            <div class="border-t border-gray-200 pt-6 text-center">
                <p class="text-gray-400 text-xs">
                    &copy; 2025 RevPay. All rights reserved.
                </p>
            </div>
        </div>
    </footer>
</body>

</html>
