<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\H1ApiService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BookingController extends Controller
{
    protected $apiService;

    public function __construct(H1ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Step 1: Tampilkan daftar klinik
     */
    public function index(Request $request)
    {
        $token = $request->session()->get('customer_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil daftar klinik dari kacirh1-api
        $result = $this->apiService->getClinics();

        if (!($result['success'] ?? false)) {
            $message = $result['data']['message'] ?? 'Gagal mengambil data klinik';
            Log::error('Get Clinics failed: ' . $message);
            return back()->with('error', $message);
        }

        $clinics = $result['data']['data'] ?? [];

        return view('dashboard.booking.clinic-list', compact('clinics'));
    }

    /**
     * Step 2: Tampilkan jadwal praktek untuk klinik yang dipilih
     * Generate tanggal 7 hari ke depan + filter jadwal yang sudah lewat
     */
    public function schedules(Request $request, $clinicId)
    {
        $token = $request->session()->get('customer_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil jadwal dari kacirh1-api
        $result = $this->apiService->getSchedulesByClinic($clinicId);

        if (!($result['success'] ?? false)) {
            $message = $result['data']['message'] ?? 'Gagal mengambil jadwal praktek';
            Log::error('Get Schedules failed: ' . $message);
            return back()->with('error', $message);
        }

        $schedules = $result['data']['data'] ?? [];
        
        // Format day_of_week ke nama hari
        $dayNames = [
            1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'
        ];

        $now = Carbon::now();
        $filteredSchedules = [];

        foreach ($schedules as $schedule) {
            $schedule = (object) $schedule;
            $schedule->day_name = $dayNames[$schedule->day_of_week] ?? 'Unknown';
            $schedule->enroll_doctor = (object) $schedule->enroll_doctor;
            $schedule->enroll_doctor->doctor = (object) $schedule->enroll_doctor->doctor;
            $schedule->enroll_doctor->clinic = (object) $schedule->enroll_doctor->clinic;
            
            // Hitung tanggal terdekat dalam 7 hari ke depan
            $nextDate = $this->getNextAvailableDate($schedule->day_of_week, $schedule->start_time);
            
            // Skip jika tidak ada tanggal tersedia dalam 7 hari
            if (!$nextDate) {
                continue;
            }
            
            $schedule->appointment_date = $nextDate->toDateString(); // Y-m-d
            $schedule->formatted_date = $nextDate->format('d/m/Y'); // 26/11/2025
            
            $filteredSchedules[] = $schedule;
        }

        return view('dashboard.booking.schedule-list', [
            'schedules' => $filteredSchedules,
            'clinicId' => $clinicId
        ]);
    }

    /**
     * Helper untuk cari tanggal terdekat dalam 7 hari ke depan
     * yang belum terlewat (cek hari + jam)
     */
    private function getNextAvailableDate($dayOfWeek, $startTime)
    {
        $now = Carbon::now();
        $targetDate = null;
        
        // Loop 14 hari untuk pastikan dapat minimal 1 tanggal
        for ($i = 0; $i <= 14; $i++) {
            $checkDate = $now->copy()->addDays($i);
            
            // Cek apakah hari cocok (1=Senin, 7=Minggu)
            if ($checkDate->dayOfWeekIso == $dayOfWeek) {
                // Cek apakah jam praktek belum lewat (jika hari ini)
                if ($i == 0) {
                    $practiceDateTime = Carbon::parse($checkDate->toDateString() . ' ' . $startTime);
                    if ($now->greaterThanOrEqualTo($practiceDateTime)) {
                        // Jadwal hari ini sudah lewat, skip
                        continue;
                    }
                }
                
                // Ambil tanggal ini jika dalam range 7 hari
                if ($i <= 7) {
                    $targetDate = $checkDate;
                    break;
                }
            }
        }
        
        return $targetDate;
    }

    /**
     * Step 3: Tampilkan form booking
     * Ambil schedule dari API, bukan dari query param
     */
    public function create(Request $request, $scheduleId)
    {
        $token = $request->session()->get('customer_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil detail schedule dari kacirh1-api
        $scheduleResult = $this->apiService->getScheduleById($scheduleId);
        
        if (!($scheduleResult['success'] ?? false)) {
            Log::error('Get Schedule By ID failed', [
                'schedule_id' => $scheduleId,
                'result' => $scheduleResult
            ]);
            return back()->with('error', 'Jadwal tidak ditemukan');
        }

        $scheduleData = $scheduleResult['data'];
        
        // Handle different response structures
        if (isset($scheduleData['data'])) {
            $schedule = $scheduleData['data'];
        } else {
            $schedule = $scheduleData;
        }
        
        $schedule = is_object($schedule) ? $schedule : (object) $schedule;
        
        // Format day name
        $dayNames = [
            1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'
        ];
        $schedule->day_name = $dayNames[$schedule->day_of_week] ?? 'Unknown';
        
        // Format enroll_doctor
        if (isset($schedule->enroll_doctor)) {
            $schedule->enroll_doctor = (object) $schedule->enroll_doctor;
            
            if (isset($schedule->enroll_doctor->doctor)) {
                $schedule->enroll_doctor->doctor = (object) $schedule->enroll_doctor->doctor;
            }
            
            if (isset($schedule->enroll_doctor->clinic)) {
                $schedule->enroll_doctor->clinic = (object) $schedule->enroll_doctor->clinic;
            }
        }
        
        // Hitung appointment_date (tanggal terdekat dalam 7 hari)
        $appointmentDate = $this->getNextAvailableDate($schedule->day_of_week, $schedule->start_time);
        
        if (!$appointmentDate) {
            return back()->with('error', 'Tidak ada jadwal tersedia dalam 7 hari ke depan');
        }
        
        $schedule->appointment_date = $appointmentDate->toDateString();
        $schedule->formatted_date = $appointmentDate->format('d/m/Y');
        
        // Ambil daftar peliharaan customer
        $petsResult = $this->apiService->getPets($token);
        
        if (!($petsResult['success'] ?? false)) {
            return back()->with('error', 'Gagal mengambil data peliharaan');
        }

        $pets = $petsResult['data']['data'] ?? [];

        return view('dashboard.booking.booking-form', [
            'scheduleId' => $scheduleId,
            'schedule' => $schedule,
            'pets' => $pets
        ]);
    }

    /**
     * Step 4: Proses booking
     */
    public function store(Request $request)
    {
        $token = $request->session()->get('customer_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'schedule_id' => 'required|integer',
            'appointment_date' => 'required|date|after_or_equal:today',
            'pet_id' => 'required|integer',
            'complaint' => 'required|string',
            'treatment' => 'nullable|string',
        ]);

        $validated['price'] = 0; // Akan diisi oleh klinik nanti

        // Kirim booking ke kacirh1-api
        $result = $this->apiService->createBooking($validated);

        if (!($result['success'] ?? false)) {
            $message = $result['data']['message'] ?? 'Gagal membuat booking';
            Log::error('Create Booking failed: ' . $message);
            return back()->withInput()->with('error', $message);
        }

        return redirect()->route('booking.success')->with('success', 'Booking berhasil dibuat!');
    }

    /**
     * Step 5: Halaman sukses booking
     */
    public function success()
    {
        return view('dashboard.booking.booking-success');
    }
}