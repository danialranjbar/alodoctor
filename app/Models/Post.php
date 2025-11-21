<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\FlareClient\Http\Exceptions\NotFound;

/**
 * @property integer id
 * @property string title
 * @property string short_description
 * @property string description
 * @property integer category_id
 * @property integer file_id
 * @property integer user_id
 * @property integer status_id
 */
class Post extends Model
{
    use HasFactory;

    public const STATUS_ACTIVE = 1;
    public const STATUS_INACTIVE = 2;


    protected $fillable = [
        'title',
        'short_description',
        'description',
        'category_id',
        'file_id',
        'user_id',
        'status_id',
    ];

    /**
     * @param int $id
     * @return Post
     * @throws NotFound
     */
    public static function getWithId(int $id): Post
    {
        $post = self::where('status_id', self::STATUS_ACTIVE)
            ->where('id', $id)
            ->first();
        if(!$post instanceof self){
            throw new NotFound('Post not found');
        }
        return $post;
    }
    /**
     * @param string $title
     * @param string $description
     * @param string $description
     * @param int $category_id
     * @param string $picture_path
     * @return mixed
     * @throws \Exception
     */
    public static function add(
        string $title,
        string $description,
        string $short_description,
        int $category_id,
        string $picture_path,
        int $status_id = 1
    ){
        $picture_name = basename($picture_path);
        $picture = File::upload(
            $picture_name,
            $picture_path,
            true
        );
        $post = self::create([
            'title' => $title,
            'short_description' => $short_description,
            'description' => $description,
            'category_id' => $category_id,
            'file_id' => $picture->id,
            'user_id' => auth()->id() ?? 1,
            'status_id' => $status_id,
        ]);
        Url::Add(str_replace(' ', '-', $title), $post);
        return $post;
    }

    /**
     * @return BelongsTo
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'user_id',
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
            'file_id',
            'id'
        );
    }

    public function addComment(
        $name,
        $mobile,
        $comment
    )
    {
        return $this->comments()->create([
            'name' => $name,
            'mobile' => $mobile,
            'comment' => $comment,
        ]);
    }
    /**
     * @return HasMany
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function GetList()
    {
        return self::query();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
