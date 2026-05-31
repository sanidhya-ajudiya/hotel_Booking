<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        if(file_exists(storage_path('installed'))){
            $siteInfo = null;
            if (Schema::hasTable('general_settings')) {
                $siteInfo = DB::table('general_settings')->first();
            }
            
            // Provide default values if no settings exist in database
            if (!$siteInfo) {
                $siteInfo = (object)[
                    'site_name' => 'Hotel Booking',
                    'site_logo' => '',
                    'site_title' => 'Hotel Booking System',
                    'theme_color' => '#45ab27',
                    'footer_desc' => 'Welcome to our hotel booking system',
                    'phone' => '',
                    'email' => '',
                    'address' => '',
                ];
            }

            view()->share(['siteInfo'=> $siteInfo]);
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
