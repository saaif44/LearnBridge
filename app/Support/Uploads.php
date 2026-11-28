<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Saves uploaded images inside public/uploads so they work on shared
 * hosting and XAMPP without needing `php artisan storage:link`.
 * The file name is random, so a user can never overwrite another file
 * or upload something like "index.php".
 */
class Uploads
{
    public static function image(?UploadedFile $file, string $folder): ?string
    {
        if (! $file || ! $file->isValid()) {
            return null;
        }

        $ext = strtolower($file->guessExtension() ?: 'jpg');
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return null;
        }

        $name = date('Ymd') . '-' . Str::random(20) . '.' . $ext;
        $file->move(public_path('uploads/' . $folder), $name);

        return 'uploads/' . $folder . '/' . $name;
    }

    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
