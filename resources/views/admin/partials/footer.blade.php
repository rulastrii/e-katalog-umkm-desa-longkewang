<footer id="footer" class="footer light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-5 col-md-12 footer-about">
          <a href="{{ route('admin.dashboard') }}" class="logo d-flex align-items-center">
            <h1 class="sitename" style="display: flex; align-items: center; gap: 8px;">
    <i class="bi bi-shop-window" style="color: #4CAF50; font-size: 1.8rem;"></i>
    <span style="color: #4CAF50; font-weight: bold;">e-<span style="color: #D4A017;">Katalog</span></span>
</h1>
          </a>
		  @if(!empty($about) && !empty($about->description))
    <style>
    .text-justify-indent {
        text-align: justify;
        text-indent: 2em;
        line-height: 1.6;
    }
    </style>

    <p class="text-justify-indent">{!! $about->description !!}</p>
@else
    <p class="text-justify-indent"><em>Deskripsi aplikasi belum tersedia.</em></p>
@endif

          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-6 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><a href="{{ route('admin.dashboard') }}">Home</a></li>
            <li><a href="{{ route('admin.about.index') }}">About</a></li>
            <li><a href="#">Teams</a></li>
            <li><a href="{{ route('admin.terms') }}">Terms of service</a></li>
<li><a href="{{ route('admin.privacy') }}">Privacy policy</a></li>

          </ul>
        </div>

        <div class="col-lg-2 col-6 footer-links">
    <h4>Position Teams</h4>
    <ul>
        @if(isset($teams))
    @foreach($teams as $t)
        <li>{{ $t->posisi }}</li>
    @endforeach
@endif

    </ul>
</div>


        <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
    <h4>Contact Us</h4>

    @if(!empty($about) && (!empty($about->address) || !empty($about->phone) || !empty($about->email)))
        @if(!empty($about->address))
            <p class="mt-4"><strong>Address:</strong> <span>{{ $about->address }}</span></p>
        @endif

        @if(!empty($about->phone))
            <p><strong>Phone:</strong> <span>{{ $about->phone }}</span></p>
        @endif

        @if(!empty($about->email))
            <p><strong>Email:</strong> <span>{{ $about->email }}</span></p>
        @endif
    @else
        <p><em>Informasi kontak belum tersedia.</em></p>
    @endif
</div>


      </div>
    </div>

    <div class="container copyright text-center mt-4">
  <p>© 2025  <strong class="px-1 sitename">E-Katalog UMKM Desa Longkewang</strong> <span>All rights reserved.</span></p>
  <div class="credits">
    Designed by <a href="https://bootstrapmade.com/" target="_blank" rel="noopener noreferrer">BootstrapMade</a>
  </div>
</div>


  </footer>
