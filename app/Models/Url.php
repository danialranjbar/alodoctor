<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property integer model_type_id
 * @property integer model_id
 * @property string url
 */
class Url extends Model
{
    use HasFactory;
    protected $fillable = [
        'model_type_id',
        'model_id',
        'url',
    ];


    /**
     * @param string $url
     * @param mixed $model
     * @return static
     * @throws \Exception
     */
    public static function Add(
        string $url,
        $model,
    ):self
    {
        try {
            self::get($url);
            throw new \Exception('Url exist');
        }catch (ModelNotFoundException $e){}
        $modelType = ModelType::Get($model);
        return self::create([
            'model_type_id' => $modelType->id,
            'model_id' => $model->id,
            'url' => $url
        ]);

    }

    /**
     * @param string $url
     * @return self
     */
    public static function Get(string $url):self
    {
        return self::query()->where('url', $url)->firstOrFail();
    }
    /**
     * @return BelongsTo
     */
    public function ModelType(): BelongsTo
    {
        return $this->belongsTo(ModelType::class);
    }
}
