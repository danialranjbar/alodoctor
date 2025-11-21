<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property integer id
 * @property string name
 */
class Status extends Model
{
    public const STATUS_TYPE_ACTIVE = 1;
    public const STATUS_TYPE_INACTIVE = 2;
    public const STATUS_TYPE_PENDING = 3;
    public const STATUS_TYPE_REJECT = 4;
    use HasFactory;
    protected $fillable = [
        'name'
    ];
}
