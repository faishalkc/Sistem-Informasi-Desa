<?php

namespace App\Models;

use App\Models\Concerns\HasAssetPath;
use Illuminate\Database\Eloquent\Model;

class Linmas extends Model
{
    use HasAssetPath;

    protected $table = 'linmas';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'file_name',
        'file_path',
        'time',
        'jabatan',
    ];
}
