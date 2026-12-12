@extends('layout.admin')

@section('title', 'Transaction Details - MACALIE')

@section('content')
		<!-- START MACALIE LUXURY ADMIN TRANSAKSI DETAIL STYLES -->
		<style>
			.macalie-transaksi-detail-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-transaksi-detail-badge {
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

			.macalie-transaksi-detail-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-transaksi-detail-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-transaksi-detail-box {
				background-color: #fffdf5;
				border: 1px solid #f3d66b;
				border-radius: 16px;
			}

			.macalie-transaksi-detail-select {
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #4a2d3d !important;
				border-radius: 12px !important;
				transition: all 0.2s ease;
			}

			.macalie-transaksi-detail-select:focus {
				background-color: #ffffff !important;
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-transaksi-detail-btn-back {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-transaksi-detail-btn-back:hover {
				background: linear-gradient(135deg, #fffbe0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}

			.macalie-transaksi-detail-btn-save {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.2);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-transaksi-detail-btn-save:hover {
				transform: translateY(-1px);
				box-shadow: 0 12px 22px rgba(217, 43, 121, 0.28);
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN TRANSAKSI DETAIL STYLES -->

		<!-- START TRANSAKSI DETAIL ALERT -->
		<section class="transaksi_detail_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END TRANSAKSI DETAIL ALERT -->

		<!-- START TRANSAKSI DETAIL HEADER -->
		<section class="transaksi_detail_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-transaksi-detail-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-transaksi-detail-badge mb-2">
									<i class="bi bi-credit-card me-1"></i>
									<span>MACALIE · PAYMENT DETAILS</span>
								</span>
								<h4 class="macalie-transaksi-detail-title fw-bold mb-1">Transaction Details</h4>
								<p class="mb-0 small" style="color: #7c6773;">Informasi lengkap pembayaran dan pengelolaan status transaksi penghuni.</p>
							</div>

							<a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-transaksi-detail-btn-back">
								<i class="bi bi-arrow-left me-1"></i>Back
							</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END TRANSAKSI DETAIL HEADER -->

		<!-- START TRANSAKSI DETAIL CONTENT -->
		<section class="transaksi_detail_main_area">
			<div class="container-fluid px-0">
				<div class="row g-4">
					<div class="col-lg-7 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-transaksi-detail-card text-start h-100">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-transaksi-detail-badge mb-1">PAYMENT INFORMATION</span>
									<h5 class="macalie-transaksi-detail-title fw-bold mb-0">Payment Details</h5>
								</div>

								@php
									$statusText = strtolower((string) $transaksi->status_pembayaran);
								@endphp
								@if (in_array($statusText, ['lunas', 'berhasil', 'verified', 'terverifikasi']))
									<span class="badge rounded-pill px-3 py-2 text-capitalize" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">
										{{ $transaksi->status_pembayaran }}
									</span>
								@elseif (in_array($statusText, ['gagal', 'ditolak', 'batal']))
									<span class="badge rounded-pill px-3 py-2 text-capitalize" style="background-color: #981561; color: #fffbe0; border: 1px solid #ffd8e8;">
										{{ $transaksi->status_pembayaran }}
									</span>
								@else
									<span class="badge rounded-pill px-3 py-2 text-capitalize" style="background-color: #fff3a1; color: #801b44; border: 1px solid #e7c24b;">
										{{ $transaksi->status_pembayaran }}
									</span>
								@endif
							</div>

							<div class="p-3 p-md-4 macalie-transaksi-detail-box">
								<div class="row g-3">
									<div class="col-sm-6">
										<div class="small fw-semibold" style="color: #801b44;">Kode Transaksi</div>
										<div class="fw-bold mt-1" style="color: #801b44;">{{ $transaksi->kode_transaksi }}</div>
									</div><!--- END COL -->

									<div class="col-sm-6">
										<div class="small fw-semibold" style="color: #801b44;">Kode Booking</div>
										<div class="fw-bold mt-1" style="color: #5c3b4c;">{{ $transaksi->pemesanan->kode_booking }}</div>
									</div><!--- END COL -->

									<div class="col-sm-6">
										<div class="small fw-semibold" style="color: #801b44;">Penyewa</div>
										<div class="fw-bold mt-1" style="color: #5c3b4c;">{{ $transaksi->pemesanan->user->name }}</div>
									</div><!--- END COL -->

									<div class="col-sm-6">
										<div class="small fw-semibold" style="color: #801b44;">Metode Pembayaran</div>
										<div class="fw-bold mt-1" style="color: #5c3b4c;">{{ $transaksi->metode_pembayaran }}</div>
									</div><!--- END COL -->

									<div class="col-sm-6">
										<div class="small fw-semibold" style="color: #801b44;">Nominal</div>
										<div class="fs-5 fw-bold mt-1 macalie-transaksi-detail-title">
											Rp {{ number_format($transaksi->jumlah_bayar, 0, ',', '.') }}
										</div>
									</div><!--- END COL -->

									<div class="col-sm-6">
										<div class="small fw-semibold" style="color: #801b44;">Status Pembayaran</div>
										<div class="fw-bold text-capitalize mt-1" style="color: #5c3b4c;">
											{{ $transaksi->status_pembayaran }}
										</div>
									</div><!--- END COL -->

									<div class="col-12 mt-3 pt-3" style="border-top: 1px dashed #e7c24b;">
										<div class="small fw-semibold mb-2" style="color: #801b44;">Bukti Pembayaran</div>

										@if ($transaksi->bukti_pembayaran)
											<img
												src="{{ asset('storage/' . $transaksi->bukti_pembayaran) }}"
												alt="Bukti Pembayaran"
												class="img-thumbnail d-block mb-2"
												style="max-width: 240px;"
											>
											<a href="{{ asset('storage/' . $transaksi->bukti_pembayaran) }}" target="_blank" class="btn btn-sm fw-semibold px-3 py-2 macalie-transaksi-detail-btn-save">
												Lihat Bukti
											</a>
										@else
											<div class="small" style="color: #7c6773;">Belum ada bukti pembayaran yang diunggah.</div>
										@endif
									</div><!--- END COL -->
								</div><!--- END ROW -->
							</div>
						</div>
					</div><!--- END COL -->

					<div class="col-lg-5 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-transaksi-detail-card text-start h-100">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-transaksi-detail-badge mb-1">STATUS MANAGEMENT</span>
									<h5 class="macalie-transaksi-detail-title fw-bold mb-0">Transaction Actions</h5>
								</div>
							</div>

							<div class="p-3 macalie-transaksi-detail-box">
								<form action="{{ route('admin.transaksi.updateStatus', $transaksi->id) }}" method="POST" class="m-0">
									@csrf
									@method('PUT')

									<div class="mb-3">
										<label for="status_pembayaran" class="form-label fw-semibold" style="color: #801b44;">
											Update Payment Status
										</label>
										<select
											name="status_pembayaran"
											id="status_pembayaran"
											class="form-select macalie-transaksi-detail-select"
										>
											<option value="menunggu" {{ $transaksi->status_pembayaran == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
											<option value="lunas" {{ $transaksi->status_pembayaran == 'lunas' ? 'selected' : '' }}>Lunas</option>
											<option value="gagal" {{ $transaksi->status_pembayaran == 'gagal' ? 'selected' : '' }}>Gagal</option>
										</select>
									</div>

									<div class="d-flex flex-wrap align-items-center gap-2">
										<button type="submit" class="btn btn-sm fw-semibold text-nowrap px-4 py-2 macalie-transaksi-detail-btn-save">
											Save Changes
										</button>
										<a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-transaksi-detail-btn-back">Back</a>
									</div>
								</form>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END TRANSAKSI DETAIL CONTENT -->
@endsection