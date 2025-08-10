@extends('dashboards.templates.base')

@section('title', 'Pengaturan Toko')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Pengaturan Toko</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">Pengaturan</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-cogs me-1"></i>
            Konfigurasi Umum
        </div>
        <div class="card-body">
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

            <form action="{{ route('dashboard.settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- Pengaturan Banner --}}
                <div class="mb-4">
                    <h5>Banner Toko</h5>
                    <div class="mb-3">
                        <label for="store_banner" class="form-label">Upload Banner 1 Baru (Opsional)</label>
                        <input type="file" name="store_banner" id="store_banner" class="form-control">
                        <div class="form-text">Rekomendasi ukuran: 1200x400 pixels. Format: JPG, PNG.</div>
                    </div>
                    @if(isset($settings['store_banner']) && $settings['store_banner']->value)
                        <div class="mb-3">
                            <label class="form-label">Banner 1 Saat Ini:</label><br>
                            <img src="{{ Storage::url($settings['store_banner']->value) }}" alt="Store Banner" class="img-thumbnail" style="max-width: 400px;">
                        </div>
                    @endif
                </div>

                <div class="mb-4">
                    <div class="mb-3">
                        <label for="store_banner_kedua" class="form-label">Upload Banner 2 Baru  (Opsional)</label>
                        <input type="file" name="store_banner_kedua" id="store_banner_kedua" class="form-control">
                        <div class="form-text">Rekomendasi ukuran: 1200x400 pixels. Format: JPG, PNG.</div>
                    </div>
                    @if(isset($settings['store_banner_kedua']) && $settings['store_banner_kedua']->value)
                        <div class="mb-3">
                            <label class="form-label">Banner 2 Saat Ini:</label><br>
                            <img src="{{ Storage::url($settings['store_banner_kedua']->value) }}" alt="Store Banner" class="img-thumbnail" style="max-width: 400px;">
                        </div>
                    @endif
                </div>

                <hr>

                {{-- Pengaturan Gratis Ongkir --}}
                <div class="mb-4">
                    <h5>Promo Gratis Ongkir</h5>
                    <div class="mb-3">
                        <label for="free_shipping_threshold" class="form-label">Minimal Pembelian untuk Gratis Ongkir</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="free_shipping_threshold" id="free_shipping_threshold" class="form-control" 
                                   value="{{ $settings['free_shipping_threshold']->value ?? 0 }}" min="0">
                        </div>
                        <div class="form-text">Isi dengan 0 jika tidak ada promo gratis ongkir.</div>
                    </div>
                </div>

                <div class="mb-4">
                    <h5>Ongkir per KM</h5>
                    <div class="mb-3">
                        <label for="shipping_cost" class="form-label">Ongkir per KM</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="shipping_cost" id="shipping_cost" class="form-control" 
                                   value="{{ $settings['shipping_cost']->value ?? 0 }}" min="0">
                        </div>
                        <div class="form-text">Isi jarak ongkos kirim per km</div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>
                    Simpan Pengaturan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
