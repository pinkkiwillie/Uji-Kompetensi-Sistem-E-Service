@extends('layouts.app')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">

            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>
                        <i class="fas fa-laptop mr-2"></i>
                        Tambah Perangkat
                    </h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="/">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('perangkat.index') }}">
                                Perangkat
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            Tambah
                        </li>
                    </ol>
                </div>
</div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('perangkat.simpan') }}" method="POST">

                    @csrf
                    <div class="form-group">
                        <label>Pelanggan</label>
                        <select name="pelanggan_id" class="form-control" required>

                            <option value="">
                                -- Pilih Pelanggan --
                            </option>

                            @foreach($pelanggan as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->nama }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jenis</label>
                        <input type="text" name="jenis" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Merk</label>

                        <input type="text" name="merk" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Tipe</label>
                        <input type="text" name="tipe" class="form-control" required>
                    </div>

                <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i>
                        Simpan
                    </button>

                    <a href="{{ route('perangkat.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali
                    </a>
                </form>
            </div>

        </div>
    </section>
</div>







@endsection