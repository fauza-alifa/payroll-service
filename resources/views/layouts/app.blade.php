<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'RevPay' }}</title>

    <!-- Remix Icon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-cream font-sansita antialiased">
    <div class="flex min-h-screen">
        {{-- ===== SIDEBAR ===== --}}
        <aside class="fixed top-0 left-0 w-64 h-screen bg-white shadow-md flex flex-col border-r border-gray-200 z-50">
            {{-- Logo --}}
            <div class="h-16 flex items-center justify-center border-b border-gray-200">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('assets/Logo RevPay.png') }}" alt="Logo"
                        class="w-8 h-8 rounded-full object-contain">
                    <span class="font-bold text-xl text-brown font-macondo">RevPay</span>
                </div>
            </div>

            {{-- Menu (scrollable jika menu banyak) --}}
            <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Menu Utama</p>

                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-300
            {{ request()->routeIs('dashboard')
                ? 'bg-brown text-white shadow-md shadow-brown/30'
                : 'text-gray-600 hover:bg-brown/10 hover:text-brown hover:pl-5' }}">
                    <i class="ri-dashboard-line text-lg transition-all duration-300"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('karyawan.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-300
            {{ request()->routeIs('karyawan.*')
                ? 'bg-brown text-white shadow-md shadow-brown/30'
                : 'text-gray-600 hover:bg-brown/10 hover:text-brown hover:pl-5' }}">
                    <i class="ri-team-line text-lg transition-all duration-300"></i>
                    <span>Data Karyawan</span>
                </a>

                <a href="{{ route('gaji.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-300
            {{ request()->routeIs('gaji.*')
                ? 'bg-brown text-white shadow-md shadow-brown/30'
                : 'text-gray-600 hover:bg-brown/10 hover:text-brown hover:pl-5' }}">
                    <i class="ri-wallet-line text-lg transition-all duration-300"></i>
                    <span>Penggajian</span>
                </a>
            </nav>

            {{-- User Info + Logout (tetap di bawah) --}}
            <div class="border-t border-gray-200 px-4 py-4">
                <div class="flex items-center gap-3 mb-4 group">
                    <div
                        class="w-9 h-9 rounded-full bg-brown/10 flex items-center justify-center text-brown font-semibold text-sm 
                    transition-all duration-300 group-hover:bg-brown group-hover:text-white group-hover:scale-105">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p
                            class="text-sm font-medium text-gray-800 truncate transition-colors duration-300 group-hover:text-brown">
                            {{ auth()->user()->name }}
                        </p>
                        <p class="text-xs text-gray-400">
                            {{ auth()->user()->role_as == 0 ? 'HRD / Admin' : 'Karyawan' }}
                        </p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition-all duration-300
                   text-red-500 hover:bg-red-50 hover:text-red-600 hover:pl-5">
                        <i class="ri-logout-box-r-line text-lg transition-all duration-300"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>
        {{-- ===== END SIDEBAR ===== --}}

        {{-- ===== MAIN CONTENT (dikasih margin-left untuk sidebar) ===== --}}
        <div class="flex-1 flex flex-col ml-64 min-h-screen">
            {{-- Topbar --}}
            <header
                class="h-16 bg-white shadow-sm flex items-center justify-between px-6 border-b border-gray-200 sticky top-0 z-40">
                <h1 class="text-lg font-semibold text-gray-800">{{ $title ?? 'Dashboard' }}</h1>
                <span class="text-sm text-gray-400">{{ now()->translatedFormat('l, d F Y') }}</span>
            </header>

            {{-- Page Content (SCROLLABLE) --}}
            <main class="flex-1 p-6 overflow-auto bg-cream">
                @yield('content')
            </main>
        </div>
        {{-- ===== END MAIN CONTENT ===== --}}

    </div>
</body>

</html>
