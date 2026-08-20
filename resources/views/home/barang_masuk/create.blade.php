@extends('layouts.master')
@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Tambah Barang Masuk</h1>
                </div>
            </div>
        </div>
    </div>
    <section class="content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('barang_masuk.store') }}" method="POST">
                            @csrf

                            {{-- Dropdown Nama Barang --}}
                            <div class="mb-3">
                                <label for="id_barang" class="form-label">Nama Barang</label>
                                <select class="form-control" name="id_barang" id="id_barang" required>
                                    <option value="">Pilih Barang</option>
                                    @foreach ($barang as $b)
                                        <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Dropdown Nama Supplier --}}
                            <div class="mb-3">
                                <label for="id_supplier" class="form-label">Nama Supplier</label>
                                <select class="form-control" name="id_supplier" id="id_supplier" required>
                                    <option value="">Pilih Supplier</option>
                                    @foreach ($supplier as $s)
                                        <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Input Jumlah --}}
                            <div class="mb-3">
                                <label for="jumlah" class="form-label">Jumlah</label>
                                <input type="number" class="form-control" name="jumlah" id="jumlah" min="1" required />
                            </div>

                            {{-- Tombol Action --}}
                            <button class="btn btn-primary" type="submit">Simpan</button>
                            <a class="btn btn-warning" href="{{ route('barang_masuk.index') }}">Kembali ke Barang</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
