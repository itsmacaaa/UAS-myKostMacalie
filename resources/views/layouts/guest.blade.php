<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<!-- START HEAD -->
	<head>
		<!-- Meta -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
		<title>{{ config('app.name', 'Kost MACALIE') }}</title>
		<link rel="icon" href="{{ asset('logo.jpg') }}">

		<!-- Fonts -->
		<link rel="preconnect" href="https://fonts.bunny.net">
		<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

		<!-- Scripts -->
		@vite(['resources/css/app.css', 'resources/js/app.js'])

		<!-- START MACALIE GUEST THEME STYLES -->
		<style>
			:root {
				--macalie-pink-bg: #fff6fa;
				--macalie-pink-soft: #ffe0ee;
				--macalie-pink-accent: #d92b79;
				--macalie-pink-deep: #801b44;
				--macalie-yellow-soft: #fff6b8;
				--macalie-yellow-cream: #fffbe0;
				--macalie-yellow-gold: #ffe885;
			}

			body.macalie-guest-body {
				font-family: 'Plus Jakarta Sans', 'Figtree', sans-serif;
				color: #5c3b4c;
				background:
					radial-gradient(circle at 12% 14%, var(--macalie-yellow-cream) 0%, transparent 38%),
					radial-gradient(circle at 88% 18%, var(--macalie-pink-soft) 0%, transparent 42%),
					linear-gradient(180deg, #fffafd 0%, var(--macalie-pink-bg) 52%, #ffeef5 100%);
				min-height: 100vh;
				position: relative;
				overflow-x: hidden;
			}

			.macalie-font-display {
				font-family: 'Playfair Display', Georgia, serif;
			}

			.macalie-guest-shell {
				min-height: 100vh;
				display: flex;
				flex-direction: column;
				justify-content: center;
				align-items: center;
				padding: 2.5rem 1rem;
				position: relative;
				z-index: 1;
			}

			.macalie-brand-header {
				text-align: center;
				margin-bottom: 1.5rem;
			}

			.macalie-brand-ring {
				width: 104px;
				height: 104px;
				margin: 0 auto 0.85rem auto;
				padding: 6px;
				border-radius: 9999px;
				background: linear-gradient(135deg, var(--macalie-pink-soft) 0%, var(--macalie-yellow-soft) 55%, var(--macalie-pink-soft) 100%);
				border: 1.5px solid #f5bed7;
				box-shadow: 0 12px 28px rgba(217, 43, 121, 0.14), 0 0 0 5px rgba(255, 251, 224, 0.7);
				display: flex;
				align-items: center;
				justify-content: center;
				overflow: hidden;
			}

			.macalie-brand-ring img {
				width: 100%;
				height: 100%;
				object-fit: cover;
				border-radius: 9999px;
			}

			.macalie-guest-pill {
				display: inline-flex;
				align-items: center;
				gap: 0.4rem;
				padding: 0.28rem 0.85rem;
				border-radius: 9999px;
				background: linear-gradient(135deg, var(--macalie-yellow-cream) 0%, var(--macalie-yellow-soft) 100%);
				border: 1px solid var(--macalie-yellow-gold);
				color: var(--macalie-pink-deep);
				font-size: 0.72rem;
				font-weight: 700;
				letter-spacing: 0.08em;
				text-transform: uppercase;
				margin-bottom: 0.45rem;
			}

			.macalie-guest-title {
				font-family: 'Playfair Display', Georgia, serif;
				color: var(--macalie-pink-deep);
				font-size: 1.65rem;
				font-weight: 700;
				line-height: 1.2;
				margin: 0;
			}

			.macalie-guest-subtitle {
				color: #7c6773;
				font-size: 0.875rem;
				margin: 0.3rem 0 0 0;
			}

			.macalie-guest-card {
				width: 100%;
				max-width: 28rem;
				background: rgba(255, 255, 255, 0.94);
				border: 1.5px solid #f6c6dc;
				border-radius: 24px;
				padding: 1.75rem 1.6rem;
				box-shadow: 0 20px 44px rgba(217, 43, 121, 0.11), 0 0 0 6px rgba(255, 246, 184, 0.45);
				backdrop-filter: blur(8px);
				overflow: hidden;
			}

			.macalie-guest-card button[type="submit"],
			.macalie-guest-card .btn-primary {
				background: linear-gradient(135deg, var(--macalie-pink-accent) 0%, #f04e98 100%) !important;
				border: 1.5px solid var(--macalie-yellow-gold) !important;
				color: var(--macalie-yellow-cream) !important;
				border-radius: 9999px !important;
				font-weight: 700 !important;
				box-shadow: 0 8px 20px rgba(217, 43, 121, 0.22) !important;
			}

			.macalie-guest-card a {
				color: var(--macalie-pink-deep);
			}

			.macalie-guest-card a:hover {
				color: var(--macalie-pink-accent);
			}

			.macalie-guest-footer {
				margin-top: 1.25rem;
				text-align: center;
				font-size: 0.78rem;
				color: #7c6773;
			}

			.macalie-guest-footer a {
				color: var(--macalie-pink-deep);
				font-weight: 600;
				text-decoration: none;
				border-bottom: 1px dashed #e698ba;
			}

			.macalie-guest-footer a:hover {
				color: var(--macalie-pink-accent);
				border-bottom-color: var(--macalie-pink-accent);
			}
		</style>
		<!-- END MACALIE GUEST THEME STYLES -->
	</head>
	<!-- END HEAD -->

	<!-- START BODY -->
	<body class="macalie-guest-body antialiased">
		<!-- START GUEST SHELL -->
		<div class="macalie-guest-shell">
			<!-- START BRAND HEADER -->
			<div class="macalie-brand-header">
				<a href="{{ url('/') }}" aria-label="Beranda Kost MACALIE">
					<div class="macalie-brand-ring">
						<img src="{{ asset('assetsUser/img/icon.jpg') }}" alt="Logo Kost MACALIE">
					</div>
				</a>
				<span class="macalie-guest-pill">Kost MACALIE &bull; Akses Penghuni</span>
				<h1 class="macalie-guest-title">Kost MACALIE</h1>				
			</div><!--- END BRAND HEADER -->
			<!-- END BRAND HEADER -->

			<!-- START SLOT CONTAINER -->
			<div class="macalie-guest-card">
				{{ $slot }}
			</div><!--- END SLOT CONTAINER -->
			<!-- END SLOT CONTAINER -->

			<!-- START GUEST FOOTER -->
			<div class="macalie-guest-footer">
				<span>&copy; {{ date('Y') }} Kost MACALIE</span>
				<span class="mx-1">&bull;</span>
				<a href="{{ url('/') }}">Back to Home</a>
			</div><!--- END GUEST FOOTER -->
			<!-- END GUEST FOOTER -->
		</div><!--- END GUEST SHELL -->
		<!-- END GUEST SHELL -->
	</body>
	<!-- END BODY -->
</html>