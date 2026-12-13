<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'post';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'content',
        'category',
        'image',
        'time',
    ];

    /**
     * Resolve display thumbnail: explicit `image` field or first `<img src="...">` in `content`.
     */
    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $image = trim((string) ($this->image ?? ''));
            if ($image !== '') {
                return $image;
            }

            $content = (string) ($this->content ?? '');
            if (preg_match('/<img[^>]+src="([^"]+)"/i', $content, $matches)) {
                return $matches[1];
            }

            return '';
        });
    }

    /**
     * Return a plain-text excerpt matching legacy REGEXP_REPLACE + LEFT behavior.
     */
    public function excerpt(int $length = 170): string
    {
        $plain = strip_tags((string) ($this->content ?? ''));
        $normalized = preg_replace('/ +/', ' ', $plain) ?? $plain;

        return mb_substr($normalized, 0, $length);
    }
}
