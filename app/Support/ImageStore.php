<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ImageStore
{
    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public static function url(string $folder, string $slug): ?string
    {
        $path = self::find($folder, $slug);
        if (! $path) {
            return null;
        }

        return asset('images/' . $folder . '/' . basename($path)) . '?v=' . filemtime($path);
    }

    /**
     * Store an uploaded photo under the content slug, re-encoded as compressed JPEG.
     */
    public static function store(UploadedFile $file, string $folder, string $slug): void
    {
        $dir = public_path('images/' . $folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $content = @file_get_contents($file->getPathname());
        $source = $content !== false ? @imagecreatefromstring($content) : false;

        if (! $source) {
            $ext = strtolower($file->extension() ?: 'jpg');
            self::clear($dir, $slug);
            $file->move($dir, $slug . '.' . $ext);

            return;
        }

        $w = imagesx($source);
        $h = imagesy($source);
        $scale = min(1, 1400 / max($w, $h));
        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));

        $canvas = imagecreatetruecolor($nw, $nh);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 244, 241, 234));
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $nw, $nh, $w, $h);

        self::clear($dir, $slug);
        imagejpeg($canvas, $dir . '/' . $slug . '.jpg', 82);

        imagedestroy($canvas);
        imagedestroy($source);
    }

    /**
     * Keep the photo attached when an item is renamed.
     */
    public static function rename(string $folder, string $from, string $to): void
    {
        if ($from === $to) {
            return;
        }

        $path = self::find($folder, $from);
        if (! $path) {
            return;
        }

        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $dir = dirname($path);
        self::clear($dir, $to);
        rename($path, $dir . '/' . $to . '.' . $ext);
    }

    /**
     * Remove all stored photo variants for a content slug.
     */
    public static function delete(string $folder, string $slug): void
    {
        self::clear(public_path('images/' . $folder), $slug);
    }

    private static function find(string $folder, string $slug): ?string
    {
        foreach (self::EXTENSIONS as $ext) {
            $path = public_path("images/{$folder}/{$slug}.{$ext}");
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    private static function clear(string $dir, string $slug): void
    {
        foreach (self::EXTENSIONS as $ext) {
            $path = "{$dir}/{$slug}.{$ext}";
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
