<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;



class BadWord extends Model
{
    protected $fillable = ['word'];

   // In the BadWord model
public function comments()
{
    return $this->belongsToMany(Comment::class);
}

}

