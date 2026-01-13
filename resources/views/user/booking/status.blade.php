@extends('layouts.app')

@section('title', 'Cek Status Booking')

@section('content')
<h3 class="mb-4">Cek Status Booking</h3>

<form method="POST" action="{{ route('user.booking.status.check') }}" class="mb-4">
    @csrf
    <div class="mb-3">
        <label>Email yang digunakan saat booking</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <button class="btn btn-primary">Cek Status</button>
</form>

@if(isset($bookings))

@if($bookings->isEmpty())
<div class="alert alert-warning">
    Booking tidak ditemukan
</div>
@else
<div class="card">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->nama }}</td>
                    <td>{{ $booking->schedule->classModel->nama_kelas ?? '-' }}</td>
                    <td>{{ $booking->hari }}</td>
                    <td>
                        @if($booking->status == 'pending')
                        <span class="badge bg-warning">Pending</span>
                        @elseif($booking->status == 'diterima')
                        <span class="badge bg-success">Diterima</span>
                        @else
                        <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </td>
                    <td>{{ $booking->catatan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endif
@endsection