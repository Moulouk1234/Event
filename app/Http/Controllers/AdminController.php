<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator; 

use Illuminate\Http\Request;
class AdminController extends Controller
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


    // Show the registration form

  
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        // Create the user with a default role of 1
        $user = $this->create($request->all());

        // Automatically log in the user after registration
        Auth::login($user);

        return redirect()->intended('dashboard')->with('success', 'Registration successful!');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 1, // Set the role to 1 for admin
            'connecte' => 0, // Initial value for connecte
        ]);
    }


    public function listadmin()
    {
        // Utiliser la pagination pour récupérer uniquement les utilisateurs avec role = 0
        $users = User::where('role', 1)->paginate(10); // 10 utilisateurs par page
    
        return view('admin.listadmin', [
            'listadmin' => $users,
            'governorates' => $this->governorates // Passer les gouvernorats à la vue
        ]);
    }
    public function addAdmin(Request $request)
    {
        // Validation des données
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email', // Unicité de l'email
            'password' => 'required|string|confirmed|min:8',
            'phone' => 'required|string|max:8', // Pas besoin de 'confirmed' pour le téléphone
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Valider l'image
            'gouvernorat' => 'required|string|max:255', 
        ]);
    
        // Gestion de l'image de profil
        $profileImagePath = null;
        if ($request->hasFile('profile_image')) {
            $profileImage = $request->file('profile_image');
            $profileImagePath = $profileImage->store('profile_images', 'public'); // Stockage dans /public/profile_images
        }
    
        // Création de l'utilisateur
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'phone' => $request->phone,
            'gouvernorat' => $request->gouvernorat,
            'profile_image' => $profileImagePath,
            'role' => 1, 
        ]);
    
        return redirect()->back()->with('success', 'Administrateur ajouté avec succès !');
    }
    public function showProfile()
    {
        $user = Auth::user();
        $governorates = $this->governorates; // Pass governorates array to the view
        return view('admin.profiladmin', compact('user', 'governorates'));
    }
    
     public function update(Request $request, $id)
{
    $request->validate([
        'profile_image' => 'image|nullable',
        'fullName' => 'required|string|max:255',
        'gouvernorat' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|max:255',
    ]);

    $user = User::findOrFail($id);

    if ($request->hasFile('profile_image')) {
        // Enregistrez l'image et mettez à jour le chemin
        $path = $request->file('profile_image')->store('profiles', 'public');
        $user->profile_image = $path;
    }

    $user->name = $request->fullName;
    $user->gouvernorat = $request->gouvernorat;
    $user->phone = $request->phone;
    $user->email = $request->email;
    $user->save();

    return redirect()->back()->with('success', 'Profile updated successfully!');
}

public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8',
            'renew_password' => 'required|same:new_password',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password successfully changed');
    }

}