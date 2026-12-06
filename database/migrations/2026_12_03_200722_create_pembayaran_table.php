@extends('layout.admin')

@section('title', 'Data Transaksi - Admin MACALIE')

@section('content')
<div class="container-fluid py-3" style="background-color: #fff8fb;">
    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 p-3 rounded" style="background-color: #fff5f9; border: 1px solid #f5dce7;">
        <div>
            <h4 class="mb-1" style="color: #f04e98; font-weight: 700;">Riwayat & Verifikasi Transaksi</h4>
            <p class="mb-0 small" style="color: #7c6773;">Periksa bukti pembayaran dan verifikasi status transaksi sewa kamar.</p>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="card shadow-sm" style="border: 1px solid #f5dce7; border-radius: 14px; background-color: #ffffff;">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead style="background-color: #fff5f9;">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Kode Transaksi</th>
                            <th>Kode Booking</th>
                            <th>Penyewa</th>
                            <th>Metode</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kode_transaksi ?? ('TRX-' . $item->id) }}</td>
                                <td>{{ $item->pemesanan?->kode_booking ?? '-' }}</td>
                                <td>{{ $item->pemesanan?->user?->name ?? '-' }}</td>
                                <td>{{ $item->metode_pembayaran }}</td>
                                <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->status === 'Lunas' || $item->status === 'Berhasil')
                                        <span class="badge bg-success">{{ $item->status }}</span>
                                    @elseif ($item->status === 'Menunggu Konfirmasi')
                                        <span class="badge bg-warning text-dark">{{ $item->status }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $item->status }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-info text-white">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">Belum ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection