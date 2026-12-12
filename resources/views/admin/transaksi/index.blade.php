@extends('layout.admin')

@section('title', 'Payments - MACALIE')
@section('subtitle', 'Pantau kode transaksi, metode pembayaran, nominal, dan status verifikasi')

@section('content')
		<!-- START MACALIE LUXURY ADMIN TRANSAKSI STYLES -->
		<style>
			.macalie-transaksi-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-transaksi-badge {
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

			.macalie-transaksi-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-transaksi-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-transaksi-search {
				min-width: 235px;
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-left: 0.9rem !important;
			}

			.macalie-transaksi-search:focus {
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-transaksi-btn-search {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				padding-inline: 0.9rem !important;
			}

			.macalie-transaksi-btn-search:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-transaksi-table-wrap {
				border-radius: 14px;
				overflow: hidden;
				border: 1px solid #f3d66b;
			}

			.macalie-transaksi-table {
				background-color: #fffdf5 !important;
				color: #5c3b4c !important;
				border-color: #f4d982 !important;
			}

			.macalie-transaksi-table thead tr {
				background: linear-gradient(90deg, #ffe3f0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
			}

			.macalie-transaksi-table thead th {
				border-color: #ecc4d8 !important;
				color: #801b44 !important;
				font-weight: 700;
			}

			.macalie-transaksi-table tbody tr:hover {
				background-color: #fff6fa !important;
			}

			.macalie-transaksi-btn-detail {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-transaksi-btn-detail:hover {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border-color: #ffe885 !important;
				color: #fffbe0 !important;
			}

			.macalie-transaksi-btn-delete {
				background: linear-gradient(135deg, #981561 0%, #c81d6d 100%) !important;
				border: 1px solid #ffd8e8 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				font-weight: 600 !important;
				padding-inline: 0.75rem !important;
			}

			.macalie-transaksi-btn-delete:hover {
				background: linear-gradient(135deg, #740f49 0%, #a51658 100%) !important;
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN TRANSAKSI STYLES -->

		<!-- START TRANSAKSI ALERT -->
		<section class="transaksi_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END TRANSAKSI ALERT -->

		<!-- START TRANSAKSI HEADER -->
		<section class="transaksi_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-transaksi-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div>
								<span class="macalie-transaksi-badge mb-2">
									<i class="bi bi-wallet2"></i>
									<span>MACALIE · PAYMENT RECORDS</span>
								</span>
								<h4 class="macalie-transaksi-title fw-bold mb-1">Payment History</h4>
								<p class="mb-0 small" style="color: #7c6773;">Pantau seluruh pembayaran, metode transaksi, dan status pembayaran penghuni MACALIE.</p>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END TRANSAKSI HEADER -->

		<!-- START TRANSAKSI TABLE -->
		<section class="transaksi_table_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-transaksi-card">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-transaksi-badge mb-1">PAYMENT SUMMARY</span>
									<h5 class="macalie-transaksi-title fw-bold mb-0">Transaction History</h5>
								</div>

								<form action="{{ route('admin.transaksi.index') }}" method="GET" class="d-flex flex-nowrap align-items-center gap-2">
									<input
										type="text"
										name="search"
										value="{{ $search ?? request('search') }}"
										class="form-control form-control-sm macalie-transaksi-search"
										placeholder="Cari kode, booking, penyewa, metode, status..."
									>
									<button type="submit" class="btn btn-sm fw-semibold d-inline-flex align-items-center gap-1 text-nowrap macalie-transaksi-btn-search">
										<i class="bi bi-search"></i>
										<span>Search</span>
									</button>
								</form>
							</div>

							<div class="table-responsive macalie-transaksi-table-wrap">
								<table class="table table-bordered align-middle mb-0 macalie-transaksi-table">
									<thead>
										<tr>
											<th style="width: 60px;">No</th>
											<th>Kode Transaksi</th>
											<th>Kode Booking</th>
											<th>Penyewa</th>
											<th>Metode</th>
											<th>Nominal</th>
											<th>Status</th>
											<th style="width: 170px;">Aksi</th>
										</tr>
									</thead>
									<tbody>
										@forelse ($transaksi as $item)
											<tr>
												<td>{{ $loop->iteration }}</td>
												<td class="fw-bold" style="color: #801b44;">{{ $item->kode_transaksi }}</td>
												<td>{{ $item->pemesanan->kode_booking }}</td>
												<td>{{ $item->pemesanan->user->name }}</td>
												<td>{{ $item->metode_pembayaran }}</td>
												<td class="fw-semibold" style="color: #801b44;">Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
												<td>
													@php $statusBayar = strtolower((string) $item->status_pembayaran); @endphp
													@if (in_array($statusBayar, ['lunas', 'berhasil', 'verified', 'terverifikasi']))
														<span class="badge rounded-pill px-3 py-2" style="background-color: #fffbe0; color: #801b44; border: 1px solid #e7c24b;">{{ $item->status_pembayaran }}</span>
													@elseif (str_contains($statusBayar, 'menunggu') || $statusBayar === 'pending')
														<span class="badge rounded-pill px-3 py-2" style="background-color: #fff3a1; color: #801b44; border: 1px solid #e7c24b;">{{ $item->status_pembayaran }}</span>
													@elseif (in_array($statusBayar, ['gagal', 'ditolak', 'batal']))
														<span class="badge rounded-pill px-3 py-2" style="background-color: #981561; color: #fffbe0; border: 1px solid #ffd8e8;">{{ $item->status_pembayaran }}</span>
													@else
														<span class="badge rounded-pill px-3 py-2" style="background-color: #ffe0ee; color: #801b44; border: 1px solid #e89ec0;">{{ $item->status_pembayaran }}</span>
													@endif
												</td>
												<td>
													<div class="d-flex flex-nowrap justify-content-center align-items-center gap-1">
														<a href="{{ route('admin.transaksi.detail', $item->id) }}" class="btn btn-sm fw-semibold text-nowrap macalie-transaksi-btn-detail">
															<i class="bi bi-eye"></i> Detail
														</a>
														<form action="{{ route('admin.transaksi.destroy', $item->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Hapus data transaksi ini?')">
															@csrf
															@method('DELETE')
															<button type="submit" class="btn btn-sm fw-semibold text-nowrap macalie-transaksi-btn-delete">
																<i class="bi bi-trash"></i> Hapus
															</button>
														</form>
													</div>
												</td>
											</tr>
										@empty
											<tr>
												<td colspan="8" class="text-center py-3" style="color: #7c6773;">Belum ada data transaksi.</td>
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
		<!-- END TRANSAKSI TABLE -->
@endsection