@extends('layouts.app')

@section('content')
<h3 class="fw-bold mb-3">Manajemen Produk AdeptiStore</h3>
<table class="table table-bordered table-hover align-middle">
  <thead class="table-primary">
    <tr>
      <th>ID</th>
      <th>Nama Produk</th>
      <th>Harga</th>
      <th>Stok</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($produk as $p)
    <tr>
      <td>{{ $p['id'] }}</td>
      <td>{{ $p['nama'] }}</td>
      <td>Rp {{ number_format($p['harga'], 0, ',', '.') }}</td>
      <td>{{ $p['stok'] }}</td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
