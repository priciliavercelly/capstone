@extends('layouts.layout-dashboard')

@section('header-icon', 'fa-chart-line')
@section('page-title', 'Dashboard')

@section('dashboard-content')
    @php
        $rupiah = fn($v) => 'Rp ' . number_format($v, 0, ',', '.');
    @endphp
    <!-- TOP CARDS -->
    <div class="top-cards">
        <x-card 
            title="Total Pemasukan"
            value="{{ $rupiah($totalIncome) }}"
            icon="fas fa-money-bill-wave"
            trend="{{ $transactionCount }} transaksi"
            trendType="up"
            color="primary"
        />
        
        <x-card 
            title="Total Delivery"
            value="{{ $rupiah($totalDelivery) }}"
            icon="fas fa-truck-fast"
            trend="{{ $deliverySummary->count ?? 0 }} pesanan"
            trendType="up"
            color="success"
        />
        
        <x-card 
            title="Produk Terjual"
            value="{{ $totalProductsSold }} Item"
            icon="fas fa-shopping-bag"
            trend="dari import"
            trendType="down"
            color="warning"
        />
        
        <!-- CLOCK CARD -->
        <div class="card clock-box">
            <div class="card-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div id="tanggal" class="tanggal-modern"></div>
            <div id="jam" class="jam-modern"></div>
            <div id="hari" class="tanggal-modern"></div>
        </div>
    </div>

    <!-- MIDDLE PANEL -->
    <div class="panel">
        <div class="combine-grid">
            <!-- Grafik Pemasukan -->
            <x-chart 
                id="chartPemasukan"
                type="line"
                title="GRAFIK PEMASUKAN HARIAN ({{ $latestDate ? \Carbon\Carbon::parse($latestDate)->format('d/m/Y') : 'Tidak ada data' }})"
                height="380px"
                clickable="true"
                route="grafik.pembayaran"
            />
            
            <!-- Tabel Transaksi -->
            <div class="table-section">
                <h3 class="table-title"><i class="fas fa-history"></i> TRANSAKSI TERAKHIR</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>WAKTU</th>
                                <th>JUMLAH</th>
                                <th>ID TRANSAKSI</th>
                                <th>METODE</th>
                            </tr>
                        </thead>
                        <tbody id="transaksiTableBody">
                            @forelse($latestTransactions as $trx)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($trx->transaction_date)->format('d/m/Y') }} {{ $trx->transaction_time }}</td>
                                    <td>{{ $rupiah($trx->original_amount) }}</td>
                                    <td>#{{ $trx->id }}</td>
                                    <td>{{ $trx->payment_type }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" style="text-align: center; padding: 50px;">Belum ada transaksi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM PANELS - TOP 3 -->
    <div class="bottom">
        <!-- Card 1: Produk Terpopuler (DIBAGI MENJADI 2 TABEL) -->
        <div class="table-card">
            <div class="table-card-header">
                <i class="fas fa-crown"></i>
                <h3>PRODUK TERPOPULER</h3>
                <span class="badge">TOP 3</span>
            </div>
            
            <!-- TABEL MAKANAN -->
            <div class="sub-table-section">
                <div class="sub-table-header">
                    <i class="fas fa-utensils"></i>
                    <h4>MAKANAN</h4>
                </div>
                <div class="sub-table-container">
                    <table class="ranking-table">
                        <thead>
                            <tr>
                                <th class="text-center">RANK</th>
                                <th class="text-center">NAMA PRODUK</th>
                                <th class="text-center">TERJUAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topFoods as $idx => $food)
                                <tr>
                                    <td class="text-center"><span class="rank-badge rank-{{ $idx+1 }}">{{ $idx+1 }}</span></td>
                                    <td class="text-center">
                                        <div class="product-info">
                                            <div class="product-name">{{ $food->nama_produk }}</div>
                                        </div>
                                    </td>
                                    <td class="text-center count">{{ $food->jumlah_dibeli }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- TABEL MINUMAN -->
            <div class="sub-table-section">
                <div class="sub-table-header">
                    <i class="fas fa-glass-whiskey"></i>
                    <h4>MINUMAN</h4>
                </div>
                <div class="sub-table-container">
                    <table class="ranking-table">
                        <thead>
                            <tr>
                                <th class="text-center">RANK</th>
                                <th class="text-center">NAMA PRODUK</th>
                                <th class="text-center">TERJUAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topDrinks as $idx => $drink)
                                <tr>
                                    <td class="text-center"><span class="rank-badge rank-{{ $idx+1 }}">{{ $idx+1 }}</span></td>
                                    <td class="text-center">
                                        <div class="product-info">
                                            <div class="product-name">{{ $drink->nama_produk }}</div>
                                        </div>
                                    </td>
                                    <td class="text-center count">{{ $drink->jumlah_dibeli }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center">Belum ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="table-footer">
                <span class="loading-text"><i class="fas fa-sync-alt"></i> Data akan diperbarui dari Excel...</span>
            </div>
        </div>

        <!-- Card 2: Metode Pembayaran -->
        <div class="table-card">
            <div class="table-card-header">
                <i class="fas fa-credit-card"></i>
                <h3>METODE PEMBAYARAN</h3>
                <span class="badge">TOP 3</span>
            </div>
            <div class="table-card-content">
                <table class="ranking-table">
                    <thead>
                        <tr>
                            <th class="text-center">RANK</th>
                            <th class="text-center">METODE</th>
                            <th class="text-center">JUMLAH</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paymentTop as $idx => $pay)
                            <tr>
                                <td class="text-center"><span class="rank-badge rank-{{ $idx+1 }}">{{ $idx+1 }}</span></td>
                                <td class="text-center">
                                    <div class="payment-info">
                                        <div class="payment-name">{{ $pay->payment_type }}</div>
                                    </div>
                                </td>
                                <td class="text-center count">{{ $rupiah($pay->amount) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center">Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="table-footer">
                    <span class="loading-text"><i class="fas fa-sync-alt"></i> Data diambil dari database</span>
                </div>
            </div>
        </div>

        <!-- Card 3: Lokasi Delivery -->
        <div class="table-card">
            <div class="table-card-header">
                <i class="fas fa-map-marker-alt"></i>
                <h3>LOKASI DELIVERY</h3>
                <span class="badge">TOP 3</span>
            </div>
            <div class="table-card-content">
                <table class="ranking-table">
                    <thead>
                        <tr>
                            <th class="text-center">RANK</th>
                            <th class="text-center">LOKASI</th>
                            <th class="text-center">PESANAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($deliverySummary && ($deliverySummary->count ?? 0) > 0)
                            <tr>
                                <td class="text-center"><span class="rank-badge rank-1">1</span></td>
                                <td class="text-center">
                                    <div class="payment-info">
                                        <div class="payment-name">N/A</div>
                                    </div>
                                </td>
                                <td class="text-center count">{{ $deliverySummary->count }}</td>
                            </tr>
                        @else
                            <tr><td colspan="3" class="text-center">Belum ada data</td></tr>
                        @endif
                    </tbody>
                </table>
                <div class="table-footer">
                    <span class="loading-text"><i class="fas fa-sync-alt"></i> Data diambil dari database</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctxDashboardChart = document.getElementById('chartPemasukan');
        if (ctxDashboardChart) {
            const dataHourly = @json($hourlyTotals);
            const labelsHourly = Array.from({ length: dataHourly.length }, (_, idx) => {
                const hour = 6 + idx; // mulai dari 06:00
                return `${hour.toString().padStart(2, '0')}:00`;
            });

            const maxValue = Math.max(...dataHourly, 0);
            const pointColors = dataHourly.map(v => v === maxValue && maxValue > 0
                ? 'rgba(255, 99, 132, 1)'
                : 'rgba(79, 93, 228, 1)'
            );

            new Chart(ctxDashboardChart, {
                type: 'line',
                data: {
                    labels: labelsHourly,
                    datasets: [{
                        label: 'Pemasukan Per Jam (Hari Ini)',
                        data: dataHourly,
                        backgroundColor: 'rgba(79, 93, 228, 0.12)',
                        borderColor: 'rgba(79, 93, 228, 1)',
                        borderWidth: 2,
                        tension: 0.25,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: pointColors,
                        pointBorderColor: pointColors,
                        fill: true,
                    }]
                },
                options: {
                    responsive: true,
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
    </script>

    <style>
        .top-cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-bottom: 35px;
        }

        .clock-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .jam-modern {
            font-size: 42px;
            font-weight: 800;
            letter-spacing: 3px;
            margin: 10px 0;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            color: var(--secondary);
        }

        .tanggal-modern {
            font-size: 18px;
            opacity: 0.95;
            font-weight: 500;
            color: var(--text-dark);
        }

        .panel {
            background: var(--white);
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .combine-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 30px;
        }

        /* STYLING TABEL SECTION */
        .table-section {
            display: flex;
            flex-direction: column;
        }

        .table-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 25px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 20px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            border-radius: var(--border-radius);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .table-title i {
            font-size: 20px;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 15px;
            border: 2px solid var(--primary);
            max-height: 400px;
            position: relative;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            background: var(--white);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 15px;
            min-width: 600px;
        }

        thead {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        th, td { 
            padding: 18px 22px; 
            text-align: center;
            vertical-align: middle;
        }

        th {
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 14px;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        th:last-child {
            border-right: none;
        }

        tbody tr { 
            border-bottom: 1px solid #eaeaea; 
            transition: var(--transition); 
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover { 
            background: linear-gradient(90deg, rgba(79, 93, 228, 0.1), rgba(76, 201, 240, 0.1));
            transform: translateX(5px); 
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
        }

        /* STYLING UNTUK 3 CARD BOTTOM */
        .bottom {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
        }

        .table-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .table-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .table-card-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            padding: 20px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            border-bottom: 3px solid rgba(255, 255, 255, 0.2);
        }

        .table-card-header i {
            font-size: 24px;
            opacity: 0.9;
        }

        .table-card-header h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            flex-grow: 1;
        }

        .table-card-header .badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .table-card-content {
            padding: 0;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        /* STYLING UNTUK SUB TABEL (MAKANAN & MINUMAN) */
        .sub-table-section {
            margin-bottom: 20px;
            border-bottom: 1px solid #eaeaea;
            padding-bottom: 20px;
        }

        .sub-table-section:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .sub-table-header {
            background: #f8f9fa;
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 2px solid #eaeaea;
        }

        .sub-table-header i {
            font-size: 18px;
            color: var(--primary);
        }

        .sub-table-header h4 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: var(--secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sub-table-container {
            padding: 0 25px;
            margin-top: 15px;
        }

        .ranking-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            min-width: 0;
        }

        .ranking-table thead {
            background: #f8f9fa;
            color: var(--text-dark);
            border-bottom: 2px solid #eaeaea;
        }

        .ranking-table th {
            padding: 15px 20px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            color: var(--secondary);
            border-right: 1px solid #eaeaea;
            background: none;
        }

        .ranking-table th:last-child {
            border-right: none;
        }

        .ranking-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #f0f0f0;
        }

        .ranking-table tbody tr:last-child td {
            border-bottom: none;
        }

        .ranking-table tbody tr:hover {
            background: #f8f9fa;
            transform: none;
            box-shadow: none;
        }

        /* CLASS UNTUK TEXT CENTER */
        .text-center {
            text-align: center !important;
        }

        .rank-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e9ecef;
            color: var(--text-dark);
            font-weight: 700;
            font-size: 12px;
            margin: 0 auto;
        }

        .rank-1 {
            background: linear-gradient(135deg, #FFD700, #FFA500);
            color: #fff;
        }

        .rank-2 {
            background: linear-gradient(135deg, #C0C0C0, #A9A9A9);
            color: #fff;
        }

        .rank-3 {
            background: linear-gradient(135deg, #CD7F32, #8B4513);
            color: #fff;
        }

        .product-info, .payment-info, .location-info {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product-name, .payment-name, .location-name {
            font-weight: 600;
            color: var(--text-dark);
        }

        .count {
            font-weight: 700;
            color: var(--secondary);
            font-size: 15px;
        }

        .table-footer {
            padding: 15px 25px;
            background: #f8f9fa;
            border-top: 1px solid #eaeaea;
            text-align: center;
            margin-top: auto;
        }

        .loading-text {
            font-size: 12px;
            color: #6c757d;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .loading-text i {
            animation: spin 2s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 1400px) {
            .top-cards { grid-template-columns: repeat(2, 1fr); }
            .combine-grid { grid-template-columns: 1fr; }
            .bottom { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 992px) {
            .bottom { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .top-cards { grid-template-columns: 1fr; }
            .bottom { grid-template-columns: 1fr; }
            .table-title {
                font-size: 16px;
                padding: 10px 15px;
            }
            th, td {
                padding: 14px 16px;
            }
            .table-card-header {
                padding: 15px 20px;
            }
            .sub-table-container {
                padding: 0 15px;
            }
            .ranking-table td {
                padding: 12px 15px;
            }
        }
    </style>

    <script>
        // Clock untuk card
        function updateWaktu() {
            const now = new Date();
            const optionsDate = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
            document.getElementById("tanggal").textContent = now.toLocaleDateString("id-ID", optionsDate);
            
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById("jam").textContent = `${hours}:${minutes}:${seconds}`;
            
            const optionsDay = { weekday: 'long' };
            document.getElementById("hari").textContent = now.toLocaleDateString("id-ID", optionsDay);
        }

        setInterval(updateWaktu, 1000);
        updateWaktu();

        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('chartPemasukan');
            if (!ctx) return;

            const dataDaily = @json($dailyTotals);

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: dataDaily.map((_, idx) => idx + 1),
                    datasets: [{
                        label: 'Pemasukan Harian',
                        data: dataDaily,
                        backgroundColor: 'rgba(79, 93, 228, 0.6)',
                        borderColor: 'rgba(79, 93, 228, 1)',
                        borderWidth: 1,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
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
        });
    </script>
@endsection