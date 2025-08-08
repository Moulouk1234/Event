<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact');  // Return the contact form view
    }

    public function submitForm(Request $request)
    {
        // Validate form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        // Get the authenticated user
        $user = Auth::user();

        // Create the contact message data
        $contactData = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'message' => $request->input('message'),
        ];

        // Send an email notification to the admin or user
        Mail::raw("A new contact message has been received from {$contactData['name']} (Email: {$contactData['email']}).\nMessage: {$contactData['message']}", function ($message) use ($user) {
            $message->to($user->email)  // Send to the authenticated user's email
                    ->subject('New Contact Message');
        });

        // Send a notification email to the user
        Mail::raw("Thank you for reaching out! We have received your message. We'll get back to you shortly.", function ($message) use ($contactData) {
            $message->to($contactData['email'])  // Send to the contact's email
                    ->subject('Your Contact Message Has Been Received');
        });

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Your contact message has been sent successfully!');
    }
}
?>