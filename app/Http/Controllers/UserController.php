<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Add this line
use Illuminate\Support\Facades\Log; // Optional: For logging
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    protected $governorates = [
        'Ariana',
        'Béja',
        'Ben Arous',
        'Bizerte',
        'Gabès',
        'Gafsa',
        'Jendouba',
        'Kairouan',
        'Kasserine',
        'Kébili',
        'La Manouba',
        'Mahdia',
        'Médenine',
        'Monastir',
        'Nabeul',
        'Sfax',
        'Sidi Bouzid',
        'Siliana',
        'Sousse',
        'Tunis',
        'Zaghouan',
    ];

    public function create()
    {
        return view('connexion')->with('governorates', $this->governorates);
    }

    public function register(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email', // Ensure uniqueness on the email field
            'password' => 'required|string|confirmed|min:8',
            'profileImage' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'governorate' => 'required|string|max:255', // Adjusted field name for consistency
        ]);
    
        // Storing image if present
        $imagePath = null;
        if ($request->hasFile('profileImage')) {
            $imagePath = $request->file('profileImage')->store('profile_images', 'public');
        }
    
        // Creating user
        try {
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password), 
                'profile_image' => $imagePath,
                'connecte' => 0,
                'phone'=> $request->phone, 
                'gouvernorat' => $request->governorate,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error creating user: ' . $e->getMessage());
            return redirect()->back()->withErrors(['message' => 'Unable to create user: ' . $e->getMessage()]);
        }
    
        return redirect()->route('connexion')->with('success', 'Utilisateur créé avec succès !');
    }
    
   
    
    public function editProfile($id)
    {
        $user = User::find($id);
    
        if ($user && $user->id == auth()->user()->id) {
            // Pass the governorates array to the view
            return view('profile.edit_profil', compact('user'))->with('governorates', $this->governorates);
        }
    
        // Redirect if unauthorized
        return redirect()->back()->with('error', 'Unauthorized access');
    }
    public function index()
    {
        // Utiliser la pagination pour récupérer uniquement les utilisateurs avec role = 0
        $users = User::where('role', 0)->paginate(10); // 10 utilisateurs par page
    
        return view('admin.listusers', [
            'users' => $users,
            'governorates' => $this->governorates // Passer les gouvernorats à la vue
        ]);
    }
    
    public function blockUser($id)
    {
        $user = User::find($id);

      
        $user->isBlocked = 1;
        
        \Mail::raw('You have been Blocked By the Administrator !', function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('User Banned');
        });
        $user->save();
        return redirect()->back()->with('success', 'User has been banned successfully.');
    }
    public function unblockUser($id)
    {
        $user = User::find($id);

      
        $user->isBlocked = 0;
        $user->save();
        \Mail::raw('You have been unblocked By the Administrator !', function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('User Unbanned');
        });
        return redirect()->back()->with('success', 'User has been unbanned successfully.');
    }
    public function search(Request $request)
    {
        $searchTerm = $request->input('query');
    
        $users = User::where('role', 0)
                     ->where('name', 'LIKE', '%' . $searchTerm . '%')
                     ->get();
    
        return view('admin.listusers', [
            'users' => $users,
            'governorates' => $this->governorates 
        ]);
    }
    public function filterUsers(Request $request)
    {
        // Get the value of 'status' from the request (if any)
        $status = $request->input('status');
    
        // Start the query for users with role 0
        $users = User::where('role', 0);
    
        // Apply the filtering conditions based on the selected status
        if ($status == 'blocked') {
            $users = $users->where('isBlocked', 1); // Filter users who are blocked
        } elseif ($status == 'not_blocked') {
            $users = $users->where('isBlocked', 0); // Filter users who are not blocked
        }
    
        // Execute the query and get the results
        $users = $users->get();
    
        // Return the filtered users to the view
        return view('admin.listusers', [
            'users' => $users,
            'governorates' => $this->governorates // Pass additional data if needed
        ]);
    }
    
    public function destroy($id)
    {
        $user = User::find($id);
        
        if ($user) {
            $user->delete();
            return redirect()->back()->with('success', 'Utilisateur supprimé avec succès !');
        }
    
        return redirect()->back()->withErrors(['error' => 'Utilisateur introuvable.']);
    }
    public function update(Request $request)
{
    // Validate the incoming request data
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|size:8',
        'email' => 'required|email|max:255',
        'gouvernorat' => 'required|string|max:255',
        'profileImage' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Ensure this matches your input
    ]);

    // Get the authenticated user
    $user = Auth::user();

    // Update the user's information
    $user->name = $request->input('name');
    $user->phone = $request->input('phone');
    $user->email = $request->input('email');

    $user->gouvernorat = $request->input('gouvernorat');

  
if ($request->hasFile('profile_image')) { // Match the input name here
    // Delete the old photo if it exists
    if ($user->profile_image) {
        Storage::disk('public')->delete($user->profile_image); // Delete using the full path stored in DB
    }

    // Store the new photo and keep the full relative path (not just basename)
    $imagePath = $request->file('profile_image')->store('profile_images', 'public'); // Store the full relative path
    $user->profile_image = $imagePath; // Store the full relative path in the database
}



    // Save the changes
    $user->save();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Profile updated successfully!');
}
public function updateUser(Request $request, $id)
{
    // Validate the incoming request data
    $request->validate([
        'name' => 'required|string|max:255',
        'phone' => 'required|string|size:8',
        'email' => 'required|email|max:255',
        'gouvernorat' => 'required|string|max:255',
    ]);

    // Find the user by ID
    $user = User::findOrFail($id);

    // Update the user's information
    $user->name = $request->input('name'); // Ensure to include 'name' input in the modal
    $user->phone = $request->input('phone');
    $user->email = $request->input('email');
    $user->gouvernorat = $request->input('gouvernorat');

    $user->save();

    // Redirect back with a success message
    return redirect()->back()->with('success', 'Profile updated successfully!');
}

    
}
