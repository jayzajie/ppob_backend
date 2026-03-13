@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-xl font-bold text-slate-800">Data Statistik</h2>
        <div class="bg-white rounded-lg shadow-sm px-4 py-2 text-sm text-slate-500 font-medium">
            Hari ini
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Saldo Digiflazz -->
        <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="p-3 rounded-xl bg-purple-50 text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div class="mb-1">
                <p class="text-sm font-semibold text-slate-500">Saldo Digiflazz</p>
                <h3 class="text-2xl font-bold text-slate-800">Rp {{ number_format($balance, 0, ',', '.') }}</h3>
            </div>
        </div>

        <!-- Total Pengguna -->
        <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="p-3 rounded-xl bg-blue-50 text-blue-600">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path> <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21v-2a4 4 0 00-3-3.87m-4-12a4 4 0 010 7.75"></path></svg>
                </div>
                <!-- Optional: Trend arrow -->
            </div>
            <div class="mb-1">
                <p class="text-sm font-semibold text-slate-500">Total Pengguna</p>
                <h3 class="text-3xl font-bold text-slate-800">115 <span class="text-xs font-normal text-slate-400 ml-1">Pengguna</span></h3>
            </div>
        </div>

        <!-- Total Produk -->
        <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="p-3 rounded-xl bg-orange-50 text-orange-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                </div>
            </div>
            <div class="mb-1">
                <p class="text-sm font-semibold text-slate-500">Total Produk</p>
                 <h3 class="text-3xl font-bold text-slate-800">10 <span class="text-xs font-normal text-slate-400 ml-1">Produk</span></h3>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
            <div class="flex items-start justify-between mb-4">
                <div class="p-3 rounded-xl bg-green-50 text-green-600">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 012 2h2a2 2 0 012-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
            </div>
            <div class="mb-1">
                 <p class="text-sm font-semibold text-slate-500">Total Transaksi</p>
                 <h3 class="text-3xl font-bold text-slate-800">25 <span class="text-xs font-normal text-slate-400 ml-1">Transaksi Hari ini</span></h3>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Total Pemasukan Chart -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm">
            <div class="flex justify-between items-start mb-6">
                <div>
                     <p class="text-xs text-slate-400 mb-1">Data Statistik</p>
                    <h3 class="text-xl font-bold text-slate-800">Total Pemasukan</h3>
                </div>
                <div class="bg-slate-100 rounded-lg px-3 py-1 text-xs text-slate-500 font-medium">
                    Minggu Ini
                </div>
            </div>
            
            <!-- Filters -->
             <div class="flex gap-4 mb-6 overflow-x-auto pb-2">
                <button class="flex items-center gap-2 px-4 py-2 bg-orange-100 text-orange-600 rounded-full text-xs font-bold whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                    Semua Kategori
                </button>
                 <button class="flex items-center gap-2 px-4 py-2 text-slate-500 hover:bg-slate-50 rounded-full text-xs font-medium whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    Daily
                </button>
                 <button class="flex items-center gap-2 px-4 py-2 text-slate-500 hover:bg-slate-50 rounded-full text-xs font-medium whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full bg-blue-900"></span>
                    Bills
                </button>
                 <button class="flex items-center gap-2 px-4 py-2 text-slate-500 hover:bg-slate-50 rounded-full text-xs font-medium whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full bg-blue-300"></span>
                    Entertainment
                </button>
            </div>

            <!-- Canvas -->
            <div class="h-64">
                <canvas id="incomeChart"></canvas>
            </div>
        </div>

        <!-- Top Produk Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm">
             <div class="mb-6">
                 <p class="text-xs text-slate-400 mb-1">Data Statistik</p>
                <h3 class="text-xl font-bold text-slate-800">Top Produk</h3>
            </div>
            
            <div class="relative h-64 flex justify-center items-center">
                 <canvas id="topProductsChart"></canvas>
            </div>

            <!-- Legend/Details -->
             <div class="mt-6 flex flex-wrap justify-between gap-2 text-xs text-slate-500">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full border border-blue-600"></span> Pulsa
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full border border-red-500"></span> Top Up
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full border border-orange-400"></span> Wifi
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full border border-green-500"></span> Paket Data
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Income Chart (Bar)
            const ctxIncome = document.getElementById('incomeChart').getContext('2d');
            new Chart(ctxIncome, {
                type: 'bar',
                data: {
                    labels: ['SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU', 'MINGGU'],
                    datasets: [
                        {
                            label: 'Daily',
                            data: [15, 35, 38, 35, 12, 75, 85],
                            backgroundColor: '#2563EB', // Blue 600
                            borderRadius: 4,
                            barPercentage: 0.3
                        },
                         {
                            label: 'Bills',
                            data: [45, 12, 85, 28, 8, 55, 62],
                            backgroundColor: '#1E3A8A', // Blue 900
                            borderRadius: 4, 
                             barPercentage: 0.3
                        },
                         {
                            label: 'Entertainment',
                            data: [110, 20, 65, 48, 25, 42, 45],
                             backgroundColor: '#93C5FD', // Blue 300
                            borderRadius: 4,
                             barPercentage: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#F1F5F9', // slate-100
                                borderDash: [5, 5]
                            },
                            ticks: {
                                font: { size: 10 },
                                color: '#94A3B8'
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: {
                                font: { size: 10 },
                                color: '#94A3B8'
                            }
                        }
                    }
                }
            });

            // Top Products Chart (Pie)
            const ctxProducts = document.getElementById('topProductsChart').getContext('2d');
            new Chart(ctxProducts, {
                type: 'pie',
                data: {
                    labels: ['Pulsa', 'Top Up', 'Wifi', 'Paket Data'],
                    datasets: [{
                        data: [39, 24, 10, 26],
                        backgroundColor: [
                            '#2563EB', // Blue 600
                            '#B91C1C', // Red 700 (Mockup looks reddish/brown) -> Let's match mockup: Red/Brown
                            '#F59E0B', // Amber 500 (Yellow/Orange)
                            '#15803D', // Green 700
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                             callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.raw + '%';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection
