@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Riwayat Tugas')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Riwayat Tugas</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Tugas</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-tasks me-1"></i>
                Data Semua Tugas yang Ditugaskan
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Pesanan</th>
                                <th>Tanggal Penugasan</th>
                                <th>Pelanggan</th>
                                @if (auth()->user()->role == 'admin')
                                    <th>Pekerja</th>
                                @endif
                                <th class="text-center">Status Tugas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($histories as $history)
                                {{-- Memastikan relasi order dan worker tidak null untuk menghindari error --}}
                                @continue(!$history->order || !$history->worker)
                                <tr>
                                    <td>
                                        <span class="fw-bold">{{ $history->order->order_number }}</span>
                                    </td>
                                    <td>{{ $history->created_at->translatedFormat('d M Y, H:i') }}</td>
                                    <td>{{ $history->order->name }}</td>
                                    @if (auth()->user()->role == 'admin')
                                        <td>{{ $history->worker->user->name ?? 'N/A' }}</td>
                                    @endif
                                    <td class="text-center">
                                        @php
                                            $statusClass = [
                                                'ongoing' => 'bg-info text-dark',
                                                'completed' => 'bg-success',
                                                'canceled' => 'bg-danger',
                                            ];
                                        @endphp
                                        <span class="badge {{ $statusClass[$history->status] ?? 'bg-secondary' }}">
                                            {{ ucfirst($history->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('dashboard.tasks.show', $history->id) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role == 'admin' ? '6' : '5' }}"
                                        class="text-center py-4">
                                        Tidak ada riwayat tugas yang ditemukan.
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
