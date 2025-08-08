<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class Event extends Model
{
    
    protected $fillable = ['title', 'description','ticket_types', 'date', 'location', 'image','verified','ticket_types'];

   
protected $casts = [
    'date' => 'datetime',
]; 
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_event');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
    public function tickets()
{
    return $this->hasMany(Ticket::class);
}

public function speakers()
{
    return $this->belongsToMany(Speaker::class)->withPivot('start_time', 'end_time');
}

public function checkouts()
{
    return $this->belongsToMany(Checkout::class, 'checkout_event');
}

public function likes()
{
    return $this->hasMany(Like::class);
}

public function isLikedBy($user)
{
    return $this->likes()->where('user_id', $user->id)->exists();
}


}
