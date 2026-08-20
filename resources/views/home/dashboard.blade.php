@extends('layouts.master')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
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

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $total_barang }}</h3>
                <p>Jumlah Barang</p>
              </div>
              <div class="icon">
                <i class="fas fa-box"></i>
              </div>
              <a href="/barang" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>{{ $total_barang_keluar }}</h3>
                <p>Total Barang Keluar</p>
              </div>
              <div class="icon">
                <i class="fas fa-arrow-circle-down"></i>
              </div>
              <a href="/barang_keluar" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $total_barang_masuk }}</h3>
                <p>Total Barang Masuk</p>
              </div>
              <div class="icon">
                <i class="fas fa-arrow-circle-up"></i>
              </div>
              <a href="/barang_masuk" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>{{ $total_supplier }}</h3>
                <p>Total Supplier</p>
              </div>
              <div class="icon">
                <i class="fas fa-truck"></i>
              </div>
              <a href="/supplier" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>

        <!-- History Barang Masuk Table -->
        <div class="row mt-3">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header border-0">
                <h3 class="card-title fw-bold">History Terakhir dari Table <b>Barang Masuk</b></h3>
              </div>
              <div class="card-body table-responsive p-0">
                <table class="table table-striped table-valign-middle">
                  <thead>
                    <tr>
                      <th>Nama Barang</th>
                      <th>Nama Supplier</th>
                      <th>Jumlah</th>
                      <th>Tanggal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($history_barang_masuk as $masuk)
                      <tr>
                        <td>{{ $masuk->barang->nama_barang ?? $masuk->nama_barang ?? '-' }}</td>
                        <td>{{ $masuk->supplier->nama_supplier ?? $masuk->nama_supplier ?? '-' }}</td>
                        <td>{{ $masuk->jumlah }}</td>
                        <td>{{ \Carbon\Carbon::parse($masuk->created_at)->format('d-m-Y H:i') }}</td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data barang masuk</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- History Barang Keluar Table -->
        <div class="row mt-3">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header border-0">
                <h3 class="card-title fw-bold">History Terakhir dari Table <b>Barang Keluar</b></h3>
              </div>
              <div class="card-body table-responsive p-0">
                <table class="table table-striped table-valign-middle">
                  <thead>
                    <tr>
                      <th>Nama Barang</th>
                      <th>Nama Customer</th>
                      <th>Jumlah</th>
                      <th>Tanggal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($history_barang_keluar as $keluar)
                      <tr>
                        <td>{{ $keluar->barang->nama_barang ?? $keluar->nama_barang ?? '-' }}</td>
                        <td>{{ $keluar->nama_customer ?? '-' }}</td>
                        <td>{{ $keluar->jumlah }}</td>
                        <td>{{ \Carbon\Carbon::parse($keluar->created_at)->format('d-m-Y H:i') }}</td>
                      </tr>
                    @empty
                      <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data barang keluar</td>
                      </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>
</div>
@endsection
