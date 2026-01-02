@extends('layouts.app')

@section('title', 'statistik Produk Terpopuler - Kantinbaraya')
@section('header-icon', 'fa-hamburger')
@section('page-title', 'statistik Produk Terpopuler')

@section('content')
    @include('components.month-navigation')

    <div class="main-card">
        <h3>Produk Makanan & Minuman Terpopuler</h3>
        <div class="page-subtext">
            <i class="fas fa-info-circle"></i>
            Klik chart atau baris untuk detail | Data diambil dari database (bulan {{ $monthName }} {{ $year }})
        </div>

        <div class="category-section">
            <div class="category-header">
                <i class="fas fa-utensils"></i>
                <div>
                    <h4>Makanan ({{ $monthName }} {{ $year }})</h4>
                    <p>Urut berdasarkan jumlah dibeli</p>
                </div>
            </div>

            <div class="category-content">
                <div class="table-section">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Produk</th>
                                    <th>Jumlah Dibeli</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($foods as $index => $food)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $food->nama_produk }}</td>
                                        <td class="text-right">{{ number_format($food->jumlah_dibeli, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="empty-cell">Belum ada data</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="total-row">
                                    <td colspan="2">Total</td>
                                    <td class="text-right">{{ number_format($totalFoods, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="chart-section">
                    <canvas id="makananChart" height="320"></canvas>
                </div>
            </div>
        </div>

        <div class="category-section">
            <div class="category-header">
                <i class="fas fa-coffee"></i>
                <div>
                    <h4>Minuman ({{ $monthName }} {{ $year }})</h4>
                    <p>Urut berdasarkan jumlah dibeli</p>
                </div>
            </div>

            <div class="category-content">
                <div class="table-section">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nama Produk</th>
                                    <th>Jumlah Dibeli</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($drinks as $index => $drink)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $drink->nama_produk }}</td>
                                        <td class="text-right">{{ number_format($drink->jumlah_dibeli, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="empty-cell">Belum ada data</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="total-row">
                                    <td colspan="2">Total</td>
                                    <td class="text-right">{{ number_format($totalDrinks, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="chart-section">
                    <canvas id="minumanChart" height="320"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="main-card">
        <h3><i class="fas fa-chart-bar"></i> Grafik Perbandingan Produk</h3>
        <div class="chart-large">
            <canvas id="barChart" height="420"></canvas>
        </div>
    </div>

    <div class="main-card info-card">
        <h4><i class="fas fa-chart-pie"></i> Informasi statistik</h4>
        <p>
            Grafik menampilkan distribusi penjualan produk makanan dan minuman di bulan {{ $monthName }} {{ $year }}.
            Ubah bulan pada navigasi di atas untuk melihat perbandingan periode lain.
        </p>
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

        .main-card:hover {
            transform: translateY(-5px);
        }

        .main-card h3 {
            margin-bottom: 20px;
            font-size: 22px;
            color: var(--secondary);
            padding-bottom: 12px;
            border-bottom: 2px solid var(--gray);
        }

        .main-card h4 {
            color: var(--secondary);
            margin-bottom: 10px;
        }

        .info-card {
            background: #f8faff;
        }

        .page-subtext {
            margin-bottom: 20px;
            font-size: 14px;
            color: #666;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .category-section {
            margin-bottom: 30px;
        }

        .category-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            padding: 14px 18px;
            background: #f8faff;
            border-radius: 12px;
            border-left: 5px solid var(--primary);
        }

        .category-header h4 {
            margin: 0;
            font-size: 20px;
            color: var(--secondary);
            font-weight: 700;
        }

        .category-header p {
            margin: 2px 0 0;
            color: #666;
            font-size: 13px;
        }

        .category-header i {
            font-size: 22px;
            color: var(--primary);
        }

        .category-content {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        .table-section {
            flex: 1;
            min-width: 0;
            overflow: hidden;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            min-width: 320px;
        }

        table thead {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: var(--white);
        }

        table th {
            padding: 14px 12px;
            text-align: left;
            font-weight: 600;
            border: none;
        }

        table th:first-child { border-radius: 12px 0 0 0; width: 50px; }
        table th:last-child { border-radius: 0 12px 0 0; text-align: right; }

        table td {
            padding: 14px 12px;
            border-bottom: 1px solid #eef2ff;
        }

        table tbody tr:hover { background: #f8faff; }

        table td:first-child { width: 50px; }
        table td:nth-child(2) { text-align: left; font-weight: 500; }
        table td:nth-child(3) { text-align: right; font-weight: 600; }

        .text-right { text-align: right; }

        table tr.total-row {
            font-weight: 700;
            background: #f0f4ff;
            color: var(--secondary);
        }

        table tr.total-row td {
            border-bottom: none;
            border-top: 2px solid var(--primary);
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .empty-cell {
            text-align: center;
            padding: 28px;
            color: #777;
        }

        .chart-section {
            width: 320px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .chart-large {
            width: 100%;
            height: 420px;
        }

        @media (max-width: 1200px) {
            .category-content { flex-direction: column; }
            .chart-section { width: 100%; }
            .chart-large { height: 360px; }
        }

        @media (max-width: 768px) {
            .main-card { padding: 20px; }
            .chart-section { height: 300px; }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const foodLabels = @json($foods->pluck('nama_produk'));
            const foodCounts = @json($foods->pluck('jumlah_dibeli'));
            const drinkLabels = @json($drinks->pluck('nama_produk'));
            const drinkCounts = @json($drinks->pluck('jumlah_dibeli'));
            const monthLabel = '{{ $monthName }} {{ $year }}';

            const palette = (index) => `hsl(${(index * 60) % 360},70%,60%)`;

            function buildPie(id, labels, data, title) {
                const ctx = document.getElementById(id);
                if (!ctx) return;

                const hasData = labels.length && data.some((value) => Number(value) > 0);
                const finalLabels = hasData ? labels : ['Belum ada data'];
                const finalData = hasData ? data : [1];
                const colors = finalLabels.map((_, idx) => palette(idx));

                new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: finalLabels,
                        datasets: [{ data: finalData, backgroundColor: colors }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            title: {
                                display: !hasData,
                                text: hasData ? title : 'Data belum tersedia',
                            },
                        },
                    },
                });
            }

            function buildBar(id, labels, data) {
                const ctx = document.getElementById(id);
                if (!ctx) return;

                const hasData = labels.length && data.some((value) => Number(value) > 0);
                const finalLabels = hasData ? labels : ['Belum ada data'];
                const finalData = hasData ? data : [0];

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: finalLabels,
                        datasets: [{
                            label: 'Jumlah Dibeli',
                            data: finalData,
                            backgroundColor: 'rgba(79, 93, 228, 0.6)',
                            borderColor: 'rgba(79, 93, 228, 1)',
                            borderWidth: 1,
                            borderRadius: 6,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            title: {
                                display: !hasData,
                                text: hasData ? '' : 'Data belum tersedia',
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return value.toLocaleString('id-ID');
                                    },
                                },
                            },
                        },
                    },
                });
            }

            buildPie('makananChart', foodLabels, foodCounts, 'Makanan ' + monthLabel);
            buildPie('minumanChart', drinkLabels, drinkCounts, 'Minuman ' + monthLabel);
            buildBar('barChart', [...foodLabels, ...drinkLabels], [...foodCounts, ...drinkCounts]);
        });
    </script>
@endsection