<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', data_get($S, 'school_name', 'Galeri Sekolah')) | {{ data_get($S, 'school_name', 'Galeri Sekolah') }}</title>
    <meta name="description" content="@yield('description', data_get($S, 'tagline', ''))">
    <meta property="og:title" content="@yield('title', data_get($S, 'school_name', 'Galeri Sekolah'))">
    <meta property="og:description" content="@yield('description', data_get($S, 'tagline', ''))">
    @yield('og')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wdth,wght@12..96,75..100,200..800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/site.css') }}?v={{ @filemtime(public_path('css/site.css')) }}" rel="stylesheet">
    <script>
        (function () { var t = localStorage.getItem('theme'); if (t) document.documentElement.setAttribute('data-bs-theme', t); })();
    </script>
</head>
<body class="d-flex flex-column min-vh-100">
<header class="topbar">
    <div class="container">
        <nav class="navbar navbar-expand-lg">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-camera-fill"></i></span>{{ data_get($S, 'school_name', 'Galeri Sekolah') }}
            </a>
            <button class="menu-btn ms-auto d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Buka menu"><i class="bi bi-list fs-5"></i></button>
            <div class="collapse navbar-collapse justify-content-lg-end" id="nav">
                <ul class="navlinks">
                    @foreach ([['home','Beranda'],['profile','Profil & Kontak'],['albums','Album Kegiatan'],['news','Berita']] as [$r, $l])
                        <li><a class="@if(request()->routeIs($r.'*') || ($r === 'albums' && request()->routeIs('photos.*'))) active @endif" href="{{ route($r) }}">{{ $l }}</a></li>
                    @endforeach
                    <li><a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">{{ auth()->check() ? 'Dashboard' : 'Login Admin' }}</a></li>
                    <li class="ms-lg-2"><button class="theme-btn" id="themeBtn" title="Ganti mode gelap/terang" aria-label="Ganti mode gelap/terang"><i class="bi bi-circle-half"></i></button></li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<main class="flex-grow-1">@yield('content')</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <h2>{{ data_get($S, 'school_name', 'Galeri Sekolah') }}</h2>
                <p class="mb-0">{{ data_get($S, 'tagline') }}</p>
            </div>
            <div class="col-6 col-lg-2">
                <ul class="foot-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('profile') }}">Profil & Kontak</a></li>
                    <li><a href="{{ route('albums') }}">Album Kegiatan</a></li>
                    <li><a href="{{ route('news') }}">Berita</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <ul class="foot-links">
                    @if (data_get($S, 'address'))<li>{{ data_get($S, 'address') }}</li>@endif
                    @if (data_get($S, 'phone'))<li>{{ data_get($S, 'phone') }}</li>@endif
                    @if (data_get($S, 'email'))<li><a href="mailto:{{ data_get($S, 'email') }}">{{ data_get($S, 'email') }}</a></li>@endif
                </ul>
            </div>
        </div>
        <small class="d-block mt-4">&copy; {{ date('Y') }} {{ data_get($S, 'school_name') }}</small>
    </div>
</footer>

<div class="modal fade" id="lb" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-body text-center p-2 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" style="z-index:5" data-bs-dismiss="modal"></button>
                <img id="lb-img" class="img-fluid" style="max-height:80vh" alt="">
                <div id="lb-cap" class="py-2"></div>
                <button id="lb-prev" class="btn btn-light position-absolute top-50 start-0 ms-2" aria-label="Sebelumnya"><i class="bi bi-chevron-left"></i></button>
                <button id="lb-next" class="btn btn-light position-absolute top-50 end-0 me-2" aria-label="Berikutnya"><i class="bi bi-chevron-right"></i></button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('themeBtn').addEventListener('click', function () {
        var h = document.documentElement, n = h.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        h.setAttribute('data-bs-theme', n); localStorage.setItem('theme', n);
    });
    document.addEventListener('DOMContentLoaded', function () {
        var items = Array.from(document.querySelectorAll('[data-lightbox]'));
        if (!items.length) return;
        var modal = new bootstrap.Modal('#lb'), img = document.getElementById('lb-img'),
            cap = document.getElementById('lb-cap'), i = 0;
        function show(n) { i = (n + items.length) % items.length; img.src = items[i].dataset.lightbox; cap.textContent = items[i].dataset.caption || ''; }
        items.forEach(function (a, n) { a.addEventListener('click', function (e) { e.preventDefault(); show(n); modal.show(); }); });
        document.getElementById('lb-prev').onclick = function () { show(i - 1); };
        document.getElementById('lb-next').onclick = function () { show(i + 1); };
        document.addEventListener('keydown', function (e) {
            if (!document.getElementById('lb').classList.contains('show')) return;
            if (e.key === 'ArrowLeft') show(i - 1);
            if (e.key === 'ArrowRight') show(i + 1);
        });
    });
    document.addEventListener('click', function (e) {
        var b = e.target.closest('.like-btn');
        if (!b) return;
        e.preventDefault();
        fetch(b.dataset.url, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
        }).then(function (r) { return r.json(); }).then(function (d) {
            b.querySelector('.count').textContent = d.count;
            b.classList.toggle('active', d.liked);
            b.querySelector('i').className = 'bi ' + (d.liked ? 'bi-heart-fill' : 'bi-heart');
        });
    });
</script>
@stack('scripts')
</body>
</html>
