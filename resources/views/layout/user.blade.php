<!DOCTYPE html>
<html lang="en">

	<head>
		<!-- Meta -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
		<meta name="description" content="Sistem Informasi & Pemesanan Kost MACALIE">
		<meta name="keywords" content="kost macalie, kost, sewa kamar, hunian nyaman">		
		<!-- SITE TITLE -->
		<title>@yield('title', 'Kost MACALIE')</title>	
		<link rel="icon" href="{{ asset('logo.jpg') }}">		
		<!-- Latest Bootstrap min CSS -->
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">		
		<!-- Google Font -->
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
		<!-- Style CSS -->					
		<style>
			/* Body */
			body {
				font-family: 'Plus Jakarta Sans', sans-serif;
				background: linear-gradient(180deg, #fff7fb 0%, #fff1f7 50%, #fff9f2 100%);
				color: #3a1f2d;
				margin: 0;
				padding: 0;
			}

			h1, h2, h3, h4, .font-serif-macalie {
				font-family: 'Playfair Display', Georgia, serif;
			}

			/* Navbar */
			.navbar-macalie {
				background-color: rgba(255, 255, 255, 0.94);
				border-bottom: 1px solid #f5bfd8;
				box-shadow: 0 6px 24px rgba(152, 21, 97, 0.05);
			}

			.brand-macalie {
				font-family: 'Playfair Display', Georgia, serif;
				color: #d92b79;
				font-weight: 700;
				font-size: 24px;
				letter-spacing: 1px;
				text-decoration: none;
				display: inline-flex;
				align-items: center;
				gap: 10px;
			}

			.brand-macalie:hover {
				color: #981561;
			}

			.brand-icon-macalie {
				width: 36px;
				height: 36px;
				border-radius: 12px;
				background: linear-gradient(135deg, #fffbe0 0%, #ffe885 100%);
				border: 1.5px solid #f3b8d4;
				color: #801b44;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				box-shadow: 0 6px 14px rgba(217, 43, 121, 0.14);
				flex-shrink: 0;
			}

			.navbar-macalie .nav-link {
				color: #5a3849;
				font-weight: 500;
				font-size: 14px;
				padding: 8px 14px;
			}

			.navbar-macalie .nav-link:hover,
			.navbar-macalie .nav-link.active {
				color: #981561;
				background-color: #fde4f0;
				border-radius: 999px;
				font-weight: 600;
			}

			/* Tombol & badge */
			.btn-macalie {
				background: linear-gradient(135deg, #e83886 0%, #c8236d 100%);
				color: #ffffff;
				border: 1.5px solid #ffe885;
				border-radius: 999px;
				padding: 10px 24px;
				font-weight: 600;
				box-shadow: 0 8px 20px rgba(217, 43, 121, 0.18);
			}

			.btn-macalie:hover {
				background: linear-gradient(135deg, #cf2973 0%, #a81959 100%);
				color: #fffdf0;
			}

			.btn-outline-macalie {
				background-color: #ffffff;
				color: #801b44;
				border: 1.5px solid #f3b8d4;
				border-radius: 999px;
				padding: 10px 22px;
				font-weight: 600;
			}

			.btn-outline-macalie:hover {
				background-color: #fff6c2;
				color: #801b44;
				border-color: #e9b949;
			}

			.badge-macalie {
				background-color: #fff5ba;
				color: #801b44;
				border: 1px solid #f5bfd8;
				border-radius: 999px;
				padding: 6px 16px;
				font-size: 11px;
				font-weight: 700;
				letter-spacing: 0.8px;
				text-transform: uppercase;
				display: inline-block;
			}

			/* Kartu & hero section */
			.card-macalie {
				background-color: #ffffff;
				border: 1px solid #f5c6dc;
				border-radius: 24px;
				box-shadow: 0 12px 30px rgba(152, 21, 97, 0.06);
			}

			.hero-macalie {
				background: radial-gradient(circle at 85% 20%, rgba(255, 243, 168, 0.55) 0%, transparent 45%),
							linear-gradient(130deg, #fff2f8 0%, #ffe0ee 58%, #ffd4e8 100%);
				border: 1.5px solid #f4bdd8;
				border-radius: 28px;
				box-shadow: 0 14px 34px rgba(152, 21, 97, 0.08);
			}

			/* Footer */
			.footer-macalie {
				background-color: #fff0f7;
				border-top: 2px solid #ffe885;
				color: #7a5668;
			}
		</style>					
		@stack('styles')
	</head>
	
	<body>

		<!-- START NAVBAR -->  
		<nav class="navbar navbar-expand-lg navbar-macalie sticky-top">
			<div class="container">
				<div class="row w-100 align-items-center mx-0">
					<div class="col-lg-3 col-6 px-0">
						<a class="navbar-brand brand-macalie" href="{{ route('user.home') }}">
							<span class="brand-icon-macalie">
								<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
									<path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5z"/>
								</svg>
							</span>
							<span>MACALIE</span>
						</a>
					</div><!--- END COL -->
					
					<div class="col-lg-6 px-0">
						<button class="navbar-toggler ms-auto d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navUserMacalie">
							<span class="navbar-toggler-icon"></span>
						</button>
						<div class="collapse navbar-collapse" id="navUserMacalie">
							<ul class="navbar-nav mx-auto mb-2 mb-lg-0">							  
								<li class="nav-item">
									<a class="nav-link {{ request()->routeIs('user.home') ? 'active' : '' }}" href="{{ route('user.home') }}">Home</a>
								</li>
								<li class="nav-item">
									<a class="nav-link {{ request()->routeIs('user.kamar.*') ? 'active' : '' }}" href="{{ route('user.kamar.index') }}">Our Rooms</a>
								</li>
								<li class="nav-item">
									<a class="nav-link {{ request()->routeIs('user.contact') ? 'active' : '' }}" href="{{ route('user.contact') }}">Contact Us</a>
								</li>
								@auth
									<li class="nav-item">
										<a class="nav-link {{ request()->routeIs('user.pemesanan.*') ? 'active' : '' }}" href="{{ route('user.pemesanan.index') }}">Reservations</a>
									</li>
									<li class="nav-item">
										<a class="nav-link {{ request()->routeIs('user.pembayaran.*') ? 'active' : '' }}" href="{{ route('user.pembayaran.index') }}">Payments</a>
									</li>
									<li class="nav-item">
										<a class="nav-link {{ request()->routeIs('user.checkin.*') ? 'active' : '' }}" href="{{ route('user.checkin.index') }}">Check-In</a>
									</li>
									<li class="nav-item">
										<a class="nav-link {{ request()->routeIs('user.checkout.*') ? 'active' : '' }}" href="{{ route('user.checkout.index') }}">Check-Out</a>
									</li>
								@endauth
							</ul>
						</div>
					</div><!--- END COL -->
					
					<div class="col-lg-3 col-6 px-0 text-end">
						{{-- Tampil hanya untuk tamu (belum login) --}}
						@guest
							<a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Sign In</a>
							<a href="{{ route('register') }}" class="btn btn-sm btn-macalie">Create Account</a>
						@endguest
						
						{{-- Tampil hanya untuk yang sudah login --}}
						@auth
							@if (Auth::user()->isAdmin())
								<a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary rounded-pill">Admin</a>
							@else
								<a href="{{ route('user.profil') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Halo, {{ Str::before(Auth::user()->name, ' ') }}</a>
							@endif
						
							<form action="{{ route('logout') }}" method="POST" class="d-inline">
								@csrf
								<button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Sign Out</button>
							</form>
						@endauth
					</div><!--- END COL -->
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</nav> 	  
		<!-- END NAVBAR -->	
        
		<!-- START MAIN CONTENT -->
		<main class="py-4 py-md-5">
			<div class="container">
				@include('admin._alert')
				@yield('content')
			</div><!--- END CONTAINER -->
		</main>
		<!-- END MAIN CONTENT -->
		
		<!-- START FOOTER -->
		<footer class="footer-macalie py-4 mt-5">
			<div class="container">				
				<div class="row">						
					<div class="col-12 text-center small">
						<p class="mb-0">&copy; {{ date('Y') }} Kost MACALIE. All Rights Reserved.</p>
					</div><!--- END COL -->	
				</div><!--- END ROW -->					
			</div><!--- END CONTAINER -->
		</footer>
		<!-- END FOOTER -->	
	
		<!-- Latest compiled and minified Bootstrap -->
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
		@stack('scripts')
	</body>
</html>