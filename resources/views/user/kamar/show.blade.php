@extends('layout.user')

@section('title', 'Detail Kamar - MACALIE')

@section('content')
		<!-- START KAMAR DETAIL -->
		<section class="kamar_detail_area">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card-macalie p-4">
							@php
								$stokHabis = $kamar->stok <= 0;
							@endphp
							<div class="row g-4 align-items-center">
								@if($kamar->foto)
									<div class="col-md-5 col-sm-12 col-xs-12">
										<img src="{{ asset('assetsAdmin/img/' . $kamar->foto) }}" alt="{{ $kamar->nama_kamar }}" class="img-fluid rounded-4">
									</div><!--- END COL -->
								@endif
								<div class="col-md-7 col-sm-12 col-xs-12">
									<span class="badge-macalie mb-2 d-inline-block">{{ $kamar->kategori->nama_kategori ?? 'Kamar' }}</span>
									<h2 class="fw-bold mb-2" style="color: #801b44;">{{ $kamar->nama_kamar }}</h2>
									<h4 class="fw-bold mb-3" style="color: #f04e98;">
										Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }} / bulan
									</h4>
									<p class="mb-2" style="color: #7c6773;">{{ $kamar->fasilitas }}</p>
									<p class="mb-4">
										Status: <strong>{{ $stokHabis ? 'penuh' : 'tersedia' }}</strong>
									</p>

									@if($stokHabis)
										<button type="button" class="btn btn-secondary rounded-pill px-3" disabled>Unavailable</button>
									@else
										<a href="{{ route('user.reservasi.create', ['kamar_id' => $kamar->id]) }}" class="btn btn-macalie">Reserve Now &rarr;</a>
									@endif

									<a href="{{ route('user.kamar.index') }}" class="btn btn-outline-secondary rounded-pill px-3">Back</a>
								</div><!--- END COL -->
							</div><!--- END ROW -->
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR DETAIL -->
@endsection