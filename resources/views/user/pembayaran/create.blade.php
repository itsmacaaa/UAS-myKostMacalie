@extends('layout.user')

@section('title', 'Complete Your Payment - MACALIE')

@section('content')
<div class="card-macalie p-4 p-md-5">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #801b44;">Complete Your Payment</h3>
            <p class="small mb-0" style="color: #674758;">Pilih metode pembayaran untuk pemesananmu.</p>
        </div>
        <a href="{{ url()->previous() ?: route('user.pemesanan.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            Back
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('user.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold" style="color: #801b44;">Pilih Pemesanan</label>
            <select name="pemesanan_id" id="pemesanan_id" class="form-select rounded-3" required>
                <option value="">-- Pilih Pemesanan --</option>
                @foreach($pemesanan as $item)
                    <option value="{{ $item->id }}" data-harga="{{ $item->total_harga }}" {{ old('pemesanan_id', request('pemesanan_id')) == $item->id ? 'selected' : '' }}>
                        {{ $item->kode_booking }} - Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold" style="color: #801b44;">Metode Pembayaran</label>
            <select name="metode_pembayaran" id="metode_pembayaran" class="form-select rounded-3" required>
                <option value="Transfer Bank" {{ old('metode_pembayaran', 'Transfer Bank') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                <option value="E-Wallet (DANA / OVO / GoPay)" {{ old('metode_pembayaran') == 'E-Wallet (DANA / OVO / GoPay)' ? 'selected' : '' }}>E-Wallet (DANA / OVO / GoPay)</option>
            </select>
        </div>

        <div id="info-bank" class="p-3 rounded-4 mb-3" style="background-color: #fff6fa; border: 1px solid #f5c6dc;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-bold" style="color: #801b44;">Tujuan Pembayaran</span>
                <span class="small" style="color: #674758;">Atas Nama: <strong>Kost MACALIE</strong></span>
            </div>
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-white h-100" style="border: 1px solid #f5c6dc;">
                        <div class="fw-bold small" style="color: #d92b79;">BRI</div>
                        <div class="fw-bold small">0987654321</div>
                        <div class="small text-muted">a.n. Kost MACALIE</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 h-100" style="background-color: #fffbe0; border: 1.5px solid #ffe885;">
                        <div class="fw-bold small" style="color: #801b44;">BCA</div>
                        <div class="fw-bold small">1234567890</div>
                        <div class="small text-muted">a.n. Kost MACALIE</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-white h-100" style="border: 1px solid #f5c6dc;">
                        <div class="fw-bold small" style="color: #d92b79;">BNI</div>
                        <div class="fw-bold small">1122334455</div>
                        <div class="small text-muted">a.n. Kost MACALIE</div>
                    </div>
                </div>
            </div>
        </div>

        <div id="info-ewallet" class="p-3 rounded-4 mb-3" style="background-color: #fff6fa; border: 1px solid #f5c6dc; display: none;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-bold" style="color: #801b44;">Tujuan Pembayaran</span>
                <span class="small" style="color: #674758;">Atas Nama: <strong>Kost MACALIE</strong></span>
            </div>
            <div class="row g-2">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-white h-100" style="border: 1px solid #f5c6dc;">
                        <div class="fw-bold small" style="color: #d92b79;">DANA</div>
                        <div class="fw-bold small">083110026176</div>
                        <div class="small text-muted">a.n. Kost MACALIE</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 h-100" style="background-color: #fffbe0; border: 1.5px solid #ffe885;">
                        <div class="fw-bold small" style="color: #801b44;">OVO</div>
                        <div class="fw-bold small">083110026176</div>
                        <div class="small text-muted">a.n. Kost MACALIE</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-white h-100" style="border: 1px solid #f5c6dc;">
                        <div class="fw-bold small" style="color: #d92b79;">GoPay</div>
                        <div class="fw-bold small">083110026176</div>
                        <div class="small text-muted">a.n. Kost MACALIE</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold" style="color: #801b44;">Jumlah Bayar</label>
            <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control rounded-3" value="{{ old('jumlah_bayar') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold" style="color: #801b44;">Bukti Pembayaran</label>
            <input type="file" name="bukti_pembayaran" class="form-control rounded-3" required>
            <small class="text-muted">Upload foto bukti pembayaran atau file dokumen, maks. 5 MB.</small>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold" style="color: #801b44;">Catatan</label>
            <input type="text" name="catatan" class="form-control rounded-3" value="{{ old('catatan') }}">
        </div>

        <button type="submit" class="btn btn-macalie">Submit Payment &rarr;</button>
    </form>
</div>

<script>
    const pemesanan = document.getElementById('pemesanan_id');
    const jumlahBayar = document.getElementById('jumlah_bayar');
    const metode = document.getElementById('metode_pembayaran');
    const bank = document.getElementById('info-bank');
    const ewallet = document.getElementById('info-ewallet');

    function isiHarga(paksa = false) {
        const terpilih = pemesanan.options[pemesanan.selectedIndex];
        const harga = terpilih ? terpilih.getAttribute('data-harga') : '';
        if (harga && (paksa || !jumlahBayar.value)) {
            jumlahBayar.value = harga;
        }
    }

    function cekMetode() {
        if (metode.value === 'Transfer Bank') {
            bank.style.display = 'block';
            ewallet.style.display = 'none';
        } else {
            bank.style.display = 'none';
            ewallet.style.display = 'block';
        }
    }

    pemesanan.addEventListener('change', function () {
        isiHarga(true);
    });

    metode.addEventListener('change', cekMetode);

    isiHarga(false);
    cekMetode();
</script>
@endsection