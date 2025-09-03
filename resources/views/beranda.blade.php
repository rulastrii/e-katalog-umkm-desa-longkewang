@extends('layouts.main')

@section('content')
        <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <img src="{{ asset('assets/img/hero-bg.jpeg') }}" alt="" data-aos="fade-in">

      <div class="container text-center" data-aos="fade-up" data-aos-delay="100">
        <div class="row justify-content-center">
          <div class="col-lg-8">
            <h2>Selamat Datang di E-Katalog UMKM Desa Longkewang</h2>
<p>
    Temukan informasi, produk unggulan, dan nomor WhatsApp pemilik UMKM  
    untuk mendukung dan mengenal lebih dekat pelaku usaha Desa Longkewang.
</p>

            <a href="#portfolio" class="btn-get-started">Lihat Daftar Produk</a>
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

<!-- What We Do Section -->
<section id="what-we-do" class="what-we-do section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Profile {{ optional($profile)->nama_desa ?? '-' }}</h2>
    <p>{{ optional($profile)->deskripsi ?? 'Deskripsi profil desa belum tersedia.' }}</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="why-box">
          <h3>Kepala Desa: {{ optional($profile)->kepala_desa ?? '-' }}</h3>
          <p style="text-align: justify;">
            {{ optional($profile)->deskripsi ?? 'Deskripsi profil desa belum tersedia.' }}
          </p>
          <div class="text-center">
            <a href="https://www.desa-longkewang.kuningankab.go.id/" class="more-btn" target="_blank">
    <span>Learn More</span> <i class="bi bi-chevron-right"></i>
</a>

          </div>
        </div>
      </div><!-- End Why Box -->

      <div class="col-lg-8 d-flex align-items-stretch">
        <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">

          <div class="col-xl-4">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-clipboard-data"></i>
              <h4>Data Desa</h4>
              <p>Informasi seputar data dan potensi Desa {{ optional($profile)->nama_desa ?? '-' }}</p>
            </div>
          </div><!-- End Icon Box -->

          <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-gem"></i>
              <h4>Potensi Unggulan</h4>
              <p>Produk, budaya, dan potensi unggulan desa yang patut dibanggakan</p>
            </div>
          </div><!-- End Icon Box -->

          <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
              <i class="bi bi-inboxes"></i>
              <h4>Program Desa</h4>
              <p>Kegiatan dan program pembangunan untuk kemajuan desa</p>
            </div>
          </div><!-- End Icon Box -->

        </div>
      </div>
    </div>
  </div>
</section><!-- /What We Do Section -->



    <!-- About Section --> 
<section id="about" class="about section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>About Us</h2>
        <p>{{ $about->title ?? 'Belum ada judul' }}</p>
    </div><!-- End Section Title -->

    <div class="container">
        <div class="row gy-3">

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                @if($about && $about->image)
                    <img src="{{ asset('storage/' . $about->image) }}" alt="{{ $about->title }}" class="img-fluid">
                @else
                    <img src="{{ asset('assets/img/about.jpg') }}" alt="Default About" class="img-fluid">
                @endif
            </div>

            <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
                <div class="about-content ps-0 ps-lg-3">
                    @if($about)
                        <style>
.text-justify-indent {
    text-align: justify;
    text-indent: 2em; /* jarak masuk di awal paragraf */
    line-height: 1.6; /* spasi antarbaris lebih nyaman dibaca */
}
</style>

<p class="text-justify-indent">{!! $about->description !!}</p>
                        <ul class="mt-3">
                            <li>
                                <i class="bi bi-envelope"></i>
                                <div>
                                    <h4>Email</h4>
                                    <p>{{ $about->email ?? '-' }}</p>
                                </div>
                            </li>
                            <li>
                                <i class="bi bi-telephone"></i>
                                <div>
                                    <h4>Phone</h4>
                                    <p>{{ $about->phone ?? '-' }}</p>
                                </div>
                            </li>
                            <li>
                                <i class="bi bi-geo-alt"></i>
                                <div>
                                    <h4>Address</h4>
                                    <p>{{ $about->address ?? '-' }}</p>
                                </div>
                            </li>
                        </ul>
                    @else
                       
               <div class="text-center text-muted py-4">
    <i class="bi bi-info-circle fs-3 text-primary d-block mb-2"></i>
    <p class="mb-0">Belum ada data About.</p>
</div>

                    @endif
                </div>
            </div>
        </div>
    </div>

</section><!-- /About Section -->

    <section id="skills" class="skills section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row skills-content skills-animation">

      <div class="col-lg-6">
        @foreach($produk as $index => $item)
          @if($loop->even)
            <div class="progress">
              <span class="skill">@php
    // Tentukan stok maksimum
    $stokMaks = 100; // Bisa juga diambil dari database
    $persentase = $stokMaks > 0 ? round(($item->stok / $stokMaks) * 100) : 0;
@endphp

<span>{{ $item->nama_produk }}</span> <i class="val">{{ $persentase }}%</i>

              </span>
              <div class="progress-bar" 
     role="progressbar" 
     aria-valuenow="{{ $persentase }}" 
     aria-valuemin="0" 
     aria-valuemax="100" 
     style="width: {{ $persentase }}%;">
</div>

            </div>
          @endif
        @endforeach
      </div>

      <div class="col-lg-6">
        @foreach($produk as $index => $item)
          @if($loop->odd)
            <div class="progress">
              <span class="skill">@php
    // Tentukan stok maksimum
    $stokMaks = 100; // Bisa juga diambil dari database
    $persentase = $stokMaks > 0 ? round(($item->stok / $stokMaks) * 100) : 0;
@endphp

<span>{{ $item->nama_produk }}</span> <i class="val">{{ $persentase }}%</i>

              </span>
              <div class="progress-bar" 
     role="progressbar" 
     aria-valuenow="{{ $persentase }}" 
     aria-valuemin="0" 
     aria-valuemax="100" 
     style="width: {{ $persentase }}%;">
</div>

            </div>
          @endif
        @endforeach
      </div>

    </div>
  </div>
</section>


    <!-- Stats Section -->
    <section id="stats" class="stats section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-3 col-md-6">
    <div class="stats-item text-center w-100 h-100">
        <span data-purecounter-start="0" data-purecounter-end="{{ $totalVisitors }}" data-purecounter-duration="1" class="purecounter"></span>
        <p>Pengunjung</p>
    </div>
</div>


          <div class="col-lg-3 col-md-6">
            <div class="stats-item text-center w-100 h-100">
              <span 
    data-purecounter-start="0" 
    data-purecounter-end="{{ $dokumentasi->count() }}" 
    data-purecounter-duration="1" 
    class="purecounter">
</span>
<p>Dokumentasi</p>

            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6">
            <div class="stats-item text-center w-100 h-100">
              <span 
    data-purecounter-start="0" 
    data-purecounter-end="{{ $produk->count() }}" 
    data-purecounter-duration="1" 
    class="purecounter">
</span>
<p>Produk</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6">
            <div class="stats-item text-center w-100 h-100">
              <span 
    data-purecounter-start="0" 
    data-purecounter-end="{{ $umkm->count() }}" 
    data-purecounter-duration="1" 
    class="purecounter">
</span>
<p>UMKM</p>
            </div>
          </div><!-- End Stats Item -->

        </div>

      </div>

    </section><!-- /Stats Section -->
	
	
<section id="services" class="services section light-background py-5">
    <div class="container section-title mb-4" data-aos="fade-up">
        <h2 class="fw-bold text-center">Dokumentasi</h2>
        <p class="text-center text-muted">Kegiatan atau dokumentasi terbaru yang kami lakukan</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper init-swiper">
            <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 700,
              "autoplay": { "delay": 3500 },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              },
              "breakpoints": {
                "320": { "slidesPerView": 1, "spaceBetween": 20 },
                "768": { "slidesPerView": 2, "spaceBetween": 25 },
                "1200": { "slidesPerView": 3, "spaceBetween": 30 }
              }
            }
            </script>

            <div class="swiper-wrapper">
                @foreach($dokumentasi as $doc)
                <div class="swiper-slide">
                    <div class="doc-card overflow-hidden rounded-4 shadow-sm">
                        @if($doc->foto && file_exists(public_path('storage/'.$doc->foto)))
                            <img src="{{ asset('storage/'.$doc->foto) }}" 
                                 alt="{{ $doc->judul }}" 
                                 class="w-100 doc-img">
                        @else
                            <img src="{{ asset('images/no-image.jpg') }}" 
                                 alt="No image" 
                                 class="w-100 doc-img">
                        @endif

                        <div class="doc-overlay text-center p-3">
                            <h5 class="fw-bold text-white mb-2">{{ $doc->judul }}</h5>
                            <p class="text-white-50 small">{{ Str::limit($doc->isi, 80) }}</p>
                            <a href="{{ route('dokumentasi.show', $doc->id) }}" class="btn btn-sm btn-light rounded-pill px-3">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="swiper-pagination mt-3"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

<style>
    .doc-card {
        position: relative;
        background-color: #000;
        border-radius: 12px;
    }
    .doc-img {
        height: 260px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .doc-card:hover .doc-img {
        transform: scale(1.05);
    }
    .doc-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0,0,0,0.55);
        opacity: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        transition: opacity 0.4s ease;
    }
    .doc-card:hover .doc-overlay {
        opacity: 1;
    }
</style>




<!-- Portfolio Section -->
<section id="portfolio" class="portfolio section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Produk</h2>
        <p>Daftar produk berdasarkan kategori</p>
    </div>

    <div class="container">
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

            <!-- Filter Kategori -->
            <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
                <li data-filter="*" class="filter-active">All</li>
                @foreach($kategori as $item)
                    <li data-filter=".filter-{{ strtolower(str_replace(' ', '-', $item->nama_kategori)) }}">
                        {{ $item->nama_kategori }}
                    </li>
                @endforeach
            </ul>

            <!-- Produk -->
<div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
    @foreach($produk as $p)
        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-{{ strtolower(str_replace(' ', '-', $p->kategori->nama_kategori)) }}">
            <div class="product-card">
                <div class="product-img">
                    <img src="{{ asset('storage/'.$p->foto_produk) }}" alt="{{ $p->nama_produk }}">
                    <div class="product-overlay">
                        <a href="{{ asset('storage/'.$p->foto_produk) }}"
                           title="{{ $p->nama_produk }}"
                           data-gallery="portfolio-gallery-{{ strtolower(str_replace(' ', '-', $p->kategori->nama_kategori)) }}"
                           class="glightbox">
                            <i class="bi bi-zoom-in"></i>
                        </a>
                       <a href="{{ route('produk.show', $p->id) }}" title="Detail Produk">
    <i class="bi bi-link-45deg"></i>
</a>

                    </div>
                </div>
                <div class="product-info">
                    <h5>{{ $p->nama_produk }}</h5>
                    <p>{{ Str::limit($p->deskripsi, 60) }}</p>
                </div>
            </div>
        </div>
    @endforeach
</div>

            <!-- Pesan jika kosong -->
<div id="no-products-message" class="no-products-message" style="display:none;">
    <div class="message-content">
        
                 <i class="bi bi-info-circle fs-3 text-primary d-block mb-2"></i>
        <p>Belum ada produk untuk kategori ini</p>
    </div>
</div>

<style>
.product-card {
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
}
.product-img {
    position: relative;
    overflow: hidden;
    aspect-ratio: 1/1; /* kotak responsif */
}
.product-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.product-card:hover .product-img img {
    transform: scale(1.08);
}
.product-overlay {
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5);
    opacity: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    transition: opacity 0.3s ease;
}
.product-overlay a {
    color: #fff;
    font-size: 1.6rem;
    background: rgba(255,255,255,0.2);
    padding: 10px;
    border-radius: 50%;
    transition: background 0.3s ease;
}
.product-overlay a:hover {
    background: rgba(255,255,255,0.4);
}
.product-card:hover .product-overlay {
    opacity: 1;
}
.product-info {
    padding: 15px;
    text-align: center;
}
.product-info h5 {
    font-size: 1.1rem;
    margin-bottom: 5px;
    font-weight: 600;
}
.product-info p {
    font-size: 0.9rem;
    color: #6c757d;
    margin: 0;
}

.no-products-message {
    text-align: center;
    margin: 2rem 0;
    animation: fadeIn 0.5s ease-in-out;
}

.no-products-message .message-content {
    display: inline-block;
    padding: 20px 30px;
    border-radius: 10px;
    background-color: #f8f9fa;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    transition: transform 0.3s ease;
}

.no-products-message .message-content:hover {
    transform: translateY(-3px);
}

.no-products-message i {
    font-size: 2.5rem;
    color: #6c757d;
    margin-bottom: 10px;
    display: block;
}

.no-products-message p {
    font-size: 1rem;
    color: #6c757d;
    margin: 0;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

        </div>
    </div>

</section>

<!-- Script untuk cek jika kosong -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var isoContainer = document.querySelector('.isotope-container');
    var noProductsMsg = document.getElementById('no-products-message');

    // Pastikan Isotope sudah diinisialisasi
    var iso = new Isotope(isoContainer, {
        itemSelector: '.portfolio-item',
        layoutMode: 'masonry'
    });

    // Saat filter berubah / susunan selesai
    iso.on('arrangeComplete', function(filteredItems) {
        if (filteredItems.length === 0) {
            noProductsMsg.style.display = 'block';
        } else {
            noProductsMsg.style.display = 'none';
        }
    });

    // Event klik filter
    document.querySelectorAll('.portfolio-filters li').forEach(function(filter) {
        filter.addEventListener('click', function() {
            document.querySelector('.portfolio-filters .filter-active').classList.remove('filter-active');
            this.classList.add('filter-active');
            var filterValue = this.getAttribute('data-filter');
            iso.arrange({ filter: filterValue });
        });
    });
});
</script>


   
    <!-- Testimonials Section 
    <section id="testimonials" class="testimonials section light-background">

      <div class="container section-title" data-aos="fade-up">
        <h2>Testimonials</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 40
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 10
                }
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/testimonials-1.jpg') }}" class="testimonial-img" alt="">
                <h3>Saul Goodman</h3>
                <h4>Ceo &amp; Founder</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Proin iaculis purus consequat sem cure digni ssim donec porttitora entum suscipit rhoncus. Accusantium quam, ultricies eget id, aliquam eget nibh et. Maecen aliquam, risus at semper.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/testimonials-2.jpg') }}" class="testimonial-img" alt="">
                <h3>Sara Wilsson</h3>
                <h4>Designer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet legam anim culpa.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/testimonials-3.jpg') }}" class="testimonial-img" alt="">
                <h3>Jena Karlis</h3>
                <h4>Store Owner</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/testimonials-4.jpg') }}" class="testimonial-img" alt="">
                <h3>Matt Brandon</h3>
                <h4>Freelancer</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat minim velit minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore labore illum veniam.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="{{ asset('assets/img/testimonials/testimonials-5.jpg') }}" class="testimonial-img" alt="">
                <h3>John Larson</h3>
                <h4>Entrepreneur</h4>
                <div class="stars">
                  <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat legam esse veniam culpa fore nisi cillum quid.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section> -->

   <!-- <section class="team-15 team section py-5" id="team" style="background: #f8f9fa;">
    <div class="container section-title mb-5 text-center" data-aos="fade-up">
        <h2 class="fw-bold">Teams</h2>
        <p class="text-muted">Kami adalah tim yang berdedikasi untuk memberikan yang terbaik.</p>
    </div>

    <div class="container">
        <div class="row g-4">
            @forelse($teams as $index => $t)
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
                    <div class="card border-0 shadow-sm h-100 text-center p-3 team-card">
                        <div class="position-relative mx-auto" style="width: 160px; height: 160px;">
                            <img src="{{ asset('storage/'.$t->foto) }}" alt="{{ $t->nama }}" 
                                 class="img-fluid rounded-circle border border-3 border-white shadow-sm team-photo">
                            <div class="team-social position-absolute top-50 start-50 translate-middle d-flex gap-2" style="display: none;">
                                @if($t->facebook)<a href="{{ $t->facebook }}" class="btn btn-sm btn-primary rounded-circle"><i class="bi bi-facebook"></i></a>@endif
                                @if($t->twitter)<a href="{{ $t->twitter }}" class="btn btn-sm btn-dark rounded-circle"><i class="bi bi-twitter-x"></i></a>@endif
                                @if($t->linkedin)<a href="{{ $t->linkedin }}" class="btn btn-sm btn-info rounded-circle"><i class="bi bi-linkedin"></i></a>@endif
                            </div>
                        </div>
                        <div class="mt-3">
                            <h5 class="fw-bold mb-1">{{ $t->nama }}</h5>
                            <small class="text-muted">{{ $t->posisi }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center my-5">
                    <div class="p-4 rounded shadow-sm bg-white d-inline-block" style="max-width: 400px;">
                        <i class="bi bi-info-circle fs-3 text-primary mb-3 d-block"></i>
                        <h5 class="fw-bold">Belum Ada Anggota Tim</h5>
                        <p class="text-muted">Data anggota tim akan muncul di sini setelah ditambahkan.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<style>
.team-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.team-card:hover {
    transform: translateY(-8px);
    box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
}
.team-card:hover .team-social {
    display: flex !important;
}
.team-social a {
    width: 35px;
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.team-photo {
    object-fit: cover;
    width: 160px;
    height: 160px;
}
</style>  -->


<!-- Contact Section -->
<section id="contact" class="contact section bg-light py-5">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up"> <h2>Contact</h2> <p>Silakan tinggalkan pesan atau pertanyaan Anda melalui form berikut.</p> </div>

  <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
    <div class="row gy-4">

<!-- Info -->
      <div class="col-lg-5">
        @if($about)
          <div class="card shadow-sm border-0 mb-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card-body d-flex align-items-start">
              <div class="icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                <i class="bi bi-geo-alt fs-4"></i>
              </div>
              <div>
                <h5 class="fw-semibold mb-1">Alamat</h5>
                <p class="mb-0 text-muted">{{ $about->address ?? '-' }}</p>
              </div>
            </div>
          </div>

          <div class="card shadow-sm border-0 mb-3" data-aos="fade-up" data-aos-delay="300">
            <div class="card-body d-flex align-items-start">
              <div class="icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                <i class="bi bi-telephone fs-4"></i>
              </div>
              <div>
                <h5 class="fw-semibold mb-1">Telepon</h5>
                <p class="mb-0 text-muted">{{ $about->phone ?? '-' }}</p>
              </div>
            </div>
          </div>

          <div class="card shadow-sm border-0" data-aos="fade-up" data-aos-delay="400">
            <div class="card-body d-flex align-items-start">
              <div class="icon bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px;height:50px;">
                <i class="bi bi-envelope fs-4"></i>
              </div>
              <div>
                <h5 class="fw-semibold mb-1">Email</h5>
                <p class="mb-0 text-muted">{{ $about->email ?? '-' }}</p>
              </div>
            </div>
          </div>
        @else
          <div class="text-center text-muted py-4">
            <i class="bi bi-info-circle fs-3 text-primary d-block mb-2"></i>
            <p class="mb-0">Belum ada data kontak.</p>
          </div>
        @endif
      </div>

      <!-- Form -->
      <div class="col-lg-7">
        {{-- Tampilkan pesan sukses --}}
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        @endif

        {{-- Form kontak --}}
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <form action="{{ route('kontak.store') }}" method="POST" class="contact-form">
              @csrf
              <div class="row gy-3">

                <div class="col-md-6">
                  <input type="text" name="nama" class="form-control rounded-pill px-3" placeholder="Your Name" required>
                </div>

                <div class="col-md-6">
                  <input type="email" class="form-control rounded-pill px-3" name="email" placeholder="Your Email">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control rounded-4 px-3 py-2" name="pesan" rows="6" placeholder="Message" required></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <button type="submit" class="btn btn-primary px-5 py-2 rounded-pill shadow-sm fw-semibold" style="background: linear-gradient(45deg,#0d6efd,#4facfe); border:none;">
                    <i class="bi bi-send me-2"></i>Send Message
                  </button>
                </div>

              </div>
            </form>
          </div>
        </div>
      </div><!-- End Contact Form -->

    </div>
  </div>
</section>




@endsection
