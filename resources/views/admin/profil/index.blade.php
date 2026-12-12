@extends('layout.admin')

@section('title', 'Admin Profile - MACALIE')
@section('content')
		<!-- START MACALIE LUXURY ADMIN PROFIL INDEX STYLES -->
		<style>
			.macalie-profil-index-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-profil-index-badge {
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

			.macalie-profil-index-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-profil-index-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-profil-index-summary {
				background-color: #fffdf5;
				border: 1px solid #f3d66b;
				border-radius: 16px;
			}

			.macalie-profil-index-avatar {
				width: 58px;
				height: 58px;
				border-radius: 50%;
				background: linear-gradient(135deg, #d92b79 0%, #981561 100%);
				border: 2px solid #ffe885;
				color: #fffbe0;
				font-family: 'Playfair Display', Georgia, serif;
				font-size: 22px;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.18);
			}

			.macalie-profil-index-btn-edit {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.2);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-profil-index-btn-edit:hover {
				transform: translateY(-1px);
				box-shadow: 0 12px 22px rgba(217, 43, 121, 0.28);
			}

			.macalie-profil-index-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-profil-index-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-profil-index-table th {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-profil-index-table td {
				border-color: #f4d982 !important;
			}

			.macalie-profil-index-table tbody tr:hover {
				background-color: #fff6fa !important;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN PROFIL INDEX STYLES -->

		<!-- START PROFIL INDEX ALERT -->
		<section class="profil_index_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PROFIL INDEX ALERT -->

		<!-- START PROFIL INDEX HEADER -->
		<section class="profil_index_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-profil-index-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-profil-index-badge mb-2">
									<i class="bi bi-person-badge"></i>
									<span>MACALIE · ADMIN PROFILE</span>
								</span>
								<h4 class="macalie-profil-index-title fw-bold mb-1">Admin Profile</h4>
								<p class="mb-0 small" style="color: #7c6773;">Informasi akun pengelola utama Kost MACALIE.</p>
							</div>
							<a href="{{ route('admin.profil.edit') }}" class="btn btn-sm fw-semibold px-3 py-2 text-nowrap macalie-profil-index-btn-edit">
								<i class="bi bi-pencil-square"></i> Edit Profil
							</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PROFIL INDEX HEADER -->

		<!-- START PROFIL INDEX CARD -->
		<section class="profil_index_card_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-profil-index-card text-start">
							<div class="d-flex align-items-center gap-3 mb-4 p-3 macalie-profil-index-summary">
								<div class="d-flex align-items-center justify-content-center fw-bold flex-shrink-0 macalie-profil-index-avatar">
									{{ strtoupper(substr($admin->name ?? 'A', 0, 1)) }}
								</div>
								<div>
									<span class="macalie-profil-index-badge mb-1">ACTIVE ACCOUNT</span>
									<h5 class="macalie-profil-index-title fw-bold mb-1">{{ $admin->name }}</h5>
									<div class="small fw-semibold" style="color: #801b44;">{{ $admin->role }}</div>
									<div class="small" style="color: #7c6773;">{{ $admin->email }}</div>
								</div>
							</div>

							<div class="table-responsive macalie-profil-index-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-profil-index-table">
									<tbody>
										<tr>
											<th width="200">Nama</th>
											<td class="fw-semibold" style="color: #801b44;">{{ $admin->name }}</td>
										</tr>
										<tr>
											<th>Email</th>
											<td style="color: #5c3b4c;">{{ $admin->email }}</td>
										</tr>
										<tr>
											<th>Role</th>
											<td>
												<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">{{ $admin->role }}</span>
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
		<!-- END PROFIL INDEX CARD -->
@endsection