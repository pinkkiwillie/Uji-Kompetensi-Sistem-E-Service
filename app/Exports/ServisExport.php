<?php

namespace App\Exports;

use App\Models\Servis;
use Maatwebsite\Excel\Concerns\FromCollection;

class ServisExport implements FromCollection
{
    public function collection()
    {
        return Servis::join('perangkat', 'servis.perangkat_id', '=', 'perangkat.id')
            ->join('pelanggan', 'perangkat.pelanggan_id', '=', 'pelanggan.id')
            ->join('teknisi', 'servis.teknisi_id', '=', 'teknisi.id')
            ->select(
                'servis.kode_servis',
                'pelanggan.nama as pelanggan',
                'perangkat.jenis',
                'perangkat.merk',
                'perangkat.tipe',
                'teknisi.nama_teknisi',
                'servis.keluhan'
            )
            ->get();
    }
}