@extends('dashboards.templates.base')

@section('title', 'Edit Pekerja')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Edit Pekerja</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('dashboard.workers.index') }}">Pekerja</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user-edit me-1"></i>
                Edit Data: {{ $worker->user->name }}
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('dashboard.workers.update', $worker->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control"
                            value="{{ old('name', $worker->user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">No HP</label>
                        <input type="number" name="phone" id="phone" class="form-control"
                            value="{{ old('phone', $worker->user->phone) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control"
                            value="{{ old('email', $worker->user->email) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="availability_status" class="form-label">Status Ketersediaan</label>
                        <select name="availability_status" id="availability_status" class="form-select" required>
                            <option value="available" @if (old('availability_status', $worker->availability_status) == 'available') selected @endif>Available</option>
                            <option value="unavailable" @if (old('availability_status', $worker->availability_status) == 'unavailable') selected @endif>Unavailable
                            </option>
                            <option value="working" @if (old('availability_status', $worker->availability_status) == 'working') selected @endif>Working</option>
                        </select>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Simpan
                            Perubahan</button>
                        <a href="{{ route('dashboard.workers.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
