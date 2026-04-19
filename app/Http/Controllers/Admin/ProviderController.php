<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Service;
class ProviderController extends Controller
{
    /**
     * Display a listing of providers
     */
    public function index()
    {
        $providers = User::where('role', 'provider')
    ->withCount(['views as total_views', 'bookings',
        'bookings as completed_bookings' => function ($q) {
            $q->where('status', 'completed');
        },
        'bookings as pending_bookings' => function ($q) {
            $q->where('status', 'pending');
        }])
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
            ->with('categories')->withCount(['views',   'bookings',
    'bookings as completed_bookings' => function ($q) {
        $q->where('status', 'completed');
    },
    'bookings as pending_bookings' => function ($q) {
        $q->where('status', 'pending');
    }])
            ->findOrFail($id);
        
// Conversion
$conversion = $provider->views_count > 0 
    ? round(($provider->bookings_count / $provider->views_count) * 100, 2)
    : 0;

return view('admin.providers.show', compact('provider', 'conversion'));
        // return view('admin.providers.show', compact('provider'));
    }

    /**
     * Show the form for editing the provider
     */
    public function edit($id)
    {
        $provider = User::where('role', 'provider')
            ->with('categories')
            ->findOrFail($id);

        $services = Service::with('category')->get();
        return view('admin.providers.edit',
            compact('provider', 'services'));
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
       

       if ($request->hasFile('profile_photo')) {

        $path = public_path('storage/providers/');

        // Create folder if not exists
        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        // Delete old photo
        if ($provider->profile_photo && file_exists(public_path($provider->profile_photo))) {
            unlink(public_path($provider->profile_photo));
        }

        $file = $request->file('profile_photo');
        $filename = time() . '_' . $file->getClientOriginalName();

        // Save file in public/storage/providers
        $file->move($path, $filename);

        // Save path in DB
        $provider->profile_photo = 'storage/providers/' . $filename;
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
       if ($request->has('services')) {
            $provider->services()->sync($request->services);
        } else {
            $provider->services()->detach();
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