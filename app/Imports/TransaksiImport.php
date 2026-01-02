<?php

namespace App\Imports;

use App\Models\Transaction;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TransaksiImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Lewati baris kosong
        if ((empty($row['original_amount']) || $row['original_amount'] === null) && empty($row['payer_name'])) {
            return null;
        }

        $dateString = $row['transaction_date'] ?? null; // contoh: 01/10/2025
        $timeString = $row['transaction_time'] ?? null; // contoh: 00:50 WIB

        $date = $dateString
            ? Carbon::createFromFormat('d/m/Y', trim($dateString))->toDateString()
            : null;

        if ($timeString) {
            $cleanTime = str_replace(' WIB', '', trim($timeString));
            // Jika format H:i, lengkapi menjadi H:i:s
            if (strlen($cleanTime) === 5) {
                $cleanTime .= ':00';
            }
            $time = Carbon::createFromFormat('H:i:s', $cleanTime)->format('H:i:s');
        } else {
            $time = null;
        }

        return new Transaction([
            'original_amount' => $this->parseAmount($row['original_amount'] ?? 0),
            'transaction_date' => $date,
            'transaction_time' => $time,
            'payer_name' => $row['payer_name'] ?? '',
            'payment_type' => $row['payment_type'] ?? '',
            'makanan' => $this->cleanText($row['makanan'] ?? null),
            'minuman' => $this->cleanText($row['minuman'] ?? null),
            'delivery' => $this->cleanText($row['delivery'] ?? null),
        ]);
    }

    /**
     * Normalize angka dari kolom Excel (hilangkan koma/pemisah ribuan).
     */
    private function parseAmount($value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        $number = str_replace(["\xC2\xA0", ' '], '', (string) $value); // hilangkan spasi & nbsp

        // Jika tidak ada titik tetapi ada koma, asumsi koma adalah desimal
        if (!str_contains($number, '.') && str_contains($number, ',')) {
            $number = str_replace('.', '', $number); // buang pemisah ribuan
            $number = str_replace(',', '.', $number); // jadikan koma sebagai desimal
        } else {
            // Buang koma sebagai pemisah ribuan, biarkan titik sebagai desimal
            $number = str_replace(',', '', $number);
        }

        return is_numeric($number) ? (float) $number : null;
    }

    private function cleanText($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $trimmed = trim((string) $value);
        if ($trimmed === '' || $trimmed === '-') {
            return null;
        }

        return $trimmed;
    }
}
