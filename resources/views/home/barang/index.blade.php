@extends('layouts.master')
@section('content')
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Dashboard</h1>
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
                            @if (session('success'))
                                <div class="alert alert-info" id="success-alert">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <h2>Data Barang
                                <a class="btn btn-primary" href="{{ route('barang.create') }}">Tambah Data Barang</a>
                            </h2>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Gambar</th>
                                        <th>Nama</th>
                                        <th>Jenis</th>
                                        <th>Harga Jual</th>
                                        <th>Harga Beli</th>
                                        <th>Stok</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barang as $b)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                            @empty($b->gambar)
                                                <img src="{{ url('image/nophoto.jpg') }}" alt="" class="rounded"
                                                style="width: 100%; max-width: 100px; height: auto">
                                            @else
                                                <img src="{{ url('image') }}/{{ $b->gambar }}" alt=""
                                                class="rounded" style="width: 100%; max-width: 100px; height: auto">
                                            @endempty
                                            </td>
                                            <td>{{ $b->nama_barang }}</td>
                                            <td>{{ $b->jenis?->nama_jenis}}</td>
                                            <td>Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                                            <td>{{ $b->stok }}</td>
                                            <td>
                                                <a class="btn btn-warning"
                                                    href="{{ route('barang.edit', $b->id) }}">Edit</a>
                                                <a class="btn btn-danger" href="{{ route('barang.destroy', $b->id) }}"
                                                    onclick="return confirm('Yakin barang mau dihapus ?')">Hapus</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const alertBox = document.getElementById('success-alert');
            if (alertBox) {
                setTimeout(function () {
                    alertBox.style.transition = "opacity 0.5s ease";
                    alertBox.style.opacity = "0";

                    setTimeout(function () {
                        alertBox.remove();
                    }, 500);
                }, 5000);
            }
        });
    </script>
@endsection
