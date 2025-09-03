@extends('layouts.admin')

@section('title', 'Detail Dokumentasi')

@section('content')
<section id="dokumentasi-details" class="py-4">

  <div class="container" data-aos="fade-up">

    {{-- Slider Foto Dokumentasi --}}
    <div class="card shadow-lg border-0 rounded-3 mb-4">
      <div class="card-body">
        <div class="dokumentasi-details-slider swiper init-swiper">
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
              <img src="{{ asset('storage/' . $dokumentasi->foto) }}" 
                   alt="{{ $dokumentasi->judul }}" 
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
      
      {{-- Isi Dokumentasi --}}
      <div class="col-lg-8" data-aos="fade-up">
        <div class="card shadow-sm border-0 rounded-3">
          <div class="card-body">
            <h2 class="fw-bold mb-3 text-primary">{{ $dokumentasi->judul }}</h2>
            <p class="text-muted">{{ $dokumentasi->isi ?? 'Belum ada konten untuk dokumentasi ini.' }}</p>

            <div class="alert alert-info mt-3">
              <i class="bi bi-calendar-event"></i> 
              <strong>{{ \Carbon\Carbon::parse($dokumentasi->tanggal)->translatedFormat('d F Y') }}</strong>
            </div>

            <p class="mt-3">Dokumentasi ini menggambarkan kegiatan penting yang telah dilakukan dan menjadi arsip berharga bagi desa.</p>
          </div>
        </div>
      </div>

      {{-- Informasi Dokumentasi --}}
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-sm border-0 rounded-3">
          <div class="card-body">
            <h5 class="fw-bold mb-3"><i class="bi bi-info-circle text-primary"></i> Informasi</h5>
            <ul class="list-group list-group-flush small">
              <li class="list-group-item"><strong>Judul:</strong> {{ $dokumentasi->judul }}</li>
              <li class="list-group-item"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($dokumentasi->tanggal)->translatedFormat('d F Y') }}</li>
              <li class="list-group-item"><strong>Dibuat:</strong> {{ $dokumentasi->created_at ? \Carbon\Carbon::parse($dokumentasi->created_at)->diffForHumans() : '-' }}</li>
            </ul>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>
@endsection
