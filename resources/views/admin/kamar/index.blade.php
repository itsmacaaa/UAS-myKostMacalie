@extends('layout.admin')

@section('title', 'Data Kamar - Admin MACALIE')

@section('content')
    @include('admin._alert')

<div class="container-fluid py-3" style="background-color: #fff8fb;">
    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 p-3 rounded" style="background-color: #fff5f9; border: 1px solid #f5dce7;">
        <div>
            <h4 class="mb-1" style="color: #f04e98; font-weight: 700;">Data Kamar</h4>
            <p class="mb-0 small" style="color: #7c6773;">Kelola daftar kamar, kategori, harga sewa, dan ketersediaan kamar kost.</p>
        </div>
        <a href="{{ route('admin.kamar.create') }}" class="btn btn-sm text-white" style="background-color: #f04e98;">+ Tambah Kamar</a>
    </div>

    <!-- Tabel Data Kamar -->
    <div class="card shadow-sm" style="border: 1px solid #f5dce7; border-radius: 14px; background-color: #ffffff;">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead style="background-color: #fff5f9;">
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Foto</th>
                            <th>Nama Kamar</th>
                            <th>Kategori</th>
                            <th>Harga / Bulan</th>
                            <th>Status</th>
                            <th style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kamar as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_kamar }}" width="60" class="rounded">
                                    @else
                                        <span>-</span>
                                    @endif
                                </td>
                                <td>{{ $item->nama_kamar }}</td>
                                <td>{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                                <td>Rp {{ number_format($item->harga_bulanan, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->stok > 0)
                                        <span class="badge bg-success">Tersedia</span>
                                    @else
                                        <span class="badge bg-danger">Penuh</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.kamar.show', $item) }}" class="btn-custom btn-custom-primary btn-custom-sm"><i class="bi bi-eye"></i> Detail</a>
                                        <a href="{{ route('admin.kamar.edit', $item) }}" class="btn-custom btn-custom-warning btn-custom-sm"><i class="bi bi-pencil"></i> Edit</a>
                                    <form action="{{ route('admin.kamar.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus kamar ini?')">
                                        @csrf
                                        @method('DELETE')
                                    <button type="submit" class="btn-custom btn-custom-danger btn-custom-sm">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                    </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada data kamar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection