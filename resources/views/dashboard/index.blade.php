@extends('layouts.app')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>
                <i class="fas fa-tachometer-alt mr-2"></i>
                Dashboard
            </h1>

        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $pelanggan }}</h3>
                            <p>Pelanggan</p>
                        </div>

                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>{{ $teknisi }}</h3>
                            <p>Teknisi</p>
                        </div>

                        <div class="icon">
                            <i class="fas fa-user-cog"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $perangkat }}</h3>
                            <p>Perangkat</p>
                        </div>

                        <div class="icon">
                            <i class="fas fa-laptop"></i>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $servis }}</h3>
                            <p>Servis</p>
                        </div>

                        <div class="icon">
                            <i class="fas fa-tools"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tools mr-2"></i>
                    Servis Terbaru
                </h3>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>Kode Servis</th>
                                <th>Pelanggan</th>
                                <th>Perangkat</th>
                                <th>Teknisi</th>
                                <th>Keluhan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($servisTerbaru as $row)
                            <tr>
                                <td>{{ $row->kode_servis }}</td>
                                <td>{{ $row->nama_pelanggan }}</td>
                                <td>
                                    {{ $row->merk }}
                                    {{ $row->tipe }}
                                </td>
                                <td>{{ $row->nama_teknisi }}</td>
                                <td>{{ $row->keluhan }}</td>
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