<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\UserJobs;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\ProviderGallery;
use Illuminate\Support\Facades\File;
class ProviderProfileController extends Controller
{ 
    public function edit()
    {
        $provider = Auth::user();
        $services = Service::with('category')
        ->where('status', 1)
        ->get();
        $provider->load('services');
        return view('provider.profile.edit', compact('provider', 'services'));
    }

    public function update(Request $request)
    {
        $provider = Auth::user();

        $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'nullable|string|max:20',
        'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'password' => 'nullable|min:6|confirmed',
        'gallery.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        'categories'   => 'nullable|array',
        'categories.*' => 'exists:categories,id',
        ]);
        // dd($request);
         // Update normal fields
        $provider->update($request->except(['profile_photo', 'gallery', 'password']));
        // Photo Upload
        if ($request->hasFile('profile_photo')) {

                $file = $request->file('profile_photo');

    $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/providers';

    if (!File::exists($destinationPath)) {
        File::makeDirectory($destinationPath, 0755, true);
    }

    $filename = time() . '_' . $file->getClientOriginalName();

    $file->move($destinationPath, $filename);

    $provider->profile_photo = 'uploads/providers/' . $filename;
    $provider->save();
        }

        // Photo Gallery
        if ($request->hasFile('gallery')) {

            foreach ($request->file('gallery') as $image) {

                $path = $image->store('provider_gallery', 'public');

                ProviderGallery::create([
                    'user_id' => $provider->id,
                    'image'   => $path,
                ]);
            }
        }

          // Update Password (only if entered)
        if ($request->filled('password')) {
            $provider->password = Hash::make($request->password);
        }
//  dd($request);
        $provider->save();
        if($request->has('services')) {
             // 🔥 Sync services
             $provider->services()->sync($request->services ?? []);
        }
        return back()->with('success', 'Profile updated successfully.');
    }

    public function deleteGallery($id)
    {
        $gallery = ProviderGallery::findOrFail($id);

        if ($gallery->user_id != auth()->id()) {
            abort(403);
        }

        $gallery->delete();

        return back()->with('success', 'Image deleted.');
    }
    public function jobList()
    {
        $provider = auth()->user();

        $jobs = UserJobs::with(['user', 'service']) // 👈 IMPORTANT
        ->whereHas('service', function ($q) use ($provider) {
            $q->whereIn('id', $provider->services->pluck('id'));
        })
        ->latest()
        ->get();
        return view('provider.jobs', compact('jobs'));
    }
}