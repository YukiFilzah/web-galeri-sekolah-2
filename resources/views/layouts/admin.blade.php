<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') | {{ data_get($S, 'school_name', 'Galeri Sekolah') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script>(function(){var t=localStorage.getItem('theme');if(t)document.documentElement.setAttribute('data-bs-theme',t)})();</script>
</head>
<body>
@php $role = auth()->user()->role; @endphp
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 bg-body-tertiary border-end min-vh-100 p-3">
            <div class="fw-bold mb-3"><i class="bi bi-mortarboard-fill text-primary"></i> Admin Galeri</div>
            <div class="nav flex-column">
                <a class="nav-link @if(request()->routeIs('admin.dashboard')) active fw-semibold @endif" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                @foreach (config('admin') as $key => $c)
                    @if (in_array($role, $c['roles'], true))
                        <a class="nav-link @if(request()->is('admin/'.$key.'*')) active fw-semibold @endif" href="{{ route('admin.crud.index', $key) }}"><i class="bi bi-{{ $c['icon'] }}"></i> {{ $c['title'] }}</a>
                    @endif
                @endforeach
                @if (in_array($role, ['super_admin', 'admin'], true))
                    <a class="nav-link @if(request()->routeIs('admin.settings')) active fw-semibold @endif" href="{{ route('admin.settings') }}"><i class="bi bi-gear"></i> Pengaturan</a>
                @endif
                <hr>
                <a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i> Lihat Situs</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="nav-link btn btn-link text-start w-100"><i class="bi bi-box-arrow-left"></i> Keluar</button></form>
            </div>
            <div class="small text-muted mt-4">{{ auth()->user()->name }}<br><span class="badge text-bg-secondary">{{ $role }}</span></div>
        </nav>
        <main class="col-md-9 col-lg-10 p-4">
            @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
