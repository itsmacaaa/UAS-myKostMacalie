@extends('layout.user')

@section('title', 'Form Pembayaran - MACALIE')

@section('content')
<!-- START SECTION TOP -->
<section class="section-top" style="background-color: #fff5f9; border-bottom: 1px solid #f9d8e7;">
    <div class="container">
        <div class="col-lg-10 offset-lg-1 text-center">
            <div class="section-top-title">
                <h1 style="color: #f04e98;">Pembayaran</h1>
                <ul>
                    <li><a href="{{ route('user.home') }}">Home</a></li>
                    <li> / <a href="{{ route('user.pembayaran.index') }}">Pembayaran</a></li>
                    <li> / Bayar</li>
                </ul>
            </div>
        </div>
    </div>
</section>
<!-- END SECTION TOP -->

<!-- START FORM PEMBAYARAN -->
<section class="section-padding" style="background-color: #fff8fb;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-sm-12">
                <div class="card p-4 shadow-sm" style="border: 1px solid #f5dce7; border-radius: 16px; background-color: #ffffff;">
                    <h3 class="mb-3" style="color: #2b1a24; font-weight: 700;">Pembayaran Reservasi</h3>

                    <form action="{{ route('user.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="reservasi_id" value="{{ $reservasi->id ?? request('reservasi_id', 1) }}">

                        <div class="mb-3">
                            <p class="mb-1"><strong>Kode Booking:</strong> {{ $reservasi->kode_booking ?? 'BK202611001' }}</p>
                            <p class="mb-0"><strong>Total Pembayaran:</strong> <span style="color: #f04e98; font-weight: 700;">Rp {{ number_format($reservasi->total_harga ?? 1500000, 0, ',', '.') }}</span></p>
                        </div>

                        <hr>

                        <div class="mb-4">
                            <label class="fw-bold d-block mb-2" style="color: #2b1a24;">Metode Pembayaran</label>

                            <div class="border rounded p-3 mb-2" style="border-color: #f5dce7 !important;">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode_transfer" value="Transfer Bank" checked>
                                    <label class="form-check-label fw-bold" for="metode_transfer">Transfer Bank (BRI / BNI / BCA)</label>
                                </div>
                                <small class="text-muted d-block mt-1">BCA 1234567890 a.n. Kost MACALIE</small>
                            </div>

                            <div class="border rounded p-3 mb-2" style="border-color: #f5dce7 !important;">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode_ewallet" value="E-Wallet">
                                    <label class="form-check-label fw-bold" for="metode_ewallet">E-Wallet (DANA / OVO / GoPay)</label>
                                </div>
                                <small class="text-muted d-block mt-1">0812-3456-7890 a.n. Kost MACALIE</small>
                            </div>

                            <div class="border rounded p-3" style="border-color: #f5dce7 !important;">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="metode_pembayaran" id="metode_qris" value="QRIS">
                                    <label class="form-check-label fw-bold" for="metode_qris">QRIS</label>
                                </div>
                                <small class="text-muted d-block mt-1">Scan QRIS saat melakukan pembayaran</small>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="bukti_pembayaran" class="fw-bold">Upload Bukti Pembayaran <small class="text-muted">(JPG, PNG, Max 2MB)</small></label>
                            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control mt-1" accept=".jpg,.jpeg,.png" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn_one" style="background-color: #f04e98; border-color: #f04e98;">Kirim Pembayaran &rarr;</button>
                            <a href="{{ route('user.pembayaran.index') }}" class="btn btn-outline-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- END FORM PEMBAYARAN -->
@endsection