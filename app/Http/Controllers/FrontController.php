<?php

namespace App\Http\Controllers;

use App\Models\{Album, Banner, Category, News, Photo, PhotoLike, Setting, Video};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FrontController extends Controller
{
    /** Token anonim pengunjung (cookie) untuk membatasi 1 suka per foto per pengunjung. */
    private function visitor(Request $r): string
    {
        $t = $r->cookie('vid');
        if (!is_string($t) || strlen($t) !== 36) {
            $t = (string) Str::uuid();
            Cookie::queue('vid', $t, 60 * 24 * 365);
        }

        return $t;
    }

    private function likedIds(Request $r): array
    {
        return PhotoLike::where('visitor_token', $this->visitor($r))->pluck('photo_id')->all();
    }

    private function photoQuery()
    {
        return Photo::with('category')->withCount(['likes', 'approvedComments as comments_count']);
    }

    public function home(Request $r)
    {
        return view('frontend.home', $this->mapData() + [
            'banners' => Banner::where('is_active', true)->orderBy('sort_order')->get(),
            'photos' => $this->photoQuery()->latest()->take(8)->get(),
            'likedIds' => $this->likedIds($r),
            'albums' => Album::withCount(['photos', 'videos'])->latest()->take(4)->get(),
            'newsList' => News::latest('published_at')->latest('id')->take(3)->get(),
            'stats' => [
                'Foto' => Photo::count(), 'Video' => Video::count(),
                'Album' => Album::count(), 'Berita' => News::count(),
            ],
        ]);
    }

    /** Data peta Google Maps (dipakai beranda & halaman profil). */
    private function mapData(): array
    {
        $S = Setting::map();
        $raw = trim($S['map_embed'] ?? '');
        $address = trim($S['address'] ?? '');
        $src = null;

        // Admin boleh menempel kode <iframe> atau link embed dari Google Maps
        if ($raw !== '') {
            if (preg_match('~src=["\']([^"\']+)["\']~', $raw, $m)) $raw = html_entity_decode($m[1]);
            if (preg_match('~^https://www\.google\.com/maps/~', $raw)) $src = $raw; // hanya domain Google Maps
        }
        // Tanpa kode embed, peta dibuat otomatis dari alamat sekolah
        if (!$src && $address !== '') {
            $src = 'https://www.google.com/maps?q=' . urlencode($address) . '&output=embed';
        }

        return [
            'mapSrc' => $src,
            'mapLink' => $address !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($address) : null,
        ];
    }

    public function profile()
    {
        return view('frontend.profile', $this->mapData());
    }

    // ---------- Detail foto, suka, komentar ----------
    public function photo(Request $r, Photo $photo)
    {
        $photo->load('category', 'album')->loadCount(['likes', 'approvedComments as comments_count']);

        return view('frontend.photo', [
            'photo' => $photo,
            'comments' => $photo->approvedComments()->latest()->paginate(10),
            'liked' => in_array($photo->id, $this->likedIds($r)),
        ]);
    }

    public function like(Request $r, Photo $photo)
    {
        $token = $this->visitor($r);
        $existing = PhotoLike::where('photo_id', $photo->id)->where('visitor_token', $token)->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            PhotoLike::firstOrCreate(['photo_id' => $photo->id, 'visitor_token' => $token]);
            $liked = true;
        }

        return response()->json(['liked' => $liked, 'count' => $photo->likes()->count()]);
    }

    public function comment(Request $r, Photo $photo)
    {
        $data = $r->validate([
            'name' => 'required|string|max:60',
            'body' => 'required|string|max:500',
        ]);

        // honeypot anti-spam: kolom "website" tersembunyi, manusia tidak mengisinya
        if ($r->filled('website')) {
            return back();
        }

        $photo->comments()->create($data + ['is_approved' => true]);

        return redirect(route('photos.show', $photo) . '#komentar')->with('success', 'Komentar terkirim. Terima kasih!');
    }

    public function download(Photo $photo)
    {
        abort_unless($photo->allow_download, 403);
        $ext = pathinfo($photo->image, PATHINFO_EXTENSION);

        return Storage::disk('public')->download($photo->image, Str::slug($photo->title) . '.' . $ext);
    }

    /** Album Kegiatan: tab "album" (default), "foto" (semua foto), "video" (semua video). */
    public function albums(Request $r)
    {
        $tab = in_array($r->query('tab'), ['foto', 'video'], true) ? $r->query('tab') : 'album';
        $data = ['tab' => $tab];

        if ($tab === 'foto') {
            $q = $this->photoQuery()->latest('id');
            if ($s = $r->query('q')) {
                $q->where(fn ($w) => $w->where('title', 'like', "%$s%")->orWhere('description', 'like', "%$s%"));
            }
            if ($c = $r->query('kategori')) {
                $q->whereHas('category', fn ($w) => $w->where('slug', $c));
            }
            if ($y = $r->query('tahun')) {
                $q->whereYear('taken_at', $y);
            }
            $data += [
                'photos' => $q->paginate(12)->withQueryString(),
                'likedIds' => $this->likedIds($r),
                'categories' => Category::orderBy('name')->get(),
                'years' => Photo::whereNotNull('taken_at')->pluck('taken_at')
                    ->map(fn ($d) => $d->year)->unique()->sortDesc()->values(),
            ];
        } elseif ($tab === 'video') {
            $q = Video::latest('id');
            if ($s = $r->query('q')) {
                $q->where(fn ($w) => $w->where('title', 'like', "%$s%")->orWhere('description', 'like', "%$s%"));
            }
            $data['videos'] = $q->paginate(9)->withQueryString();
        } else {
            $q = Album::withCount(['photos', 'videos'])->latest('id');
            if ($s = $r->query('q')) $q->where('title', 'like', "%$s%");
            $data['albums'] = $q->paginate(12)->withQueryString();
        }

        return view('frontend.albums', $data);
    }

    public function album(Request $r, Album $album)
    {
        return view('frontend.album', [
            'album' => $album,
            'photos' => $album->photos()->with('category')
                ->withCount(['likes', 'approvedComments as comments_count'])->latest('id')->paginate(24),
            'likedIds' => $this->likedIds($r),
            'videos' => $album->videos()->latest('id')->get(),
        ]);
    }

    public function news(Request $r)
    {
        $q = News::latest('published_at')->latest('id');
        if ($s = $r->query('q')) {
            $q->where(fn ($w) => $w->where('title', 'like', "%$s%")->orWhere('body', 'like', "%$s%"));
        }

        return view('frontend.news', ['items' => $q->paginate(9)->withQueryString()]);
    }

    public function newsShow(News $news)
    {
        return view('frontend.news-show', [
            'news' => $news,
            'others' => News::where('id', '!=', $news->id)->latest('id')->take(4)->get(),
        ]);
    }
}
