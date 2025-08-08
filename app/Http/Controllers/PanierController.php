<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Checkout;

use Illuminate\Support\Facades\DB;

use App\Models\Panier;
use App\Models\Ticket;

use Illuminate\Support\Facades\Auth;

class PanierController extends Controller
{
    // Method to add ticket to the cart
    public function addToCart(Request $request, $ticketId)
    {
        // Récupérer le ticket par son ID
        $ticket = Ticket::find($ticketId);
    
      
    
        // Récupérer la quantité demandée
        $quantity = $request->input('quantity');
    
        // Vérifier le nombre de places restantes
        $remainingPlaces = $ticket->nb_places - $ticket->panier()->sum('nb_tickets');
        
        // Vérifier si la quantité demandée dépasse les places disponibles
        if ($quantity > $remainingPlaces) {
            return redirect()->back()->with('error', 'Not enough tickets available.');
        }
    
        // Vérifier si l'utilisateur a déjà un panier pour ce ticket
        $panier = Panier::where('user_id', Auth::id())
                        ->where('event_id', $ticket->event_id)
                        ->where('ticket_id', $ticket->id)
                        ->first();
    
        // Si le panier n'existe pas, créer un nouveau panier
        if (!$panier) {
            $panier = Panier::create([
                'user_id' => Auth::id(),
                'event_id' => $ticket->event_id,
                'ticket_id' => $ticket->id,
                'nb_tickets' => $quantity,
                'total_price' => $ticket->price * $quantity,
            ]);
        } else {
            // Si le panier existe, mettre à jour la quantité et le prix total
            $panier->increment('nb_tickets', $quantity);
            $panier->increment('total_price', $ticket->price * $quantity);
            $panier->save();
        }
    
        return redirect()->back()->with('success', 'Ticket(s) added to cart successfully.');
    }
    
    public function checkAvailability(Request $request, $ticketId)
{
    $ticket = Ticket::find($ticketId);

    // Vérifier si le ticket existe
    if (!$ticket) {
        return response()->json(['error' => 'Ticket not found.']);
    }

    // Récupérer la quantité demandée
    $quantity = $request->input('quantity');

    // Vérifier le nombre de places restantes
    $remainingPlaces = $ticket->nb_places - $ticket->panier()->sum('nb_tickets');
    
    // Vérifier si la quantité demandée dépasse les places disponibles
    if ($quantity > $remainingPlaces) {
        return response()->json(['error' => 'Not enough tickets available.']);
    }

    return response()->json(['success' => 'Tickets available.']);
}




public function showCart()
{ $userId = Auth::id();  // Get logged-in user's ID

    // Get all Panier records for the authenticated user
    $paniers = Panier::where('user_id', $userId)->get();  // Get cart for that user

    // Calculate the total number of tickets and total price across all Panier records
    $totalNbTickets = $paniers->sum('nb_tickets');
    $totalNbTotal = $paniers->sum('total_price');

    return view('users.panier.show', compact('paniers', 'totalNbTickets', 'totalNbTotal'));
}


   

public function checkout(Request $request)
{
    // Find all cart items for the current user
    $paniers = Panier::where('user_id', Auth::id())->get();
    
    if ($paniers->isEmpty()) {
        return redirect()->route('users.panier.show')->with('error', 'No items in your cart.');
    }

    // Calculate total amount
    $totalAmount = $paniers->sum('total_price');

    // Save checkout details
    $checkout = Checkout::create([
        'user_id' => Auth::id(),
        'total_amount' => $totalAmount,
        'payment_type' => $request->input('payment_type'), // e.g., "Credit Card"
    ]);

    // Link events to the checkout
    foreach ($paniers as $panier) {
        DB::table('checkout_event')->insert([
            'checkout_id' => $checkout->id,
            'event_id' => $panier->event_id, // Ensure `event_id` exists in Panier
        ]);
    }

    // Clear the cart after purchase
    Panier::where('user_id', Auth::id())->delete();

    return redirect()->back()->with('success', 'Purchase successful!');
}

    
}
