@extends('layout.user')

@section('title', 'Konfirmasi Check-In - MACALIE')

@section('content')
<div class="card-macalie p-4 text-center">
    <span class="badge-macalie mb-2 d-inline-block">Check-In</span>
    <h3 class="fw-bold mb-2" style="color: #801b44;">Konfirmasi Check-In</h3>
    <p class="mb-4">Kode Booking: <strong>{{ $pemesanan->kode_booking }}</strong> &mdash; Status: <strong>{{ $pemesanan->status }}</strong></p>

    <form action="{{ route('user.checkin.konfirmasi', $pemesanan->id) }}" method="POST" class="text-start">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Catatan</label>
            <input type="text" name="catatan" class="form-control" value="{{ $pemesanan->catatan }}">
        </div>
        <button type="submit" class="btn btn-macalie">Konfirmasi Check-In</button>
        <a href="{{ route('user.checkin.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Kembali</a>
    </form>
</div>
@endsection