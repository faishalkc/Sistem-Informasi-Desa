<?php

namespace App\Models;

use App\Models\Concerns\HasAssetPath;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasAssetPath;

    protected $table = 'galeri';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'file_name',
        'file_path',
        'time',
    ];
}
