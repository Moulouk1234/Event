<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function like(Event $event)
    {
        if (Auth::check() && Auth::id() !== $event->user_id) {
            $existingLike = Like::where('user_id', Auth::id())->where('event_id', $event->id)->first();
    
            if ($existingLike) {
                // Unlike the event
                $existingLike->delete();
                $status = 'unliked';
            } else {
                // Like the event
                Like::create([
                    'user_id' => Auth::id(),
                    'event_id' => $event->id,
                ]);
                $status = 'liked';
            }
        }
    
        return redirect()->back();

    }
    
        
    

    public function unlike(Event $event)
    {
        if (Auth::id() !== $event->user_id) {
            Like::where('user_id', Auth::id())
                ->where('event_id', $event->id)
                ->delete();
        }

        return redirect()->back();
    }
    
}

