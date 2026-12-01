@extends('layouts.app')
@section('title', 'Galeri Video')
@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Galeri Video</h1>
    @include('partials.search', ['placeholder' => 'Cari video...'])
    <div class="row g-4">
        @forelse ($videos as $v)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    @if ($v->youtube_id)
                        <div class="ratio ratio-16x9"><iframe src="https://www.youtube.com/embed/{{ $v->youtube_id }}" title="{{ $v->title }}" loading="lazy" allowfullscreen></iframe></div>
                    @endif
                    <div class="card-body"><h6 class="card-title">{{ $v->title }}</h6><p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($v->description, 100) }}</p></div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada video.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $videos->links() }}</div>
</div>
@endsection
