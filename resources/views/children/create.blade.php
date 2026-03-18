@extends('layouts.app')

@section('title', 'Tambah Data Anak - PRIMA-KID')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-4xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ Auth::user()->isKader() ? '/kader/dashboard' : '/parent/dashboard' }}"
                            class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                            <iconify-icon icon="solar:arrow-left-bold" width="20"></iconify-icon>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">Tambah Data Anak</h1>
                            <p class="text-sm text-slate-500">Daftarkan anak baru ke sistem</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-6 py-8">
            <!-- Form Card -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200">
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-teal-50 border border-teal-200 rounded-xl">
                        <div class="flex items-start gap-3">
                            <iconify-icon icon="solar:danger-circle-bold" class="text-teal-500" width="20"></iconify-icon>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-teal-800 mb-1">Terjadi kesalahan</p>
                                <ul class="text-sm text-teal-600 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('children.store') }}">
                    @csrf

                    <!-- Identitas Anak -->
                    <div class="mb-8">
                        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <iconify-icon icon="solar:user-id-bold" class="text-teal-600" width="24"></iconify-icon>
                            Identitas Anak
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Nama Lengkap -->
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap <span
                                        class="text-teal-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="Nama lengkap anak">
                            </div>

                            <!-- NIK -->
                            <div>
                                <label for="nik" class="block text-sm font-semibold text-slate-700 mb-2">NIK</label>
                                <input type="text" id="nik" name="nik" value="{{ old('nik') }}" maxlength="16"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="16 digit NIK">
                            </div>

                            <!-- Jenis Kelamin -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Kelamin <span
                                        class="text-teal-500">*</span></label>
                                <div class="flex gap-4">
                                    <label
                                        class="flex items-center px-4 py-3 border-2 border-slate-200 rounded-xl cursor-pointer hover:bg-blue-50 hover:border-blue-300 transition flex-1">
                                        <input type="radio" name="gender" value="L" {{ old('gender') == 'L' ? 'checked' : '' }} required class="w-4 h-4 text-blue-600">
                                        <span class="ml-2 text-sm font-medium text-slate-700">Laki-laki</span>
                                    </label>
                                    <label
                                        class="flex items-center px-4 py-3 border-2 border-slate-200 rounded-xl cursor-pointer hover:bg-teal-50 hover:border-teal-300 transition flex-1">
                                        <input type="radio" name="gender" value="P" {{ old('gender') == 'P' ? 'checked' : '' }} required class="w-4 h-4 text-teal-600">
                                        <span class="ml-2 text-sm font-medium text-slate-700">Perempuan</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Tanggal Lahir -->
                            <div>
                                <label for="date_of_birth" class="block text-sm font-semibold text-slate-700 mb-2">Tanggal
                                    Lahir <span class="text-teal-500">*</span></label>
                                <input type="date" id="date_of_birth" name="date_of_birth"
                                    value="{{ old('date_of_birth') }}" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                            </div>

                            <!-- Tempat Lahir -->
                            <div>
                                <label for="place_of_birth" class="block text-sm font-semibold text-slate-700 mb-2">Tempat
                                    Lahir</label>
                                <input type="text" id="place_of_birth" name="place_of_birth"
                                    value="{{ old('place_of_birth') }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="Kota/Kabupaten">
                            </div>

                            <!-- Golongan Darah -->
                            <div>
                                <label for="blood_type" class="block text-sm font-semibold text-slate-700 mb-2">Golongan
                                    Darah</label>
                                <select id="blood_type" name="blood_type"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                                    <option value="">Pilih golongan darah</option>
                                    <option value="A" {{ old('blood_type') == 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ old('blood_type') == 'B' ? 'selected' : '' }}>B</option>
                                    <option value="AB" {{ old('blood_type') == 'AB' ? 'selected' : '' }}>AB</option>
                                    <option value="O" {{ old('blood_type') == 'O' ? 'selected' : '' }}>O</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Data Kelahiran -->
                    <div class="mb-8">
                        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <iconify-icon icon="solar:health-bold" class="text-teal-600" width="24"></iconify-icon>
                            Data Kelahiran
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Berat Lahir -->
                            <div>
                                <label for="birth_weight" class="block text-sm font-semibold text-slate-700 mb-2">Berat
                                    Lahir (kg)</label>
                                <input type="number" step="0.01" id="birth_weight" name="birth_weight"
                                    value="{{ old('birth_weight') }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="3.5">
                            </div>

                            <!-- Panjang Lahir -->
                            <div>
                                <label for="birth_length" class="block text-sm font-semibold text-slate-700 mb-2">Panjang
                                    Lahir (cm)</label>
                                <input type="number" step="0.1" id="birth_length" name="birth_length"
                                    value="{{ old('birth_length') }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="50">
                            </div>

                            <!-- Lingkar Kepala -->
                            <div>
                                <label for="birth_head_circumference"
                                    class="block text-sm font-semibold text-slate-700 mb-2">Lingkar Kepala (cm)</label>
                                <input type="number" step="0.1" id="birth_head_circumference"
                                    name="birth_head_circumference" value="{{ old('birth_head_circumference') }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="34">
                            </div>
                        </div>
                    </div>

                    <!-- Posyandu & Orang Tua (for Kader) -->
                    @if(Auth::user()->isKader() || Auth::user()->isAdmin())
                        <div class="mb-8 border-t border-slate-200 pt-8">
                            <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                                <iconify-icon icon="solar:hospital-bold" class="text-teal-600" width="24"></iconify-icon>
                                Data Administratif Kader
                            </h2>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Pilih Orang Tua -->
                                <div>
                                    <label for="user_id" class="block text-sm font-semibold text-slate-700 mb-2">Pilih
                                        Orang Tua <span class="text-teal-500">*</span></label>
                                    <select id="user_id" name="user_id" required
                                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                                        <option value="">Pilih Orang Tua (Ibu/Ayah)</option>
                                        @foreach($parents as $parent)
                                            <option value="{{ $parent->id }}" {{ old('user_id') == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }} ({{ $parent->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-xs text-slate-500 mt-2">Daftarkan akun Orang Tua terlebih dulu bila belum ada di pilihan.</p>
                                </div>

                                <!-- Pilih Posyandu -->
                                <div>
                                    <label for="posyandu_id" class="block text-sm font-semibold text-slate-700 mb-2">Pilih
                                        Posyandu</label>
                                    <select id="posyandu_id" name="posyandu_id"
                                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                                        <option value="">Pilih posyandu</option>
                                        @foreach($posyandus as $posyandu)
                                            <option value="{{ $posyandu->id }}" {{ old('posyandu_id', Auth::user()->posyandu_id) == $posyandu->id ? 'selected' : '' }}>
                                                {{ $posyandu->name }} - {{ $posyandu->kecamatan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Submit Buttons -->
                    <div class="flex gap-4 pt-6 border-t border-slate-200">
                        <a href="{{ Auth::user()->isKader() ? '/kader/dashboard' : '/parent/dashboard' }}"
                            class="flex-1 px-6 py-3 border-2 border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 transition font-semibold text-center">
                            Batal
                        </a>
                        <button type="submit"
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-600 text-white rounded-xl hover:shadow-lg transition font-semibold flex items-center justify-center gap-2">
                            <iconify-icon icon="solar:check-circle-bold" width="20"></iconify-icon>
                            Simpan Data Anak
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
@endsection