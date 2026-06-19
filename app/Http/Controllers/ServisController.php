<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servis;
use App\Models\Perangkat;
use App\Models\Teknisi;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ServisExport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\Mail;

class ServisController extends Controller
{
    public function index()
    {
        $data = Servis::join('perangkat', 'servis.perangkat_id', '=', 'perangkat.id')
            ->join('pelanggan', 'perangkat.pelanggan_id', '=', 'pelanggan.id')
            ->join('teknisi', 'servis.teknisi_id', '=', 'teknisi.id')
            ->select(
                'servis.*',
                'pelanggan.nama as nama_pelanggan',
                'perangkat.jenis',
                'perangkat.merk',
                'perangkat.tipe',
                'teknisi.nama_teknisi'
            )
            ->get();

        return view('servis.index', compact('data'));
    }

    public function tambah()
    {
        $perangkat = Perangkat::all();
        $teknisi = Teknisi::all();

        return view('servis.create', compact('perangkat', 'teknisi'));
    }

    public function simpan(Request $request)
{
    $servis = Servis::create([
        'kode_servis' => $request->kode_servis,
        'perangkat_id' => $request->perangkat_id,
        'teknisi_id' => $request->teknisi_id,
        'user_id' => 1,
        'keluhan' => $request->keluhan
    ]);

    $pelanggan = Perangkat::join('pelanggan', 'perangkat.pelanggan_id', '=', 'pelanggan.id')
    ->where('perangkat.id', $request->perangkat_id)
    ->select('pelanggan.email')
    ->first();

    Mail::to($pelanggan->email)
        ->send(new ServisMail($servis));

    return redirect('/servis');
}

    public function ubah($id)
    {
        $servis = Servis::find($id);

        $perangkat = Perangkat::all();
        $teknisi = Teknisi::all();

        return view('servis.edit', compact(
            'servis',
            'perangkat',
            'teknisi'
        ));
    }

    public function updateData(Request $request, $id)
    {
        $servis = Servis::find($id);
        $servis->kode_servis = $request->kode_servis;
        $servis->perangkat_id = $request->perangkat_id;
        $servis->teknisi_id = $request->teknisi_id;
        $servis->user_id = 1;
        $servis->keluhan = $request->keluhan;
        $servis->save();

        return redirect('/servis');
    }

    public function hapus($id)
    {
        $servis = Servis::find($id);
        $servis->delete();

        return redirect('/servis');
    }

    public function exportPdf()
    {
        $data = Servis::join('perangkat', 'servis.perangkat_id', '=', 'perangkat.id')
            ->join('pelanggan', 'perangkat.pelanggan_id', '=', 'pelanggan.id')
            ->join('teknisi', 'servis.teknisi_id', '=', 'teknisi.id')
            ->select(
                'servis.*',
                'pelanggan.nama as nama_pelanggan',
                'perangkat.jenis',
                'perangkat.merk',
                'perangkat.tipe',
                'teknisi.nama_teknisi'
            )
            ->get();
            
        $pdf = Pdf::loadView('servis.pdf', compact('data'));

        return $pdf->download('laporan-servis.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(
            new ServisExport(),
            'data-servis.xlsx'
        );
    }

    public function struk($id)
    {
        $servis = Servis::join('perangkat', 'servis.perangkat_id', '=', 'perangkat.id')
            ->join('pelanggan', 'perangkat.pelanggan_id', '=', 'pelanggan.id')
            ->join('teknisi', 'servis.teknisi_id', '=', 'teknisi.id')
            ->select(
                'servis.*',
                'pelanggan.nama as nama_pelanggan',
                'perangkat.merk',
                'perangkat.tipe',
                'teknisi.nama_teknisi'
            )
            ->where('servis.id', $id)
            ->first();

        $pdf = Pdf::loadView('servis.struk', compact('servis'));

        return $pdf->stream('struk-servis.pdf');
    }

    public function kirimEmail()
    {
        $data = Servis::join('perangkat', 'servis.perangkat_id', '=', 'perangkat.id')
            ->join('pelanggan', 'perangkat.pelanggan_id', '=', 'pelanggan.id')
            ->join('teknisi', 'servis.teknisi_id', '=', 'teknisi.id')
            ->select(
                'servis.kode_servis',
                'pelanggan.nama as nama_pelanggan',
                'perangkat.jenis',
                'perangkat.merk',
                'perangkat.tipe',
                'teknisi.nama_teknisi',
                'servis.keluhan'
            )
            ->get();

        Mail::send( 'email.servis',
            compact('data'),
            function ($message) {$message->to('pinkkiiwillyanthi@gmail.com') 
                ->subject('Laporan Data Servis');
            }
        );

        return redirect()
            ->back()
            ->with('success', 'Email berhasil dikirim');
    }
}