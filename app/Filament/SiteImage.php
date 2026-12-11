<?php

namespace App\Filament;

use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;

class SiteImage
{
    /**
     * Image field stored on the "site" disk as uploads/<directory>/file.ext (max 4 MB).
     * Used for brand images in Site settings; content images use the media library.
     */
    public static function upload(string $name, string $directory): FileUpload
    {
        return FileUpload::make($name)
            ->image()
            ->disk('site')
            ->directory('uploads/'.$directory)
            ->visibility('public')
            ->maxSize(4096);
    }

    /**
     * Thumbnail for a path stored on the "site" disk.
     */
    public static function column(string $name): ImageColumn
    {
        return ImageColumn::make($name)
            ->label('Preview')
            ->disk('site')
            ->visibility('public')
            ->imageHeight(48)
            ->imageWidth(72)
            ->extraImgAttributes([
                'style' => 'object-fit:contain;background:#f5f5f5;border-radius:4px;',
            ]);
    }
}
