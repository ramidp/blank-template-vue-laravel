<?php

namespace App\Console\Commands;

use App\Settings\SiteSettings;
use App\Support\ImageVariants;
use Awcodes\Curator\Models\Media;
use Illuminate\Console\Command;

class GenerateImageVariants extends Command
{
    protected $signature = 'images:variants';

    protected $description = 'Generate the WebP and share-image variants for every media library image and Site settings image';

    public function handle(SiteSettings $settings): int
    {
        if (! ImageVariants::canConvert()) {
            $this->error('Enable the gd (or imagick) PHP extension in php.ini first.');

            return self::FAILURE;
        }

        $paths = Media::query()
            ->pluck('path')
            ->merge([$settings->hero_image, $settings->default_og_image])
            ->filter(fn (?string $path): bool => ImageVariants::isResizable($path))
            ->unique()
            ->values();

        if ($paths->isEmpty()) {
            $this->info('No images to process.');

            return self::SUCCESS;
        }

        $failed = 0;

        $this->withProgressBar($paths, function (string $path) use (&$failed): void {
            if (! ImageVariants::generate($path)) {
                $failed++;
            }
        });

        $this->newLine(2);
        $this->info(($paths->count() - $failed).' image(s) processed.');

        if ($failed > 0) {
            $this->warn($failed.' image(s) could not be processed (missing file or unreadable format). See storage/logs/laravel.log.');
        }

        return self::SUCCESS;
    }
}
