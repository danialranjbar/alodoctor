<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property integer id
 * @property string name
 */
class QuestionType extends Model
{
    use HasFactory;
    public const QUESTION_TYPE_PUBLIC = 1;
    public const QUESTION_TYPE_PRIVATE = 2;
    protected $fillable = [
        'name'
    ];
}
