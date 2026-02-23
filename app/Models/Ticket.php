<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'tickets';
    
    protected $fillable = [
        'full_name', 
        'phone', 
        'price', 
        'is_paid'
    ];

    protected $casts = [
        'is_paid' => 'boolean',
        'price' => 'integer'
    ];
}