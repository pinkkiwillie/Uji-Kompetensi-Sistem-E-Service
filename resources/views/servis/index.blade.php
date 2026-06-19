@extends('layouts.app')

@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        <i class="fas fa-tools mr-2"></i>
                        Data Servis
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item">
                            <a href="/">
                                <i class="fas fa-home mr-1"></i>
                                Dashboard
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            <i class="fas fa-tools mr-1"></i>
                            Servis
                        </li>

                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">

        <div class="card">
            <div class="card-header">

                <div class="d-flex justify-content-between">
                    <div>
                        <a href="{{ route('servis.tambah') }}" class="btn btn-primary btn-sm">

                            <i class="fas fa-plus mr-1"></i>
                            Tambah Data
                        </a>
                    </div>

                    <div class="btn-group dropleft">
                        <button type="button" class="btn btn-warning btn-sm dropdown-toggle" data-toggle="dropdown">
                            <i class="fas fa-print mr-1"></i>
                            Cetak
                        </button>

                        <!-- dropdown menu   -->
                        <div class="dropdown-menu">
                            <a href="{{ route('servis.excel') }}" class="dropdown-item text-success">
                                <i class="fas fa-file-excel mr-1"></i>
                                Export Excel
                            </a>

                            <a href="{{ route('servis.pdf') }}" class="dropdown-item text-danger">
                                <i class="fas fa-file-pdf mr-1"></i>
                                Export PDF
                            </a>

                            <a href="{{ route('servis.email') }}" class="dropdown-item text-primary">
                                <i class="fas fa-envelope mr-1"></i>
                                Kirim Email
                            </a>
                        </div>

                    </div>
                </div>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Servis</th>
                                <th>Pelanggan</th>
                                <th>Jenis</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th>Teknisi</th>
                                <th>Keluhan</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($data as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->kode_servis }}</td>
                                <td>{{ $row->nama_pelanggan }}</td>
                                <td>{{ $row->jenis }}</td>
                                <td>{{ $row->merk }}</td>
                                <td>{{ $row->tipe }}</td>
                                <td>{{ $row->nama_teknisi }}</td>
                                <td>{{ $row->keluhan }}</td>
                                <td>
                                    <a href="{{ route('servis.struk',$row->id) }}" target="_blank" class="btn btn-info btn-sm">
                                        <i class="fas fa-print"></i>
                                    </a>

                                    <a href="{{ route('servis.ubah',$row->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('servis.hapus',$row->id) }}" method="POST" style="display:inline">

                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection