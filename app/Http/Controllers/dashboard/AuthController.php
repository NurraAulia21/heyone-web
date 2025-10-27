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
     * Tampilkan halaman register
     */
    public function showRegister()
    {
        return view('dashboard.auth.register');
    }

    /**
      * Proses register customer
      */
    public function register(Request $request)
    {
        // Validasi input di frontend
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contact' => [
                'required',
                'string',
                'regex:/^08[0-9]{8,13}$/',
            ],
            'password' => 'required|string|min:8|confirmed',
            'address' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'district' => 'nullable|string',
            'sub_district' => 'nullable|string',
        ], [
            'contact.regex' => 'Nomor kontak harus diawali dengan 08 dan berisi 10-15 digit',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
            'password.min' => 'Password minimal 8 karakter',
        ]);

        // Panggil API untuk register
        $result = $this->apiService->customerRegister([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'contact' => $validated['contact'],
            'password' => $validated['password'],
            'password_confirmation' => $validated['password'],
            'address' => $validated['address'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'district' => $validated['district'] ?? null,
            'sub_district' => $validated['sub_district'] ?? null,
        ]);

        // Jika register berhasil
        if ($result['success']) {
            return redirect('/')
                ->with('registerSuccess', 'Registrasi berhasil! Silakan login dengan akun Anda.');
        }

        // Jika register gagal
        $errorMessage = $result['data']['message'] ?? 'Registrasi gagal! Silakan coba lagi.';
        
        // Extract errors dari response h1-api
        $errors = [];
        if (isset($result['data']['errors'])) {
            $errors = $result['data']['errors'];
        }

        return back()
            ->withInput($request->except(['password', 'password_confirmation']))
            ->with('registerError', $errorMessage)
            ->withErrors($errors);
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