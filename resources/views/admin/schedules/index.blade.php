@extends('layouts.app')

@section('title', 'Data Jadwal')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-1">Data Jadwal</h3>
            <p class="text-muted mb-0">Kelola jadwal kelas yang tersedia</p>
        </div>
    </div>

    <!-- Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <!-- Toolbar -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title mb-0">Tabel Jadwal</h5>
                <a href="{{ route('admin.schedules.create') }}" class="btn btn-primary">
                    + Tambah Jadwal
                </a>
            </div>

            <!-- Alert -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="myTable">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Kelas</th>
                            <th width="120">Hari</th>
                            <th width="180">Jam</th>
                            <th width="100">Kuota</th>
                            <th width="220" class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($schedules as $schedule)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>
                                    {{ $schedule->classModel->nama_kelas ?? '-' }}
                                </strong>
                                <br>
                                <small class="text-muted">
                                    Durasi: {{ $schedule->classModel->durasi ?? 0 }} jam
                                </small>
                            </td>

                            <td>
                                <span class="badge bg-secondary text-capitalize">
                                    {{ $schedule->hari }}
                                </span>
                            </td>

                            <td>
                                {{ $schedule->jam_mulai }} - {{ $schedule->jam_selesai }}
                            </td>

                            <td>
                                <span class="badge bg-info">
                                    {{ $schedule->kuota }}
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">

                                    <button
                                        class="btn btn-outline-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailSchedule{{ $schedule->id }}">
                                        Detail
                                    </button>

                                    <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                       class="btn btn-outline-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.schedules.destroy', $schedule->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Data jadwal belum tersedia
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

{{-- ================= MODAL DETAIL ================= --}}
@foreach ($schedules as $schedule)
<div class="modal fade" id="detailSchedule{{ $schedule->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="150">Kelas</th>
                        <td>{{ $schedule->classModel->nama_kelas ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Level</th>
                        <td>{{ $schedule->classModel->level ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Hari</th>
                        <td class="text-capitalize">{{ $schedule->hari }}</td>
                    </tr>
                    <tr>
                        <th>Jam</th>
                        <td>{{ $schedule->jam_mulai }} - {{ $schedule->jam_selesai }}</td>
                    </tr>
                    <tr>
                        <th>Durasi</th>
                        <td>{{ $schedule->classModel->durasi ?? 0 }} jam</td>
                    </tr>
                    <tr>
                        <th>Kuota</th>
                        <td>{{ $schedule->kuota }}</td>
                    </tr>
                    <tr>
                        <th>Total Booking</th>
                        <td>
                            <span class="badge bg-success">
                                {{ $schedule->bookings->count() ?? 0 }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>
@endforeach
@endsection
