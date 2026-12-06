@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Detail Check-Out</h4>

  <div class="mb-3">
    <strong>Kode Booking:</strong>
    <div>{{ $checkout->kode_booking }}</div>
  </div>

  <div class="mb-3">
    <strong>Penyewa:</strong>
    <div>{{ $checkout->user->name }}</div>
  </div>

  <div class="mb-3">
    <strong>Kamar:</strong>
    <div>{{ $checkout->kamar->nama_kamar }}</div>
  </div>

  <div class="mb-3">
    <strong>Tanggal Selesai:</strong>
    <div>{{ $checkout->tanggal_selesai->format('d-m-Y') }}</div>
  </div>

  <div class="mb-3">
    <strong>Status:</strong>
    <div>{{ $checkout->status }}</div>
  </div>

  <div class="mb-3">
    <strong>Waktu Check-Out:</strong>
    <div>{{ $checkout->waktu_checkout ? $checkout->waktu_checkout->format('d-m-Y H:i') : '-' }}</div>
  </div>

  <form action="{{ route('admin.checkout.konfirmasi', $checkout->id) }}" method="POST" class="mb-2">
    @csrf
    <button type="submit" class="btn btn-success">Konfirmasi Check-Out</button>
  </form>

  <form action="{{ route('admin.checkout.update', $checkout->id) }}" method="POST" class="mb-3">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select name="status" id="status" class="form-select">
        <option value="menunggu_pembayaran" {{ $checkout->status === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
        <option value="check_in" {{ $checkout->status === 'check_in' ? 'selected' : '' }}>Check-In</option>
        <option value="selesai" {{ $checkout->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('admin.checkout.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
@endsection