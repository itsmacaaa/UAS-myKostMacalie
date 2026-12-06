@extends('layout.user')

@section('title', 'Kontak Kami - Kost MACALIE')

@section('content')
<div class="py-2">
    <!-- Header Halaman -->
    <div class="p-4 rounded mb-4" style="background-color: #fff5f9; border: 1px solid #f5dce7;">
        <h3 class="mb-1 fw-bold" style="color: #f04e98;">Hubungi Kost MACALIE</h3>
        <p class="mb-0" style="color: #7c6773;">Punya pertanyaan seputar ketersediaan kamar, fasilitas, atau jadwal survei? Kirim pesan melalui form di bawah ini.</p>
    </div>

    <div class="row g-4">
        <!-- Informasi Kontak -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100" style="border: 1px solid #f5dce7; border-radius: 14px; background-color: #ffffff;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="color: #2b1a24;">Informasi Kost</h5>

                    <div class="mb-3">
                        <div class="small fw-bold" style="color: #f04e98;">Alamat</div>
                        <div style="color: #7c6773;">Jl. MACALIE No. 12, Area Kampus & Pusat Kota</div>
                    </div>

                    <div class="mb-3">
                        <div class="small fw-bold" style="color: #f04e98;">WhatsApp / Telepon</div>
                        <div style="color: #7c6773;">0812-3456-7890</div>
                    </div>

                    <div class="mb-3">
                        <div class="small fw-bold" style="color: #f04e98;">Email</div>
                        <div style="color: #7c6773;">halo@kostmacalie.id</div>
                    </div>

                    <div>
                        <div class="small fw-bold" style="color: #f04e98;">Jam Layanan</div>
                        <div style="color: #7c6773;">Senin – Minggu, 08.00 – 20.00 WIB</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Kirim Pesan -->
        <div class="col-lg-7">
            <div class="card shadow-sm" style="border: 1px solid #f5dce7; border-radius: 14px; background-color: #ffffff;">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3" style="color: #2b1a24;">Kirim Pesan</h5>

                    <form action="{{ route('user.contact.send') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', Auth::user()->name ?? '') }}" placeholder="Masukkan nama kamu" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-bold">Email</label>
                                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', Auth::user()->email ?? '') }}" placeholder="email@contoh.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label fw-bold">No. HP / WhatsApp</label>
                                <input type="text" name="no_hp" id="no_hp" class="form-control" value="{{ old('no_hp', Auth::user()->no_hp ?? '') }}" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subjek" class="form-label fw-bold">Subjek</label>
                            <input type="text" name="subjek" id="subjek" class="form-control" value="{{ old('subjek') }}" placeholder="Contoh: Tanya kamar kosong bulan depan" required>
                        </div>

                        <div class="mb-4">
                            <label for="pesan" class="form-label fw-bold">Pesan</label>
                            <textarea name="pesan" id="pesan" rows="4" class="form-control" placeholder="Tuliskan pesan atau pertanyaan kamu..." required>{{ old('pesan') }}</textarea>
                        </div>

                        <button type="submit" class="btn px-4" style="background-color: #f04e98; color: #ffffff;">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection