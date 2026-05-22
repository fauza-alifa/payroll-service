@extends('layouts.app')

@section('title', 'Input Gaji')

@section('content')
    {{-- ===== HEADER ===== --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 mb-2">
            <div class="border-l-4 border-brown pl-4">
                <h1 class="text-3xl font-bold text-gray-800">Input Gaji Karyawan</h1>
                <p class="text-gray-500 mt-1">Isi form di bawah untuk membuat slip gaji</p>
            </div>
        </div>
    </div>

    {{-- Flash error duplikat --}}
    @if (session('error'))
        <div class="flex items-center gap-2 bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3 mb-4">
            <i class="ri-error-warning-line text-red-500"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 mb-4">
            <div class="flex items-center gap-2 mb-2">
                <i class="ri-error-warning-line text-red-500"></i>
                <p class="text-sm font-semibold text-red-600">Terdapat kesalahan input:</p>
            </div>
            <ul class="list-disc list-inside space-y-1 pl-2">
                @foreach ($errors->all() as $error)
                    <li class="text-sm text-red-500">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('gaji.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- ===== KOLOM KIRI (form utama) ===== --}}
            <div class="lg:col-span-2 space-y-5">
                {{-- Pilih Karyawan & Periode --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-cream/20">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-semibold text-brown">Informasi Karyawan & Periode</h2>
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        {{-- Pilih Karyawan --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Pilih Karyawan <span class="text-red-400">*</span>
                            </label>
                            {{-- Untuk ngirim ke db --}}
                            <input type="hidden" name="employee_id" value="{{ $employee->id }}" />
                            {{-- Untuk UI --}}
                            <div class="relative">
                                <input type="text" value="{{ $employee->name }} ({{ $employee->nik }})" disabled
                                    class="w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 text-gray-700 bg-gray-50 cursor-not-allowed focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent" />
                            </div>
                            @error('employee_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Bulan & Tahun --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Bulan <span class="text-red-400">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="ri-calendar-line text-brown/50 text-sm"></i>
                                    </div>
                                    <select name="bulan"
                                        class="pl-9 w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 text-gray-700 focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300">
                                        <option value="" disabled selected>-- Pilih Bulan --</option>
                                        <option value="1">Januari</option>
                                        <option value="2">Februari</option>
                                        <option value="3">Maret</option>
                                        <option value="4">April</option>
                                        <option value="5">Mei</option>
                                        <option value="6">Juni</option>
                                        <option value="7">Juli</option>
                                        <option value="8">Agustus</option>
                                        <option value="9">September</option>
                                        <option value="10">Oktober</option>
                                        <option value="11">November</option>
                                        <option value="12">Desember</option>
                                    </select>
                                </div>
                                @error('bulan')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                    Tahun <span class="text-red-400">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="ri-calendar-line text-brown/50 text-sm"></i>
                                    </div>
                                    <select name="tahun"
                                        class="pl-9 w-full text-sm border border-gray-200 rounded-lg px-3 py-2.5 text-gray-700 focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300">
                                        <option value="2024">2024</option>
                                        <option value="2025">2025</option>
                                        <option value="2026">2026</option>
                                    </select>
                                </div>
                                @error('tahun')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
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

                    <div class="p-6 space-y-4">
                        {{-- Gaji Pokok --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                                Gaji Pokok <span class="text-red-400">*</span>
                            </label>
                            <div class="relative">
                                <input type="hidden" name="gaji_pokok" value="{{ $employee->salary }}" />
                                <input value="Rp {{ number_format($employee->salary, 0, ',', '.') }}" disabled
                                    type="text"
                                    class="w-full text-sm border border-gray-200 rounded-lg px-4 py-2.5 text-gray-700 bg-gray-50 cursor-not-allowed focus:outline-hidden" />
                            </div>
                            @error('gaji_pokok')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tunjangan --}}
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tunjangan Makan</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="ri-restaurant-line text-brown/50 text-sm"></i>
                                    </div>
                                    <input type="number" name="tunjangan_makan" placeholder="0"
                                        value="{{ old('tunjangan_makan') }}"
                                        class="pl-9 w-full text-sm border border-gray-200 rounded-lg px-4 py-2.5 text-gray-700 focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300"
                                        min="0" step="1000" />
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tunjangan Transportasi</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="ri-bus-line text-brown/50 text-sm"></i>
                                    </div>
                                    <input type="number" name="tunjangan_transportasi" placeholder="0"
                                        value="{{ old('tunjangan_transportasi') }}"
                                        class="pl-9 w-full text-sm border border-gray-200 rounded-lg px-4 py-2.5 text-gray-700 focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300"
                                        min="0" step="1000" />
                                </div>
                            </div>
                        </div>

                        {{-- Potongan --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Potongan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="ri-indeterminate-circle-line text-brown/50 text-sm"></i>
                                </div>
                                <input type="number" name="potongan" placeholder="0" value="{{ old('potongan') }}"
                                    class="pl-9 w-full text-sm border border-gray-200 rounded-lg px-4 py-2.5 text-gray-700 focus:outline-hidden focus:ring-2 focus:ring-brown focus:border-transparent transition-all duration-300"
                                    min="0" step="1000" />
                            </div>
                            <p class="text-xs text-gray-400 mt-1.5">Contoh: potongan BPJS, keterlambatan, dll.</p>
                        </div>
                    </div>
                </div>
            </div>
            {{-- ===== END KOLOM KIRI ===== --}}

            {{-- ===== KOLOM KANAN (ringkasan) ===== --}}
            <div class="space-y-5">
                {{-- Ringkasan Perhitungan --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-cream/20">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-semibold text-brown">Ringkasan Gaji</h2>
                        </div>
                    </div>

                    <div class="p-6 space-y-3 text-sm">
                        <div class="flex justify-between items-center text-gray-600">
                            <span>Gaji Pokok</span>
                            <span id="preview-gaji-pokok" class="font-medium text-gray-800">Rp 0</span>
                        </div>

                        <div class="flex justify-between items-center text-gray-600">
                            <span>Tunjangan Makan</span>
                            <span id="preview-t-makan" class="font-medium text-green-500">+ Rp 0</span>
                        </div>

                        <div class="flex justify-between items-center text-gray-600">
                            <span>Tunjangan Transport</span>
                            <span id="preview-t-transport" class="font-medium text-green-500">+ Rp 0</span>
                        </div>

                        <div class="flex justify-between items-center text-gray-600">
                            <span>Potongan</span>
                            <span id="preview-potongan" class="font-medium text-red-500">- Rp 0</span>
                        </div>

                        <div class="border-t border-dashed border-gray-200 pt-3 mt-3 flex justify-between items-center">
                            <span class="font-semibold text-gray-800">Gaji Bersih</span>
                            <span id="preview-gaji-bersih" class="font-bold text-brown text-base">Rp 0</span>
                        </div>

                        <input type="hidden" name="gaji_bersih" id="input-gaji-bersih" value="0" />
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 space-y-3">
                        <button type="submit"
                            class="w-full py-3 bg-brown text-white text-sm font-semibold rounded-lg shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                            Simpan Slip Gaji
                        </button>
                        <a href="{{ route('gaji.index') }}"
                            class="block w-full py-3 text-center text-sm font-medium text-brown bg-cream/20 rounded-lg hover:bg-cream/50 transition-all duration-300">
                            Batal
                        </a>
                    </div>
                </div>

                {{-- Info box --}}
                <div class="bg-cream/20 border border-cream/30 rounded-xl p-4">
                    <div class="flex gap-2">
                        <i class="ri-information-line text-brown text-sm"></i>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Gaji bersih dihitung otomatis:<br>
                            <span class="font-semibold text-brown">Gaji Pokok + Tunjangan − Potongan</span>
                        </p>
                    </div>
                </div>
            </div>
            {{-- ===== END KOLOM KANAN ===== --}}
        </div>
    </form>

    {{-- ===== SCRIPT KALKULASI REAL-TIME ===== --}}
    <script>
        const gajiPokokValue = parseInt(document.querySelector('[name="gaji_pokok"]').value) || 0;

        const fields = {
            tMakan: document.querySelector('[name="tunjangan_makan"]'),
            tTransport: document.querySelector('[name="tunjangan_transportasi"]'),
            potongan: document.querySelector('[name="potongan"]'),
        };

        const previews = {
            gajiPokok: document.getElementById('preview-gaji-pokok'),
            tMakan: document.getElementById('preview-t-makan'),
            tTransport: document.getElementById('preview-t-transport'),
            potongan: document.getElementById('preview-potongan'),
            gajiBersih: document.getElementById('preview-gaji-bersih'),
            inputBersih: document.getElementById('input-gaji-bersih'),
        };

        function rupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function hitung() {
            const gp = gajiPokokValue;
            const tm = parseInt(fields.tMakan.value) || 0;
            const tt = parseInt(fields.tTransport.value) || 0;
            const pt = parseInt(fields.potongan.value) || 0;
            const bersih = gp + tm + tt - pt;

            previews.gajiPokok.textContent = rupiah(gp);
            previews.tMakan.textContent = '+ ' + rupiah(tm);
            previews.tTransport.textContent = '+ ' + rupiah(tt);
            previews.potongan.textContent = '- ' + rupiah(pt);
            previews.gajiBersih.textContent = rupiah(bersih);
            previews.inputBersih.value = bersih;
        }

        hitung();

        Object.values(fields).forEach(f => {
            if (f) f.addEventListener('input', hitung);
        });
    </script>
@endsection
