@extends('layout.admin')

@section('title', 'Add New Room - MACALIE')
@section('subtitle', 'Isi formulir berikut untuk menambah kamar baru')

@section('content')
		<!-- START MACALIE LUXURY ADMIN KAMAR CREATE STYLES -->
		<style>
			.macalie-kamar-create-panel {
				background:
					radial-gradient(circle at top right, rgba(255, 246, 184, 0.72) 0%, transparent 45%),
					linear-gradient(145deg, #fffafd 0%, #fff2f8 55%, #ffe6f1 100%);
				border: 1.5px solid #f5bfd8;
				border-radius: 20px;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), inset 0 0 0 1px rgba(255, 251, 224, 0.85);
			}

			.macalie-kamar-create-badge {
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

			.macalie-kamar-create-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: #801b44;
			}

			.macalie-kamar-create-card {
				background: rgba(255, 253, 244, 0.96);
				border: 1.5px solid #f3d66b !important;
				border-radius: 20px !important;
				color: #801b44;
				box-shadow: 0 14px 32px rgba(217, 43, 121, 0.08), 0 0 0 4px rgba(255, 246, 250, 0.75);
			}

			.macalie-kamar-create-form-box {
				background-color: #fffdf5;
				border: 1px solid #f3d66b;
				border-radius: 16px;
			}

			.macalie-kamar-create-btn-back {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				border: 1px solid #e89ec0 !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-kamar-create-btn-back:hover {
				background: linear-gradient(135deg, #fffbe0 0%, #fff3a1 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}

			.macalie-kamar-create-btn-save {
				background: linear-gradient(135deg, #d92b79 0%, #f04e98 100%) !important;
				border: 1.5px solid #ffe885 !important;
				color: #fffbe0 !important;
				border-radius: 9999px !important;
				box-shadow: 0 8px 18px rgba(217, 43, 121, 0.2);
				transition: transform 0.2s ease, box-shadow 0.2s ease;
			}

			.macalie-kamar-create-btn-save:hover {
				transform: translateY(-1px);
				box-shadow: 0 12px 22px rgba(217, 43, 121, 0.28);
			}

			.macalie-kamar-create-btn-cancel {
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%) !important;
				border: 1px solid #e7c24b !important;
				color: #801b44 !important;
				border-radius: 9999px !important;
				transition: transform 0.2s ease;
			}

			.macalie-kamar-create-btn-cancel:hover {
				background: linear-gradient(135deg, #ffe0ee 0%, #fff6fa 100%) !important;
				color: #801b44 !important;
				transform: translateY(-1px);
			}
		</style>
		<!-- END MACALIE LUXURY ADMIN KAMAR CREATE STYLES -->

		<!-- START KAMAR CREATE ALERT -->
		<section class="kamar_create_alert_area mb-3">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						@include('admin._alert')
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR CREATE ALERT -->

		<!-- START KAMAR CREATE HEADER -->
		<section class="kamar_create_header_area mb-4">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="macalie-kamar-create-panel p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
							<div class="text-start">
								<span class="macalie-kamar-create-badge mb-2">
									<i class="bi bi-plus-circle"></i>
									<span>MACALIE · NEW ROOM</span>
								</span>
								<h4 class="macalie-kamar-create-title fw-bold mb-1">Add New Room</h4>
								<p class="mb-0 small" style="color: #7c6773;">Isi formulir berikut untuk menambah kamar baru.</p>
							</div>

							<a href="{{ route('admin.kamar.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-kamar-create-btn-back">
								<i class="bi bi-arrow-left"></i>Back
							</a>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR CREATE HEADER -->

		<!-- START KAMAR CREATE FORM CARD -->
		<section class="kamar_create_form_area">
			<div class="container-fluid px-0">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card border-0 p-3 p-md-4 macalie-kamar-create-card text-start">
							<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
								<div>
									<span class="macalie-kamar-create-badge mb-1">ROOM FORM</span>
									<h5 class="macalie-kamar-create-title fw-bold mb-0">New Room Details</h5>
								</div>
							</div>

							<form action="{{ route('admin.kamar.store') }}" method="POST" enctype="multipart/form-data">
								@csrf

								<div class="p-3 p-md-4 macalie-kamar-create-form-box mb-4">
									@include('admin.kamar._form')
								</div>

								<div class="d-flex flex-nowrap align-items-center gap-2">
									<button type="submit" class="btn btn-sm fw-semibold text-nowrap px-4 py-2 macalie-kamar-create-btn-save">
										<i class="bi bi-check-lg"></i>Save Room
									</button>
									<a href="{{ route('admin.kamar.index') }}" class="btn btn-sm fw-semibold text-nowrap px-3 py-2 macalie-kamar-create-btn-cancel">Cancel</a>
								</div>
							</form>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR CREATE FORM CARD -->
@endsection