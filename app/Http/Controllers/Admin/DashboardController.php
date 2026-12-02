<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Album, News, Photo, Setting, User, Video};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public const FIELDS = [
        'school_name' => ['Nama Sekolah', 'text'],
        'tagline' => ['Tagline', 'text'],
        'about' => ['Informasi Singkat', 'textarea'],
        'history' => ['Sejarah Sekolah', 'textarea'],
        'vision' => ['Visi', 'textarea'],
        'mission' => ['Misi', 'textarea'],
        'facilities' => ['Fasilitas', 'textarea'],
        'address' => ['Alamat', 'textarea'],
        'map_embed' => ['Google Maps (opsional: tempel kode embed / link sematkan peta)', 'textarea'],
        'phone' => ['Telepon', 'text'],
        'email' => ['Email', 'email'],
    ];

    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                ['Foto', Photo::count(), 'images'], ['Video', Video::count(), 'play-btn'],
                ['Album', Album::count(), 'collection'], ['Berita', News::count(), 'newspaper'],
                ['Pengguna', User::count(), 'people'],
            ],
            'latest' => Photo::latest()->take(6)->get(),
            'logs' => ActivityLog::with('user')->latest()->take(8)->get(),
        ]);
    }

    public function settings()
    {
        return view('admin.settings', ['fields' => self::FIELDS, 'values' => Setting::map()]);
    }

    public function saveSettings(Request $r)
    {
        $r->validate(['school_name' => 'required|max:150', 'email' => 'nullable|email']);

        foreach (array_keys(self::FIELDS) as $key) {
            Setting::updateOrCreate(['key' => $key], ['value' => $r->input($key)]);
        }
        Cache::forget('settings');
        ActivityLog::create(['user_id' => $r->user()->id, 'action' => 'update', 'description' => 'Memperbarui pengaturan website']);

        return back()->with('success', 'Pengaturan disimpan.');
    }
}
