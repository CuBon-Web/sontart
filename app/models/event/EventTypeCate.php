<?php

namespace App\models\event;

use Illuminate\Database\Eloquent\Model;
use App\models\event\Event;
use App\models\event\EventCategory;

class EventTypeCate extends Model
{
    protected $table = "event_type_category";
    public function listBlog()
    {
        return $this->hasMany(Event::class,'type_cate','slug')->orderBy('id','DESC');
    }
    public function cateBlog()
    {
        return $this->hasOne(EventCategory::class,'slug','category_slug')->orderBy('id','DESC');
    }
    public function saveTypeCate($request)
    {
        $id = $request->id;
        if($id != "" ){
            $query = EventTypeCate::where([
                'id' => $id
             ])->first();
            if ($query) {
                // $file= str_replace('http://localhost:8080','',$query->avatar);
                // $filename = public_path().$file;
                // if(file_exists( public_path().$file ) ){
                //     \File::delete($filename);
                // }
                $query->name = json_encode($request->name);
                $query->slug = to_slug($request->name[0]['content']);
                $query->status = $request->status;
                $query->avatar = $request->avatar;
                $query->category_slug = $request->category_slug;
                $query->save();
            }else{
                $query = new EventTypeCate();
                $query->name = json_encode($request->name);
                $query->slug = to_slug($request->name[0]['content']);
                $query->status = $request->status;
                $query->avatar = $request->avatar;
                $query->category_slug = $request->category_slug;
                $query->save();
            }
            
        }else{
                $query = new EventTypeCate();
                $query->name = json_encode($request->name);
                $query->slug = to_slug($request->name[0]['content']);
                $query->status = $request->status;
                $query->avatar = $request->avatar;
                $query->category_slug = $request->category_slug;
                $query->save();
        }
        return $query;
    }
}
