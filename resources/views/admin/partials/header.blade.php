<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

      <a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center me-auto me-xl-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
       <h1 class="sitename" style="display: flex; align-items: center; gap: 8px;">
    <i class="bi bi-shop-window" style="color: #4CAF50; font-size: 1.8rem;"></i>
    <span style="color: #4CAF50; font-weight: bold;">e-<span style="color: #D4A017;">Katalog</span></span>
</h1>

      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('admin.dashboard') }}" class="active">Home</a></li>
          <li><a href="{{ route('admin.about.index') }}">About</a></li>
          <li><a href="{{ route('admin.umkm.index') }}">UMKM</a></li>
          <li><a href="{{ route('admin.produk.index') }}">Produk</a></li>
          <li><a href="{{ route('admin.dokumentasi.index') }}">Dokumentasi</a></li>
          <li><a href="{{ route('admin.profile_desa.index') }}">Profile Desa</a></li>
          <li><a href="{{ route('admin.kontak.index') }}">Contact</a></li>
		   <li>
  <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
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
    <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
    <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
    <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
    <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
</div>


    </div>
  </header>
