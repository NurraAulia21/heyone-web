@extends('layouts.dashboard')

@section('title', 'Edit Data Peliharaan')

@section('page-title', 'Edit Data Peliharaan')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('pets.update', $pet->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- ID Hewan -->
                <div class="mb-3">
                    <label for="pet_id" class="form-label">ID Peliharaan</label>
                    <input type="text" class="form-control" id="pet_id" name="id"
                           value="{{ $pet->id }}" readonly>
                </div>

                <!-- Jenis Hewan (disabled tapi value tetap dikirim via hidden) -->
                <div class="mb-3">
                    <label for="animal_type_id" class="form-label">Jenis Hewan</label>
                    <select class="form-select" id="animal_type_id" name="animal_type_id_disabled" disabled>
                        <option value="">-- Pilih Jenis Hewan --</option>
                        @if(!empty($animalTypes))
                            @foreach ($animalTypes as $type)
                                @php
                                    $typeId = is_array($type) ? ($type['id'] ?? null) : ($type->id ?? null);
                                    $typeName = is_array($type) ? ($type['name'] ?? 'Tidak diketahui') : ($type->name ?? 'Tidak diketahui');
                                @endphp
                                @if($typeId !== null)
                                    <option value="{{ $typeId }}" {{ ($pet->animal_type_id == $typeId) ? 'selected' : '' }}>
                                        {{ $typeName }}
                                    </option>
                                @endif
                            @endforeach
                        @endif
                    </select>
                    <small class="text-muted">Jenis hewan tidak dapat diubah.</small>

                    {{-- bagian sini: hidden input supaya animal_type_id tetap dikirim ke server --}}
                    <input type="hidden" name="animal_type_id" value="{{ $pet->animal_type_id }}">
                </div>

                <!-- Kategori -->
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    @php
                        // cari selected type dengan aman
                        $selectedType = null;
                        if (!empty($animalTypes)) {
                            foreach ($animalTypes as $t) {
                                $tId = is_array($t) ? ($t['id'] ?? null) : ($t->id ?? null);
                                if ($tId == $pet->animal_type_id) {
                                    $selectedType = $t;
                                    break;
                                }
                            }
                        }
                        $category = '-';
                        if ($selectedType) {
                            if (is_array($selectedType)) {
                                $category = $selectedType['category'] ?? ($selectedType['category'] ?? '-');
                            } else {
                                $category = $selectedType->category ?? '-';
                            }
                        }
                    @endphp
                    <input type="text" class="form-control" value="{{ $category }}" readonly>
                </div>

                <!-- Nama Hewan -->
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Hewan</label>
                    <input type="text" class="form-control" id="name" name="name"
                           value="{{ old('name', $pet->name) }}" required>
                </div>

                <!-- Jenis Kelamin -->
                <div class="mb-3">
                    <label for="gender" class="form-label">Jenis Kelamin</label>
                    @php
                        $petGenderNormalized = old('gender', isset($pet->gender) ? strtolower($pet->gender) : '');
                    @endphp
                    <select class="form-select" id="gender" name="gender" required>
                        <option value="male" {{ $petGenderNormalized == 'male' ? 'selected' : '' }}>Jantan</option>
                        <option value="female" {{ $petGenderNormalized == 'female' ? 'selected' : '' }}>Betina</option>
                    </select>
                </div>

                <!-- Tanggal Lahir -->
                <div class="mb-3">
                    <label for="birth_date" class="form-label">Tanggal Lahir</label>
                    @php
                        $birthDateValue = old('birth_date') 
                            ?? (!empty($pet->birth_date) ? \Carbon\Carbon::parse($pet->birth_date)->format('Y-m-d') : '');
                    @endphp
                    <input type="date" name="birth_date" id="birth_date" class="form-control"
                           value="{{ $birthDateValue }}">
                </div>

                <!-- Foto -->
                <div class="mb-3">
                    <label class="form-label">Foto</label><br>

                    @php
                        // bagian sini: hitung photoUrl tanpa menggunakan "use" di blade
                        $photoUrl = null;
                        if (!empty($pet->photo)) {
                            if (strpos($pet->photo, 'http://') === 0 || strpos($pet->photo, 'https://') === 0) {
                                $photoUrl = $pet->photo;
                            } else {
                                $photoUrl = asset('storage/' . ltrim($pet->photo, '/'));
                            }
                        }
                    @endphp

                    @if ($photoUrl)
                        <img src="{{ $photoUrl }}" alt="Foto" width="150" class="mb-2 rounded" style="object-fit:cover;">
                    @else
                        <div class="text-muted mb-2">
                            <i class="bi bi-image fs-3"></i>
                            <div>Belum ada foto</div>
                        </div>
                    @endif

                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <small class="text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                </div>

                <!-- Tombol Aksi -->
                <div class="text-end">
                    <a href="{{ route('pets.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
