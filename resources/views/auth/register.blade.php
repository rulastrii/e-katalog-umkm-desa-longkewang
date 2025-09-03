@extends('layouts.auth')

@section('title', 'Register Admin — E-Katalog UMKM Desa Longkewang')
@section('content')

 <!-- Content -->

    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
          <!-- Register Card -->
          <div class="card px-sm-6 px-0">
            <div class="card-body">
              <!-- Logo -->
              <div class="app-brand justify-content-center mb-6">
                <a href="index.html" class="app-brand-link gap-2">
                  <span class="app-brand-logo demo">
                    <span class="text-primary">
                      <img src="{{ asset('asset/img/favicon/image.png') }}" 
     alt="Logo E-Katalog" 
     style="height: 40px; vertical-align: middle; margin-right: 8px;">
                    </span>
                  </span>
                </a>
              </div>
              <!-- /Logo -->
              <h4 class="mb-1">Selamat Datang di E-Katalog UMKM Desa Longkewang!</h4>
<p class="mb-6">Silakan masuk ke akun Anda untuk mulai menjelajahi produk dan layanan UMKM desa kami.</p>

@if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

              <form id="formAuthentication" class="mb-6" method="POST" action="{{ route('register') }}">
    @csrf               
			   <div class="mb-6">
                  <label for="username" class="form-label">Username</label>
                  <input
                    type="text"
                    class="form-control"
                    id="username"
                    name="username"
                    placeholder="Enter your username"
                    autofocus />
                </div>
                <div class="form-password-toggle">
                  <label class="form-label" for="password">Password</label>
                  <div class="input-group input-group-merge">
                    <input
                      type="password"
                      id="password"
                      class="form-control"
                      name="password"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                      aria-describedby="password" />
                    <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                  </div>
                </div>
				<div class="form-password-toggle mt-4">
  <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
  <div class="input-group input-group-merge">
    <input
      type="password"
      id="password_confirmation"
      class="form-control"
      name="password_confirmation"
      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
      aria-describedby="password_confirmation" />
    <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
  </div>
</div>

                <div class="my-7">
                  <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" />
                    <label class="form-check-label" for="terms-conditions">
                      I agree to
                      <a href="javascript:void(0);">privacy policy & terms</a>
                    </label>
                  </div>
                </div>
                <button class="btn btn-primary d-grid w-100">Sign up</button>
              </form>

              <p class="text-center">
                <span>Already have an account?</span>
                <a href="{{ route('login') }}">
                  <span>Sign in instead</span>
                </a>
              </p>
            </div>
          </div>
          <!-- Register Card -->
        </div>
      </div>
    </div>

    <!-- / Content -->

@endsection
