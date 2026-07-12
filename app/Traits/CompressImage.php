<?php

namespace App\Traits;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait CompressImage
{
    public function compressAndStore($file, $folder = 'uploads', $maxWidth = 1000, $quality = 75)
    {
        // 1. Inisialisasi ImageManager dengan Driver GD
        $manager = new ImageManager(new Driver());

        // 2. BACA BINARY DATA LANGSUNG ($file->get())
        // Ini adalah cara paling stabil di Livewire v3 dan menggantikan getRealPath() yang sering error!
        $image = $manager->read($file->get());

        // 3. Resize proporsional jika lebar melebihi batas maksimal
        if ($image->width() > $maxWidth) {
            $image->scale(width: $maxWidth);
        }

        // 4. Kompres ke format JPG
        $encoded = $image->toJpeg($quality);

        // 5. Buat nama file acak
        $filename = $folder . '/' . Str::random(40) . '.jpg';

        // 6. Simpan ke storage 'public'
        Storage::disk('public')->put($filename, (string) $encoded);

        return $filename;
    }
}