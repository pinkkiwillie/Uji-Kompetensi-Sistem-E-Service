<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Teknisi;
use App\Models\Perangkat;
use App\Models\Servis;

class DashboardController extends Controller
{
    public function index()
    {
        $pelanggan = Pelanggan::count();
        $teknisi = Teknisi::count();
        $perangkat = Perangkat::count();
        $servis = Servis::count();

        $servisTerbaru = Servis::join('perangkat', 'servis.perangkat_id', '=', 'perangkat.id')
            ->join('pelanggan', 'perangkat.pelanggan_id', '=', 'pelanggan.id')
            ->join('teknisi', 'servis.teknisi_id', '=', 'teknisi.id')
            ->select(
                'servis.kode_servis',
                'pelanggan.nama as nama_pelanggan',
                'perangkat.merk',
                'perangkat.tipe',
                'teknisi.nama_teknisi',
                'servis.keluhan'
            )
            ->latest('servis.id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'pelanggan',
            'teknisi',
            'perangkat',
            'servis',
            'servisTerbaru'
        ));
    }
}