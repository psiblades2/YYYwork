<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';
    
    protected $fillable = [
        'full_name', 
        'phone', 
        'hours', 
        'with_skates', 
        'skate_id', 
        'total_price', 
        'is_paid'
    ];

    protected $casts = [
        'with_skates' => 'boolean',
        'is_paid' => 'boolean',
        'hours' => 'integer',
        'total_price' => 'integer'
    ];

    public function skate()
    {
        return $this->belongsTo(Skate::class);
    }
}