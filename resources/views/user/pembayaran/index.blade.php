@extends('layout.user')

@section('title', 'Pembayaran - MACALIE')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1" style="color: #801b44;">Pembayaran</h2>
        <p class="mb-0" style="color: #7c6773;">Pilih metode pembayaran untuk pemesananmu</p>
    </div>
    <a href="{{ route('user.pembayaran.riwayat') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Riwayat Pembayaran</a>
</div>

@if(isset($pemesanan))
    <div class="card-macalie p-4">
        <form action="{{ route('user.pembayaran.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Pemesanan</label>
                <select name="pemesanan_id" class="form-select">
                    @foreach($pemesanan as $item)
                        <option value="{{ $item->id }}">{{ $item->kode_booking }} - Rp {{ number_format($item->total_harga, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="form-select">
                    <option value="Transfer Bank">Transfer Bank (BRI / BNI / BCA)</option>
                    <option value="E-Wallet">E-Wallet (DANA / OVO / GoPay)</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Bayar</label>
                <input type="number" name="jumlah_bayar" class="form-control" value="{{ old('jumlah_bayar') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan</label>
                <input type="text" name="catatan" class="form-control" value="{{ old('catatan') }}">
            </div>

            <button type="submit" class="btn btn-macalie">Kirim Pembayaran &rarr;</button>
        </form>
    </div>
@endif
@endsection