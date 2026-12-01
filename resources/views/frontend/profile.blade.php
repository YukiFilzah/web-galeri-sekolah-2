@extends('layouts.app')
@section('title', 'Profil Sekolah')
@section('content')
<div class="container mt-5" style="max-width:860px">
    <h1 class="mb-4">Profil Sekolah</h1>
    @foreach (['about' => 'Tentang Sekolah', 'history' => 'Sejarah', 'vision' => 'Visi', 'mission' => 'Misi', 'facilities' => 'Fasilitas'] as $k => $label)
        @if (data_get($S, $k))
            <h4 class="mt-4">{{ $label }}</h4>
            <p style="white-space:pre-line">{{ data_get($S, $k) }}</p>
        @endif
    @endforeach
</div>
@endsection
