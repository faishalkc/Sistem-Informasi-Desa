<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Casts\Attribute;

trait HasAssetPath
{
    /**
     * Normalize legacy stored paths (e.g. "../assets/image/...") into web-accessible URLs.
     */
    protected function publicUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $path = (string) ($this->file_path ?? '');
            if ($path === '') {
                return '';
            }

            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            if (str_starts_with($path, '../')) {
                return '/'.ltrim(substr($path, 3), '/');
            }

            return '/'.ltrim($path, '/');
        });
    }

    /**
     * Return path relative to the `public_assets` disk root (`public/assets`).
     */
    protected function relativeAssetPath(): Attribute
    {
        return Attribute::get(function (): string {
            $publicUrl = $this->public_url;

            if (str_starts_with($publicUrl, '/assets/')) {
                return substr($publicUrl, strlen('/assets/'));
            }

            return ltrim($publicUrl, '/');
        });
    }
}
