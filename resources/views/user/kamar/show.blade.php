@extends('layout.user')

@section('title', 'Detail Kamar - MACALIE')

@section('content')
<div class="card-macalie p-4">
    <div class="row g-4 align-items-center">
        @if($kamar->foto)
            <div class="col-md-5">
                <img src="{{ asset('storage/' . $kamar->foto) }}" alt="{{ $kamar->nama_kamar }}" class="img-fluid rounded-4">
            </div>
        @endif
        <div class="col-md-7">
            <span class="badge-macalie mb-2 d-inline-block">{{ $kamar->kategori->nama_kategori ?? 'Kamar' }}</span>
            <h2 class="fw-bold mb-2">{{ $kamar->nama_kamar }}</h2>
            <h4 class="fw-bold mb-3" style="color: #f04e98;">
                Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }} / bulan
            </h4>
            <p class="mb-2" style="color: #7c6773;">{{ $kamar->fasilitas }}</p>
            <p class="mb-4">Status: <strong>{{ $kamar->status }}</strong></p>
            <a href="{{ route('user.reservasi.create') }}" class="btn btn-macalie">Pesan Sekarang &rarr;</a>
            <a href="{{ route('user.kamar.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Kembali</a>
        </div>
    </div>
</div>
@endsection