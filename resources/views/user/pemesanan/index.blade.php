@extends('layout.user')

@section('title', 'Riwayat Pemesanan - MACALIE')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color: #801b44;">Riwayat Pemesanan</h2>
        <p class="mb-0" style="color: #7c6773;">Lihat status dan detail pemesanan kamu di sini</p>
    </div>
    <a href="{{ route('user.reservasi.create') }}" class="btn btn-macalie btn-sm">+ Reservasi Baru</a>
</div>

<div class="card-macalie p-4">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Kamar</th>
                <th>Tanggal Mulai</th>
                <th>Total Harga</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pemesanan as $item)
                <tr>
                    <td><strong>{{ $item->kode_booking }}</strong></td>
                    <td>{{ $item->kamar->nama_kamar ?? $item->kamar_id }}</td>
                    <td>{{ $item->tanggal_mulai }}</td>
                    <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td><span class="badge-macalie">{{ $item->status }}</span></td>
                    <td>
                        <a href="{{ route('user.pemesanan.detail', $item->id) }}" class="btn btn-sm btn-macalie">Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection