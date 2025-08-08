<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Checkout;
use App\Models\Event;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Courbe : Nombre de clients ajoutés par jour
        $clientsPerDay = User::select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as total'))
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'ASC')
            ->get();
    
        // Graphique circulaire : Types de paiements les plus utilisés
        $paymentTypes = DB::table('checkouts')
            ->select('payment_type', DB::raw('count(*) as total'))
            ->groupBy('payment_type')
            ->orderBy('total', 'DESC')
            ->get();
    
        // Graphique : Événements les plus recommandés
        $recommendedEvents = DB::table('events')
            ->join('checkout_event', 'events.id', '=', 'checkout_event.event_id')
            ->select('events.title', DB::raw('count(checkout_event.event_id) as total'))
            ->groupBy('events.id', 'events.title')
            ->orderBy('total', 'DESC')
            ->limit(5)
            ->get();
    
        // Top 5 utilisateurs les plus actifs
        $users = DB::table('users')
            ->join('checkouts', 'users.id', '=', 'checkouts.user_id')
            ->select(
                'users.name',
                'users.connecte',
                'users.profile_image',
                DB::raw('SUM(checkouts.total_amount) as total')
            )
            ->groupBy('users.id', 'users.name', 'users.connecte', 'users.profile_image')
            ->orderBy('total', 'DESC')
            ->limit(5)
            ->get();
    
        // Revenu par région
        $revenueByRegion = DB::table('checkouts')
            ->join('checkout_event', 'checkouts.id', '=', 'checkout_event.checkout_id')
            ->join('events', 'checkout_event.event_id', '=', 'events.id')
            ->select(
                'events.location',
                DB::raw('SUM(checkouts.total_amount) as revenue')
            )
            ->groupBy('events.location')
            ->orderBy('revenue', 'DESC')
            ->get();
    
      // Calcul du nombre total d'événements
$totalEvents = Event::count(); // Compte le nombre total d'événements dans la base de données

// Événements à venir
$upcomingEvents = Event::where('date', '>', now()) // Vérifie que la date de l'événement est dans le futur
    ->orderBy('date', 'ASC') // Trier par date croissante
    ->count(); // Compte les événements à venir

// Événements passés
$pastEvents = Event::where('date', '<', now()) // Vérifie que la date de l'événement est dans le passé
    ->count(); // Compte les événements passés

        // Passage des données à la vue
        return view('admin.dashboard', compact(
            'clientsPerDay',
            'paymentTypes',
            'recommendedEvents',
            'users',
            'revenueByRegion',
            'totalEvents',
            'upcomingEvents',  
            'pastEvents'      
        ));
    }
    

    
}

