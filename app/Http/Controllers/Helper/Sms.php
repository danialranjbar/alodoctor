<?php

namespace App\Http\Controllers\Helper;


use Illuminate\Support\Facades\Log;
use IPPanel\Client;

class Sms
{
    public static function sendVerificationSms($to, $code){
        if(config('app.env') === 'local'){
            Log::info($to .' : ' . $code);
            return true;
        }
        return (new self())->sendSms(
            $to,
            'pf98i7ygjy9ebni',
            ['verification-code'=>$code]
        );
    }

    private $client;
    public function __construct(){
        $this->client = new Client('GFfeUiicU3WihxjsANcMMRh3Ny1Bmj7TsjCsnusWxi8=');
    }

    public function sendSms($to, $pattern_code, $varaibles = []){
        return $this->client->sendPattern(
            $pattern_code,
            '90005130',
            $to,
            $varaibles
        );
    }
}
