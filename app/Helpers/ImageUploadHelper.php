<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Class ImageUploadHelper
 */
class ImageUploadHelper
{

    /**
     * @param UploadedFile $file
     * @param string $filename
     * @param string $folderNameToSave
     * @param int $width
     * @param int|null $height
     * @param int $quality
     * @param string|null $old_url
     * @param string $extension
     * @return string|null
     */
    public static function upload(UploadedFile $file,
                                  string $filename,
                                  string $folderNameToSave,
                                  int $width = 750,
                                  ?int $height = null,
                                  int $quality = 100,
                                  ?string $old_url = null,
                                  string $extension = 'webp'
    ): ?string
    {
        try {
            if (!File::exists(public_path($folderNameToSave))) {
                File::makeDirectory(public_path($folderNameToSave), 0775, true, true);
            }

            $random_number = random_int(1, 1000);
            $fileExtension = $file->getClientOriginalExtension();
            $image_name = Str::slug($filename) . '-' . $random_number . '.' . ($fileExtension === 'svg' ? 'svg' : $extension);

            if ($fileExtension === 'svg') {
                // SVG dosyasını direkt olarak kaydet
                $file->move(public_path($folderNameToSave), $image_name);
            } else {
                $manager = new ImageManager(new Driver());
                $image = $manager->read($file->getRealPath());
                $image->scale($width, $height);
                $image->toWebp($quality)->save(public_path($folderNameToSave) . '/' . $image_name);
            }

            // Set file permissions
            chmod(public_path($folderNameToSave) . '/' . $image_name, 0775);

            if (($old_url !== null) && file_exists(public_path($old_url))) {
                unlink(public_path($old_url));
            }

            return '/' . $folderNameToSave . '/' . $image_name;
        } catch (\Exception $exception) {
            // log error
            Log::error($exception->getMessage());
            return null;
        }
    }

    /**
     * Upload image with simplified parameters
     */
    public static function uploadImage(UploadedFile $file, string $folder, string $filename): ?string
    {
        return self::upload($file, $filename, $folder);
    }

    /**
     * Delete image from public folder
     */
    public static function deleteImage(?string $imagePath): bool
    {
        if (!$imagePath) {
            return false;
        }

        try {
            $fullPath = public_path($imagePath);
            if (file_exists($fullPath)) {
                unlink($fullPath);
                return true;
            }
            return false;
        } catch (\Exception $exception) {
            Log::error('Image deletion failed: ' . $exception->getMessage());
            return false;
        }
    }
}
