<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data dari Excel Oktober 2025
        $transactions = [
            // Tanggal 1 Oktober 2025
            ['original_amount' => 21000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '00:50:00', 'payer_name' => 'DAYUXXXX', 'payment_type' => 'BCA'],
            ['original_amount' => 20000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '01:19:00', 'payer_name' => 'MUHAXXXX', 'payment_type' => 'SEABANK'],
            ['original_amount' => 42000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '01:39:00', 'payer_name' => 'MUHAXXXX', 'payment_type' => 'BCA'],
            ['original_amount' => 8000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '01:41:00', 'payer_name' => 'BeneXXXX', 'payment_type' => 'BANK DIGITAL BCA'],
            ['original_amount' => 20000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '04:48:00', 'payer_name' => 'MUHAXXXX', 'payment_type' => 'BANK MANDIRI'],
            ['original_amount' => 18000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '04:54:00', 'payer_name' => 'DAMAXXXX', 'payment_type' => 'BCA'],
            ['original_amount' => 14000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '05:15:00', 'payer_name' => 'GHEFXXXX', 'payment_type' => 'OCBC NISP'],
            ['original_amount' => 17000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '05:24:00', 'payer_name' => 'DINNXXXX', 'payment_type' => 'BANK MANDIRI'],
            ['original_amount' => 17000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '05:38:00', 'payer_name' => 'MUHAXXXX', 'payment_type' => 'BANK MANDIRI'],
            ['original_amount' => 16000.00, 'transaction_date' => '2025-10-01', 'transaction_time' => '06:36:00', 'payer_name' => 'RIDHXXXX', 'payment_type' => 'BANK MANDIRI'],
            
            // Tanggal 2 Oktober 2025
            ['original_amount' => 19000.00, 'transaction_date' => '2025-10-02', 'transaction_time' => '00:15:00', 'payer_name' => 'KRISXXXX', 'payment_type' => 'BCA'],
            ['original_amount' => 21000.00, 'transaction_date' => '2025-10-02', 'transaction_time' => '01:09:00', 'payer_name' => 'DAYUXXXX', 'payment_type' => 'BANK MANDIRI'],
            ['original_amount' => 10000.00, 'transaction_date' => '2025-10-02', 'transaction_time' => '01:36:00', 'payer_name' => 'MUHAXXXX', 'payment_type' => 'BANK MANDIRI'],
            ['original_amount' => 7000.00, 'transaction_date' => '2025-10-02', 'transaction_time' => '01:52:00', 'payer_name' => 'RAHMXXXX', 'payment_type' => 'BCA'],
            ['original_amount' => 4000.00, 'transaction_date' => '2025-10-02', 'transaction_time' => '02:22:00', 'payer_name' => '6282XXXX', 'payment_type' => 'SHOPEEPAY'],
            ['original_amount' => 20000.00, 'transaction_date' => '2025-10-02', 'transaction_time' => '02:52:00', 'payer_name' => 'JI**XXXX', 'payment_type' => 'DANA'],
            
            // Tanggal 3 Oktober 2025
            ['original_amount' => 12000.00, 'transaction_date' => '2025-10-03', 'transaction_time' => '00:49:00', 'payer_name' => 'RAYHXXXX', 'payment_type' => 'BCA'],
            ['original_amount' => 20000.00, 'transaction_date' => '2025-10-03', 'transaction_time' => '00:53:00', 'payer_name' => 'GO**XXXX', 'payment_type' => 'DANA'],
            ['original_amount' => 15000.00, 'transaction_date' => '2025-10-03', 'transaction_time' => '00:54:00', 'payer_name' => 'Sdr XXXX', 'payment_type' => 'BNI'],
            ['original_amount' => 18000.00, 'transaction_date' => '2025-10-03', 'transaction_time' => '00:55:00', 'payer_name' => 'SALWXXXX', 'payment_type' => 'BANK MANDIRI'],
            ['original_amount' => 38000.00, 'transaction_date' => '2025-10-03', 'transaction_time' => '00:55:00', 'payer_name' => 'Sdr XXXX', 'payment_type' => 'BNI'],
            
            // Tambahkan data lainnya sesuai kebutuhan...
        ];

        // Insert data
        foreach ($transactions as $transaction) {
            Transaction::create($transaction);
        }

        $this->command->info(count($transactions) . ' transactions seeded successfully!');
    }
}