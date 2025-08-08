<?php

namespace App\Http\Controllers;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\BadWord;

class CommentController extends Controller
{
    public function showEventComments($eventId)
    {
        $comments = Comment::where('event_id', $eventId)
            ->with('user')
            ->latest()
            ->get();
    
        return view('admin.comments', compact('comments', 'eventId'));
    }
    public function destroy($id)
{
    $comment = Comment::findOrFail($id);
    $comment->delete();

    return back()->with('success', 'Comment deleted successfully!');
}

    public function store(Request $request, $eventId)
{
    $badWords = BadWord::all();
    $commentContent = $request->input('body');

    foreach ($badWords as $badWord) {
        if (strpos($commentContent, $badWord->word) !== false) {
            return redirect()->back()->with('alert', 'Your comment contains inappropriate language and was not posted.');
        }
    }

    Comment::create([
        'user_id' => auth()->id(),
        'body' => $commentContent,
        'event_id' => $eventId,
    ]);


$user = Auth::user(); 
Mail::raw('You have successfully added a Comment!', function ($message) use ($user) {
    $message->to($user->email)  
            ->subject('Comment Added Successfully'); 
});
    return redirect()->back();
}

    
  
    
    public function index($event_id)
    {
        $comments = Comment::where('event_id', $event_id)
            ->whereNull('parent_id')
            ->with('replies.user', 'user')
            ->get();
    
        return view('comments.index', compact('comments', 'event_id'));
    }
    
}
