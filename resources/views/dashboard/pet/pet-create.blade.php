@extends('layouts.dashboard')

@section('title', 'Tambah Peliharaan')
@section('page-title', 'Tambah Peliharaan')

@section('content')

<div class="container-fluid">
    
    <!-- Tampilkan error jika ada -->
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!</strong> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Validasi Error:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('pets.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="animal_type_id" class="form-label">Jenis Hewan</label>
                    <select class="form-select @error('animal_type_id') is-invalid @enderror" 
                            id="animal_type_id" 
                            name="animal_type_id" 
                            required>
                        <option value="">-- Pilih Jenis --</option>
                        @foreach ($types as $type)
                            <option value="{{ $type['id'] }}" {{ old('animal_type_id') == $type['id'] ? 'selected' : '' }}>
                                {{ $type['name'] }}
                            </option>
                        @endforeach
                    </select>
                    @error('animal_type_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Hewan</label>
                    <input type="text" 
                           id="name"
                           name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="gender" class="form-label">Kelamin</label>
                    <select id="gender" 
                            name="gender" 
                            class="form-select @error('gender') is-invalid @enderror" 
                            required>
                        <option value="">-- Pilih Kelamin --</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Jantan</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Betina</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan
                    </button>
                    <a href="{{ route('pets.index') }}" class="btn btn-secondary">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection