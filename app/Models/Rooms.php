<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rooms extends Model
{
    use HasFactory;

    protected $table = 'rooms';

    protected $fillable = [
        'name',
        'description',
        'price',
        'room_quantity',
        'bed_quantity',
        'max_adults',
        'max_children',
        'room_facilities',
        'room_img',
        'room_status',
        'room_category',
    ];
}
