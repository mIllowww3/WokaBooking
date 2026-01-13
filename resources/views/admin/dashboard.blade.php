@extends('layouts.app')

@section('title', 'Dashboard Admin | Woka Booking')

@section('content')

<div class="container-fluid">

  <!-- LEFT: Toggle + Greeting -->
  <div class="d-flex align-items-center gap-3 mb-3">
    <ul class="navbar-nav d-block d-xl-none">
      <li class="nav-item">
        <a
          class="nav-link sidebartoggler nav-icon-hover"
          id="headerCollapse"
          href="javascript:void(0)">
          <i class="ti ti-menu-2"></i>
        </a>
      </li>
    </ul>

    <div>
      <h5 class="fw-bold mb-0">
        Halo, {{ auth()->user()->name }} 👋
      </h5>
      <small class="text-muted">
        Selamat datang di Dashboard Woka Academy
      </small>
    </div>
  </div>

  <!-- STATISTIK -->
  <div class="row g-3">

    <!-- Total Booking -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm">
        <div class="card-body d-flex align-items-center">
          <div class="me-3">
            <iconify-icon
              icon="solar:layers-minimalistic-bold-duotone"
              class="fs-8 text-primary"></iconify-icon>
          </div>
          <div>
            <h4 class="mb-0">{{ $totalBooking ?? 0 }}</h4>
            <small class="text-muted">Total Booking</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Booking Pending -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm">
        <div class="card-body d-flex align-items-center">
          <div class="me-3">
            <iconify-icon
              icon="solar:hourglass-bold-duotone"
              class="fs-8 text-warning"></iconify-icon>
          </div>
          <div>
            <h4 class="mb-0">{{ $pendingBooking ?? 0 }}</h4>
            <small class="text-muted">Booking Pending</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Booking Diterima -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm">
        <div class="card-body d-flex align-items-center">
          <div class="me-3">
            <iconify-icon
              icon="solar:check-circle-bold-duotone"
              class="fs-8 text-success"></iconify-icon>
          </div>
          <div>
            <h4 class="mb-0">{{ $acceptedBooking ?? 0 }}</h4>
            <small class="text-muted">Booking Diterima</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Total Kelas -->
    <div class="col-lg-3 col-md-6">
      <div class="card shadow-sm">
        <div class="card-body d-flex align-items-center">
          <div class="me-3">
            <iconify-icon
              icon="solar:book-bold-duotone"
              class="fs-8 text-info"></iconify-icon>
          </div>
          <div>
            <h4 class="mb-0">{{ $totalClass ?? 0 }}</h4>
            <small class="text-muted">Total Kelas</small>
          </div>
        </div>
      </div>
    </div>

  </div>
  <!-- END STATISTIK -->


  <!-- BOOKING TERBARU -->
  <div class="row mt-3">
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-body">

          <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Booking Terbaru</h5>
            <a
              href="{{ route('admin.booking.index') }}"
              class="btn btn-sm btn-primary">
              Lihat Semua
            </a>
          </div>

          <div class="table-responsive">
            <table class="table table-bordered align-middle" id="myTable">
              <thead class="table-light">
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Kelas</th>
                  <th>Hari</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($latestBookings ?? [] as $booking)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $booking->nama }}</td>
                  <td>{{ $booking->schedule->classModel->nama_kelas ?? '-' }}</td>
                  <td>{{ $booking->schedule->hari ?? '-' }}</td>
                  <td>
                    <span class="badge{{ $booking->status === 'pending' ? 'bg-warning' :($booking->status === 'diterima' ? 'bg-success' : 'bg-danger') }}">
                    {{ ucfirst($booking->status) }}
                    </span>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-3">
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
  </div>
  <!-- END BOOKING TERBARU -->

</div>

@endsection