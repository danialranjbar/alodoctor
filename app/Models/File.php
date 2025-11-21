<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property integer id
 * @property integer file_type_id
 * @property string file_path
 * @property string file_name
 * @property string file_mime
 * @property string key
 * @property integer is_temp
 */
class File extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_type_id',
        'file_path',
        'file_name',
        'file_mime',
        'key',
    ];

    /**
     * @param string $key
     * @return mixed
     */
    public static function getFileWithKey(string $key): self
    {
        $result = self::where('key', $key)->first();
        if(!$result){
            throw new \Exception('Not found');
        }
        return $result;
    }
    /**
     * @param string $file_path
     * @param string $file_name
     * @param bool $public
     * @param bool $move
     * @return self
     */
    public static function upload(
        string $file_name,
        string $file_path,
        bool $public = false,
        bool $move = false,
        string $path = 'images/'
    ): File
    {
        $file_mime = mime_content_type($file_path);
        $file = fopen($file_path, 'r');
        $exp = explode('.', $file_name);
        $ext = array_pop($exp);
        while (true){
            $key = uniqid(Str::random(10), true) . '.' . $ext ;
            try {
                self::getFileWithKey($key);
            }
            catch (\Exception $e){
                break;
            }
        }
        if($public){
            $file_type_id = FileType::FILE_TYPE_PUBLIC;
            Storage::disk('public')->put($path . $key,$file);
            $new_path = Storage::disk('public')->path($path . $key);
        }
        else{
            $file_type_id = FileType::FILE_TYPE_PRIVATE;
            Storage::disk('local')->put($path . $key,$file);
            $new_path = Storage::disk('local')->path($path . $key);
        }
        if($move){
            unlink($file_path);
        }

        return self::create([
            'file_type_id' => $file_type_id,
            'file_path' => $new_path,
            'file_name' => $file_name,
            'file_mime' => $file_mime,
            'key' => $key,
            'is_temp' => 1
        ]);

    }

    public function remove(){
        unlink($this->file_path);
        $this->delete();
    }

    public function notIsTemp(){
        $this->is_temp = 0;
        $this->save();
        return $this;
    }
    public function getUrl()
    {
        if($this->file_type_id === FileType::FILE_TYPE_PUBLIC){
            return url('/storage/images/' . $this->key);
        }
        else{
            return route('file.show', ['key' => $this->key]);
        }
        return false;
    }
}
