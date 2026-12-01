<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class TutorPhotoService
{
    public const SIZE = 400;

    /**
     * Re-encode an uploaded image as a square 400x400 JPEG (strips EXIF/GPS metadata)
     * and store it on the private local disk. Returns the relative storage path.
     */
    public static function store(UploadedFile $file): string
    {
        $data = file_get_contents($file->getRealPath());
        $source = $data === false ? false : @imagecreatefromstring($data);

        if ($source === false) {
            throw new RuntimeException('The uploaded image is unsupported or corrupted.');
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $side = min($width, $height);
        $x = intdiv($width - $side, 2);
        $y = intdiv($height - $side, 2);

        $canvas = imagecreatetruecolor(self::SIZE, self::SIZE);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
        imagecopyresampled($canvas, $source, 0, 0, $x, $y, self::SIZE, self::SIZE, $side, $side);

        ob_start();
        imagejpeg($canvas, null, 85);
        $jpeg = (string) ob_get_clean();

        $path = 'tutor_photos/'.Str::uuid().'.jpg';
        Storage::disk('local')->put($path, $jpeg);

        return $path;
    }

    public static function delete(?string $path): void
    {
        if ($path && Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }
}
