<?php

namespace App\Http\Controllers;

use App\Models\{Album, Banner, Category, News, Photo, Video};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FrontController extends Controller
{
    public function home()
    {
        return view('frontend.home', [
            'banners' => Banner::where('is_active', true)->orderBy('sort_order')->get(),
            'photos' => Photo::with('category')->latest()->take(8)->get(),
            'albums' => Album::withCount('photos')->latest()->take(4)->get(),
            'newsList' => News::latest('published_at')->latest('id')->take(3)->get(),
            'stats' => [
                'Foto' => Photo::count(), 'Video' => Video::count(),
                'Album' => Album::count(), 'Berita' => News::count(),
            ],
        ]);
    }

    public function profile() { return view('frontend.profile'); }

    public function contact() { return view('frontend.contact'); }

    public function photos(Request $r)
    {
        $q = Photo::with('category')->latest('id');

        if ($s = $r->query('q')) {
            $q->where(fn ($w) => $w->where('title', 'like', "%$s%")->orWhere('description', 'like', "%$s%"));
        }
        if ($c = $r->query('kategori')) {
            $q->whereHas('category', fn ($w) => $w->where('slug', $c));
        }
        if ($y = $r->query('tahun')) {
            $q->whereYear('taken_at', $y);
        }

        $years = Photo::whereNotNull('taken_at')->pluck('taken_at')
            ->map(fn ($d) => $d->year)->unique()->sortDesc()->values();

        return view('frontend.photos', [
            'photos' => $q->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'years' => $years,
        ]);
    }

    public function download(Photo $photo)
    {
        abort_unless($photo->allow_download, 403);
        $ext = pathinfo($photo->image, PATHINFO_EXTENSION);

        return Storage::disk('public')->download($photo->image, Str::slug($photo->title) . '.' . $ext);
    }

    public function videos(Request $r)
    {
        $q = Video::latest('id');
        if ($s = $r->query('q')) {
            $q->where(fn ($w) => $w->where('title', 'like', "%$s%")->orWhere('description', 'like', "%$s%"));
        }

        return view('frontend.videos', ['videos' => $q->paginate(9)->withQueryString()]);
    }

    public function albums(Request $r)
    {
        $q = Album::withCount('photos')->latest('id');
        if ($s = $r->query('q')) $q->where('title', 'like', "%$s%");

        return view('frontend.albums', ['albums' => $q->paginate(12)->withQueryString()]);
    }

    public function album(Album $album)
    {
        return view('frontend.album', ['album' => $album, 'photos' => $album->photos()->latest('id')->paginate(24)]);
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
