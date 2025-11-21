<?php

namespace App\Models;

use App\Http\Controllers\Helper\Sms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use jeremykenedy\LaravelRoles\Traits\HasRoleAndPermission;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property integer id
 * @property integer status_id
 * @property integer gender
 * @property string full_name
 * @property string mobile
 * @property string title
 * @property string otp
 * @property integer user_type_id
 * @property File image
 * @property string province
 * @property string city
 * @property date birthday
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoleAndPermission;

    public const Status_ACTIVE = 1;
    public const Status_INACTIVE = 2;
    public const STATUS_PENDING = 3;

    public const TYPE_USER_DOCTOR = 1;
    public const TYPE_USER_PATIENT = 2;
    public const TYPE_USER_ADMIN = 3;


    public const GENDER_MALE = 1;
    public const GENDER_FEMALE = 0;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'full_name',
//        'firstname',
//        'lastname',
        'mobile',
//        'password',
        'otp',
        'status_id',
        'user_type_id',
        'image',
        'title',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
//        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * @param $string
     * @return string
     */
    public static function convert($string) {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];

        $num = range(0, 9);
        $convertedPersianNums = str_replace($persian, $num, $string);
        return (string)str_replace($arabic, $num, $convertedPersianNums);
    }

    /**
     * @param string $mobile
     * @return mixed
     */
    public static function getUserWithMobile(string $mobile){
        $mobile = self::convert($mobile);
        return self::where('mobile', $mobile)->first();
    }
    /**
     * @param int $doctor_id
     * @return
     */
    public static function getDoctor(int $doctor_id){
        return self::where('user_type_id', self::TYPE_USER_DOCTOR)->where('id', $doctor_id)->first();

    }

    /**
     * @param int $doctor_id
     * @return
     */
    public static function getAdmin(int $admin_id){
        return self::where('user_type_id', self::TYPE_USER_ADMIN)->where('id', $admin_id)->first();

    }

     /**
     * @param string $full_name
     * @param string $mobile
     * @param int $status_id
     * @param string $image_path
     * @return User
     */
    public static function AddPatient(
        string $full_name,
        string $mobile,
        int $status_id = self::STATUS_PENDING,
        string $image_path = null
    ): User
    {
        return self::Add(
            $full_name,
            $mobile,
            self::TYPE_USER_PATIENT,
            null,
            $status_id,
            $image_path
        );

    }

    /**
     * @param string $full_name
     * @param string $mobile
     * @param int $status_id
     * @param string|null $image_path
     * @return User
     */
    public static function AddDoctor(
        string $full_name,
        string $mobile,
        string $title,
        int $status_id = self::STATUS_PENDING,
        string $image_path = null
    ): User
    {
        return self::Add(
            $full_name,
            $mobile,
            self::TYPE_USER_DOCTOR,
            $title,
            $status_id,
            $image_path
        );

    }

    /**
     * @param string $full_name
     * @param string $mobile
     * @param int $status_id
     * @param string|null $image_path
     * @return User
     */
    public static function AddAdmin(
        string $full_name,
        string $mobile,
    ): User
    {
        return self::Add(
            $full_name,
            $mobile,
            self::TYPE_USER_ADMIN,
            null,
            self::Status_ACTIVE,
            null
        );

    }

    public function isAdmin(){
        return (int)$this->user_type_id === self::TYPE_USER_ADMIN;
    }

    public function isDoctor(){
        return (int)$this->user_type_id === self::TYPE_USER_DOCTOR;
    }

    public function isPatient(){
        return (int)$this->user_type_id === self::TYPE_USER_PATIENT;
    }



    public function activate(){
        $this->status_id = self::Status_ACTIVE;
        $this->save();
        return $this;
    }
    public function inactivate(){
        $this->status_id = self::Status_INACTIVE;
        $this->save();
        return $this;
    }



    /**
     * @param string $full_name
     * @param string $mobile
     * @param intger $user_type_id
     * @param integer $status_id
     * @param string $image_path
     * @return User
     */
    public static function Add(
        string $full_name,
        string $mobile,
        int $user_type_id,
        string $title = null,
        int $status_id = self::STATUS_PENDING,
        string $image_path = null
    ): self
    {
        $data = [
            'full_name' => $full_name,
            'mobile' => $mobile,
            'user_type_id' => $user_type_id,
            'status_id' => $status_id,
            'title' => $title
        ];
        if(!empty($image_path)){
            $image_name = basename($image_path);
            $user_image = File::upload(
                $image_name,
                $image_path,
                true
            );
            $data['image'] = $user_image->id;
        }

        return self::create(
            $data
        );

    }



    /**
     * @return string
     */
    public function getFullName():string
    {
        return $this->full_name /*. ' ' . $this->lastname*/;
    }
    /**
     * @return BelongsTo
     */
    public function image(): BelongsTo
    {
        return $this->belongsTo(
            File::class,
            'image',
            'id'
        );
    }

    public function sendOtp(){
        if(config('app.env') === 'local'){
            $code = 1234;
        }
        else{
            $code = rand(1000,9999);
        }
        $this->otp = Hash::make($code);
        $this->save();
        Sms::sendVerificationSms($this->mobile, $code);
    }


    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }


    /**
     * @return Builder
     */
    public static function GetDoctors(){
        return self::query()
            ->where('status_id', self::Status_ACTIVE)
            ->where('user_type_id', self::TYPE_USER_DOCTOR)
            ;
    }
}
