@extends('layout.admin')

@section('title', 'Room Details - MACALIE')
@section('subtitle', 'Informasi lengkap data kamar')

@section('content')
		<!-- START MACALIE LUXURY ADMIN KAMAR DETAIL STYLES -->
		<style>
			.macalie-kamar-detail-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-kamar-detail-badge {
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

			.macalie-kamar-detail-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-kamar-detail-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-kamar-detail-btn-edit {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				box-shadow: 0 6px 16px rgba(217, 43, 121, 0.12);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-kamar-detail-btn-edit:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
				transform: translateY(-1px);
			}

			.macalie-kamar-detail-btn-back {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-kamar-detail-btn-back:hover {
				background: linear-gradient(135deg, #fffbe0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}

			.macalie-kamar-detail-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-kamar-detail-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-kamar-detail-table th {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-kamar-detail-table td {
				border-color: #f4d982 !important;
			}

			.macalie-kamar-detail-photo {
				max-width: 240px;
				max-height: 180px;
				object-fit: cover;
				border-radius: 14px;
				border: 2px solid #f3c2d9;
				box-shadow: 0 8px 20px rgba(217, 43, 121, 0.12), 0 0 0 4px rgba(255, 251, 224, 0.85);
				background-color: #ffffff;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN KAMAR DETAIL STYLES -->

		<!-- START KAMAR DETAIL ALERT -->
		<section class="kamar_detail_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR DETAIL ALERT -->

		<!-- START KAMAR DETAIL HEADER -->
		<section class="kamar_detail_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-kamar-detail-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-kamar-detail-badge mb-2">
									<i class="bi bi-stars"></i>
									<span>MACALIE · ROOM OVERVIEW</span>
								</span>
								<h4 class="macalie-kamar-detail-title fw-bold mb-1">Room Details</h4>
								<p class="mb-0 small" style="color: #7c6773;">Informasi lengkap data kamar.</p>
							</div>

							<div class="d-flex flex-nowrap align-items-center gap-2">
								<a href="{{ route('admin.kamar.edit', $kamar) }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-kamar-detail-btn-edit">
									<i class="bi bi-pencil"></i> Edit
								</a>
								<a href="{{ route('admin.kamar.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-kamar-detail-btn-back">
									<i class="bi bi-arrow-left"></i> Back
								</a>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR DETAIL HEADER -->

		<!-- START KAMAR DETAIL CARD -->
		<section class="kamar_detail_card_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-kamar-detail-card text-start">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-kamar-detail-badge mb-1">ROOM INFORMATION</span>
									<h5 class="macalie-kamar-detail-title fw-bold mb-0">{{ $kamar->nama_kamar }}</h5>
								</div>
							</div>

							<div class="table-responsive macalie-kamar-detail-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-kamar-detail-table">
									<tbody>
										<tr>
											<th width="220">Foto Kamar</th>
											<td>
												@if ($kamar->foto)
													<img src="{{ asset('assetsAdmin/img/' . $kamar->foto) }}" alt="{{ $kamar->nama_kamar }}" class="macalie-kamar-detail-photo">
												@else
													<span class="badge rounded-pill px-3 py-2" style="background-color: #ffe0ee; color: #801b44; border: 1px solid #f0b6d1;">No Image</span>
												@endif
											</td>
										</tr>
										<tr>
											<th width="220">Kategori</th>
											<td class="fw-semibold" style="color: #801b44;">{{ $kamar->kategori?->nama_kategori ?? '-' }}</td>
										</tr>
										<tr>
											<th>Nama Kamar</th>
											<td class="fw-bold" style="color: #801b44;">{{ $kamar->nama_kamar }}</td>
										</tr>
										<tr>
											<th>Harga / Bulan</th>
											<td class="fw-semibold" style="color: #801b44;">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</td>
										</tr>
										<tr>
											<th>Stok</th>
											<td>
												@if ((int) $kamar->stok > 0)
													<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">
														{{ $kamar->stok }}
													</span>
												@else
													<span class="badge rounded-pill px-3 py-2" style="background-color: #981561; color: #fffbe0; border: 1px solid #ffd8e8;">
														{{ $kamar->stok }}
													</span>
												@endif
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR DETAIL CARD -->
@endsection