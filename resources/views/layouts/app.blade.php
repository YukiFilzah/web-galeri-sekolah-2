<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', data_get($S, 'school_name', 'Galeri Sekolah')) | {{ data_get($S, 'school_name', 'Galeri Sekolah') }}</title>
    <meta name="description" content="@yield('description', data_get($S, 'tagline', ''))">
    <meta property="og:title" content="@yield('title', data_get($S, 'school_name', 'Galeri Sekolah'))">
    <meta property="og:description" content="@yield('description', data_get($S, 'tagline', ''))">
    @yield('og')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .hero-img { height: 440px; object-fit: cover; }
        .hero-fallback { background: linear-gradient(135deg, #0d6efd, #6610f2); color: #fff; padding: 6rem 0; }
        .carousel-caption { background: rgba(0,0,0,.45); border-radius: .5rem; }
        .gallery-img { aspect-ratio: 4/3; object-fit: cover; width: 100%; transition: transform .3s; }
        .card:hover .gallery-img { transform: scale(1.04); }
        .card { overflow: hidden; }
        .stat { font-size: 2rem; font-weight: 700; }
    </style>
    <script>
        (function () { var t = localStorage.getItem('theme'); if (t) document.documentElement.setAttribute('data-bs-theme', t); })();
    </script>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"><i class="bi bi-mortarboard-fill text-primary"></i> {{ data_get($S, 'school_name', 'Galeri Sekolah') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                @foreach ([['home','Beranda'],['profile','Profil Sekolah'],['photos','Galeri Foto'],['videos','Galeri Video'],['albums','Album Kegiatan'],['news','Berita'],['contact','Kontak']] as [$r, $l])
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs($r.'*')) active fw-semibold @endif" href="{{ route($r) }}">{{ $l }}</a></li>
                @endforeach
                <li class="nav-item"><a class="nav-link" href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}">{{ auth()->check() ? 'Dashboard' : 'Login Admin' }}</a></li>
                <li class="nav-item"><button class="btn btn-sm btn-outline-secondary ms-lg-2" id="themeBtn" title="Mode gelap/terang"><i class="bi bi-moon-stars"></i></button></li>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">@yield('content')</main>

<footer class="border-top py-4 mt-5 bg-body-tertiary">
    <div class="container small text-muted d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; {{ date('Y') }} {{ data_get($S, 'school_name') }}</span>
        <span>{{ data_get($S, 'address') }} &middot; {{ data_get($S, 'phone') }}</span>
    </div>
</footer>

<div class="modal fade" id="lb" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-dark text-white">
            <div class="modal-body text-center p-2 position-relative">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" style="z-index:5" data-bs-dismiss="modal"></button>
                <img id="lb-img" class="img-fluid" style="max-height:80vh" alt="">
                <div id="lb-cap" class="py-2"></div>
                <button id="lb-prev" class="btn btn-light position-absolute top-50 start-0 ms-2"><i class="bi bi-chevron-left"></i></button>
                <button id="lb-next" class="btn btn-light position-absolute top-50 end-0 me-2"><i class="bi bi-chevron-right"></i></button>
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
</script>
@stack('scripts')
</body>
</html>
