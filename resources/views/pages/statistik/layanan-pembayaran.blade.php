@extends('layouts.app')

@section('title', 'statistik Layanan Pembayaran - Kantinbaraya')
@section('header-icon', 'fa-credit-card')
@section('page-title', 'statistik Layanan Pembayaran')

@section('content')
    <!-- Month Navigation -->
    @include('components.month-navigation')

    <!-- Main Card -->
    <div class="main-card">
        <h3>statistik & Grafik Pemasukan Per Layanan</h3>

        <div style="margin-bottom: 25px; font-size: 14px; color: #666; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-info-circle"></i> 
            Klik pada chart untuk detail | Data akan dimuat dari Excel: 
            <span id="currentMonthInfo" style="font-weight: bold; color: var(--primary);">Data bulan {{ $month }}/{{ $year }}</span>
        </div>

        <div class="combined-wrapper">
            <!-- Table -->
            <div class="table-section">
                <div class="table-container">
                    <table id="statistikTable">
                        <thead>
                            <tr>
                                <th>Warna</th>
                                <th>Layanan</th>
                                <th>Jumlah Transaksi</th>
                                <th>Pemasukan</th>
                                <th>Rata-rata per Transaksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $row)
                                @php $avg = $row->transaksi ? $row->pemasukan / $row->transaksi : 0; @endphp
                                <tr>
                                    <td><span class="legend-swatch"></span></td>
                                    <td>{{ $row->payment_type }}</td>
                                    <td>{{ $row->transaksi }}</td>
                                    <td>{{ 'Rp ' . number_format($row->pemasukan, 0, ',', '.') }}</td>
                                    <td>{{ 'Rp ' . number_format($avg, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" style="text-align: center; padding: 50px;">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="2">Total</td>
                                <td id="totalTransaksi">{{ $totalTransaksi }}</td>
                                <td id="totalPemasukan">{{ 'Rp ' . number_format($totalPemasukan, 0, ',', '.') }}</td>
                                <td id="rataRataTotal">{{ $totalTransaksi ? 'Rp ' . number_format($totalPemasukan / $totalTransaksi, 0, ',', '.') : 'Rp 0' }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Chart -->
            <div class="chart-section">
                <x-chart 
                    id="paymentChart"
                    type="pie"
                    title="Distribusi Pembayaran"
                    height="420px"
                />
                
                <!-- Legend -->
                <div class="chart-legend" id="chartLegend"></div>
            </div>
        </div>
    </div>

    <!-- Bar Chart Card -->
    <div class="main-card">
        <h3>Grafik Batang - statistik Layanan Pembayaran</h3>
        <x-chart 
            id="barChart"
            type="bar"
            title="Perbandingan Layanan Pembayaran"
            height="450px"
        />
    </div>

    <style>
        .main-card {
            background: var(--white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            transition: transform 0.3s;
        }

        .main-card h3 {
            margin-bottom: 25px;
            color: var(--secondary);
            font-size: 22px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--gray);
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            padding: 5px 10px;
            background: #f8faff;
            border-radius: 20px;
            border: 1px solid #e0e7ff;
        }

        .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            display: inline-block;
        }

        .chart-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
            justify-content: center;
        }

        .combined-wrapper {
            display: flex;
            gap: 30px;
        }

        .table-section {
            flex: 1;
        }

        .chart-section {
            width: 400px;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e0e7ff;
        }

        th {
            background: #f8faff;
            font-weight: 600;
        }

        .total-row {
            font-weight: bold;
            background: #f0f4ff;
        }

        .legend-swatch {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            display: inline-block;
            background: var(--primary);
        }

        @media (max-width: 1200px) {
            .combined-wrapper {
                flex-direction: column;
            }
            
            .chart-section {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .main-card {
                padding: 20px;
            }
            
            table {
                min-width: 600px;
            }
        }
    </style>

    <script>
        // Initialize charts dengan data dari server
        document.addEventListener('DOMContentLoaded', function() {
            const labels = @json($labels);
            const counts = @json($counts);
            const amounts = @json($amounts);

            // Update legend
            const legendEl = document.getElementById('chartLegend');
            if (legendEl) {
                legendEl.innerHTML = labels.map((label, idx) => `
                    <div class="legend-item">
                        <span class="legend-dot" style="background: hsl(${(idx*60)%360},70%,60%);"></span>
                        ${label}
                    </div>
                `).join('');
            }

            // Pie chart
            const pieCtx = document.getElementById('paymentChart');
            if (pieCtx) {
                new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: counts,
                            backgroundColor: labels.map((_, i) => `hsl(${(i*60)%360},70%,60%)`)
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
                                        return `${context.label}: ${context.raw.toLocaleString('id-ID')} transaksi`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Bar chart
            const barCtx = document.getElementById('barChart');
            if (barCtx) {
                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Pemasukan',
                            data: amounts,
                            backgroundColor: 'rgba(79, 93, 228, 0.6)',
                            borderColor: 'rgba(79, 93, 228, 1)',
                            borderWidth: 1,
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Rp ' + context.raw.toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });

        // Format Rupiah
        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }
    </script>
@endsection