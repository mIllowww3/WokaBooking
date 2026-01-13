<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use Carbon\Carbon;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Semua booking user
        $bookings = Booking::with(['schedule.classModel'])
            ->where('email', $user->email)
            ->orderBy('created_at', 'desc')
            ->get();

        // Booking yang sedang AKTIF (sudah diterima)
        $activeBooking = $bookings
            ->where('status', 'diterima')
            ->first();

        // Default nilai
        $masihAktif = false;
        $tanggalAkhir = null;

        // Jika ada booking aktif
        if ($activeBooking) {

            $durasiBulan = $activeBooking
                ->schedule
                ->classModel
                ->durasi ?? 1;

            $tanggalAkhir = Carbon::parse($activeBooking->created_at)
                ->addMonths($durasiBulan);

            $masihAktif = now()->lessThan($tanggalAkhir);
        }

        // ⬇⬇⬇ INI YANG KAMU TANYAKAN
        return view('user.dashboard', compact(
            'bookings',
            'activeBooking',
            'masihAktif',
            'tanggalAkhir'
        ));
    }
}
