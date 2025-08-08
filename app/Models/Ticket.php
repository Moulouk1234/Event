<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['type', 'price', 'nb_places', 'event_id'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
    public function panier()
{
    return $this->hasMany(Panier::class);
}
}
