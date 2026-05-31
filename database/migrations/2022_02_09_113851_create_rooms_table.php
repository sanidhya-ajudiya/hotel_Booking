<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name',20);
            $table->text('description');
            $table->string('price');
            $table->integer('bed_quantity');
            $table->integer('max_adults');
            $table->integer('max_children');
            $table->string('room_facilities')->nullable();
            $table->string('room_img');
            $table->string('room_status');
            $table->string('room_category');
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
        Schema::dropIfExists('rooms');
    }
}
