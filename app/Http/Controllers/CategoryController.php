<?php

namespace App\Http\Controllers;
use App\Models\Event;
use Illuminate\Support\Facades\DB;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    
    public function showCategory($name)
    {
        $category = Category::where('name', $name)->firstOrFail();
        $events = $category->events; 
        $categories = Category::select('name')->distinct()->get(); 
    
        return view('users.events.newscategory', compact('category', 'events', 'categories'));
    }
    
    public function addCategory(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255']);
        Category::create(['name' => $request->name]);
        return redirect()->back()->with('success', 'Category added successfully!');
    }
    
    public function getEventsByCategory($categoryId)
    {
        // Find the category by ID
        $category = Category::findOrFail($categoryId);   
       $events = $category->events;
   
        return view('admin.upcommingevents', compact('events'));
    }
    
   

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Category updated successfully.');
    }
    public function showall()
    {
        $categories = Category::all();  // Get all categories from the database
        return view('admin.listcategories', compact('categories'));
    }
    public function destroyCategory($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Category deleted successfully.');
    }
}