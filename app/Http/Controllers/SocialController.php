<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SocialController extends Controller
{
    //
    public function social_links(Request $request){
        
            $social = DB::table('social_links')->get();
            return view('admin.social-links.social',['data'=>$social]);
    }

    public function change_SocialStatus(Request $request){
        $social = DB::table('social_links')->where('id',$request->id)
        ->update([
            'link'=>$request->url,
            'status'=>$request->status,
        ]);
        return $social;
    }

    public function update_sociallinks(Request $request,$id){
        $social = DB::table('social_links')->where(['id'=>$id])->first();
        $output = '<div class="form-group">
        <label for="">Url</label>
        <input type="url" name="url" id="url" class="form-control" value="'.$social->link.'">
        <input type="hidden" name="social_id" id="social_id" value="'.$social->id.'">';
        return $output;
    }

    public function update_sociallinks_form(Request $request,$id){
        $request->validate([
            'url'=>'required',
        ]);

        $social = DB::table('social_links')->where(['id'=>$id])->update([
            'link'=>$request->input('url'),
        ]);
        return $social;
    }
}
