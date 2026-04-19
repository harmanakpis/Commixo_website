<?php

namespace App\Http\Controllers;
use App\Models\UserJobs;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
  

    public function dashboard()
    {
        $jobs = UserJobs::where('user_id', auth()->id())
            ->with('service')
            ->latest()
            ->get();

        return view('customer.dashboard', compact('jobs'));
    }

    // ✅ Mark Complete
    public function markComplete($id)
    {
        $job = UserJobs::where('id', $id)
            ->where('user_id', auth()->id()) // security
            ->firstOrFail();

        $job->status = 'closed';
        $job->save();

        return back()->with('success', 'Job marked as completed ✅');
    }
}
