<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property integer id
 * @property string name
 */
class FileType extends Model
{
    use HasFactory;

    public const FILE_TYPE_PUBLIC = 1;
    public const FILE_TYPE_PRIVATE = 2;
    protected $fillable = [
        'name'
    ];
}
