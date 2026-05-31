<?php

namespace App\Http\Controllers;

use Session;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Category;
use App\Models\Facility;
use App\Models\Contact;
use App\Models\Banner;
use App\Models\Rules;
use App\Models\Rooms;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Users;
use Razorpay\Api\Api;
use Exception;

class homeController extends Controller
{
    //
    public function all_data(Request $request){
        $category = Category::select(['categories.*'])->get();
        $facility = Facility::select(['facilities.*'])->get();
        $banner = Banner::select(['banner.*'])->get();
        $settings = DB::table('general_settings')->get();
        $social = DB::table('social_links')->get();
        $rooms = Rooms::select(['rooms.*'])->get();
        return view('/index',['category'=>$category,'facility'=>$facility,'banner'=>$banner,'settings'=>$settings,'social'=>$social,'room'=>$rooms]);
    }

    public function contact(){
        $category = Category::select(['categories.*'])->get();
        $settings = DB::table('general_settings')->get();
        $social = DB::table('social_links')->get();
        $rooms = Rooms::select(['rooms.*'])->get();
        return view('/contact',['category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$rooms]);
    }

    public function about_us(){
        $category = Category::select(['categories.*'])->get();
        $settings = DB::table('general_settings')->get();
        $social = DB::table('social_links')->get();
        $rules = Rules::select(['hotel_rules.*'])->get();
        $rooms = Rooms::select(['rooms.*'])->get();
        return view('/about',['category'=>$category,'settings'=>$settings,'social'=>$social,'rules'=>$rules,'room'=>$rooms]);
    }

    public function rooms(Request $request){
        $category = Category::select(['categories.*'])->get();
        $facility = Facility::select(['facilities.*'])->get();
        $settings = DB::table('general_settings')->get();
        $social = DB::table('social_links')->get();
        $room = Rooms::select(['rooms.*'])->get();
        $rooms = Rooms::select(['rooms.*','categories.name as category_name',\DB::raw("GROUP_CONCAT(facilities.name ORDER BY rooms.id) facility_name")])
        ->leftjoin('categories','rooms.room_category','=','categories.category_id')
        ->leftjoin('facilities',\DB::raw("FIND_IN_SET(facilities.id,rooms.room_facilities)"), ">",\DB::raw("'0'"))
        ->GroupBy('rooms.id')
        ->where(['rooms.id'=>$request->id])
        ->get();
        $rules = Rules::select(['hotel_rules.*'])->get();
        return view('/rooms',['category'=>$category,'facility'=>$facility,'settings'=>$settings,'social'=>$social,'rooms'=>$rooms,'rules'=>$rules,'room'=>$room]);
    }

    public function all_rooms(Request $request){
        Paginator::useBootstrap();
        $category = Category::select(['categories.*'])->get();
        $facility = Facility::select(['facilities.*'])->get();
        $settings = DB::table('general_settings')->get();
        $social = DB::table('social_links')->get();
        $room = Rooms::select(['rooms.*'])->get();

        $check_in = date('Y-m-d');
        $check_out = date('Y-m-d', strtotime('+1 day'));
        $guest = '1';
        if($request->input('check_in')){
            $check_in = $request->input('check_in');
            $check_out = $request->input('check_out');
            $guest = $request->input('guest');    
        }

        $bookings = Booking::select('room_id')
                            ->where('check_in',  '<=', $check_in)
                            ->where('check_out', '>=', $check_out)
                            ->pluck('room_id')->toArray();
        // return $bookings;
        $rooms = Rooms::select(['rooms.*','categories.name as category_name',\DB::raw("GROUP_CONCAT(facilities.name ORDER BY rooms.id) facility_name")])
        ->leftjoin('categories','rooms.room_category','=','categories.category_id')
        ->leftjoin('facilities',\DB::raw("FIND_IN_SET(facilities.id,rooms.room_facilities)"), ">",\DB::raw("'0'"))
        // ->whereNotIn('rooms.id',$bookings)
        ->GroupBy('rooms.id')
        ->paginate(10);
       
        $rules = Rules::select(['hotel_rules.*'])->get();
        return view('/all_rooms',['booking'=>$bookings,'category'=>$category,'facility'=>$facility,'settings'=>$settings,'social'=>$social,'rooms'=>$rooms,'rules'=>$rules,'room'=>$room]);
    }

    public function booking(Request $request,$id){
        $category = Category::select(['categories.*'])->get();
        $settings = DB::table('general_settings')->get();
        $social = DB::table('social_links')->get();
        $rooms = Rooms::select(['rooms.*'])->where(['rooms.id'=>$id])->get();
        $count = Rooms::all();
        $room = Rooms::select(['rooms.*'])->get();
        $users = Users::select(['users.*'])->where(['user_id'=>session()->get('user_id')])->get();
        return view('/booking',['category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$room,'count'=>$count,'rooms'=>$rooms,'users'=>$users]);
    }

    public function success($id){
        $category = Category::select(['categories.*'])->get();
        $settings = DB::table('general_settings')->get();
        $social = DB::table('social_links')->get();
        $rooms = Rooms::select(['rooms.*'])->where(['rooms.id'=>$id])->get();
        $count = Rooms::all();
        $booking_room = Booking::select(['booking.*','rooms.name as room_name','rooms.price as room_price'])
        ->leftjoin('rooms','booking.room_id','=','rooms.id')
        ->where(['booking.id'=>$id])->get();
        return view('/success',['category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$rooms,'count'=>$count,'booking_room'=>$booking_room]);
    }   

    public function contact_form(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'message'=>'required',
        ]);

        $message = new Contact();
        $message->name = $request->input('name');
        $message->email = $request->input('email');
        $message->message = $request->get('message');
        $message->save();
        return '1';
    }

    public function booking_form(Request $request,$id){
        $input = $request->all();
       // return $input;
    
        $api = new Api(env('RAZOR_KEY'),env('RAZOR_SECRET')); 
  
        $payment = $api->payment->fetch($input['razorpay_payment_id']);

        if(count($input)  && !empty($input['razorpay_payment_id'])) {
            try {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>$payment['amount'])); 
            } catch (Exception $e) {
                 return  $e->getMessage();
                // Session::put('error',$e->getMessage());
                // return redirect()->back();
            }
        }
         //return $input;
        $request->validate([
            'name'=>'required',
            'email'=>'required',
            'phone'=>'required',
            'city'=>'required',
            'state'=>'required',
            'country'=>'required',
            // 'address'=>'required',
        ]);
       // return $input;
        $booking = new Booking();
        $booking->user_name = $request->input('name');
        $booking->user_email = $request->input('email');
        $booking->user_phone = $request->input('phone');
        $booking->user_city = $request->input('city');
        $booking->user_state = $request->input('state');
        $booking->user_country = $request->input('country');
        if($request->input('address') != ''){
            $booking->user_address = $request->input('address');
        }
        if($request->input('requests') != ''){
            $booking->user_message = $request->input('requests');
        }
        $booking->room_id = $request->input('room_id');
        $booking->check_in = $request->input('check_in');
        $booking->check_out = $request->input('check_out');
        $booking->guests = $request->input('guest');
        $booking->payment_status = '1';
        $booking->total_amount = $request->input('total_price');
        $booking->save();
        
        $user = new Payment();
        $user->amount = $payment['amount'];
        $user->payment_id = $input['razorpay_payment_id'];
        $user->payment_done = '1';
        $user->booking_id = $booking->id;
        $user->save();

        return redirect('/success/'.$booking->id);
    }

    public function signup(){
        if(session()->has('user_name')){
            return redirect('/profile');
        }else{
            $category = Category::select(['categories.*'])->get();
            $settings = DB::table('general_settings')->get();
            $social = DB::table('social_links')->get();
            $rooms = Rooms::select(['rooms.*'])->get();
            return view('/signup',['category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$rooms]);
        }
    }

    public function signup_form(Request $request){
        $request->validate([
            'name'=>'required',
            'email'=>'required|unique:users,email',
            'phone'=>'required',
            'city'=>'required',
            'state'=>'required',
            'code'=>'required',
            'country'=>'required',
            'password'=>'required',
        ]);

        $user = new Users();
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->phone = $request->input('phone');
        $user->city = $request->input('city');
        $user->state = $request->input('state');
        $user->pin_code = $request->input('code');
        $user->country = $request->input('country');
        $user->password = Hash::make($request->input('password'));
        $u = $user->save();
        return $u;
    }

    public function login(){
        if(Session::has('user_name')){
            return redirect('/profile');
        }else{
            $category = Category::select(['categories.*'])->get();
            $settings = DB::table('general_settings')->get();
            $social = DB::table('social_links')->get();
            $rooms = Rooms::select(['rooms.*'])->get();
            return view('/user_login',['category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$rooms]);
        }
    }

    public function login_form(Request $request){
            if($request->input()){

                $request->validate([
                    'useremail'=>'required',
                    'password'=>'required',
                ]);
    
                $login = Users::where(['email'=>$request->useremail])->first();
    
                if(empty($login)){
                    return response()->json(['useremail'=>'Useremail Does not Exists']);
                }else{
                    if(Hash::check($request->password,$login->password)){
                        $request->session()->put('user','1');
                        $request->session()->put('user_name',$login->name);
                        $request->session()->put('user_id',$login->user_id);
                        return '1';
                    }else{
                        return response()->json(['password'=>'Useremail and Password does not matched']);
                    }
                }
    
            }else{
                return view('/user_login');
            }
    }

    public function logout(Request $request){
        session()->forget('user');
        session()->forget('user_name');
        session()->forget('user_id');
        return '1';
    }

    public function profile(){
        if(session()->has('user_name')){
            $category = Category::select(['categories.*'])->get();
            $settings = DB::table('general_settings')->get();
            $social = DB::table('social_links')->get();
            $rooms = Rooms::select(['rooms.*'])->get();
            $users = Users::where(['user_id'=>session()->get('user_id')])->get();
            // $user = Users::select(['user_id'=>$id])->get();
            return view('/profile',['category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$rooms,'users'=>$users]);     
        }else{
            return redirect('/user_login');
        }
    }

    public function bookings(Request $request){
        if(session()->has('user_name')){
            $category = Category::select(['categories.*'])->get();
            $settings = DB::table('general_settings')->get();
            $social = DB::table('social_links')->get();
            $rooms = Rooms::select(['rooms.*'])->get();
            $bookings = Booking::select(['booking.*','rooms.name as room_name'])
            ->leftjoin('rooms','booking.room_id','=','rooms.id')
            ->where(['booking.user_name'=>session()->get('user_name')])
            ->orderBy('booking.id','DESC')
            ->get();
            return view('/bookings',['category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$rooms,'bookings'=>$bookings]);
        }else{
            return redirect('/user_login');
        }
    }

    public function updateprofile($id){
        $user = Users::where(['user_id'=>$id])->first();
        return response()->json([
            'status'=>200,
            'user'=>$user,
        ]);
    }

    public function updateprofile_form(Request $request,$id){
        $request->validate([
            'name'=>'required',
            'phone'=>'required',
            'city'=>'required',
            'state'=>'required',
            'country'=>'required',
            'code'=>'required',
        ]);

        $user = Users::where(['user_id'=>$id])->update([
            'name'=>$request->input('name'),
            'phone'=>$request->input('phone'),
            'city'=>$request->input('city'),
            'state'=>$request->input('state'),
            'country'=>$request->input('country'),
            'pin_code'=>$request->input('code'),
        ]);
        return $user;
    }

    public function changepassword(){
        if(session()->has('user_name')){
            $category = Category::select(['categories.*'])->get();
            $settings = DB::table('general_settings')->get();
            $social = DB::table('social_links')->get();
            $rooms = Rooms::select(['rooms.*'])->get();
            return view('/changepassword',['category'=>$category,'settings'=>$settings,'social'=>$social,'room'=>$rooms]);
        }else{
            return redirect('/user_login');
        }
    }

    public function change_password(Request $request){
        if($request->input()){
            $request->validate([
                'password'=>'required',
                'new_pass'=>'required',
                're_pass'=>'required',
            ]);

            $select = Users::select(['users.*'])->pluck('password');

            if(Hash::check($request->password,$select[0])){
                $update = Users::where('user_id',session()->get('user_id'))->update([
                    'password'=>Hash::make($request->new_pass)
                ]);
                return '1';
            }else{
                return response()->json(['password'=>'Please Enter Correct Old Password']);
            }
        }
    }

    

}
