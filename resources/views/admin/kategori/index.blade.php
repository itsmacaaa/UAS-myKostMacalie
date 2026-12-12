@extends('layout.admin')

@section('title', 'Room Categories - MACALIE')
@section('subtitle', 'Kelola jenis kategori kamar beserta deskripsi dan statusnya')

@section('content')
		<!-- START MACALIE LUXURY ADMIN KATEGORI STYLES -->
		<style>
			.macalie-kategori-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-kategori-badge {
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

			.macalie-kategori-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-kategori-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-kategori-btn-add {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.2);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-kategori-btn-add:hover {
				transform: translateY(-1px);
				box-shadow: 0 12px 22px rgba(217, 43, 121, 0.28);
			}

			.macalie-kategori-search {
				min-width: 235px;
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-left: 0.9rem !important;
			}

			.macalie-kategori-search:focus {
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-kategori-btn-search {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-inline: 0.9rem !important;
			}

			.macalie-kategori-btn-search:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-kategori-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-kategori-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-kategori-table thead tr {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-kategori-table thead th {
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-kategori-table tbody tr:hover {
				background-color: #fff6fa !important;
			}

			.macalie-kategori-btn-detail {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-kategori-btn-detail:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-kategori-btn-edit {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-kategori-btn-edit:hover {
				background: linear-gradient(135deg, #f3d66b 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-kategori-btn-delete {
				background: linear-gradient(135deg, #981561 0%, #c81d6d 100%) !important;
				border: 1px solid #ffd8e8 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-kategori-btn-delete:hover {
				background: linear-gradient(135deg, #740f49 0%, #a51658 100%) !important;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN KATEGORI STYLES -->

		<!-- START KATEGORI ALERT -->
		<section class="kategori_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KATEGORI ALERT -->

		<!-- START KATEGORI HEADER -->
		<section class="kategori_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-kategori-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div>
								<span class="macalie-kategori-badge mb-2">
									<i class="bi bi-tags"></i>
									<span>MACALIE · ROOM CATEGORIES</span>
								</span>
								<h4 class="macalie-kategori-title fw-bold mb-1">Room Categories</h4>
								<p class="mb-0 small" style="color: #7c6773;">Kelola jenis kategori kamar beserta deskripsi dan statusnya.</p>
							</div>
							<a href="{{ route('admin.kategori.create') }}" class="btn btn-sm fw-semibold px-3 py-2 text-nowrap macalie-kategori-btn-add">
								+ Add Category
							</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KATEGORI HEADER -->

		<!-- START KATEGORI TABLE -->
		<section class="kategori_table_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-kategori-card">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-kategori-badge mb-1">CATEGORY OVERVIEW</span>
									<h5 class="macalie-kategori-title fw-bold mb-0">Room Categories</h5>
								</div>

								<form action="{{ route('admin.kategori.index') }}" method="GET" class="d-flex flex-nowrap align-items-center gap-2">
									<input
										type="text"
										name="search"
										value="{{ $search ?? request('search') }}"
										class="form-control form-control-sm macalie-kategori-search"
										placeholder="Cari nama kategori, deskripsi, status..."
									>
									<button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1 text-nowrap macalie-kategori-btn-search">
										<i class="bi bi-search"></i>
										<span>Search</span>
									</button>
								</form>
							</div>

							<div class="table-responsive macalie-kategori-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-kategori-table">
									<thead>
										<tr>
											<th style="width: 60px;">No</th>
											<th>Nama Kategori</th>
											<th>Deskripsi</th>
											<th style="width: 130px;">Jumlah Kamar</th>
											<th style="width: 120px;">Status</th>
											<th style="width: 240px;">Aksi</th>
										</tr>
									</thead>
									<tbody>
										@forelse ($kategori as $item)
											<tr>
												<td>{{ $loop->iteration }}</td>
												<td class="fw-bold" style="color: #801b44;">{{ $item->nama_kategori }}</td>
												<td>{{ $item->deskripsi ?? '-' }}</td>
												<td>{{ $item->kamar_count ?? $item->kamar->count() }}</td>
												<td>
													@if (($item->status ?? 'aktif') === 'aktif')
														<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">Aktif</span>
													@else
														<span class="badge rounded-pill px-3 py-2" style="background-color: #ffe0ee; color: #801b44; border: 1px solid #e89ec0;">Nonaktif</span>
													@endif
												</td>
												<td>
													<div class="d-flex flex-nowrap justify-content-center align-items-center gap-1">
														<a href="{{ route('admin.kategori.show', $item) }}" class="btn btn-sm fw-semibold text-nowrap macalie-kategori-btn-detail">
															<i class="bi bi-eye"></i> View Details
														</a>
														<a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-sm fw-semibold text-nowrap macalie-kategori-btn-edit">
															<i class="bi bi-pencil-square"></i> Edit
														</a>
														<form action="{{ route('admin.kategori.destroy', $item) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Hapus kategori ini?')">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-sm fw-semibold text-nowrap macalie-kategori-btn-delete">
																<i class="bi bi-trash"></i> Delete
															</button>
														</form>
													</div>
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="6" class="text-center py-3" style="color: #7c6773;">Belum ada data kategori kamar.</td>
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
		<!-- END KATEGORI TABLE -->
@endsection