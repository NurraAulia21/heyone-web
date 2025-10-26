<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\H1ApiService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;



class PetController extends Controller
{
    protected $apiService;

    public function __construct(H1ApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * GET /pets
     * Tampilkan daftar peliharaan untuk customer yang login
     */
//     public function index(Request $request)
// {
//     $token = $request->session()->get('customer_token');

//     if (! $token) {
//         return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
//     }

//     $result = $this->apiService->getPets($token);

//     if (! ($result['success'] ?? false)) {
//         $message = $result['data']['message'] ?? 'Gagal mengambil data peliharaan';
//         Log::error('H1Api getPets failed: '.$message);
//         return back()->with('error', $message);
//     }

//     // ambil data mentah (bisa array atau object)
//     $petsRaw = $result['data']['data'] ?? [];

//     $pets = [];
//     foreach ($petsRaw as $p) {
//         // normalisasi ke object supaya mudah di-view
//         $petObj = is_object($p) ? $p : (object) $p;

//         // hitung photo_url: null jika tidak ada foto, atau absolute URL jika ada
//         $photo = $petObj->photo ?? null;
//         if (!empty($photo)) {
//             if (Str::startsWith($photo, ['http://', 'https://'])) {
//                 $petObj->photo_url = $photo;
//             } else {
//                 // jika backend menyimpan path seperti 'pets/xxx.jpg'
//                 $petObj->photo_url = asset('storage/' . ltrim($photo, '/'));
//             }
//         } else {
//             // bagian sini: kalau tidak ada foto, set null (bukan default.jpg)
//             $petObj->photo_url = null;
//         }

//         $pets[] = $petObj;
//     }

//     return view('dashboard.pet-list', compact('pets'));
// } 

public function index(Request $request)
{
    $token = $request->session()->get('customer_token');

    if (! $token) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    $result = $this->apiService->getPets($token);

    if (! ($result['success'] ?? false)) {
        $message = $result['data']['message'] ?? 'Gagal mengambil data peliharaan';
        Log::error('H1Api getPets failed: '.$message);
        return back()->with('error', $message);
    }

    $petsRaw = $result['data']['data'] ?? [];

    // Ambil base URL backend dari config/services.php
    // misalnya: http://127.0.0.1:8000
    $apiBase = config('services.h1api.url', 'http://127.0.0.1:8000');

    $pets = [];
    foreach ($petsRaw as $p) {
        $petObj = is_object($p) ? $p : (object) $p;

        $photo = $petObj->photo ?? null;

        if (!empty($photo)) {
            if (Str::startsWith($photo, ['http://', 'https://'])) {
                // kalau sudah full URL, langsung pakai
                $petObj->photo_url = $photo;
            } else {
                // tambahkan prefix ke server API (port 8000)
                $petObj->photo_url = rtrim($apiBase, '/') . '/storage/' . ltrim($photo, '/');
            }
        } else {
            // kalau tidak ada foto, set null (tanpa default.jpg)
            $petObj->photo_url = null;
        }

        $pets[] = $petObj;
    }

    return view('dashboard.pet-list', compact('pets'));
}


    /**
     * GET /pets/create
     * Tampilkan form tambah peliharaan (jenis, name, gender)
     */
    public function create(Request $request)
    {
        $token = $request->session()->get('customer_token');

        if (! $token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $typesRes = $this->apiService->getAnimalTypes($token);

        if (! ($typesRes['success'] ?? false)) {
            $message = $typesRes['data']['message'] ?? 'Gagal mengambil daftar jenis hewan';
            Log::error('H1Api getAnimalTypes failed: '.$message);
            return back()->with('error', $message);
        }

        $types = $typesRes['data']['data'] ?? $typesRes['data'] ?? [];

        return view('dashboard.pet-create', compact('types'));
    }

    /**
     * POST /pets
     * Simpan data peliharaan baru via API
     */
    public function store(Request $request)
{
    // Ambil token customer dari session
    $token = $request->session()->get('customer_token');

    if (! $token) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }

    // Validasi inputan form tambah hewan
    $validated = $request->validate([
        'animal_type_id' => 'required|integer',
        'name'           => 'required|string|max:255',
        'gender'         => 'required|string|in:male,female',
    ]);
    $genderMap = [
    'male' => 'Male',
    'female' => 'Female',
];
$validated['gender'] = $genderMap[strtolower($validated['gender'])] ?? $validated['gender'];


    // Ambil data customer dari token
    $customerResponse = $this->apiService->getCustomerProfile($token);

    Log::info('DEBUG getCustomerProfile', $customerResponse);

    if (!($customerResponse['success'] ?? false)) {
        return back()->withInput()->with('error', 'Gagal mendapatkan data customer');
    }
    $customerId = $customerResponse['data']['data']['id'];

    // Siapkan data untuk dikirim ke H1 API
    $data = [
        'customer_id'     => $customerId,
        'animal_type_id'  => $validated['animal_type_id'],
        'name'            => $validated['name'],
        'gender'          => $validated['gender'],
        'birth_date' => '1990-01-01',
    'photo' => ' ',
    ];

    // Panggil service createPet
    $result = $this->apiService->createPet($token, $data);

    if (!($result['success'] ?? false)) {
        $message = $result['data']['message'] ?? 'Gagal menambah peliharaan';
        Log::error('H1Api createPet failed: ' . $message);
        return back()->withInput()->with('error', $message);
    }

    return redirect()->route('pets.index')->with('success', 'Peliharaan berhasil ditambahkan.');
}


    /**
     * GET /pets/{id}/edit
     * Tampilkan form edit (lengkap) â€” pet detail + daftar jenis hewan
     */
//     public function edit(Request $request, $id)
// {
//     $token = $request->session()->get('customer_token');

//     if (! $token) {
//         return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
//     }

//     // Ambil data pet
//     $petRes = $this->apiService->getPetById($token, $id);
//     if (! ($petRes['success'] ?? false)) {
//         $message = $petRes['data']['message'] ?? 'Peliharaan tidak ditemukan';
//         Log::error('H1Api getPetById failed: '.$message);
//         return back()->with('error', $message);
//     }

//     // Ambil daftar jenis hewan
//     $typesRes = $this->apiService->getAnimalTypes($token);
//     if (! ($typesRes['success'] ?? false)) {
//         $message = $typesRes['data']['message'] ?? 'Gagal mengambil daftar jenis hewan';
//         Log::error('H1Api getAnimalTypes failed: '.$message);
//         return back()->with('error', $message);
//     }

//     // Ambil hasil
//     $pet = $petRes['data']['data'] ?? $petRes['data'] ?? [];
//     $types = $typesRes['data']['data'] ?? $typesRes['data'] ?? [];

//     return view('dashboard.pet-edit', compact('pet', 'types'));
// }

// public function edit(Request $request, $id)
// {
//     $token = $request->session()->get('customer_token');

//     $petResponse = $this->apiService->getPetById($token, $id);
//     $typesResponse = $this->apiService->getAnimalTypes($token);

//     if (!$petResponse['success']) {
//         return redirect()->route('pets.index')->with('error', 'Gagal memuat data peliharaan.');
//     }

//     $pet = $petResponse['data'];
//     $animalTypes = $typesResponse['data'] ?? [];
//     dd($animalTypes);

//     return view('dashboard.pet-edit', compact('pet', 'animalTypes'));
// }


public function edit($id)
{
    try {
        // Ambil token dari session

        $token = session('customer_token');

        // --- 1️⃣ Ambil detail peliharaan berdasarkan ID
        $response = $this->apiService->getPetById($token, $id);

        // Cek apakah response valid
        if (!$response['success'] || empty($response['data'])) {
            return redirect()->route('pets.index')->with('error', 'Gagal mengambil data peliharaan.');
        }

        // Karena $response['data'] langsung berisi detail hewan
        $pet = (object) $response['data'];

        // --- 2️⃣ Ambil daftar jenis hewan (untuk dropdown)
        $animalResponse = $this->apiService->getAnimalTypes($token);
        $animalTypes = $animalResponse['success'] && !empty($animalResponse['data'])
    ? $animalResponse['data']['data'] ?? []
    : [];

        Log::info('DEBUG animalTypes', $animalTypes);

        // --- 3️⃣ Return ke view edit
        return view('dashboard.pet-edit', compact('pet', 'animalTypes'));
    } catch (\Exception $e) {
        Log::error('Edit Pet Error: ' . $e->getMessage());
        return redirect()->route('pets.index')->with('error', 'Terjadi kesalahan saat memuat data edit.');
    }
}

    /**
     * PUT/PATCH /pets/{id}
     * Update data peliharaan via API
     */
    // public function update(Request $request, $id)
    // {
    //     $token = $request->session()->get('customer_token');

    //     if (! $token) {
    //         return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    //     }

    //     $validated = $request->validate([
    //         'animal_type_id' => 'required|integer',
    //         'name' => 'required|string|max:255',
    //         'gender' => 'required|string|in:male,female',
    //         // tambahkan field lain bila form edit menambahkan field opsional
    //     ]);

    //     // if (in_array(strtolower($validated['gender']), ['jantan','male'])) $validated['gender'] = 'male';
    //     // if (in_array(strtolower($validated['gender']), ['betina','female'])) $validated['gender'] = 'female';

    //     $result = $this->apiService->updatePet($token, $id, $validated);

    //     if (! ($result['success'] ?? false)) {
    //         $message = $result['data']['message'] ?? 'Gagal memperbarui peliharaan';
    //         Log::error('H1Api updatePet failed: '.$message);
    //         return back()->withInput()->with('error', $message);
    //     }

    //     return redirect()->route('pets.index')->with('success', 'Data peliharaan berhasil diperbarui.');
    // }
//     public function update(Request $request, $id)
// {
//     try {
//         $validated = $request->validate([
//             'name' => 'required|string',
//             'gender' => 'required|string|in:male,female',
//             'birth_date' => 'required|date',
//             'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
//         ]);

//         // simpan foto baru jika ada upload
//         if ($request->hasFile('photo')) {
//             $photoPath = $request->file('photo')->store('pets', 'public');
//             $validated['photo'] = asset('storage/' . $photoPath); // jadikan URL publik
//         }

//         $token = session('customer_token');
//         if (! $token) {
//     return redirect()->route('login')->with('error','Silakan login terlebih dahulu.');
// }
//         $response = $this->apiService->updatePet($token, $id, $validated);

//         if ($response['success']) {
//             return redirect()->route('pets.index')->with('success', 'Data peliharaan berhasil diperbarui.');
//         }

//         return back()->with('error', 'Gagal memperbarui peliharaan.');
//     } catch (\Exception $e) {
//         Log::error('Update Pet Controller Error: ' . $e->getMessage());
//         return back()->with('error', 'Terjadi kesalahan saat memperbarui data.');
//     }
// }
    // bagian sini: ganti method update dengan berikut
public function update(Request $request, $id)
{
    try {
        $token = session('customer_token');
        if (! $token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Validasi input (tambahkan animal_type_id karena API butuh)
        $validated = $request->validate([
            'animal_type_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'gender' => 'required|string|in:male,female',
            'birth_date' => 'required|date',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // map gender ke format backend (contoh: Male/Female)
        $genderMap = [
            'male' => 'Male',
            'female' => 'Female',
        ];
        $validated['gender'] = $genderMap[strtolower($validated['gender'])] ?? $validated['gender'];

        // pastikan customer_id dikirim (ambil dari profile API)
        $customerResponse = $this->apiService->getCustomerProfile($token);
        if (!($customerResponse['success'] ?? false)) {
            return back()->withInput()->with('error', 'Gagal mendapatkan data customer.');
        }
        $customerId = $customerResponse['data']['data']['id'] ?? null;
        if (! $customerId) {
            return back()->withInput()->with('error', 'Customer ID tidak ditemukan.');
        }
        $validated['customer_id'] = $customerId;

        // format birth_date ke YYYY-MM-DD
        if (!empty($validated['birth_date'])) {
            $validated['birth_date'] = \Carbon\Carbon::parse($validated['birth_date'])->format('Y-m-d');
        }

        // Jika ada file photo -> kirim multipart (file) ke API
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            // bagian sini: gunakan method khusus di service untuk upload file
            $response = $this->apiService->updatePetWithFile($token, $id, $validated, $file);
        } else {
            // tidak ada file -> kirim data normal (flat array)
            $response = $this->apiService->updatePet($token, $id, $validated);
        }

        if ($response['success'] ?? false) {
            return redirect()->route('pets.index')->with('success', 'Data peliharaan berhasil diperbarui.');
        }

        // ambil message error bila ada
        $message = $response['data']['message'] ?? 'Gagal memperbarui peliharaan.';
        return back()->withInput()->with('error', $message);

    } catch (\Exception $e) {
        Log::error('Update Pet Controller Error: ' . $e->getMessage());
        return back()->with('error', 'Terjadi kesalahan saat memperbarui data.');
    }
}


    /**
     * DELETE /pets/{id}
     */
    public function destroy(Request $request, $id)
    {
        $token = $request->session()->get('customer_token');

        if (! $token) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $result = $this->apiService->deletePet($token, $id);

        if (! ($result['success'] ?? false)) {
            $message = $result['data']['message'] ?? 'Gagal menghapus peliharaan';
            Log::error('H1Api deletePet failed: '.$message);
            return back()->with('error', $message);
        }

        return redirect()->route('pets.index')->with('success', 'Peliharaan berhasil dihapus.');
    }
}