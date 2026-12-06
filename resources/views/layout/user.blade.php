<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kost MACALIE')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff8fb;
            color: #2b1a24;
        }
        .navbar-macalie {
            background-color: #ffffff;
            border-bottom: 1px solid #f4bbd7;
        }
        .brand-macalie {
            color: #f04e98;
            font-weight: 700;
        }
        .btn-macalie {
            background-color: #f04e98;
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 8px 18px;
        }
        .btn-macalie:hover {
            background-color: #d93d84;
            color: #ffffff;
        }
        .card-macalie {
            background-color: #ffffff;
            border: 1px solid #f4bbd7;
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(240, 78, 152, 0.06);
        }
        .badge-macalie {
            background-color: #fde7f1;
            color: #801b44;
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 12px;
        }
        .hero-macalie {
            background: linear-gradient(120deg, #fff5f9 0%, #ffffff 55%, #fde7f1 100%);
            border: 1px solid #f4bbd7;
            border-radius: 22px;
        }
        .footer-macalie {
            background-color: #fff5f9;
            border-top: 1px solid #f4bbd7;
            color: #7c6773;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-macalie sticky-top">
        <div class="container">
            <a class="navbar-brand brand-macalie" href="{{ route('user.home') }}">MACALIE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUserMacalie">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navUserMacalie">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.kamar.index') }}">Kamar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('user.contact') }}">Contact</a>
                    </li>
                    @if(auth()->check())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.pemesanan.index') }}">Pemesanan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.pembayaran.index') }}">Pembayaran</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.checkin.index') }}">Check-In</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.checkout.index') }}">Check-Out</a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @if(auth()->check())
                        <a href="{{ route('user.profil') }}" class="btn btn-sm btn-outline-secondary rounded-pill">Profil</a>
                        @if((Auth::user()->role ?? '') === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary rounded-pill">Admin</a>
                        @endif
                        <form action="{{ route('user.auth.logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('user.auth.login') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Login</a>
                        <a href="{{ route('user.auth.register') }}" class="btn btn-sm btn-macalie">Daftar</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @include('admin._alert')
            @yield('content')
        </div>
    </main>

    <footer class="footer-macalie py-4 mt-5">
        <div class="container text-center small">
            &copy; {{ date('Y') }} Kost MACALIE. Semua hak dilindungi.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>