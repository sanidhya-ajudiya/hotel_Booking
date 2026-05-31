<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGeneralSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('general_settings', function (Blueprint $table) {
            $table->id();
            $table->string('site_logo');
            $table->string('site_name');
            $table->string('site_title');
            $table->string('seo_title');
            $table->string('seo_desc');
            $table->text('about_us');
            $table->string('cancellation');
            $table->string('footer_desc');
            $table->string('phone');
            $table->string('email');
            $table->string('address');
            $table->string('cur_format');
            $table->string('theme_color');
            $table->integer('tax');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('general_settings');
    }
}
