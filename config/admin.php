<?php

use App\Models\{Album, Banner, Category, News, Photo, PhotoComment, User, Video};

$all = ['super_admin', 'admin', 'editor'];
$mgr = ['super_admin', 'admin'];

return [
    'photos' => [
        'model' => Photo::class, 'title' => 'Foto', 'icon' => 'images', 'roles' => $all, 'with' => ['category', 'album'],
        'columns' => ['title' => 'Judul', 'image' => 'Foto', 'category.name' => 'Kategori', 'album.title' => 'Album', 'taken_at' => 'Tanggal'],
        'fields' => [
            'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|max:150'],
            'image' => ['label' => 'File Foto', 'type' => 'image', 'rules' => 'required|image|max:8192'],
            'category_id' => ['label' => 'Kategori', 'type' => 'select', 'relation' => [Category::class, 'name'], 'rules' => 'nullable|exists:categories,id'],
            'album_id' => ['label' => 'Album', 'type' => 'select', 'relation' => [Album::class, 'title'], 'rules' => 'nullable|exists:albums,id'],
            'taken_at' => ['label' => 'Tanggal Kegiatan', 'type' => 'date', 'rules' => 'nullable|date'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|max:2000'],
            'allow_download' => ['label' => 'Izinkan pengunjung mengunduh', 'type' => 'checkbox', 'rules' => 'nullable'],
        ],
    ],
    'videos' => [
        'model' => Video::class, 'title' => 'Video', 'icon' => 'play-btn', 'roles' => $all, 'with' => ['category', 'album'],
        'columns' => ['title' => 'Judul', 'youtube_url' => 'Link YouTube', 'category.name' => 'Kategori', 'album.title' => 'Album'],
        'fields' => [
            'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|max:150'],
            'youtube_url' => ['label' => 'Link YouTube', 'type' => 'url', 'rules' => 'required|url|max:255'],
            'album_id' => ['label' => 'Album', 'type' => 'select', 'relation' => [Album::class, 'title'], 'rules' => 'nullable|exists:albums,id'],
            'category_id' => ['label' => 'Kategori', 'type' => 'select', 'relation' => [Category::class, 'name'], 'rules' => 'nullable|exists:categories,id'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|max:2000'],
        ],
    ],
    'news' => [
        'model' => News::class, 'title' => 'Berita', 'icon' => 'newspaper', 'roles' => $all, 'slug_from' => 'title',
        'columns' => ['title' => 'Judul', 'published_at' => 'Tanggal'],
        'fields' => [
            'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|max:200'],
            'published_at' => ['label' => 'Tanggal Terbit', 'type' => 'date', 'rules' => 'nullable|date'],
            'image' => ['label' => 'Gambar Utama', 'type' => 'image', 'rules' => 'nullable|image|max:8192'],
            'body' => ['label' => 'Isi Berita', 'type' => 'textarea', 'rows' => 10, 'rules' => 'required'],
        ],
    ],
    'albums' => [
        'model' => Album::class, 'title' => 'Album', 'icon' => 'collection', 'roles' => $mgr, 'slug_from' => 'title',
        'columns' => ['title' => 'Judul', 'cover' => 'Cover', 'event_date' => 'Tanggal'],
        'fields' => [
            'title' => ['label' => 'Judul Album', 'type' => 'text', 'rules' => 'required|max:150'],
            'event_date' => ['label' => 'Tanggal Kegiatan', 'type' => 'date', 'rules' => 'nullable|date'],
            'cover' => ['label' => 'Cover (opsional)', 'type' => 'image', 'rules' => 'nullable|image|max:8192'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rules' => 'nullable|max:2000'],
        ],
    ],
    'categories' => [
        'model' => Category::class, 'title' => 'Kategori', 'icon' => 'tags', 'roles' => $mgr, 'slug_from' => 'name',
        'columns' => ['name' => 'Nama', 'slug' => 'Slug'],
        'fields' => [
            'name' => ['label' => 'Nama Kategori', 'type' => 'text', 'rules' => 'required|max:100'],
        ],
    ],
    'banners' => [
        'model' => Banner::class, 'title' => 'Banner', 'icon' => 'card-image', 'roles' => $mgr,
        'columns' => ['title' => 'Judul', 'image' => 'Gambar', 'sort_order' => 'Urutan', 'is_active' => 'Aktif'],
        'fields' => [
            'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|max:150'],
            'subtitle' => ['label' => 'Sub judul', 'type' => 'text', 'rules' => 'nullable|max:200'],
            'image' => ['label' => 'Gambar (disarankan lebar)', 'type' => 'image', 'rules' => 'required|image|max:8192'],
            'sort_order' => ['label' => 'Urutan', 'type' => 'number', 'default' => 0, 'rules' => 'nullable|integer|min:0'],
            'is_active' => ['label' => 'Tampilkan di beranda', 'type' => 'checkbox', 'default' => true, 'rules' => 'nullable'],
        ],
    ],
    'comments' => [
        'model' => PhotoComment::class, 'title' => 'Komentar', 'icon' => 'chat-dots', 'roles' => $mgr, 'with' => ['photo'], 'no_create' => true,
        'columns' => ['name' => 'Nama', 'body' => 'Komentar', 'photo.title' => 'Foto', 'is_approved' => 'Tampil'],
        'fields' => [
            'name' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|max:60'],
            'body' => ['label' => 'Komentar', 'type' => 'textarea', 'rules' => 'required|max:500'],
            'is_approved' => ['label' => 'Tampilkan di website', 'type' => 'checkbox', 'rules' => 'nullable'],
        ],
    ],
    'users' => [
        'model' => User::class, 'title' => 'Pengguna', 'icon' => 'people', 'roles' => ['super_admin'],
        'columns' => ['name' => 'Nama', 'email' => 'Email', 'role' => 'Role'],
        'fields' => [
            'name' => ['label' => 'Nama', 'type' => 'text', 'rules' => 'required|max:100'],
            'email' => ['label' => 'Email', 'type' => 'email', 'rules' => 'required|email|unique:users,email,{id}'],
            'role' => ['label' => 'Role', 'type' => 'select', 'options' => ['super_admin' => 'Super Admin', 'admin' => 'Admin', 'editor' => 'Editor'], 'rules' => 'required|in:super_admin,admin,editor'],
            'password' => ['label' => 'Kata sandi (kosongkan jika tidak diubah)', 'type' => 'password', 'rules' => 'required|min:8'],
        ],
    ],
];
