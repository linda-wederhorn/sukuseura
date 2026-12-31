<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;

class ImageUpload
{
    /** The browser shrinks large photos before upload, which also drops their location data. */
    public static function make(string $name, string $directory): FileUpload
    {
        return FileUpload::make($name)
            ->disk('local')
            ->directory($directory)
            ->visibility('private')
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(12288)
            ->automaticallyResizeImagesMode('contain')
            ->automaticallyResizeImagesToWidth('2000')
            ->automaticallyResizeImagesToHeight('2000')
            ->automaticallyUpscaleImagesWhenResizing(false);
    }
}
