@extends('layout.user')

@section('title', 'Home - MACALIE')

@section('content')
		<!-- START HOME -->
		<section class="hero-macalie p-4 p-md-5 mb-4 mb-md-5">
			<div class="container">
				<div class="row align-items-center g-4 g-lg-5">
				  <div class="col-lg-6 col-sm-12 col-xs-12">
					<div class="hero-text ht_top">
						<span class="badge-macalie mb-3">AN EXCLUSIVE PRIVATE RESIDENCE</span>
						<h1 class="fw-bold mb-2" style="color: #d92b79; font-size: 46px; line-height: 1.1;">
							MACALIE
						</h1>
						<h3 class="fw-bold mb-3" style="color: #801b44; font-size: 25px; line-height: 1.3;">
							A Refined Living Experience
						</h3>
						<p class="mb-4" style="color: #5c3b4c; font-size: 15px; line-height: 1.75;">
							Discover the beauty of comfortable living at MACALIE. Hunian eksklusif dengan sentuhan elegan, fasilitas pilihan, dan suasana yang menenangkan untuk menghadirkan pengalaman tinggal yang lebih istimewa.
						</p>
					</div>
					<div class="home_sb">
						<div class="d-flex flex-wrap gap-3">
							<a href="{{ route('user.kamar.index') }}" class="btn btn-macalie">Explore Our Rooms &rarr;</a>
							<a href="{{ route('user.contact') }}" class="btn btn-outline-macalie">Get in Touch</a>
						</div>
					</div>					
				  </div><!--- END COL -->
				  <div class="col-lg-6 col-sm-12 col-xs-12">
					<div class="hero-text-img text-center">
						<div class="p-2 rounded-4" style="background-color: rgba(255, 255, 255, 0.72); border: 1.5px solid #ffe885; box-shadow: 0 12px 28px rgba(128, 27, 68, 0.10);">
							<img src="{{ asset('assetsUser/img/kost.jpg') }}" alt="Kost MACALIE" class="img-fluid rounded-4 w-100" style="max-height: 370px; object-fit: cover;" />
						</div>
					</div>					
				  </div><!--- END COL -->						  
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END  HOME -->			

		<!-- START COUNTER -->
		<section class="count_area counter_feature card-macalie p-4 p-md-5 mb-4 mb-md-5">
			<div class="container">
				<div class="text-center mb-4 pb-2">
					<span class="badge-macalie mb-2">WHY CHOOSE MACALIE?</span>
					<h3 class="fw-bold mb-1" style="color: #801b44;">Designed for Better Living</h3>
					<p class="small mb-0" style="color: #7a5668;">Dirancang untuk menghadirkan kenyamanan, keamanan, dan kualitas hunian yang lebih baik.</p>
				</div>
				<div class="row text-center g-4">
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter p-4 rounded-4 h-100" style="background-color: #fff6fa; border: 1px solid #f5c6dc;">
							<div class="badge-macalie mb-3">01</div>
							<h6 class="counter-num fw-bold mb-2" style="color: #801b44;">Strategic Location</h6>
							<p class="small mb-0" style="color: #674758; line-height: 1.6;">Dekat dengan berbagai kebutuhan dan aktivitas harian.</p>
						</div>							
					</div><!--- END COL -->
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter p-4 rounded-4 h-100" style="background-color: #fffbe0; border: 1px solid #f5c6dc;">
							<div class="badge-macalie mb-3">02</div>
							<h6 class="counter-num fw-bold mb-2" style="color: #801b44;">Premium Facilities</h6>
							<p class="small mb-0" style="color: #674758; line-height: 1.6;">Fasilitas pilihan untuk menunjang kenyamanan tinggal.</p>
						</div>
					</div><!-- END COL -->
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter p-4 rounded-4 h-100" style="background-color: #fff6fa; border: 1px solid #f5c6dc;">
							<div class="badge-macalie mb-3">03</div>
							<h6 class="counter-num fw-bold mb-2" style="color: #801b44;">24/7 Security</h6>
							<p class="small mb-0" style="color: #674758; line-height: 1.6;">Lingkungan yang mendukung rasa aman dan ketenangan.</p>
						</div>
					</div><!-- END COL -->
					<div class="col-lg-3 col-sm-6 col-xs-12">
						<div class="single-counter p-4 rounded-4 h-100" style="background-color: #fffbe0; border: 1px solid #f5c6dc;">
							<div class="badge-macalie mb-3">04</div>
							<h6 class="counter-num fw-bold mb-2" style="color: #801b44;">Exceptional Value</h6>
							<p class="small mb-0" style="color: #674758; line-height: 1.6;">Kenyamanan hunian dengan harga yang sepadan.</p>
						</div>
					</div><!-- END COL -->						
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->		
		</section>
		<!-- END COUNTER -->

		<!-- START CONTACT SNIPPET -->
		<section class="card-macalie px-4 py-3 px-md-5 py-md-4">
			<div class="container">
				<div class="row align-items-center g-3">
					<div class="col-lg-8 col-md-12">
						<div class="small fw-bold mb-1" style="color: #801b44;">MACALIE Residence &bull; Dago, Bandung</div>
						<div class="small" style="color: #5c3b4c; line-height: 1.6;">
							Jl. Ir. H. Juanda, Coblong, Bandung &nbsp;|&nbsp; Phone / WA: <strong>0831-1002-6176</strong> &nbsp;|&nbsp; Open Daily (08.00–20.00 WIB)
						</div>
					</div>
					<div class="col-lg-4 col-md-12 text-lg-end">
						<a href="{{ route('user.contact') }}" class="btn btn-outline-macalie btn-sm px-3 py-2">Contact &amp; Info &rarr;</a>
					</div>
				</div>
			</div>
		</section>
		<!-- END CONTACT SNIPPET -->
@endsection