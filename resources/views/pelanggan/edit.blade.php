@extends('layouts.app')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1>Edit Pelanggan</h1>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('pelanggan.update',$pelanggan->id) }}" method="POST">

                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" value="{{ $pelanggan->nama }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="no_hp" value="{{ $pelanggan->no_hp }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>

                        <textarea name="alamat" class="form-control" rows="3" required>{{ $pelanggan->alamat }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Update
                    </button>

                    <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection