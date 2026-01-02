@extends('layouts.app')

@section('title', 'Grafik Pemasukan - Kantinbaraya')
@section('header-icon', 'fa-chart-line')
@section('page-title', 'Grafik Pemasukan')

@section('content')
    <!-- Month Navigation -->
    @include('components.month-navigation')

    <!-- TOP CARDS -->
    <div class="top-cards">
        <x-card 
            title="Total Penjualan Bulan Ini"
            value="{{ 'Rp ' . number_format($totalPenjualan, 0, ',', '.') }}"
            icon="fas fa-money-bill-wave"
            trend="{{ $totalTransaksi }} transaksi"
            trendType="up"
            color="primary"
        />
        
        <x-card 
            title="Penjualan Rata-rata Harian"
            value="{{ 'Rp ' . number_format($avgHarian, 0, ',', '.') }}"
            icon="fas fa-calculator"
            trend="{{ $daysInMonth }} hari"
            trendType="up"
            color="success"
        />
        
        <x-card 
            title="Total Transaksi"
            value="{{ $totalTransaksi }}"
            icon="fas fa-receipt"
            trend="Bulan ini"
            trendType="up"
            color="warning"
        />
        
        <x-card 
            title="Transaksi Tertinggi"
            value="{{ 'Rp ' . number_format($transaksiTertinggi, 0, ',', '.') }}"
            icon="fas fa-trophy"
            trend="Bulan ini"
            trendType="up"
            color="info"
        />
    </div>

    <!-- CHART CONTAINER -->
    <x-chart 
        id="chartPemasukan"
        type="bar"
        title="Grafik Pemasukan Harian Bulan Ini"
        height="500px"
    />

    <style>
        .top-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (max-width: 1200px) {
            .top-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .top-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('chartPemasukan');
            if (!ctx) return;

            const dataDaily = @json($dataset);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: dataDaily.map((_, idx) => idx + 1),
                    datasets: [{
                        label: 'Pemasukan Harian',
                        data: dataDaily,
                        backgroundColor: 'rgba(79, 93, 228, 0.5)',
                        borderColor: 'rgba(79, 93, 228, 1)',
                        borderWidth: 1,
                        borderRadius: 3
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
                                    return 'Rp ' + context.raw.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endsection