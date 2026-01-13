@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="container-fluid">

    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h3 class="fw-bold mb-1">Data Kelas</h3>
            <p class="text-muted mb-0">Kelola daftar kelas yang tersedia</p>
        </div>
    </div>

    <!-- Card -->
    <div class="card shadow-sm">
        <div class="card-body">

            <!-- Toolbar -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="card-title mb-0">Tabel Kelas</h5>
                <a href="{{ route('admin.classes.create') }}" class="btn btn-primary">
                    + Tambah Kelas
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
                            <th>Nama Kelas</th>
                            <th width="120">Level</th>
                            <th width="150">Durasi / Hari</th>
                            <th width="150">Paket</th>
                            <th width="220" class="text-end">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($classes as $class)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $class->nama_kelas }}</strong></td>

                            <td>
                                {{ ucfirst($class->level) ?? '-' }}
                            </td>

                            <td>
                                {{ $class->durasi ? $class->durasi . ' jam' : '-' }}
                            </td>

                            <td>
                                {{ $class->durasi_bulanan ? $class->durasi_bulanan . ' bulan' : '-' }}
                            </td>

                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">

                                    <button
                                        class="btn btn-outline-info btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailClass{{ $class->id }}">
                                        Detail
                                    </button>

                                    <a href="{{ route('admin.classes.edit', $class->id) }}"
                                        class="btn btn-outline-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.classes.destroy', $class->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kelas ini?')">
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
                                Data kelas belum tersedia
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
@foreach($classes as $class)
<div class="modal fade" id="detailClass{{ $class->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail Kelas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th width="160">Nama Kelas</th>
                        <td>{{ $class->nama_kelas }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $class->deskripsi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Level</th>
                        <td>{{ ucfirst($class->level) ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Durasi / Hari</th>
                        <td>{{ $class->durasi ? $class->durasi . ' jam' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Masa Aktif Paket</th>
                        <td>{{ $class->durasi_bulanan ? $class->durasi_bulanan . ' bulan' : '-' }}</td>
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