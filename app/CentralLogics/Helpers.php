<?php

namespace App\CentralLogics;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Helpers
{
    /**
     * Store uploaded file in public/storage folder
     *
     * @param \Illuminate\Http\UploadedFile $file
     * @param string $folder
     * @return string|null
     */
    public static function uploadImage($folder, $extension, $file)
    {
        if ($file && $file->isValid()) {
            $filename = uniqid() . '.' . $extension;
            $path = public_path('storage/'. $folder);

            if (!file_exists($path)) {
                mkdir($path, 0777, true); 
            }

            $file->move($path, $filename);
            return $filename;
        }

        return null;
    }
}
