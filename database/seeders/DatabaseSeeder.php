<?php

namespace Database\Seeders;

use App\Models\{Category, Setting, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Super Admin', 'superadmin@sekolah.test', 'super_admin'],
            ['Admin', 'admin@sekolah.test', 'admin'],
            ['Editor', 'editor@sekolah.test', 'editor'],
        ] as [$name, $email, $role]) {
            User::firstOrNew(['email' => $email])
                ->forceFill(['name' => $name, 'password' => Hash::make('password'), 'role' => $role])->save();
        }

        foreach (['Kegiatan Belajar', 'Olahraga', 'Seni & Budaya', 'Upacara', 'Wisuda'] as $n) {
            Category::firstOrCreate(['slug' => Str::slug($n)], ['name' => $n]);
        }

        $defaults = [
            'school_name' => 'SMA Negeri Contoh',
            'tagline' => 'Mengabadikan setiap momen kebersamaan',
            'about' => 'Galeri resmi yang mendokumentasikan kegiatan, prestasi, dan kenangan di sekolah kami.',
            'history' => 'Sekolah kami berdiri dengan semangat mencerdaskan kehidupan bangsa. (Ubah di menu Pengaturan.)',
            'vision' => 'Menjadi sekolah unggul, berkarakter, dan berprestasi.',
            'mission' => "1. Menyelenggarakan pembelajaran bermutu.\n2. Menumbuhkan karakter dan budaya positif.\n3. Mengembangkan bakat dan prestasi siswa.",
            'facilities' => "Perpustakaan\nLaboratorium\nLapangan olahraga\nAula",
            'address' => 'Jl. Pendidikan No. 1, Depok, Jawa Barat',
            'phone' => '(021) 000-0000',
            'email' => 'info@sekolah.test',
        ];
        foreach ($defaults as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }
    }
}
