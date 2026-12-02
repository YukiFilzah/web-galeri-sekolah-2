<div class="prints">
    @forelse ($photos as $p)
        @php $isLiked = in_array($p->id, $likedIds ?? [], true); @endphp
        <figure class="print">
            <a class="print-img" href="{{ $p->url }}" data-lightbox="{{ $p->url }}" data-caption="{{ $p->title }}">
                <img src="{{ $p->url }}" loading="lazy" alt="{{ $p->title }}">
            </a>
            <div class="print-edge"><span>&#9656; {{ $p->id }}A</span><span>{{ $p->category?->name }}</span></div>
            <figcaption class="print-cap">
                <a href="{{ route('photos.show', $p) }}" class="print-title">{{ $p->title }}</a>
                <div class="print-actions">
                    <button type="button" class="like-btn chip-btn @if($isLiked) active @endif" data-url="{{ route('photos.like', $p) }}" title="Suka">
                        <i class="bi {{ $isLiked ? 'bi-heart-fill' : 'bi-heart' }}"></i><span class="count">{{ $p->likes_count ?? 0 }}</span>
                    </button>
                    <a href="{{ route('photos.show', $p) }}#komentar" class="chip-btn" title="Komentar"><i class="bi bi-chat"></i>{{ $p->comments_count ?? 0 }}</a>
                    @if ($p->allow_download)<a href="{{ route('photos.download', $p) }}" class="dl" title="Unduh foto"><i class="bi bi-download"></i></a>@endif
                </div>
            </figcaption>
        </figure>
    @empty
        <p class="empty">Belum ada foto. Tambahkan foto pertama lewat dashboard admin.</p>
    @endforelse
</div>
