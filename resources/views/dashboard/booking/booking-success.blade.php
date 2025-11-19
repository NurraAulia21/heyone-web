@extends('layouts.dashboard')

@section('title', 'Booking Berhasil')
@section('page-title', 'Booking Berhasil')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="text-center py-5">
                <!-- Success Icon -->
                <div class="mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                </div>

                <!-- Message -->
                <h2 class="fw-bold mb-3">Booking Berhasil!</h2>
                <p class="text-muted mb-4">
                    Janji temu Anda telah berhasil dibuat. Nomor antrian telah dibuat secara otomatis.
                </p>

                <!-- Actions -->
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">
                        <i class="bi bi-house-door me-2"></i>
                        Kembali ke Dashboard
                    </a>
                    <a href="{{ route('booking.index') }}" class="btn btn-primary">
                        <i class="bi bi-calendar-plus me-2"></i>
                        Buat Booking Lain
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection