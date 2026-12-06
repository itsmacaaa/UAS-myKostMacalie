<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Kost MACALIE')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #fff8fb;
            color: #2b1a24;
        }
        .topbar-admin {
            background-color: #ffffff;
            border-bottom: 1px solid #f5dce7;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Desktop -->
            <div class="col-md-3 col-lg-2 p-0 d-none d-md-block">
                @include('layout.sidebar-admin')
            </div>

            <!-- Konten Utama -->
            <div class="col-md-9 col-lg-10 p-0">
                <header class="topbar-admin px-4 py-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-sm btn-outline-secondary d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobileAdmin">
                            Menu
                        </button>
                        <span class="fw-semibold" style="color: #f04e98;">@yield('title', 'Dashboard Admin')</span>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <span class="small" style="color: #7c6773;">
                            {{ Auth::user()->name ?? 'Admin MACALIE' }}
                        </span>
                        <form action="{{ route('user.auth.logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger">Keluar</button>
                        </form>
                    </div>
                </header>

                <!-- Offcanvas Sidebar Mobile -->
                <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="sidebarMobileAdmin">
                    <div class="offcanvas-header" style="background-color: #fff5f9; border-bottom: 1px solid #f5dce7;">
                        <h5 class="offcanvas-title fw-bold" style="color: #f04e98;">MACALIE Admin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                    </div>
                    <div class="offcanvas-body p-0">
                        @include('layout.sidebar-admin')
                    </div>
                </div>

                <main class="p-3 p-md-4">
                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>