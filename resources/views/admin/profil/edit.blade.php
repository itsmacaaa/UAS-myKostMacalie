@extends('layout.admin')

@section('title', 'Edit Admin Profile - MACALIE')
@section('content')
		<!-- START MACALIE LUXURY ADMIN PROFIL EDIT STYLES -->
		<style>
			.macalie-profil-edit-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-profil-edit-badge {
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

			.macalie-profil-edit-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-profil-edit-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-profil-edit-form-box {
				background-color: #fffdf5;
				border: 1px solid #f3d66b;
				border-radius: 16px;
			}

			.macalie-profil-edit-input {
				background-color: #fffafd !important;
				border: 1.5px solid #f3bfd7 !important;
				color: #4a2d3d !important;
				border-radius: 12px !important;
				transition: all 0.2s ease;
			}

			.macalie-profil-edit-input:focus {
				background-color: #ffffff !important;
				border-color: #d92b79 !important;
				box-shadow: 0 0 0 3px rgba(255, 232, 133, 0.65) !important;
			}

			.macalie-profil-edit-btn-back {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-profil-edit-btn-back:hover {
				background: linear-gradient(135deg, #fffbe0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}

			.macalie-profil-edit-btn-save {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.2);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-profil-edit-btn-save:hover {
				transform: translateY(-1px);
				box-shadow: 0 12px 22px rgba(217, 43, 121, 0.28);
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN PROFIL EDIT STYLES -->

		<!-- START PROFIL EDIT ALERT -->
		<section class="profil_edit_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PROFIL EDIT ALERT -->

		<!-- START PROFIL EDIT HEADER -->
		<section class="profil_edit_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-profil-edit-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-profil-edit-badge mb-2">
									<i class="bi bi-person-gear"></i>
									<span>MACALIE · ADMIN ACCOUNT</span>
								</span>
								<h4 class="macalie-profil-edit-title fw-bold mb-1">Edit Admin Profile</h4>
								<p class="mb-0 small" style="color: #7c6773;">Perbarui informasi nama dan email akun pengelola kost.</p>
							</div>

							<a href="{{ route('admin.profil.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-profil-edit-btn-back">
								<i class="bi bi-arrow-left"></i> Back
							</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PROFIL EDIT HEADER -->

		<!-- START PROFIL EDIT FORM CARD -->
		<section class="profil_edit_form_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-profil-edit-card text-start">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-profil-edit-badge mb-1">ACCOUNT SETTINGS</span>
									<h5 class="macalie-profil-edit-title fw-bold mb-0">{{ $admin->name }}</h5>
								</div>
							</div>

							<form action="{{ route('admin.profil.update') }}" method="POST">
								@csrf
								@method('PUT')

								<div class="p-3 p-md-4 macalie-profil-edit-form-box mb-4">
									<div class="mb-3">
										<label for="name" class="form-label fw-semibold" style="color: #801b44;">Nama</label>
										<input type="text" name="name" id="name" class="form-control macalie-profil-edit-input" value="{{ old('name', $admin->name) }}">
									</div>

									<div class="mb-0">
										<label for="email" class="form-label fw-semibold" style="color: #801b44;">Email</label>
										<input type="email" name="email" id="email" class="form-control macalie-profil-edit-input" value="{{ old('email', $admin->email) }}">
									</div>
								</div>

								<div class="d-flex flex-nowrap align-items-center gap-2">
									<button type="submit" class="btn btn-sm fw-semibold text-nowrap px-4 py-2 macalie-profil-edit-btn-save">
										<i class="bi bi-check-lg"></i> Save Changes
									</button>
									<a href="{{ route('admin.profil.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-profil-edit-btn-back">Back</a>
								</div>
							</form>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PROFIL EDIT FORM CARD -->
@endsection