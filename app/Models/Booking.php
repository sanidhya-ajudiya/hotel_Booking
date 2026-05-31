<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'booking';

    protected $fillable = [
        'user_name',
        'user_email',
        'user_phone',
        'user_city',
        'user_state',
        'user_country',
        'user_address',
        'user_message',
        'check_in',
        'check_out',
        'guests',
        'room_name',
        'payment_status',
    ];
}
