<a href="{{ route('albums.show', $a) }}" class="album">
    <div class="album-cover"><img src="{{ $a->cover_url }}" loading="lazy" alt=""></div>
    <h5 class="album-title">{{ $a->title }}</h5>
    <span class="album-count">{{ $a->photos_count ?? 0 }} foto, {{ $a->videos_count ?? 0 }} video</span>
</a>
