@extends('layout.admin')

@section('title', 'Edit Kategori Kamar - Admin MACALIE')

@section('content')
  @include('admin._alert')

  <div class="container-fluid py-3" style="background-color: #fff8fb;">
    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 p-3 rounded" style="background-color: #fff5f9; border: 1px solid #f5dce7;">
      <div>
        <h4 class="mb-1" style="color: #f04e98; font-weight: 700;">Edit Kategori Kamar</h4>
        <p class="mb-0 small" style="color: #7c6773;">Perbarui informasi dan status kategori kamar yang dipilih.</p>
      </div>
      <a href="{{ route('admin.kategori.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>

    <!-- Form Edit Kategori -->
    <div class="card shadow-sm" style="border: 1px solid #f5dce7; border-radius: 14px; background-color: #ffffff;">
      <div class="card-body text-start">
        <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="nama_kategori" class="form-label fw-semibold">Nama Kategori</label>
            <input
              type="text"
              name="nama_kategori"
              id="nama_kategori"
              value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
              class="form-control @error('nama_kategori') is-invalid @enderror"
            >
            @error('nama_kategori')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
            <textarea
              name="deskripsi"
              id="deskripsi"
              rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror"
            >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            @error('deskripsi')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="status" class="form-label fw-semibold">Status</label>
            <select
              name="status"
              id="status"
              class="form-select @error('status') is-invalid @enderror"
            >
              <option value="aktif" {{ old('status', $kategori->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
              <option value="nonaktif" {{ old('status', $kategori->status ?? 'aktif') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            @error('status')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-sm text-white" style="background-color: #f04e98;">Perbarui</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-sm btn-outline-secondary">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection