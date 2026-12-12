@extends('layout.admin')

@section('title', 'Dashboard - MACALIE')
@section('subtitle', 'Selamat datang di halaman dashboard admin Kost MACALIE')

@section('content')
		<!-- START MACALIE LUXURY ADMIN DASHBOARD STYLES -->
		<style>
			.macalie-luxury-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-luxury-header-badge {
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

			.macalie-luxury-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-luxury-stat {
				background: linear-gradient(160deg, #fffdf0 0%, #fff9c4 58%, #fff3d1 100%);
				border: 1.5px solid #f3d66b !important;
				border-radius: 18px !important;
				color: #801b44;
				box-shadow: 0 10px 24px rgba(217, 43, 121, 0.07), 0 0 0 3px rgba(255, 246, 250, 0.75);
				transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
			}

			.macalie-luxury-stat:hover {
				transform: translateY(-2px);
				border-color: #e39fc0 !important;
				box-shadow: 0 14px 28px rgba(217, 43, 121, 0.12), 0 0 0 4px rgba(255, 232, 133, 0.55);
			}

			.macalie-stat-icon {
				width: 42px;
				height: 42px;
				border-radius: 14px;
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%);
				border: 1px solid #f4bdd7;
				color: #d92b79;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				flex-shrink: 0;
			}

			.macalie-luxury-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-luxury-search {
				min-width: 235px;
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-left: 0.9rem !important;
			}

			.macalie-luxury-search:focus {
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-luxury-btn-search {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				padding-inline: 0.9rem !important;
			}

			.macalie-luxury-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-luxury-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-luxury-table thead tr {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-luxury-table thead th {
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-luxury-table tbody tr:hover {
				background-color: #fff6fa !important;
			}

			.macalie-luxury-btn-detail {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.85rem !important;
			}

			.macalie-luxury-btn-detail:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN DASHBOARD STYLES -->

		<!-- START DASHBOARD ALERT -->
		<section class="dashboard_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END DASHBOARD ALERT -->

		<!-- START DASHBOARD HEADER -->
		<section class="dashboard_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-luxury-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
							<div>
								<span class="macalie-luxury-header-badge mb-2">
									<i class="bi bi-stars"></i>
									<span>MACALIE · PRIVATE RESIDENCE</span>
								</span>
								<h4 class="macalie-luxury-title fw-bold mb-0">Welcome Dashboard</h4>
							</div>
							<span class="small fw-semibold px-3 py-1 rounded-pill" style="background-color: #fffbe0; border: 1px solid #f3d66b; color: #801b44;">
									Your Residence at a Glance
							</span>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END DASHBOARD HEADER -->

		<!-- START DASHBOARD SUMMARY CARDS -->
		<section class="dashboard_stats_area mb-4">
			<div class="container-fluid px-0">
				<div class="row g-4">
					<div class="col-sm-6 col-lg-3">
						<div class="card border-0 h-100 p-3 macalie-luxury-stat">
							<div class="d-flex align-items-center justify-content-between gap-2">
								<div>
									<h6 class="card-title mb-1 fw-semibold" style="color: #7c6773;">Room Types</h6>
									<h3 class="card-value fw-bold mb-0" style="color: #801b44;">{{ $totalKategori }}</h3>
								</div>
								<span class="macalie-stat-icon">
									<i class="bi bi-tag fs-5"></i>
								</span>
							</div>
						</div>
					</div><!--- END COL -->

					<div class="col-sm-6 col-lg-3">
						<div class="card border-0 h-100 p-3 macalie-luxury-stat">
							<div class="d-flex align-items-center justify-content-between gap-2">
								<div>
									<h6 class="card-title mb-1 fw-semibold" style="color: #7c6773;">Total Rooms</h6>
									<h3 class="card-value fw-bold mb-0" style="color: #801b44;">{{ $totalKamar }}</h3>
								</div>
								<span class="macalie-stat-icon">
									<i class="bi bi-house-door fs-5"></i>
								</span>
							</div>
						</div>
					</div><!--- END COL -->

					<div class="col-sm-6 col-lg-3">
						<div class="card border-0 h-100 p-3 macalie-luxury-stat">
							<div class="d-flex align-items-center justify-content-between gap-2">
								<div>
									<h6 class="card-title mb-1 fw-semibold" style="color: #7c6773;">Available Rooms</h6>
									<h3 class="card-value fw-bold mb-0" style="color: #801b44;">{{ $kamarTersedia }}</h3>
								</div>
								<span class="macalie-stat-icon">
									<i class="bi bi-check-circle fs-5"></i>
								</span>
							</div>
						</div>
					</div><!--- END COL -->

					<div class="col-sm-6 col-lg-3">
						<div class="card border-0 h-100 p-3 macalie-luxury-stat">
							<div class="d-flex align-items-center justify-content-between gap-2">
								<div>
									<h6 class="card-title mb-1 fw-semibold" style="color: #7c6773;">New Bookings</h6>
									<h3 class="card-value fw-bold mb-0" style="color: #801b44;">{{ $pemesananMasuk }}</h3>
								</div>
								<span class="macalie-stat-icon">
									<i class="bi bi-clock fs-5"></i>
								</span>
							</div>
						</div>
					</div><!--- END COL -->

					<div class="col-sm-6 col-lg-3">
						<div class="card border-0 h-100 p-3 macalie-luxury-stat">
							<div class="d-flex align-items-center justify-content-between gap-2">
								<div>
									<h6 class="card-title mb-1 fw-semibold" style="color: #7c6773;">Total Bookings</h6>
									<h3 class="card-value fw-bold mb-0" style="color: #801b44;">{{ $totalPemesanan }}</h3>
								</div>
								<span class="macalie-stat-icon">
									<i class="bi bi-journal-check fs-5"></i>
								</span>
							</div>
						</div>
					</div><!--- END COL -->

					<div class="col-sm-6 col-lg-3">
						<div class="card border-0 h-100 p-3 macalie-luxury-stat">
							<div class="d-flex align-items-center justify-content-between gap-2">
								<div>
									<h6 class="card-title mb-1 fw-semibold" style="color: #7c6773;">Total Payments</h6>
									<h3 class="card-value fw-bold mb-0" style="color: #801b44;">{{ $totalPembayaran }}</h3>
								</div>
								<span class="macalie-stat-icon">
									<i class="bi bi-credit-card fs-5"></i>
								</span>
							</div>
						</div>
					</div><!--- END COL -->

					<div class="col-sm-6 col-lg-3">
						<div class="card border-0 h-100 p-3 macalie-luxury-stat">
							<div class="d-flex align-items-center justify-content-between gap-2">
								<div>
									<h6 class="card-title mb-1 fw-semibold" style="color: #7c6773;">Total Revenue</h6>
									<h3 class="card-value fw-bold mb-0" style="color: #801b44;">Rp {{ number_format($totalTransaksi, 0, ',', '.') }}</h3>
								</div>
								<span class="macalie-stat-icon">
									<i class="bi bi-cash-stack fs-5"></i>
								</span>
							</div>
						</div>
					</div><!--- END COL -->

					<div class="col-sm-6 col-lg-3">
						<div class="card border-0 h-100 p-3 macalie-luxury-stat">
							<div class="d-flex align-items-center justify-content-between gap-2">
								<div>
									<h6 class="card-title mb-1 fw-semibold" style="color: #7c6773;">Our Guests</h6>
									<h3 class="card-value fw-bold mb-0" style="color: #801b44;">{{ $totalPengguna }}</h3>
								</div>
								<span class="macalie-stat-icon">
									<i class="bi bi-people fs-5"></i>
								</span>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END DASHBOARD SUMMARY CARDS -->

		<!-- START PEMESANAN TERBARU -->
		<section class="dashboard_recent_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-luxury-card">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-luxury-header-badge mb-1">RECENT ACTIVITY</span>
									<h5 class="macalie-luxury-title fw-bold mb-0">Latest Bookings</h5>
								</div>

								<form action="{{ route('admin.dashboard') }}" method="GET" class="d-flex flex-nowrap align-items-center gap-2">
									<input
										type="text"
										name="search"
										value="{{ $search ?? request('search') }}"
										class="form-control form-control-sm macalie-luxury-search"
										placeholder="Cari kode, penyewa, kamar, status..."
									>
									<button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1 text-nowrap macalie-luxury-btn-search">
										<i class="bi bi-search"></i>
										<span>Search</span>
									</button>
								</form>
							</div>

							<div class="table-responsive macalie-luxury-table-wrap">
								<table class="table table-bordered mb-0 macalie-luxury-table">
									<thead>
										<tr>
											<th>No</th>
											<th>Kode Booking</th>
											<th>Penyewa</th>
											<th>Kamar</th>
											<th>Tanggal Mulai</th>
											<th>Status</th>
											<th>Aksi</th>
										</tr>
									</thead>
									<tbody>
										@forelse ($pemesananTerbaru as $item)
											<tr>
												<td>{{ $loop->iteration }}</td>
												<td><strong>{{ $item->kode_booking }}</strong></td>
												<td>{{ $item->user->name ?? '-' }}</td>
												<td>{{ $item->kamar->nama_kamar ?? '-' }}</td>
												<td>{{ $item->tanggal_mulai?->format('d-m-Y') ?? $item->tanggal_mulai }}</td>
												<td>{{ $item->status }}</td>
												<td>
													<a href="{{ route('admin.pemesanan.detail', $item->id) }}" class="btn btn-sm macalie-luxury-btn-detail">View Details</a>
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="7" class="text-center py-3">
													{{ !empty($search ?? request('search')) ? 'Data pemesanan tidak ditemukan.' : 'Belum ada data pemesanan.' }}
												</td>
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
		<!-- END PEMESANAN TERBARU -->
@endsection