<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaService
{
    public function __construct(
        protected string $disk = 's3',
    ) {}

    public function storeProofOfDelivery(UploadedFile $file, string $pathPrefix = 'pod'): string
    {
        return Storage::disk($this->disk)->putFile($pathPrefix, $file);
    }

    public function storeMenuImage(UploadedFile $file, string $pathPrefix = 'menu-items'): string
    {
        return Storage::disk($this->disk)->putFile($pathPrefix, $file);
    }
}

