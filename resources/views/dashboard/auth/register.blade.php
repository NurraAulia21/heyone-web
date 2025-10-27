@extends('layouts.app')

@section('title', 'Register Customer')

@push('styles')
<!-- Leaflet CSS (FREE Maps!) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .register-wrapper {
        max-width: 600px;
        margin: auto;
        background: #fff;
        border-radius: 12px;
        height: 90vh;
        width: 75vh;
        overflow: hidden;
    }
    #map {
        height: 300px;
        width: 100%;
        border-radius: 8px;
        margin-bottom: 15px;
    }
    .location-info {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        font-size: 0.9em;
    }
    .form-header {
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 1000;
        padding: 20px;
    }
    .form-scroll {
        height: calc(90vh - 120px); /* tinggi sisa setelah header */
        overflow-y: auto; /* khusus scroll di bagian form */
        padding: 20px 24px;
    }
    .leaflet-container {
        z-index: 1 !important;
    }
</style>
@endpush

@section('content')
<div class="register-wrapper">
    <!-- Sticky Header -->
    <div class="form-header text-center">
        <h2 class="fw-bold">Register Customer</h2>
        <p class="text-muted">Buat akun baru Anda</p>
    </div>
    
    @if(session('registerError'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('registerError') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <div class="form-scroll">
        <form action="{{ url('/register') }}" method="POST" id="registerForm">
            @csrf

            <!-- Name -->
            <div class="mb-3">
                <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('name') is-invalid @enderror" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap Anda"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       placeholder="customer@email.com"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <!-- Contact -->
            <div class="mb-3">
                <label for="contact" class="form-label">Nomor Kontak <span class="text-danger">*</span></label>
                <input type="text" 
                       class="form-control @error('contact') is-invalid @enderror" 
                       id="contact" 
                       name="contact" 
                       value="{{ old('contact') }}"
                       placeholder="08xxxxxxxxxx"
                       pattern="^08[0-9]{8,13}$"
                       maxlength="15"
                       required>
                <small class="text-muted">Format: 08xxxxxxxxxx (10-15 angka)</small>
                @error('contact')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password" 
                       placeholder="Masukkan password Anda"
                       minlength="8"
                       required>
                    <small class="text-muted">Minimal 8 karakter</small>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        
            <!-- Password Confirmation -->
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                <input type="password" 
                       class="form-control" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       placeholder="Masukkan ulang password Anda"
                       minlength="8"
                       required>
            </div>
        
            <!-- Address (Location Picker) -->
            <div class="mb-3">
                <label for="address" class="form-label">Alamat <span class="text-danger">*</span></label>
                <small class="text-muted d-block mb-2">Klik pada peta untuk memilih lokasi Anda</small>

                <!-- Map -->
                <div id="map"></div>

                <!-- Location Info -->
                <div class="location-info">
                    <div class="d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-geo-alt-fill text-primary"></i>Lokasi Terpilih:</span>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="detectLocation()">
                            <i class="bi bi-crosshair"></i> Gunakan Lokasi Saya
                        </button>
                    </div>
                    <div id="locationDisplay" class="mt-2 text-muted">
                        <small>Tidak Ada Lokasi Terpilih</small>
                    </div>
                </div>

                <!-- Address Text -->
                <textarea class="form-control @error('address') is-invalid @enderror" 
                          id="address" 
                          name="address" 
                          rows="2"
                          placeholder="Alamat akan diisi secara otomatis atau Anda dapat mengetik secara manual"
                          required>{{ old('address') }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <!-- Hidden Fields -->
                <input type="hidden" id="latitude" name="latitude" value="{{ old('latitude') }}">
                <input type="hidden" id="longitude" name="longitude" value="{{ old('longitude') }}">
                <input type="hidden" id="district" name="district" value="{{ old('district') }}">
                <input type="hidden" id="sub_district" name="sub_district" value="{{ old('sub_district') }}">
            </div>
        
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg">
                    Register
                </button>
            </div>
        </form>
        <div class="text-center mt-4">
            <p class="text-muted">Sudah punya akun? <a href="{{ url('/') }}" class="text-decoration-none">Login disini</a></p>
        </div>
    </div>
    
</div>
@endsection

@push('scripts')
<!-- Leaflet JS (FREE Maps!) -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    let map;
    let marker;
    
    // Initialize map
    function initMap() {
        // Default location (Bandung, Indonesia)
        const defaultLat = -6.914744;
        const defaultLng = 107.609810;
        
        // Create map
        map = L.map('map').setView([defaultLat, defaultLng], 13);
        
        // Add OpenStreetMap tiles (FREE!)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Add click event
        map.on('click', function(e) {
            setLocation(e.latlng.lat, e.latlng.lng);
        });
    }
    
    // Set location on map
    function setLocation(lat, lng) {
        // Remove old marker
        if (marker) {
            map.removeLayer(marker);
        }

        // Add new marker
        marker = L.marker([lat, lng]).addTo(map);

        // Update form fields
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;

        // Update location display
        document.getElementById('locationDisplay').innerHTML = `
            <small><strong>Lat:</strong> ${lat.toFixed(6)}, <strong>Lng:</strong> ${lng.toFixed(6)}</small>
        `;

        // Reverse geocoding (get address from coordinates)
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&addressdetails=1`)
            .then(response => response.json())
            .then(data => {
                if (data.display_name) {
                    document.getElementById('address').value = data.display_name;

                    // Ambil data alamat dari hasil reverse geocoding
                    const addr = data.address || {};

                    // district (bisa muncul dalam berbagai key, tergantung area)
                    const district = addr.city_district || addr.county || addr.state_district || addr.town || addr.city || '';

                    // sub_district (kadang disebut suburb / village / neighbourhood)
                    const subDistrict = addr.suburb || addr.village || addr.neighbourhood || addr.hamlet || '';

                    // Simpan ke hidden input
                    document.getElementById('district').value = district;
                    document.getElementById('sub_district').value = subDistrict;

                    console.log('District:', district, '| Sub-district:', subDistrict);
                }
            })
            .catch(error => console.error('Reverse geocoding error:', error));
    }
    
    // Detect user's current location
    function detectLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    // Center map and set location
                    map.setView([lat, lng], 15);
                    setLocation(lat, lng);
                },
                function(error) {
                    alert('Unable to detect your location. Please select manually on the map.');
                }
            );
        } else {
            alert('Geolocation is not supported by your browser.');
        }
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        initMap();
    });
    
    // Form validation
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const lat = document.getElementById('latitude').value;
        const lng = document.getElementById('longitude').value;
        
        if (!lat || !lng) {
            e.preventDefault();
            alert('Please select your location on the map!');
            return false;
        }
    });
</script>
@endpush
