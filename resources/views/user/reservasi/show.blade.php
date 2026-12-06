@extends('layout.user')

@section('title', 'Detail Reservasi - MACALIE')

@section('content')
<div class="card-macalie p-4">
    <h3 class="fw-bold mb-3" style="color: #801b44;">Detail Reservasi</h3>

    <table class="table table-bordered bg-white">
        <tr>
            <th width="200">Kode Booking</th>
            <td><strong>{{ $reservasi->kode_booking }}</strong></td>
        </tr>
        <tr>
            <th>Kamar</th>
            <td>{{ $reservasi->kamar->nama_kamar ?? $reservasi->kamar_id }}</td>
        </tr>
        <tr>
            <th>Tanggal Mulai</th>
            <td>{{ $reservasi->tanggal_mulai }}</td>
        </tr>
        <tr>
            <th>Durasi</th>
            <td>{{ $reservasi->durasi_bulan }} Bulan</td>
        </tr>
        <tr>
            <th>Total Harga</th>
            <td><strong>Rp {{ number_format($reservasi->total_harga, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><span class="badge-macalie">{{ $reservasi->status }}</span></td>
        </tr>
        <tr>
            <th>Catatan</th>
            <td>{{ $reservasi->catatan }}</td>
        </tr>
    </table>

    <a href="{{ route('user.pembayaran.create') }}" class="btn btn-macalie">Bayar Sekarang &rarr;</a>
    <a href="{{ route('user.pemesanan.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Riwayat Pemesanan</a>
</div>
@endsection