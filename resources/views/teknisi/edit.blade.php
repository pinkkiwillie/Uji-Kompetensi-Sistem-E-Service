@extends('layouts.app')

@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Edit Teknisi</h1>
        </div>
    </section>

    <section class="content">

        <div class="card">
            <div class="card-body">
                <form action="{{ route('teknisi.update',$teknisi->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Nama Teknisi</label>
                        <input type="text" name="nama_teknisi" value="{{ $teknisi->nama_teknisi }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>No HP</label>

                        <input type="text" name="no_hp" value="{{ $teknisi->no_hp }}" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Update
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