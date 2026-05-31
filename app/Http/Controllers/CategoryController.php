<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Rooms;
use Yajra\DataTables\DataTables;

class CategoryController extends Controller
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
            $data = Category::latest()->orderBy('category_id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('status', function($row){
                    if($row->status == 'published'){
                        $status = '<span class="badge badge-success">Published</span>';
                    }else{
                        $status = '<span class="badge badge-danger">Pending</span>';
                    }
                    return $status;
                })
                ->addColumn('action', function($row){
                    $btn = '<a href="category/'.$row->category_id.'/edit" class="btn btn-success btn-sm">Edit</a> <a href="javascript:void(0)" class="delete-category btn btn-danger btn-sm" data-id="'.$row->category_id.'">Delete</a>';
                   return $btn;
               })
               ->rawColumns(['status','action'])
               ->make(true);
        }
        return view('admin.category.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin.category.create');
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
            'category_name'=>'required|unique:categories,name',
            'category_status'=>'required'
        ]);

        $category = new Category();
        $category->name = $request->input('category_name');
        $category->status = $request->get('category_status');
        $result = $category->save();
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
        $category = Category::where(['category_id'=>$id])->first();
        return view('admin.category.edit',['category'=>$category]);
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
            'category_name'=>'required|unique:categories,name,'.$id.',category_id',
            'category_status'=>'required'
        ]);

        $category = Category::where(['category_id'=>$id])->update([
            "name"=>$request->input('category_name'),
            "status"=>$request->get('category_status')
        ]);
        return $category;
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
        $rooms = Rooms::where('room_category','=',$id)->first();
        if($rooms === null){
            $destroy = Category::where('category_id',$id)->delete();
            return $destroy;
        }else{
            return response()->json("You won't delete this.");
        }
    }
}
