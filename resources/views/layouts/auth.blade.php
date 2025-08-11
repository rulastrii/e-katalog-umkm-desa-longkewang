<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin</title>

    <!-- Sneat CSS -->
    <link rel="stylesheet" href="{{ asset('assets/sneat-template/assets/vendor/css/core.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/sneat-template/assets/vendor/css/theme-default.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/sneat-template/assets/css/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/sneat-template/assets/vendor/fonts/tabler-icons.css') }}">

    <!-- Optional: Toastify, SweetAlert, etc -->
</head>
<body>
@if(session('success'))
    <div class="alert alert-success text-center">
        {{ session('success') }}
    </div>
@endif

@yield('content')

<!-- Sneat JS -->
<script src="{{ asset('assets/sneat-template/assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/sneat-template/assets/vendor/js/core.js') }}"></script>
<script src="{{ asset('asset
