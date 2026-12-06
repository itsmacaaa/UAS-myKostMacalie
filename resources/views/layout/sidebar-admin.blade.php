<!-- ==========================================
         START: Sidebar Component
         Highly polished, pink-themed sticky navigation
         ========================================== -->
  <aside class="p-3" style="background-color: #fff5f9; border-right: 1px solid #f5dce7; min-height: 100vh;">
    <div class="mb-4 pb-2" style="border-bottom: 1px solid #f5dce7;">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none fw-bold fs-5" style="color: #f04e98;">
            MACALIE Admin
        </a>
        <div class="small" style="color: #7c6773;">Panel Pengelola Kost</div>
    </div>

    <ul class="nav flex-column gap-1">
        <li class="nav-item">
            <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'text-white fw-semibold' : 'text-dark' }}"
               style="{{ request()->routeIs('admin.dashboard') ? 'background-color: #f04e98;' : '' }}"
               href="{{ route('admin.dashboard') }}">
                Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.kamar.*') ? 'text-white fw-semibold' : 'text-dark' }}"
               style="{{ request()->routeIs('admin.kamar.*') ? 'background-color: #f04e98;' : '' }}"
               href="{{ route('admin.kamar.index') }}">
                Data Kamar
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.kategori.*') ? 'text-white fw-semibold' : 'text-dark' }}"
               style="{{ request()->routeIs('admin.kategori.*') ? 'background-color: #f04e98;' : '' }}"
               href="{{ route('admin.kategori.index') }}">
                Kategori Kamar
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.pengguna.*') ? 'text-white fw-semibold' : 'text-dark' }}"
               style="{{ request()->routeIs('admin.pengguna.*') ? 'background-color: #f04e98;' : '' }}"
               href="{{ route('admin.pengguna.index') }}">
                Data Pengguna
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.pemesanan.*') ? 'text-white fw-semibold' : 'text-dark' }}"
               style="{{ request()->routeIs('admin.pemesanan.*') ? 'background-color: #f04e98;' : '' }}"
               href="{{ route('admin.pemesanan.index') }}">
                Pemesanan
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.transaksi.*') ? 'text-white fw-semibold' : 'text-dark' }}"
               style="{{ request()->routeIs('admin.transaksi.*') ? 'background-color: #f04e98;' : '' }}"
               href="{{ route('admin.transaksi.index') }}">
                Transaksi
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.checkin.*') ? 'text-white fw-semibold' : 'text-dark' }}"
               style="{{ request()->routeIs('admin.checkin.*') ? 'background-color: #f04e98;' : '' }}"
               href="{{ route('admin.checkin.index') }}">
                Check-In
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.checkout.*') ? 'text-white fw-semibold' : 'text-dark' }}"
               style="{{ request()->routeIs('admin.checkout.*') ? 'background-color: #f04e98;' : '' }}"
               href="{{ route('admin.checkout.index') }}">
                Check-Out
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link rounded px-3 py-2 {{ request()->routeIs('admin.profil.*') ? 'text-white fw-semibold' : 'text-dark' }}"
               style="{{ request()->routeIs('admin.profil.*') ? 'background-color: #f04e98;' : '' }}"
               href="{{ route('admin.profil.index') }}">
                Profil Admin
            </a>
        </li>

        <li class="nav-item mt-3 pt-2" style="border-top: 1px solid #f5dce7;">
            <a class="nav-link rounded px-3 py-2 text-dark" href="{{ route('user.home') }}">
                Lihat Halaman User
            </a>
        </li>
    </ul>
  </aside>
  <!-- ==========================================
         END: Sidebar Component
         ========================================== -->