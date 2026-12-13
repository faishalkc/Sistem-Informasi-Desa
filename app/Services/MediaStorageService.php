<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MediaStorageService
{
    public const DISK = 'public_assets';

    /**
     * Check whether a file with the same sanitized basename already exists in the subdirectory.
     */
    public function existsOriginalName(UploadedFile $file, string $subDir): bool
    {
        $subDir = trim($subDir, '/');
        $fileName = $this->sanitizeFileName($file->getClientOriginalName());

        return Storage::disk(self::DISK)->exists("{$subDir}/{$fileName}");
    }

    /**
     * Store an uploaded file preserving its sanitized original basename and returning legacy DB columns.
     *
     * @return array{file_name: string, file_path: string}
     */
    public function storeOriginalName(UploadedFile $file, string $subDir): array
    {
        $subDir = trim($subDir, '/');
        $fileName = $this->sanitizeFileName($file->getClientOriginalName());

        $file->storeAs($subDir, $fileName, self::DISK);

        return [
            'file_name' => $fileName,
            'file_path' => "../assets/{$subDir}/{$fileName}",
        ];
    }

    /**
     * Store a TinyMCE uploaded image with a unique filename and return its public URL.
     */
    public function storeUniqueImage(UploadedFile $file, string $subDir = 'image'): string
    {
        $subDir = trim($subDir, '/');
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'png');
        $uniqueName = uniqid('', true).'.'.$extension;
        $uniqueName = str_replace('.', '', pathinfo($uniqueName, PATHINFO_FILENAME)).'.'.$extension;

        $file->storeAs($subDir, $uniqueName, self::DISK);

        return "/assets/{$subDir}/{$uniqueName}";
    }

    /**
     * Safely delete an asset file inside the expected subdirectory when no other DB rows reference it.
     */
    public function deleteSafely(string $filePath, string $expectedSubDir, int $otherReferencesCount = 0): bool
    {
        if ($otherReferencesCount > 0) {
            return false;
        }

        $relative = $this->extractRelativeAssetPath($filePath);
        $expectedPrefix = trim($expectedSubDir, '/').'/';

        if ($relative === '' || str_contains($relative, '..') || ! str_starts_with($relative, $expectedPrefix)) {
            return false;
        }

        $disk = Storage::disk(self::DISK);
        if (! $disk->exists($relative)) {
            return false;
        }

        return $disk->delete($relative);
    }

    public function sanitizeFileName(string $originalName): string
    {
        return basename(str_replace('\\', '/', $originalName));
    }

    private function extractRelativeAssetPath(string $filePath): string
    {
        $normalized = str_replace('\\', '/', trim($filePath));
        if (str_starts_with($normalized, '../assets/')) {
            return substr($normalized, strlen('../assets/'));
        }
        if (str_starts_with($normalized, '/assets/')) {
            return substr($normalized, strlen('/assets/'));
        }
        if (str_starts_with($normalized, 'assets/')) {
            return substr($normalized, strlen('assets/'));
        }

        return '';
    }
}
