<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class FileHandlerService
{
    protected string $uploadPath = 'uploads';

    /**
     * Upload a single file and return its public URL.
     */
    public function uploadFile(UploadedFile $file): string
    {
        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
        $file->move(public_path($this->uploadPath), $filename);

        return asset($this->uploadPath . '/' . $filename);
    }

    /**
     * Remove a file by its public URL.
     */
    public function removeFile(?string $fileUrl): void
    {
        if (!$fileUrl) return;

        $filePath = public_path(parse_url($fileUrl, PHP_URL_PATH));
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    /**
     * Handle single file fields with optional removal flag.
     */
    public function handleFileField(?UploadedFile $file, ?array $removeFlag, ?string $existingFile = null): ?string
    {
        if (!empty($removeFlag) && $removeFlag[0] === '1') {
            $this->removeFile($existingFile);
            return null;
        }

        if ($file) {
            if ($existingFile) {
                $this->removeFile($existingFile);
            }
            return $this->uploadFile($file);
        }

        return $existingFile;
    }

    /**
     * Handle a gallery: existing files + new uploads + removal flags.
     */
    public function handleGallery(array $existingFiles, array $removalFlags, array $newFiles = []): array
    {
        $result = [];

        foreach ($existingFiles as $i => $fileUrl) {
            if (!empty($removalFlags[$i]) && $removalFlags[$i] === '1') {
                $this->removeFile($fileUrl);
            } else {
                $result[] = $fileUrl;
            }
        }

        foreach ($newFiles as $file) {
            $result[] = $this->uploadFile($file);
        }

        return $result;
    }
}
