<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perangkat;
use App\Models\Pelanggan;

class PerangkatController extends Controller
{
    public function index()
    {
        $data = Perangkat::join(
                    'pelanggan',
                    'perangkat.pelanggan_id',
                    '=',
                    'pelanggan.id'
                )
                ->select(
                    'perangkat.*',
                    'pelanggan.nama'
                )
                ->get();

        return view('perangkat.index', compact('data'));
    }

    public function tambah()
    {
        $pelanggan = Pelanggan::all();

        return view('perangkat.create', compact('pelanggan'));
    }

    public function simpan(Request $request)
    {
        Perangkat::create([
            'pelanggan_id' => $request->pelanggan_id,
            'jenis' => $request->jenis,
            'merk' => $request->merk,
            'tipe' => $request->tipe
        ]);

        return redirect('/perangkat');
    }

    public function ubah($id)
    {
        $perangkat = Perangkat::find($id);
        $pelanggan = Pelanggan::all();

        return view(
            'perangkat.edit',
            compact('perangkat', 'pelanggan')
        );
    }

    public function updateData(Request $request, $id)
    {
        $perangkat = Perangkat::find($id);
        $perangkat->pelanggan_id = $request->pelanggan_id;
        $perangkat->jenis = $request->jenis;
        $perangkat->merk = $request->merk;
        $perangkat->tipe = $request->tipe;
        $perangkat->save();

        return redirect('/perangkat');
    }

    public function hapus($id)
    {
        $perangkat = Perangkat::find($id);
        $perangkat->delete();

        return redirect('/perangkat');
    }
}