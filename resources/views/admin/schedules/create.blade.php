@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <h5 class="card-title mb-4">Tambah Jadwal</h5>

            <form action="{{ route('admin.schedules.store') }}" method="POST">
                @csrf

                {{-- Pilih Kelas --}}
                <div class="mb-3">
                    <label class="form-label">Kelas</label>
                    <select
                        name="class_model_id"
                        class="form-select @error('class_model_id') is-invalid @enderror">

                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}"
                                {{ old('class_model_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->nama_kelas }} ({{ $class->durasi }} jam)
                            </option>
                        @endforeach
                    </select>

                    @error('class_model_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Hari --}}
                <div class="mb-3">
                    <label class="form-label">Hari</label>
                    <select
                        name="hari"
                        class="form-select @error('hari') is-invalid @enderror">

                        <option value="">-- Pilih Hari --</option>
                        @foreach ([
                            'senin','selasa','rabu','kamis','jumat','sabtu','minggu'
                        ] as $hari)
                            <option value="{{ $hari }}"
                                {{ old('hari') == $hari ? 'selected' : '' }}>
                                {{ ucfirst($hari) }}
                            </option>
                        @endforeach
                    </select>

                    @error('hari')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jam Mulai --}}
                <div class="mb-3">
                    <label class="form-label">Jam Mulai</label>
                    <input
                        type="time"
                        name="jam_mulai"
                        class="form-control @error('jam_mulai') is-invalid @enderror"
                        value="{{ old('jam_mulai') }}">

                    @error('jam_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Info Jam Selesai --}}
                <div class="alert alert-info small">
                    <strong>Catatan:</strong><br>
                    Jam selesai akan dihitung otomatis berdasarkan
                    <strong>durasi kelas</strong>.
                </div>

                {{-- Kuota --}}
                <div class="mb-3">
                    <label class="form-label">Kuota</label>
                    <input
                        type="number"
                        name="kuota"
                        min="1"
                        class="form-control @error('kuota') is-invalid @enderror"
                        value="{{ old('kuota', 10) }}">

                    @error('kuota')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol --}}
                <div class="d-flex gap-2">
                    <button class="btn btn-primary">
                        Simpan
                    </button>
                    <a href="{{ route('admin.schedules.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
