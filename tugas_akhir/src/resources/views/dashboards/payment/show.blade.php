@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Detail Pembayaran')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Detail Pembayaran</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.payments.index') }}">Pembayaran</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <div class="row">
            {{-- Kolom Kiri: Detail Pembayaran --}}
            <div class="col-lg-7">
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-receipt me-1"></i> Rincian Pembayaran</div>
                    <div class="card-body">
                        <dl class="row">
                            <dt class="col-sm-4">ID Transaksi</dt>
                            <dd class="col-sm-8">{{ $payment->transaction_id ?? 'N/A' }}</dd>

                            <dt class="col-sm-4">Nomor Pesanan</dt>
                            <dd class="col-sm-8">
                                <a
                                    href="{{ route('dashboard.orders.detail', $payment->order->id) }}">{{ $payment->order->order_number ?? 'N/A' }}</a>
                            </dd>

                            <dt class="col-sm-4">Tanggal Pembayaran</dt>
                            <dd class="col-sm-8">{{ $payment->payment_date->translatedFormat('d F Y, H:i:s') }}</dd>

                            <dt class="col-sm-4">Metode Pembayaran</dt>
                            <dd class="col-sm-8 text-uppercase">{{ $payment->payment_method }}</dd>

                            <dt class="col-sm-4">Jumlah</dt>
                            <dd class="col-sm-8 fw-bold">Rp{{ number_format($payment->payment_amount, 0, ',', '.') }}</dd>

                            <dt class="col-sm-4">Status</dt>
                            <dd class="col-sm-8">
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
                            </dd>
                        </dl>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-code me-1"></i> Detail Raw (JSON)</div>
                    <div class="card-body">
                        <pre
                            style="white-space: pre-wrap; word-wrap: break-word; background-color: #f8f9fa; padding: 1rem; border-radius: .25rem;"><code>{{ json_encode($payment->payment_details, JSON_PRETTY_PRINT) }}</code></pre>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Aksi --}}
            <div class="col-lg-5">
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-edit me-1"></i> Update Status Manual</div>
                    <div class="card-body">
                        <p>Gunakan form ini hanya jika status pembayaran tidak terupdate secara otomatis oleh webhook.</p>
                        <form action="{{ route('dashboard.payments.updateStatus', $payment->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="payment_status" class="form-label">Ubah Status Menjadi</label>
                                <select name="payment_status" id="payment_status" class="form-select">
                                    <option value="pending" @if ($payment->payment_status == 'pending') selected @endif>Pending
                                    </option>
                                    <option value="success" @if ($payment->payment_status == 'success') selected @endif>Success
                                        (Lunas)</option>
                                    <option value="failed" @if ($payment->payment_status == 'failed') selected @endif>Failed</option>
                                </select>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary"
                                    onclick="return confirm('Anda yakin ingin mengubah status pembayaran ini secara manual?')">Update
                                    Status</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
