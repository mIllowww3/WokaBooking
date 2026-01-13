@extends('layouts.app')

@section('title', 'Daftar Kelas | Woka')

@section('content')
    <div class="container-fluid px-4">

        <h5 class="mb-3 fw-bold text-primary">Daftar Kelas</h5>

        <div class="row g-3">
            @forelse ($classes as $class)
                <div class="col-md-4 d-flex">
                    <div class="card w-100 shadow-sm border-0 rounded-3 d-flex flex-column small">

                        <!-- HEADER -->
                        <div class="card-header bg-primary text-white text-center py-2 fw-semibold">
                            {{ $class->nama_kelas }}
                        </div>

                        <!-- BODY -->
                        <div class="card-body d-flex flex-column p-3">

                            <!-- DESKRIPSI -->
                            <p class="text-muted mb-2" style="min-height: 48px; font-size: 0.85rem;">
                                {{ Str::limit($class->deskripsi, 90) ?? '-' }}
                            </p>

                            <!-- INFO -->
                            <ul class="list-unstyled mb-3" style="font-size: 0.85rem;">
                                <li class="d-flex align-items-center mb-1">
                                    <span class="me-2 text-primary" style="width:18px">
                                        <i class="bi bi-bar-chart-fill"></i>
                                    </span>
                                    <span>
                                        <strong>Level:</strong> {{ ucfirst($class->level) ?? '-' }}
                                    </span>
                                </li>

                                <li class="d-flex align-items-center mb-1">
                                    <span class="me-2 text-primary" style="width:18px">
                                        <i class="bi bi-clock-fill"></i>
                                    </span>
                                    <span>
                                        <strong>Durasi:</strong>
                                        {{ $class->durasi ? $class->durasi . ' jam / hari' : '-' }}
                                    </span>
                                </li>

                                <li class="d-flex align-items-center">
                                    <span class="me-2 text-primary" style="width:18px">
                                        <i class="bi bi-box-seam-fill"></i>
                                    </span>
                                    <span>
                                        <strong>Paket:</strong>
                                        {{ $class->durasi_bulanan ? $class->durasi_bulanan . ' bulan' : '-' }}
                                    </span>
                                </li>
                            </ul>

                            <!-- BUTTON -->
                            <div class="mt-auto text-center">
                                <button class="btn btn-outline-primary btn-sm px-3" data-bs-toggle="modal"
                                    data-bs-target="#detailModal{{ $class->id }}">
                                    Detail
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- MODAL DETAIL -->
                <div class="modal fade" id="detailModal{{ $class->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-md">
                        <div class="modal-content border-0 shadow-sm">

                            <div class="modal-header bg-primary text-white py-2">
                                <h6 class="modal-title fw-semibold mb-0">
                                    {{ $class->nama_kelas }}
                                </h6>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body small">
                                <table class="table table-borderless mb-0">
                                    <tr>
                                        <th width="130">Deskripsi</th>
                                        <td>{{ $class->deskripsi ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Level</th>
                                        <td>{{ ucfirst($class->level) ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Durasi</th>
                                        <td>{{ $class->durasi ? $class->durasi . ' jam / hari' : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Paket</th>
                                        <td>{{ $class->durasi_bulanan ? $class->durasi_bulanan . ' bulan' : '-' }}</td>
                                    </tr>
                                </table>
                            </div>

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-warning text-center small">
                        Tidak ada kelas tersedia.
                    </div>
                </div>
            @endforelse
        </div>

    </div>
@endsection