<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Panier extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'event_id', 'nb_tickets', 'total_price','ticket_id'];

    // Define the relationship to the Event
    public function event()
    {
        return $this->belongsTo(Event::class , 'event_id');
    }

    // Define the relationship to the User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function ticket()
{
    return $this->belongsTo(Ticket::class);
}

}
