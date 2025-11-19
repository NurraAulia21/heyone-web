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

            // Handle response dari h1-api
            if ($response->successful() && isset($responseData['status']) && $responseData['status'] === 'success') {
                return [
                    'success' => true,
                    'data' => $responseData,
                    'status' => $response->status(),
                ];
            }

            // Handle validation errors atau errors lainnya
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

    /**
     * Ambil semua data peliharaan
     */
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

    /**
     * Simpan data peliharaan baru
     */
    public function createPet($token, $data)
    {
        try {

            // Debug: tampilkan URL dan payload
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


    /**
     * Ambil detail peliharaan berdasarkan ID
     */
    

    // H1ApiService.php
    public function getPetById($token, $id)
    {
        try {
            $response = Http::withToken($token)
                            ->acceptJson()
                            ->get($this->apiUrl('/pets/' . $id));

            $json = $response->json();                 // bisa {"data": {...}} atau {...}
            $pet  = $json['data'] ?? $json;            // flatten

            // Normalisasi tanggal (opsional)
            if (!empty($pet['birth_date'])) {
                try { $pet['birth_date'] = \Carbon\Carbon::parse($pet['birth_date'])->toDateString(); } catch (\Exception $e) {}
            }

            return [
                'success' => $response->successful(),
                'data'    => $pet,                      // <- langsung objek hewan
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

    /**
     * Update data peliharaan
     */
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
                ->accept('application/json')    // penting agar backend kembalikan JSON (jangan HTML redirect)
                ->put($url, $data);              // PUT ok karena route mendukung PUT|PATCH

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
    // bagian sini: tambahkan method ini ke H1ApiService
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

            // agar backend menerima multipart + dianggap sebagai PUT, kirim _method=PUT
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

    /**
     * Hapus data peliharaan
     */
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

    /**
     * Ambil semua jenis hewan
     */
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

    /**
     * Get all clinics from kacirh1-api
     */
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

    /**
     * Get schedules by clinic ID from kacirh1-api
     */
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
     * Create medical transaction (booking) in kacirh1-api
     */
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

    /**
     * Get kacirh1-api token (admin token)
     */
    private function getKacirh1Token()
    {
        // Gunakan token admin kacirh1-api yang sudah disimpan di .env
        return env('KACIRH1_API_TOKEN');
    }

    /* ===================================================
    * APPOINTMENT / MEDICAL TRANSACTIONS
    * =================================================== */

    /**
     * Get customer's appointments from kacirh1-api
     */
    public function getCustomerAppointments($token, $customerId, $status = null)
    {
        try {
            $kacirh1Token = $this->getKacirh1Token();
            
            $url = env('KACIRH1_API_URL', 'http://127.0.0.1:9000') . '/api/medical-transactions';
            
            // Add query params if needed
            $params = [];
            if ($status) {
                $params['status'] = $status;
            }
            
            $response = Http::timeout($this->timeout)
                ->withToken($kacirh1Token)
                ->get($url, $params);

            if ($response->successful()) {
                $allTransactions = $response->json()['data'] ?? [];
                
                // Filter by customer (via pet_id)
                // Ambil daftar pet customer untuk filter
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
                
                // Filter transactions by customer's pets
                $customerTransactions = array_filter($allTransactions, function($transaction) use ($customerPetIds) {
                    $trans = is_object($transaction) ? $transaction : (object) $transaction;
                    return in_array($trans->pet_id, $customerPetIds);
                });
                
                return [
                    'success' => true,
                    'data' => array_values($customerTransactions), // Re-index array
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

    /**
     * Get appointment detail by ID
     */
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

}
