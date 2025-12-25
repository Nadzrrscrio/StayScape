<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Booking extends Model
{
    use SoftDeletes, HasUuids;

    protected $fillable = [
        'user_id',
        'room_id',
        'customer_name',
        'check_in',
        'check_out',
        'total_price',
        'additional_services',
        'payment_proof',
        'status'
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'total_price' => 'integer',
    ];

    public function uniqueIds()
    {
        return ['uuid'];
    }

    public function getRouteKeyName()
    {
        return 'uuid'; // Harus string, bukan array
    }

    // Relasi ke Room (Kamar apa yang dipesan?)
    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Relasi ke User (Siapa pemilik akun yang memesan?)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
