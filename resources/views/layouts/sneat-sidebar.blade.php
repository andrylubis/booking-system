<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="{{ route('dashboard') }}" class="app-brand-link">
      <span class="app-brand-logo demo">
        <!-- You can insert a logo SVG here -->
      </span>
      <span class="app-brand-text demo menu-text fw-bold ms-2">Booking Sys</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <a href="{{ route('dashboard') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div data-i18n="Dashboard">Dashboard</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Booking</span>
    </li>
    
    <li class="menu-item {{ request()->routeIs('room-bookings.*') ? 'active' : '' }}">
      <a href="{{ route('room-bookings.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-building-house"></i>
        <div data-i18n="Booking Ruangan">Booking Ruangan</div>
      </a>
    </li>
    
    <li class="menu-item {{ request()->routeIs('vehicle-bookings.*') ? 'active' : '' }}">
      <a href="{{ route('vehicle-bookings.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-car"></i>
        <div data-i18n="Booking Kendaraan">Booking Kendaraan</div>
      </a>
    </li>

    @hasanyrole('Super Admin|Admin')
    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Master Data</span>
    </li>

    <li class="menu-item {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
      <a href="{{ route('rooms.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-door-open"></i>
        <div data-i18n="Manajemen Ruangan">Manajemen Ruangan</div>
      </a>
    </li>

    <li class="menu-item {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
      <a href="{{ route('vehicles.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-taxi"></i>
        <div data-i18n="Manajemen Kendaraan">Manajemen Kendaraan</div>
      </a>
    </li>

    <li class="menu-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
      <a href="{{ route('users.index') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-user"></i>
        <div data-i18n="Manajemen User">Manajemen User</div>
      </a>
    </li>
    @endhasanyrole
  </ul>
</aside>
