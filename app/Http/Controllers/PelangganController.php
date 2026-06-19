<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Imports\PelangganImport;
use Maatwebsite\Excel\Facades\Excel;

class PelangganController extends Controller
{
    public function index()
    {
        $data = Pelanggan::all();

        return view('pelanggan.index', compact('data'));
    }

    public function tambah()
    {
        return view('pelanggan.create');
    }

    public function simpan(Request $request)
    {
        Pelanggan::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat
        ]);

        return redirect('/pelanggan');
    }

    public function ubah($id)
    {
        $pelanggan = Pelanggan::find($id);

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function updateData(Request $request, $id)
    {
        $pelanggan = Pelanggan::find($id);

        $pelanggan->nama = $request->nama;
        $pelanggan->no_hp = $request->no_hp;
        $pelanggan->alamat = $request->alamat;

        $pelanggan->save();

        return redirect('/pelanggan');
    }

    public function hapus($id)
    {
        $pelanggan = Pelanggan::find($id);

        $pelanggan->delete();

        return redirect('/pelanggan');
    }

    public function importExcel(Request $request)
{
    Excel::import(
        new PelangganImport,
        $request->file('file')
    );

    return redirect('/pelanggan')
        ->with('success', 'Data berhasil diimport');
}
}