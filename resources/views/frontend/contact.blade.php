@extends('layouts.app')
@section('title', 'Kontak')
@section('content')
<div class="container mt-5" style="max-width:700px">
    <h1 class="mb-4">Kontak</h1>
    <ul class="list-unstyled fs-5">
        <li class="mb-2"><i class="bi bi-geo-alt-fill text-primary"></i> {{ data_get($S, 'address') }}</li>
        <li class="mb-2"><i class="bi bi-telephone-fill text-primary"></i> {{ data_get($S, 'phone') }}</li>
        <li class="mb-2"><i class="bi bi-envelope-fill text-primary"></i> {{ data_get($S, 'email') }}</li>
    </ul>
</div>
@endsection
