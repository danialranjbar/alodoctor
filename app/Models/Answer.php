<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property integer id
 * @property integer question_id
 * @property integer status_id
 * @property integer answer_type_id
 * @property integer user_id
 * @property string answer
 */
class Answer extends Model
{
    use HasFactory;

    public const ANSWER_TYPE_PATIENT = 1;
    public const ANSWER_TYPE_DOCTOR = 2;


    protected $fillable = [
        'question_id',
        'answer_type_id',
        'status_id',
        'user_id',
        'answer',
    ];

    /**
     * @param $query
     * @return Builder
     */
    public static function Search($query){
        return self::query()
            ->where('answer', 'like', '%' . $query . '%')
            ->where('status_id', 1)
            ;
    }

    public static function Add(
        $question_id,
        $answer_type_id,
        $user_id,
        $answer,
    ){
        return self::create([
            //pending status
            'status_id' => 3,
            'question_id' => $question_id,
            'answer_type_id' => $answer_type_id,
            'user_id' => $user_id,
            'answer' => $answer,
        ]);
    }

    /**
     * @return BelongsTo
     */
    public function Question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
