@extends('layouts.app')

@section('content')
<div class="text-center mt-5">
  <h1 class="fw-bold">Selamat Datang di AdeptiStore, {{ $username ?? 'Admin' }}!</h1>
  <p class="text-muted">Kelola produk dan pantau penjualan Anda dengan mudah.</p>
  
  <div class="row justify-content-center mt-4">
    <div class="col-md-3">
      <div class="card border-primary">
        <div class="card-body text-center">
          <h5 class="card-title">Total Produk</h5>
          <h3>4</h3>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-success">
        <div class="card-body text-center">
          <h5 class="card-title">Total Penjualan</h5>
          <h3>Rp 2.500.000</h3>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
