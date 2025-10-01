<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image as InterventionImage;
use Spatie\Image\Exceptions\CouldNotLoadImage;
use Spatie\Image\Image as SpatieImage;

class ImageHelper
{
    /**
     * Bir resmi işleyip kaydeder.
     *
     * @param string|UploadedFile $source Kaynak dosya yolu veya UploadedFile
     * @param array $options İşlem ayarları (hepsi opsiyonel)
     *   - width: int|null
     *   - height: int|null
     *   - aspect_ratio: float|null (ör: 16/9)
     *   - crop: bool (aspect ratio'ya göre crop)
     *   - watermark: string|null (watermark dosya yolu)
     *   - watermark_position: string (bottom-right, top-left, vs)
     *   - watermark_opacity: int (0-100)
     *   - quality: int (varsayılan 85)
     *   - disk: string (public/private)
     *   - directory: string (klasör)
     *   - filename: string|null (dosya adı, yoksa otomatik)
     *   - make_thumbnail: bool (thumbnail oluşturulsun mu)
     *   - thumbnail_width: int
     *   - thumbnail_height: int
     *   - visibility: string (public/private)
     * @return array ['path' => string, 'thumbnail' => string|null]
     * @throws CouldNotLoadImage
     */
    public static function processAndSave(string|UploadedFile $source, array $options = []): array
    {
        // Varsayılanlar
        $defaults = [
            'width' => null,
            'height' => null,
            'aspect_ratio' => null,
            'crop' => false,
            'watermark' => null,
            'watermark_position' => 'bottom-right',
            'watermark_opacity' => 70,
            'quality' => 85,
            'disk' => 'public',
            'directory' => 'images',
            'filename' => null,
            'make_thumbnail' => false,
            'thumbnail_width' => 300,
            'thumbnail_height' => 300,
            'visibility' => 'public',
        ];
        $opts = array_merge($defaults, $options);

        // Kaynak dosya okuma
        if ($source instanceof UploadedFile) {
            $originalName = $source->getClientOriginalName();
            $image = InterventionImage::read($source);
        } else {
            $originalName = basename($source);
            $image = InterventionImage::read(Storage::get($source));
        }

        // Aspect ratio crop
        if ($opts['aspect_ratio'] && $opts['crop']) {
            $width = $image->width();
            $height = $image->height();
            $targetRatio = $opts['aspect_ratio'];
            $currentRatio = $width / $height;
            if ($currentRatio > $targetRatio) {
                // Genişlikten kırp
                $newWidth = (int)($height * $targetRatio);
                $image = $image->crop(width: $newWidth, height: $height, position: 'center');
            } else {
                // Yükseklikten kırp
                $newHeight = (int)($width / $targetRatio);
                $image = $image->crop(width: $width, height: $newHeight, position: 'center');
            }
        }

        // Ölçekleme
        if ($opts['width'] || $opts['height']) {
            $image = $image->scale(width: $opts['width'], height: $opts['height']);
        }

        // Watermark
        if ($opts['watermark']) {
            $watermark = InterventionImage::read(Storage::get($opts['watermark']));
            $image = $image->place(
                element: $watermark,
                position: $opts['watermark_position'],
                opacity: $opts['watermark_opacity']
            );
        }

        // WebP formatına çevir
        $image = $image->toWebp(quality: $opts['quality']);

        // Dosya adı ve yol
        $filename = $opts['filename'] ?? uniqid('img_', true) . '.webp';
        $path = rtrim($opts['directory'], '/') . '/' . $filename;
        $fullPath = Storage::disk($opts['disk'])->path($path);

        // Kaydet
        $image->save($fullPath);

        // Spatie ile optimize et
        SpatieImage::load($fullPath)->optimize()->save();

        // Thumbnail
        $thumbnailPath = null;
        if ($opts['make_thumbnail']) {
            $thumbName = 'thumb_' . $filename;
            $thumbPath = rtrim($opts['directory'], '/') . '/' . $thumbName;
            $thumbFullPath = Storage::disk($opts['disk'])->path($thumbPath);
            $thumb = InterventionImage::read($fullPath)
                ->scale(width: $opts['thumbnail_width'], height: $opts['thumbnail_height'])
                ->toWebp(quality: $opts['quality']);
            $thumb->save($thumbFullPath);
            SpatieImage::load($thumbFullPath)->optimize()->save();
            $thumbnailPath = $thumbPath;
        }

        // Dosya görünürlüğü
        Storage::disk($opts['disk'])->setVisibility($path, $opts['visibility']);
        if ($thumbnailPath) {
            Storage::disk($opts['disk'])->setVisibility($thumbnailPath, $opts['visibility']);
        }

        return [
            'path' => $path,
            'thumbnail' => $thumbnailPath,
        ];
    }
}
