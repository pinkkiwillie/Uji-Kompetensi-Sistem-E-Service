<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teknisi;

class TeknisiController extends Controller
{
    public function index()
    {
        $data = Teknisi::all();

        return view('teknisi.index', compact('data'));
    }

    public function tambah()
    {
        return view('teknisi.create');
    }

    public function simpan(Request $request)
    {
        Teknisi::create([
            'nama_teknisi' => $request->nama_teknisi,
            'no_hp' => $request->no_hp
        ]);

        return redirect('/teknisi');
    }

    public function ubah($id)
    {
        $teknisi = Teknisi::find($id);

        return view('teknisi.edit', compact('teknisi'));
    }

    public function updateData(Request $request, $id)
    {
        $teknisi = Teknisi::find($id);
        $teknisi->nama_teknisi = $request->nama_teknisi;
        $teknisi->no_hp = $request->no_hp;
        $teknisi->save();

        return redirect('/teknisi');
    }

    public function hapus($id)
    {
        $teknisi = Teknisi::find($id);
        $teknisi->delete();

        return redirect('/teknisi');
    }
}
