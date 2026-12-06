@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Detail Pemesanan</h4>

  <div class="mb-3">
    <strong>Kode Booking:</strong>
    <div>{{ $pemesanan->kode_booking }}</div>
  </div>

  <div class="mb-3">
    <strong>Penyewa:</strong>
    <div>{{ $pemesanan->user->name }}</div>
  </div>

  <div class="mb-3">
    <strong>Kamar:</strong>
    <div>{{ $pemesanan->kamar->nama_kamar }}</div>
  </div>

  <div class="mb-3">
    <strong>Tanggal Mulai:</strong>
    <div>{{ $pemesanan->tanggal_mulai->format('d-m-Y') }}</div>
  </div>

  <div class="mb-3">
    <strong>Durasi:</strong>
    <div>{{ $pemesanan->durasi_bulan }} Bulan</div>
  </div>

  <div class="mb-3">
    <strong>Tanggal Selesai:</strong>
    <div>{{ $pemesanan->tanggal_selesai->format('d-m-Y') }}</div>
  </div>

  <div class="mb-3">
    <strong>Total:</strong>
    <div>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</div>
  </div>

  <div class="mb-3">
    <strong>Status:</strong>
    <div>{{ $pemesanan->status }}</div>
  </div>

  <div class="mb-3">
    <strong>Catatan:</strong>
    <div>{{ $pemesanan->catatan }}</div>
  </div>

  <form action="{{ route('admin.pemesanan.updateStatus', $pemesanan->id) }}" method="POST" class="mb-3">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select name="status" id="status" class="form-select">
        <option value="menunggu_pembayaran" {{ $pemesanan->status === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
        <option value="check_in" {{ $pemesanan->status === 'check_in' ? 'selected' : '' }}>Check-In</option>
        <option value="selesai" {{ $pemesanan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
        <option value="dibatalkan" {{ $pemesanan->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('admin.pemesanan.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
@endsection