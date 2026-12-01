<div class="row g-3">
    @forelse ($photos as $p)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm">
                <a href="{{ $p->url }}" data-lightbox="{{ $p->url }}" data-caption="{{ $p->title }}">
                    <img src="{{ $p->url }}" loading="lazy" class="gallery-img" alt="{{ $p->title }}">
                </a>
                <div class="card-body py-2">
                    <div class="small fw-semibold text-truncate">{{ $p->title }}</div>
                    <div class="d-flex justify-content-between align-items-center">
                        @if ($p->category)<span class="badge text-bg-secondary">{{ $p->category->name }}</span>@else<span></span>@endif
                        @if ($p->allow_download)<a href="{{ route('photos.download', $p) }}" title="Unduh"><i class="bi bi-download"></i></a>@endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Belum ada foto.</p>
    @endforelse
</div>
