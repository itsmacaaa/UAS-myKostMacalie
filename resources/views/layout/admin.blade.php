<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Admin - Kost MACALIE')</title>
  <title>@yield('title', 'Admin - Kost MACALIE')</title>
  <link rel="icon" href="{{ asset('logo.jpg') }}">
  <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/bootstrap-icons/bootstrap-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.css') }}">
  <style>
    body {
      background-color: #ffeef5;
      color: #801b44;
      margin: 0;
    }
    .admin-shell {
      display: flex;
      min-height: 100vh;
      width: 100%;
    }
    .admin-sidebar-wrap {
      width: 250px;
      min-width: 250px;
      flex-shrink: 0;
    }
    .admin-content-wrap {
      flex: 1;
      min-width: 0;
      display: flex;
      flex-direction: column;
    }
    .topbar-admin {
      background-color: #fff5f9;
      border-bottom: 1px solid #f5dce7;
      color: #981561;
    }
    @media (max-width: 767.98px) {
      .admin-sidebar-wrap {
        display: none;
      }
    }
  </style>
  @stack('styles')
</head>
<body>
  @php
    $pemesananMasuk = \App\Models\Pemesanan::count();
  @endphp

  <div class="admin-shell">
    <!-- Sidebar Desktop di Kiri -->
    <div class="admin-sidebar-wrap">
      @include('layout.sidebar-admin')
    </div>

    <!-- Area Konten di Kanan -->
    <div class="admin-content-wrap">
      <header class="topbar-admin px-4 py-3 d-flex justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
          <button class="btn btn-sm btn-outline-secondary d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobileAdmin">
            <i class="bi bi-list"></i> Menu
          </button>
          <span class="fw-semibold" style="color: #981561;">@yield('title', 'Dashboard Admin')</span>
        </div>

        <!-- Lonceng, Profil, dan Sign Out di Pojok Kanan -->
        <div class="d-flex align-items-center gap-3 ms-auto flex-shrink-0">
          <!-- Ikon Notifikasi di Topbar Layout -->
          <div class="dropdown">
            <button
              class="btn btn-sm position-relative d-flex align-items-center justify-content-center"
              type="button"
              data-bs-toggle="dropdown"
              aria-expanded="false"
              title="Notifikasi"
              style="width: 36px; height: 36px; border-radius: 50%; background-color: #ffffff; color: #981561; border: 1px solid #f5dce7;"
            >
              <i class="bi bi-bell"></i>
              @if ($pemesananMasuk > 0)
                <span
                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                  style="background-color: #e93b88; color: #ffffff; font-size: 0.65rem;"
                >
                  {{ $pemesananMasuk }}
                </span>
              @endif
            </button>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm p-2" style="min-width: 250px; border-color: #f5dce7; background-color: #fffdf0;">
              <li class="dropdown-header small fw-bold" style="color: #981561;">Notifikasi</li>
              <li>
                <a class="dropdown-item small rounded-2" href="{{ route('admin.pemesanan.index') }}" style="color: #801b44;">
                  <i class="bi bi-journal-check me-2"></i>Pemesanan Masuk: <strong>{{ $pemesananMasuk }}</strong>
                </a>
              </li>
              <li>
                <a class="dropdown-item small rounded-2" href="{{ route('admin.transaksi.index') }}" style="color: #801b44;">
                  <i class="bi bi-credit-card me-2"></i>Cek Transaksi Pembayaran
                </a>
              </li>
            </ul>
          </div>

          <div class="dropdown">
            <button class="btn btn-sm dropdown-toggle d-flex align-items-center gap-2 fw-semibold"
                    type="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    style="color: #801b44; background-color: #ffffff; border: 1px solid #f5dce7; border-radius: 10px;">
              <i class="bi bi-person-circle" style="color: #981561;"></i>
              <span>{{ Auth::user()->name }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="border-color: #f5dce7;">
              <li class="dropdown-header small">{{ Auth::user()->email }}</li>
              <li>
                <a class="dropdown-item" href="{{ route('admin.profil.index') }}">
                  <i class="bi bi-person me-2"></i>Profil Admin
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ route('admin.profil.edit') }}">
                  <i class="bi bi-pencil-square me-2"></i>Edit Profil
                </a>
              </li>
              <li>
                <a class="dropdown-item" href="{{ route('user.home') }}">
                  <i class="bi bi-globe me-2"></i>View User Page
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                  </button>
                </form>
              </li>
            </ul>
          </div>

          <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger">Sign Out</button>
          </form>
        </div>
      </header>

      <!-- Offcanvas Sidebar Mobile -->
      <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="sidebarMobileAdmin">
        <div class="offcanvas-header" style="background-color: #fff5f9; border-bottom: 1px solid #f5dce7;">
          <h5 class="offcanvas-title fw-bold" style="color: #981561;">MACALIE Admin</h5>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
          @include('layout.sidebar-admin')
        </div>
      </div>

      <main class="p-3 p-md-4 flex-grow-1">
        @yield('content')
      </main>
    </div>
  </div>

  <script src="{{ asset('assetsAdmin/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assetsAdmin/libs/flatpickr/flatpickr.min.js') }}"></script>
  @stack('scripts')
</body>
</html>