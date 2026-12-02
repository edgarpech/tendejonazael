<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Miniaturas WebP de las imágenes del disco 'public'.
 *
 * La miniatura de "products/abc.webp" se guarda en "products/thumbs/abc.webp".
 * El original no se modifica.
 */
class Thumbnail
{
    /** Tamaño máximo [ancho, alto] por carpeta: suficiente para pantallas de alta densidad. */
    private const SIZES = [
        'products' => [480, 480],
        'brands' => [240, 140],
    ];

    private const QUALITY = 75;

    public static function path(string $path): string
    {
        return dirname($path) . '/thumbs/' . pathinfo($path, PATHINFO_FILENAME) . '.webp';
    }

    /** URL de la miniatura; si no existe, la de la imagen original. */
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $thumb = self::path($path);

        return asset('storage/' . (Storage::disk('public')->exists($thumb) ? $thumb : $path));
    }

    /**
     * Genera la miniatura. Devuelve false si no hace falta o no se pudo:
     * un fallo aquí nunca debe impedir guardar el producto o la marca.
     */
    public static function make(string $path): bool
    {
        $disk = Storage::disk('public');
        $size = self::SIZES[dirname($path)] ?? null;

        if (! $size || ! $disk->exists($path)) {
            return false;
        }

        try {
            $source = @imagecreatefromstring($disk->get($path));
            if (! $source) {
                return false;
            }

            $width = imagesx($source);
            $height = imagesy($source);
            $ratio = min($size[0] / $width, $size[1] / $height);

            // Ya es pequeña: se usa el original.
            if ($ratio >= 1) {
                return false;
            }

            $newWidth = max(1, (int) round($width * $ratio));
            $newHeight = max(1, (int) round($height * $ratio));

            $thumb = imagecreatetruecolor($newWidth, $newHeight);
            imagealphablending($thumb, false);
            imagesavealpha($thumb, true);
            imagecopyresampled($thumb, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            ob_start();
            imagewebp($thumb, null, self::QUALITY);

            return $disk->put(self::path($path), ob_get_clean());
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }

    public static function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete(self::path($path));
        }
    }
}
