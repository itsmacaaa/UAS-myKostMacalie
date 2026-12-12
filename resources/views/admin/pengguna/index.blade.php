@extends('layout.admin')

@section('title', 'User Management - MACALIE')
@section('subtitle', 'Kelola akun admin dan penghuni kost MACALIE')

@section('content')
		<!-- START MACALIE LUXURY ADMIN PENGGUNA STYLES -->
		<style>
			.macalie-pengguna-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-pengguna-badge {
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

			.macalie-pengguna-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-pengguna-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-pengguna-btn-add {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.2);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-pengguna-btn-add:hover {
				transform: translateY(-1px);
				box-shadow: 0 12px 22px rgba(217, 43, 121, 0.28);
			}

			.macalie-pengguna-search {
				min-width: 235px;
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-left: 0.9rem !important;
			}

			.macalie-pengguna-search:focus {
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-pengguna-btn-search {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-inline: 0.9rem !important;
			}

			.macalie-pengguna-btn-search:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-pengguna-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-pengguna-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-pengguna-table thead tr {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-pengguna-table thead th {
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-pengguna-table tbody tr:hover {
				background-color: #fff6fa !important;
			}

			.macalie-pengguna-btn-detail {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-pengguna-btn-detail:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-pengguna-btn-edit {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-pengguna-btn-edit:hover {
				background: linear-gradient(135deg, #f3d66b 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-pengguna-btn-delete {
				background: linear-gradient(135deg, #981561 0%, #c81d6d 100%) !important;
				border: 1px solid #ffd8e8 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-pengguna-btn-delete:hover {
				background: linear-gradient(135deg, #740f49 0%, #a51658 100%) !important;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN PENGGUNA STYLES -->

		<!-- START PENGGUNA ALERT -->
		<section class="pengguna_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA ALERT -->

		<!-- START PENGGUNA HEADER -->
		<section class="pengguna_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-pengguna-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div>
								<span class="macalie-pengguna-badge mb-2">
									<i class="bi bi-people"></i>
									<span>MACALIE · ACCOUNTS & RESIDENTS</span>
								</span>
								<h4 class="macalie-pengguna-title fw-bold mb-1">User Management</h4>
								<p class="mb-0 small" style="color: #7c6773;">Kelola akun admin dan penghuni kost MACALIE.</p>
							</div>
							<a href="{{ route('admin.pengguna.create') }}" class="btn btn-sm fw-semibold px-3 py-2 text-nowrap macalie-pengguna-btn-add">
								+ Add User
							</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA HEADER -->

		<!-- START PENGGUNA TABLE -->
		<section class="pengguna_table_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-pengguna-card">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-pengguna-badge mb-1">ACCOUNT DIRECTORY</span>
									<h5 class="macalie-pengguna-title fw-bold mb-0">User List</h5>
								</div>

								<form action="{{ route('admin.pengguna.index') }}" method="GET" class="d-flex flex-nowrap align-items-center gap-2">
									<input
										type="text"
										name="search"
										value="{{ $search ?? request('search') }}"
										class="form-control form-control-sm macalie-pengguna-search"
										placeholder="Cari nama, email, status..."
									>
									<button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1 text-nowrap macalie-pengguna-btn-search">
										<i class="bi bi-search"></i>
										<span>Search</span>
									</button>
								</form>
							</div>

							<div class="table-responsive macalie-pengguna-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-pengguna-table">
									<thead>
										<tr>
											<th style="width: 60px;">No</th>
											<th>Nama</th>
											<th>Email</th>
											<th style="width: 120px;">Status</th>
											<th style="width: 240px;">Aksi</th>
										</tr>
									</thead>
									<tbody>
										@forelse ($pengguna as $user)
											<tr>
												<td>{{ $loop->iteration }}</td>
												<td class="fw-bold" style="color: #801b44;">{{ $user->name }}</td>
												<td>{{ $user->email }}</td>
												<td>
													@php $statusPengguna = strtolower((string) ($user->status ?? 'aktif')); @endphp
													@if ($statusPengguna === 'aktif')
														<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">aktif</span>
													@else
														<span class="badge rounded-pill px-3 py-2" style="background-color: #ffe0ee; color: #801b44; border: 1px solid #e89ec0;">{{ $user->status }}</span>
													@endif
												</td>
												<td>
													<div class="d-flex flex-nowrap justify-content-center align-items-center gap-1">
														<a href="{{ route('admin.pengguna.show', $user) }}" class="btn btn-sm fw-semibold text-nowrap macalie-pengguna-btn-detail">
															<i class="bi bi-eye"></i> View Details
														</a>
														<a href="{{ route('admin.pengguna.edit', $user) }}" class="btn btn-sm fw-semibold text-nowrap macalie-pengguna-btn-edit">
															<i class="bi bi-pencil-square"></i> Edit
														</a>
														<form action="{{ route('admin.pengguna.destroy', $user) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Hapus pengguna ini?')">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-sm fw-semibold text-nowrap macalie-pengguna-btn-delete">
																<i class="bi bi-trash"></i> Delete
															</button>
														</form>
													</div>
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="5" class="text-center py-3" style="color: #7c6773;">Belum ada data pengguna.</td>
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
		<!-- END PENGGUNA TABLE -->
@endsection