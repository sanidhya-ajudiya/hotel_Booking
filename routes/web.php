<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\TaxController;
use App\Http\Controllers\homeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\RulesController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });
Route::group(['middleware'=>'installed'],function(){

    Route::get('/',[homeController::class,'all_data']);
    Route::get('/contact',[homeController::class,'contact']);
    Route::post('/contact',[homeController::class,'contact_form']);
    Route::get('/about',[homeController::class,'about_us']);
    Route::get('/rooms/{id}',[homeController::class,'rooms']);
    Route::get('/all_rooms',[homeController::class,'all_rooms']);
    Route::get('/booking/{id}',[homeController::class,'booking']);
    Route::post('/booking/{id}',[homeController::class,'booking_form']);
    Route::get('/success/{id}',[homeController::class,'success']);
    Route::get('/signup',[homeController::class,'signup']);
    Route::post('/signup',[homeController::class,'signup_form']);
    Route::get('/user_login',[homeController::class,'login']);
    Route::post('/user_login',[homeController::class,'login_form']);
    Route::get('/logout',[homeController::class,'logout']);
    Route::get('/profile',[homeController::class,'profile']);
    Route::get('/updateprofile/{id}',[homeController::class,'updateprofile']);
    Route::post('/updateprofile/{id}',[homeController::class,'updateprofile_form']);
    Route::get('/bookings',[homeController::class,'bookings']);
    Route::get('/changepassword',[homeController::class,'changepassword']);
    Route::post('/changepassword',[homeController::class,'change_password']);
    Route::get('forgot-password',[UserController::class,'forgot_password']);
    Route::post('forgot-password',[UserController::class,'forgotPassword_submit']);
    Route::get('reset-password', [UserController::class, 'resetPassword_show']);
    Route::post('reset-password', [UserController::class, 'submitResetPasswordForm']);


    Route::post('/admin',[AdminController::class,'index']);
    Route::group(['middleware'=>['protectedPage']], function(){
        Route::get('/admin',[AdminController::class,'index']);
        Route::get('admin/dashboard',[AdminController::class,'dashboard']);
        Route::get('admin/logout',[AdminController::class,'logout']);
        Route::resource('admin/rooms',RoomController::class);
        Route::get('admin/rooms/{id}/gallery',[RoomController::class,'gallery']);
        Route::post('/uploadFile',[RoomController::class,'uploadFile'])->name('uploadFile');
        Route::get('/delete',[RoomController::class,'delete'])->name('delete');
        Route::resource('admin/category',CategoryController::class);
        Route::resource('admin/facilities',FacilityController::class);
        Route::resource('admin/taxes',TaxController::class);
        Route::resource('admin/contact',ContactController::class);
        Route::get('admin/contact/{id}/view',[ContactController::class,'Contactview']);
        Route::resource('admin/banner',BannerController::class);
        Route::get('admin/general-settings',[SettingsController::class,'general_setting']);
        Route::post('admin/general-settings',[SettingsController::class,'general_setting']);
        Route::get('admin/profile-settings',[SettingsController::class,'profile_setting']);
        Route::post('admin/profile-settings',[SettingsController::class,'profile_setting']);
        Route::post('admin/profile-settings/change-password',[SettingsController::class,'change_password']);
        Route::get('admin/social-links',[SocialController::class,'social_links']);
        Route::post('admin/social-links/changeStatus',[SocialController::class,'change_SocialStatus']);
        Route::get('admin/social-links/updatelinks/{id}',[SocialController::class,'update_sociallinks']);
        Route::post('admin/social-links/updatelinks/{id}',[SocialController::class,'update_sociallinks_form']);
        Route::resource('admin/hotel-rules',RulesController::class);
        Route::resource('admin/booking',BookingController::class);
        Route::get('admin/booking/{id}/view',[BookingController::class,'Bookingview']);
        Route::resource('admin/users',UserController::class);
    });
});