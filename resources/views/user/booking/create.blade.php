@extends('layouts.app')

@section('title', 'Booking Kelas | Woka')

@section('content')
    <div class="container mt-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-0">Form Booking Kelas Woka</h3>
                <small class="text-muted">Silakan pilih kelas dan jadwal yang tersedia</small>
            </div>
            <div class="text-end">
                <strong>{{ auth()->user()->name ?? '-' }}</strong><br>
                <small class="text-muted">{{ auth()->user()->email ?? '-' }}</small>
            </div>
        </div>

        {{-- SUCCESS --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- ERROR GLOBAL (RULE BOOKING) --}}
        @if ($errors->has('booking'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ $errors->first('booking') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        <!-- FORM -->
        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('user.booking.store') }}" method="POST">
                    @csrf

                    {{-- PILIH JADWAL --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Kelas & Jadwal</label>
                        <select name="schedule_id" class="form-select @error('schedule_id') is-invalid @enderror">

                            <option value="">-- Pilih Jadwal --</option>

                            @foreach ($schedules as $schedule)
                                <option value="{{ $schedule->id }}" {{ old('schedule_id') == $schedule->id ? 'selected' : '' }}>
                                    {{ $schedule->classModel->nama_kelas ?? '-' }}
                                    {{ $schedule->hari }}
                                    ({{ $schedule->jam_mulai }} - {{ $schedule->jam_selesai }})
                                </option>
                            @endforeach
                        </select>

                        @error('schedule_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- NO HP --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                            value="{{ old('no_hp') }}" placeholder="Contoh: 08xxxxxxxxxx">

                        @error('no_hp')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- TOMBOL --}}
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary">
                            Booking Sekarang
                        </button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection