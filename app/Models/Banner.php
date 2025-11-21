<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property integer id
 * @property integer file_id
 * @property integer banner_status_id
 * @property string link
 */
class Banner extends Model
{
    use HasFactory;
    protected $fillable = [
        'file_id',
        'link',
        'banner_status_id',
    ];
}
