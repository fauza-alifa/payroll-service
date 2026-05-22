@extends('layouts.app')

@section('title', 'Detail Slip Gaji')

@section('content')
    {{-- ===== HEADER ===== --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-2">
            <div class="border-l-4 border-brown pl-4">
                <h1 class="text-3xl font-bold text-gray-800">Detail Slip Gaji</h1>
                <p class="text-gray-500 mt-1">Periode 
                    {{ \Carbon\Carbon::create()->month($salary->bulan)->translatedFormat('F') }}
                    {{ $salary->tahun }}
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- ===== KOLOM KIRI ===== --}}
        <div class="lg:col-span-2 space-y-5">
            {{-- Info Karyawan --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-cream/20">
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-semibold text-brown">Informasi Karyawan</h2>
                    </div>
                </div>
                <div class="p-6 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Nama</span>
                        <span class="font-medium text-gray-800">{{ $salary->employee->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">NIP</span>
                        <span class="font-medium text-gray-800">{{ $salary->employee->nip }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Jabatan</span>
                        <span class="font-medium text-gray-800">{{ $salary->employee->position ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Periode</span>
                        <span class="font-medium text-gray-800">
                            {{ \Carbon\Carbon::create()->month($salary->bulan)->translatedFormat('F') }}
                            {{ $salary->tahun }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Komponen Gaji --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-cream/20">
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-semibold text-brown">Komponen Gaji</h2>
                    </div>
                </div>
                <div class="p-6 space-y-3 text-sm">
                    {{-- Pendapatan --}}
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide">Pendapatan</p>

                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Gaji Pokok</span>
                        <span class="font-medium text-gray-800">
                            Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Tunjangan Makan</span>
                        <span class="font-medium text-green-600">
                            + Rp {{ number_format($salary->tunjangan_makan, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Tunjangan Transportasi</span>
                        <span class="font-medium text-green-600">
                            + Rp {{ number_format($salary->tunjangan_transportasi, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Potongan --}}
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide pt-2">Potongan</p>

                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Potongan</span>
                        <span class="font-medium text-red-500">
                            - Rp {{ number_format($salary->potongan, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- Total --}}
                    <div class="border-t border-dashed border-gray-200 pt-3 mt-3 flex justify-between items-center">
                        <span class="font-semibold text-gray-800">Gaji Bersih</span>
                        <span class="font-bold text-brown text-base">
                            Rp {{ number_format($salary->gaji_bersih, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        {{-- ===== END KOLOM KIRI ===== --}}

        {{-- ===== KOLOM KANAN ===== --}}
        <div class="space-y-5">
            {{-- Ringkasan --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-cream/20">
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-semibold text-brown">Ringkasan</h2>
                    </div>
                </div>
                <div class="p-6 text-center">
                    <p class="text-xs text-gray-400 mb-1">Total Diterima</p>
                    <p class="text-2xl font-bold text-brown">
                        Rp {{ number_format($salary->gaji_bersih, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ \Carbon\Carbon::create()->month($salary->bulan)->translatedFormat('F') }}
                        {{ $salary->tahun }}
                    </p>
                </div>
                <div class="p-6 flex justify-center">
                    <span class="px-3 py-1 bg-green-100 text-green-600 text-xs font-semibold rounded-full border border-green-200">
                        <i class="ri-checkbox-circle-line text-green-500 text-xs mr-1"></i>
                        Slip Gaji Tersimpan
                    </span>
                </div>
            </div>

            {{-- Aksi --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 space-y-3">
                    <a href="{{ route('gaji.download', $salary->id) }}"
                        class="block w-full py-3 text-center text-sm font-semibold text-white bg-brown rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <i class="ri-download-line mr-2"></i>
                        Download Slip Gaji
                    </a>
                    <a href="{{ route('gaji.index') }}"
                        class="block w-full py-3 text-center text-sm font-medium text-brown bg-cream/20 rounded-lg hover:bg-cream/50 transition-all duration-300">
                        <i class="ri-arrow-left-line mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
        {{-- ===== END KOLOM KANAN ===== --}}
    </div>
@endsection