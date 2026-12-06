@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Dashboard Admin</h4>

  <table class="table table-bordered mb-4">
    <thead>
      <tr>
        <th>Kategori Kamar</th>
        <th>Kamar</th>
        <th>Pengguna</th>
        <th>Pemesanan</th>
        <th>Transaksi</th>
        <th>Check-In</th>
        <th>Check-Out</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>{{ $totalKategori }}</td>
        <td>{{ $totalKamar }}</td>
        <td>{{ $totalPengguna }}</td>
        <td>{{ $totalPemesanan }}</td>
        <td>{{ $totalTransaksi }}</td>
        <td>{{ $totalCheckIn }}</td>
        <td>{{ $totalCheckOut }}</td>
      </tr>
    </tbody>
  </table>

  <h5>Pemesanan Terbaru</h5>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Kode Booking</th>
        <th>Penyewa</th>
        <th>Kamar</th>
        <th>Tanggal Mulai</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($pemesananTerbaru as $item)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $item->kode_booking }}</td>
          <td>{{ $item->user->name }}</td>
          <td>{{ $item->kamar->nama_kamar }}</td>
          <td>{{ $item->tanggal_mulai->format('d-m-Y') }}</td>
          <td>{{ $item->status }}</td>
          <td>
            <a href="{{ route('admin.pemesanan.detail', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center">Belum ada data pemesanan.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
@endsection