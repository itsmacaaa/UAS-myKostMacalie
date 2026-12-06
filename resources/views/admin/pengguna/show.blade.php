@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Detail Pengguna</h4>

  <div class="mb-3">
    <strong>Nama:</strong>
    <div>{{ $pengguna->name }}</div>
  </div>

  <div class="mb-3">
    <strong>Email:</strong>
    <div>{{ $pengguna->email }}</div>
  </div>

  <div class="mb-3">
    <strong>Status:</strong>
    <div>{{ $pengguna->status ?? 'aktif' }}</div>
  </div>

  <a href="{{ route('admin.pengguna.edit', $pengguna) }}" class="btn btn-warning">Edit</a>
  <a href="{{ route('admin.pengguna.index') }}" class="btn btn-secondary">Kembali</a>
@endsection