<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

trait SaveImageTrait
{
    /**
     * @param  UploadedFile  $file
     * @param  string        $path       المسار داخل storage/app/public
     * @param  int|null      $width      العرض (px)
     * @param  int|null      $height     الارتفاع (px)
     * @param  int           $quality    نسبة الضغط (0-100)
     * @return string                   مسار الصورة الجديد بالنسبة إلى public
     */
    protected function uploadImage(UploadedFile $file, string $path, ?int $width  = null, ?int $height = null, int $quality = 80)
 {
        $fileName = uniqid() . '.webp';
        $img = Image::make($file->getRealPath());

        if ($width || $height) {
            $img->fit($width ?? $img->width(), $height ?? $img->height());
        }

        $img->encode('webp', $quality);

        $storedPath = trim($path, '/') . '/' . $fileName;
        Storage::disk('public')->put($storedPath, (string) $img);

        return '/storage/' . $storedPath;
    }
}
