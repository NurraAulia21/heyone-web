@extends('layouts.dashboard')

@section('title', 'Pilih Klinik')
@section('page-title', 'Booking Appointment - Pilih Klinik')

@section('content')
<div class="container-fluid">

    <style>
        .clinic-card {
            border: 2px solid #e9ecef;
            border-radius: 1rem;
            transition: all 0.3s ease;
            overflow: hidden;
            background: #fff;
            cursor: pointer;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .clinic-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.1);
            border-color: #667eea;
        }
        
        /* ✅ Logo container dengan ukuran tetap */
        .clinic-logo {
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-bottom: 2px solid #e9ecef;
            padding: 1.5rem;
        }
        
        /* ✅ Logo image dengan size maksimal */
        .clinic-logo img {
            max-width: 160px;
            max-height: 160px;
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }
        
        /* ✅ Fallback icon size */
        .clinic-logo i {
            font-size: 4rem;
        }
        
        .clinic-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.35rem 0.85rem;
            border-radius: 1rem;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        /* ✅ Card body flex untuk spacing konsisten */
        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 1.25rem;
        }
        
        /* ✅ Button Google Maps di dalam card body */
        .btn-google-maps {
            margin-top: auto;
            padding-top: 1rem;
        }
        
        .card-footer {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-top: 2px solid #e9ecef;
            padding: 0.875rem 1.25rem;
        }
    </style>

    <!-- Header -->
    <div class="mb-4">
        <h4 class="fw-bold mb-2">Pilih Klinik Hewan</h4>
        <p class="text-muted">Silakan pilih klinik tempat Anda ingin membuat janji temu</p>
    </div>

    <!-- Alert -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Clinic Grid -->
    <div class="row g-4">
        @forelse($clinics as $clinic)
            @php
                $clinicObj = is_object($clinic) ? $clinic : (object) $clinic;
            @endphp
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card clinic-card">
                    <!-- Logo -->
                    <!-- <div class="clinic-logo">
                        @if(!empty($clinicObj->clinic_logo_url))
                            <img src="http://127.0.0.1:8002/storage/clinic_logos/{{ $clinicObj->clinic_logo_url }}" 
                                 alt="Logo {{ $clinicObj->name }}"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                            <i class="bi bi-hospital text-primary" style="display:none;"></i>
                        @else
                            <i class="bi bi-hospital text-primary"></i>
                        @endif
                    </div> -->

                    <!-- Info -->
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">{{ $clinicObj->name }}</h5>
                        
                        <div class="mb-3">
                            <span class="clinic-badge">
                                <i class="bi bi-geo-alt-fill me-1"></i>
                                {{ $clinicObj->district }}
                            </span>
                        </div>

                        <p class="text-muted mb-2">
                            <i class="bi bi-person-fill me-2"></i>
                            <small>{{ $clinicObj->owner_name }}</small>
                        </p>

                        <p class="text-muted mb-2">
                            <i class="bi bi-telephone-fill me-2"></i>
                            <small>{{ $clinicObj->contact }}</small>
                        </p>

                        <p class="text-muted mb-2">
                            <i class="bi bi-envelope-fill me-2"></i>
                            <small>{{ $clinicObj->email }}</small>
                        </p>

                        <p class="text-muted mb-0">
                            <i class="bi bi-map me-2"></i>
                            <small>{{ $clinicObj->address }}</small>
                        </p>

                        <!-- Google Maps Button -->
                        @if(!empty($clinicObj->latitude) && !empty($clinicObj->longitude))
                            <div class="btn-google-maps">
                                <a href="https://www.google.com/maps?q={{ $clinicObj->latitude }},{{ $clinicObj->longitude }}" 
                                   target="_blank"
                                   class="btn btn-outline-primary w-100"
                                   onclick="event.stopPropagation();">
                                    <i class="bi bi-geo-alt-fill me-2"></i>
                                    Cek Lokasi di Google Maps
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Footer (Click Area) -->
                    <a href="{{ route('booking.schedules', $clinicObj->id) }}" 
                       class="card-footer text-decoration-none">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted fw-semibold">
                                <i class="bi bi-calendar-check me-2"></i>
                                Lihat Jadwal
                            </span>
                            <i class="bi bi-arrow-right-circle-fill text-primary fs-5"></i>
                        </div>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-hospital fs-1"></i>
                    <p class="mt-3">Belum ada klinik tersedia</p>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection