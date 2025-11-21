<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;


class Setting
{
    private static $data;
    public static function init(){
        self::$data = json_decode(Storage::get('settings.json'), true);
    }
    public static function check(){
        if(empty(self::$data)){
            self::init();
        }
    }
    public static function get($name)
    {
        self::check();
        return self::$data[$name] ?? $name;
    }
}
