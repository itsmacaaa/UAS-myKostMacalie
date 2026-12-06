@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Detail Check-In</h4>

  <div class="mb-3">
    <strong>Kode Booking:</strong>
    <div>{{ $checkin->kode_booking }}</div>
  </div>

  <div class="mb-3">
    <strong>Penyewa:</strong>
    <div>{{ $checkin->user->name }}</div>
  </div>

  <div class="mb-3">
    <strong>Kamar:</strong>
    <div>{{ $checkin->kamar->nama_kamar }}</div>
  </div>

  <div class="mb-3">
    <strong>Tanggal Mulai:</strong>
    <div>{{ $checkin->tanggal_mulai->format('d-m-Y') }}</div>
  </div>

  <div class="mb-3">
    <strong>Status:</strong>
    <div>{{ $checkin->status }}</div>
  </div>

  <div class="mb-3">
    <strong>Waktu Check-In:</strong>
    <div>{{ $checkin->waktu_checkin ? $checkin->waktu_checkin->format('d-m-Y H:i') : '-' }}</div>
  </div>

  <form action="{{ route('admin.checkin.konfirmasi', $checkin->id) }}" method="POST" class="mb-2">
    @csrf
    <button type="submit" class="btn btn-success">Konfirmasi Check-In</button>
  </form>

  <form action="{{ route('admin.checkin.update', $checkin->id) }}" method="POST" class="mb-3">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="status" class="form-label">Status</label>
      <select name="status" id="status" class="form-select">
        <option value="menunggu_pembayaran" {{ $checkin->status === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
        <option value="check_in" {{ $checkin->status === 'check_in' ? 'selected' : '' }}>Check-In</option>
        <option value="selesai" {{ $checkin->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
      </select>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('admin.checkin.index') }}" class="btn btn-secondary">Kembali</a>
  </form>
@endsection