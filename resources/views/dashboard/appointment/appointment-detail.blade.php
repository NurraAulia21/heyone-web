@extends('layouts.dashboard')

@section('title', 'Detail Appointment')
@section('page-title', 'Detail Appointment')

@section('content')
<div class="container-fluid">

    <style>
        .detail-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .section-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }
        .info-row {
            padding: 1rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-value {
            font-size: 1rem;
            color: #212529;
            margin-top: 0.25rem;
        }
        .queue-display {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            border-radius: 1rem;
            text-align: center;
        }
        .queue-number-big {
            font-size: 3rem;
            font-weight: bold;
            margin: 1rem 0;
        }
        .status-badge-large {
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            font-size: 1rem;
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
        .pet-photo {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 1rem;
            border: 3px solid #e9ecef;
        }
    </style>

    @php
        // ✅ Helper untuk format tanggal Indonesia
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
        
        $formattedAppointmentDate = "$day $month $year";
        
        // Parse created_at
        $createdDate = \Carbon\Carbon::parse($appointment->created_at);
        $createdDay = $createdDate->day;
        $createdMonth = $monthNames[$createdDate->month];
        $createdYear = $createdDate->year;
        $createdTime = $createdDate->format('H:i');
        
        $formattedCreatedDate = "$createdDay $createdMonth $createdYear, $createdTime";
    @endphp

    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar
        </a>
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

    <div class="row g-4">
        <!-- Queue Number Card -->
        <div class="col-12 col-lg-4">
            <div class="card detail-card">
                <div class="card-body p-0">
                    <div class="queue-display">
                        <i class="bi bi-ticket-detailed fs-1 mb-3"></i>
                        <h5 class="mb-2">Nomor Antrian</h5>
                        <div class="queue-number-big">{{ $appointment->queue_number }}</div>
                        <p class="mb-0 small">Tunjukkan nomor ini saat datang ke klinik</p>
                    </div>
                    
                    <div class="p-4 text-center">
                        @if($appointment->status === 'BOOKED')
                            <span class="status-badge-large status-booked">
                                <i class="bi bi-clock-history me-2"></i>
                                Menunggu
                            </span>
                        @elseif($appointment->status === 'FINISHED')
                            <span class="status-badge-large status-finished">
                                <i class="bi bi-check-circle me-2"></i>
                                Selesai
                            </span>
                        @elseif($appointment->status === 'CANCELLED')
                            <span class="status-badge-large status-cancelled">
                                <i class="bi bi-x-circle me-2"></i>
                                Dibatalkan
                            </span>
                        @endif
                        
                        <p class="text-muted mt-3 mb-0">
                            <i class="bi bi-calendar-plus me-1"></i>
                            Dibuat: {{ $formattedCreatedDate }}
                        </p>

                        <!-- Cancel Button -->
                        @if($appointment->status === 'BOOKED')
                        <form action="{{ route('appointments.cancel', $appointment->id) }}" 
                              method="POST" 
                              class="mt-3"
                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan appointment ini?')">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-x-circle me-2"></i>
                                Batalkan Appointment
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointment Details -->
        <div class="col-12 col-lg-8">
            <div class="card detail-card">
                <div class="card-body p-4">
                    
                    <!-- Clinic & Doctor Info -->
                    <div class="section-header">
                        <h5 class="mb-0">
                            <i class="bi bi-hospital me-2"></i>
                            Informasi Klinik & Dokter
                        </h5>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Nama Klinik</div>
                        <div class="info-value">{{ $appointment->schedule->enroll_doctor->clinic->name ?? 'N/A' }}</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Alamat Klinik</div>
                        <div class="info-value">{{ $appointment->schedule->enroll_doctor->clinic->address ?? 'N/A' }}</div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Kontak Klinik</div>
                        <div class="info-value">
                            <i class="bi bi-telephone-fill me-2"></i>
                            {{ $appointment->schedule->enroll_doctor->clinic->contact ?? 'N/A' }}
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Dokter yang Bertugas</div>
                        <div class="info-value">
                            <i class="bi bi-person-badge me-2"></i>
                            {{ $appointment->schedule->enroll_doctor->doctor->name ?? 'N/A' }}
                            <span class="text-muted">
                                ({{ $appointment->schedule->enroll_doctor->doctor->specialization ?? 'N/A' }})
                            </span>
                        </div>
                    </div>

                    <!-- Schedule Info -->
                    <div class="section-header mt-4">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar3 me-2"></i>
                            Jadwal Praktek
                        </h5>
                    </div>

                    <!-- Jadwal gabung dengan format Indonesia -->
                    <div class="info-row">
                        <div class="info-label">Jadwal Appointment</div>
                        <div class="info-value">
                            <i class="bi bi-calendar-event me-2"></i>
                            {{ $dayName }}, {{ $formattedAppointmentDate }}. Pukul 
                            {{ date('H:i', strtotime($appointment->schedule->start_time ?? '00:00:00')) }} - 
                            {{ date('H:i', strtotime($appointment->schedule->end_time ?? '00:00:00')) }} WIB
                        </div>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Ruang Praktek</div>
                        <div class="info-value">
                            <i class="bi bi-door-open me-2"></i>
                            Ruang {{ $appointment->schedule->room ?? 'N/A' }}
                        </div>
                    </div>

                    <!-- Pet Info -->
                    <div class="section-header mt-4">
                        <h5 class="mb-0">
                            <i class="bi bi-paw me-2"></i>
                            Informasi Hewan Peliharaan
                        </h5>
                    </div>

                    <div class="info-row">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                @if(!empty($appointment->pet->photo))
                                    <img src="http://127.0.0.1:8000/storage/{{ $appointment->pet->photo }}" 
                                         alt="{{ $appointment->pet->name }}"
                                         class="pet-photo">
                                @else
                                    <div class="pet-photo d-flex align-items-center justify-content-center bg-light">
                                        <i class="bi bi-image fs-2 text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col">
                                <div class="info-label">Nama Hewan</div>
                                <div class="info-value">{{ $appointment->pet->name ?? 'N/A' }}</div>
                                <p class="text-muted mb-0 mt-1">
                                    <small>
                                        Jenis Kelamin: {{ ucfirst($appointment->pet->gender ?? 'N/A') }} | 
                                        Tanggal Lahir: {{ date('d M Y', strtotime($appointment->pet->birth_date ?? now())) }}
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Complaint & Treatment -->
                    <div class="section-header mt-4">
                        <h5 class="mb-0">
                            <i class="bi bi-chat-left-text me-2"></i>
                            Keluhan & Tindakan
                        </h5>
                    </div>

                    <div class="info-row">
                        <div class="info-label">Keluhan</div>
                        <div class="info-value">{{ $appointment->complaint ?? 'N/A' }}</div>
                    </div>

                    @if(!empty($appointment->treatment))
                    <div class="info-row">
                        <div class="info-label">Tindakan yang Diinginkan</div>
                        <div class="info-value">{{ $appointment->treatment }}</div>
                    </div>
                    @endif

                    @if(!empty($appointment->price) && $appointment->price > 0)
                    <div class="info-row">
                        <div class="info-label">Biaya</div>
                        <div class="info-value text-success fw-bold">
                            Rp {{ number_format($appointment->price, 0, ',', '.') }}
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

</div>
@endsection