<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
class BookingsController extends Controller
{
   public function store(Request $request, $providerId)
    {
        // dd("reached here");
        $request->validate([
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'address' => 'required|string',
        ]);

        Booking::create([
            'user_id' => auth()->id(),
            'provider_id' => $providerId,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'address' => $request->address,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Booking request sent!');
    }
}
