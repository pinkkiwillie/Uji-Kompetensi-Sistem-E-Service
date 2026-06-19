<?php

namespace App\Imports;

use App\Models\Pelanggan;
use Maatwebsite\Excel\Concerns\ToModel;

class PelangganImport implements ToModel
{
    public function model(array $row)
    {
        return new Pelanggan([
            'nama'   => $row[0],
            'no_hp'  => $row[1],
            'alamat' => $row[2],
        ]);
    }
}