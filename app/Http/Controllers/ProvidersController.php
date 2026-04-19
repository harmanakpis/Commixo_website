<?php

namespace App\Http\Controllers;
use App\Models\ProviderView;
use Illuminate\Http\Request;
use App\Models\User;
use Jenssegers\Agent\Agent;
use DB;
// use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
class ProvidersController extends Controller
{
    public function show($id)
    {
        $provider = User::with(['categories','galleries','documents'])
                    ->findOrFail($id);

        $alreadyViewed = ProviderView::where('provider_id', $provider->id)
            ->where(function ($query) {
                $query->where('ip', request()->ip());

                if (auth()->check()) {
                    $query->orWhere('user_id', auth()->id());
                }
            })
            ->where('created_at', '>=', now()->subHour())
            ->exists();

        if (!$alreadyViewed) {

            $agent = new Agent();

            // 🌍 IP tracking (simple free API)
            $ip = request()->ip();
            $location = @json_decode(file_get_contents("http://ip-api.com/json/$ip"));

            ProviderView::create([
                'provider_id' => $provider->id,
                'ip' => $ip,
                'user_agent' => request()->userAgent(),
                'user_id' => auth()->id(),

                // ✅ NEW
                'country' => $location->country ?? null,
                'city' => $location->city ?? null,
                'device' => $agent->isMobile() ? 'Mobile' : 'Desktop',
                'source' => request()->header('referer'), // 🔥
            ]);
        }

        $mobileViews = $provider->views()->where('device','Mobile')->count();
        $desktopViews = $provider->views()->where('device','Desktop')->count();

        $topCountry = $provider->views()
            ->select('country', DB::raw('count(*) as total'))
            ->groupBy('country')
            ->orderByDesc('total')
            ->value('country');

        return view('providers.show', compact(
            'provider',
            'mobileViews',
            'desktopViews',
            'topCountry'
        ));
    }

    public function showOtpForm()
{
    return view('provider.verify-otp');
}

   public function verifyOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'otp' => 'required'
    ]);

    $record = DB::table('otps')
        ->where('email', $request->email)
        ->first();
// dd($record);
    if (!$record) {
        return back()->with('error', 'OTP not found');
    }

    if ($record->otp != $request->otp) {
        return back()->with('error', 'Invalid OTP');
    }

    if (now()->gt($record->expires_at)) {
        return back()->with('error', 'OTP expired');
    }

    // ✅ Verified
    $user = User::where('email', $request->email)->first();

    $user->update([
        'is_verified' => 1
    ]);

    // 🧹 Delete OTP
    DB::table('otps')->where('email', $request->email)->delete();

    // 🔐 Login
    Auth::login($user);

    if ($user->role === 'customer') {
        return redirect(route('home', absolute: false));
    } else {
        return redirect()->route('provider.register.step2')
        ->with('success', 'Email verified 🎉');
    }
    
}
}
