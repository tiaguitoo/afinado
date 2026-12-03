<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImagemService
{
    public static function guardar(UploadedFile $ficheiro): string
    {
        $cloudinaryUrl = config('afinado.cloudinary_url');

        if ($cloudinaryUrl) {
            $resposta = (new Cloudinary($cloudinaryUrl))->uploadApi()->upload(
                $ficheiro->getRealPath(),
                ['folder' => config('afinado.pasta_imagens'), 'resource_type' => 'image']
            );

            return $resposta['secure_url'];
        }

        return Storage::url($ficheiro->store('instrumentos', 'public'));
    }

    public static function apagar(?string $url): void
    {
        if (! $url) {
            return;
        }

        try {
            if (str_contains($url, 'res.cloudinary.com') && config('afinado.cloudinary_url')) {
                if (preg_match('#/upload/(?:v\d+/)?(.+)\.[a-z0-9]+$#i', $url, $m)) {
                    (new Cloudinary(config('afinado.cloudinary_url')))->uploadApi()->destroy($m[1]);
                }
            } elseif (str_starts_with($url, '/storage/')) {
                Storage::disk('public')->delete(substr($url, strlen('/storage/')));
            }
        } catch (Throwable $e) {
            report($e); 
        }
    }
}
