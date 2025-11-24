@extends('layouts.dashboard')

@section('title', 'Form Booking')
@section('page-title', 'Booking Appointment - Lengkapi Data')

@section('content')
<div class="container-fluid">

    <style>
        .booking-form-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        .form-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
        }
        .schedule-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }
        .schedule-summary .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
        }
        .schedule-summary .info-item:last-child {
            margin-bottom: 0;
        }
        .schedule-summary .info-item i {
            font-size: 1.25rem;
            margin-right: 0.75rem;
            width: 25px;
            text-align: center;
        }
    </style>

    <!-- Back Button -->
    <div class="mb-4">
        <button onclick="history.back()" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </button>
    </div>

    <!-- Header -->
    <div class="mb-4">
        <h4 class="fw-bold mb-2">Form Booking Appointment</h4>
        <p class="text-muted">Lengkapi data untuk membuat janji temu dengan dokter hewan</p>
    </div>

    <!-- Alert -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Terdapat kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Form -->
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <!-- Schedule Summary
            @if(isset($schedule))
            <div class="schedule-summary">
                <h5 class="fw-bold mb-3">
                    <i class="bi bi-calendar-check me-2"></i>
                    Ringkasan Jadwal yang Dipilih
                </h5>
                <div class="info-item">
                    <i class="bi bi-hospital"></i>
                    <div>
                        <div class="fw-bold">{{ $schedule->enroll_doctor->clinic->name }}</div>
                        <small>{{ $schedule->enroll_doctor->clinic->address }}</small>
                    </div>
                </div>
                <div class="info-item">
                    <i class="bi bi-person-badge"></i>
                    <div>
                        <div class="fw-bold">{{ $schedule->enroll_doctor->doctor->name }}</div>
                        <small>{{ $schedule->enroll_doctor->doctor->specialization }}</small>
                    </div>
                </div>
                <div class="info-item">
                    <i class="bi bi-calendar3"></i>
                    <div>
                        <span class="fw-bold">{{ $schedule->day_name }}, {{ $schedule->formatted_date }}</span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="bi bi-clock"></i>
                    <div>
                        <span class="fw-bold">
                            {{ date('H:i', strtotime($schedule->start_time)) }} - 
                            {{ date('H:i', strtotime($schedule->end_time)) }} WIB
                        </span>
                    </div>
                </div>
                <div class="info-item">
                    <i class="bi bi-door-open"></i>
                    <div>
                        <span class="fw-bold">Ruang {{ $schedule->room }}</span>
                    </div>
                </div>
            </div>
            @endif -->

            <div class="card booking-form-card">
                <div class="card-body p-4">
                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf
                        
                        <!-- Hidden Fields -->
                        <input type="hidden" name="schedule_id" value="{{ $scheduleId }}">
                        
                        <!-- appointment_date sudah otomatis dari controller -->
                        @if(isset($schedule->appointment_date))
                            <input type="hidden" name="appointment_date" value="{{ $schedule->appointment_date }}">
                        @endif

                        <!-- Schedule Summary -->
                        @if(isset($schedule))
                        <div class="form-section">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-calendar-check me-2 text-primary"></i>
                                Ringkasan Jadwal yang Dipilih
                            </h5>
                            <div class="info-item d-flex align-items-center">
                                <span class="bi bi-hospital me-2 fw-bold"></span>
                                <span>{{ $schedule->enroll_doctor->clinic->name }}</span>
                            </div>
                            <div class="info-item d-flex align-items-center">
                                <span class="bi bi-person-badge me-2 fw-bold"></span>
                                <span>{{ $schedule->enroll_doctor->doctor->name }}</span>
                            </div>
                            <div class="info-item d-flex align-items-center">
                                <span class="bi bi-calendar3 me-2 fw-bold"></span>
                                <span>{{ $schedule->day_name }}, {{ $schedule->formatted_date }}</span>
                            </div>
                            <div class="info-item d-flex align-items-center">
                                <span class="bi bi-clock me-2 fw-bold"></span>
                                <span>
                                    {{ date('H:i', strtotime($schedule->start_time)) }} -
                                    {{ date('H:i', strtotime($schedule->end_time)) }} WIB
                                </span>
                            </div>
                            <div class="info-item d-flex align-items-center">
                                <span class="bi bi-door-open me-2 fw-bold"></span>
                                <span>Ruang {{ $schedule->room }}</span>
                            </div>
                        </div>
                        @endif

                        <!-- Section: Pilih Peliharaan -->
                        <div class="form-section">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-card-list me-2 text-primary"></i>
                                Pilih Hewan Peliharaan
                            </h5>
                            
                            <div class="mb-3">
                                <label for="pet_id" class="form-label fw-semibold">
                                    Peliharaan <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="pet_id" name="pet_id" required>
                                    <option value="">-- Pilih Peliharaan --</option>
                                    @foreach($pets as $pet)
                                        @php
                                            $petObj = is_object($pet) ? $pet : (object) $pet;
                                        @endphp
                                        <option value="{{ $petObj->id }}" {{ old('pet_id') == $petObj->id ? 'selected' : '' }}>
                                            {{ $petObj->name }} 
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">
                                    Belum punya data peliharaan? 
                                    <a href="{{ route('pets.create') }}" target="_blank">Tambah disini</a>
                                </small>
                            </div>
                        </div>

                        <!-- Section: Detail Keluhan -->
                        <div class="form-section">
                            <h5 class="fw-bold mb-3">
                                <i class="bi bi-chat-left-text me-2 text-primary"></i>
                                Detail Keluhan & Tindakan
                            </h5>

                            <div class="mb-3">
                                <label for="complaint" class="form-label fw-semibold">
                                    Keluhan <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" 
                                          id="complaint" 
                                          name="complaint" 
                                          rows="4" 
                                          placeholder="Contoh: Kucing saya muntah-muntah sejak kemarin dan tidak mau makan"
                                          required>{{ old('complaint') }}</textarea>
                                <small class="text-muted">Jelaskan kondisi hewan peliharaan Anda</small>
                            </div>

                            <div class="mb-3">
                                <label for="treatment" class="form-label fw-semibold">
                                    Tindakan yang Diinginkan (Opsional)
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       id="treatment" 
                                       name="treatment" 
                                       value="{{ old('treatment') }}"
                                       placeholder="Contoh: Pemeriksaan umum dan vaksinasi">
                                <small class="text-muted">Kosongkan jika belum tahu, dokter akan menentukan</small>
                            </div>

                        </div>

                        <!-- Info -->
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <strong>Catatan:</strong> Nomor antrian akan dibuat otomatis setelah Anda submit form ini.
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-3 justify-content-end">
                            <button type="button" onclick="history.back()" class="btn btn-outline-secondary">
                                Batal
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-2"></i>
                                Buat Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection