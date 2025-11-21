<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\FileType;
use App\Models\ModelType;
use App\Models\Url;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\AssignOp\Mod;

class UrlController extends Controller
{
    public function index($url){
        $url = Url::query()
            ->where('url', $url)
            ->first();
        if(! $url instanceof Url){
            abort(404);
        }


        $modeType = $url->ModelType()->first();
        if(!$modeType instanceof ModelType){
            abort(404);
        }

        $Controller = new ($modeType->name)();
        if(!$Controller){
            abort(404);
        }

        return $Controller->show($url->model_id);
    }

    public function image($key){
        $file = File::getFileWithKey($key);
        if($file->is_temp === 1){
            abort(404);
        }
        return response()->file($file->file_path);
    }
}
