<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        DB::table('admin')->insert([
            'admin_name' => 'Site Admin',
            'admin_email' => 'admin@example.com',
            'username' => 'admin',
            'password' => Hash::make('123456')
        ]);

        DB::table('general_settings')->insert([
            'site_logo' => 'logo.png',
            'site_name' => 'Hotel Booking',
            'site_title' => 'Hotel Booking System',
            'seo_title' => 'Hotel Booking System',
            'seo_desc' => 'Hotel Booking System',
            'about_us' => 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident',
            'cancellation' => 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident',
            'footer_desc' => 'At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi sint occaecati cupiditate non provident',
            'phone' => '8956230412',
            'email' => 'site@email.com',
            'address' => 'New York, US',
            'cur_format' => '$',
            'theme_color' => '#45ab27',
            'tax' => '18',
        ]);

        DB::table('social_links')->insert(
            [
            'name' => 'facebook',
            'link' => 'https://www.facebook.com',
            'status' => '1',
        ]);
        DB::table('social_links')->insert(
            [
            'name' => 'instagram',
            'link' => 'https://www.instagram.com',
            'status' => '1',
        ]);
        DB::table('social_links')->insert(
            [
            'name' => 'twitter',
            'link' => 'https://www.twitter.com',
            'status' => '1',
        ]);
        
        DB::table('banner')->insert(
            [
            'title' => 'Lorem ipsum dolor sit amet',
            'subtitle' => 'Lorem ipsum dolor sit amet',
            'banner_img' => 'adam-winger-VGs8z60yT2c-unsplash.jpg',
            'status' => 'published',
        ]);
        DB::table('banner')->insert(
            [
            'title' => 'Lorem ipsum dolor sit amet',
            'subtitle' => 'Lorem ipsum dolor sit amet',
            'banner_img' => 'michel-stockman-sMh8FU25ZkE-unsplash.jpg',
            'status' => 'published',
        ]);
        
    }
}
