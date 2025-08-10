@extends('dashboards.templates.base') {{-- Sesuaikan dengan path layout utama Anda --}}

@section('title', 'Manajemen Produk')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Manajemen Produk</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Produk</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-table me-1"></i>
                Data Semua Produk
            </div>
            <div class="card-body">
                {{-- Notifikasi --}}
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

                {{-- Tombol Tambah Produk mengarah ke halaman create --}}
                <a href="{{ route('dashboard.products.create') }}" class="btn btn-primary mb-3">
                    <i class="fas fa-plus me-1"></i>
                    Tambah Produk Baru
                </a>

                <div class="table-responsive">
                    <table id="products-table" class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Harga</th>
                                <th class="text-center">Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <img src="{{ $product->image_url }}"
                                            onerror="this.onerror=null;this.src='https://placehold.co/100x100/e2e8f0/e2e8f0?text=No+Image';"
                                            alt="{{ $product->name }}" class="img-thumbnail" style="width: 80px;">
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <span
                                            class="badge {{ $product->quantity > 10 ? 'bg-success' : ($product->quantity > 0 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $product->quantity }}
                                        </span>
                                    </td>
                                    <td>
                                        {{-- Tombol Edit mengarah ke halaman edit --}}
                                        <a href="{{ route('dashboard.products.edit', $product->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        {{-- Form untuk Hapus --}}
                                        <form action="{{ route('dashboard.products.destroy', $product->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{-- Link Paginasi --}}
                <div class="mt-3">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Inisialisasi DataTables jika Anda ingin menggunakannya --}}
    {{-- Pastikan Anda sudah menyertakan library DataTables di layout utama --}}
    <script>
        // Gunakan event DOMContentLoaded untuk memastikan semua elemen sudah dimuat
        window.addEventListener('DOMContentLoaded', event => {
            const datatablesSimple = document.getElementById('products-table');
            if (datatablesSimple) {
                // Inisialisasi Datatables. Jika Anda menggunakan paginasi Laravel, 
                // Anda mungkin ingin menonaktifkan paginasi bawaan Datatables.
                new simpleDatatables.DataTable(datatablesSimple, {
                    // paging: false, // Uncomment jika ingin mematikan paginasi Datatables
                    // searching: false // Uncomment jika ingin mematikan fitur search
                });
            }
        });
    </script>
@endpush
