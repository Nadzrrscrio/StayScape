<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_name',
        'room_number',
        'room_type',
        'price',
        'additional_services',
        'check_in',
        'check_out',
        'file_path'
    ];
}
