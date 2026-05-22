@extends('layouts.app')

@section('content')
    {{-- ===== HEADER ===== --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('dashboard') }}" class="hover:text-brown transition">Dashboard</a>
            <i class="ri-arrow-right-s-line text-xs"></i>
            <span class="text-brown font-medium">Data Karyawan</span>
            <i class="ri-arrow-right-s-line text-xs"></i>
            <a href="{{ route('gaji.index') }}" class="hover:text-brown transition">Data Penggajian</a>
        </div>
        <div class="border-l-4 border-brown pl-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-1">Data Karyawan</h1>
            <p class="text-gray-600">Kelola informasi karyawan dan data lengkap mereka</p>
        </div>
    </div>

    {{-- Alert Message --}}
    @if (session('success'))
        <div class="mb-4 px-4 py-3 bg-green-100/50 text-green-500 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    
    {{-- ===== TABLE SECTION ===== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        {{-- Header dengan Tombol Tambah --}}
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-700">Daftar Karyawan</h2>
            <a href="{{ route('karyawan.create') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-brown text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <i class="ri-add-line"></i>
                Tambah Karyawan
            </a>
        </div>

        {{-- Search & Filter --}}
        <div class="px-6 py-4 border-b border-gray-100">
            <form method="GET" action="{{ route('karyawan.index') }}" class="flex gap-3">
                <div class="flex-1">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari nama atau NIP karyawan..."
                        class="w-full px-4 py-2 border border-gray-200 rounded-lg text-sm shadow-sm focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent">
                </div>
                <button type="submit"
                    class="px-4 py-2 bg-brown text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <i class="ri-search-line"></i>
                </button>
                @if (request('search'))
                    <a href="{{ route('karyawan.index') }}"
                        class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <i class="ri-close-line"></i>
                    </a>
                @endif
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-cream/20 text-brown text-xs uppercase tracking-wider">
                        <th class="px-6 py-3 text-left font-semibold">No</th>
                        <th class="px-6 py-3 text-left font-semibold">Nama</th>
                        <th class="px-6 py-3 text-left font-semibold">NIP</th>
                        <th class="px-6 py-3 text-left font-semibold">Jabatan</th>
                        <th class="px-6 py-3 text-left font-semibold">Gaji Pokok</th>
                        <th class="px-6 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($employees as $employee)
                        <tr class="hover:bg-cream/20 transition-all duration-300 group">
                            <td class="px-6 py-4 text-gray-600">{{ $loop->iteration }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="font-semibold text-gray-800 hover:cursor-default hover:text-brown transition-colors duration-300">{{ $employee->name }}</span>
                                </div>
                            </td>
                            <td
                                class="px-6 py-4 text-gray-600 hover:cursor-default hover:text-brown transition-colors duration-300">
                                {{ $employee->nip }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1">
                                    <span
                                        class="text-gray-600 hover:cursor-default hover:text-brown transition-colors duration-300">{{ $employee->position }}</span>
                                </span>
                            </td>
                            <td
                                class="px-6 py-4 font-semibold text-gray-800 hover:cursor-default hover:text-brown transition-colors duration-300">
                                Rp {{ number_format($employee->salary, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- Tambah Gaji --}}
                                    <a href="{{ route('gaji.create', $employee->id) }}"
                                        class="inline-flex items-center justify-center w-8 h-8 bg-amber-300 text-white rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                                        <i class="ri-money-cny-circle-line"></i>
                                    </a>
                                    {{-- Edit Data --}}
                                    <a href="{{ route('karyawan.edit', $employee->id) }}"
                                        class="inline-flex items-center justify-center w-8 h-8 bg-brown text-white rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    {{-- Hapus Data --}}
                                    <form action="{{ route('karyawan.destroy', $employee->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center justify-center w-8 h-8 bg-red-500 text-white rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data karyawan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    {{-- ===== END TABLE SECTION ===== --}}
@endsection
