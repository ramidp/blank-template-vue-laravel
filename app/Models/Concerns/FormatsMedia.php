<?php

namespace App\Models\Concerns;

use App\Support\ImageVariants;
use Awcodes\Curator\Models\Media;

/**
 * Turns a media library record into the image data the Vue components need.
 */
trait FormatsMedia
{
    /**
     * @return array{src: string, srcset: string|null, width: int|null, height: int|null, alt: string, og: string}|null
     */
    protected static function mediaPayload(?Media $media, string $fallbackAlt = ''): ?array
    {
        return ImageVariants::forMedia($media, $fallbackAlt);
    }
}
