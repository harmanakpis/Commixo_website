<?php

namespace App\Http\Controllers;
use App\Models\Category;
  use App\Models\Service;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    // 🔥 Search services
public function search(Request $request)
{
    $service  = $request->service;
    $lat      = $request->latitude;
    $lng      = $request->longitude;
    $location = $request->location; // 👉 sirf display ke liye
    $sort     = $request->sort;

    $providers = User::with('services')
        ->where('role', 'provider')
        ->where('status', 'active');

    // 🔍 SERVICE FILTER
    if ($service) {
        $providers->whereHas('services', function ($q) use ($service) {
            $q->where('name', 'LIKE', "%$service%");
        });
    }

    // 📍 ONLY LAT/LNG SEARCH
    if ($lat && $lng) {
        $providers->selectRaw("
            users.*, 
            (6371 * acos(
                cos(radians(?)) 
                * cos(radians(latitude)) 
                * cos(radians(longitude) - radians(?)) 
                + sin(radians(?)) 
                * sin(radians(latitude))
            )) AS distance
        ", [$lat, $lng, $lat])
        ->having('distance', '<', 50) // radius
        ->orderBy('distance', 'asc');
    }

    // ❌ NO city/location filter

    // 🔽 SORTING
    if ($sort == 'rating') {
        $providers->orderBy('rating', 'desc');
    }

    $providers = $providers->get();

    return view('services.search', compact('providers', 'service', 'location'));
}
        
    // 🔥 Show providers by category
  public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        // 🔥 Step 1: get services under this category
        $serviceIds = Service::where('category_id', $category->id)
            ->pluck('id');

        // 🔥 Step 2: find providers via provider_services
        $providers = User::whereIn('id', function ($query) use ($serviceIds) {
                $query->select('user_id')
                    ->from('provider_services')
                    ->whereIn('service_id', $serviceIds);
            })
            ->where('role', 'provider')
            ->where('status', 'active')
            ->get();

        return view('services.category', compact('category', 'providers'));
    }


public function suggestions(Request $request)
{
   
     $q = $request->q;

    $services = Service::where('name', 'LIKE', "%$q%")
        ->limit(6)
        ->get(['id', 'name']);

    return response()->json($services);
}

    public function send(Request $request, $providerId)
{
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'phone'   => 'nullable|string|max:20',
        'message' => 'required|string',
    ]);

    // ✅ Get provider
    $provider = User::findOrFail($providerId);

    // ✅ Email content
    $content = "
    🔔 New Enquiry Received

    👤 Provider Details:
    Name: {$provider->name}
    Email: {$provider->email}
    Phone: {$provider->phone}
    City: {$provider->city}

    -------------------------

    🙋 User Details:
    Name: {$request->name}
    Email: {$request->email}
    Phone: {$request->phone}

    -------------------------

    💬 Message:
    {$request->message}
    ";

    // TO ADMIN
    \Mail::raw($content, function ($message) use ($provider) {
        $message->to('harman.akpis@gmail.com')
                ->subject('New Lead for ' . $provider->name);
    });

    // TO PROVIDER
    // \Mail::raw("You received a lead! Upgrade to premium to get direct contacts.", function ($message) use ($provider) {
    // $message->to($provider->email)
    //         ->subject('New Lead on Commixo 🚀');
    // });
    return back()->with('success', 'Enquiry sent successfully!');
}

}
