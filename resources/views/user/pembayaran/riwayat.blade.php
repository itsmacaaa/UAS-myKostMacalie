@extends('layout.user')

@section('title', 'Riwayat Pembayaran - MACALIE')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #801b44;">Riwayat Pembayaran</h2>
    <p class="mb-0" style="color: #7c6773;">Daftar transaksi pembayaran yang sudah dikirim</p>
</div>

<div class="card-macalie p-4">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Kode Transaksi</th>
                <th>Metode</th>
                <th>Jumlah Bayar</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pembayaran as $bayar)
                <tr>
                    <td><strong>{{ $bayar->kode_transaksi }}</strong></td>
                    <td>{{ $bayar->metode_pembayaran }}</td>
                    <td>Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</td>
                    <td><span class="badge-macalie">{{ $bayar->status_pembayaran }}</span></td>
                    <td>
                        <a href="{{ route('user.pembayaran.detail', $bayar->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Detail</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection