@extends('layout.user')

@section('title', 'Detail Pemesanan - MACALIE')

@section('content')
<div class="card-macalie p-4">
    <h3 class="fw-bold mb-3" style="color: #801b44;">Detail Pemesanan</h3>

    <table class="table table-bordered bg-white">
        <tr>
            <th width="200">Kode Booking</th>
            <td><strong>{{ $pemesanan->kode_booking }}</strong></td>
        </tr>
        <tr>
            <th>Kamar</th>
            <td>{{ $pemesanan->kamar->nama_kamar ?? $pemesanan->kamar_id }}</td>
        </tr>
        <tr>
            <th>Tanggal Mulai</th>
            <td>{{ $pemesanan->tanggal_mulai }}</td>
        </tr>
        <tr>
            <th>Durasi</th>
            <td>{{ $pemesanan->durasi_bulan }} Bulan</td>
        </tr>
        <tr>
            <th>Total Harga</th>
            <td>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td><span class="badge-macalie">{{ $pemesanan->status }}</span></td>
        </tr>
    </table>

    <a href="{{ route('user.pembayaran.create') }}" class="btn btn-macalie">Bayar</a>
    <a href="{{ route('user.checkin.detail', $pemesanan->id) }}" class="btn btn-outline-secondary rounded-pill px-3">Check-In</a>
    <a href="{{ route('user.checkout.detail', $pemesanan->id) }}" class="btn btn-outline-secondary rounded-pill px-3">Check-Out</a>
    <a href="{{ route('user.pemesanan.index') }}" class="btn btn-light rounded-pill px-3">Kembali</a>
</div>
@endsection