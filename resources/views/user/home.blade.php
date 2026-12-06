@extends('layout.user')

@section('title', 'Home - MACALIE')

@section('content')
<div class="hero-macalie p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <h1 class="fw-bold mb-2" style="color: #f04e98; font-size: 42px;">MACALIE</h1>
            <h3 class="fw-bold mb-3" style="color: #2b1a24;">Kost Nyaman, Hidup Lebih Tenang</h3>
            <p class="mb-4" style="color: #7c6773;">Temukan kamar terbaik dengan fasilitas lengkap dan lokasi strategis.</p>
            <a href="{{ route('user.kamar.index') }}" class="btn btn-macalie">Lihat Kamar &rarr;</a>
        </div>
        <div class="col-lg-6 text-center">
            <img src="{{ asset('assetsUser/img/bg/home-bg.jpg') }}" alt="MACALIE" class="img-fluid rounded-4" style="max-height: 320px; object-fit: cover;">
        </div>
    </div>
</div>

<div class="card-macalie p-4">
    <div class="row text-center g-3">
        <div class="col-6 col-md-3">
            <div class="p-2">
                <div class="badge-macalie mb-2">1</div>
                <p class="fw-bold mb-0" style="color: #801b44;">Lokasi Strategis</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-2">
                <div class="badge-macalie mb-2">2</div>
                <p class="fw-bold mb-0" style="color: #801b44;">Fasilitas Lengkap</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-2">
                <div class="badge-macalie mb-2">3</div>
                <p class="fw-bold mb-0" style="color: #801b44;">Keamanan 24 Jam</p>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-2">
                <div class="badge-macalie mb-2">4</div>
                <p class="fw-bold mb-0" style="color: #801b44;">Harga Terjangkau</p>
            </div>
        </div>
    </div>
</div>
@endsection