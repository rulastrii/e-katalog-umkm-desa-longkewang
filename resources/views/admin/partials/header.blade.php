<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

      <a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center me-auto me-xl-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
       <h1 class="sitename" style="display: flex; align-items: center; gap: 8px;">
	   <img src="{{ asset('assets/img/logo desa.jpeg') }}" alt="" data-aos="fade-in">
    <i class="bi bi-shop-window" style="color: #4CAF50; font-size: 1.8rem;"></i>
    <span style="color: #4CAF50; font-weight: bold;">e-<span style="color: #D4A017;">Katalog</span></span>
</h1>

      </a>

      <nav id="navmenu" class="navmenu">
    <ul>
        <li>
            <a href="{{ route('admin.dashboard') }}" 
               class="{{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
               Home
            </a>
        </li>
        <li>
            <a href="{{ route('admin.about.index') }}" 
               class="{{ Request::routeIs('admin.about.*') ? 'active' : '' }}">
               About
            </a>
        </li>
        <li>
            <a href="{{ route('admin.umkm.index') }}" 
               class="{{ Request::routeIs('admin.umkm.*') ? 'active' : '' }}">
               UMKM
            </a>
        </li>
        <li>
            <a href="{{ route('admin.produk.index') }}" 
               class="{{ Request::routeIs('admin.produk.*') ? 'active' : '' }}">
               Produk
            </a>
        </li>
        <li>
            <a href="{{ route('admin.dokumentasi.index') }}" 
               class="{{ Request::routeIs('admin.dokumentasi.*') ? 'active' : '' }}">
               Dokumentasi
            </a>
        </li>
        <li>
            <a href="{{ route('admin.profile_desa.index') }}" 
               class="{{ Request::routeIs('admin.profile_desa.*') ? 'active' : '' }}">
               Profile Desa
            </a>
        </li>
        <li>
            <a href="{{ route('admin.kontak.index') }}" 
               class="{{ Request::routeIs('admin.kontak.*') ? 'active' : '' }}">
               Contact
            </a>
        </li>
        <li>
            <a href="#" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
               Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    </ul>
    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>


      <div class="header-social-links d-flex align-items-center">
	  <h5 class="me-3 mb-0">{{ Auth::user()->username }} ({{ ucfirst(Auth::user()->role) }})</h5>
   
</div>


    </div>
  </header>
