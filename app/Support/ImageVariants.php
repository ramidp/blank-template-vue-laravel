<?php

namespace App\Support;

use Awcodes\Curator\Models\Media;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Throwable;

/**
 * Standard image pipeline for every project.
 *
 * Every raster image the client uploads (media library, hero, share image) gets
 * static WebP versions at fixed widths plus a 1200 × 630 JPG for social sharing:
 *
 *   public/uploads/variants/<name>-<hash>/480.webp, 768.webp, 1024.webp, 1440.webp, 1920.webp
 *   public/uploads/variants/<name>-<hash>/og.jpg
 *   public/uploads/variants/<name>-<hash>/manifest.json
 *
 * They are plain files, so the web server serves and caches them without PHP (good for LCP).
 * The front receives { src, srcset, width, height, alt, og } and renders <img srcset sizes>.
 * When a variant set is missing or stale (no GD/Imagick, SVG, failed conversion), the original file is used.
 */
class ImageVariants
{
    /**
     * Widths generated for srcset (never wider than the original).
     */
    public const WIDTHS = [480, 768, 1024, 1440, 1920];

    /**
     * Width used as the fallback `src` for browsers without srcset support.
     */
    public const FALLBACK_WIDTH = 1440;

    public const QUALITY = 75;

    public const OG_WIDTH = 1200;

    public const OG_HEIGHT = 630;

    public const DIRECTORY = 'uploads/variants';

    /**
     * Raster formats that get variants. SVG and others are served as they are.
     */
    public const RESIZABLE = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif', 'bmp'];

    /**
     * Manifests already read in this request.
     *
     * @var array<string, array<string, mixed>|null>
     */
    private static array $manifests = [];

    /**
     * Create (or refresh) the variant set for a path relative to public/.
     */
    public static function generate(?string $path): bool
    {
        if (! static::isResizable($path)) {
            return false;
        }

        $source = public_path($path);

        if (! is_file($source)) {
            return false;
        }

        $manager = static::manager();

        if (! $manager) {
            Log::warning('Image variants skipped: enable the gd (or imagick) PHP extension.', ['path' => $path]);

            return false;
        }

        $directory = static::directoryFor($path);
        $absoluteDirectory = public_path($directory);

        try {
            File::ensureDirectoryExists($absoluteDirectory);

            $image = $manager->read($source);
            $originalWidth = $image->width();
            $originalHeight = $image->height();

            $widths = array_values(array_filter(self::WIDTHS, fn (int $width): bool => $width <= $originalWidth));

            // Small originals still get one WebP at their own width
            if ($widths === [] || ($originalWidth < max(self::WIDTHS) && ! in_array($originalWidth, $widths, true))) {
                $widths[] = min($originalWidth, max(self::WIDTHS));
            }

            sort($widths);

            foreach ($widths as $width) {
                (clone $image)
                    ->scaleDown(width: $width)
                    ->toWebp(quality: self::QUALITY)
                    ->save($absoluteDirectory.'/'.$width.'.webp');
            }

            // Social share image: 1200 × 630 JPG (the most compatible format for previews)
            (clone $image)
                ->cover(self::OG_WIDTH, self::OG_HEIGHT)
                ->toJpeg(quality: 80)
                ->save($absoluteDirectory.'/og.jpg');

            File::put($absoluteDirectory.'/manifest.json', json_encode([
                'source' => $path,
                'source_mtime' => filemtime($source),
                'width' => $originalWidth,
                'height' => $originalHeight,
                'widths' => $widths,
            ], JSON_PRETTY_PRINT));

            unset(self::$manifests[$path]);

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }

    /**
     * Remove the variant set of a path (when the original is deleted or replaced).
     */
    public static function delete(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        File::deleteDirectory(public_path(static::directoryFor($path)));

        unset(self::$manifests[$path]);
    }

    /**
     * Image data for the front: { src, srcset, width, height, alt, og }.
     *
     * @return array{src: string, srcset: string|null, width: int|null, height: int|null, alt: string, og: string}|null
     */
    public static function payload(?string $path, string $alt = ''): ?array
    {
        if (blank($path)) {
            return null;
        }

        $manifest = static::manifest($path);

        if ($manifest) {
            $directory = static::directoryFor($path);
            $widths = $manifest['widths'];

            $fallbackWidth = collect($widths)->filter(fn (int $width): bool => $width <= self::FALLBACK_WIDTH)->max() ?? max($widths);

            return [
                'src' => asset($directory.'/'.$fallbackWidth.'.webp'),
                'srcset' => collect($widths)
                    ->map(fn (int $width): string => asset($directory.'/'.$width.'.webp').' '.$width.'w')
                    ->implode(', '),
                'width' => (int) $manifest['width'],
                'height' => (int) $manifest['height'],
                'alt' => $alt,
                'og' => asset($directory.'/og.jpg'),
            ];
        }

        // No variants: serve the original with its real dimensions when they can be read
        $size = is_file(public_path($path)) ? @getimagesize(public_path($path)) : false;

        return [
            'src' => asset($path),
            'srcset' => null,
            'width' => $size ? (int) $size[0] : null,
            'height' => $size ? (int) $size[1] : null,
            'alt' => $alt,
            'og' => asset($path),
        ];
    }

    /**
     * Image data for a media library record.
     */
    public static function forMedia(?Media $media, string $fallbackAlt = ''): ?array
    {
        if (! $media) {
            return null;
        }

        return static::payload($media->path, $media->alt ?: $fallbackAlt);
    }

    /**
     * Folder for a path's variants: uploads/variants/<slug>-<hash>.
     */
    public static function directoryFor(string $path): string
    {
        $name = Str::slug(pathinfo($path, PATHINFO_FILENAME)) ?: 'image';

        return self::DIRECTORY.'/'.Str::limit($name, 60, '').'-'.substr(sha1($path), 0, 8);
    }

    public static function isResizable(?string $path): bool
    {
        return filled($path) && in_array(Str::lower(pathinfo($path, PATHINFO_EXTENSION)), self::RESIZABLE, true);
    }

    /**
     * True when the server can convert images (GD or Imagick).
     */
    public static function canConvert(): bool
    {
        return extension_loaded('imagick') || extension_loaded('gd');
    }

    /**
     * The manifest of a path, or null when missing or older than the original file.
     *
     * @return array<string, mixed>|null
     */
    private static function manifest(string $path): ?array
    {
        if (array_key_exists($path, self::$manifests)) {
            return self::$manifests[$path];
        }

        $file = public_path(static::directoryFor($path).'/manifest.json');
        $source = public_path($path);
        $manifest = null;

        if (is_file($file) && is_file($source)) {
            $data = json_decode((string) file_get_contents($file), true);

            if (is_array($data) && ($data['source_mtime'] ?? null) === filemtime($source) && ! empty($data['widths'])) {
                $manifest = $data;
            }
        }

        return self::$manifests[$path] = $manifest;
    }

    private static function manager(): ?ImageManager
    {
        if (extension_loaded('imagick')) {
            return ImageManager::imagick();
        }

        if (extension_loaded('gd')) {
            return ImageManager::gd();
        }

        return null;
    }
}
