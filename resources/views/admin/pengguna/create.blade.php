@extends('layout.admin')

@section('title', 'Add User - MACALIE')
@section('subtitle', 'Tambahkan akun penghuni baru')

@section('content')
		<!-- START MACALIE LUXURY ADMIN PENGGUNA CREATE STYLES -->
		<style>
			.macalie-pengguna-create-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-pengguna-create-badge {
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

			.macalie-pengguna-create-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-pengguna-create-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-pengguna-create-form-box {
				background-color: #fffdf5;
				border: 1px solid #f3d66b;
				border-radius: 16px;
			}

			.macalie-pengguna-create-input {
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #4a2d3d !important;
				border-radius: 12px !important;
				transition: all 0.2s ease;
			}

			.macalie-pengguna-create-input:focus {
				background-color: #ffffff !important;
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-pengguna-create-btn-back {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-pengguna-create-btn-back:hover {
				background: linear-gradient(135deg, #fffbe0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}

			.macalie-pengguna-create-btn-save {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.2);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-pengguna-create-btn-save:hover {
				transform: translateY(-1px);
				box-shadow: 0 12px 22px rgba(217, 43, 121, 0.28);
			}

			.macalie-pengguna-create-btn-cancel {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-pengguna-create-btn-cancel:hover {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN PENGGUNA CREATE STYLES -->

		<!-- START PENGGUNA CREATE ALERT -->
		<section class="pengguna_create_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA CREATE ALERT -->

		<!-- START PENGGUNA CREATE HEADER -->
		<section class="pengguna_create_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-pengguna-create-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-pengguna-create-badge mb-2">
									<i class="bi bi-person-plus"></i>
									<span>MACALIE · NEW USER</span>
								</span>
								<h4 class="macalie-pengguna-create-title fw-bold mb-1">Add New User</h4>
								<p class="mb-0 small" style="color: #7c6773;">Tambahkan akun pengguna baru untuk sistem Kost MACALIE.</p>
							</div>

							<a href="{{ route('admin.pengguna.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-pengguna-create-btn-back">
								<i class="bi bi-arrow-left"></i> Back
							</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA CREATE HEADER -->

		<!-- START PENGGUNA CREATE FORM CARD -->
		<section class="pengguna_create_form_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-pengguna-create-card text-start">
							<div class="mb-3">
								<span class="macalie-pengguna-create-badge mb-1">USER FORM</span>
								<h5 class="macalie-pengguna-create-title fw-bold mb-0">User Account Details</h5>
							</div>

							<form action="{{ route('admin.pengguna.store') }}" method="POST">
								@csrf

								<div class="p-3 p-md-4 macalie-pengguna-create-form-box mb-4">
									<div class="row g-3">
										<div class="col-md-6">
											<label for="name" class="form-label fw-semibold" style="color: #801b44;">Nama Lengkap</label>
											<input
												type="text"
												name="name"
												id="name"
												value="{{ old('name') }}"
												placeholder="Masukkan nama lengkap"
												class="form-control macalie-pengguna-create-input @error('name') is-invalid @enderror"
												required
											>
											@error('name')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>

										<div class="col-md-6">
											<label for="email" class="form-label fw-semibold" style="color: #801b44;">Email</label>
											<input
												type="email"
												name="email"
												id="email"
												value="{{ old('email') }}"
												placeholder="nama@email.com"
												class="form-control macalie-pengguna-create-input @error('email') is-invalid @enderror"
												required
											>
											@error('email')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>

										<div class="col-md-6">
											<label for="password" class="form-label fw-semibold" style="color: #801b44;">Password</label>
											<input
												type="password"
												name="password"
												id="password"
												placeholder="Minimal 6 karakter"
												class="form-control macalie-pengguna-create-input @error('password') is-invalid @enderror"
												required
											>
											@error('password')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>

										<div class="col-md-6">
											<label for="status" class="form-label fw-semibold" style="color: #801b44;">Status</label>
											<select
												name="status"
												id="status"
												class="form-select macalie-pengguna-create-input @error('status') is-invalid @enderror"
												required
											>
												<option value="aktif" @selected(old('status', 'aktif') === 'aktif')>Aktif</option>
												<option value="nonaktif" @selected(old('status') === 'nonaktif')>Nonaktif</option>
											</select>
											@error('status')
												<div class="invalid-feedback">{{ $message }}</div>
											@enderror
										</div>
									</div>
								</div>

								<div class="d-flex flex-wrap align-items-center gap-2">
									<button type="submit" class="btn btn-sm fw-semibold text-nowrap px-4 py-2 macalie-pengguna-create-btn-save">
										<i class="bi bi-check-lg"></i> Save User
									</button>
									<a href="{{ route('admin.pengguna.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-pengguna-create-btn-cancel">Cancel</a>
								</div>
							</form>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA CREATE FORM CARD -->
@endsection