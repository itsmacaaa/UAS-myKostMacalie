@extends('layout.admin')

@section('title', 'Resident Check-Out - MACALIE')
@section('subtitle', 'Kelola proses check-out penyewa dan tanggal selesai masa sewa kamar')

@section('content')
		<!-- START MACALIE LUXURY ADMIN CHECKOUT STYLES -->
		<style>
			.macalie-checkout-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.85) 0%, transparent 48%),
					radial-gradient(circle at bottom left, rgba(255, 224, 238, 0.75) 0%, transparent 52%),
					linear-gradient(135deg, #fffafd 0%, #fff2f8 52%, #ffe4f0 100%);
				border: 1.5px solid #f2b6d2;
				border-radius: 22px;
				box-shadow: 0 16px 36px rgba(217, 43, 121, 0.1), inset 0 0 0 1px rgba(255, 251, 224, 0.9);
			}

			.macalie-checkout-badge {
				display: inline-flex;
				align-items: center;
				gap: 0.4rem;
				padding: 0.28rem 0.82rem;
				border-radius: 9999px;
				background: linear-gradient(135deg, #fffbe0 0%, #ffef9e 100%);
				border: 1px solid #e7c24b;
				color: #801b44;
				font-size: 0.72rem;
				font-weight: 700;
				letter-spacing: 0.06em;
				text-transform: uppercase;
				box-shadow: 0 4px 12px rgba(231, 194, 75, 0.18);
			}

			.macalie-checkout-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-checkout-card {
				background:
					radial-gradient(circle at top left, rgba(255, 251, 224, 0.85) 0%, transparent 42%),
					linear-gradient(160deg, #fffdf6 0%, #fff8fa 55%, #fff0f6 100%);
				border: 1.5px solid #f0cf62 !important;
				border-radius: 22px !important;
				color: #801b44;
				box-shadow: 0 16px 36px rgba(217, 43, 121, 0.09), 0 0 0 4px rgba(255, 246, 250, 0.82);
			}

			.macalie-checkout-search {
				min-width: 235px;
				background-color: #fffafd !important;
				border: 1.5px solid #f0b8d2 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-left: 0.95rem !important;
				transition: all 0.2s ease;
			}

			.macalie-checkout-search:focus {
				background-color: #ffffff !important;
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.7) !important;
			}

			.macalie-checkout-btn-search {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-inline: 0.95rem !important;
				box-shadow: 0 6px 14px rgba(231, 194, 75, 0.18);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-checkout-btn-search:hover {
				background: linear-gradient(135deg, #c81d6d 0%, #e83e8c 55%, #f062a4 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
				transform: translateY(-1px);
			}

			.macalie-checkout-table-wrap {
				border-radius: 16px;
				overflow: hidden;
				border: 1.5px solid #ecc963;
				box-shadow: 0 8px 20px rgba(152, 21, 97, 0.05);
			}

			.macalie-checkout-table {
				background-color: #fffef9 !important;
				color: #5c3b4c !important;
				border-color: #f2d680 !important;
			}

			.macalie-checkout-table thead tr {
				background: linear-gradient(135deg, #ffe2f0 0%, #fff4b0 100%) !important;
				color: #801b44 !important;
			}

			.macalie-checkout-table thead th {
				border-color: #ebc2d6 !important;
				color: #801b44 !important;
				font-weight: 700;
				padding-block: 0.85rem !important;
			}

			.macalie-checkout-table tbody td {
				border-color: #f3dc94 !important;
				padding-block: 0.85rem !important;
			}

			.macalie-checkout-table tbody tr:hover td {
				background-color: #fff6fa !important;
			}

			.macalie-checkout-status-pill {
				display: inline-flex;
				align-items: center;
				gap: 0.35rem;
				padding: 0.38rem 0.88rem;
				border-radius: 9999px;
				font-size: 0.78rem;
				font-weight: 700;
				letter-spacing: 0.02em;
			}

			.macalie-checkout-btn-process {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.8rem !important;
				box-shadow: 0 4px 12px rgba(231, 194, 75, 0.16);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-checkout-btn-process:hover {
				background: linear-gradient(135deg, #c81d6d 0%, #e83e8c 55%, #f062a4 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
				transform: translateY(-1px);
			}

			.macalie-checkout-btn-delete {
				background: linear-gradient(135deg, #981561 0%, #c81d6d 100%) !important;
				border: 1px solid #ffd8e8 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.8rem !important;
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-checkout-btn-delete:hover {
				background: linear-gradient(135deg, #740f49 0%, #a51658 100%) !important;
				transform: translateY(-1px);
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN CHECKOUT STYLES -->

		<!-- START CHECKOUT ALERT -->
		<section class="checkout_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END CHECKOUT ALERT -->

		<!-- START CHECKOUT HEADER -->
		<section class="checkout_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-checkout-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-checkout-badge mb-2">
									<i class="bi bi-box-arrow-right"></i>
									<span>MACALIE · RENTAL COMPLETION</span>
								</span>
								<h4 class="macalie-checkout-title fw-bold mb-1">Resident Check-Out</h4>
								<p class="mb-0 small" style="color: #7c6773;">Kelola proses check-out penyewa dan tanggal selesai masa sewa kamar.</p>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END CHECKOUT HEADER -->

		<!-- START CHECKOUT TABLE -->
		<section class="checkout_table_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-checkout-card text-start">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-checkout-badge mb-1">
										<i class="bi bi-calendar-check"></i>
										<span>CHECK-OUT SCHEDULE</span>
									</span>
									<h5 class="macalie-checkout-title fw-bold mb-0">Check-Out List</h5>
								</div>

								<form action="{{ route('admin.checkout.index') }}" method="GET" class="d-flex flex-nowrap align-items-center gap-2">
									<input
										type="text"
										name="search"
										value="{{ $search ?? request('search') }}"
										class="form-control form-control-sm macalie-checkout-search"
										placeholder="Cari kode, penyewa, kamar, status..."
									>
									<button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1 text-nowrap macalie-checkout-btn-search">
										<i class="bi bi-search"></i>
										<span>Search</span>
									</button>
								</form>
							</div>

							<div class="table-responsive macalie-checkout-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-checkout-table">
									<thead>
										<tr>
											<th style="width: 60px;">No</th>
											<th>Kode Booking</th>
											<th>Penyewa</th>
											<th>Kamar</th>
											<th>Tanggal Selesai</th>
											<th>Status</th>
											<th style="width: 190px;">Aksi</th>
										</tr>
									</thead>
									<tbody>
										@forelse ($checkout as $item)
											<tr>
												<td>{{ $loop->iteration }}</td>
												<td class="fw-bold" style="color: #801b44;">{{ $item->kode_booking }}</td>
												<td class="fw-semibold" style="color: #5c3b4c;">{{ $item->user->name }}</td>
												<td class="fw-semibold" style="color: #801b44;">{{ $item->kamar->nama_kamar }}</td>
												<td>{{ $item->tanggal_selesai->format('d-m-Y') }}</td>
												<td>
													@php $statusCheckout = strtolower((string) $item->status); @endphp
													@if ($statusCheckout === 'selesai')
														<span class="macalie-checkout-status-pill" style="background: linear-gradient(135deg, #fffbe0 0%, #fff0a8 100%); color: #801b44; border: 1px solid #e7c24b;">
															<i class="bi bi-check2-circle"></i>
															<span>{{ $item->status }}</span>
														</span>
													@elseif (in_array($statusCheckout, ['check_in', 'check-in']))
														<span class="macalie-checkout-status-pill" style="background: linear-gradient(135deg, #ffe0ee 0%, #fff5fa 100%); color: #801b44; border: 1px solid #e89ec0;">
															<i class="bi bi-door-open"></i>
															<span>{{ $item->status }}</span>
														</span>
													@elseif (str_contains($statusCheckout, 'menunggu'))
														<span class="macalie-checkout-status-pill" style="background: linear-gradient(135deg, #fff3a1 0%, #fffbe0 100%); color: #801b44; border: 1px solid #e7c24b;">
															<i class="bi bi-hourglass-split"></i>
															<span>{{ $item->status }}</span>
														</span>
													@else
														<span class="macalie-checkout-status-pill" style="background: linear-gradient(135deg, #ffe6f1 0%, #fffbe0 100%); color: #801b44; border: 1px solid #e89ec0;">
															<i class="bi bi-info-circle"></i>
															<span>{{ $item->status }}</span>
														</span>
													@endif
												</td>
												<td>
													<div class="d-flex flex-nowrap justify-content-center align-items-center gap-1">
														<a href="{{ route('admin.checkout.detail', $item->id) }}" class="btn btn-sm fw-semibold text-nowrap macalie-checkout-btn-process">
															<i class="bi bi-box-arrow-right"></i> Check-Out
														</a>
														<form action="{{ route('admin.checkout.destroy', $item->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Hapus data check-out ini?')">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-sm fw-semibold text-nowrap macalie-checkout-btn-delete">
																<i class="bi bi-trash"></i> Delete
															</button>
														</form>
													</div>
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="7" class="text-center py-4" style="color: #7c6773;">Belum ada data check-out.</td>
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
		<!-- END CHECKOUT TABLE -->
@endsection