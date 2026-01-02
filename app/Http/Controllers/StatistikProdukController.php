<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StatistikProdukController extends Controller
{
    public function __invoke(Request $request)
    {
        $month = (int) ($request->input('month') ?: now()->month);
        $year = (int) ($request->input('year') ?: now()->year);

        $monthName = Carbon::create($year, $month, 1)->locale('id')->translatedFormat('F');

        $transactions = Transaction::whereYear('transaction_date', $year)
            ->whereMonth('transaction_date', $month)
            ->get();

        $foods = $transactions
            ->pluck('makanan')
            ->filter(fn ($name) => $this->isValidName($name))
            ->map(fn ($name) => trim($name))
            ->groupBy(fn ($name) => $name)
            ->map(fn ($items, $name) => (object) [
                'nama_produk' => $name,
                'jumlah_dibeli' => $items->count(),
            ])
            ->sortByDesc('jumlah_dibeli')
            ->values();

        $drinks = $transactions
            ->pluck('minuman')
            ->filter(fn ($name) => $this->isValidName($name))
            ->map(fn ($name) => trim($name))
            ->groupBy(fn ($name) => $name)
            ->map(fn ($items, $name) => (object) [
                'nama_produk' => $name,
                'jumlah_dibeli' => $items->count(),
            ])
            ->sortByDesc('jumlah_dibeli')
            ->values();

        return view('pages.statistik.produk-terpopuler', [
            'month' => $month,
            'year' => $year,
            'foods' => $foods,
            'drinks' => $drinks,
            'totalFoods' => $foods->sum('jumlah_dibeli'),
            'totalDrinks' => $drinks->sum('jumlah_dibeli'),
            'monthName' => $monthName,
        ]);
    }

    private function isValidName($value): bool
    {
        if ($value === null) {
            return false;
        }

        $trimmed = trim((string) $value);

        if ($trimmed === '' || $trimmed === '-' || $trimmed === '0') {
            return false;
        }

        // Abaikan sisa formula/placeholder seperti "=F28" dari Excel
        if (str_starts_with($trimmed, '=')) {
            return false;
        }

        return true;
    }
}
