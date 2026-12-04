<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TourGuide;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Menampilkan dashboard admin
    public function index()
    {
        $totalGuides = TourGuide::count();

        $totalBookings = Booking::count();

        $pendingBookings = Booking::where('status', 'pending')
            ->count();

        $confirmedBookings = Booking::where('status', 'confirmed')
            ->count();

        $recentBookings = Booking::with('tourGuide')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalGuides',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'recentBookings'
        ));
    }

    // Menampilkan daftar Tour Guide
    public function tourGuides()
    {
        $guides = TourGuide::latest()->get();

        return view('admin.tour-guides.index', compact('guides'));
    }

    // Menampilkan formulir tambah Tour Guide
    public function createTourGuide()
    {
        return view('admin.tour-guides.create');
    }

    // Menyimpan Tour Guide baru
    public function storeTourGuide(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:tour_guides,email',
            'phone' => 'nullable|string|max:20',
            'location' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'languages' => 'nullable|string|max:255',
            'experience_years' => 'required|integer|min:0|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'is_available' => 'required|boolean',
        ]);

        TourGuide::create($validated);

        return redirect()
            ->route('admin.tour-guides.index')
            ->with('success', 'Tour Guide berhasil ditambahkan.');
    }

    // Menampilkan formulir edit Tour Guide
    public function editTourGuide($id)
    {
        $guide = TourGuide::findOrFail($id);

        return view('admin.tour-guides.edit', compact('guide'));
    }

    // Memperbarui data Tour Guide
    public function updateTourGuide(Request $request, $id)
    {
        $guide = TourGuide::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:tour_guides,email,' . $guide->id,
            'phone' => 'nullable|string|max:20',
            'location' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'languages' => 'nullable|string|max:255',
            'experience_years' => 'required|integer|min:0|max:255',
            'price_per_day' => 'required|numeric|min:0',
            'is_available' => 'required|boolean',
        ]);

        $guide->update($validated);

        return redirect()
            ->route('admin.tour-guides.index')
            ->with('success', 'Data Tour Guide berhasil diperbarui.');
    }

    // Menghapus Tour Guide dengan perlindungan booking
    public function deleteTourGuide($id)
    {
        $guide = TourGuide::findOrFail($id);

        // Melindungi riwayat booking yang terkait
        if ($guide->bookings()->exists()) {
            return redirect()
                ->route('admin.tour-guides.index')
                ->with('error', 'Tour Guide tidak dapat dihapus karena memiliki riwayat booking.');
        }

        $guide->delete();

        return redirect()
            ->route('admin.tour-guides.index')
            ->with('success', 'Tour Guide berhasil dihapus.');
    }

    // Mengonfirmasi booking
    public function confirmBooking($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'status' => 'confirmed',
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Booking berhasil dikonfirmasi.');
    }

    // Membatalkan booking
    public function cancelBooking($id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Booking berhasil dibatalkan.');
    }
}
