<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

      <a href="{{ route('beranda') }}" class="logo d-flex align-items-center me-auto me-xl-0">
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
            <a href="{{ route('beranda') }}" 
               class="{{ Request::routeIs('beranda') ? 'active' : '' }}">
               Home
            </a>
        </li>
        <li>
            <a href="#about" 
               class="{{ Request::routeIs('#about') ? 'active' : '' }}">
               About
            </a>
        </li>
        <li>
            <a href="#portfolio" 
               class="{{ Request::routeIs('#portfolio') ? 'active' : '' }}">
               Produk
            </a>
        </li>
        <li>
            <a href="#services" 
               class="{{ Request::routeIs('#services') ? 'active' : '' }}">
               Dokumentasi
            </a>
        </li>
        <li>
            <a href="#what-we-do" 
               class="{{ Request::routeIs('#what-we-do') ? 'active' : '' }}">
               Profile Desa
            </a>
        </li>
        <li>
            <a href="#contact" 
               class="{{ Request::routeIs('#contact') ? 'active' : '' }}">
               Contact
            </a>
        </li>
    </ul>
    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>




    </div>
  </header>
