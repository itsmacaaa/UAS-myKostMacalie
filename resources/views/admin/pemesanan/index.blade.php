@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Daftar Pemesanan Masuk</h4>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Kode Booking</th>
        <th>Penyewa</th>
        <th>Kamar</th>
        <th>Tanggal Mulai</th>
        <th>Durasi</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($pemesanan as $item)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $item->kode_booking }}</td>
          <td>{{ $item->user->name }}</td>
          <td>{{ $item->kamar->nama_kamar }}</td>
          <td>{{ $item->tanggal_mulai->format('d-m-Y') }}</td>
          <td>{{ $item->durasi_bulan }} Bulan</td>
          <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
          <td>{{ $item->status }}</td>
          <td>
            <a href="{{ route('admin.pemesanan.detail', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
            <form action="{{ route('admin.pemesanan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data pemesanan ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="9" class="text-center">Belum ada data pemesanan.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
@endsection