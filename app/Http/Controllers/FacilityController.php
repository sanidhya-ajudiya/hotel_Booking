<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facility;
use Yajra\DataTables\DataTables;

class FacilityController extends Controller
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
            $data = Facility::latest()->orderBy('id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('image', function($row){
                    if($row->img != ''){
                        $img = '<img src="'.asset("facilities/".$row->img).'" width="70px">';
                    }else{
                        $img = '<img src="'.asset("facilities/default.png").'" width="70px">';
                    }
                    return $img;
                })
                ->editColumn('status', function($row) {
                    if($row->status == 'published'){
                        $status = '<span class="badge badge-success">Published</span>';
                    }else{
                        $status = '<span class="badge badge-danger">Pending</span>';
                    }
                    return $status;
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="facilities/'.$row->id.'/edit" class="btn btn-success btn-sm">Edit</a> <a href="javascript:void(0)" class="delete-facility btn btn-danger btn-sm" data-id="'.$row->id.'">Delete</a>';
                    return $btn;
                })
                ->rawColumns(['image','status','action'])
                ->make(true);
        }
        return view('admin.facilities.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin.facilities.create');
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
            'facility_name'=>'required|unique:facilities,name',
            'facility_status'=>'required',
            'img'=>'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if($request->img){
            $image = $request->img->getClientOriginalName();
            $request->img->move(public_path('facilities'),$image);
        }

        $facility = new Facility();
        if($request->img){
            $facility->img = $image;
        }
        $facility->name = $request->input('facility_name');
        $facility->status = $request->get('facility_status');
        $result = $facility->save();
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
        $facility = Facility::where(['id'=>$id])->first();
        return view('admin.facilities.edit',['facility'=>$facility]);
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
            'facility_name'=>'required|unique:facilities,name,'.$id.',id',
            'facility_status'=>'required',
        ]);

        // update facility image
        if($request->img != ''){
            $path = public_path().'/facilities/';
            //code for remove old file
            if($request->old_img != '' && $request->old_img != null){
                $file_old = $path.$request->old_img;
                if(file_exists($file_old)){
                    unlink($file_old);
                }
            }
            //upload new file
            $file = $request->img;
            $image = $request->img->getClientOriginalName();
            $file->move($path, $image);
        }else{
            $image = $request->old_img;
        }

        $facility = Facility::where(['id'=>$id])->update([
            'img'=>$image,
            'name'=>$request->input('facility_name'),
            'status'=>$request->input('facility_status'),    
        ]);
        return $facility;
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
        $destroy = Facility::where('id',$id)->delete();
        return $destroy;
    }
}
