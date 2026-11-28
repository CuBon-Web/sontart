<?php

namespace App\Http\Controllers\Api\Event;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\event\EventTypeCate;
use App\models\event\EventCategory;

class EventTypeController extends Controller
{
    public function add(Request $request, EventTypeCate $category)
    {
        $data = $category->saveTypeCate($request);
        return response()->json([
    		'message' => 'Save Success',
    		'data'=> $data
    	],200);
    }
    public function list(Request $request)
    {
        $keyword = $request->keyword;
        if($keyword == ""){
            $data = EventTypeCate::with(['cateBlog'])->orderBy('id','DESC')->get();
        }else{
            $data = EventTypeCate::with(['cateBlog'])->where('name', 'LIKE', '%'.$keyword.'%')->orderBy('id','DESC')->get()->toArray();
        }
        return response()->json([
            'data' => $data,
            'message' => 'success'
        ]);
    }
    public function edit($id)
    {
        $data = EventTypeCate::where(['id'=>$id])->first();
        return response()->json([
            'message' => 'success',
            'data' => $data
        ], 200);
    }
    public function deleteTypeEvent($id)
    {
        $query = EventTypeCate::find($id);
        $file= str_replace('http://localhost:8080','',$query->avatar);
        $filename = public_path().$file;
        if(file_exists( public_path().$file ) ){
            \File::delete($filename);
        }
        $query->delete();
        return response()->json(['message'=>'Delete Success'],200);
    }
    public function findTypeEvent($id){
        $query = EventTypeCate::where(['category_slug'=>$id,'status'=>1])->get(['id','slug','name']);
        return response()->json([
            'message' => 'success',
            'data' => $query
        ], 200);
    }
}
