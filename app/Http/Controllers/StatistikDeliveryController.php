<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class StatistikDeliveryController extends Controller
{
    public function __invoke(Request $request)
    {
        $month = (int) ($request->input('month') ?: now()->month);
        $year = (int) ($request->input('year') ?: now()->year);

        $transactions = Transaction::whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->get();

        $totalAmount = (float) $transactions->sum('original_amount');
        $totalOrders = (int) $transactions->count();

        $rows = $transactions
            ->filter(fn ($t) => $t->delivery)
            ->groupBy(fn ($t) => $t->delivery ?: 'N/A')
            ->map(function ($group, $lokasi) {
                return [
                    'lokasi' => $lokasi,
                    'pesanan' => $group->count(),
                    'pemasukan' => (float) $group->sum('original_amount'),
                ];
            })
            ->values();

        if ($rows->isEmpty()) {
            $rows = collect([[
                'lokasi' => 'N/A',
                'pesanan' => 0,
                'pemasukan' => 0.0,
            ]]);
        }

        return view('pages.statistik.delivery', [
            'month' => $month,
            'year' => $year,
            'rows' => $rows,
            'totalAmount' => $totalAmount,
            'totalOrders' => $totalOrders,
        ]);
    }
}
