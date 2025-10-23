@extends('layouts.dashboard')

@section('title', 'Pet List')
@section('page-title', 'Pet List')

@section('content')
<div class="container-fluid">

    <!-- Header + Button Tambah -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Daftar Hewan Peliharaan</h4>
        <a href="#" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Data
        </a>
    </div>

    <!-- Card Grid -->
    <div class="row">
        @forelse($pets as $pet)
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <!-- Foto Hewan -->
                <div class="card-img-top text-center bg-light" style="height: 200px; display:flex; justify-content:center; align-items:center;">
                    @if($pet->photo)
                        <img src="{{ asset('storage/' . $pet->photo) }}" alt="{{ $pet->name }}" class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
                    @else
                        <div class="text-muted">
                            <i class="bi bi-image fs-1"></i>
                            <p class="mt-2 mb-0">Belum ada foto</p>
                        </div>
                    @endif
                </div>

                <!-- Detail Hewan -->
                <div class="card-body">
                    <h5 class="fw-bold">{{ $pet->name }}</h5>
                    <p class="mb-1"><strong>ID Hewan:</strong> {{ $pet->id }}</p>
                    <p class="mb-1"><strong>ID Customer:</strong> {{ $pet->customer_id }}</p>
                    <p class="mb-1"><strong>ID Jenis Hewan:</strong> {{ $pet->animal_type_id }}</p>
                    <p class="mb-1"><strong>Kelamin:</strong> {{ ucfirst($pet->gender) }}</p>
                    <p class="mb-3"><strong>Tanggal Lahir:</strong> {{ $pet->birth_date }}</p>

                    <!-- <a href="{{ route('hewan.edit', $pet->id) }}" class="btn btn-warning w-100">
                        <i class="bi bi-pencil-square me-1"></i> Edit
                    </a> -->
                    
                    <a href="#" class="btn btn-warning w-100">
                        <i class="bi bi-pencil-square me-1"></i> Edit
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-3">Belum ada data hewan peliharaan</p>
            </div>
        </div>
        @endforelse
    </div>

</div>
@endsection
