@extends('layout.user')

@section('title', 'Reservasi Kamar - MACALIE')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #801b44;">Reservasi Kamar</h2>
    <p class="mb-0" style="color: #7c6773;">Isi data pemesanan kamar pilihanmu</p>
</div>

<div class="card-macalie p-4">
    <form action="{{ route('user.reservasi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Kamar</label>
            <select name="kamar_id" class="form-select">
                @foreach($kamar as $item)
                    <option value="{{ $item->id }}">{{ $item->nama_kamar }} - Rp {{ number_format($item->harga_bulanan, 0, ',', '.') }} / bulan</option>
                @endforeach
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Durasi Sewa (Bulan)</label>
                <input type="number" name="durasi_bulan" class="form-control" value="{{ old('durasi_bulan', 1) }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Catatan</label>
            <textarea name="catatan" rows="3" class="form-control" placeholder="Catatan tambahan...">{{ old('catatan') }}</textarea>
        </div>

        <button type="submit" class="btn btn-macalie">Lanjut ke Pembayaran &rarr;</button>
        <a href="{{ route('user.kamar.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Kembali</a>
    </form>
</div>
@endsection