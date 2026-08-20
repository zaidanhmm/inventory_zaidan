@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Barang Keluar</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('barang_keluar.update', $barangKeluar->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="id_barang" class="form-label">Nama Barang</label>
                                <select class="form-control" name="id_barang" id="id_barang">
                                    <option value="">-- Pilih Barang --</option>
                                    @foreach ($barang as $b)
                                        <option value="{{ $b->id }}" {{ old('id_barang', $barangKeluar->id_barang) == $b->id ? 'selected' : '' }}>
                                            {{ $b->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="nama_customer" class="form-label">Nama Customer</label>
                                <input type="text" class="form-control" name="nama_customer" id="nama_customer" value="{{ old('nama_customer', $barangKeluar->nama_customer) }}" />
                            </div>
                            <div class="mb-3">
                                <label for="jumlah" class="form-label">Jumlah</label>
                                <input type="number" class="form-control" name="jumlah" id="jumlah" value="{{ old('jumlah', $barangKeluar->jumlah) }}" />
                            </div>
                            <button class="btn btn-primary" type="submit">Update</button>
                            <a class="btn btn-warning" href="{{ route('barang_keluar.index') }}">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
