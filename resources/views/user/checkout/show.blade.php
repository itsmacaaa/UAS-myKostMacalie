@extends('layout.user')

@section('title', 'Ajukan Check-Out - MACALIE')

@section('content')
		<!-- START CHECKOUT DETAIL -->
		<section class="checkout_detail_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card-macalie p-4 text-center">
							<span class="badge-macalie mb-2 d-inline-block">CHECK-OUT • MACALIE</span>
							<h3 class="fw-bold mb-2" style="color: #801b44;">Confirm Your Departure</h3>
							<p class="mb-4">Kode Booking: <strong>{{ $pemesanan->kode_booking }}</strong> &mdash; Status: <strong>{{ $pemesanan->status }}</strong></p>

							<form action="{{ route('user.checkout.konfirmasi', $pemesanan->id) }}" method="POST" class="text-start">
								@csrf
								<div class="mb-3">
									<label class="form-label fw-semibold">Additional Notes</label>
									<input type="text" name="catatan" class="form-control" value="{{ $pemesanan->catatan }}">
								</div>
								<button type="submit" class="btn btn-macalie">Confirm Check-Out</button>
								<a href="{{ route('user.checkout.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Back</a>
							</form>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END CHECKOUT DETAIL -->
@endsection