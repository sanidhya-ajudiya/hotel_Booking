<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rooms;
use App\Models\Category;
use App\Models\Facility;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        //
        if($request->ajax()){
            $data = Rooms::latest()->orderBy('id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('image', function($row){
                    $data = explode(',',$row->room_img);
                    if($data != ''){
                        $img = '<img src="'.asset("rooms/".$data[0]).'" width="70px">';
                    }else{
                        $img = '<img src="'.asset("rooms/default.png").'" width="70px">';
                    }
                    return $img;
                })
                ->editColumn('status', function($row){
                    if($row->room_status == 'published'){
                        $status = '<span class="badge badge-success">Published</span>';
                    }else{
                        $status = '<span class="badge badge-danger">Pending</span>';
                    }
                    return $status;
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="rooms/'.$row->id.'/edit" class="btn btn-success btn-sm">Edit</a> 
                            <a href="javascript:void(0)" class="delete-room btn btn-danger btn-sm" data-id="'.$row->id.'">Delete</a>
                            <a href="rooms/'.$row->id.'/gallery" class="btn btn-primary btn-sm">Gallery</a>';
                    return $btn;
                })
                ->rawColumns(['image','status','action'])
                ->make(true);
        }
        return view('admin.rooms.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $category = Category::all();
        $facility = Facility::all();
        return view('admin.rooms.create',['category'=>$category,'facility'=>$facility]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'room_name'=>'required|unique:rooms,name',
            'room_description'=>'required',
            'room_price'=>'required',
            'number_of_beds'=>'required',
            'max_adults'=>'required',
            'max_children'=>'required',
            // 'room_facilities'=>'required',
            'img'=>'image|mimes:jpeg,png,jpg|max:3072',
            'room_status'=>'required',
            'room_category'=>'required',
        ]);

        if($request->img){
            $file = $request->img;
            $image = time() . '.' . $file->extension();
            $file->move(public_path('rooms'),$image);
        }

        $rooms = new Rooms();
        if($request->img){
            $rooms->room_img = $image;
        }
        $rooms->name = $request->input('room_name');
        $rooms->description = $request->input('room_description');
        $rooms->price = $request->input('room_price');
        $rooms->bed_quantity = $request->input('number_of_beds');
        $rooms->max_adults = $request->input('max_adults');
        $rooms->max_children = $request->input('max_children');
        if($request->room_facilities != ''){
            $rooms->room_facilities = implode(',',$request->input('room_facilities'));
        }
        $rooms->room_status = $request->input('room_status');
        $rooms->room_category = $request->input('room_category');
        $result = $rooms->save();
        return $result;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $room = Rooms::where(['id'=>$id])->first();
        $category = Category::all();
        $facility = Facility::all();
        return view('admin.rooms.edit',['room'=>$room,'category'=>$category,'facility'=>$facility]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
        $request->validate([
            'room_name'=>'required|unique:rooms,name,'.$id.',id',
            'room_price'=>'required',
            'number_of_rooms'=>'required',
            'number_of_beds'=>'required',
            'max_adults'=>'required',
            'max_children'=>'required',
            'room_facilities'=>'required',
            'room_status'=>'required',
            'room_category'=>'required',
        ]);

        //update room image
        if($request->img != ''){
            $path = public_path().'/rooms/';
            //code for remove old file
            if($request->old_img != '' && $request->old_img != null){
                $file_old = $path.$request->old_img;
                if(file_exists($file_old)){
                    unlink($file_old);
                }
            }
            //upload new file
            $file = $request->img;
            $image = time() . '.' . $file->extension();
            $file->move($path, $image);
        }else{
            $image = $request->old_img;
        }

        $room = Rooms::where(['id'=>$id])->update([
            'room_img'=>$image,
            'name'=>$request->input('room_name'),
            'description'=>$request->input('room_description'),
            'price'=>$request->input('room_price'),
            'room_quantity'=>$request->input('number_of_rooms'),
            'bed_quantity'=>$request->input('number_of_beds'),
            'max_adults'=>$request->input('max_adults'),
            'max_children'=>$request->input('max_children'),
            'room_facilities'=>implode(',',$request->input('room_facilities')),
            'room_status'=>$request->input('room_status'),
            'room_category'=>$request->input('room_category'),
        ]);
        return $room;

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
        $destroy = Rooms::where('id',$id)->delete();
        return $destroy;
    }

    public function gallery(Request $request,$id){   
      $data['id'] = $id;
      $data['room'] = Rooms::where(['id'=>$request->id])->pluck('room_img');
      $room = Rooms::where(['id'=>$request->id])->first();
        return view('admin.rooms.gallery',$data);
    }

    public function uploadFile(Request $request){
        $request->validate([
            'file'=>'image|mimes:jpeg,png,jpg|max:3072',
        ]);

        $images = '';

        if($request->file){
            $image = $request->file('file');
            $imageName = time() . '.' . $image->extension();
            $image->move(public_path('rooms'),$imageName);
            $images .= $imageName;
        }

        $room = Rooms::where(['id'=>$request->id])->first();
        $room->room_img = $room->room_img.','.$images;
        $room->save();
        return $room;
    }

    public function delete(Request $request){

        $filename = $request->get('id');
        $uploaded_image = Rooms::where('id', $filename)->pluck('room_img');

        $name = $request->get('name');
        $new_name = str_replace(','.$name,'',$uploaded_image[0]);
        
        $photos_path = public_path('rooms');
        $file_path = $photos_path . '/' . $name;
 
        if (file_exists($file_path)) {
            unlink($file_path);
        }
 
        $update = Rooms::where('id', $filename)->update([
            'room_img'=>$new_name,
        ]);
 
        return $update;
        
    }

}
