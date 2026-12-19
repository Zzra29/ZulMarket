@php
  $currentUser = auth()->user();
  $isMasterActive = request()->routeIs('members.*', 'categories.*', 'products.*', 'users.*');
  $isTransactionActive = request()->routeIs('transactions.*');
  $isReportActive = request()->routeIs('reports.*');
@endphp

<!--begin::Header-->
<nav class="app-header navbar navbar-expand bg-body">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Start Navbar Links-->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a
          class="nav-link"
          data-lte-toggle="sidebar"
          href="#"
          role="button"
          aria-label="Toggle sidebar"
        >
          <i class="bi bi-list"></i>
        </a>
      </li>
      <li class="nav-item d-none d-md-inline-flex align-items-center ms-2">
        <a
          href="{{ route('transactions.order') }}"
          class="btn btn-sm btn-primary btn-pill px-3 d-inline-flex align-items-center gap-1"
        >
          <i class="bi bi-cart-plus"></i>
          <span>Kasir (POS)</span>
        </a>
      </li>
    </ul>
    <!--end::Start Navbar Links-->

    <!--begin::Navbar Search-->
    <form
      class="navbar-search d-none d-xl-block ms-3"
      role="search"
      action="{{ route('search') }}"
      method="GET"
    >
      <label for="navbar-search-input" class="visually-hidden">Search</label>
      <div class="navbar-search-field">
        <input
          type="search"
          id="navbar-search-input"
          name="q"
          value="{{ request('q') }}"
          class="form-control"
          placeholder="Cari produk, member, invoice…"
          autocomplete="off"
        />
        <button class="navbar-search-submit" type="submit" aria-label="Submit search">
          <i class="bi bi-search" aria-hidden="true"></i>
        </button>
      </div>
    </form>
    <!--end::Navbar Search-->

    <!--begin::End Navbar Links-->
    <ul class="navbar-nav ms-auto">
      <!--begin::Search (small screens)-->
      <li class="nav-item d-xl-none">
        <a class="nav-link" href="{{ route('search') }}" aria-label="Search">
          <i class="bi bi-search" aria-hidden="true"></i>
        </a>
      </li>
      <!--end::Search-->

      <!--begin::Fullscreen Toggle-->
      <li class="nav-item">
        <a
          class="nav-link"
          href="#"
          data-lte-toggle="fullscreen"
          aria-label="Toggle fullscreen"
        >
          <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
          <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
        </a>
      </li>
      <!--end::Fullscreen Toggle-->

      <!--begin::Color Mode Toggle (#6010)-->
      <li class="nav-item dropdown">
        <a
          class="nav-link"
          href="#"
          id="bd-theme"
          aria-label="Toggle color scheme"
          data-bs-toggle="dropdown"
          aria-expanded="false"
        >
          <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
          <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
          <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
        </a>
        <ul
          class="dropdown-menu dropdown-menu-end"
          aria-labelledby="bd-theme"
          style="--bs-dropdown-min-width: 8rem"
        >
          <li>
            <button
              type="button"
              class="dropdown-item d-flex align-items-center"
              data-bs-theme-value="light"
              aria-pressed="false"
            >
              <i class="bi bi-sun-fill me-2"></i>
              Light
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
          <li>
            <button
              type="button"
              class="dropdown-item d-flex align-items-center"
              data-bs-theme-value="dark"
              aria-pressed="false"
            >
              <i class="bi bi-moon-fill me-2"></i>
              Dark
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
          <li>
            <button
              type="button"
              class="dropdown-item d-flex align-items-center active"
              data-bs-theme-value="auto"
              aria-pressed="true"
            >
              <i class="bi bi-circle-half me-2"></i>
              Auto
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
        </ul>
      </li>
      <!--end::Color Mode Toggle-->

      <!--begin::User Menu Dropdown-->
      @if ($currentUser)
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
            <img
              src="{{ $currentUser->avatar_url }}"
              class="user-image rounded-circle shadow object-fit-cover"
              alt="{{ $currentUser->name }}"
            />
            <span class="d-none d-xl-inline">{{ $currentUser->name }}</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
            <!--begin::User Image-->
            <li class="user-header text-bg-primary">
              <img
                src="{{ $currentUser->avatar_url }}"
                class="rounded-circle shadow object-fit-cover"
                alt="{{ $currentUser->name }}"
              />
              <p>
                {{ $currentUser->name }} - {{ ucfirst($currentUser->role) }}
                <small>Bergabung {{ $currentUser->created_at?->translatedFormat('M Y') }}</small>
              </p>
            </li>
            <!--end::User Image-->
            <!--begin::Menu Body-->
            <li class="user-body">
              <div class="row text-center">
                <div class="col-4">
                  <a href="{{ route('transactions.order') }}" class="text-decoration-none">Kasir</a>
                </div>
                <div class="col-4">
                  <a href="{{ route('transactions.history') }}" class="text-decoration-none">Riwayat</a>
                </div>
                <div class="col-4">
                  <a href="{{ route('reports.transactions') }}" class="text-decoration-none">Laporan</a>
                </div>
              </div>
            </li>
            <!--end::Menu Body-->
            <!--begin::Menu Footer-->
            <li class="user-footer d-flex justify-content-between align-items-center">
              <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-person-gear me-1"></i>Profile
              </a>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                  <i class="bi bi-box-arrow-right me-1"></i>Sign out
                </button>
              </form>
            </li>
            <!--end::Menu Footer-->
          </ul>
        </li>
      @endif
      <!--end::User Menu Dropdown-->
    </ul>
    <!--end::End Navbar Links-->
  </div>
  <!--end::Container-->
</nav>
<!--end::Header-->

<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <!--begin::Brand Link-->
    <a href="{{ route('dashboard') }}" class="brand-link">
      <!--begin::Brand Image-->
      <img
        src="{{ asset('assets/assets/img/Zz.png') }}"
        alt="ZulMarket Logo"
        class="brand-image opacity-75 shadow"
      />
      <!--end::Brand Image-->
      <!--begin::Brand Text-->
      <span class="brand-text fw-light">ZulMarketZzz</span>
      <!--end::Brand Text-->
    </a>
    <!--end::Brand Link-->
  </div>
  <!--end::Sidebar Brand-->

  <!--begin::Sidebar Search-->
  <div class="sidebar-search" role="search">
    <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
    <input
      type="search"
      id="sidebar-search-input"
      class="form-control form-control-sm"
      placeholder="Filter menu…"
      autocomplete="off"
      data-lte-toggle="sidebar-search"
      data-lte-target="#navigation"
    />
    <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
      No matching pages.
    </p>
  </div>
  <!--end::Sidebar Search-->

  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Main navigation">
      <!--begin::Sidebar Menu-->
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        data-accordion="false"
        id="navigation"
      >
        <li class="nav-item">
          <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <li class="nav-item {{ $isMasterActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isMasterActive ? 'active' : '' }}">
            <i class="nav-icon bi bi-database-gear"></i>
            <p>
              Master Data
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                <i class="nav-icon bi {{ request()->routeIs('members.*') ? 'bi-circle-fill' : 'bi-circle' }}"></i>
                <p>Members</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="nav-icon bi {{ request()->routeIs('categories.*') ? 'bi-circle-fill' : 'bi-circle' }}"></i>
                <p>Categories</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="nav-icon bi {{ request()->routeIs('products.*') ? 'bi-circle-fill' : 'bi-circle' }}"></i>
                <p>Products</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="nav-icon bi {{ request()->routeIs('users.*') ? 'bi-circle-fill' : 'bi-circle' }}"></i>
                <p>Users</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item {{ $isTransactionActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isTransactionActive ? 'active' : '' }}">
            <i class="nav-icon bi bi-wallet"></i>
            <p>
              Transactions
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{ route('transactions.order') }}" class="nav-link {{ request()->routeIs('transactions.order') ? 'active' : '' }}">
                <i class="nav-icon bi {{ request()->routeIs('transactions.order') ? 'bi-circle-fill' : 'bi-circle' }}"></i>
                <p>Order</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('transactions.history') }}" class="nav-link {{ request()->routeIs('transactions.history', 'transactions.show', 'transactions.receipt') ? 'active' : '' }}">
                <i class="nav-icon bi {{ request()->routeIs('transactions.history', 'transactions.show', 'transactions.receipt') ? 'bi-circle-fill' : 'bi-circle' }}"></i>
                <p>History</p>
              </a>
            </li>
          </ul>
        </li>

        <li class="nav-item {{ $isReportActive ? 'menu-open' : '' }}">
          <a href="#" class="nav-link {{ $isReportActive ? 'active' : '' }}">
            <i class="nav-icon bi bi-book"></i>
            <p>
              Reports
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="{{ route('reports.transactions') }}" class="nav-link {{ request()->routeIs('reports.transactions*') ? 'active' : '' }}">
                <i class="nav-icon bi {{ request()->routeIs('reports.transactions*') ? 'bi-circle-fill' : 'bi-circle' }}"></i>
                <p>Transactions</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('reports.products') }}" class="nav-link {{ request()->routeIs('reports.products*') ? 'active' : '' }}">
                <i class="nav-icon bi {{ request()->routeIs('reports.products*') ? 'bi-circle-fill' : 'bi-circle' }}"></i>
                <p>Products</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('reports.members') }}" class="nav-link {{ request()->routeIs('reports.members*') ? 'active' : '' }}">
                <i class="nav-icon bi {{ request()->routeIs('reports.members*') ? 'bi-circle-fill' : 'bi-circle' }}"></i>
                <p>Members</p>
              </a>
            </li>
          </ul>
        </li>
      </ul>
      <!--end::Sidebar Menu-->

      <!-- Logout CTA (bottom of sidebar) -->
      <div class="p-3 mt-3 border-top border-secondary border-opacity-25">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button
            type="submit"
            class="btn btn-sm btn-danger w-100 d-flex align-items-center justify-content-center gap-2"
          >
            <i class="bi bi-box-arrow-left" aria-hidden="true"></i>
            Logout
          </button>
        </form>
      </div>
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->
