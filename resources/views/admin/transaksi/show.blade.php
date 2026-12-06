@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Detail Transaksi</h4>

  <div class="mb-3">
    <strong>Kode Transaksi:</strong>
    <div>{{ $transaksi->kode_transaksi }}</div>
  </div>

  <div class="mb-3">
    <strong>Kode Booking:</strong>
    <div>{{ $transaksi->pemesanan->kode_booking }}</div>
  </div>

  <div class="mb-3">
    <strong>Penyewa:</strong>
    <div>{{ $transaksi->pemesanan->user->name }}</div>
  </div>

  <div class="mb-3">
    <strong>Metode:</strong>
    <div>{{ $transaksi->metode_pembayaran }}</div>
  </div>

  <div class="mb-3">
    <strong>Nominal:</strong>
    <div>Rp {{ number_format($transaksi->jumlah_bayar, 0, ',', '.') }}</div>
  </div>

  <div class="mb-3">
    <strong>Status:</strong>
    <div>{{ $transaksi->status_pembayaran }}</div>
  </div>

  <form action="{{ route('admin.transaksi.verifikasi', $transaksi->id) }}" method="POST" class="mb-2">
    @csrf
    @method('PUT')
    <button type="submit" class="btn btn-success btn-sm">Verifikasi</button>
  </form>

  <form action="{{ route('admin.transaksi.updateStatus', $transaksi->id) }}" method="POST" class="mb-3">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="status_pembayaran" class="form-label">Status</label>
      <select name="status_pembayaran" id="status_pembayaran" class="form-select">
        <option value="menunggu" {{ $transaksi->status_pembayaran === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
        <option value="lunas" {{ $transaksi->status_pembayaran === 'lunas' ? 'selected' : '' }}>Lunas</option>
        <option value="gagal" {{ $transaksi->status_pembayaran === 'gagal' ? 'selected' : '' }}>Gagal</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
@endsection