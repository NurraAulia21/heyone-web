<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Pet;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PetController extends Controller
{
    /**
     * Tampilkan halaman daftar hewan
     */
    public function index()
    {
        // Ambil semua data pets dari database heiwan-web
        $pets = Pet::all();

        return view('dashboard.pet-list', compact('pets'));
    }

    // Method lain untuk create, store, edit, update, destroy bisa ditambahkan
}
