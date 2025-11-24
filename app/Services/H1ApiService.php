<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class H1ApiService
{
    protected $baseUrl;
    protected $timeout;

    public function __construct()
    {
        $this->baseUrl = env('H1_API_URL', 'http://127.0.0.1:8000');
        $this->timeout = env('H1_API_TIMEOUT', 30);
    }

    /* ===================================================
     * CUSTOMER AUTH
     * =================================================== */

    /**
     * Login Customer
     */
    public function customerLogin($email, $password)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post($this->baseUrl . '/api/customer/login', [
                    'email' => $email,
                    'password' => $password,
                ]);

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Customer Login Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Tidak dapat terhubung ke server'],
                'status' => 500,
            ];
        }
    }

    /**
     * Register Customer
     */
    public function customerRegister($data)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post($this->baseUrl . '/api/customer/register', $data);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['status']) && $responseData['status'] === 'success') {
                return [
                    'success' => true,
                    'data' => $responseData,
                    'status' => $response->status(),
                ];
            }

            return [
                'success' => false,
                'data' => $responseData ?? ['message' => 'Registration failed'],
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Customer Register Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Tidak dapat terhubung ke server'],
                'status' => 500,
            ];
        }
    }

    /**
     * Get Customer Profile (Me)
     */
    public function getCustomerProfile($token)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->get($this->baseUrl . '/api/customer/me');

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Get Customer Profile Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Tidak dapat mengambil data profil'],
                'status' => 500,
            ];
        }
    }

    /**
     * Logout Customer
     */
    public function customerLogout($token)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->post($this->baseUrl . '/api/customer/logout');

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Customer Logout Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal logout'],
                'status' => 500,
            ];
        }
    }

    /* ===================================================
     * PET MANAGEMENT
     * =================================================== */

    protected function apiUrl($path)
    {
        return rtrim($this->baseUrl, '/') . '/api' . $path;
    }

    public function getPets($token)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->get($this->baseUrl . '/api/pets');

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Get Pets Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal mengambil data peliharaan'],
                'status' => 500,
            ];
        }
    }

    public function createPet($token, $data)
    {
        try {
            Log::info('DEBUG createPet URL:', [
                'baseUrl' => $this->baseUrl,
                'full_url' => $this->baseUrl . '/pets',
                'data' => $data
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ])->post($this->apiUrl('/pets'), $data);

            Log::info('H1Api createPet HTTP response:', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json()
                ];
            }

            return [
                'success' => false,
                'data' => $response->json()
            ];
        } catch (\Exception $e) {
            Log::error('H1Api createPet exception: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => $e->getMessage()]
            ];
        }
    }

    public function getPetById($token, $id)
    {
        try {
            $response = Http::withToken($token)
                            ->acceptJson()
                            ->get($this->apiUrl('/pets/' . $id));

            $json = $response->json();
            $pet  = $json['data'] ?? $json;

            if (!empty($pet['birth_date'])) {
                try { 
                    $pet['birth_date'] = \Carbon\Carbon::parse($pet['birth_date'])->toDateString(); 
                } catch (\Exception $e) {}
            }

            return [
                'success' => $response->successful(),
                'data'    => $pet,
                'status'  => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Get Pet By ID Error: '.$e->getMessage());
            return [
                'success' => false,
                'data'    => ['message' => 'Gagal mengambil detail peliharaan'],
                'status'  => 500,
            ];
        }
    }

    public function updatePet($token, $id, $data)
    {
        try {
            $url = $this->apiUrl('/pets/' . $id);
            Log::info('UPDATE PET - URL:', ['url' => $url]);
            Log::info('UPDATE PET - payload: ' . json_encode($data));

            if (! $token) {
                Log::warning('UPDATE PET - No token provided');
                return [
                    'success' => false,
                    'status' => 401,
                    'data' => ['message' => 'Unauthorized - token missing']
                ];
            }

            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->accept('application/json')
                ->put($url, $data);

            Log::info('UPDATE PET - status:', ['status' => $response->status()]);
            Log::info('UPDATE PET - raw body:', ['body' => $response->body()]);

            return [
                'success' => $response->successful(),
                'status' => $response->status(),
                'data' => $response->json()
            ];
        } catch (\Exception $e) {
            Log::error('UpdatePet error: ' . $e->getMessage());
            return [
                'success' => false,
                'status' => 500,
                'data' => ['message' => 'Gagal memperbarui data peliharaan', 'error' => $e->getMessage()]
            ];
        }
    }

    public function updatePetWithFile($token, $id, $data, $file)
    {
        try {
            $url = $this->apiUrl('/pets/' . $id);
            Log::info('UPDATE PET (with file) - URL: ' . $url);
            Log::info('UPDATE PET (with file) - data: ' . json_encode($data));

            if (! $token) {
                Log::warning('UPDATE PET - No token provided');
                return [
                    'success' => false,
                    'status' => 401,
                    'data' => ['message' => 'Unauthorized - token missing']
                ];
            }

            $multipartData = $data;
            $multipartData['_method'] = 'PUT';

            $response = Http::withToken($token)
                ->accept('application/json')
                ->attach('photo', fopen($file->getRealPath(), 'r'), $file->getClientOriginalName())
                ->post($url, $multipartData);

            Log::info('UPDATE PET (with file) - status: ' . $response->status());
            Log::info('UPDATE PET (with file) - raw body: ' . $response->body());

            return [
                'success' => $response->successful(),
                'status' => $response->status(),
                'data' => $response->json()
            ];
        } catch (\Exception $e) {
            Log::error('UpdatePetWithFile error: ' . $e->getMessage());
            return [
                'success' => false,
                'status' => 500,
                'data' => ['message' => 'Gagal memperbarui data peliharaan', 'error' => $e->getMessage()]
            ];
        }
    }

    public function deletePet($token, $id)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->delete($this->baseUrl . '/api/pets/' . $id);

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Delete Pet Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal menghapus data peliharaan'],
                'status' => 500,
            ];
        }
    }

    /* ===================================================
     * ANIMAL TYPE MANAGEMENT
     * =================================================== */

    public function getAnimalTypes($token)
    {
        try {
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->get($this->baseUrl . '/api/animal-types');

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Get Animal Types Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal mengambil daftar jenis hewan'],
                'status' => 500,
            ];
        }
    }

    /* ===================================================
    * KACIRH1-API INTEGRATION (Clinic & Booking)
    * =================================================== */

    public function getClinics()
    {
        try {
            $token = $this->getKacirh1Token();
            
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->get(env('KACIRH1_API_URL', 'http://127.0.0.1:9000') . '/api/clinics');

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Get Clinics Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal mengambil data klinik'],
                'status' => 500,
            ];
        }
    }

    public function getSchedulesByClinic($clinicId)
    {
        try {
            $token = $this->getKacirh1Token();
            
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->get(env('KACIRH1_API_URL', 'http://127.0.0.1:9000') . '/api/clinics/' . $clinicId . '/schedules');

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Get Schedules By Clinic Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal mengambil jadwal praktek'],
                'status' => 500,
            ];
        }
    }

    /**
     * Get schedule by ID from kacirh1-api
     */
    public function getScheduleById($scheduleId)
    {
        try {
            $token = $this->getKacirh1Token();
            
            Log::info('Fetching schedule by ID', [
                'schedule_id' => $scheduleId,
                'url' => env('KACIRH1_API_URL', 'http://127.0.0.1:9000') . '/api/schedules/' . $scheduleId
            ]);
            
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->get(env('KACIRH1_API_URL', 'http://127.0.0.1:9000') . '/api/schedules/' . $scheduleId);

            Log::info('Schedule API response', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Get Schedule By ID Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal mengambil detail jadwal'],
                'status' => 500,
            ];
        }
    }

    public function createBooking($data)
    {
        try {
            $token = $this->getKacirh1Token();
            
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->post(env('KACIRH1_API_URL', 'http://127.0.0.1:9000') . '/api/medical-transactions', $data);

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Create Booking Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal membuat booking'],
                'status' => 500,
            ];
        }
    }

    private function getKacirh1Token()
    {
        return env('KACIRH1_API_TOKEN');
    }

    /* ===================================================
    * APPOINTMENT / MEDICAL TRANSACTIONS
    * =================================================== */

    public function getCustomerAppointments($token, $customerId, $status = null)
    {
        try {
            $kacirh1Token = $this->getKacirh1Token();
            
            $url = env('KACIRH1_API_URL', 'http://127.0.0.1:9000') . '/api/medical-transactions';
            
            $params = [];
            if ($status) {
                $params['status'] = $status;
            }
            
            $response = Http::timeout($this->timeout)
                ->withToken($kacirh1Token)
                ->get($url, $params);

            if ($response->successful()) {
                $allTransactions = $response->json()['data'] ?? [];
                
                $petsResult = $this->getPets($token);
                $customerPetIds = [];
                
                if ($petsResult['success'] ?? false) {
                    $pets = $petsResult['data']['data'] ?? [];
                    foreach ($pets as $pet) {
                        $petObj = is_object($pet) ? $pet : (object) $pet;
                        if ($petObj->customer_id == $customerId) {
                            $customerPetIds[] = $petObj->id;
                        }
                    }
                }
                
                $customerTransactions = array_filter($allTransactions, function($transaction) use ($customerPetIds) {
                    $trans = is_object($transaction) ? $transaction : (object) $transaction;
                    return in_array($trans->pet_id, $customerPetIds);
                });
                
                return [
                    'success' => true,
                    'data' => array_values($customerTransactions),
                    'status' => $response->status(),
                ];
            }

            return [
                'success' => false,
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Get Customer Appointments Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal mengambil data appointment'],
                'status' => 500,
            ];
        }
    }

    public function getAppointmentById($appointmentId)
    {
        try {
            $kacirh1Token = $this->getKacirh1Token();
            
            $response = Http::timeout($this->timeout)
                ->withToken($kacirh1Token)
                ->get(env('KACIRH1_API_URL', 'http://127.0.0.1:9000') . '/api/medical-transactions/' . $appointmentId);

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Get Appointment Detail Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal mengambil detail appointment'],
                'status' => 500,
            ];
        }
    }

    /**
     * Cancel appointment
     */
    public function cancelAppointment($appointmentId)
    {
        try {
            $token = $this->getKacirh1Token();
            
            $response = Http::timeout($this->timeout)
                ->withToken($token)
                ->post(env('KACIRH1_API_URL', 'http://127.0.0.1:9000') . '/api/medical-transactions/' . $appointmentId . '/cancel');

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status' => $response->status(),
            ];
        } catch (\Exception $e) {
            Log::error('Cancel Appointment Error: ' . $e->getMessage());
            return [
                'success' => false,
                'data' => ['message' => 'Gagal membatalkan appointment'],
                'status' => 500,
            ];
        }
    }
}