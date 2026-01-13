@extends('layouts.app')

@section('title', 'Dashboard User | Woka Booking')

@section('content')

@php
    // Ambil semua booking yang diterima
    $activeBookings = $bookings->where('status', 'diterima');
@endphp

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-0">
                Halo, {{ auth()->user()->name }} 👋
            </h5>
            <small class="text-muted">
                Selamat datang di Dashboard Woka Academy
            </small>
        </div>
    </div>
    <!-- END HEADER -->

    <!-- ALERT KELAS AKTIF -->
    @if ($activeBookings->count())
        <div class="alert alert-info mb-4">
            <strong>Kelas Aktif</strong>
            <ul class="mb-0 mt-2">
                @foreach ($activeBookings as $booking)
                    <li>
                        {{ $booking->schedule?->classModel?->nama_kelas ?? '-' }}
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- INFO CARDS -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">Total Booking</small>
                    <h3 class="fw-bold mb-0">
                        {{ $bookings->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">Booking Diterima</small>
                    <h3 class="fw-bold text-success mb-0">
                        {{ $activeBookings->count() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <small class="text-muted">Booking Pending</small>
                    <h3 class="fw-bold text-warning mb-0">
                        {{ $bookings->where('status', 'pending')->count() }}
                    </h3>
                </div>
            </div>
        </div>

    </div>
    <!-- END INFO CARDS -->

    <!-- TABEL BOOKING -->
    <div class="card shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Riwayat Booking</h5>

                {{-- USER BOLEH BOOKING SELAMA BUKAN KELAS YANG SAMA --}}
                <a href="{{ route('user.booking.create') }}" class="btn btn-primary btn-sm">
                    Booking Kelas
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="myTable">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $booking)
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    {{ $booking->schedule?->classModel?->nama_kelas ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge
                                        {{ $booking->status === 'pending' ? 'bg-warning' : '' }}
                                        {{ $booking->status === 'diterima' ? 'bg-success' : '' }}
                                        {{ $booking->status === 'ditolak' ? 'bg-danger' : '' }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-3">
                                    Belum ada booking
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>
@endsection
