@extends('layout.admin')

@section('title', 'Bookings - MACALIE')
@section('subtitle', 'Pantau kode booking, penyewa, kamar, durasi sewa, dan status pemesanan')

@section('content')
		<!-- START MACALIE LUXURY ADMIN PEMESANAN STYLES -->
		<style>
			.macalie-pemesanan-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-pemesanan-badge {
				display: inline-flex;
				align-items: center;
				gap: 0.4rem;
				padding: 0.25rem 0.75rem;
				border-radius: 9999px;
				background: linear-gradient(135deg, #fffbe0 0%, #fff0a8 100%);
				border: 1px solid #f0cf62;
				color: #801b44;
				font-size: 0.72rem;
				font-weight: 700;
				letter-spacing: 0.06em;
				text-transform: uppercase;
			}

			.macalie-pemesanan-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-pemesanan-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-pemesanan-search {
				min-width: 235px;
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-left: 0.9rem !important;
			}

			.macalie-pemesanan-search:focus {
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-pemesanan-btn-search {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-inline: 0.9rem !important;
			}

			.macalie-pemesanan-btn-search:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-pemesanan-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-pemesanan-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-pemesanan-table thead tr {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-pemesanan-table thead th {
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-pemesanan-table tbody tr:hover {
				background-color: #fff6fa !important;
			}

			.macalie-pemesanan-btn-detail {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-pemesanan-btn-detail:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-pemesanan-btn-delete {
				background: linear-gradient(135deg, #981561 0%, #c81d6d 100%) !important;
				border: 1px solid #ffd8e8 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-pemesanan-btn-delete:hover {
				background: linear-gradient(135deg, #740f49 0%, #a51658 100%) !important;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN PEMESANAN STYLES -->

		<!-- START PEMESANAN ALERT -->
		<section class="pemesanan_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN ALERT -->

		<!-- START PEMESANAN HEADER -->
		<section class="pemesanan_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-pemesanan-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div>
								<span class="macalie-pemesanan-badge mb-2">
									<i class="bi bi-journal-check"></i>
									<span>MACALIE · NEW BOOKINGS</span>
								</span>
								<h4 class="macalie-pemesanan-title fw-bold mb-1">Booking Overview</h4>
								<p class="mb-0 small" style="color: #7c6773;">Kelola seluruh pemesanan dan pantau informasi reservasi penghuni dengan mudah.</p>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN HEADER -->

		<!-- START PEMESANAN TABLE -->
		<section class="pemesanan_table_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-pemesanan-card">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-pemesanan-badge mb-1">BOOKING SUMMARY</span>
									<h5 class="macalie-pemesanan-title fw-bold mb-0">	Booking List</h5>
								</div>

								<form action="{{ route('admin.pemesanan.index') }}" method="GET" class="d-flex flex-nowrap align-items-center gap-2">
									<input
										type="text"
										name="search"
										value="{{ $search ?? request('search') }}"
										class="form-control form-control-sm macalie-pemesanan-search"
										placeholder="Cari kode, penyewa, kamar, status..."
									>
									<button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1 text-nowrap macalie-pemesanan-btn-search">
										<i class="bi bi-search"></i>
										<span>Search</span>
									</button>
								</form>
							</div>

							<div class="table-responsive macalie-pemesanan-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-pemesanan-table">
									<thead>
										<tr>
											<th style="width: 60px;">No</th>
											<th>Kode Booking</th>
											<th>Penyewa</th>
											<th>Kamar</th>
											<th>Tanggal Mulai</th>
											<th>Durasi</th>
											<th>Total</th>
											<th>Status</th>
											<th style="width: 170px;">Aksi</th>
										</tr>
									</thead>
									<tbody>
										@forelse ($pemesanan as $item)
											<tr>
												<td>{{ $loop->iteration }}</td>
												<td class="fw-bold" style="color: #801b44;">{{ $item->kode_booking }}</td>
												<td>{{ $item->user->name }}</td>
												<td>{{ $item->kamar->nama_kamar }}</td>
												<td>{{ $item->tanggal_mulai->format('d-m-Y') }}</td>
												<td>{{ $item->durasi_bulan }} Bulan</td>
												<td class="fw-semibold" style="color: #801b44;">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
												<td>
													@php $statusPemesanan = strtolower((string) $item->status); @endphp
													@if (in_array($statusPemesanan, ['check_in', 'check-in']))
														<span class="badge rounded-pill px-3 py-2" style="background-color: #ffe0ee; color: #801b44; border: 1px solid #e89ec0;">{{ $item->status }}</span>
													@elseif ($statusPemesanan === 'selesai')
														<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">{{ $item->status }}</span>
													@elseif (str_contains($statusPemesanan, 'menunggu'))
														<span class="badge rounded-pill px-3 py-2" style="background-color: #fff3a1; color: #801b44; border: 1px solid #e7c24b;">{{ $item->status }}</span>
													@else
														<span class="badge rounded-pill px-3 py-2" style="background-color: #981561; color: #fffbe0; border: 1px solid #ffd8e8;">{{ $item->status }}</span>
													@endif
												</td>
												<td>
													<div class="d-flex flex-nowrap justify-content-center align-items-center gap-1">
														<a href="{{ route('admin.pemesanan.detail', $item->id) }}" class="btn btn-sm fw-semibold text-nowrap macalie-pemesanan-btn-detail">
															<i class="bi bi-eye"></i> Detail
														</a>
														<form action="{{ route('admin.pemesanan.destroy', $item->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Hapus data pemesanan ini?')">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-sm fw-semibold text-nowrap macalie-pemesanan-btn-delete">
																<i class="bi bi-trash"></i> Hapus
															</button>
														</form>
													</div>
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="9" class="text-center py-3" style="color: #7c6773;">Belum ada data pemesanan.</td>
											</tr>
										@endforelse
									</tbody>
								</table>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN TABLE -->
@endsection