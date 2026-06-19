@extends('layouts.app')

@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Tambah Teknisi</h1>
        </div>
    </section>

    <section class="content">

        <div class="card">
            <div class="card-body">
                <form action="{{ route('teknisi.simpan') }}" method="POST">

                    @csrf
                    <div class="form-group">
                        <label>Nama Teknisi</label>

                        <input type="text" name="nama_teknisi" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>No HP</label>
                        <input type="text" name="no_hp" class="form-control" required>
                    </div>

                    <button type="submit" tclass="btn btn-success">
                        Simpan
                    </button>

                    <a href="{{ route('teknisi.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </form>
            </div>

        </div>
    </section>
</div>

@endsection