<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property integer id
 * @property string name
 * @property integer question_count
 * @property integer url_id
 * @property File icon
 * @property File picture
 * @property string color_code
 */
class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'icon',
        'picture',
        'name',
//        'url_id',
        'status_id',
        'color_code',
    ];


    /**
     * @param string $name
     * @param string $icon_path
     * @param string $picture_path
     * @return mixed
     * @throws \Exception
     */
    public static function add(
        string $name,
        string $icon_path,
        string $picture_path,
        string $color_code
    ){
        $icon_name = basename($icon_path);
        $picture_name = basename($picture_path);
        $icon = File::upload(
            $icon_name,
            $icon_path,
            true
        );
        $picture = File::upload(
            $picture_name,
            $picture_path,
            true
        );
        $category = self::create([
            'name' => $name,
//            'url_id' => $name,
            'icon' => $icon->id,
            'picture' => $picture->id,
            'color_code' => $color_code,
        ]);
        Url::Add(str_replace(' ', '-', $name), $category);
        return $category;

    }
    /**
     * @return Builder[]|Collection
     */
    public static function GetCategoriesForHomeGridModule(){
        return self::query()
            ->limit(8)
            ->get();
    }
    /**
     * @return HasMany
     */
    public function Questions(){
        return $this->hasMany(Question::class);
    }

    /**
     * @return HasMany
     */
    public function Posts(){
        return $this->hasMany(Post::class);
    }



    /**
     * @return BelongsTo
     */
    public function icon(): BelongsTo
    {
        return $this->belongsTo(
            File::class,
            'icon',
            'id'
        );
    }

    /**
     * @return BelongsTo
     */
    public function picture(): BelongsTo
    {
        return $this->belongsTo(
            File::class,
            'picture',
            'id'
        );
    }





}
