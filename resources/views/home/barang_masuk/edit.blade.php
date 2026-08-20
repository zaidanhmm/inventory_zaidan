@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Barang Masuk</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('barang_masuk.update', $barangMasuk->id) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="id_barang" class="form-label">Nama Barang</label>
                                <select class="form-control" name="id_barang" id="id_barang" required>
                                    <option value="">Pilih Barang</option>
                                    @foreach ($barang as $b)
                                        <option value="{{ $b->id }}" {{ old('id_barang', $barangMasuk->id_barang) == $b->id ? 'selected' : '' }}>
                                            {{ $b->nama_barang }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="id_supplier" class="form-label">Nama Supplier</label>
                                <select class="form-control" name="id_supplier" id="id_supplier" required>
                                    <option value="">Pilih Supplier</option>
                                    @foreach ($supplier as $s)
                                        <option value="{{ $s->id }}" {{ old('id_supplier', $barangMasuk->id_supplier) == $s->id ? 'selected' : '' }}>
                                            {{ $s->nama_supplier }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="jumlah" class="form-label">Jumlah</label>
                                <input type="number" class="form-control" name="jumlah" id="jumlah" value="{{ old('jumlah', $barangMasuk->jumlah) }}" min="1" required />
                            </div>

                            <button class="btn btn-primary" type="submit">Update</button>
                            <a class="btn btn-warning" href="{{ route('barang_masuk.index') }}">Kembali ke Barang</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
