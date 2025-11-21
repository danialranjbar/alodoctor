<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property integer id
 * @property string name
 */
class ModelType extends Model
{
    protected $fillable = ['name'];
    use HasFactory;

    /**
     * @param $model
     * @return self
     */
    public static function Get($model): ModelType
    {
        return self::query()
            ->where('name', $model::class)
            ->firstOrFail();
    }
}
