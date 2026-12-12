@extends('layout.user')

@section('title', 'Pembayaran - MACALIE')

@section('content')
		<!-- START RIWAYAT PEMBAYARAN -->
		<section class="pembayaran_riwayat_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card-macalie p-4">
							<h3 class="fw-bold mb-3" style="color: #801b44;">Your Payment History</h3>

							<div class="table-responsive">
								<table class="table table-bordered bg-white align-middle">
									<thead>
										<tr>
											<th>Kode Transaksi</th>
											<th>Metode Pembayaran</th>
											<th>Jumlah Bayar</th>
											<th>Status</th>
											<th style="width: 190px;">Aksi</th>
										</tr>
									</thead>
									<tbody>
										@foreach($pembayaran as $bayar)
											<tr>
												<td><strong>{{ $bayar->kode_transaksi }}</strong></td>
												<td>{{ $bayar->metode_pembayaran }}</td>
												<td>Rp {{ number_format($bayar->jumlah_bayar, 0, ',', '.') }}</td>
												<td>
													@if($bayar->status_pembayaran == 'lunas' || $bayar->status_pembayaran == 'terverifikasi')
														<span class="badge-macalie">Lunas</span>
													@else
														<span class="badge-macalie">Menunggu Verifikasi</span>
													@endif
												</td>
												<td class="text-nowrap">
													<div class="d-flex gap-2 align-items-center">
														<a href="{{ route('user.pembayaran.detail', $bayar->id) }}" class="btn btn-macalie btn-sm">View Details</a>

														<form action="{{ route('user.pembayaran.destroy', $bayar->id) }}" method="POST" class="m-0" onsubmit="return confirm('Yakin hapus data pembayaran ini?')">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Delete</button>
														</form>
													</div>
												</td>
											</tr>
										@endforeach
									</tbody>
								</table>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END RIWAYAT PEMBAYARAN -->
@endsection