<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @property integer id
 * @property string code
 * @property integer user_id
 * @property integer doctor_id
 * @property integer category_id
 * @property integer status_id
 * @property integer visit_count
 * @property integer like_count
 * @property integer dislike_count
 * @property integer age
 * @property integer height
 * @property integer weight
 * @property integer gender
 * @property string sickness_history
 * @property string drugs_got
 * @property integer question_type_id
 * @property integer is_answered
 */
class Question extends Model
{
    public const STATUS_ACTIVE = 1;
    public const STATUS_PENDING = 3;
    public const STATUS_REJECTED = 4;


     public const QUESTION_TYPE_PUBLIC = 1;
    public const QUESTION_TYPE_PRIVATE = 2;



    use HasFactory;
    protected $fillable = [
        'user_id',
        'code',
        'category_id',
        'status_id',
        'age',
        'height',
        'weight',
        'gender',
        'sickness_history',
        'drugs_got',
        'question_type_id',
    ];

    /**
     * @param int $limit
     * @return Builder[]|Collection
     */
    public static function GetLatestQuestions(int $limit = 5): Collection|array
    {
        return self::query()
            ->where('status_id', self::STATUS_ACTIVE)
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * @param int $user_id
     * @param int $category_id
     * @param int $question_type_id
//     * @param int $answer_type_id
     * @param string $answer
     * @param int|null $age
     * @param int|null $height
     * @param int|null $weight
     * @param int|null $gender
     * @param int|null $sickness_history
     * @param int|null $drugs_got
     * @return Question
     */
    public static function Add(
        int    $user_id,
        int    $category_id,
        int    $question_type_id,
//        int    $answer_type_id,
        string $answer,
        int    $age = null,
        int    $height = null,
        int    $weight= null,
        int    $gender = null,
        string    $sickness_history = null,
        string    $drugs_got = null,
    ):Question
    {
        while (true){
            try {
                $code = Str::random(10);
                self::getWithCode($code, false);
            }
            catch (\Exception $e){
                break;
            }
        }


        $question =  self::create(
            [
                'user_id' => $user_id,
                'code' => $code,
                'category_id' => $category_id,
                'status_id' => self::STATUS_PENDING,
                'age' => $age,
                'height' => $height,
                'weight' => $weight,
                'gender' => $gender,
                'is_answered' => 0,
                'sickness_history' => $sickness_history,
                'drugs_got' => $drugs_got,
                'question_type_id' => $question_type_id,
            ]
        );
        if(!$question instanceof Question){
            throw new \Exception('something was wrong');
        }
        $question->PatientAnswer(
            $user_id,
            $answer
        );
        return $question;
//        Answer::Add(
//            $question->id,
//            Answer::ANSWER_TYPE_PATIENT,
//            $user_id,
//            $answer
//        );
    }

    public function images(){
        return $this->belongsToMany(File::class, 'question_images');
    }

    public function emotion(){
        return $this->belongsToMany(User::class, 'question_emotions');
    }

    public function updateEmotionCount(){
        $this->like_count = $this->emotion()->wherePivot('emotion', 1)->count();
        $this->dislike_count = $this->emotion()->wherePivot('emotion', -1)->count();
        $this->save();
    }
    public function like($user_id){
        $this->emotion()->detach([$user_id]);
        $this->emotion()->sync([$user_id=>['emotion' => 1]]);
        $this->updateEmotionCount();
    }

    public function dislike($user_id){
        $this->emotion()->detach([$user_id]);
        $this->emotion()->sync([$user_id=>['emotion' => -1]]);
        $this->updateEmotionCount();
    }

    /**
     * @param string $code
     * @return Builder|Model|object|null
     * @throws \Exception
     */
    public static function getWithCode(string $code, $increment = true){
        $question = self::query()->where('code', $code)->first();
        if(!$question instanceof Question){
            throw new \Exception('not found');
        }
        if($increment){
            $question->increment('visit_count');
        }
        return $question;
    }

    /**
     * @param int $user_id
     * @param int $category_id
     * @param string $answer
     * @return mixed
     */
    public function DoctorAnswer(
        int    $user_id,
        string $answer,
    ): Answer
    {
        $this->is_answered = 1;
        $this->doctor_id = $user_id;
        $this->save();

        return Answer::Add(
            $this->id,
            Answer::ANSWER_TYPE_DOCTOR,
            $user_id,
            $answer
        );
    }


     /**
     * @param int $user_id
     * @param int $category_id
     * @param string $answer
     * @return mixed
     */
    public function PatientAnswer(
        int    $user_id,
        string $answer,
    ): Answer
    {
        $this->is_answered = 0;
        $this->save();

        return Answer::Add(
            $this->id,
            Answer::ANSWER_TYPE_PATIENT,
            $user_id,
            $answer
        );
    }

    /**
     * @return void
     */
    public function active()
    {
        $this->status_id = self::STATUS_ACTIVE;
        $this->save();
        $this->category()->first()->increment('question_count');
    }

    /**
     * @return void
     */
    public function reject()
    {
        $this->status_id = self::STATUS_REJECTED;
        $this->save();
    }


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function question()
    {
        return $this->hasMany(Answer::class)->orderBy('id', 'asc')->first();
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function doctor(){
        return $this->belongsTo(User::class, 'doctor_id')->where('user_type_id', User::TYPE_USER_DOCTOR);
    }



}
