<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checkout extends Model
{
    use HasFactory;

    // Add 'user_id' and any other fields you want to be mass assignable
    protected $fillable = ['user_id', 'total_amount', 'payment_type'];
    public function events()
    {
        return $this->belongsToMany(Event::class, 'checkout_event');
    }
}
  
