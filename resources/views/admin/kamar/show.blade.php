@extends('layout.admin')

@section('title', 'Detail Kamar')
@section('subtitle', 'Informasi lengkap data kamar')

@section('content')
  <div class="text-start">
    <div class="mb-3">
      <strong>Kategori:</strong>
      <div>{{ $kamar->kategori?->nama_kategori ?? '-' }}</div>
    </div>

    <div class="mb-3">
      <strong>Nama Kamar:</strong>
      <div>{{ $kamar->nama_kamar }}</div>
    </div>

    <div class="mb-3">
      <strong>Harga / Bulan:</strong>
      <div>Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</div>
    </div>

    <div class="mb-3">
      <strong>Stok:</strong>
      <div>{{ $kamar->stok }}</div>
    </div>

    <div class="d-flex gap-2">
      <a href="{{ route('admin.kamar.edit', $kamar) }}" class="btn-custom btn-custom-warning">
        <i class="bi bi-pencil"></i> Edit
      </a>
      <a href="{{ route('admin.kamar.index') }}" class="btn-custom btn-custom-secondary">
        Kembali
      </a>
    </div>
  </div>
@endsection