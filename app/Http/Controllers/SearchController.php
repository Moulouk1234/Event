<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
{
    $request->validate([
        'query' => 'required|string|max:255',
    ]);

    $query = $request->input('query');

    $clients = User::whereRaw('LOWER(name) like ?', ['%' . strtolower($query) . '%'])
                   ->where('role', 0)
                   ->get();

    $admins = User::whereRaw('LOWER(name) like ?', ['%' . strtolower($query) . '%'])
                   ->where('role', 1)
                   ->get();

    $events = Event::whereRaw('LOWER(title) like ?', ['%' . strtolower($query) . '%'])
                   ->get();

    return view('search.results', compact('clients', 'admins', 'events'));
}

    
    
    
}
