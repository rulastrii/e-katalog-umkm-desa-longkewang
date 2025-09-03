@extends('layouts.admin')

@section('title', 'Detail Produk')

@section('content')
<section id="product-details" class="py-4">

  <div class="container" data-aos="fade-up">

    {{-- Slider Foto Produk --}}
    <div class="card shadow-lg border-0 rounded-3 mb-4">
      <div class="card-body">
        <div class="product-details-slider swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "navigation": {
                "nextEl": ".swiper-button-next",
                "prevEl": ".swiper-button-prev"
              },
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>

          <div class="swiper-wrapper align-items-center">
            <div class="swiper-slide text-center">
              <img src="{{ asset('storage/' . $produk->foto_produk) }}" 
                   alt="{{ $produk->nama_produk }}" 
                   class="img-fluid rounded shadow-sm" 
                   style="max-height:400px; object-fit:contain;">
            </div>
          </div>

          <div class="swiper-button-prev"></div>
          <div class="swiper-button-next"></div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </div>

    <div class="row gy-4">
      
      {{-- Deskripsi Produk --}}
      <div class="col-lg-8" data-aos="fade-up">
        <div class="card shadow-sm border-0 rounded-3">
          <div class="card-body">
            <h2 class="fw-bold mb-3 text-primary">{{ $produk->nama_produk }}</h2>
            <p class="text-muted">{{ $produk->deskripsi ?? 'Belum ada deskripsi untuk produk ini.' }}</p>

            <p>
              Produk ini merupakan hasil karya dari 
              <strong class="text-dark">{{ $produk->umkm->nama_umkm ?? 'UMKM Lokal' }}</strong>.  
              Dibuat dengan bahan pilihan dan proses yang teliti, sehingga menghasilkan kualitas terbaik.
            </p>

            <div class="alert alert-info mt-3">
              <i class="bi bi-box-seam"></i> Tersedia 
              <strong>{{ $produk->stok }}</strong> unit dengan harga  
              <strong class="text-success">Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong>.
            </div>

            <p class="mt-3">Pilihan tepat untuk kebutuhan Anda sehari-hari maupun sebagai hadiah istimewa.  
            Jangan lewatkan kesempatan untuk memiliki produk unggulan ini!</p>
          </div>
        </div>
      </div>

      {{-- Informasi Produk --}}
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-sm border-0 rounded-3">
          <div class="card-body">
            <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary"></i> Informasi Produk</h5>
            <ul class="list-group list-group-flush small">
              <li class="list-group-item"><strong>Kategori:</strong> {{ $produk->kategori->nama_kategori ?? '-' }}</li>
              <li class="list-group-item"><strong>UMKM:</strong> {{ $produk->umkm->nama_umkm ?? '-' }}</li>
              <li class="list-group-item"><strong>Harga:</strong> Rp {{ number_format($produk->harga, 0, ',', '.') }}</li>
              <li class="list-group-item"><strong>Stok:</strong> {{ $produk->stok }} pcs</li>
              <li class="list-group-item">
                <strong>WhatsApp:</strong><br>
                @if($produk->umkm && $produk->umkm->no_wa)
                    @php
                        $waNumber = preg_replace('/[^0-9]/', '', $produk->umkm->no_wa);
                    @endphp
                    <a href="https://wa.me/{{ $waNumber }}?text=Halo, saya tertarik dengan produk {{ urlencode($produk->nama_produk) }}" 
                       target="_blank" 
                       class="btn btn-success btn-sm mt-2 w-100">
                      <i class="bi bi-whatsapp"></i> Hubungi via WhatsApp
                    </a>
                @else
                    <span class="text-muted">Tidak tersedia</span>
                @endif
              </li>
            </ul>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>
@endsection
