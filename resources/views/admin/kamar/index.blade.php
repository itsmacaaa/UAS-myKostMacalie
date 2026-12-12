@extends('layout.admin')

@section('title', 'Our Rooms - MACALIE')

@section('content')
		<!-- START MACALIE LUXURY ADMIN KAMAR STYLES -->
		<style>
			.macalie-kamar-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-kamar-badge {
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

			.macalie-kamar-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-kamar-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-kamar-btn-add {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.2);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-kamar-btn-add:hover {
				transform: translateY(-1px);
				box-shadow: 0 12px 22px rgba(217, 43, 121, 0.28);
			}

			.macalie-kamar-search {
				min-width: 235px;
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-left: 0.9rem !important;
			}

			.macalie-kamar-search:focus {
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-kamar-btn-search {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-inline: 0.9rem !important;
			}

			.macalie-kamar-btn-search:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-kamar-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-kamar-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-kamar-table thead tr {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-kamar-table thead th {
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-kamar-table tbody tr:hover {
				background-color: #fff6fa !important;
			}

			.macalie-kamar-thumb {
				width: 65px;
				height: 65px;
				object-fit: cover;
				border-radius: 12px;
				border: 1.5px solid #f3c2d9;
				box-shadow: 0 4px 10px rgba(217, 43, 121, 0.1);
			}

			.macalie-kamar-btn-detail {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-kamar-btn-detail:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-kamar-btn-edit {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-kamar-btn-edit:hover {
				background: linear-gradient(135deg, #f3d66b 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-kamar-btn-delete {
				background: linear-gradient(135deg, #981561 0%, #c81d6d 100%) !important;
				border: 1px solid #ffd8e8 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-kamar-btn-delete:hover {
				background: linear-gradient(135deg, #740f49 0%, #a51658 100%) !important;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN KAMAR STYLES -->

		<!-- START KAMAR ALERT -->
		<section class="kamar_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR ALERT -->

		<!-- START KAMAR HEADER -->
		<section class="kamar_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-kamar-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div>
								<span class="macalie-kamar-badge mb-2">
									<i class="bi bi-door-open"></i>
									<span>MACALIE · ROOM MANAGEMENT</span>
								</span>
								<h4 class="macalie-kamar-title fw-bold mb-1">Room Management</h4>
								<p class="mb-0 small" style="color: #7c6773;">Kelola daftar kamar, kategori, harga sewa, dan ketersediaan kamar kost.</p>
							</div>
							<a href="{{ route('admin.kamar.create') }}" class="btn btn-sm fw-semibold px-3 py-2 text-nowrap macalie-kamar-btn-add">+ Add Room</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR HEADER -->

		<!-- START KAMAR TABLE -->
		<section class="kamar_table_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-kamar-card">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-kamar-badge mb-1">ROOM COLLECTION</span>
									<h5 class="macalie-kamar-title fw-bold mb-0">Room List</h5>
								</div>

								<form action="{{ route('admin.kamar.index') }}" method="GET" class="d-flex flex-nowrap align-items-center gap-2">
									<input
										type="text"
										name="search"
										value="{{ $search ?? request('search') }}"
										class="form-control form-control-sm macalie-kamar-search"
										placeholder="Cari nama kamar, kategori, status..."
									>
									<button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1 text-nowrap macalie-kamar-btn-search">
										<i class="bi bi-search"></i>
										<span>Search</span>
									</button>
								</form>
							</div>

							<div class="table-responsive macalie-kamar-table-wrap">
								<table class="table table-bordered table-hover align-middle mb-0 macalie-kamar-table">
									<thead>
										<tr>
											<th style="width: 60px;">No</th>
											<th style="width: 90px;">Foto</th>
											<th>Nama Kamar</th>
											<th>Kategori</th>
											<th>Harga / Bulan</th>
											<th>Status</th>
											<th style="width: 240px;">Aksi</th>
										</tr>
									</thead>
									<tbody>
										@forelse ($kamar as $index => $item)
											<tr>
												<td>{{ $index + 1 }}</td>
												<td class="text-center">
													@if ($item->foto)
														<img src="{{ asset('assetsAdmin/img/' . $item->foto) }}" alt="{{ $item->nama_kamar }}" class="macalie-kamar-thumb">
													@else
														<span class="badge rounded-pill px-2 py-1" style="background-color: #ffe0ee; color: #801b44; border: 1px solid #f0b6d1;">No Image</span>
													@endif
												</td>
												<td class="fw-bold" style="color: #801b44;">{{ $item->nama_kamar }}</td>
												<td>{{ $item->kategori?->nama_kategori ?? '-' }}</td>
												<td>Rp {{ number_format($item->harga_bulanan, 0, ',', '.') }}</td>
												<td>
													@if ($item->stok > 0)
														<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">Tersedia</span>
													@elseif (strtolower((string) $item->status) === 'menunggu pembayaran' || strtolower((string) $item->status) === 'menunggu')
														<span class="badge rounded-pill px-3 py-2" style="background-color: #ffe0ee; color: #801b44; border: 1px solid #e89ec0;">Menunggu Pembayaran</span>
													@else
														<span class="badge rounded-pill px-3 py-2" style="background-color: #981561; color: #fffbe0; border: 1px solid #ffd8e8;">Penuh</span>
													@endif
												</td>
												<td>
													<div class="d-flex flex-nowrap justify-content-center align-items-center gap-1">
														<a href="{{ route('admin.kamar.show', $item->id) }}" class="btn btn-sm fw-semibold text-nowrap macalie-kamar-btn-detail">
															<i class="bi bi-eye"></i> View Details
														</a>
														<a href="{{ route('admin.kamar.edit', $item->id) }}" class="btn btn-sm fw-semibold text-nowrap macalie-kamar-btn-edit">
															<i class="bi bi-pencil-square"></i> Edit
														</a>
														<form action="{{ route('admin.kamar.destroy', $item->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Hapus kamar ini?')">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-sm fw-semibold text-nowrap macalie-kamar-btn-delete">
																<i class="bi bi-trash"></i> Delete
															</button>
														</form>
													</div>
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="7" class="text-center py-3" style="color: #7c6773;">Data kamar tidak ditemukan.</td>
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
		<!-- END KAMAR TABLE -->
@endsection