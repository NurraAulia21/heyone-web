<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\H1ApiService;
use Illuminate\Support\Facades\Log;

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
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu'
        ];

        foreach ($schedules as &$schedule) {
            $schedule = (object) $schedule;
            $schedule->day_name = $dayNames[$schedule->day_of_week] ?? 'Unknown';
            $schedule->enroll_doctor = (object) $schedule->enroll_doctor;
            $schedule->enroll_doctor->doctor = (object) $schedule->enroll_doctor->doctor;
            $schedule->enroll_doctor->clinic = (object) $schedule->enroll_doctor->clinic;
        }

        return view('dashboard.booking.schedule-list', compact('schedules', 'clinicId'));
    }

    /**
     * Step 3: Tampilkan form booking
     */
    public function create(Request $request, $scheduleId)
    {
        $token = $request->session()->get('customer_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil data schedule dari kacirh1-api (menggunakan GET /api/schedules/:id jika ada)
        // Atau ambil dari session jika schedule disimpan di step sebelumnya
        
        // Ambil daftar peliharaan customer
        $petsResult = $this->apiService->getPets($token);
        
        if (!($petsResult['success'] ?? false)) {
            return back()->with('error', 'Gagal mengambil data peliharaan');
        }

        $pets = $petsResult['data']['data'] ?? [];

        return view('dashboard.booking.booking-form', compact('scheduleId', 'pets'));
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