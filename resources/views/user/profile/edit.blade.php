@extends('layout.user')

@section('title', 'Edit Profil - MACALIE')

@section('content')
		<!-- START PROFIL EDIT -->
		<section class="profil_edit_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 offset-lg-2 col-sm-12 col-xs-12">
						<div class="card-macalie p-4 p-md-5">
							@include('admin._alert')

							<span class="badge-macalie mb-2 d-inline-block">MACALIE · ACCOUNT SETTINGS</span>
							<h4 class="fw-bold mb-4" style="color: #801b44;">Edit Profil</h4>

							<form action="{{ route('user.profile.update') }}" method="POST">
								@csrf
								@method('PUT')

								<div class="mb-3">
									<label for="name" class="form-label fw-semibold" style="color: #801b44;">Nama</label>
									<input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
								</div>

								<div class="mb-4">
									<label for="email" class="form-label fw-semibold" style="color: #801b44;">Email</label>
									<input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
								</div>

								<div class="d-flex flex-wrap gap-2">
									<button type="submit" class="btn btn-macalie">Save Changes</button>
									<a href="{{ route('user.profil') }}" class="btn btn-outline-secondary rounded-pill px-3">Back</a>
								</div>
							</form>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PROFIL EDIT -->
@endsection