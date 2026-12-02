@if (!empty($mapSrc))
    <div class="map-frame ratio ratio-16x9">
        <iframe src="{{ $mapSrc }}" title="Lokasi sekolah" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
    @if (!empty($mapLink))
        <a href="{{ $mapLink }}" target="_blank" rel="noopener" class="btn-line mt-3"><i class="bi bi-geo-alt"></i> Buka di Google Maps</a>
    @endif
@endif
