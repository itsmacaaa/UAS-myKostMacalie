@extends('layout.user')

@section('title', 'Riwayat Pemesanan - MACALIE')

@section('content')
		<!-- START PEMESANAN HEADER -->
		<section class="pemesanan_header_area mb-4">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="d-flex justify-content-between align-items-center">
							<div>
								<h2 class="fw-bold mb-1" style="color: #801b44;">Your Booking History</h2>
								<p class="mb-0" style="color: #7c6773;">Lihat seluruh riwayat pemesanan kamar, mulai dari detail reservasi hingga status pembayaranmu dalam satu halaman.</p>
							</div>
							<a href="{{ route('user.reservasi.create') }}" class="btn btn-macalie btn-sm">+ New Reservation</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN HEADER -->

		<!-- START PEMESANAN TABLE -->
		<section class="pemesanan_table_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card-macalie p-4">
							<table class="table table-hover align-middle">
								<thead>
									<tr>
										<th>Kode Booking</th>
										<th>Kamar</th>
										<th>Tanggal Mulai</th>
										<th>Total Harga</th>
										<th>Status</th>
										<th>Aksi</th>
									</tr>
								</thead>
								<tbody>
									@foreach($pemesanan as $item)
										<tr>
											<td><strong>{{ $item->kode_booking }}</strong></td>
											<td>{{ $item->kamar->nama_kamar ?? $item->kamar_id }}</td>
											<td>{{ $item->tanggal_mulai }}</td>
											<td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
											<td><span class="badge-macalie">{{ $item->status }}</span></td>
											<td>
												<a href="{{ route('user.pemesanan.detail', $item->id) }}" class="btn btn-sm btn-macalie">View Details</a>
											</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN TABLE -->
@endsection