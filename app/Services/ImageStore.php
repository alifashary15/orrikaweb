<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;

/**
 * Upload ke Cloudinary. Hasil disimpan di folder  orrika/{subfolder}  pada Media Library.
 */
class ImageStore
{
    private ?Cloudinary $cloud = null;

    private function cloud(): Cloudinary
    {
        return $this->cloud ??= new Cloudinary(config('orrika.cloudinary_url'));
    }

    /** @return array{url: string, public_id: string} */
    public function put(UploadedFile $file, string $subfolder): array
    {
        $res = $this->cloud()->uploadApi()->upload($file->getRealPath(), [
            'folder' => trim(config('orrika.cloudinary_folder') . '/' . $subfolder, '/'),
            'resource_type' => 'auto',
            'unique_filename' => true,
            'use_filename' => false,
        ]);

        return ['url' => $res['secure_url'], 'public_id' => $res['public_id']];
    }

    public function delete(?string $publicId): void
    {
        if (! $publicId) {
            return;
        }

        try {
            $this->cloud()->uploadApi()->destroy($publicId, ['invalidate' => true]);
        } catch (\Throwable $e) {
            report($e); // gagal hapus di Cloudinary tidak boleh menggagalkan request
        }
    }
}
