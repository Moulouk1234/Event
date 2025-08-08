<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use App\Models\Speaker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Event; // Make sure you have the Event model

use App\Models\Panier;
class SpeakerController extends Controller
{
    public function updateSpeaker(Request $request, $id)
{
    // Validate the incoming request
    $request->validate([
        'name' => 'required|string',
        'description' => 'required|string',
        'job_profile' => 'required|string',
        'facebook' => 'nullable|url',
        'twitter' => 'nullable|url',
        'instagram' => 'nullable|url',
        'linkedin' => 'nullable|url',
       
    ]);

    // Find the speaker by ID
    $speaker = Speaker::findOrFail($id);
    $speaker->update([
        'name' => $request->name,
        'description' => $request->description,
        'job_profile' => $request->job_profile,
        'facebook' => $request->facebook,
        'twitter' => $request->twitter,
        'instagram' => $request->instagram,
        'linkedin' => $request->linkedin,
    ]);

   
        DB::table('event_speaker')
      ->where('event_id', $request->event_id)
      ->where('speaker_id', $request->id)
      ->update([
        'start_time' => (string)$request->start_time,
        'end_time' => (string)$request->end_time,
    ]);
    

    
    return redirect()->back()->with('success', 'Speaker updated successfully');
}

    
    public function destroySpeaker($id)
    {
        $speaker = Speaker::findOrFail($id);
        $speaker->delete();

        return redirect()->back()->with('success', 'Speaker deleted successfully.');
    }
    public function show($id)
    {
        // Find the speaker by ID
        $speaker = Speaker::findOrFail($id);

        // Return the view with speaker data
        return view('users.events.single-speaker', compact('speaker'));
    }
    public function showSpeakers($idevent)
    {
        // Get all speakers associated with the specific event ID
        $speakers = Speaker::whereHas('events', function ($query) use ($idevent) {
            $query->where('event_id', $idevent);  
        })->with('events')->get();  // Eager load events data
    
        // Pass the filtered speakers to the view
        return view('admin.speakers', compact('speakers'));
    }
    
        public function getAvailableTickets($id)
    {
        $event = Event::with('tickets')->findOrFail($id);

        // Total des places disponibles
        $totalTickets = $event->tickets->sum('nb_places');

        // Total des tickets vendus
        $soldTickets = Panier::where('event_id', $id)->sum('nb_tickets');

        // Calcul des tickets disponibles
        $availableTickets = $totalTickets - $soldTickets;

        return response()->json(['availableTickets' => $availableTickets]);
    }
    public function destroy($id)
{
    $speaker = Speaker::findOrFail($id);
    $speaker->delete();

    return redirect()->back()->with('success', 'Speaker deleted successfully!');
}
public function index()
    {
        $speakers = Speaker::all();
        return view('admin.listspeakers', compact('speakers'));
    }

  
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'photo' => 'required|image',
            'description' => 'required',
            'job_profile' => 'required',
            'event_id' => 'required|integer|exists:events,id',

        ]);

        $photoPath = $request->file('photo')->store('speakers','public');

        $speaker = Speaker::create([
            'name' => $request->name,
            'photo' => $photoPath,
            'description' => $request->description,
            'job_profile' => $request->job_profile,
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'instagram' => $request->instagram,
            
            'linkedin' => $request->linkedin,
        ]);
        $event = Event::findOrFail($request->event_id);
        $event->speakers()->attach($speaker->id, [
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);
        return redirect()->back()->with('success', 'Speaker added successfully!');
    }

    

    public function update(Request $request, Speaker $speaker)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'job_profile' => 'required',
        ]);
    
        // If a new photo is uploaded
        if ($request->hasFile('photo')) {
            // Store the new photo and get the path
            $photoPath = $request->file('photo')->store('speakers', 'public');
            $speaker->photo = $photoPath; // Update the photo attribute
        }
    
        // Update other fields (including photo if it was updated)
        $speaker->update([
            'name' => $request->name,
            'description' => $request->description,
            'job_profile' => $request->job_profile,
            'facebook' => $request->facebook,
            'twitter' => $request->twitter,
            'instagram' => $request->instagram,
            'linkedin' => $request->linkedin,
            // Only include the photo field if it has been updated
            'photo' => $speaker->photo, 
        ]);
    
        // Redirect with success message
        return redirect()->back()->with('success', 'Speaker updated successfully!');
    }
    
    
    
    

 
  

}
?>