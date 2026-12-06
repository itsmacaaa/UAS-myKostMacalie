@extends('layout.user')

@section('title', 'Daftar Kamar - MACALIE')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #801b44;">Daftar Kamar</h2>
    <p class="mb-0" style="color: #7c6773;">Pilih kamar terbaik untukmu</p>
</div>

<div class="card-macalie p-3 mb-4">
    <form action="{{ route('user.kamar.index') }}" method="GET" class="row g-2">
        <div class="col-md-10">
            <input type="text" name="cari" class="form-control" placeholder="Cari kamar..." value="{{ request('cari') }}">
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-macalie">Cari</button>
        </div>
    </form>
</div>

<div class="row g-4">
    @foreach($kamar as $item)
        <div class="col-md-6 col-lg-4">
            <div class="card-macalie h-100 overflow-hidden">
                @if($item->foto)
                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_kamar }}" style="width: 100%; height: 190px; object-fit: cover;">
                @endif
                <div class="p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold mb-0">{{ $item->nama_kamar }}</h5>
                        <span class="badge-macalie">{{ $item->kategori->nama_kategori ?? 'Kamar' }}</span>
                    </div>
                    <p class="fw-bold mb-2" style="color: #f04e98;">
                        Rp {{ number_format($item->harga_bulanan, 0, ',', '.') }} / bulan
                    </p>
                    <p class="small mb-3" style="color: #7c6773;">{{ $item->fasilitas }}</p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('user.kamar.detail', $item->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Detail</a>
                        <a href="{{ route('user.reservasi.create') }}" class="btn btn-sm btn-macalie">Pesan Sekarang &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection