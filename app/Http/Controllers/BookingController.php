<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TourGuide;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create($guideId)
    {
        $guide = TourGuide::where('is_available', true)
            ->findOrFail($guideId);

        return view('bookings.create', compact('guide'));
    }

    public function store(Request $request, $guideId)
    {
        $guide = TourGuide::where('is_available', true)
            ->findOrFail($guideId);

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'booking_date' => 'required|date|after_or_equal:today',
            'number_of_people' => 'required|integer|min:1|max:100',
            'notes' => 'nullable|string|max:1000',
        ]);

        $totalPrice = $guide->price_per_day * 1;

        Booking::create([
            'tour_guide_id' => $guide->id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'booking_date' => $validated['booking_date'],
            'number_of_people' => $validated['number_of_people'],
            'notes' => $validated['notes'] ?? null,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('guides.index')
            ->with('success', 'Pemesanan berhasil dikirim. Menunggu konfirmasi.');
    }
}
