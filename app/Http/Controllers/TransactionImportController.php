<?php

namespace App\Http\Controllers;

use App\Imports\TransaksiImport;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class TransactionImportController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            Excel::import(new TransaksiImport, $validated['file']);
        } catch (\Throwable $e) {
            Log::error('Import transaksi gagal', ['error' => $e->getMessage()]);

            return back()->with('error', 'Import gagal: ' . $e->getMessage())->withInput();
        }

        return back()->with('success', 'Import transaksi berhasil.');
    }
}
