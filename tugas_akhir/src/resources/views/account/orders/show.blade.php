@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Detail Pesanan ' . $order->order_number)

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Detail Pesanan</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('account.orders.index') }}">Riwayat Pesanan</a></li>
            <li class="breadcrumb-item active">{{ $order->order_number }}</li>
        </ol>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            {{-- Kolom Kiri: Detail Produk & Pembayaran --}}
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
                                                <img src="{{ asset('storage/images/products/' . $product->image) }}"
                                                    onerror="this.onerror=null;this.src='https://placehold.co/100x100/e2e8f0/e2e8f0?text=No+Image';"
                                                    class="img-thumbnail" style="width: 60px;">
                                            </td>
                                            <td>
                                                {{ $product->name }} <br>
                                                <small class="text-muted">{{ $product->pivot->quantity }} x
                                                    Rp{{ number_format($product->pivot->price, 0, ',', '.') }}</small>
                                            </td>
                                            <td class="text-end">
                                                Rp{{ number_format($product->pivot->quantity * $product->pivot->price, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <hr>
                        <dl class="row">
                            <dt class="col-sm-8">Subtotal</dt>
                            <dd class="col-sm-4 text-end">Rp{{ number_format($order->subtotal, 0, ',', '.') }}</dd>

                            <dt class="col-sm-8">Ongkos Kirim</dt>
                            <dd class="col-sm-4 text-end">Rp{{ number_format($order->shipping_fee, 0, ',', '.') }}</dd>

                            <dt class="col-sm-8 border-top pt-2">Total Pembayaran</dt>
                            <dd class="col-sm-4 text-end border-top pt-2 fw-bold">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Info Pengiriman & Status --}}
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-info-circle me-1"></i> Informasi Pesanan</div>
                    <div class="card-body">
                        <p><strong>Nomor Pesanan:</strong><br>{{ $order->order_number }}</p>
                        <p><strong>Tanggal:</strong><br>{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
                        <p>
                            <strong>Status Pembayaran:</strong><br>
                            <span
                                class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-warning text-dark' }} fs-6">
                                {{ $order->payment_status == 'paid' ? 'Lunas' : 'Belum Dibayar' }}
                            </span>
                        </p>
                        <p class="mb-0">
                            <strong>Status Pesanan:</strong><br>
                            <span
                                class="badge {{ $order->status == 'completed' || $order->status == 'shipped' ? 'bg-success' : 'bg-info text-dark' }} fs-6">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>
                    </div>
                </div>
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-truck me-1"></i> Alamat Pengiriman</div>
                    <div class="card-body">
                        <p class="mb-1"><strong>{{ $order->name }}</strong></p>
                        <p class="mb-1">{{ $order->phone }}</p>
                        <p class="mb-0">{{ $order->address }}</p>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                @if (in_array($order->status, ['pending', 'processing']))
                    <div class="d-grid">
                        <form action="{{ route('account.orders.cancel', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100"
                                onclick="return confirm('Anda yakin ingin membatalkan pesanan ini?')">
                                <i class="fas fa-times-circle me-1"></i> Batalkan Pesanan
                            </button>
                        </form>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
