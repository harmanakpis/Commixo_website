<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\ProviderGallery;
class ProviderProfileController extends Controller
{ 
    public function edit()
    {
        $provider = Auth::user();

         $categories = Category::whereNull('parent_id')
                    ->with('children')
                    ->get();
        return view('provider.profile.edit',
            compact('provider','categories')
        );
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

            if ($provider->profile_photo) {
                Storage::delete('public/' . $provider->profile_photo);
            }

            $path = $request->file('profile_photo')
                ->store('providers', 'public');

            $provider->profile_photo = $path;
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

        $provider->save();
        if($request->has('categories')) {
            $provider->categories()
                ->sync($request->categories);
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
}