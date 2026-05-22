@extends('layouts.app')

@section('content')
    {{-- ===== HEADER ===== --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('dashboard') }}" class="hover:text-brown transition">Dashboard</a>
            <i class="ri-arrow-right-s-line text-xs"></i>
            <a href="{{ route('karyawan.index') }}" class="hover:text-brown transition">Data Karyawan</a>
            <i class="ri-arrow-right-s-line text-xs"></i>
            <span class="text-brown font-medium">Data Penggajian</span>
        </div>
        <div class="border-l-4 border-brown pl-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-1">Data Penggajian</h1>
            <p class="text-gray-600">Kelola slip gaji seluruh karyawan</p>
        </div>
    </div>

    {{-- Alert Message --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100/50 text-green-500 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- ===== FILTER ===== --}}
    <form method="GET" action="{{ route('gaji.index') }}"
        class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-6 flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-500 font-medium">Bulan</label>
            <select name="bulan"
                class="text-sm border border-gray-200 rounded-lg px-3 py-2 text-gray-700 focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent shadow-sm">
                <option value="1" {{ $selectedBulan == 1 ? 'selected' : '' }}>Januari</option>
                <option value="2" {{ $selectedBulan == 2 ? 'selected' : '' }}>Februari</option>
                <option value="3" {{ $selectedBulan == 3 ? 'selected' : '' }}>Maret</option>
                <option value="4" {{ $selectedBulan == 4 ? 'selected' : '' }}>April</option>
                <option value="5" {{ $selectedBulan == 5 ? 'selected' : '' }}>Mei</option>
                <option value="6" {{ $selectedBulan == 6 ? 'selected' : '' }}>Juni</option>
                <option value="7" {{ $selectedBulan == 7 ? 'selected' : '' }}>Juli</option>
                <option value="8" {{ $selectedBulan == 8 ? 'selected' : '' }}>Agustus</option>
                <option value="9" {{ $selectedBulan == 9 ? 'selected' : '' }}>September</option>
                <option value="10" {{ $selectedBulan == 10 ? 'selected' : '' }}>Oktober</option>
                <option value="11" {{ $selectedBulan == 11 ? 'selected' : '' }}>November</option>
                <option value="12" {{ $selectedBulan == 12 ? 'selected' : '' }}>Desember</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <label class="text-sm text-gray-500 font-medium">Tahun</label>
            <select name="tahun"
                class="text-sm border border-gray-200 rounded-lg px-8 py-2 text-gray-700 focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent shadow-sm">
                <option value="2024" {{ $selectedTahun == 2024 ? 'selected' : '' }}>2024</option>
                <option value="2025" {{ $selectedTahun == 2025 ? 'selected' : '' }}>2025</option>
                <option value="2026" {{ $selectedTahun == 2026 ? 'selected' : '' }}>2026</option>
            </select>
        </div>

        <button type="submit"
            class="px-4 py-2 bg-brown text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
            Tampilkan
        </button>

        @if (request()->has('bulan') || request()->has('tahun'))
            <a href="{{ route('gaji.index') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 text-sm font-medium rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                Reset
            </a>
        @endif
    </form>

    {{-- ===== TABEL PENGGAJIAN ===== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="text-base font-semibold text-gray-700">Data Penggajian</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-cream/20 text-brown text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 text-left font-semibold">No</th>
                        <th class="px-6 py-3 text-left font-semibold">Nama Karyawan</th>
                        <th class="px-6 py-3 text-left font-semibold">Jabatan</th>
                        <th class="px-6 py-3 text-right font-semibold">Gaji Pokok</th>
                        <th class="px-6 py-3 text-right font-semibold">Tunjangan</th>
                        <th class="px-6 py-3 text-right font-semibold">Potongan</th>
                        <th class="px-6 py-3 text-right font-semibold">Gaji Bersih</th>
                        <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($salaries as $salary)
                        <tr class="hover:bg-cream/20 transition-all duration-300 group">
                            <td class="px-6 py-4 text-gray-600">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="font-semibold text-gray-800 group-hover:text-brown transition-colors duration-300">{{ $salary->employee->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600 group-hover:text-brown transition-colors duration-300">
                                {{ $salary->employee->position }}</td>
                            <td
                                class="px-6 py-4 text-right text-gray-700 font-medium group-hover:text-brown transition-colors duration-300">
                                Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}</td>
                            <td
                                class="px-6 py-4 text-right text-green-600 font-medium group-hover:text-green-700 transition-colors duration-300">
                                + Rp
                                {{ number_format($salary->tunjangan_makan + $salary->tunjangan_transportasi, 0, ',', '.') }}
                            </td>
                            <td
                                class="px-6 py-4 text-right text-red-500 font-medium group-hover:text-red-600 transition-colors duration-300">
                                - Rp {{ number_format($salary->potongan, 0, ',', '.') }}</td>
                            <td
                                class="px-6 py-4 text-right font-bold text-gray-800 group-hover:text-brown transition-colors duration-300">
                                Rp {{ number_format($salary->gaji_bersih, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('gaji.show', $salary->id) }}"
                                        class="inline-flex items-center justify-center w-8 h-8 bg-brown text-white rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                                        <i class="ri-eye-line text-sm"></i>
                                    </a>
                                    <form action="{{ route('gaji.delete', $salary->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin hapus data ini?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 bg-red-500 text-white rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                                            <i class="ri-delete-bin-line text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-gray-400">Belum ada data penggajian</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{-- ===== END TABEL ===== --}}
@endsection
