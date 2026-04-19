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
        // dd($request);
        Booking::create([
            'user_id' => auth()->id(),
            'provider_id' => $providerId,
              'customer_name' => auth()->user()->name,
            'category_id' => $request->category_id,
            'phone' => $request->phone,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'address' => $request->address,
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Booking request sent!');
    }

    // public function index()
    //     {
    //         $bookings = Booking::where('user_id', auth()->id())->get();
    //         return view('user.bookings', compact('bookings'));
    //     }

    // PROVIDER: view bookings
    public function providerBookings()
    {
        $bookings = Booking::where('provider_id', auth()->id())->get();
        return view('provider.bookings', compact('bookings'));
    }

    public function accept($id)
{
    $booking = Booking::findOrFail($id);
    $booking->update(['status' => 'accepted']);

    return back()->with('success', 'Booking accepted');
}

public function reject($id)
{
    $booking = Booking::findOrFail($id);
    $booking->update(['status' => 'rejected']);

    return back()->with('success', 'Booking rejected');
}

public function complete($id)
{
    $booking = Booking::findOrFail($id);
    $booking->update(['status' => 'completed']);

    return back()->with('success', 'Booking completed');
}
}
