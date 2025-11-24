<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\H1ApiService;
use Illuminate\Support\Facades\Log;

class AppointmentController extends Controller
{
    protected $apiService;

    public function __construct(H1ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Display list of customer's appointments
     */
    public function index(Request $request)
    {
        $token = $request->session()->get('customer_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Get customer data
        $customerResponse = $this->apiService->getCustomerProfile($token);
        
        if (!($customerResponse['success'] ?? false)) {
            return back()->with('error', 'Gagal mendapatkan data customer');
        }
        
        $customerId = $customerResponse['data']['data']['id'];
        
        // Get filter status from query
        $status = $request->query('status');

        // Get appointments
        $result = $this->apiService->getCustomerAppointments($token, $customerId, $status);

        if (!($result['success'] ?? false)) {
            $message = $result['data']['message'] ?? 'Gagal mengambil data appointment';
            Log::error('Get Appointments failed: ' . $message);
            return back()->with('error', $message);
        }

        $appointments = $result['data'] ?? [];
        
        // Enrich with pet data and format
        $dayNames = [
            1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'
        ];

        foreach ($appointments as &$appointment) {
            $appointment = is_object($appointment) ? $appointment : (object) $appointment;
            
            // Format schedule
            if (isset($appointment->schedule)) {
                $appointment->schedule = (object) $appointment->schedule;
                $appointment->schedule->day_name = $dayNames[$appointment->schedule->day_of_week] ?? 'Unknown';
                
                // Format enroll_doctor
                if (isset($appointment->schedule->enroll_doctor)) {
                    $appointment->schedule->enroll_doctor = (object) $appointment->schedule->enroll_doctor;
                    
                    if (isset($appointment->schedule->enroll_doctor->doctor)) {
                        $appointment->schedule->enroll_doctor->doctor = (object) $appointment->schedule->enroll_doctor->doctor;
                    }
                    
                    if (isset($appointment->schedule->enroll_doctor->clinic)) {
                        $appointment->schedule->enroll_doctor->clinic = (object) $appointment->schedule->enroll_doctor->clinic;
                    }
                }
            }
            
            // Format pet (already from h1-api via MedicalTransactionController)
            if (isset($appointment->pet)) {
                $appointment->pet = (object) $appointment->pet;
            }
        }

        return view('dashboard.appointment.appointment-list', compact('appointments', 'status'));
    }

    /**
     * Show appointment detail
     */
    public function show(Request $request, $id)
    {
        $token = $request->session()->get('customer_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Get appointment detail
        $result = $this->apiService->getAppointmentById($id);

        if (!($result['success'] ?? false)) {
            $message = $result['data']['message'] ?? 'Appointment tidak ditemukan';
            Log::error('Get Appointment Detail failed: ' . $message);
            return back()->with('error', $message);
        }

        $appointment = $result['data']['data'] ?? $result['data'];
        $appointment = is_object($appointment) ? $appointment : (object) $appointment;
        
        // Format structures
        $dayNames = [
            1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'
        ];
        
        if (isset($appointment->schedule)) {
            $appointment->schedule = (object) $appointment->schedule;
            $appointment->schedule->day_name = $dayNames[$appointment->schedule->day_of_week] ?? 'Unknown';
            
            if (isset($appointment->schedule->enroll_doctor)) {
                $appointment->schedule->enroll_doctor = (object) $appointment->schedule->enroll_doctor;
                
                if (isset($appointment->schedule->enroll_doctor->doctor)) {
                    $appointment->schedule->enroll_doctor->doctor = (object) $appointment->schedule->enroll_doctor->doctor;
                }
                
                if (isset($appointment->schedule->enroll_doctor->clinic)) {
                    $appointment->schedule->enroll_doctor->clinic = (object) $appointment->schedule->enroll_doctor->clinic;
                }
            }
        }
        
        if (isset($appointment->pet)) {
            $appointment->pet = (object) $appointment->pet;
        }

        return view('dashboard.appointment.appointment-detail', compact('appointment'));
    }

    /**
     * Cancel appointment
     */
    public function cancel(Request $request, $id)
    {
        $token = $request->session()->get('customer_token');

        if (!$token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Call API to cancel appointment
        $result = $this->apiService->cancelAppointment($id);

        if (!($result['success'] ?? false)) {
            $message = $result['data']['message'] ?? 'Gagal membatalkan appointment';
            Log::error('Cancel Appointment failed: ' . $message);
            return back()->with('error', $message);
        }

        return redirect()->route('appointments.index')->with('success', 'Appointment berhasil dibatalkan');
    }
}