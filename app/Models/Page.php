<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    public const PROTECTED_IDS = [1, 2, 3, 4, 5];

    protected $table = 'page';

    public $timestamps = false;

    protected $fillable = [
        'title',
        'content',
        'time',
    ];

    public function isProtected(): bool
    {
        return in_array((int) $this->id, self::PROTECTED_IDS, true);
    }
}
