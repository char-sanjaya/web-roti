@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Manajemen Pesanan')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Manajemen Pesanan</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Pesanan</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-receipt me-1"></i>
                Data Semua Pesanan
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
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status Pembayaran</th>
                                <th class="text-center">Status Pesanan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($orders as $order)
                                <tr>
                                    <td>
                                        <span class="fw-bold">{{ $order->order_number }}</span>
                                    </td>
                                    <td>{{ $order->name }}</td>
                                    <td>{{ $order->created_at->translatedFormat('d M Y, H:i') }}</td>
                                    <td class="text-end">Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        @php
                                            $paymentStatusClass = [
                                                'paid' => 'bg-success',
                                                'unpaid' => 'bg-warning text-dark',
                                                'failed' => 'bg-danger',
                                            ];
                                        @endphp
                                        <span
                                            class="badge {{ $paymentStatusClass[$order->payment_status] ?? 'bg-secondary' }}">
                                            {{ $paymentStatusText[$order->payment_status] ?? ucfirst($order->payment_status) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $orderStatusClass = [
                                                'pending' => 'bg-secondary',
                                                'processing' => 'bg-info text-dark',
                                                'shipped' => 'bg-primary',
                                                'completed' => 'bg-success',
                                                'canceled' => 'bg-danger',
                                            ];
                                        @endphp
                                        <span class="badge {{ $orderStatusClass[$order->status] ?? 'bg-light text-dark' }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('dashboard.orders.detail', $order->id) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        Belum ada pesanan yang masuk.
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
