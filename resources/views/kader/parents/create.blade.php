@extends('layouts.app')

@section('title', 'Tambah Akun Orang Tua - PRIMA-KID')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-4xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('kader.dashboard') }}"
                            class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                            <iconify-icon icon="solar:arrow-left-bold" width="20"></iconify-icon>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">Tambah Akun Orang Tua</h1>
                            <p class="text-sm text-slate-500">Mendaftarkan akun Orang Tua ke sistem</p>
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

                <form method="POST" action="{{ route('kader.parents.store') }}">
                    @csrf
                    
                    <div class="mb-8">
                        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <iconify-icon icon="solar:user-id-bold" class="text-teal-600" width="24"></iconify-icon>
                            Data Orang Tua
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Name -->
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap <span
                                        class="text-teal-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="Nama Ibu/Ayah">
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email <span
                                        class="text-teal-500">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="nama@email.com">
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">No. Telepon</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="08xxxxxxxxxx">
                            </div>

                            <!-- Status (Ayah/Ibu) -->
                            <div>
                                <label for="parent_type" class="block text-sm font-semibold text-slate-700 mb-2">Status Orang Tua <span
                                        class="text-teal-500">*</span></label>
                                <select id="parent_type" name="parent_type" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition bg-white">
                                    <option value="" disabled {{ old('parent_type') ? '' : 'selected' }}>Pilih Status...</option>
                                    <option value="ibu" {{ old('parent_type') == 'ibu' ? 'selected' : '' }}>Ibu</option>
                                    <option value="ayah" {{ old('parent_type') == 'ayah' ? 'selected' : '' }}>Ayah</option>
                                </select>
                            </div>

                            <!-- Golongan Darah -->
                            <div>
                                <label for="blood_type" class="block text-sm font-semibold text-slate-700 mb-2">Golongan Darah</label>
                                <select id="blood_type" name="blood_type"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition bg-white">
                                    <option value="" disabled {{ old('blood_type') ? '' : 'selected' }}>Pilih Golongan Darah...</option>
                                    <option value="A" {{ old('blood_type') == 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ old('blood_type') == 'B' ? 'selected' : '' }}>B</option>
                                    <option value="AB" {{ old('blood_type') == 'AB' ? 'selected' : '' }}>AB</option>
                                    <option value="O" {{ old('blood_type') == 'O' ? 'selected' : '' }}>O</option>
                                </select>
                            </div>

                            <!-- Posyandu -->
                            <div class="md:col-span-2">
                                <label for="posyandu_id" class="block text-sm font-semibold text-slate-700 mb-2">Terdaftar di Posyandu <span
                                        class="text-teal-500">*</span></label>
                                <select id="posyandu_id" name="posyandu_id" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition bg-white">
                                    <option value="" disabled {{ old('posyandu_id') ? '' : 'selected' }}>Pilih Posyandu...</option>
                                    @foreach($posyandus as $posyandu)
                                        <option value="{{ $posyandu->id }}" {{ old('posyandu_id') == $posyandu->id ? 'selected' : '' }}>
                                            {{ $posyandu->name }} - {{ $posyandu->kelurahan }}, Kecamatan {{ $posyandu->kecamatan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Jumlah Anak -->
                            <div>
                                <label for="number_of_children" class="block text-sm font-semibold text-slate-700 mb-2">Jumlah Anak <span
                                        class="text-teal-500">*</span></label>
                                <input type="number" id="number_of_children" name="number_of_children" value="{{ old('number_of_children', 1) }}" required min="1"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="Contoh: 1">
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Buat Password <span
                                        class="text-teal-500">*</span></label>
                                <input type="password" id="password" name="password" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="Min. 8 karakter">
                            </div>

                            <!-- Password Confirmation -->
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-semibold text-slate-700 mb-2">Konfirmasi Password <span
                                        class="text-teal-500">*</span></label>
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="Ketik ulang password">
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-4 pt-6 border-t border-slate-200">
                        <a href="{{ route('kader.dashboard') }}"
                            class="flex-1 px-6 py-3 border-2 border-slate-200 text-slate-700 rounded-xl hover:bg-slate-50 transition font-semibold text-center">
                            Batal
                        </a>
                        <button type="submit"
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-600 text-white rounded-xl hover:shadow-lg transition font-semibold flex items-center justify-center gap-2">
                            <iconify-icon icon="solar:user-plus-bold" width="20"></iconify-icon>
                            Daftarkan Orang Tua
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
@endsection
