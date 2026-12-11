<?php

namespace App\Observers;

use App\Support\ImageVariants;
use Awcodes\Curator\Models\Media;

/**
 * Keeps the WebP variants of media library images in sync with their files.
 */
class MediaVariantsObserver
{
    public function saved(Media $media): void
    {
        if ($media->wasRecentlyCreated || $media->wasChanged(['path', 'updated_at'])) {
            if ($media->wasChanged('path') && filled($media->getOriginal('path'))) {
                ImageVariants::delete($media->getOriginal('path'));
            }

            ImageVariants::generate($media->path);
        }
    }

    public function deleted(Media $media): void
    {
        ImageVariants::delete($media->path);
    }
}
