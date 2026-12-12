<!-- ==========================================
         START: Sidebar Component
         ========================================== -->
<aside class="d-flex flex-column justify-content-between p-3 h-100"
       style="background-color: #fff5f9; border-right: 1px solid #f5dce7; min-height: 100vh;">
  <div>
    <div class="mb-4 pb-2" style="border-bottom: 1px solid #f5dce7;">
      <a href="{{ route('admin.dashboard') }}" class="text-decoration-none fw-bold fs-5" style="color: #981561;">
        MACALIE Residence
      </a>
      <div class="small" style="color: #801b44;">Premium Living Management</div>
    </div>

    <div class="px-2 mb-2 small fw-bold text-uppercase" style="color: #9e7b8b; letter-spacing: 0.06em;">
      Dashboard
    </div>

    <ul class="nav flex-column gap-1">
      <li class="nav-item">
        <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'text-white fw-semibold' : 'text-dark' }}"
           style="{{ request()->routeIs('admin.dashboard') ? 'background-color: #f04e98;' : '' }}"
           href="{{ route('admin.dashboard') }}">
          <i class="bi bi-grid me-2"></i>Dashboard
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.kamar.*') ? 'text-white fw-semibold' : 'text-dark' }}"
           style="{{ request()->routeIs('admin.kamar.*') ? 'background-color: #f04e98;' : '' }}"
           href="{{ route('admin.kamar.index') }}">
          <i class="bi bi-door-open me-2"></i>Our Rooms
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.kategori.*') ? 'text-white fw-semibold' : 'text-dark' }}"
           style="{{ request()->routeIs('admin.kategori.*') ? 'background-color: #f04e98;' : '' }}"
           href="{{ route('admin.kategori.index') }}">
          <i class="bi bi-tags me-2"></i>Room Types
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.pengguna.*') ? 'text-white fw-semibold' : 'text-dark' }}"
           style="{{ request()->routeIs('admin.pengguna.*') ? 'background-color: #f04e98;' : '' }}"
           href="{{ route('admin.pengguna.index') }}">
          <i class="bi bi-people me-2"></i>Our Guests
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.pemesanan.*') ? 'text-white fw-semibold' : 'text-dark' }}"
           style="{{ request()->routeIs('admin.pemesanan.*') ? 'background-color: #f04e98;' : '' }}"
           href="{{ route('admin.pemesanan.index') }}">
          <i class="bi bi-journal-check me-2"></i>Bookings
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.transaksi.*') ? 'text-white fw-semibold' : 'text-dark' }}"
           style="{{ request()->routeIs('admin.transaksi.*') ? 'background-color: #f04e98;' : '' }}"
           href="{{ route('admin.transaksi.index') }}">
          <i class="bi bi-receipt me-2"></i>Payments
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.checkin.*') ? 'text-white fw-semibold' : 'text-dark' }}"
           style="{{ request()->routeIs('admin.checkin.*') ? 'background-color: #f04e98;' : '' }}"
           href="{{ route('admin.checkin.index') }}">
          <i class="bi bi-box-arrow-in-right me-2"></i>Check-In
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.checkout.*') ? 'text-white fw-semibold' : 'text-dark' }}"
           style="{{ request()->routeIs('admin.checkout.*') ? 'background-color: #f04e98;' : '' }}"
           href="{{ route('admin.checkout.index') }}">
          <i class="bi bi-box-arrow-right me-2"></i>Check-Out
        </a>
      </li>
    </ul>
  </div>

  <!-- Bagian Bawah Sidebar: Profil Admin -->
  <div class="mt-4 pt-3" style="border-top: 1px solid #f5dce7;">
    <a href="{{ route('admin.profil.index') }}"
       class="d-flex align-items-center gap-2 p-2 rounded text-decoration-none {{ request()->routeIs('admin.profil.*') ? 'text-white fw-semibold' : 'text-dark' }}"
       style="{{ request()->routeIs('admin.profil.*') ? 'background-color: #f04e98;' : 'background-color: #ffffff; border: 1px solid #f5dce7;' }}">
      <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold flex-shrink-0"
           style="width: 34px; height: 34px; background-color: {{ request()->routeIs('admin.profil.*') ? '#ffffff' : '#981561' }}; color: {{ request()->routeIs('admin.profil.*') ? '#981561' : '#ffffff' }};">
        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
      </div>
      <div class="small overflow-hidden">
        <div class="fw-semibold text-truncate" style="color: {{ request()->routeIs('admin.profil.*') ? '#ffffff' : '#801b44' }};">{{ Auth::user()->name }}</div>
        <div class="text-truncate" style="font-size: 0.75rem; color: {{ request()->routeIs('admin.profil.*') ? '#ffeef5' : '#7c6773' }};">{{ Auth::user()->email }}</div>
      </div>
    </a>
  </div>
</aside>
<!-- ==========================================
         END: Sidebar Component
         ========================================== -->