@extends('layouts.app')

@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        <i class="fas fa-user-cog mr-2"></i>
                        Data Teknisi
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
                            <i class="fas fa-user-cog mr-1"></i>
                            Teknisi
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
                        <a href="{{ route('teknisi.tambah') }}" class="btn btn-primary btn-sm">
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
                            <a href="#" class="dropdown-item text-success">
                                <i class="fas fa-file-excel mr-1"></i>
                                Export Excel
                            </a>

                            <a href="#" class="dropdown-item text-danger">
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
                                <th>Nama Teknisi</th>
                                <th>No HP</th>
                                <th width="120">
                                    <i class="fas fa-cog"></i>
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($data as $row)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $row->nama_teknisi }}</td>
                                <td>{{ $row->no_hp }}</td>
                                <td>

                                    <a href="{{ route('teknisi.ubah',$row->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('teknisi.hapus',$row->id) }}" method="POST" style="display:inline">

                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data?')">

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