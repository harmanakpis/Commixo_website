<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\User;
use App\Models\ProviderProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Http\RedirectResponse; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
class ProviderRegisterController extends Controller
{
  

 // STEP 1 FORM
    public function showStep1()
    {
          $services = Service::with('category')->get();
        return view('auth.provider-register-step1',compact('services'));
    }
     // STEP 1 SAVE (USER CREATE)
    public function registerStep1(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
        ]);
         // ✅ IMAGE UPLOAD (MATCHING YOUR UPDATE LOGIC)
        $profilePhotoPath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $destinationPath = $_SERVER['DOCUMENT_ROOT'] . '/uploads/providers';
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move($destinationPath, $filename);
            $profilePhotoPath = 'uploads/providers/' . $filename;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'provider',
            'status' => 'pending',
            'profile_photo' => $profilePhotoPath,
            'business_name' => $request->business_name,
            'phone' => $request->phone,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'short_description' => $request->about,
             'experience' => $request->experience,
        ]);
         // SERVICES

         $total = 0;

        foreach ($request->services as $serviceId) {
            $service = Service::with('category')->find($serviceId);

            $price = $service->price ?? $service->category->default_price;
            $total += $price;
        }

        session([
            'selected_services' => $request->services,
            'service_total' => $total
        ]);
        if ($request->services) {
            $user->services()->sync($request->services);
        }

    $otp = rand(100000, 999999);

    // ✅ Save OTP in table
    DB::table('otps')->updateOrInsert(
        ['email' => $user->email],
        [
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
            'created_at' => now(),
            'updated_at' => now()
        ]
    );

    // ✅ Send Email
    Mail::raw("Your OTP is: $otp", function ($message) use ($user) {
        $message->to($user->email)
                ->subject('Verify your email');
    });

    // 👉 Redirect to OTP page
    return redirect()->route('provider.verify.otp')
        ->with('email', $user->email);
        // Auth::login($user);
        // return redirect()->route('provider.register.step2');
    }

    // STEP 2 FORM
    public function showStep2()
    {
        $services = Service::with('category')->get();
        return view('auth.provider-register-step2', compact('services'));
    }

    // STEP 2 SAVE (PROFILE COMPLETE)
    public function saveStep2(Request $request)
    {
        $user = auth()->user();
        $plan = $request->plan ?? 'free';
        $user->update([
            'location' => $request->location,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'province' => $request->province,
            'website_name' => $request->website_name,
            'licensed' => $request->licensed,
            'red_seal' => $request->red_seal,
            'plan' => $plan,
        ]);

     

       

        // PREMIUM
        if ( $plan == 'paid') {
            $user->update([
                'why_choose_us' => $request->why_choose_us,
                'our_story' => $request->our_story,
                'instagram' => $request->instagram,
                'facebook' => $request->facebook,
                'youtube' => $request->youtube,
                'price_list' => $request->price_list,
            ]);
            //  return redirect()->route('payment.page', $user->id);
            return response()->json([
                'user_id' => $user->id
            ]);
        }


        
       
        return redirect('/')->with('success', 'Profile completed!');
    }

}
