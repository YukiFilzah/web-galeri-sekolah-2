<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageService
{
    /** Kompres & resize gambar (GD), simpan sebagai JPEG di disk "public". */
    public static function store(UploadedFile $file, string $dir, int $max = 1600): string
    {
        $path = $file->getRealPath();
        $info = @getimagesize($path);
        $type = $info[2] ?? null;

        $img = match (true) {
            $type === IMAGETYPE_JPEG && function_exists('imagecreatefromjpeg') => imagecreatefromjpeg($path),
            $type === IMAGETYPE_PNG && function_exists('imagecreatefrompng') => imagecreatefrompng($path),
            $type === IMAGETYPE_WEBP && function_exists('imagecreatefromwebp') => imagecreatefromwebp($path),
            default => null,
        };

        if (!$img) {
            return $file->store($dir, 'public'); // fallback tanpa kompresi
        }

        [$w, $h] = [imagesx($img), imagesy($img)];
        $canvas = imagecreatetruecolor($w, $h);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopy($canvas, $img, 0, 0, 0, 0, $w, $h);

        if (max($w, $h) > $max) {
            $ratio = $max / max($w, $h);
            $canvas = imagescale($canvas, (int) round($w * $ratio));
        }

        ob_start();
        imagejpeg($canvas, null, 80);
        $data = ob_get_clean();

        $name = $dir . '/' . Str::random(24) . '.jpg';
        Storage::disk('public')->put($name, $data);

        return $name;
    }
}
