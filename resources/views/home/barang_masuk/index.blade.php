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
                            <li class="breadcrumb-item active">Barang Masuk</li>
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
                            <h2>Tabel Barang Masuk
                                <a class="btn btn-primary" href="{{ route('barang_masuk.create') }}">+ Tambah Barang Masuk</a>
                            </h2>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Barang</th>
                                        <th>Nama Supplier</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($barangMasuk as $bm)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            {{-- Menampilkan nama barang melalui relasi, jika belum berelasi menampilkan ID --}}
                                            <td>{{ $bm->barang->nama_barang ?? $bm->id_barang }}</td>
                                            {{-- Menampilkan nama supplier melalui relasi, jika belum berelasi menampilkan ID --}}
                                            <td>{{ $bm->supplier->nama_supplier ?? $bm->id_supplier }}</td>
                                            <td>{{ $bm->jumlah }}</td>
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
