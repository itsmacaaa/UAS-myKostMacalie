@extends('layout.user')

@section('title', 'Reservasi Kamar - MACALIE')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold mb-1" style="color: #801b44;">Make Your Reservation</h2>
    <p class="mb-0" style="color: #7c6773;">Lengkapi informasi pemesanan untuk mendapatkan hunian pilihanmu. Pastikan seluruh data yang dimasukkan sudah benar sebelum melanjutkan.</p>
</div>

<div class="card-macalie p-4">
    <form action="{{ route('user.reservasi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Kamar</label>
            <select name="kamar_id" class="form-select">
                <option value="">-- Pilih Kamar --</option>
                @foreach($kamar as $item)
                    @php
                        $isSelected = (string) old('kamar_id', $selectedKamarId ?? '') === (string) $item->id;
                    @endphp
                    <option value="{{ $item->id }}" {{ $isSelected ? 'selected' : '' }}>
                        {{ $item->nama_kamar }} - Rp {{ number_format($item->harga_bulanan, 0, ',', '.') }} / bulan
                    </option>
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

        <hr class="my-4">
        <h5 class="fw-bold mb-3" style="color: #801b44;">Data Diri Penyewa</h5>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor Telepon</label>
                <input type="text" name="no_telepon" class="form-control"
                       value="{{ old('no_telepon', Auth::user()->no_telepon ?? '') }}"
                       placeholder="Contoh: 081234567890">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" class="form-control"
                       value="{{ old('tanggal_lahir', Auth::user()->tanggal_lahir ?? '') }}">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Pekerjaan / Instansi</label>
            <input type="text" name="pekerjaan_instansi" class="form-control"
                   value="{{ old('pekerjaan_instansi', Auth::user()->pekerjaan_instansi ?? '') }}"
                   placeholder="Contoh: Mahasiswa - UPI Purwakarta / Karyawan">
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Alamat</label>
            <textarea name="alamat" rows="2" class="form-control"
                      placeholder="Masukkan alamat lengkap tempat tinggal saat ini">{{ old('alamat', Auth::user()->alamat ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Catatan</label>
            <textarea name="catatan" rows="3" class="form-control" placeholder="Tambahkan permintaan atau informasi khusus (opsional).">{{ old('catatan') }}</textarea>
        </div>

        <button type="submit" class="btn btn-macalie">Proceed to Payment &rarr;</button>
        <a href="{{ route('user.kamar.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Back</a>
    </form>
</div>
@endsection