<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class StatistikPembayaranController extends Controller
{
    public function __invoke(Request $request)
    {
        $month = (int) ($request->input('month') ?: now()->month);
        $year = (int) ($request->input('year') ?: now()->year);

        $data = Transaction::selectRaw('payment_type, COUNT(*) as transaksi, SUM(original_amount) as pemasukan')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->groupBy('payment_type')
            ->orderByDesc('pemasukan')
            ->get();

        $totalTransaksi = $data->sum('transaksi');
        $totalPemasukan = $data->sum('pemasukan');

        // Pie / bar datasets
        $labels = $data->pluck('payment_type');
        $counts = $data->pluck('transaksi');
        $amounts = $data->pluck('pemasukan')->map(fn($v) => (float) $v);

        return view('pages.statistik.layanan-pembayaran', [
            'month' => $month,
            'year' => $year,
            'rows' => $data,
            'totalTransaksi' => $totalTransaksi,
            'totalPemasukan' => $totalPemasukan,
            'labels' => $labels,
            'counts' => $counts,
            'amounts' => $amounts,
        ]);
    }
}
