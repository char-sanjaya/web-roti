@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Manajemen Pembayaran')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Manajemen Pembayaran</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pembayaran</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-credit-card me-1"></i>
                Data Semua Pembayaran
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
                                <th>ID Transaksi</th>
                                <th>No. Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Tanggal Pembayaran</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-center">Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $payment)
                                <tr>
                                    <td>
                                        <span
                                            class="fw-bold">{{ $payment->transaction_id ?? $payment->order->order_number }}</span>
                                    </td>
                                    <td>{{ $payment->order->order_number ?? 'N/A' }}</td>
                                    <td>{{ $payment->order->user->name ?? 'N/A' }}</td>
                                    <td>{{ $payment->payment_date->translatedFormat('d M Y, H:i') }}</td>
                                    <td class="text-end">Rp{{ number_format($payment->payment_amount, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @php
                                            $statusClass = [
                                                'pending' => 'bg-warning text-dark',
                                                'success' => 'bg-success',
                                                'failed' => 'bg-danger',
                                            ];
                                        @endphp
                                        <span class="badge {{ $statusClass[$payment->payment_status] ?? 'bg-secondary' }}">
                                            {{ ucfirst($payment->payment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('dashboard.payments.show', $payment->id) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        Belum ada data pembayaran.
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
