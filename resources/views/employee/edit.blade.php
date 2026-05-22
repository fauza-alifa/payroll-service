@extends('layouts.app')

@section('content')
    {{-- ===== HEADER ===== --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-2">
            <div class="border-l-4 border-brown pl-4">
                <h1 class="text-3xl font-bold text-gray-800">Update Data Karyawan</h1>
                <p class="text-gray-500 mt-1">Kelola informasi karyawan dan data lengkap mereka</p>
            </div>
        </div>
    </div>

    {{-- ===== FORM SECTION ===== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-cream/20 text-brown">
            <div class="flex items-center gap-2">
                <h2 class="text-base font-semibold">Form Edit Karyawan</h2>
            </div>
        </div>
        
        <div class="p-6">
            <form action="{{ route('karyawan.update', $employee->id) }}" method="POST" class="space-y-6">
                @method('PUT')
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="ri-user-line text-brown/50 text-sm"></i>
                            </div>
                            <input name="name" value="{{ old('name', $employee->name) }}" type="text" id="name" placeholder="Masukkan nama lengkap"
                                class="pl-9 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300">
                        </div>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="nip" class="block text-sm font-medium text-gray-700 mb-1">NIP</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="ri-id-card-line text-brown/50 text-sm"></i>
                            </div>
                            <input name="nip" value="{{ old('nip', $employee->nip) }}" type="text" id="nip" placeholder="Masukkan NIP"
                                class="pl-9 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300">
                        </div>
                        @error('nip')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="position" class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="ri-briefcase-line text-brown/50 text-sm"></i>
                            </div>
                            <input name="position" value="{{ old('position', $employee->position) }}" type="text" id="position" placeholder="Masukkan jabatan"
                                class="pl-9 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300">
                        </div>
                        @error('position')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="salary" class="block text-sm font-medium text-gray-700 mb-1">Gaji Pokok</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="ri-money-cny-circle-line text-brown/50 text-sm"></i>
                            </div>
                            <input name="salary" value="{{ old('salary', $employee->salary) }}" type="number" id="salary" placeholder="Masukkan gaji pokok"
                                class="pl-9 block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300">
                        </div>
                        @error('salary')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="join_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Bergabung</label>
                        <div class="relative">
                            <input name="join_date" value="{{ old('join_date', $employee->join_date) }}" type="date" id="join_date"
                                class="block w-full px-4 py-2 border border-gray-200 rounded-lg text-sm focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300">
                        </div>
                        @error('join_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="pt-4 flex items-center gap-3">
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-brown text-white text-sm font-medium rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        Update Data
                    </button>
                    <a href="{{ route('karyawan.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-cream/20 text-brown text-sm font-medium rounded-lg hover:bg-cream/50 transition-all duration-300">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection