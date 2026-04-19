<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserJobs;
use App\Models\User;
use App\Models\Service;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobPostedMail;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{
    public function create()
    {
        $services = Service::where('status',1)->get();
        return view('jobs.create', compact('services'));
    }

  public function store(Request $request)
    {   
        // dd($request);
        $request->validate([
            'service_id' => 'required',
            'description' => 'required',
        ]);
//  dd($request);
        $job = UserJobs::create([
            'user_id' => auth()->id(),
            'service_id' => $request->service_id,
            'location' => $request->location,
            'city' => $request->city,     // ✅ important
            'state' => $request->state,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'budget' => $request->budget,
            'description' => $request->description,
        ]);

        $radius = 10; // km
 
        $providers = User::select("*", DB::raw("
            (6371 * acos(
                cos(radians($request->lat)) *
                cos(radians(latitude)) *
                cos(radians(longitude) - radians($request->lng)) +
                sin(radians($request->lat)) *
                sin(radians(latitude))
            )) AS distance
        "))
        ->where('role', 'provider')
        ->where('status', 'active')
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')

        ->whereIn('id', function ($query) use ($request) {
                $query->select('user_id')
                    ->from('provider_services')
                    ->where('service_id', $request->service_id);
            })
        ->having("distance", "<", $radius)
        ->orderBy("distance")
        ->get();

      
    // dd($providers);
      $mailSent = 0;
        $mailFailed = 0;

        foreach ($providers as $provider) {
            if ($provider->email) {
                try {
                    Mail::to($provider->email)
                        ->send(new JobPostedMail($job, $provider));

                    $mailSent++;
                } catch (\Exception $e) {
                    $mailFailed++;

                    // optional: log error
                    \Log::error('Mail failed for '.$provider->email.' - '.$e->getMessage());
                }
            }
        }

        return redirect()->route('jobs.create')
            ->with('success', '✅ Job posted & nearby providers notified!');
    }
}
