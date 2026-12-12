@extends('layout.admin')

@section('title', 'Category Details - MACALIE')

@section('content')
		<!-- START MACALIE LUXURY ADMIN KATEGORI DETAIL STYLES -->
		<style>
			.macalie-kategori-detail-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-kategori-detail-badge {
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

			.macalie-kategori-detail-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-kategori-detail-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-kategori-detail-btn-edit {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				box-shadow: 0 6px 16px rgba(217, 43, 121, 0.12);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-kategori-detail-btn-edit:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
				transform: translateY(-1px);
			}

			.macalie-kategori-detail-btn-back {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-kategori-detail-btn-back:hover {
				background: linear-gradient(135deg, #fffbe0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}

			.macalie-kategori-detail-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-kategori-detail-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-kategori-detail-table thead tr {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-kategori-detail-table th {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-kategori-detail-table td {
				border-color: #f4d982 !important;
			}

			.macalie-kategori-detail-table tbody tr:hover {
				background-color: #fff6fa !important;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN KATEGORI DETAIL STYLES -->

		@php
			$daftarKamar = $kategori->kamar ?? collect();
			$statusKategori = strtolower((string) ($kategori->status ?? 'aktif'));
		@endphp

		<!-- START KATEGORI DETAIL ALERT -->
		<section class="kategori_detail_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KATEGORI DETAIL ALERT -->

		<!-- START KATEGORI DETAIL HEADER -->
		<section class="kategori_detail_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-kategori-detail-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-kategori-detail-badge mb-2">
									<i class="bi bi-tags"></i>
									<span>MACALIE · CATEGORY OVERVIEW</span>
								</span>
								<h4 class="macalie-kategori-detail-title fw-bold mb-1">Category Details</h4>
								<p class="mb-0 small" style="color: #7c6773;">Informasi lengkap kategori dan daftar kamar terkait.</p>
							</div>

							<div class="d-flex flex-nowrap align-items-center gap-2">
								<a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-kategori-detail-btn-edit">
									<i class="bi bi-pencil-square"></i> Edit
								</a>
								<a href="{{ route('admin.kategori.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-kategori-detail-btn-back">
									<i class="bi bi-arrow-left"></i> Back
								</a>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KATEGORI DETAIL HEADER -->

		<!-- START KATEGORI INFO CARD -->
		<section class="kategori_detail_info_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-kategori-detail-card text-start">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-kategori-detail-badge mb-1">CATEGORY INFORMATION</span>
									<h5 class="macalie-kategori-detail-title fw-bold mb-0">{{ $kategori->nama_kategori }}</h5>
								</div>
							</div>

							<div class="table-responsive macalie-kategori-detail-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-kategori-detail-table">
									<tbody>
										<tr>
											<th width="220">Nama Kategori</th>
											<td class="fw-bold" style="color: #801b44;">{{ $kategori->nama_kategori }}</td>
										</tr>
										<tr>
											<th>Deskripsi</th>
											<td style="color: #5c3b4c;">{{ $kategori->deskripsi ?: '-' }}</td>
										</tr>
										@if (!is_null($kategori->status))
											<tr>
												<th>Status</th>
												<td>
													@if ($statusKategori === 'aktif')
														<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">
															Aktif
														</span>
													@else
														<span class="badge rounded-pill px-3 py-2" style="background-color: #ffe0ee; color: #801b44; border: 1px solid #e89ec0;">
															{{ ucfirst($kategori->status) }}
														</span>
													@endif
												</td>
											</tr>
										@endif
									</tbody>
								</table>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KATEGORI INFO CARD -->

		<!-- START KATEGORI KAMAR LIST CARD -->
		<section class="kategori_detail_kamar_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-kategori-detail-card text-start">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-kategori-detail-badge mb-1">REGISTERED ROOMS</span>
									<h5 class="macalie-kategori-detail-title fw-bold mb-0">
										Room List ({{ $daftarKamar->count() }})
									</h5>
								</div>
							</div>

							<div class="table-responsive macalie-kategori-detail-table-wrap">
								<table class="table table-bordered table-hover align-middle mb-0 macalie-kategori-detail-table">
									<thead>
										<tr>
											<th width="70">No</th>
											<th>Nama Kamar</th>
											<th>Harga / Bulan</th>
											<th width="120">Stok</th>
										</tr>
									</thead>
									<tbody>
										@forelse ($daftarKamar as $index => $itemKamar)
											<tr>
												<td>{{ $index + 1 }}</td>
												<td class="fw-semibold" style="color: #801b44;">{{ $itemKamar->nama_kamar }}</td>
												<td style="color: #5c3b4c;">
													Rp {{ number_format($itemKamar->harga_bulanan ?? ($itemKamar->harga ?? 0), 0, ',', '.') }}
												</td>
												<td>
													@php $stokItem = (int) ($itemKamar->stok ?? 0); @endphp
													@if ($stokItem > 0)
														<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">
															{{ $stokItem }}
														</span>
													@else
														<span class="badge rounded-pill px-3 py-2" style="background-color: #981561; color: #fffbe0; border: 1px solid #ffd8e8;">
															{{ $stokItem }}
														</span>
													@endif
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="4" class="text-center py-4" style="color: #7c6773;">
													Belum ada kamar pada kategori ini.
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
		<!-- END KATEGORI KAMAR LIST CARD -->
@endsection