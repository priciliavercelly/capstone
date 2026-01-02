<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GrafikPembayaranController extends Controller
{
    public function __invoke(Request $request)
    {
        $month = (int) ($request->input('month') ?: now()->month);
        $year = (int) ($request->input('year') ?: now()->year);

        $monthly = Transaction::whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month);

        $totalPenjualan = (float) $monthly->sum('original_amount');
        $totalTransaksi = (int) $monthly->count();
        $transaksiTertinggi = (float) $monthly->max('original_amount');

        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $harian = Transaction::selectRaw('DAY(transaction_date) as day, SUM(original_amount) as total')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        $dataset = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dataset[] = (float) ($harian[$d] ?? 0);
        }

        $avgHarian = $daysInMonth > 0 ? $totalPenjualan / $daysInMonth : 0;

        return view('pages.grafik-pembayaran', [
            'month' => $month,
            'year' => $year,
            'dataset' => $dataset,
            'totalPenjualan' => $totalPenjualan,
            'avgHarian' => $avgHarian,
            'totalTransaksi' => $totalTransaksi,
            'transaksiTertinggi' => $transaksiTertinggi,
            'daysInMonth' => $daysInMonth,
        ]);
    }
}
