@extends('layouts.app')

@section('title', 'Data Booking')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-1">Data Booking</h3>
            <p class="text-muted mb-0">Daftar booking yang masuk dari user</p>
        </div>
    </div>

    <!-- Alert -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="myTable">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Kelas</th>
                            <th width="140">Hari</th>
                            <th width="120">Status</th>
                            <th width="200" class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($bookings as $booking)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $booking->nama }}</strong>
                            </td>
                            <td>{{ $booking->email }}</td>
                            <td>{{ $booking->no_hp }}</td>
                            <td>{{ $booking->schedule->classModel->nama_kelas ?? '-' }}</td>
                            <td>{{ $booking->schedule->hari }}</td>

                            <!-- Status -->
                            <td>
                                @if ($booking->status === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                                @elseif ($booking->status === 'diterima')
                                <span class="badge bg-success">Diterima</span>
                                @elseif ($booking->status === 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                                @else
                                <span class="badge bg-secondary">-</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="text-end">
                                @if ($booking->status === 'pending')
                                <div class="d-flex justify-content-end gap-2">

                                    <!-- Terima -->
                                    <form action="{{ route('admin.booking.update', $booking->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="diterima">
                                        <button class="btn btn-outline-success btn-sm">
                                            Terima
                                        </button>
                                    </form>

                                    <!-- Tolak -->
                                    <form action="{{ route('admin.booking.update', $booking->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="ditolak">
                                        <button class="btn btn-outline-danger btn-sm">
                                            Tolak
                                        </button>
                                    </form>

                                </div>
                                @elseif ($booking->status === 'diterima' || $booking->status === 'ditolak')
                                <span class="badge bg-secondary">
                                    Selesai
                                </span>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Belum ada data booking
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