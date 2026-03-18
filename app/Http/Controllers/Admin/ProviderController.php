<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProviderController extends Controller
{
    /**
     * Display a listing of providers
     */
    public function index()
    {
        $providers = User::where('role', 'provider')
            ->latest()
            ->paginate(10);

        return view('admin.providers.index', compact('providers'));
    }

    /**
     * Display the specified provider
     */
    public function show($id)
    {
        $provider = User::where('role', 'provider')
            ->with('categories')
            ->findOrFail($id);

        return view('admin.providers.show', compact('provider'));
    }

    /**
     * Show the form for editing the provider
     */
    public function edit($id)
    {
        $provider = User::where('role', 'provider')
            ->with('categories')
            ->findOrFail($id);

        $categories = Category::all();

        return view('admin.providers.edit',
            compact('provider', 'categories'));
    }

    /**
     * Update the specified provider
     */
    public function update(Request $request, $id)
    {
        $provider = User::where('role', 'provider')
            ->findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $provider->id,
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,suspended',
            'password' => 'nullable|min:6',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
         // Upload Photo
        if ($request->hasFile('profile_photo')) {

            // Delete old photo
            if ($provider->profile_photo) {
                Storage::delete('public/' . $provider->profile_photo);
            }

            $path = $request->file('profile_photo')
                ->store('providers', 'public');

            $provider->profile_photo = $path;
        }
        // Update basic info
        $provider->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'short_description'    => $request->short_description,
            'status' => $request->status,
        ]);

        // Update password if entered
        if ($request->filled('password')) {
            $provider->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // Sync categories
        if ($request->has('categories')) {
            $provider->categories()->sync($request->categories);
        } else {
            $provider->categories()->detach();
        }

        return redirect()
            ->route('admin.providers.index')
            ->with('success', 'Provider updated successfully.');
    }

    /**
     * Remove provider (optional feature)
     */
    public function destroy($id)
    {
        $provider = User::where('role', 'provider')
            ->findOrFail($id);

        $provider->delete();

        return redirect()
            ->route('admin.providers.index')
            ->with('success', 'Provider deleted successfully.');
    }

    public function approve($id)
    {
        $provider = User::findOrFail($id);

        $provider->status = 'active';
        $provider->save();

        return back()->with('success','Provider approved');
    }

    public function reject($id)
    {
        $provider = User::findOrFail($id);

        $provider->status = 'rejected';
        $provider->save();

        return back()->with('success','Provider rejected');
    }

    public function suspend($id)
    {
        $provider = User::findOrFail($id);

        $provider->status = 'suspended';
        $provider->save();

        return back()->with('success','Provider suspended');
    }
}