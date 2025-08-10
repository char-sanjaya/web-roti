@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Detail Pesanan</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.orders.index') }}">Pesanan</a></li>
            <li class="breadcrumb-item active">{{ $order->order_number }}</li>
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
            {{-- Kolom Kiri: Rincian Produk & Pengiriman --}}
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-box-open me-1"></i> Rincian Produk</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    @foreach ($order->products as $product)
                                        <tr>
                                            <td>
                                                <img src="{{ $product->image_url }}"
                                                    onerror="this.onerror=null;this.src='https://placehold.co/100x100/e2e8f0/e2e8f0?text=No+Image';"
                                                    class="img-thumbnail" style="width: 60px;">
                                            </td>
                                            <td>
                                                {{ $product->name }} <br>
                                                <small class="text-muted">{{ $product->pivot->quantity }} x
                                                    Rp{{ number_format($product->pivot->price, 0, ',', '.') }}</small>
                                            </td>
                                            <td class="text-end fw-bold">
                                                Rp{{ number_format($product->pivot->quantity * $product->pivot->price, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-truck me-1"></i> Alamat Pengiriman</div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Penerima: {{ $order->name }}</strong></p>
                        <p class="mb-1">Telepon: {{ $order->phone }}</p>
                        <p class="mb-0">Alamat: {{ $order->address }}</p>
                    </div>
                </div>
               
            </div>

            {{-- Kolom Kanan: Info & Aksi --}}
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-info-circle me-1"></i> Informasi Pesanan</div>
                    <div class="card-body">
                        <p><strong>Nomor Pesanan:</strong><br>{{ $order->order_number }}</p>
                        <p><strong>Tanggal Transaksi:</strong><br>{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
                        <p style="color: red;"><strong>Harus Diterima pada Tanggal:</strong><br>{{ 
                            $order->order_date ? $order->order_date->translatedFormat('d F Y') : 'Tidak ditentukan'
                         }}</p>
                        <p><strong>Status Pembayaran:</strong><br><span
                                class="badge bg-success">{{ ucfirst($order->payment_status) }}</span></p>
                        <p class="mb-0"><strong>Status Pesanan:</strong><br><span
                                class="badge bg-info text-dark">{{ ucfirst($order->status) }}</span></p>
                    </div>
                </div>
                {{-- =================================================================== --}}
                {{-- ======================= FORM BARU DI SINI ======================= --}}
                {{-- =================================================================== --}}
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-edit me-1"></i> Ubah Status Pesanan</div>
                    <div class="card-body">
                        <form action="{{ route('dashboard.orders.updateStatus', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="status" class="form-label">Pilih Status Baru</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="pending" @if ($order->status == 'pending') selected @endif>Pending
                                    </option>
                                    <option value="processing" @if ($order->status == 'processing') selected @endif>Processing
                                    </option>
                                    <option value="shipped" @if ($order->status == 'shipped') selected @endif>Shipped
                                    </option>
                                    <option value="completed" @if ($order->status == 'completed') selected @endif>Completed
                                    </option>
                                    <option value="canceled" @if ($order->status == 'canceled') selected @endif>Canceled
                                    </option>
                                    <option value="refunded" @if ($order->status == 'refunded') selected @endif>Refunded
                                    </option>
                                </select>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Update Status</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-users-cog me-1"></i> Penugasan Pekerja</div>
                    <div class="card-body">
                        @if ($worker)
                            <p>Tugas ini sedang dikerjakan oleh:</p>
                            <h5 class="mb-0">{{ $worker->worker->user->name ?? 'N/A' }}</h5>
                        @else
                            <p>Tugas ini belum ditugaskan ke pekerja manapun.</p>
                            <form action="{{ route('dashboard.orders.setWorker', $order->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="worker_id" class="form-label">Pilih Pekerja yang Tersedia</label>
                                    <select name="worker_id" id="worker_id" class="form-select" required>
                                        <option value="" disabled selected>-- Pilih Pekerja --</option>
                                        @foreach ($workers as $available_worker)
                                            <option value="{{ $available_worker->id }}">
                                                {{ $available_worker->user->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Tugaskan Pekerja</button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
