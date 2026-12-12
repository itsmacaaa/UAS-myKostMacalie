@extends('layout.user')

@section('title', 'Detail Pembayaran - MACALIE')

@section('content')
		<!-- START PEMBAYARAN DETAIL -->
		<section class="pembayaran_detail_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card-macalie p-4">
							<h3 class="fw-bold mb-3" style="color: #801b44;">Your Payment Details</h3>

							<table class="table table-bordered bg-white">
								<tr>
									<th width="200">Kode Transaksi</th>
									<td><strong>{{ $pembayaran->kode_transaksi }}</strong></td>
								</tr>
								<tr>
									<th>Metode Pembayaran</th>
									<td>{{ $pembayaran->metode_pembayaran }}</td>
								</tr>
								<tr>
									<th>Jumlah Bayar</th>
									<td>Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}</td>
								</tr>
								<tr>
									<th>Status</th>
									<td><span class="badge-macalie">{{ $pembayaran->status_pembayaran }}</span></td>
								</tr>
								<tr>
									<th>Catatan</th>
									<td>{{ $pembayaran->catatan }}</td>
								</tr>
							</table>

							<a href="{{ route('user.pembayaran.riwayat') }}" class="btn btn-outline-secondary rounded-pill px-3">Back</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMBAYARAN DETAIL -->
@endsection