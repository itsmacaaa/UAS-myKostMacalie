@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Riwayat & Verifikasi Transaksi</h4>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Kode Transaksi</th>
        <th>Kode Booking</th>
        <th>Penyewa</th>
        <th>Metode</th>
        <th>Nominal</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($transaksi as $item)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $item->kode_transaksi }}</td>
          <td>{{ $item->pemesanan->kode_booking }}</td>
          <td>{{ $item->pemesanan->user->name }}</td>
          <td>{{ $item->metode_pembayaran }}</td>
          <td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
          <td>{{ $item->status_pembayaran }}</td>
          <td>
            <a href="{{ route('admin.transaksi.detail', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
            <form action="{{ route('admin.transaksi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data transaksi ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="8" class="text-center">Belum ada data transaksi.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
@endsection