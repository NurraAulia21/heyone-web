@extends('layouts.dashboard')

@section('title', 'Pet List')
@section('page-title', 'Pet List')

@section('content')
<div class="container-fluid">

    {{-- Style kecil khusus tampilan card --}}
    <style>
      /* Border bawaan dibuat lebih tegas; shadow ringan agar border tetap terlihat */
      .pet-card{
        border:2px solid #cfd8dc;          /* <— lebih gelap dari #e9ecef, lebih tegas */
        border-radius:1rem;
        box-shadow:0 1px 6px rgba(0,0,0,.04);
        transition:transform .15s ease, box-shadow .15s ease, border-color .15s ease;
        overflow:hidden;
        background:#fff;
      }
      .pet-card:hover{
        transform:translateY(-3px);
        box-shadow:0 12px 28px rgba(0,0,0,.15);
        border-color:#0d6efd;              /* highlight saat hover */
      }

      /* Area foto: tinggi seragam; gambar tidak terpotong */
      .pet-thumb{
        height:220px;
        display:flex; align-items:center; justify-content:center;
        background:#f8f9fa;
        border-bottom:1px solid #e3e7eb;   /* garis pemisah header-foto dan body */
        padding:8px;
      }
      .pet-thumb img{
        max-width:100%;
        max-height:100%;
        width:auto; height:auto;
        object-fit:contain;                /* gambar utuh */
        display:block;
      }
    </style>

    <!-- Header + Button Tambah -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Daftar Hewan Peliharaan</h4>
        <a href="{{ route('pets.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Data
        </a>
    </div>

    <!-- Card Grid -->
    <div class="row g-4">
        @forelse($pets as $pet)
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card pet-card h-100">
                    <!-- Foto Hewan -->
                    <div class="pet-thumb">
                        @if (!empty($pet->photo_url))
                            <img src="{{ $pet->photo_url }}" alt="Foto {{ $pet->name ?? 'Hewan' }}">
                        @else
                            <div class="text-muted d-flex flex-column align-items-center">
                                <i class="bi bi-image fs-1"></i>
                                <p class="mt-2 mb-0">Belum ada foto</p>
                            </div>
                        @endif
                    </div>

                    <!-- Detail Hewan -->
                    <div class="card-body">
                        <h5 class="fw-bold mb-2">{{ $pet->name }}</h5>
                        <p class="mb-1"><strong>ID Hewan:</strong> {{ $pet->id }}</p>
                        <p class="mb-1"><strong>ID Customer:</strong> {{ $pet->customer_id }}</p>
                        <p class="mb-1"><strong>ID Jenis Hewan:</strong> {{ $pet->animal_type_id }}</p>
                        <p class="mb-1"><strong>Kelamin:</strong> {{ ucfirst($pet->gender) }}</p>
                        <p class="mb-3"><strong>Tanggal Lahir:</strong> {{ $pet->birth_date }}</p>

                        <a href="{{ route('pets.edit', $pet->id) }}" class="btn btn-warning w-100">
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
