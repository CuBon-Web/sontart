<?php

namespace App\models\event;

use Illuminate\Database\Eloquent\Model;
use App\models\language\Language;
use App\models\event\Event;
use App\models\event\EventTypeCate;
class EventCategory extends Model
{
    protected $table = "event_category";
    public function listBlog()
    {
        return $this->hasMany(Event::class,'category','slug')->orderBy('id','DESC');
    }
    public function typeCate()
    {
        return $this->hasMany(EventTypeCate::class,'category_slug','slug');
    }
    public function saveCate($request)
    {
        $id = $request->id;
        if($id != "" ){
            $query = EventCategory::where([
                'id' => $id
             ])->first();
            if ($query) {
                // $file= str_replace('http://localhost:8080','',$query->avatar);
                // $filename = public_path().$file;
                // if(file_exists( public_path().$file ) ){
                //     \File::delete($filename);
                // }
                $query->name = json_encode($request->name);
                $query->path = $request->path;
                $query->slug = to_slug($request->name[0]['content']);
                $query->status = $request->status;
                $query->avatar = $request->avatar;
                $query->save();
            }else{
                $query = new EventCategory();
                $query->name = json_encode($request->name);
                $query->path = $request->path;
                $query->status = $request->status;
                $query->slug = to_slug($request->name[0]['content']);
                $query->avatar = $request->avatar;
                $query->save();
            }
            
        }else{
                $query = new EventCategory();
                $query->name = json_encode($request->name);
                $query->path = $request->path;
                $query->slug = to_slug($request->name[0]['content']);
                $query->status = $request->status;
                $query->avatar = $request->avatar;
                $query->save();
        }
        return $query;
    }
}
