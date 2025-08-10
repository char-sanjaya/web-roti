@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Manajemen Pekerja')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Manajemen Pekerja</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pekerja</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-users-cog me-1"></i>
                Data Semua Pekerja
            </div>
            <div class="card-body">
                {{-- Notifikasi --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Tombol Aksi --}}
                <a href="{{ route('dashboard.workers.create') }}" class="btn btn-primary mb-3">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Pekerja Baru
                </a>
                <button type="button" class="btn btn-info mb-3" data-bs-toggle="modal" data-bs-target="#promoteUserModal">
                    <i class="fas fa-user-tag me-1"></i>
                    Promosikan Pengguna
                </button>

                <div class="table-responsive">
                    <table id="workers-table" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pekerja</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th class="text-center">Status Ketersediaan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($workers as $worker)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $worker->user->name ?? 'N/A' }}</td>
                                    <td>{{ $worker->user->email ?? 'N/A' }}</td>
                                    <td>{{ $worker->user->phone ?? '-' }}</td>
                                    <td class="text-center">
                                        @php
                                            $statusClass = [
                                                'available' => 'bg-success',
                                                'unavailable' => 'bg-secondary',
                                                'working' => 'bg-warning text-dark',
                                            ];
                                        @endphp
                                        <span
                                            class="badge {{ $statusClass[$worker->availability_status] ?? 'bg-light text-dark' }}">
                                            {{ ucfirst($worker->availability_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('dashboard.workers.edit', $worker->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('dashboard.workers.destroy', $worker->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Anda yakin ingin menghapus pekerja ini? Pengguna terkait juga akan dihapus.')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data pekerja.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Promote User -->
    <div class="modal fade" id="promoteUserModal" tabindex="-1" aria-labelledby="promoteUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="promoteUserModalLabel">Promosikan Pengguna Menjadi Pekerja</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('dashboard.workers.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Pilih Pengguna</label>
                            <select name="user_id" id="user_id" class="form-select" required>
                                <option value="" disabled selected>-- Pilih Pengguna --</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Hanya pengguna dengan role "user" yang belum menjadi pekerja yang akan
                                tampil di sini.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Jadikan Pekerja</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
