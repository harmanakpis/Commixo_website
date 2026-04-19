<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\ProviderView;
use DB;
class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }
    public function dashboard()
{
    // Total Traffic
    $totalTraffic = ProviderView::count();

    // Daily Traffic
    $chartData = ProviderView::selectRaw('DATE(created_at) as date, COUNT(*) as total')
        ->groupBy('date')
        ->orderBy('date', 'ASC')
        ->get();

    // Devices
    $devices = ProviderView::select('device', DB::raw('count(*) as total'))
        ->groupBy('device')
        ->get();

    // Sources
    $sources = ProviderView::select('source', DB::raw('count(*) as total'))
        ->groupBy('source')
        ->get();

    // Countries
    $countries = ProviderView::select('country', DB::raw('count(*) as total'))
        ->groupBy('country')
        ->orderByDesc('total')
        ->limit(5)
        ->get();

    return view('admin.dashboard', compact(
        'totalTraffic',
        'chartData',
        'devices',
        'sources',
        'countries'
    ));
}
    public function update(Request $request)
    {
        $data = $request->except('_token');

        foreach ($data as $key => $value) {

            if ($request->hasFile($key)) {

                $file = $request->file($key);
                $filename = time().'_'.$file->getClientOriginalName();

                $path = public_path('uploads/settings/');

                // Create folder if not exists
                if (!file_exists($path)) {
                    mkdir($path, 0777, true);
                }

                // Delete old file
                $old = Setting::get($key);
                if ($old && file_exists($path.$old)) {
                    unlink($path.$old);
                }

                // Save in public/uploads/settings
                $file->move($path, $filename);

                // Save filename in DB
                Setting::set($key, $filename);

            } else {
                Setting::set($key, $value);
            }
        }

        return back()->with('success', 'Settings updated successfully');
    }
}
