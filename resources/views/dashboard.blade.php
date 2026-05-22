@extends('layouts.app')

@section('content')
    {{-- ===== HEADER ===== --}}
    <div class="mb-8">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <span class="text-brown font-medium">Dashboard</span>
            <i class="ri-arrow-right-s-line text-xs"></i>
            <a href="{{ route('karyawan.index') }}" class="hover:text-brown transition">Data Karyawan</a>
            <i class="ri-arrow-right-s-line text-xs"></i>
            <a href="{{ route('gaji.index') }}" class="hover:text-brown transition">Data Penggajian</a>
        </div>
        <div class="border-l-4 border-brown pl-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-1">Dashboard</h1>
        </div>
    </div>

    {{-- ===== STAT CARDS ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        {{-- Total Karyawan --}}
        <div class="bg-white rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-300 group border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-400 font-medium mb-1">Total Karyawan</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalEmployees }}</p>
                </div>
                <div class="w-10 h-10 bg-cream rounded-lg flex items-center justify-center shadow-sm group-hover:bg-brown transition-all duration-300">
                    <i class="ri-group-line text-brown group-hover:text-white transition-all duration-300"></i>
                </div>
            </div>
        </div>

        {{-- Digaji Bulan Ini --}}
        <div class="bg-white rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-300 group border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-400 font-medium mb-1">Digaji Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $paidThisMonth }}</p>
                </div>
                <div class="w-10 h-10 bg-cream rounded-lg flex items-center justify-center shadow-sm group-hover:bg-brown transition-all duration-300">
                    <i class="ri-checkbox-circle-line text-brown group-hover:text-white transition-all duration-300"></i>
                </div>
            </div>
        </div>

        {{-- Total Gaji Bulan Ini --}}
        <div class="bg-white rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-300 group border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-400 font-medium mb-1">Total Gaji Bulan Ini</p>
                    <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalSalaryThisMonth, 0, ',', '.') }}</p>
                </div>
                <div class="w-10 h-10 bg-cream rounded-lg flex items-center justify-center shadow-sm group-hover:bg-brown transition-all duration-300">
                    <i class="ri-money-cny-circle-line text-brown group-hover:text-white transition-all duration-300"></i>
                </div>
            </div>
        </div>

        {{-- Periode --}}
        <div class="bg-white rounded-xl p-5 shadow-md hover:shadow-lg transition-all duration-300 group border border-gray-100">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-400 font-medium mb-1">Periode</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $monthName }} {{ $currentYear }}</p>
                </div>
                <div class="w-10 h-10 bg-cream rounded-lg flex items-center justify-center shadow-sm group-hover:bg-brown transition-all duration-300">
                    <i class="ri-calendar-line text-brown group-hover:text-white transition-all duration-300"></i>
                </div>
            </div>
        </div>
    </div>
    {{-- ===== END STAT CARDS ===== --}}

    {{-- ===== CHART SECTION ===== --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="text-base font-semibold text-gray-700">Jumlah Penggajian per Bulan</h2>
                <p class="text-xs text-gray-400 mt-0.5">6 bulan terakhir</p>
            </div>
        </div>
        <div class="p-4" style="height: 320px;">
            <canvas id="barChart"></canvas>
        </div>
    </div>
    {{-- ===== END CHART SECTION ===== --}}

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartData = @json($chartData);
            const namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        
            const labels = chartData.map(item => {
                const date = new Date(item.tahun, item.bulan - 1);
                return namaBulan[date.getMonth()] + ' ' + item.tahun.toString().slice(-2);
            });
            
            const data = chartData.map(item => item.total);
            
            const chartContainer = document.getElementById('barChart');
            if (!chartContainer) {
                console.error('Chart container (canvas) not found!');
                return;
            }
            
            new Chart(chartContainer, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Penggajian',
                        data: data,
                        backgroundColor: '#c3915f',
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    return ` ${ctx.parsed.y} karyawan digaji`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            },
                            ticks: {
                                color: '#888780',
                                font: {
                                    size: 11
                                },
                                autoSkip: false,
                                maxRotation: 0
                            }
                        },
                        y: {
                            grid: {
                                color: 'rgba(136,135,128,0.15)'
                            },
                            border: {
                                display: false
                            },
                            beginAtZero: true,
                            ticks: {
                                color: '#888780',
                                font: {
                                    size: 11
                                },
                                padding: 8,
                                stepSize: 1,
                                callback: function(value) {
                                    return Number.isInteger(value) ? value : '';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection