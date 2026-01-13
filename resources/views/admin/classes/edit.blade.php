@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4">Edit Kelas</h5>

                <form action="{{ route('admin.classes.update', $class->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Nama Kelas --}}
                    <div class="mb-3">
                        <label class="form-label">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control @error('nama_kelas') is-invalid @enderror"
                            value="{{ old('nama_kelas', $class->nama_kelas) }}">

                        @error('nama_kelas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" rows="3"
                            class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $class->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Level --}}
                    <div class="mb-3">
                        <label class="form-label">Level</label>
                        <select name="level" class="form-select @error('level') is-invalid @enderror">

                            <option value="">-- Pilih Level --</option>
                            <option value="beginner" {{ old('level', $class->level) == 'beginner' ? 'selected' : '' }}>
                                Beginner
                            </option>
                            <option value="intermediate" {{ old('level', $class->level) == 'intermediate' ? 'selected' : '' }}>
                                Intermediate
                            </option>
                            <option value="advanced" {{ old('level', $class->level) == 'advanced' ? 'selected' : '' }}>
                                Advanced
                            </option>
                        </select>

                        @error('level')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Durasi Belajar --}}
                    <div class="mb-3">
                        <label class="form-label">Durasi Belajar (jam / hari)</label>
                        <input type="number" min="1" name="durasi"
                            class="form-control @error('durasi') is-invalid @enderror"
                            value="{{ old('durasi', $class->durasi) }}">

                        @error('durasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Masa Aktif Paket --}}
                    <div class="mb-3">
                        <label class="form-label">Masa Aktif Paket (bulan)</label>
                        <input type="number" min="1" name="durasi_bulanan"
                            class="form-control @error('durasi_bulanan') is-invalid @enderror"
                            value="{{ old('durasi_bulanan', $class->durasi_bulanan) }}">

                        @error('durasi_bulanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>
                        <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">
                            Batal
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection