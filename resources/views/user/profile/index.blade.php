@extends('layout.user')

@section('title', 'Profil Saya - MACALIE')

@section('content')
		<!-- START PROFIL SAYA -->
		<section class="profil_saya_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 offset-lg-2 col-sm-12 col-xs-12">
						<div class="card-macalie p-4 p-md-5">
							<span class="badge-macalie mb-2 d-inline-block">My Account</span>
							<h4 class="fw-bold mb-4" style="color: #801b44;">My Profile</h4>

							<div class="p-3 mb-3 rounded-4" style="background-color: #fff8fb; border: 1px solid #f6cde0;">
								<p class="mb-2" style="color: #5c3b4c;"><strong style="color: #801b44;">Nama:</strong> {{ $user->name }}</p>
								<p class="mb-0" style="color: #5c3b4c;"><strong style="color: #801b44;">Email:</strong> {{ $user->email }}</p>
							</div>

							<div class="d-flex flex-wrap gap-2">
								<a href="{{ route('user.profile.edit') }}" class="btn btn-macalie">Edit Profil</a>
							</div>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END PROFIL SAYA -->
@endsection