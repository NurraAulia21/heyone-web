<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\H1ApiService;

class AuthController extends Controller
{
    protected $apiService;

    public function __construct(H1ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Tampilkan halaman login
     */
    public function index()
    {
        return view('dashboard.auth.login');
    }

    /**
     * Proses login dan authenticate customer
     */
    public function authenticate(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Panggil API untuk login
        $result = $this->apiService->customerLogin(
            $credentials['email'],
            $credentials['password']
        );

        // Jika login berhasil
        if ($result['success'] && isset($result['data']['data']['token'])) {
            $data = $result['data']['data'];
            
            // Simpan token dan data customer ke session
            $request->session()->put('customer_token', $data['token']);
            $request->session()->put('customer_data', $data['customer']);
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        // Jika login gagal
        $errorMessage = $result['data']['message'] ?? 'Login gagal! Silakan cek email dan password Anda.';
        
        return back()->with('loginError', $errorMessage);
    }

    /**
     * Logout customer
     */
    public function logout(Request $request)
    {
        $token = $request->session()->get('customer_token');

        // Panggil API untuk logout (hapus token di backend)
        if ($token) {
            $this->apiService->customerLogout($token);
        }

        // Hapus session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}