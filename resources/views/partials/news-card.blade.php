<a href="{{ route('news.show', $n) }}" class="text-decoration-none">
    <div class="card h-100 shadow-sm">
        @if ($n->image_url)<img src="{{ $n->image_url }}" loading="lazy" class="gallery-img" alt="">@endif
        <div class="card-body">
            <small class="text-muted">{{ $n->published_at?->translatedFormat('d F Y') }}</small>
            <h5 class="card-title mt-1">{{ $n->title }}</h5>
            <p class="card-text text-muted small">{{ \Illuminate\Support\Str::limit(strip_tags($n->body), 110) }}</p>
        </div>
    </div>
</a>
