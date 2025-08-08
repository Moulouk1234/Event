<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Update ticket details
    public function updateTicket(Request $request, $id)
    {
        \Log::info('Ticket Update Request Data:', $request->all());

        $request->validate([
            'type' => 'required|string',
            'price' => 'required|numeric',
            'nb_places' => 'required|integer',
        ]);
    
        $ticket = Ticket::find($id);
        $ticket->update([
            'type' => $request->type,
            'price' => $request->price,
            'nb_places' => $request->nb_places,
        ]);
    
        return redirect()->back()->with('success', 'Ticket updated successfully');
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'type' => 'required|string',
            'price' => 'required|numeric',
            'nb_places' => 'required|integer',
            'event_id' => 'required|integer|exists:events,id',
        ]);
    
        Ticket::create($validatedData);
    
        return redirect()->back()->with('success', 'Ticket added successfully!');
    }
    
    
    public function destroyticket($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();

        return redirect()->back()->with('success', 'Type of Ticket deleted successfully.');
    }

    public function showEventPricing($eventId)
    {
        // Fetch tickets related to the event, ordered by price in descending order
        $tickets = Ticket::where('event_id', $eventId)
                         ->orderByDesc('price')
                         ->get();

        // Pass the tickets to the view
        return view('users.tickets.pricing', compact('tickets'));
    }


}
?>