<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int id
 * @property int status_id
 * @property string name
 * @property string mobile
 * @property string comment
 */
class Comment extends Model
{
    public const STATUS_ACTIVE = 1;
    public const STATUS_PENDING = 3;
    public const STATUS_REJECTED = 4;

    use HasFactory;
    protected $fillable = [
        'name',
        'mobile',
        'comment',
        'status_id'
    ];

    /**
     * @return void
     */
    public function active()
    {
        $this->status_id = self::STATUS_ACTIVE;
        $this->save();
    }

    /**
     * @return void
     */
    public function reject()
    {
        $this->status_id = self::STATUS_REJECTED;
        $this->save();
    }
}
