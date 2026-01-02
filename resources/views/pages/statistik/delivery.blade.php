@extends('layouts.app')

@section('title', 'statistik Delivery - Kantinbaraya')
@section('header-icon', 'fa-map-marker-alt')
@section('page-title', 'statistik Layanan Delivery')

@section('content')
    @include('components.month-navigation')

    <div class="main-card">
        <h3>statistik Lokasi Pelanggan Layanan Delivery</h3>
        <div class="page-subtext">
            <i class="fas fa-info-circle"></i>
            Klik chart atau baris untuk detail | Data diambil dari database (bulan {{ $month }})
        </div>

        <div class="combined-wrapper">
            <div class="table-section">
                <div class="table-container">
                    <table id="deliveryTable">
                        <thead>
                            <tr>
                                <th>Warna</th>
                                <th>Lokasi Delivery</th>
                                <th>Jumlah Pesanan</th>
                                <th>Pemasukan (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rows as $row)
                                <tr>
                                    <td><span class="legend-dot"></span></td>
                                    <td>{{ $row['lokasi'] }}</td>
                                    <td class="text-right">{{ $row['pesanan'] }}</td>
                                    <td class="text-right">{{ 'Rp ' . number_format($row['pemasukan'], 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="empty-cell">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="total-row">
                                <td colspan="2">Total</td>
                                <td class="text-right" id="totalPesanan">{{ $totalOrders }}</td>
                                <td class="text-right" id="totalPemasukan">{{ 'Rp ' . number_format($totalAmount, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="chart-section">
                <canvas id="deliveryChart" height="360"></canvas>
                <div class="chart-legend" id="chartLegend"></div>
            </div>
        </div>
    </div>

    <div class="main-card">
        <h3><i class="fas fa-chart-bar"></i> Grafik Batang - Perbandingan Lokasi Delivery</h3>
        <div class="chart-large">
            <canvas id="barChart" height="420"></canvas>
        </div>
    </div>

    <style>
        .main-card {
            background: var(--white);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 24px;
            transition: transform 0.3s;
            overflow: hidden;
        }

        .main-card:last-of-type { margin-bottom: 0; }

        .main-card:hover { transform: translateY(-4px); }

        .main-card h3 {
            margin-bottom: 16px;
            font-size: 22px;
            color: var(--secondary);
            padding-bottom: 10px;
            border-bottom: 2px solid var(--gray);
        }

        .page-subtext {
            margin-bottom: 18px;
            font-size: 14px;
            color: #666;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .combined-wrapper { display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap; }

        .table-section { flex: 1 1 520px; min-width: 0; }

        .table-container { overflow-x: auto; border-radius: 12px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05); }

        table { width: 100%; border-collapse: collapse; font-size: 15px; }

        table thead { background: linear-gradient(to right, var(--primary), var(--primary-light)); color: var(--white); }

        table th { padding: 14px 12px; text-align: left; font-weight: 600; border: none; }
        table th:first-child { border-radius: 12px 0 0 0; width: 60px; }
        table th:last-child { border-radius: 0 12px 0 0; text-align: right; }

        table td { padding: 14px 12px; border-bottom: 1px solid #eef2ff; }
        table tbody tr:hover { background: #f8faff; }

        .text-right { text-align: right; }

        table tr.total-row { font-weight: 700; background: #f0f4ff; color: var(--secondary); }
        table tr.total-row td { border-bottom: none; border-top: 2px solid var(--primary); padding-top: 14px; padding-bottom: 14px; }

        .empty-cell { text-align: center; padding: 28px; color: #777; }

        .chart-section { flex: 0 0 340px; max-width: 380px; display: flex; flex-direction: column; align-items: center; gap: 12px; margin-left: auto; margin-right: auto; }
        .chart-section canvas { max-height: 360px; }
        .chart-large { width: 100%; max-width: 980px; margin: 0 auto; height: 380px; }
        .chart-large canvas { max-height: 380px; }

        .chart-legend { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; max-width: 360px; margin: 0 auto; }
        .legend-item { display: flex; align-items: center; gap: 8px; font-size: 13px; padding: 5px 10px; background: #f8faff; border-radius: 20px; border: 1px solid #e0e7ff; }
        .legend-dot { width: 14px; height: 14px; border-radius: 50%; background: var(--primary); display: inline-block; }

        @media (max-width: 1200px) { .chart-large { height: 340px; } }
        @media (max-width: 992px) { .combined-wrapper { flex-direction: column; } .chart-section { width: 100%; max-width: 100%; } }
        @media (max-width: 768px) { .main-card { padding: 20px; } }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const labels = @json($rows->pluck('lokasi'));
            const counts = @json($rows->pluck('pesanan'));
            const amounts = @json($rows->pluck('pemasukan'));

            const hasData = labels.length && (counts.some((v) => Number(v) > 0) || amounts.some((v) => Number(v) > 0));
            const safeLabels = hasData ? labels : ['Belum ada data'];
            const safeCounts = hasData ? counts : [1];
            const safeAmounts = hasData ? amounts : [0];
            const colors = safeLabels.map((_, idx) => `hsl(${(idx * 60) % 360},70%,60%)`);

            const legendEl = document.getElementById('chartLegend');
            if (legendEl) {
                legendEl.innerHTML = safeLabels.map((label, idx) => `
                    <div class="legend-item">
                        <span class="legend-dot" style="background: ${colors[idx]};"></span>
                        ${label}
                    </div>
                `).join('');
            }

            const pieCtx = document.getElementById('deliveryChart');
            if (pieCtx) {
                new Chart(pieCtx, {
                    type: 'pie',
                    data: { labels: safeLabels, datasets: [{ data: safeCounts, backgroundColor: colors }] },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            title: { display: !hasData, text: hasData ? '' : 'Data belum tersedia' },
                        },
                    },
                });
            }

            const barCtx = document.getElementById('barChart');
            if (barCtx) {
                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: safeLabels,
                        datasets: [{
                            label: 'Pemasukan',
                            data: safeAmounts,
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
                            title: { display: !hasData, text: hasData ? '' : 'Data belum tersedia' },
                            tooltip: {
                                callbacks: {
                                    label: function(context) { return 'Rp ' + context.raw.toLocaleString('id-ID'); },
                                },
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); },
                                },
                            },
                        },
                    },
                });
            }
        });
    </script>
@endsection