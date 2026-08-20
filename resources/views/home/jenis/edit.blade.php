@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Data jenis</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard v1</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Data Jenis</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('jenis.update', $jenis->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="" class="form-label">Nama Jenis</label>
                                <input type="text" class="form-control" name="nama_jenis" id=""
                                    aria-describedby="helpId" placeholder="" value="{{ $jenis->nama_jenis }}" />
                            </div>

                            @error('nama_jenis')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror

                            <button class="btn btn-primary" type="submit">Simpan</button>
                            <a class="btn btn-warning" href="{{ route('jenis.index') }}">Kembali ke Halaman jenis</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
