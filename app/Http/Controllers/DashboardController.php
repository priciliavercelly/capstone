<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $month = (int) ($request->input('month') ?: now()->month);
        $year = (int) ($request->input('year') ?: now()->year);

        $transactionsMonth = Transaction::whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month);

        $totalIncome = (float) $transactionsMonth->sum('original_amount');
        $totalDelivery = (float) $transactionsMonth->sum('delivery');
        $transactionCount = (int) $transactionsMonth->count();

        $daily = Transaction::selectRaw('DAY(transaction_date) as day, SUM(original_amount) as total')
            ->whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day');

        // Ambil transaksi terakhir dulu
        $latestTransactions = Transaction::orderByDesc('transaction_date')
            ->orderByDesc('transaction_time')
            ->limit(10)
            ->get();

        // Per jam untuk tanggal transaksi terakhir (bukan hari ini)
        $latestDate = $latestTransactions->first()?->transaction_date;
        $hourly = collect();
        if ($latestDate) {
            $hourly = Transaction::selectRaw('HOUR(transaction_time) as hour, SUM(original_amount) as total')
                ->whereDate('transaction_date', $latestDate)
                ->groupBy('hour')
                ->orderBy('hour')
                ->pluck('total', 'hour');
        }

        $paymentTop = Transaction::selectRaw('payment_type, COUNT(*) as count, SUM(original_amount) as amount')
            ->groupBy('payment_type')
            ->orderByDesc('amount')
            ->limit(3)
            ->get();

        $topFoods = Produk::where('kategori', 'like', '%Makanan%')
            ->orderByDesc('jumlah_dibeli')
            ->limit(3)
            ->get();

        $topDrinks = Produk::where('kategori', 'like', '%Minuman%')
            ->orderByDesc('jumlah_dibeli')
            ->limit(3)
            ->get();

        $totalProductsSold = (int) Produk::sum('jumlah_dibeli');

        // Delivery summary (tanpa lokasi detail)
        $deliverySummary = Transaction::selectRaw('COUNT(*) as count, SUM(delivery) as amount')
            ->whereNotNull('delivery')
            ->first();

        return view('pages.dashboard', [
            'month' => $month,
            'year' => $year,
            'dailyTotals' => $this->fillDays($daily, $year, $month),
            'hourlyTotals' => $this->fillHours($hourly, 6, 23),
            'latestDate' => $latestDate,
            'totalIncome' => $totalIncome,
            'totalDelivery' => $totalDelivery,
            'transactionCount' => $transactionCount,
            'latestTransactions' => $latestTransactions,
            'paymentTop' => $paymentTop,
            'topFoods' => $topFoods,
            'topDrinks' => $topDrinks,
            'totalProductsSold' => $totalProductsSold,
            'deliverySummary' => $deliverySummary,
        ]);
    }

    private function fillDays($daily, int $year, int $month): array
    {
        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $data = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $data[] = (float) ($daily[$d] ?? 0);
        }
        return $data;
    }

    private function fillHours($hourly, int $startHour, int $endHour): array
    {
        $data = [];
        for ($h = $startHour; $h <= $endHour; $h++) {
            $data[] = (float) ($hourly[$h] ?? 0);
        }
        return $data;
    }
}
