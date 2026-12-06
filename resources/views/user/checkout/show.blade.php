@extends('layout.user')

@section('title', 'Ajukan Check-Out - MACALIE')

@section('content')
<div class="card-macalie p-4 text-center">
    <span class="badge-macalie mb-2 d-inline-block">Check-Out</span>
    <h3 class="fw-bold mb-2" style="color: #801b44;">Ajukan Check-Out</h3>
    <p class="mb-4">Kode Booking: <strong>{{ $pemesanan->kode_booking }}</strong> &mdash; Status: <strong>{{ $pemesanan->status }}</strong></p>

    <form action="{{ route('user.checkout.konfirmasi', $pemesanan->id) }}" method="POST" class="text-start">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold">Catatan</label>
            <input type="text" name="catatan" class="form-control" value="{{ $pemesanan->catatan }}">
        </div>
        <button type="submit" class="btn btn-macalie">Ajukan Check-Out</button>
        <a href="{{ route('user.checkout.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Kembali</a>
    </form>
</div>
@endsection