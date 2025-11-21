<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property integer id
 * @property string name
 */
class AnswerType extends Model
{
    use HasFactory;

    public const ANSWER_TYPE_PATIENT = 1;
    public const ANSWER_TYPE_DOCTOR = 2;

    protected $fillable = [
        'name'
    ];
}
