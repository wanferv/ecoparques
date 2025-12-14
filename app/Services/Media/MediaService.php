<?php

namespace App\Services\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaService {
    public function storeImage(UploadedFile $f): string {
        return $f->store('ecoparques','public'); // path relativo
    }
    public function deleteIfExists(?string $path): void {
        if ($path) Storage::disk('public')->delete($path);
    }
    public function url(string $path): string {
         /** @var FilesystemAdapter $disk */
        return Storage::disk('public')->url($path);
    }
}
