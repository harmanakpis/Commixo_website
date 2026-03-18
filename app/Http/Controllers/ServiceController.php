<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
   public function search(Request $request)
    {
        $query = $request->input('service');

        // Implement your search logic here, e.g., query the database for matching services
        // For demonstration, we'll return a simple response

        return response()->json([
            'message' => "You searched for: $query",
            'results' => [] // Replace with actual search results
        ]);
    }

    public function category($slug)
    {
        $category = Category::where('slug',$slug)->firstOrFail();

        $providers = User::whereHas('categories', function($q) use ($category){
            $q->where('categories.id',$category->id);
        })
        ->where('status','active')
        ->get();

        return view('services.category', compact('category','providers'));
        }
}
