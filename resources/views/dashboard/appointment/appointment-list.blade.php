@extends('layouts.dashboard')

@section('title', 'Lihat Appointment')
@section('page-title', 'Daftar Appointment')

@section('content')
<div class="container-fluid">

    <style>
        .appointment-card {
            border: 2px solid #e9ecef;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
            overflow: hidden;
            background: #fff;
        }
        .appointment-card:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-color: #667eea;
            transform: translateY(-2px);
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .status-booked {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .status-finished {
            background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
            color: white;
        }
        .status-cancelled {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
        }
        .queue-number {
            font-size: 2rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .info-section {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }
        .filter-btn {
            border-radius: 2rem;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }
        .filter-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
        }
    </style>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-2">Daftar Appointment</h4>
            <p class="text-muted mb-0">Riwayat janji temu dengan dokter hewan</p>
        </div>
        <a href="{{ route('booking.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-2"></i>
            Buat Appointment Baru
        </a>
    </div>

    <!-- Filter Buttons -->
    <div class="mb-4">
        <div class="btn-group" role="group">
            <a href="{{ route('appointments.index') }}" 
               class="btn btn-outline-primary filter-btn {{ !$status ? 'active' : '' }}">
                <i class="bi bi-list-ul me-2"></i>
                Semua
            </a>
            <a href="{{ route('appointments.index', ['status' => 'BOOKED']) }}" 
               class="btn btn-outline-primary filter-btn {{ $status === 'BOOKED' ? 'active' : '' }}">
                <i class="bi bi-clock-history me-2"></i>
                Menunggu
            </a>
            <a href="{{ route('appointments.index', ['status' => 'FINISHED']) }}" 
               class="btn btn-outline-primary filter-btn {{ $status === 'FINISHED' ? 'active' : '' }}">
                <i class="bi bi-check-circle me-2"></i>
                Selesai
            </a>
            <a href="{{ route('appointments.index', ['status' => 'CANCELLED']) }}" 
               class="btn btn-outline-primary filter-btn {{ $status === 'CANCELLED' ? 'active' : '' }}">
                <i class="bi bi-x-circle me-2"></i>
                Dibatalkan
            </a>
        </div>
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

    <!-- Appointment List -->
    <div class="row g-4">
        @forelse($appointments as $appointment)
            <div class="col-12">
                <div class="card appointment-card">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <!-- Queue Number -->
                            <div class="col-12 col-md-2 text-center mb-3 mb-md-0">
                                <div class="queue-number">{{ $appointment->queue_number }}</div>
                                <small class="text-muted">Nomor Antrian</small>
                            </div>

                            <!-- Appointment Info -->
                            <div class="col-12 col-md-7 mb-3 mb-md-0">
                                <!-- Clinic & Doctor -->
                                <div class="info-section">
                                    <h5 class="fw-bold mb-2">
                                        <i class="bi bi-hospital text-primary me-2"></i>
                                        {{ $appointment->schedule->enroll_doctor->clinic->name ?? 'N/A' }}
                                    </h5>
                                    <p class="mb-2">
                                        <i class="bi bi-person-badge text-muted me-2"></i>
                                        <strong>Dokter:</strong> {{ $appointment->schedule->enroll_doctor->doctor->name ?? 'N/A' }}
                                    </p>
                                    
                                    @php
                                        // Gabungkan jadwal dengan tanggal + format Indonesia
                                        $dayNames = [
                                            1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
                                            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'
                                        ];
                                        
                                        $monthNames = [
                                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                                            4 => 'April', 5 => 'Mei', 6 => 'Juni',
                                            7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                                            10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                        ];
                                        
                                        $dayName = $dayNames[$appointment->schedule->day_of_week] ?? 'N/A';
                                        
                                        // Parse appointment_date
                                        $appointmentDate = \Carbon\Carbon::parse($appointment->appointment_date);
                                        $day = $appointmentDate->day;
                                        $month = $monthNames[$appointmentDate->month];
                                        $year = $appointmentDate->year;
                                        
                                        $formattedDate = "$day $month $year";
                                        
                                        $startTime = date('H:i', strtotime($appointment->schedule->start_time ?? '00:00:00'));
                                        $endTime = date('H:i', strtotime($appointment->schedule->end_time ?? '00:00:00'));
                                    @endphp
                                    
                                    <!-- Jadwal gabung dengan tanggal -->
                                    <p class="mb-0">
                                        <i class="bi bi-calendar-event text-muted me-2"></i>
                                        <strong>Jadwal:</strong> {{ $dayName }}, {{ $formattedDate }}. Pukul {{ $startTime }} - {{ $endTime }}
                                    </p>
                                </div>

                                <!-- Pet Info -->
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-paw text-primary me-2"></i>
                                    <span class="fw-semibold">{{ $appointment->pet->name ?? 'N/A' }}</span>
                                </div>

                                <p class="text-muted mb-0 mt-2">
                                    <i class="bi bi-chat-left-text text-muted me-2"></i>
                                    <small><strong>Keluhan:</strong> {{ Str::limit($appointment->complaint, 80) }}</small>
                                </p>
                            </div>

                            <!-- Status & Action -->
                            <div class="col-12 col-md-3 text-center text-md-end">
                                <!-- Status Badge -->
                                <div class="mb-3">
                                    @if($appointment->status === 'BOOKED')
                                        <span class="status-badge status-booked">
                                            <i class="bi bi-clock-history me-1"></i>
                                            Menunggu
                                        </span>
                                    @elseif($appointment->status === 'FINISHED')
                                        <span class="status-badge status-finished">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Selesai
                                        </span>
                                    @elseif($appointment->status === 'CANCELLED')
                                        <span class="status-badge status-cancelled">
                                            <i class="bi bi-x-circle me-1"></i>
                                            Dibatalkan
                                        </span>
                                    @endif
                                </div>

                                <!-- Date Created -->
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-calendar-plus me-1"></i>
                                    Dibuat: {{ date('d M Y', strtotime($appointment->created_at)) }}
                                </p>

                                <!-- Detail Button -->
                                <a href="{{ route('appointments.show', $appointment->id) }}" 
                                   class="btn btn-outline-primary btn-sm w-100 mb-2">
                                    <i class="bi bi-eye me-1"></i>
                                    Lihat Detail
                                </a>

                                <!-- Cancel Button (only for BOOKED status) -->
                                @if($appointment->status === 'BOOKED')
                                <form action="{{ route('appointments.cancel', $appointment->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Apakah Anda yakin ingin membatalkan appointment ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Batalkan
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    <i class="bi bi-journal-medical fs-1"></i>
                    <p class="mt-3">
                        @if($status)
                            Tidak ada appointment dengan status 
                            @if($status === 'BOOKED') Menunggu
                            @elseif($status === 'FINISHED') Selesai
                            @else Dibatalkan
                            @endif
                        @else
                            Belum ada appointment yang dibuat
                        @endif
                    </p>
                    <a href="{{ route('booking.index') }}" class="btn btn-primary mt-2">
                        <i class="bi bi-plus-circle me-2"></i>
                        Buat Appointment Baru
                    </a>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection