@extends('layout.user')

@section('title', 'Daftar Kamar - MACALIE')

@push('styles')
<style>
	/* Penyesuaian tampilan daftar kamar agar selaras dengan home & contact */
	.kamar-header-macalie {
		background: radial-gradient(circle at 88% 20%, rgba(255, 243, 168, 0.55) 0%, transparent 45%),
					linear-gradient(130deg, #fff2f8 0%, #ffe0ee 58%, #ffd4e8 100%);
		border: 1.5px solid #f4bdd8;
		border-radius: 26px;
		box-shadow: 0 12px 28px rgba(152, 21, 97, 0.07);
	}

	.kamar-input-macalie {
		border: 1.5px solid #f4c2da;
		border-radius: 999px;
		padding: 10px 18px;
		background-color: #fffcfe;
		color: #3a1f2d;
	}

	.kamar-input-macalie:focus {
		border-color: #e83886;
		box-shadow: 0 0 0 0.2rem rgba(232, 56, 134, 0.14);
		background-color: #ffffff;
	}

	.kamar-card-macalie {
		background-color: #ffffff;
		border: 1.5px solid #f5c6dc;
		border-radius: 22px;
		box-shadow: 0 10px 26px rgba(152, 21, 97, 0.06);
		transition: transform 0.2s ease, box-shadow 0.2s ease;
	}

	.kamar-card-macalie:hover {
		transform: translateY(-3px);
		box-shadow: 0 14px 30px rgba(152, 21, 97, 0.11);
	}

	.kamar-img-macalie {
		width: 100%;
		height: 205px;
		object-fit: cover;
		border-bottom: 2px solid #fff3a8;
	}

	.btn-detail-macalie {
		background-color: #fffbe6;
		color: #801b44;
		border: 1px solid #f2c2d9;
		border-radius: 999px;
		padding: 7px 16px;
		font-weight: 600;
		text-decoration: none;
	}

	.btn-detail-macalie:hover {
		background-color: #fff3a8;
		color: #801b44;
	}
</style>
@endpush

@section('content')
		<!-- START KAMAR HEADER -->
		<section class="kamar-header-macalie p-4 p-md-5 mb-4">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<span class="badge-macalie mb-2">OUR ROOM COLLECTION • KOST MACALIE</span>
						<h2 class="fw-bold mb-1" style="color: #d92b79; font-size: 34px;">Discover Your Comfort</h2>
						<p class="mb-0" style="color: #5c3b4c; font-size: 15px;">Explore our thoughtfully designed rooms, hadir dengan pilihan interior yang menawan, fasilitas lengkap, dan kenyamanan untuk setiap kebutuhan tinggalmu.</p>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR HEADER -->

		<!-- START KAMAR SEARCH -->
		<section class="kamar_search_area mb-4">
			<div class="container">
				<div class="row">
					<div class="col-lg-12 col-sm-12 col-xs-12">
						<div class="card-macalie p-3 p-md-4">
							<form action="{{ route('user.kamar.index') }}" method="GET" class="row g-2 align-items-center">
								<div class="col-md-10">
									<input type="text" name="cari" class="form-control kamar-input-macalie" placeholder="Search Rooms and Amenities..." value="{{ request('cari') }}">
								</div><!--- END COL -->
								<div class="col-md-2 d-grid">
									<button type="submit" class="btn btn-macalie">Search</button>
								</div><!--- END COL -->
							</form>
						</div>
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR SEARCH -->

		<!-- START KAMAR LIST -->
		<section class="kamar_list_area">
			<div class="container">
				<div class="row g-4">
					@foreach($kamar as $item)
						@php
							$stokHabis = ($item->stok ?? 0) <= 0;
							$sisaStok = $stokHabis ? 0 : $item->stok;
						@endphp

						<div class="col-md-6 col-lg-4 col-sm-12 col-xs-12">
							<div class="kamar-card-macalie h-100 overflow-hidden d-flex flex-column">
								@if($item->foto)
									<img src="{{ asset('assetsAdmin/img/' . $item->foto) }}" alt="{{ $item->nama_kamar }}" class="kamar-img-macalie">
								@else
									<div class="d-flex align-items-center justify-content-center kamar-img-macalie" style="background: linear-gradient(135deg, #ffe6f2 0%, #fff7c2 100%); color: #801b44;">
										<span class="badge-macalie">{{ $item->nama_kamar }}</span>
									</div>
								@endif

								<div class="p-4 d-flex flex-column flex-grow-1">
									<div class="d-flex justify-content-between align-items-start gap-2 mb-2">
										<h5 class="fw-bold mb-0" style="color: #801b44;">{{ $item->nama_kamar }}</h5>
										<span class="badge-macalie flex-shrink-0">{{ $item->kategori->nama_kategori ?? 'Kamar' }}</span>
									</div>

									<p class="fw-bold mb-2" style="color: #d92b79; font-size: 16px;">
										Rp {{ number_format($item->harga_bulanan, 0, ',', '.') }} <span class="small fw-normal" style="color: #7a5668;">/ month</span>
									</p>

									<p class="small mb-2 flex-grow-1" style="color: #674758; line-height: 1.6;">
										{{ $item->fasilitas }}
									</p>

									<p class="small fw-semibold mb-3" style="color: {{ $stokHabis ? '#981561' : '#5c3b4c' }};">
										Stok: {{ $sisaStok }} {{ $stokHabis ? '(Habis)' : '' }}
									</p>

									<div class="d-flex gap-2 mt-auto">
										<a href="{{ route('user.kamar.detail', $item->id) }}" class="btn btn-sm btn-detail-macalie">View Details</a>
										@if($stokHabis)
											<button type="button" class="btn btn-sm btn-secondary flex-grow-1 rounded-pill" disabled>Unavailable</button>
										@else
											<a href="{{ route('user.reservasi.create', ['kamar_id' => $item->id]) }}" class="btn btn-sm btn-macalie flex-grow-1">Reserve Now &rarr;</a>
										@endif
									</div>
								</div>
							</div>
						</div><!--- END COL -->
					@endforeach
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END KAMAR LIST -->
@endsection