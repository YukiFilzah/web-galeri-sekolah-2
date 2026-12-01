@extends('layouts.app')
@section('title', 'Login Admin')
@section('content')
<div class="container py-5" style="max-width:420px">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h4 class="mb-3 text-center">Login Admin</h4>
        <form method="post" action="{{ route('login') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label">Kata sandi</label><input type="password" name="password" class="form-control" required></div>
            <div class="form-check mb-3"><input type="checkbox" name="remember" value="1" class="form-check-input" id="rem"><label for="rem" class="form-check-label">Ingat saya</label></div>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
    </div></div>
</div>
@endsection
