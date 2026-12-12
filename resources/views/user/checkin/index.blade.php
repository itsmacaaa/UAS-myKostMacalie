@extends('layout.user')

@section('title', 'Check-In - MACALIE')

@section('content')
		<!-- START CHECKIN HEADER -->
		<section class="checkin_header_area mb-4">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<h2 class="fw-bold mb-1" style="color: #801b44;">Your Check-In Details</h2>
						<p class="mb-0" style="color: #7c6773;">Lihat informasi kedatangan dan status check-in kamar pilihanmu di MACALIE.</p>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END CHECKIN HEADER -->

		<!-- START CHECKIN TABLE -->
		<section class="checkin_table_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card-macalie p-4">
							<table class="table table-hover align-middle">
								<thead>
									<tr>
										<th>Kode Booking</th>
										<th>Tanggal Mulai</th>
										<th>Status</th>
										<th>Aksi</th>
									</tr>
								</thead>
								<tbody>
									@foreach($pemesanan as $item)
										<tr>
											<td><strong>{{ $item->kode_booking }}</strong></td>
											<td>{{ $item->tanggal_mulai }}</td>
											<td><span class="badge-macalie">{{ $item->status }}</span></td>
											<td>
												@if($item->status === 'siap_check_in')
													<a href="{{ route('user.checkin.detail', $item->id) }}" class="btn btn-sm btn-macalie">Confirm Check-In</a>
												@else
													<button type="button"
														class="btn btn-sm btn-macalie"
														onclick="alert('Peringatan: Tidak boleh melakukan konfirmasi check-in karena status pemesanan belum siap check-in.')">
														Confirm Check-In
													</button>
												@endif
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
		<!-- END CHECKIN TABLE -->
@endsection