<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard home
     */
    public function index(Request $request)
    {
        // Ambil data customer dari session
        $customer = $request->session()->get('customer_data');

        return view('dashboard.home', [
            'customer' => $customer
        ]);
    }
}