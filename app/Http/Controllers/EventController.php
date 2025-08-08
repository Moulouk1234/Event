<?php

namespace App\Http\Controllers;
use App\Models\Category; // Assurez-vous que cela pointe vers le bon chemin
use App\Models\Comment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Event; // Make sure you have the Event model
use App\Models\Ticket; // Make sure you have the Event model
use App\Models\Speaker; // Make sure you have the Event model
use Carbon\Carbon;
use App\Models\Like; // Make sure you have the Event model

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with('user')->get(); 
        

        return view('admin.validation_events', compact('events'));
    }
  
    public function speakers($eventId)
{
    // Retrieve the event by ID
    $event = Event::with('speakers')->findOrFail($eventId);

    // Pass the event and its speakers to the view
    return view('admin.speakers', compact('event'));
}
    public function indexusers()
    {
        
        $events = Event::where('verified', 1)->get();
        $categories = Category::withCount('events')->orderBy('events_count', 'desc')->distinct()->get();

        return view('users.events.news', compact('events','categories'));
    }
    
    // Approve an event
    public function approve($id)
    {
        $event = Event::findOrFail($id);
        $event->verified = true;
        $event->save();
        $user = User::find($event->user_id);

        // Send an email notification to the user
        Mail::raw("Your event titled '{$event->title}' has been approved successfully.", function ($message) use ($user) {
            $message->to($user->email)  // Send to the authenticated user's email
                    ->subject('Event Approved');
        });
        return redirect()->route('settingsevents')->with('success', 'Event approved successfully.');
    }

    // Delete an event
    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();
        $user = User::find($event->user_id);

        // Delete the event
        $event->delete();
    
        // Send an email notification to the user
        Mail::raw("The event titled '{$event->title}' has been deleted.", function ($message) use ($user) {
            $message->to($user->email)  // Send to the authenticated user's email
                    ->subject('Event Deleted');
        });
        return redirect()->route('settingsevents')->with('success', 'Event deleted successfully.');
    }

    public function destroyevent($id)
{
    $event = Event::findOrFail($id);
    $event->delete();
    $events = Event::where('verified', 1)->get();
    $categories = Category::withCount('events')->orderBy('events_count', 'desc')->distinct()->get();

    return view('users.events.news', compact('events','categories'));

}

    public function create()
    {
        $categories = Category::all(); 
        return view('users.events.addevent', compact('categories'));
    }
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'title' => 'required|string|max:255',
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
            'description' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'location' => 'required|string',
            'ticket_types' => 'required|integer|min:1',
            'speakers' => 'required|array',
            'start_times' => 'required|array',
            'end_times' => 'required|array',
            'photos' => 'array',
            'descriptions'=> 'array',
            'job_profiles' => 'array',
            'facebook_profiles' => 'array',
            'twitter_profiles' => 'array',
            'instagram_profiles' => 'array',
            'linkedin_profiles' => 'array',
        ]);
    
        DB::beginTransaction(); // Start transaction
    
        try {
            // Handle file upload for event image
            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->image->extension();
                $request->image->move(public_path('images/events'), $imageName);
            }
    
            // Create a new event
            $event = new Event();
            $event->title = $request->input('title');
            $event->description = $request->input('description');
            $event->date = $request->input('date');
            $event->timeevent = $request->input('time');
            $event->location = strtoupper($request->input('location'));
            $event->image = 'events/' . $imageName;
            $event->user_id = Auth::id();
            $event->save();
    
            $event->categories()->attach($request->input('categories'));
    
            for ($i = 0; $i < $request->ticket_types; $i++) {
                $type = $request->input("ticket_type_{$i}");
                if (!$type) {
                    throw new \Exception("Ticket type at index {$i} is missing.");
                }
    
                Ticket::create([
                    'event_id' => $event->id,
                    'type' => $type,
                    'price' => $request->input("ticket_price_{$i}"),
                    'nb_places' => $request->input("ticket_places_{$i}"),
                ]);
            }
    
            $speakers = $request->input('speakers');
            $startTimes = $request->input('start_times');
            $endTimes = $request->input('end_times');
            $photos = $request->file('photos');
            $jobProfiles = $request->input('job_profiles');
            $descriptions = $request->input('descriptions');

            $facebookProfiles = $request->input('facebook_profiles');
            $twitterProfiles = $request->input('twitter_profiles');
            $instagramProfiles = $request->input('instagram_profiles');
            $linkedinProfiles = $request->input('linkedin_profiles');
    
            for ($i = 0; $i < count($speakers); $i++) {
                $speakerName = $speakers[$i];
    
             
                $speaker = Speaker::firstOrCreate(['name' => $speakerName]);
    
                // Handle file upload for speaker photo if provided
                if (!empty($photos[$i]) && $photos[$i]->isValid()) {
                    $photoPath = $photos[$i]->store('speakers', 'public'); // Store the photo in the 'speakers' directory
                    $speaker->photo = $photoPath; // Save the path in the database
                }
                
                $speaker->description = $descriptions[$i] ?? $speaker->description;
                $speaker->job_profile = $jobProfiles[$i] ?? $speaker->job_profile;
                $speaker->facebook = $facebookProfiles[$i] ?? $speaker->facebook;
                $speaker->twitter = $twitterProfiles[$i] ?? $speaker->twitter;
                $speaker->instagram = $instagramProfiles[$i] ?? $speaker->instagram;
                $speaker->linkedin = $linkedinProfiles[$i] ?? $speaker->linkedin;
    
                // Ensure the speaker is not already speaking at the same time for this event
                $existingSpeakers = DB::table('event_speaker')
                    ->where('speaker_id', $speaker->id)
                    ->where(function ($query) use ($startTimes, $endTimes, $i) {
                        $query->whereBetween('start_time', [$startTimes[$i], $endTimes[$i]])
                              ->orWhereBetween('end_time', [$startTimes[$i], $endTimes[$i]]);
                    })->exists();
    
                if (!$existingSpeakers) {
                    $speaker->save();
    
                    DB::table('event_speaker')->insert([
                        'event_id' => $event->id,
                        'speaker_id' => $speaker->id,
                        'start_time' => $startTimes[$i],
                        'end_time' => $endTimes[$i],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
    
            DB::commit(); 
    
            return redirect()->route('index')->with('success', 'Event created successfully!');
        } catch (\Exception $e) {
            DB::rollBack(); 
    
            return redirect()->back()->withErrors(['error' => 'An error occurred while creating the event: ' . $e->getMessage()]);
        }
    }
    
    

    public function approved()
    {
        $approvedEvents = Event::where('verified', 1)->get(); // Fetch approved events
        return view('admin.approved', compact('approvedEvents'));
    }

    public function notApproved()
    {
        $notApprovedEvents = Event::where('verified', 0)->get(); // Fetch not approved events
        return view('admin.notapproved', compact('notApprovedEvents'));
    }

    public function show($id)
{
    // Fetch the event along with its categories, speakers, and comments
    $event = Event::with(['categories', 'speakers', 'comments'])->findOrFail($id);
    
    // Récupérer toutes les catégories avec le nombre d'événements
    $categories = Category::withCount('events')->orderBy('events_count', 'desc')->distinct()->get();
    
    // Récupérer les 5 derniers événements
    $latestEvents = Event::orderBy('created_at', 'desc')->limit(5)->get();
    
    // Pass the event along with its comments, categories, and latest events to the view
    return view('users.events.news-single', compact('event', 'categories', 'latestEvents'));
}

    
  
    public function edit($id)
    {
        $event = Event::with('categories','tickets','speakers')->findOrFail($id);
        $categories = Category::all();
        $tickets = $event->tickets;
        $speakers = $event->speakers;
        return view('users.events.update_event', compact('event', 'categories','tickets','speakers'));
    }
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);
    
        // Validate the request data
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'date' => 'required|date',
            'timeevent' => 'required',
            'location' => 'required|string|max:255',
          
        ]);
    
        // Handle file upload for event image
        if ($request->hasFile('image')) {
            // Handle the image upload
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $event->image = $imageName; // Save the new image name
        }
    
        // Update event fields
        $event->title = $request->title;
        $event->description = $request->description;
        $event->date = $request->date;
        $event->timeevent = $request->timeevent;
        $event->location = strtoupper($request->location); // Ensure uppercase
        
    
      
       
    
        
        $event->save();

        return redirect()->back()->with('success', 'Event updated successfully.');
    }
    

    
    public function mynews()
{
    // Get the authenticated user
    $user = Auth::user();

    // Retrieve only the events created by the authenticated user
    $events = Event::where('user_id', $user->id)->get();

    // Get categories with event count
    $categories = Category::withCount('events')->orderBy('events_count', 'desc')->distinct()->get();

    // Pass the filtered events and categories to the view
    return view('users.events.mynews', compact('events', 'categories'));
}

public function approvedEvents()
    {
        // Fetch events that are verified (approved) and belong to the current user
        $events = Event::where('verified', true)
                        ->where('user_id', Auth::id())  // Filter by current user
                        ->get();

                        $categories = Category::withCount('events')->orderBy('events_count', 'desc')->distinct()->get();

        return view('users.events.approved', compact('events', 'categories'));
    }

    public function notApprovedEvents()
    {
        $events = Event::where('verified', false)
                        ->where('user_id', Auth::id())  // Filter by current user
                        ->get();

                        $categories = Category::withCount('events')->orderBy('events_count', 'desc')->distinct()->get();

                    
        return view('users.events.not-approved', compact('events', 'categories'));
    }

    public function upcomingEvents()
    {
        // Get today's date
        $today = Carbon::today();

       
$events = Event::where('verified', 1) // Filter for verified events
            ->whereDate('date', '>=', $today) // Filter for events with date >= today
            ->orderBy('date', 'asc') // Order by date in ascending order
            ->take(7) // Limit the results to 7 events
            ->get();


        // Return the view with events data
        return view('users.schedule', compact('events'));
    }

    public function upcomingEventsAdmin()
    {
        // Get today's date
        $today = Carbon::today();

        // Fetch the next 7 events starting from today
        $events = Event::whereDate('date', '>=', $today)
            ->orderBy('date', 'asc')
         ->take(7)
            ->get();

        // Return the view with events data
        return view('admin.upcommingevents', compact('events'));
    }


    public function likedevents()
{
    $likedEventIds = Like::where('user_id', Auth::id())->pluck('event_id');

    $events = Event::whereIn('id', $likedEventIds)->get();

    $categories = Category::withCount('events')->orderBy('events_count', 'desc')->distinct()->get();

    return view('users.events.LikedEvents', compact('events', 'categories'));
}

public function commentevents()
{
    $commentEventIds = Comment::where('user_id', Auth::id())->pluck('event_id');

    $events = Event::whereIn('id', $commentEventIds )->get();

    $categories = Category::withCount('events')->orderBy('events_count', 'desc')->distinct()->get();

    return view('users.events.Commentevent', compact('events', 'categories'));
}
public function likedcomment()
{
    $events = Event::with('user','comments','likes')->get(); 
    

    return view('admin.LikedComments', compact('events'));
}
}
