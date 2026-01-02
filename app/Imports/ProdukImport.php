<?php

namespace App\Imports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProdukImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Produk([
            'nama_produk' => $row['nama_produk'],
            'kategori' => $row['kategori'],
            'bulan' => $row['bulan'],
            'jumlah_dibeli' => $row['jumlah_dibeli'],
        ]);
    }
}