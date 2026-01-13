<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ClassModel;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalBooking'    => Booking::count(),
            'pendingBooking'  => Booking::where('status', 'pending')->count(),
            'acceptedBooking' => Booking::where('status', 'diterima')->count(),
            'totalClass'      => ClassModel::count(),
            'latestBookings'  => Booking::with('schedule.classModel')
                                        ->latest()
                                        ->take(5)
                                        ->get(),
        ]);
    }
}
