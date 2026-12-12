@extends('layout.user')

@section('title', 'Detail Pemesanan - MACALIE')

@section('content')
		<!-- START PEMESANAN DETAIL -->
		<section class="pemesanan_detail_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card-macalie p-4">
							<h3 class="fw-bold mb-3" style="color: #801b44;">Booking Details</h3>

							<table class="table table-bordered bg-white">
								<tr>
									<th width="200">Kode Booking</th>
									<td><strong>{{ $pemesanan->kode_booking }}</strong></td>
								</tr>
								<tr>
									<th>Kamar</th>
									<td>{{ $pemesanan->kamar->nama_kamar ?? $pemesanan->kamar_id }}</td>
								</tr>
								<tr>
									<th>Tanggal Mulai</th>
									<td>{{ $pemesanan->tanggal_mulai }}</td>
								</tr>
								<tr>
									<th>Durasi</th>
									<td>{{ $pemesanan->durasi_bulan }} Bulan</td>
								</tr>
								<tr>
									<th>Total Harga</th>
									<td>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
								</tr>
								<tr>
									<th>Status</th>
									<td>
										@php
											$statusLower = strtolower((string) $pemesanan->status);
											$labelStatus = match ($statusLower) {
												'menunggu_pembayaran' => 'Menunggu Pembayaran',
												'siap_check_in' => 'Siap Check-In',
												'check_in' => 'Check-In',
												'selesai' => 'Selesai',
												'dibatalkan' => 'Dibatalkan',
												default => $pemesanan->status,
											};
										@endphp
										<span class="badge-macalie">{{ $labelStatus }}</span>
									</td>
								</tr>
							</table>

							@if ($statusLower === 'menunggu_pembayaran')
								<a href="{{ route('user.pembayaran.create', ['pemesanan_id' => $pemesanan->id]) }}" class="btn btn-macalie">Pay Now</a>
							@elseif ($statusLower === 'siap_check_in')
								<a href="{{ route('user.checkin.detail', $pemesanan->id) }}" class="btn btn-outline-secondary rounded-pill px-3">Check-In</a>
							@elseif ($statusLower === 'check_in')
								<a href="{{ route('user.checkout.detail', $pemesanan->id) }}" class="btn btn-outline-secondary rounded-pill px-3">Check-Out</a>
							@endif

							<form action="{{ route('user.pemesanan.destroy', $pemesanan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pesanan ini?')">
								@csrf
								@method('DELETE')
								<button type="submit" class="btn btn-danger rounded-pill px-3">Batalkan Pesanan</button>
							</form>

							<a href="{{ route('user.pemesanan.index') }}" class="btn btn-light rounded-pill px-3">Back</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN DETAIL -->
@endsection