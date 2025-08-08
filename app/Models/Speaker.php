<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Speaker extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'photo', 'description','job_profile', 'facebook', 'twitter', 'instagram', 'linkedin'];

    public function events()
    {
        return $this->belongsToMany(Event::class)->withPivot('start_time', 'end_time');
    }
    
}
