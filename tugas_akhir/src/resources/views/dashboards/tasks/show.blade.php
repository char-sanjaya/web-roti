@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Detail Tugas ' . $history->order->order_number)

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Detail Tugas</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.tasks.index') }}">Tugas</a></li>
            <li class="breadcrumb-item active">{{ $history->order->order_number }}</li>
        </ol>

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
            {{-- Kolom Kiri: Rincian Pesanan --}}
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-box-open me-1"></i> Rincian Produk dalam Pesanan</div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <tbody>
                                    @foreach ($history->order->products as $product)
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
                                            <td class="text-end">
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
                        <p class="mb-1"><strong>Penerima: {{ $history->order->name }}</strong></p>
                        <p class="mb-1">Telepon: {{ $history->order->phone }}</p>
                        <p class="mb-0">Alamat: {{ $history->order->address }}</p>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Info & Aksi --}}
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-info-circle me-1"></i> Informasi Tugas</div>
                    <div class="card-body">
                        <p><strong>Nomor Pesanan:</strong><br>{{ $history->order->order_number }}</p>
                        <p><strong>Pekerja:</strong><br>{{ $history->worker->user->name ?? 'N/A' }}</p>
                        <p class="mb-0">
                            <strong>Status Tugas Saat Ini:</strong><br>
                            @php
                                $statusClass = [
                                    'ongoing' => 'bg-info text-dark',
                                    'completed' => 'bg-success',
                                    'canceled' => 'bg-danger',
                                ];
                            @endphp
                            <span class="badge fs-6 {{ $statusClass[$history->status] ?? 'bg-secondary' }}">
                                {{ ucfirst($history->status) }}
                            </span>
                        </p>
                    </div>
                </div>

                {{-- Form Aksi untuk Admin atau Worker --}}
                <div class="card mb-4">
                    <div class="card-header"><i class="fas fa-edit me-1"></i> Aksi</div>
                    <div class="card-body">
                        @if (auth()->user()->role == 'admin')
                            {{-- Form untuk Admin bisa mengubah status apapun --}}
                            <form action="{{ route('dashboard.tasks.update', $history->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="status" class="form-label">Ubah Status Tugas</label>
                                    <select name="status" id="status" class="form-select">
                                        <option value="ongoing" @if ($history->status == 'ongoing') selected @endif>Ongoing
                                        </option>
                                        <option value="completed" @if ($history->status == 'completed') selected @endif>
                                            Completed</option>
                                        <option value="canceled" @if ($history->status == 'canceled') selected @endif>Canceled
                                        </option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="confirmation_status" class="form-label">Status Konfirmasi</label>
                                    <select name="confirmation_status" id="confirmation_status" class="form-select">
                                        <option value="pending" @if ($history->confirmation_status == 'pending') selected @endif>Pending
                                        </option>
                                        <option value="confirmed" @if ($history->confirmation_status == 'confirmed') selected @endif>
                                            Confirmed</option>
                                    </select>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        @elseif(auth()->user()->role == 'worker' && $history->status == 'ongoing')
                            {{-- Form untuk Worker hanya bisa menandai selesai --}}
                            <p>Jika pekerjaan telah selesai, silakan konfirmasi dengan menekan tombol di bawah.</p>
                            <form action="{{ route('dashboard.tasks.complete', $history->id) }}" method="POST">
                                @csrf
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success"
                                        onclick="return confirm('Anda yakin ingin menandai tugas ini sebagai selesai?')">
                                        <i class="fas fa-check-circle me-1"></i>
                                        Tandai Selesai
                                    </button>
                                </div>
                            </form>
                        @else
                            <p class="text-muted">Tidak ada aksi yang tersedia untuk status tugas saat ini.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
