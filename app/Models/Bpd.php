<?php

namespace App\Models;

use App\Models\Concerns\HasAssetPath;
use Illuminate\Database\Eloquent\Model;

class Bpd extends Model
{
    use HasAssetPath;

    protected $table = 'bpd';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'file_name',
        'file_path',
        'time',
        'jabatan',
    ];
}
