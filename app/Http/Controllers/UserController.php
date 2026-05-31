<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use App\Models\Category;
use App\Models\Rooms;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon; 
use Mail;
use Illuminate\Support\Str;

class UserController extends Controller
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
            $data = Users::latest()->orderBy('user_id','desc')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        return view('admin.users.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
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
    }


    public function forgot_password(){
        if(session()->has('user_id')){
            return redirect('/profile');
        }else{
            $category = Category::select(['categories.*'])->get();
            $settings = DB::table('general_settings')->get();
            $social = DB::table('social_links')->get();
            $rooms = Rooms::select(['rooms.*'])->get();
            return view('forgot-password',['category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$rooms]);
        }
    }


    // check email and send email 
    public function forgotPassword_submit(Request $request){
        // return $request->all();
        $request->validate([
            'email' => 'required|email|exists:users',
        ]);

        $user = Users::where('email',$request->email)->first();
        // return $user;
        if($user->status == '0'){
            return back()->with('message', 'Your Account is blocked by Site Administrator');
        }
        // return $user;
        $token = Str::random(40);
        $domain = URL::to('/');
        $url = $domain.'/reset-password?token='.$token;
        $settings = DB::table('general_settings')->get();

        $data['url'] = $url;
        $data['user_name'] = $user->name;
        $data['user_email'] = $request->email;
        $data['title'] = 'Password Reset';
        $data['body'] = 'Please click on below link to reset you password.';
        try{
            
            Mail::send('email.forgotPassword',['data'=>$data,'settings'=>$settings],function($message) use ($data){
                $message->to($data['user_email'])->subject($data['title']);
            });
            DB::table('password_resets')->insert([
                'email' => $request->email, 
                'token' => $token, 
                'created_at' => Carbon::now()
              ]);
              return back()->with('message', 'Please check your email to reset your password');

        }catch(Exception $e){
            return back()->with('message', $e->getMessage());
        }
    }

    // show reset password page
    public function resetPassword_show(Request $request) {
        $category = Category::select(['categories.*'])->get();
        $settings = DB::table('general_settings')->get();
        $social = DB::table('social_links')->get();
        $rooms = Rooms::select(['rooms.*'])->get();
        $token = $request->token;  
        if(!Session::has('user_id')){
            $email = DB::table('password_resets')
                ->where([
                'token' => $token
                ])
                ->first();
            if($email){
                return view('reset-password', ['token' => $token,'email'=>$email,'category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$rooms]);
            }else{
                return abort('404');
            }
        }else{
            return redirect('/');
        }
    }


    // update password
    public function submitResetPasswordForm(Request $request){
        if(!Session::has('user_id')){
            $request->validate([
                'email' => 'required|email|exists:users',
                'password' => 'required|confirmed',
                'password_confirmation' => 'required'
            ]);
    
            $updatePassword = DB::table('password_resets')
                                ->where([
                                'email' => $request->email, 
                                'token' => $request->token
                                ])
                                ->first();
    
            if(!$updatePassword){
                return back()->with('error', 'Invalid token!');
            }
    
            $user = Users::where('email', $request->email)
                        ->update(['password' => Hash::make($request->password)]);
    
            DB::table('password_resets')->where(['email'=> $request->email])->delete();
    
            return redirect('user_login')->with('message', 'Your password has been changed! Login with new password');
        }else{
            return abort('404');
        }
    }
}
