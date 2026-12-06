@extends('layout.admin')

@section('title', 'Detail Kategori Kamar - Admin MACALIE')

@section('content')
  @include('admin._alert')

  <div class="container-fluid py-3" style="background-color: #fff8fb;">
    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 p-3 rounded" style="background-color: #fff5f9; border: 1px solid #f5dce7;">
      <div>
        <h4 class="mb-1" style="color: #f04e98; font-weight: 700;">Detail Kategori Kamar</h4>
        <p class="mb-0 small" style="color: #7c6773;">Informasi lengkap kategori dan daftar kamar terkait.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-sm btn-outline-warning">Edit</a>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
      </div>
    </div>

    <!-- Detail Kategori -->
    <div class="card shadow-sm mb-4" style="border: 1px solid #f5dce7; border-radius: 14px; background-color: #ffffff;">
      <div class="card-body text-start">
        <div class="mb-3">
          <strong>Nama Kategori:</strong>
          <div>{{ $kategori->nama_kategori }}</div>
        </div>

        <div class="mb-3">
          <strong>Deskripsi:</strong>
          <div>{{ $kategori->deskripsi ?? '-' }}</div>
        </div>

        <div class="mb-0">
          <strong>Status:</strong>
          <div class="mt-1">
            @if (($kategori->status ?? 'aktif') === 'aktif')
              <span class="badge bg-success">Aktif</span>
            @else
              <span class="badge bg-secondary">Nonaktif</span>
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- Daftar Kamar dalam Kategori Ini -->
    <div class="card shadow-sm" style="border: 1px solid #f5dce7; border-radius: 14px; background-color: #ffffff;">
      <div class="card-body text-start">
        <h6 class="mb-3 fw-bold" style="color: #f04e98;">Daftar Kamar ({{ $kategori->kamar->count() }})</h6>

        <div class="table-responsive">
          <table class="table table-bordered align-middle mb-0">
            <thead style="background-color: #fff5f9;">
              <tr>
                <th style="width: 60px;">No</th>
                <th>Nama Kamar</th>
                <th>Harga / Bulan</th>
                <th>Stok</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($kategori->kamar as $room)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $room->nama_kamar }}</td>
                  <td>Rp {{ number_format($room->harga_bulanan, 0, ',', '.') }}</td>
                  <td>{{ $room->stok }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center">Belum ada kamar pada kategori ini.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection