@extends('layouts.dashboard')

@section('title', 'Pilih Jadwal')
@section('page-title', 'Booking Appointment - Pilih Jadwal Praktek')

@section('content')
<div class="container-fluid">

    <style>
        .schedule-card {
            border: 2px solid #e9ecef;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .schedule-card:hover {
            border-color: #667eea;
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.2);
            transform: translateY(-2px);
        }
        .day-date-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.75rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: bold;
            display: inline-block;
        }
        .time-badge {
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            display: inline-block;
        }
        .doctor-info {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 1rem;
            border-radius: 0.5rem;
        }
    </style>

    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('booking.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Klinik
        </a>
    </div>

    <!-- Header -->
    <div class="mb-4">
        <h4 class="fw-bold mb-2">Pilih Jadwal Praktek</h4>
        <p class="text-muted">Pilih jadwal dan dokter yang sesuai dengan kebutuhan Anda</p>
    </div>

    <!-- Alert -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Schedule List -->
    <div class="row g-4">
        @forelse($schedules as $schedule)
            <div class="col-12 col-lg-6">
                <div class="card schedule-card h-100" 
                     onclick="window.location.href='{{ route('booking.create', $schedule->id) }}'">
                    <div class="card-body">
                        <!-- Day & Date -->
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="day-date-badge">
                                <i class="bi bi-calendar3 me-2"></i>
                                {{ $schedule->day_name }} | {{ $schedule->formatted_date }}
                            </span>
                            <span class="badge bg-info">
                                <i class="bi bi-door-open me-1"></i>
                                Ruang {{ $schedule->room }}
                            </span>
                        </div>

                        <!-- Time -->
                        <div class="mb-3">
                            <span class="time-badge">
                                <i class="bi bi-clock-fill text-primary me-2"></i>
                                <strong>{{ date('H:i', strtotime($schedule->start_time)) }}</strong>
                                <span class="mx-2">-</span>
                                <strong>{{ date('H:i', strtotime($schedule->end_time)) }}</strong>
                            </span>
                        </div>

                        <!-- Doctor Info -->
                        <div class="doctor-info">
                            <div class="d-flex align-items-center">
                                <div class="bg-white rounded-circle p-1 me-1">
                                    @if(!empty($schedule->enroll_doctor->doctor->photo))
                                        <img src="http://127.0.0.1:9000/storage/{{ $schedule->enroll_doctor->doctor->photo }}" 
                                             alt="Dr. Photo" 
                                             class="rounded-circle" 
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <i class="bi bi-person-circle fs-1 text-primary"></i>
                                    @endif
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $schedule->enroll_doctor->doctor->name }}</h6>
                                    <p class="mb-0 text-muted">
                                        <i class="bi bi-star-fill text-warning me-1"></i>
                                        <small>{{ $schedule->enroll_doctor->doctor->specialization }}</small>
                                    </p>
                                    <p class="mb-0">
                                        <small class="text-muted">
                                            <i class="bi bi-hospital me-1"></i>
                                            {{ $schedule->enroll_doctor->clinic->name }}
                                        </small>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Action -->
                        <div class="mt-3 text-end">
                            <span class="text-primary">
                                Pilih Jadwal Ini
                                <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-calendar-x fs-1"></i>
                    <p class="mt-3">Tidak ada jadwal praktek tersedia dalam 7 hari ke depan untuk klinik ini</p>
                    <a href="{{ route('booking.index') }}" class="btn btn-primary mt-2">
                        Pilih Klinik Lain
                    </a>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection