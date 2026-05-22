<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Slip Gaji - RevPay</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Sansita', 'DejaVu Sans', sans-serif;
            padding: 40px;
            background-color: #fff;
            color: #1f2937;
        }

        /* Border */
        .border-bottom-brown {
            border-bottom: 4px solid #c3915f;
            padding-bottom: 12px;
        }

        .border-bottom-gray {
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 8px;
        }

        .border-dashed-bottom {
            border-bottom: 4px dashed #9ca3af;
            padding-bottom: 20px;
        }

        .border-top-gray {
            border-top: 1px solid #9ca3af;
            padding-top: 20px;
        }

        /* Flex */
        .flex {
            display: flex;
        }

        .gap-6 {
            gap: 24px;
        }

        /* Logo */
        .logo {
            width: 60px;
        }

        /* Text alignment */
        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .vertical-top {
            vertical-align: top;
        }

        /* Table */
        .w-full {
            width: 100%;
        }

        .border-collapse {
            border-collapse: collapse;
        }

        /* Colors */
        .text-brown {
            color: #c3915f;
        }

        .text-gray-700 {
            color: #374151;
        }

        .text-gray-600 {
            color: #4b5563;
        }

        .text-gray-500 {
            color: #6b7280;
        }

        .text-gray-800 {
            color: #1f2937;
        }

        .text-green-600 {
            color: #16a34a;
        }

        .text-red-600 {
            color: #dc2626;
        }

        .text-blue-600 {
            color: #2563eb;
        }

        /* Font sizes */
        .text-3xl {
            font-size: 30px;
            font-weight: bold;
        }

        .text-lg {
            font-size: 16px;
            font-weight: 600;
        }

        .text-sm {
            font-size: 12px;
        }

        .text-xs {
            font-size: 10px;
        }

        .font-bold {
            font-weight: bold;
        }

        .font-semibold {
            font-weight: 600;
        }

        /* Spacing */
        .pb-3 {
            padding-bottom: 12px;
        }

        .pb-5 {
            padding-bottom: 20px;
        }

        .py-5 {
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .mt-5 {
            margin-top: 20px;
        }

        .mt-1 {
            margin-top: 4px;
        }

        .my-3 {
            margin-top: 12px;
            margin-bottom: 12px;
        }

        .px-2 {
            padding-left: 8px;
            padding-right: 8px;
        }

        .py-3 {
            padding-top: 12px;
            padding-bottom: 12px;
        }

        .w-5 {
            width: 20px;
        }

        .w-40 {
            width: 160px;
        }

        .inline-block {
            display: inline-block;
        }

        /* Background */
        .bg-cream-10 {
            background-color: rgba(236, 192, 149, 0.1);
        }

        .rounded-lg {
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="border-bottom-brown">
        <div class="flex gap-6">
            <!-- Logo -->
            <img class="logo" src="assets/Logo RevPay.png" alt="" />

            <!-- Semua teks -->
            <table class="w-full">
                <tr>
                    <td>
                        <div class="text-brown text-3xl font-bold">PT. RevPay</div>
                        <div class="text-gray-700 text-sm">
                            Jl. Contoh Alamat No. 1, Kota, Indonesia
                        </div>
                        <div class="text-gray-700 text-sm">
                            Telp: (021) 000-0000 &nbsp;|&nbsp; hr@perusahaan.com
                        </div>
                    </td>
                    <td class="text-right vertical-top">
                        <div class="text-3xl font-bold">SLIP GAJI</div>
                        <div class="text-gray-700 text-sm">Periode:
                            @php
                                $namaBulan = [
                                    1 => 'Januari',
                                    2 => 'Februari',
                                    3 => 'Maret',
                                    4 => 'April',
                                    5 => 'Mei',
                                    6 => 'Juni',
                                    7 => 'Juli',
                                    8 => 'Agustus',
                                    9 => 'September',
                                    10 => 'Oktober',
                                    11 => 'November',
                                    12 => 'Desember',
                                ];
                            @endphp
                            {{ $namaBulan[$salary->bulan] }} {{ $salary->tahun }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Info Karyawan -->
    <div class="bg-cream-10 px-2 py-3 my-3 rounded-lg">
        <table class="w-full border-collapse">
            <tr>
                <td class="text-gray-600">Nama Karyawan</td>
                <td class="text-gray-600">:</td>
                <td>{{ $salary->employee->name }}</td>
                <td class="w-5"></td>
                <td class="text-gray-600">NIK</td>
                <td class="text-gray-600">:</td>
                <td>{{ $salary->employee->nik }}</td>
            </tr>
            <tr>
                <td class="text-gray-600">Jabatan</td>
                <td class="text-gray-600">:</td>
                <td>{{ $salary->employee->position ?? '-' }}</td>
                <td></td>
                <td class="text-gray-600">Departemen</td>
                <td class="text-gray-600">:</td>
                <td>{{ $salary->employee->department ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- Pendapatan -->
    <h2 class="text-lg font-semibold pb-3">Pendapatan</h2>
    <table class="w-full border-collapse">
        <tr class="border-bottom-gray">
            <td class="text-sm">Gaji Pokok</td>
            <td class="text-sm text-right">Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}</td>
        </tr>
        <tr class="border-bottom-gray">
            <td class="text-sm">Tunjangan Makan</td>
            <td class="text-sm text-right text-green-600">+ Rp
                {{ number_format($salary->tunjangan_makan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="text-sm">Tunjangan Transportasi</td>
            <td class="text-sm text-right text-green-600">+ Rp
                {{ number_format($salary->tunjangan_transportasi, 0, ',', '.') }}</td>
        </tr>
    </table>

    <!-- Potongan -->
    <h2 class="text-lg font-semibold py-3">Potongan</h2>
    <div class="border-dashed-bottom">
        <table class="w-full">
            <tr>
                <td class="text-sm">Potongan</td>
                <td class="text-sm text-right text-red-600">- Rp {{ number_format($salary->potongan, 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Gaji Bersih -->
    <table class="w-full mt-5">
        <tr>
            <td class="text-lg font-bold">Gaji Bersih Diterima</td>
            <td class="text-right text-blue-600">Rp {{ number_format($salary->gaji_bersih, 0, ',', '.') }}</td>
        </tr>
    </table>

    <!-- TTD -->
    <div class="mt-5 text-right py-5">
        <p>Hormat kami,</p>
        <p class="mt-1 text-sm text-gray-600">
            {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </p>
        <div class="mt-5 border-bottom-gray w-40 inline-block"></div>
        <div class="text-sm font-bold text-gray-800 text-center">HRD / Manager</div>
    </div>

    <!-- Footer -->
    <div class="flex border-top-gray justify-between">
        <div class="text-xs text-gray-600">
            Dokumen ini digenerate otomatis oleh sistem payroll.<br />
            Tidak memerlukan tanda tangan basah.
        </div>
        <div class="text-xs text-gray-600">Dicetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
    </div>
</body>

</html>
