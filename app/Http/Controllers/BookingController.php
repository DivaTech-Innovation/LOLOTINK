<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    // FRONTEND BOOKING
    public function store(Request $request)
    {
        Booking::create($request->all());

        return redirect()->back()
            ->with('success', 'Booking sent successfully');
    }

    // ADMIN PANEL
    public function index()
    {
        $bookings = Booking::latest()->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('admin.bookings.create');
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);

        return view('admin.bookings.edit', compact('booking'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update($request->all());

        return redirect()->route('admin.bookings.index');
    }

    public function destroy($id)
    {
        Booking::destroy($id);

        return redirect()->back();
    }
}