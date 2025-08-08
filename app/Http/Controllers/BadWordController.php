<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BadWord;
use Illuminate\Support\Facades\DB;
use App\Models\Comment;

class BadWordController extends Controller
{
    public function showAddForm()
    {
        $badWords = BadWord::all();

        return view('admin.add-bad-word', compact('badWords'));
    }

    public function addBadWord(Request $request)
    {
        $data = $request->validate([
            'word' => 'required|string|unique:bad_words',
        ]);

        BadWord::create($data);


        return redirect()->back();    }
    public function deleteBadWord($id)
    {
        $badWord = BadWord::find($id);

       
            DB::table('bad_words')->where('id', $id)->delete();
            $badWord->delete();

            return redirect()->back();        

    }
    public function detectBadWordsInComment(Request $request, $eventId)
    {
        $badWords = BadWord::all();
        $commentContent = $request->input('body');  // Get the comment content
    
        // Check if the comment contains any bad words
        foreach ($badWords as $badWord) {
            // Convert both the comment and bad word to uppercase for case-insensitive comparison
            if (stripos(strtoupper($commentContent), strtoupper($badWord->word)) !== false) {
                // If a bad word is found, delete the comment after 5 seconds
                $comment = Comment::create([
                    'user_id' => auth()->id(),
                    'body' => $commentContent,
                    'event_id' => $eventId,
                ]);
    
                // Use a delay (simulated with a job or setTimeout) to delete the comment
                // In a real-world application, you would likely use an event or job to delay this
                $this->deleteCommentAfterDelay($comment);
    
                // Return an alert to the user
                return back()->with('alert', 'Your comment contained inappropriate content and was removed.');
            }
        }
    
        // If no bad words are found, proceed normally
        Comment::create([
            'user_id' => auth()->id(),
            'body' => $commentContent,
            'event_id' => $eventId,
        ]);
    
        return redirect()->back();
    }
    
public function deleteCommentAfterDelay(Comment $comment)
{
    // Simulate a delay (5 seconds) before deleting the comment
    sleep(5);

    // Delete the comment
    $comment->delete();
}

}
