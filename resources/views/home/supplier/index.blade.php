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
                            <h2>Tabel Supplier
                                <a class="btn btn-primary" href="{{ route('supplier.create') }}">Tambah Supplier</a>
                            </h2>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Supplier</th>
                                        <th>Alamat</th>
                                        <th>No Telp</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($supplier as $s)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $s->nama_supplier }}</td>
                                            <td>{{ $s->alamat }}</td>
                                            <td>{{ $s->no_telp }}</td>
                                            <td>
                                                <a class="btn btn-warning" href="{{ route('supplier.edit', $s->id) }}">Edit
                                                </a>
                                                <a class="btn btn-danger"
                                                    onclick="return confirm('Yakin mau hapus data ini ?')"
                                                    href="{{ route('supplier.destroy', $s->id) }}">Hapus</a>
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
