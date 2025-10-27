<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class H1ApiService
{
    protected $baseUrl;
    protected $timeout;

    public function __construct()
    {
        $this->baseUrl = env('H1_API_URL', 'http://127.0.0.1:8000');
        $this->timeout = env('H1_API_TIMEOUT', 30);
    }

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
}