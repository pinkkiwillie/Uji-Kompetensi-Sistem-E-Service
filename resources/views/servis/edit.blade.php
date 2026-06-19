@extends('layouts.app')

@section('content')

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1>Edit Servis</h1>
        </div>
    </section>

    <section class="content">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('servis.update',$servis->id) }}" method="POST">

                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Kode Servis</label>
                        <input type="text" name="kode_servis" value="{{ $servis->kode_servis }}" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Perangkat</label>

                        <select name="perangkat_id" class="form-control">
                            @foreach($perangkat as $item)
                            <option
                                value="{{ $item->id }}"
                                {{ $servis->perangkat_id == $item->id ? 'selected' : '' }}>

                                {{ $item->merk }} - {{ $item->tipe }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Teknisi</label>

                        <select name="teknisi_id" class="form-control">
                            @foreach($teknisi as $item)
                            <option 
                                value="{{ $item->id }}" 
                                {{ $servis->teknisi_id == $item->id ? 'selected' : '' }}>
                                
                                {{ $item->nama_teknisi }}
                            </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keluhan</label>

                        <textarea name="keluhan" class="form-control" rows="3" required>
                            {{ $servis->keluhan }}
                        </textarea>
                    </div>

                    <button type="submit" class="btn btn-success">
                        Update
                    </button>

                    <a href="{{ route('servis.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </form>
            </div>

        </div>
    </section>
</div>

@endsection