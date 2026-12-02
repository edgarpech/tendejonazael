<?php

namespace App\Console\Commands;

use App\Models\Brand;
use App\Models\Product;
use App\Support\Thumbnail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Genera las miniaturas de las imágenes ya existentes. No modifica los originales.
 */
class GenerateThumbnails extends Command
{
    protected $signature = 'images:thumbnails {--force : Regenerar aunque ya existan}';
    protected $description = 'Generate thumbnails for existing product and brand images';

    public function handle(): int
    {
        $paths = Product::whereNotNull('main_image_url')->pluck('main_image_url')
            ->merge(Brand::whereNotNull('logo_url')->pluck('logo_url'))
            ->filter();

        $created = 0;
        foreach ($paths as $path) {
            if (! $this->option('force') && Storage::disk('public')->exists(Thumbnail::path($path))) {
                continue;
            }
            if (Thumbnail::make($path)) {
                $created++;
            }
        }

        $this->info("Miniaturas creadas: {$created} de {$paths->count()} imágenes.");

        return self::SUCCESS;
    }
}
