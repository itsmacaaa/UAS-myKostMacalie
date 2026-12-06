@extends('layout.admin')

@section('content')
  @include('admin._alert')

  <h4>Check-Out Penghuni</h4>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>No</th>
        <th>Kode Booking</th>
        <th>Penyewa</th>
        <th>Kamar</th>
        <th>Tanggal Selesai</th>
        <th>Status</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($checkout as $item)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $item->kode_booking }}</td>
          <td>{{ $item->user->name }}</td>
          <td>{{ $item->kamar->nama_kamar }}</td>
          <td>{{ $item->tanggal_selesai->format('d-m-Y') }}</td>
          <td>{{ $item->status }}</td>
          <td>
            <a href="{{ route('admin.checkout.detail', $item->id) }}" class="btn btn-warning btn-sm">Check-Out</a>
            <form action="{{ route('admin.checkout.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data check-out ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="text-center">Belum ada data check-out.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
@endsection