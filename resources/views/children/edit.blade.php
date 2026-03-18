@extends('layouts.app')

@section('title', 'Edit Data Anak - PRIMA-KID')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-4xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('children.show', $child) }}"
                            class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                            <iconify-icon icon="solar:arrow-left-bold" width="20"></iconify-icon>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">Edit Data Anak</h1>
                            <p class="text-sm text-slate-500">Perbarui identitas dasar anak</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-6 py-8">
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

                <form method="POST" action="{{ route('children.update', $child) }}">
                    @csrf
                    @method('PUT')
                    
                    <!-- Identitas Dasar -->
                    <div class="mb-8 border-b border-slate-200 pb-8">
                        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <iconify-icon icon="solar:user-id-bold" class="text-teal-600" width="24"></iconify-icon>
                            Identitas Dasar
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- NIK -->
                            <div>
                                <label for="nik" class="block text-sm font-semibold text-slate-700 mb-2">NIK Anak</label>
                                <input type="text" id="nik" name="nik" value="{{ old('nik', $child->nik) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="16 digit NIK">
                            </div>

                            <!-- Nama -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap Anak <span
                                        class="text-teal-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name', $child->name) }}" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="Nama sesuai akta">
                            </div>

                            <!-- Tempat Lahir -->
                            <div>
                                <label for="place_of_birth" class="block text-sm font-semibold text-slate-700 mb-2">Tempat Lahir</label>
                                <input type="text" id="place_of_birth" name="place_of_birth" value="{{ old('place_of_birth', $child->place_of_birth) }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="Kota/Kabupaten kelahiran">
                            </div>

                            <!-- Tanggal Lahir -->
                            <div>
                                <label for="date_of_birth" class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Lahir <span
                                        class="text-teal-500">*</span></label>
                                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $child->date_of_birth ? $child->date_of_birth->format('Y-m-d') : '') }}" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                            </div>

                            <!-- Jenis Kelamin -->
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">Jenis Kelamin <span
                                        class="text-teal-500">*</span></label>
                                <div class="grid grid-cols-2 gap-4">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="gender" value="L" class="peer sr-only" {{ old('gender', $child->gender) == 'L' ? 'checked' : '' }} required>
                                        <div
                                            class="px-4 py-3 text-center border border-slate-200 rounded-xl peer-checked:bg-blue-50 peer-checked:border-blue-500 peer-checked:text-blue-700 transition font-medium">
                                            Laki-laki
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="gender" value="P" class="peer sr-only" {{ old('gender', $child->gender) == 'P' ? 'checked' : '' }} required>
                                        <div
                                            class="px-4 py-3 text-center border border-slate-200 rounded-xl peer-checked:bg-pink-50 peer-checked:border-pink-500 peer-checked:text-pink-700 transition font-medium">
                                            Perempuan
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Golongan Darah -->
                            <div>
                                <label for="blood_type" class="block text-sm font-semibold text-slate-700 mb-2">Golongan Darah</label>
                                <select id="blood_type" name="blood_type"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                                    <option value="">Pilih golongan darah</option>
                                    <option value="A" {{ old('blood_type', $child->blood_type) == 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ old('blood_type', $child->blood_type) == 'B' ? 'selected' : '' }}>B</option>
                                    <option value="AB" {{ old('blood_type', $child->blood_type) == 'AB' ? 'selected' : '' }}>AB</option>
                                    <option value="O" {{ old('blood_type', $child->blood_type) == 'O' ? 'selected' : '' }}>O</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Posyandu & Orang Tua (for Kader only) -->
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
                                            <option value="{{ $parent->id }}" {{ old('user_id', $child->user_id) == $parent->id ? 'selected' : '' }}>
                                                {{ $parent->name }} ({{ $parent->email }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Pilih Posyandu -->
                                <div>
                                    <label for="posyandu_id" class="block text-sm font-semibold text-slate-700 mb-2">Pilih
                                        Posyandu</label>
                                    <select id="posyandu_id" name="posyandu_id"
                                        class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                                        <option value="">Pilih posyandu</option>
                                        @foreach($posyandus as $posyandu)
                                            <option value="{{ $posyandu->id }}" {{ old('posyandu_id', $child->posyandu_id) == $posyandu->id ? 'selected' : '' }}>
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
                        <a href="{{ route('children.show', $child) }}"
                            class="flex-1 px-6 py-3 border-2 border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 transition font-semibold text-center">
                            Batal
                        </a>
                        <button type="submit"
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-600 text-white rounded-xl hover:shadow-lg transition font-semibold flex items-center justify-center gap-2">
                            <iconify-icon icon="solar:diskette-bold" width="20"></iconify-icon>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
@endsection
