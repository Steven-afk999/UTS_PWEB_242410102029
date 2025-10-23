@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center">
  <div class="card shadow-sm" style="width: 25rem;">
    <div class="card-body text-center">
      <h4 class="fw-bold mb-3">Profil Admin</h4>
      <p><strong>Nama:</strong> {{ $username ?? 'Admin' }}</p>
      <p><strong>Email:</strong> {{ strtolower(($username ?? 'admin')) }}@adeptistore.com</p>
      <p><strong>Role:</strong> Super Admin</p>
    </div>
  </div>
</div>
@endsection
