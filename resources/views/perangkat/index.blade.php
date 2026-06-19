@extends('layouts.app')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        <i class="fas fa-laptop mr-2"></i>
                        Data Perangkat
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
                            <i class="fas fa-laptop mr-1"></i>
                            Perangkat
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
                        <a href="{{ route('perangkat.tambah') }}" class="btn btn-primary btn-sm">

                            <i class="fas fa-plus mr-1"></i>
                            Tambah Data
                        </a>
                    </div>

                    <div class="btn-group dropleft">
                        <button type="button" class="btn btn-warning btn-sm dropdown-toggle" data-toggle="dropdown">

                            <i class="fas fa-print mr-1"></i>
                            Cetak
                        </button>

                        <div class="dropdown-menu">
                            <a class="dropdown-item text-success" href="#">
                                <i class="fas fa-file-excel mr-1"></i>
                                Export Excel
                            </a>

                            <a class="dropdown-item text-danger" href="#">
                                <i class="fas fa-file-pdf mr-1"></i>
                                Export PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pelanggan</th>
                                <th>Jenis</th>
                                <th>Merk</th>
                                <th>Tipe</th>
                                <th width="120">
                                    <i class="fas fa-cog"></i>
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($data as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>{{ $row->jenis }}</td>
                                <td>{{ $row->merk }}</td>
                                <td>{{ $row->tipe }}</td>
                                <td>
                                    <a href="{{ route('perangkat.ubah',$row->id) }}" class="btn btn-warning btn-sm">

                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('perangkat.hapus',$row->id) }" method="POST" style="display:inline">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus data?')">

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