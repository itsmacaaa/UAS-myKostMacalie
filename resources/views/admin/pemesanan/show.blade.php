@extends('layout.admin')

@section('title', 'Booking Details - MACALIE')
@section('subtitle', 'Informasi lengkap pemesanan kamar dan pembaruan status')

@section('content')
		<!-- START MACALIE LUXURY ADMIN PEMESANAN DETAIL STYLES -->
		<style>
			.macalie-pemesanan-detail-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.85) 0%, transparent 48%),
					radial-gradient(circle at bottom left, rgba(255, 224, 238, 0.75) 0%, transparent 52%),
					linear-gradient(135deg, #fffafd 0%, #fff2f8 52%, #ffe4f0 100%);
				border: 1.5px solid #f2b6d2;
				border-radius: 22px;
				box-shadow: 0 16px 36px rgba(217, 43, 121, 0.1), inset 0 0 0 1px rgba(255, 251, 224, 0.9);
			}

			.macalie-pemesanan-detail-badge {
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

			.macalie-pemesanan-detail-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-pemesanan-detail-card {
				background:
					radial-gradient(circle at top left, rgba(255, 251, 224, 0.85) 0%, transparent 42%),
					linear-gradient(160deg, #fffdf6 0%, #fff8fa 55%, #fff0f6 100%);
				border: 1.5px solid #f0cf62 !important;
				border-radius: 22px !important;
				color: #801b44;
				box-shadow: 0 16px 36px rgba(217, 43, 121, 0.09), 0 0 0 4px rgba(255, 246, 250, 0.82);
			}

			.macalie-pemesanan-detail-hero-strip {
				background: linear-gradient(120deg, #ffe6f1 0%, #fff7cc 55%, #fffdf2 100%);
				border: 1px solid #f2c4d9;
				border-radius: 16px;
			}

			.macalie-pemesanan-detail-form-box {
				background: linear-gradient(180deg, #fffef8 0%, #fff7fa 100%);
				border: 1px solid #edd073;
				border-radius: 16px;
			}

			.macalie-pemesanan-detail-select {
				background-color: #fffafd !important;
				border: 1.5px solid #f0b8d2 !important;
				color: #5c2842 !important;
				border-radius: 12px !important;
				padding-block: 0.6rem !important;
				font-weight: 500;
				transition: all 0.2s ease;
			}

			.macalie-pemesanan-detail-select:focus {
				background-color: #ffffff !important;
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.7) !important;
			}

			.macalie-pemesanan-detail-btn-back {
				background: linear-gradient(135deg, #ffe3f0 0%, #fff9fc 100%) !important;
				border: 1px solid #e698bc !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				box-shadow: 0 6px 14px rgba(217, 43, 121, 0.08);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-pemesanan-detail-btn-back:hover {
				background: linear-gradient(135deg, #fffbe0 0%, #fff0a8 100%) !important;
				border-color: #e7c24b !important;
				color: #801b44 !important;
				transform: translateY(-1px);
				box-shadow: 0 8px 18px rgba(231, 194, 75, 0.22);
			}

			.macalie-pemesanan-detail-btn-save {
				background: linear-gradient(135deg, #c81d6d 0%, #e83e8c 55%, #f062a4 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 10px 22px rgba(217, 43, 121, 0.24);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-pemesanan-detail-btn-save:hover {
				transform: translateY(-1px);
				box-shadow: 0 14px 26px rgba(217, 43, 121, 0.32);
			}

			.macalie-pemesanan-detail-table-wrap {
				border-radius: 16px;
				overflow: hidden;
				border: 1.5px solid #ecc963;
				box-shadow: 0 8px 20px rgba(152, 21, 97, 0.05);
			}

			.macalie-pemesanan-detail-table {
				background-color: #fffef9 !important;
				color: #5c3b4c !important;
				border-color: #f2d680 !important;
			}

			.macalie-pemesanan-detail-table th {
				background: linear-gradient(135deg, #ffe2f0 0%, #fff4b0 100%) !important;
				border-color: #ebc2d6 !important;
				color: #801b44 !important;
				font-weight: 700;
				padding-block: 0.85rem !important;
			}

			.macalie-pemesanan-detail-table td {
				border-color: #f3dc94 !important;
				padding-block: 0.85rem !important;
			}

			.macalie-pemesanan-detail-table tbody tr:hover td {
				background-color: #fff6fa !important;
			}

			.macalie-pemesanan-detail-status-pill {
				display: inline-flex;
				align-items: center;
				gap: 0.35rem;
				padding: 0.42rem 0.95rem;
				border-radius: 9999px;
				font-size: 0.8rem;
				font-weight: 700;
				letter-spacing: 0.02em;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN PEMESANAN DETAIL STYLES -->

		<!-- START PEMESANAN DETAIL ALERT -->
		<section class="pemesanan_detail_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN DETAIL ALERT -->

		<!-- START PEMESANAN DETAIL HEADER -->
		<section class="pemesanan_detail_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-pemesanan-detail-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-pemesanan-detail-badge mb-2">
									<i class="bi bi-gem"></i>
									<span>MACALIE · BOOKING INFORMATION</span>
								</span>
								<h4 class="macalie-pemesanan-detail-title fw-bold mb-1">Booking Details</h4>
								<p class="mb-0 small" style="color: #7c6773;">Informasi lengkap mengenai pemesanan kamar dan status reservasi penghuni.</p>
							</div>

							<a href="{{ route('admin.pemesanan.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-pemesanan-detail-btn-back">
								<i class="bi bi-arrow-left"></i>Back
							</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN DETAIL HEADER -->

		<!-- START PEMESANAN INFO CARD -->
		<section class="pemesanan_detail_info_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-pemesanan-detail-card text-start">
							<div class="macalie-pemesanan-detail-hero-strip p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
								<div>
									<span class="macalie-pemesanan-detail-badge mb-1">
										<i class="bi bi-ticket-perforated"></i>
										<span>Booking Code</span>
									</span>
									<h5 class="macalie-pemesanan-detail-title fw-bold mb-0">{{ $pemesanan->kode_booking }}</h5>
								</div>

								<div class="text-sm-end">
									<div class="small fw-semibold" style="color: #801b44;">Total Rental</div>
									<div class="fs-5 fw-bold macalie-pemesanan-detail-title">
										Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}
									</div>
								</div>
							</div>

							<div class="table-responsive macalie-pemesanan-detail-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-pemesanan-detail-table">
									<tbody>
										<tr>
											<th width="220">Kode Booking</th>
											<td class="fw-bold" style="color: #801b44;">{{ $pemesanan->kode_booking }}</td>
										</tr>
										<tr>
											<th>Penyewa</th>
											<td class="fw-semibold" style="color: #801b44;">{{ $pemesanan->user->name }}</td>
										</tr>
										<tr>
											<th>Kamar</th>
											<td class="fw-semibold" style="color: #801b44;">{{ $pemesanan->kamar->nama_kamar }}</td>
										</tr>
										<tr>
											<th>Tanggal Mulai</th>
											<td>{{ $pemesanan->tanggal_mulai->format('d-m-Y') }}</td>
										</tr>
										<tr>
											<th>Durasi</th>
											<td>{{ $pemesanan->durasi_bulan }} Bulan</td>
										</tr>
										<tr>
											<th>Tanggal Selesai</th>
											<td>{{ $pemesanan->tanggal_selesai->format('d-m-Y') }}</td>
										</tr>
										<tr>
											<th>Total</th>
											<td class="fw-bold" style="color: #801b44;">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
										</tr>
										<tr>
											<th>Status</th>
											<td>
												@php $statusPemesanan = strtolower((string) $pemesanan->status); @endphp
												@if ($statusPemesanan === 'selesai')
													<span class="macalie-pemesanan-detail-status-pill" style="background: linear-gradient(135deg, #fffbe0 0%, #fff0a8 100%); color: #801b44; border: 1px solid #e7c24b;">
														<i class="bi bi-check2-circle"></i>
														<span>{{ $pemesanan->status }}</span>
													</span>
												@elseif (in_array($statusPemesanan, ['check_in', 'check-in']))
													<span class="macalie-pemesanan-detail-status-pill" style="background: linear-gradient(135deg, #ffe0ee 0%, #fff5fa 100%); color: #801b44; border: 1px solid #e89ec0;">
														<i class="bi bi-door-open"></i>
														<span>{{ $pemesanan->status }}</span>
													</span>
												@elseif (in_array($statusPemesanan, ['siap_check_in', 'siap check-in', 'siap check in']))
													<span class="macalie-pemesanan-detail-status-pill" style="background: linear-gradient(135deg, #fff3a1 0%, #fffbe0 100%); color: #801b44; border: 1px solid #e7c24b;">
														<i class="bi bi-stars"></i>
														<span>Siap Check-In</span>
													</span>
												@elseif ($statusPemesanan === 'menunggu_pembayaran')
													<span class="macalie-pemesanan-detail-status-pill" style="background: linear-gradient(135deg, #fff6b8 0%, #ffe6f1 100%); color: #801b44; border: 1px solid #e7c24b;">
														<i class="bi bi-hourglass-split"></i>
														<span>{{ $pemesanan->status }}</span>
													</span>
												@elseif ($statusPemesanan === 'dibatalkan')
													<span class="macalie-pemesanan-detail-status-pill" style="background: linear-gradient(135deg, #981561 0%, #c81d6d 100%); color: #fffbe0; border: 1px solid #ffd8e8;">
														<i class="bi bi-x-circle"></i>
														<span>{{ $pemesanan->status }}</span>
													</span>
												@else
													<span class="macalie-pemesanan-detail-status-pill" style="background: linear-gradient(135deg, #ffe6f1 0%, #fffbe0 100%); color: #801b44; border: 1px solid #e89ec0;">
														<i class="bi bi-info-circle"></i>
														<span>{{ $pemesanan->status }}</span>
													</span>
												@endif
											</td>
										</tr>
										<tr>
											<th>Catatan</th>
											<td>{{ $pemesanan->catatan ?: '-' }}</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN INFO CARD -->

		<!-- START PEMESANAN UPDATE STATUS CARD -->
		<section class="pemesanan_detail_status_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-pemesanan-detail-card text-start">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-pemesanan-detail-badge mb-1">
										<i class="bi bi-sliders"></i>
										<span>	ADMIN ACTIONS</span>
									</span>
									<h5 class="macalie-pemesanan-detail-title fw-bold mb-0">Update Booking Status</h5>
								</div>
							</div>

							<form action="{{ route('admin.pemesanan.updateStatus', $pemesanan->id) }}" method="POST" class="m-0">
								@csrf
								@method('PUT')

								<div class="p-3 p-md-4 macalie-pemesanan-detail-form-box mb-4">
									<label for="status" class="form-label fw-semibold" style="color: #801b44;">Booking Status</label>
									<select name="status" id="status" class="form-select macalie-pemesanan-detail-select">
										<option value="menunggu_pembayaran" {{ $pemesanan->status === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu Pembayaran</option>
										<option value="siap_check_in" {{ $pemesanan->status === 'siap_check_in' ? 'selected' : '' }}>Siap Check-In</option>
										<option value="check_in" {{ $pemesanan->status === 'check_in' ? 'selected' : '' }}>Check-In</option>
										<option value="selesai" {{ $pemesanan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
										<option value="dibatalkan" {{ $pemesanan->status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
									</select>
								</div>

								<div class="d-flex flex-nowrap align-items-center gap-2">
									<button type="submit" class="btn btn-sm fw-semibold text-nowrap px-4 py-2 macalie-pemesanan-detail-btn-save">
										<i class="bi bi-check-lg"></i> Save Changes
									</button>
									<a href="{{ route('admin.pemesanan.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-pemesanan-detail-btn-back">Back</a>
								</div>
							</form>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PEMESANAN UPDATE STATUS CARD -->
@endsection