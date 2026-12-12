@extends('layout.admin')

@section('title', ' Edit User - MACALIE')
@section('content')
		<!-- START MACALIE LUXURY ADMIN PENGGUNA EDIT STYLES -->
		<style>
			.macalie-pengguna-edit-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-pengguna-edit-badge {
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

			.macalie-pengguna-edit-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-pengguna-edit-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-pengguna-edit-form-box {
				background-color: #fffdf5;
				border: 1px solid #f3d66b;
				border-radius: 16px;
			}

			.macalie-pengguna-edit-input {
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #4a2d3d !important;
				border-radius: 12px !important;
				transition: all 0.2s ease;
			}

			.macalie-pengguna-edit-input:focus {
				background-color: #ffffff !important;
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-pengguna-edit-btn-back {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-pengguna-edit-btn-back:hover {
				background: linear-gradient(135deg, #fffbe0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}

			.macalie-pengguna-edit-btn-save {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.2);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-pengguna-edit-btn-save:hover {
				transform: translateY(-1px);
				box-shadow: 0 12px 22px rgba(217, 43, 121, 0.28);
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN PENGGUNA EDIT STYLES -->

		<!-- START PENGGUNA EDIT ALERT -->
		<section class="pengguna_edit_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA EDIT ALERT -->

		<!-- START PENGGUNA EDIT HEADER -->
		<section class="pengguna_edit_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-pengguna-edit-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-pengguna-edit-badge mb-2">
									<i class="bi bi-pencil-square"></i>
									<span>MACALIE · ACCOUNT UPDATE</span>
								</span>
								<h4 class="macalie-pengguna-edit-title fw-bold mb-1">Edit User</h4>
								<p class="mb-0 small" style="color: #7c6773;">Perbarui data akun pengguna yang dipilih.</p>
							</div>

							<a href="{{ route('admin.pengguna.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-pengguna-edit-btn-back">
								<i class="bi bi-arrow-left"></i> Back
							</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA EDIT HEADER -->

		<!-- START PENGGUNA EDIT FORM CARD -->
		<section class="pengguna_edit_form_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-pengguna-edit-card text-start">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-pengguna-edit-badge mb-1">USER EDIT FORM</span>
									<h5 class="macalie-pengguna-edit-title fw-bold mb-0">{{ $pengguna->name }}</h5>
								</div>
							</div>

							<form action="{{ route('admin.pengguna.update', $pengguna) }}" method="POST">
								@csrf
								@method('PUT')

								<div class="p-3 p-md-4 macalie-pengguna-edit-form-box mb-4">
									<div class="mb-3">
										<label for="name" class="form-label fw-semibold" style="color: #801b44;">Nama Lengkap</label>
										<input type="text" name="name" id="name" value="{{ old('name', $pengguna->name) }}" class="form-control macalie-pengguna-edit-input">
									</div>

									<div class="mb-3">
										<label for="email" class="form-label fw-semibold" style="color: #801b44;">Email</label>
										<input type="email" name="email" id="email" value="{{ old('email', $pengguna->email) }}" class="form-control macalie-pengguna-edit-input">
									</div>

									<div class="mb-3">
										<label for="password" class="form-label fw-semibold" style="color: #801b44;">Password (Kosongkan jika tidak diubah)</label>
										<input type="password" name="password" id="password" class="form-control macalie-pengguna-edit-input">
									</div>

									<div class="mb-3">
										<label for="no_hp" class="form-label fw-semibold" style="color: #801b44;">Nomor Telepon</label>
										<input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}" class="form-control macalie-pengguna-edit-input">
									</div>

									<div class="mb-3">
										<label for="tanggal_lahir" class="form-label fw-semibold" style="color: #801b44;">Tanggal Lahir</label>
										<input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $pengguna->tanggal_lahir) }}" class="form-control macalie-pengguna-edit-input">
									</div>

									<div class="mb-3">
										<label for="alamat" class="form-label fw-semibold" style="color: #801b44;">Alamat</label>
										<textarea name="alamat" id="alamat" rows="2" class="form-control macalie-pengguna-edit-input">{{ old('alamat', $pengguna->alamat) }}</textarea>
									</div>

									<div class="mb-3">
										<label for="instansi" class="form-label fw-semibold" style="color: #801b44;">Pekerjaan / Instansi</label>
										<input type="text" name="instansi" id="instansi" value="{{ old('instansi', $pengguna->instansi) }}" class="form-control macalie-pengguna-edit-input">
									</div>

									<div class="mb-0">
										<label for="status" class="form-label fw-semibold" style="color: #801b44;">Status</label>
										<select name="status" id="status" class="form-select macalie-pengguna-edit-input">
											<option value="aktif" {{ old('status', $pengguna->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
											<option value="nonaktif" {{ old('status', $pengguna->status ?? 'aktif') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
										</select>
									</div>
								</div>

								<div class="d-flex flex-nowrap align-items-center gap-2">
									<button type="submit" class="btn btn-sm fw-semibold text-nowrap px-4 py-2 macalie-pengguna-edit-btn-save">
										<i class="bi bi-check-lg"></i> Save Changes
									</button>
									<a href="{{ route('admin.pengguna.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-pengguna-edit-btn-back">
										Back
									</a>
								</div>
							</form>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PENGGUNA EDIT FORM CARD -->
@endsection