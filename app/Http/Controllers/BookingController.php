<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Tampilkan tabel booking (ADMIN)
     */
    public function index()
    {
        $bookings = Booking::with('schedule.classModel')
            ->latest()
            ->get();

        return view('admin.booking.index', compact('bookings'));
    }

    /**
     * Update status booking (DITERIMA / DITOLAK)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,diterima,ditolak',
        ]);

        $booking = Booking::findOrFail($id);

        if ($booking->status !== 'pending') {
            return back()->with('error', 'Booking ini sudah diproses.');
        }

        $booking->update([
            'status' => $request->status
        ]);

        return redirect()
            ->route('admin.booking.index')
            ->with('success', 'Status booking berhasil diperbarui.');
    }
}
