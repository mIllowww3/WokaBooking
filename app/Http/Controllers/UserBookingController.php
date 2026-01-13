<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use Illuminate\Http\Request;

class UserBookingController extends Controller
{
    /**
     * Form booking
     */
    public function create()
    {
        $schedules = Schedule::with('classModel')
            ->where('status', 'aktif')
            ->get();

        return view('user.booking.create', compact('schedules'));
    }

    /**
     * Simpan booking
     */
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:schedules,id',
            'no_hp'       => 'required',
        ]);

        $user = auth()->user();

        $schedule = Schedule::with('classModel')
            ->findOrFail($request->schedule_id);

        /**
         * 🔒 CEK 1:
         * Tidak boleh booking JADWAL yang sama
         */
        $alreadyBookedSchedule = Booking::where('user_id', $user->id)
            ->where('schedule_id', $schedule->id)
            ->whereIn('status', ['pending', 'diterima'])
            ->exists();

        if ($alreadyBookedSchedule) {
            return back()->withErrors([
                'booking' => 'Kamu sudah membooking jadwal ini.'
            ]);
        }

        /**
         * 🔒 CEK 2:
         * Tidak boleh booking KELAS yang sama (walau jadwal beda)
         */
        $alreadyBookedClass = Booking::where('user_id', $user->id)
            ->whereHas('schedule', function ($q) use ($schedule) {
                $q->where('class_model_id', $schedule->class_model_id);
            })
            ->whereIn('status', ['pending', 'diterima'])
            ->exists();

        if ($alreadyBookedClass) {
            return back()->withErrors([
                'booking' => 'Kamu sudah memiliki booking untuk kelas ini.'
            ]);
        }

        /**
         * ✅ SIMPAN BOOKING
         */
        Booking::create([
            'user_id'     => $user->id,
            'schedule_id' => $schedule->id,
            'nama'        => $user->name,
            'email'       => $user->email,
            'no_hp'       => $request->no_hp,
            'status'      => 'pending',
        ]);

        return redirect()
            ->route('user.dashboard')
            ->with('success', 'Booking berhasil dikirim! Menunggu persetujuan admin.');
    }

    /**
     * Form cek status booking
     */
    public function statusForm()
    {
        return view('user.booking.status');
    }

    /**
     * Proses cek status booking
     */
    public function checkStatus(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $bookings = Booking::with('schedule.classModel')
            ->where('email', $request->email)
            ->orderByDesc('created_at')
            ->get();

        return view('user.booking.status', compact('bookings'));
    }
}
