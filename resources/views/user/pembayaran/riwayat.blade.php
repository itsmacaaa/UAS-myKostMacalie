@extends('layout.user')

@section('title', 'Riwayat Pembayaran - MACALIE')

@section('content')
		<!-- START PEMBAYARAN RIWAYAT -->
		<section class="pembayaran_riwayat_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card-macalie p-4">
							<h3 class="fw-bold mb-3" style="color: #801b44;">Your Payment History</h3>

							@if($pembayaran->isEmpty())
								<div class="alert rounded-4 mb-3" style="background-color: #fff8fb; border: 1px solid #f4bdd8; color: #801b44;">
									No payment records available yet.
								</div>
							@else
								<div class="table-responsive">
									<table class="table table-bordered table-hover bg-white align-middle">
										<thead>
											<tr>
												<th>Kode Transaksi</th>
												<th>Metode Pembayaran</th>
												<th>Jumlah Bayar</th>
												<th>Status</th>
												<th>Aksi</th>
											</tr>
										</thead>
										<tbody>
											@foreach($pembayaran as $item)
												<tr>
													<td><strong>{{ $item->kode_transaksi }}</strong></td>
													<td>{{ $item->metode_pembayaran }}</td>
													<td>Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
													<td><span class="badge-macalie">{{ $item->status_pembayaran }}</span></td>
													<td>
														<a href="{{ route('user.pembayaran.detail', $item->id) }}" class="btn btn-sm btn-macalie">View Details</a>
													</td>
												</tr>
											@endforeach
										</tbody>
									</table>
								</div>
							@endif

							<a href="{{ route('user.pembayaran.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Back</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMBAYARAN RIWAYAT -->
@endsection