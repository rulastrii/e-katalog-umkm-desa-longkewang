@extends('layouts.auth') {{-- Gunakan layout khusus login jika ada --}}

@section('title', 'Login Admin')

@section('content')
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">

            <!-- Login Card -->
            <div class="card">
                <div class="card-body">
                    <h4 class="mb-2">Selamat datang kembali! 👋</h4>
                    <p class="mb-4">Silakan login untuk mengakses dashboard admin.</p>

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

                    <form id="formAuthentication" class="mb-3" action="{{ route('login') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text"
                                   class="form-control"
                                   id="username"
                                   name="username"
                                   placeholder="Masukkan username"
                                   autofocus
                                   required />
                        </div>

                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password"
                                       id="password"
                                       class="form-control"
                                       name="password"
                                       placeholder="••••••••"
                                       required />
                                <span class="input-group-text cursor-pointer" onclick="togglePassword()">
                                    <i class="ti ti-eye" id="togglePasswordIcon"></i>
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-primary d-grid w-100" type="submit">Masuk</button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <span>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></span>
                    </div>

                </div>
            </div>
            <!-- /Login Card -->

        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const toggleIcon = document.getElementById("togglePasswordIcon");
        const isPassword = passwordInput.type === "password";
        passwordInput.type = isPassword ? "text" : "password";
        toggleIcon.classList.toggle("ti-eye");
        toggleIcon.classList.toggle("ti-eye-off");
    }
</script>
@endsection
