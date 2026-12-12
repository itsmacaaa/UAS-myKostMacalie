@extends('layout.admin')

@section('title', 'User Details - MACALIE')
@section('content')
		<!-- START MACALIE LUXURY ADMIN PENGGUNA DETAIL STYLES -->
		<style>
			.macalie-pengguna-detail-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-pengguna-detail-badge {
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

			.macalie-pengguna-detail-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-pengguna-detail-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-pengguna-detail-btn-edit {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				box-shadow: 0 6px 16px rgba(217, 43, 121, 0.12);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-pengguna-detail-btn-edit:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
				transform: translateY(-1px);
			}

			.macalie-pengguna-detail-btn-back {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-pengguna-detail-btn-back:hover {
				background: linear-gradient(135deg, #fffbe0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}

			.macalie-pengguna-detail-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-pengguna-detail-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-pengguna-detail-table th {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-pengguna-detail-table td {
				border-color: #f4d982 !important;
			}

			.macalie-pengguna-detail-table tbody tr:hover {
				background-color: #fff6fa !important;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN PENGGUNA DETAIL STYLES -->

		@php
			$statusPengguna = strtolower((string) ($pengguna->status ?? 'aktif'));
		@endphp

		<!-- START PENGGUNA DETAIL ALERT -->
		<section class="pengguna_detail_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA DETAIL ALERT -->

		<!-- START PENGGUNA DETAIL HEADER -->
		<section class="pengguna_detail_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-pengguna-detail-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-pengguna-detail-badge mb-2">
									<i class="bi bi-person-vcard"></i>
									<span>MACALIE · ACCOUNT PROFILE</span>
								</span>
								<h4 class="macalie-pengguna-detail-title fw-bold mb-1">User Details</h4>
								<p class="mb-0 small" style="color: #7c6773;">Informasi lengkap akun pengguna kost.</p>
							</div>

							<div class="d-flex flex-nowrap align-items-center gap-2">
								<a href="{{ route('admin.pengguna.edit', $pengguna) }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-pengguna-detail-btn-edit">
									<i class="bi bi-pencil-square"></i> Edit
								</a>
								<a href="{{ route('admin.pengguna.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-pengguna-detail-btn-back">
									<i class="bi bi-arrow-left"></i> Back
								</a>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA DETAIL HEADER -->

		<!-- START PENGGUNA DETAIL CARD -->
		<section class="pengguna_detail_card_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-pengguna-detail-card text-start">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-pengguna-detail-badge mb-1">USER INFORMATION</span>
									<h5 class="macalie-pengguna-detail-title fw-bold mb-0">{{ $pengguna->name }}</h5>
								</div>
							</div>

							<div class="table-responsive macalie-pengguna-detail-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-pengguna-detail-table">
									<tbody>
										<tr>
											<th width="220">Nama Lengkap</th>
											<td class="fw-bold" style="color: #801b44;">{{ $pengguna->name }}</td>
										</tr>
										<tr>
											<th>Email</th>
											<td style="color: #5c3b4c;">{{ $pengguna->email }}</td>
										</tr>
										<tr>
											<th>Nomor Telepon</th>
											<td style="color: #5c3b4c;">{{ $pengguna->no_telepon ?? ($pengguna->no_hp ?? '-') }}</td>
										</tr>
										<tr>
											<th>Tanggal Lahir</th>
											<td style="color: #5c3b4c;">
												{{ !empty($pengguna->tanggal_lahir) ? \Carbon\Carbon::parse($pengguna->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
											</td>
										</tr>
										<tr>
											<th>Alamat</th>
											<td style="color: #5c3b4c;">{{ $pengguna->alamat ?? '-' }}</td>
										</tr>
										<tr>
											<th>Pekerjaan / Instansi</th>
											<td style="color: #5c3b4c;">
												{{ $pengguna->pekerjaan_instansi ?? ($pengguna->pekerjaan ?? ($pengguna->instansi ?? '-')) }}
											</td>
										</tr>
										<tr>
											<th>Status Akun</th>
											<td>
												@if ($statusPengguna === 'aktif')
													<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">
														{{ $pengguna->status ?? 'aktif' }}
													</span>
												@else
													<span class="badge rounded-pill px-3 py-2" style="background-color: #ffe0ee; color: #801b44; border: 1px solid #e89ec0;">
														{{ $pengguna->status ?? 'aktif' }}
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
		<!-- END PENGGUNA DETAIL CARD -->
@endsection