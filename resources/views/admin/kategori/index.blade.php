@extends('layout.admin')

@section('title', 'Kategori Kamar - Admin MACALIE')

@section('content')
  @include('admin._alert')

  <div class="container-fluid py-3" style="background-color: #fff8fb;">
    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 p-3 rounded" style="background-color: #fff5f9; border: 1px solid #f5dce7;">
      <div>
        <h4 class="mb-1" style="color: #f04e98; font-weight: 700;">Kategori Kamar</h4>
        <p class="mb-0 small" style="color: #7c6773;">Kelola jenis kategori kamar beserta deskripsi dan statusnya.</p>
      </div>
      <a href="{{ route('admin.kategori.create') }}" class="btn btn-sm text-white" style="background-color: #f04e98;">+ Tambah Kategori</a>
    </div>

    <!-- Tabel Kategori Kamar -->
    <div class="card shadow-sm" style="border: 1px solid #f5dce7; border-radius: 14px; background-color: #ffffff;">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered align-middle mb-0">
            <thead style="background-color: #fff5f9;">
              <tr>
                <th style="width: 60px;">No</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th style="width: 130px;">Jumlah Kamar</th>
                <th style="width: 120px;">Status</th>
                <th style="width: 210px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($kategori as $item)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $item->nama_kategori }}</td>
                  <td>{{ $item->deskripsi ?? '-' }}</td>
                  <td>{{ $item->kamar_count ?? $item->kamar->count() }}</td>
                  <td>
                    @if (($item->status ?? 'aktif') === 'aktif')
                      <span class="badge bg-success">Aktif</span>
                    @else
                      <span class="badge bg-secondary">Nonaktif</span>
                    @endif
                  </td>
                  <td>
                    <div class="d-flex flex-wrap gap-1">
                      <a href="{{ route('admin.kategori.show', $item) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                      <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                      <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center">Belum ada data kategori kamar.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection