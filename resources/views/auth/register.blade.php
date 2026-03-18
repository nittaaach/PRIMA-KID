@extends('layouts.app')

@section('title', 'Daftar - PRIMA-KID')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-teal-50 to-blue-50 p-6">
        <div class="max-w-2xl w-full">
            <!-- Logo -->
            <div class="text-center mb-8">
                <a href="/" class="inline-flex items-center gap-3 mb-4">
                    <div class="w-16 h-16 bg-teal-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                        <iconify-icon icon="solar:heart-pulse-bold" width="32"></iconify-icon>
                    </div>
                    <h1 class="text-4xl font-bold text-teal-900">PRIMA-KID</h1>
                </a>
                <p class="text-slate-600">Buat akun baru untuk memulai</p>
            </div>

            <!-- Register Card -->
            <div class="bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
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

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                                class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                placeholder="Nama lengkap Anda">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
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

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                            <input type="password" id="password" name="password" required
                                class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                placeholder="Min. 8 karakter">
                        </div>

                        <!-- Password Confirmation -->
                        <div>
                            <label for="password_confirmation"
                                class="block text-sm font-semibold text-slate-700 mb-2">Konfirmasi Password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                placeholder="Ketik ulang password">
                        </div>

                        <!-- Role (Forced to Kader) -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-3">Daftar Sebagai</label>
                            <input type="hidden" name="role" value="kader">
                            <div class="flex items-center p-4 border-2 border-teal-200 bg-teal-50 rounded-xl">
                                <div class="ml-3">
                                    <div class="flex items-center gap-2">
                                        <iconify-icon icon="solar:user-check-bold" class="text-teal-600"
                                            width="20"></iconify-icon>
                                        <span class="font-semibold text-slate-800">Kader Posyandu</span>
                                    </div>
                                    <p class="text-sm text-slate-500 mt-1">Hanya Kader Posyandu yang dapat mendaftarkan akun baru. Akun Orang Tua akan dibuatkan oleh Kader.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Terms -->
                    <div class="mt-6">
                        <label class="flex items-start">
                            <input type="checkbox" name="terms" required
                                class="w-4 h-4 mt-1 text-teal-600 border-slate-300 rounded focus:ring-teal-500">
                            <span class="ml-3 text-sm text-slate-600">
                                Saya setuju dengan <a href="#" class="text-teal-600 hover:text-teal-700 font-medium">Syarat
                                    & Ketentuan</a>
                                serta <a href="#" class="text-teal-600 hover:text-teal-700 font-medium">Kebijakan
                                    Privasi</a> PRIMA-KID
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full mt-6 bg-gradient-to-r from-teal-600 to-teal-600 text-white py-3 rounded-xl font-semibold shadow-lg shadow-teal-200 hover:shadow-xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center gap-2">
                        <iconify-icon icon="solar:user-plus-bold" width="20"></iconify-icon>
                        Daftar Sekarang
                    </button>
                </form>

                <!-- Login Link -->
                <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}"
                            class="text-teal-600 hover:text-teal-700 font-semibold hover:underline">Masuk</a>
                    </p>
                </div>
            </div>

            <!-- Back to Home -->
            <div class="mt-6 text-center">
                <a href="/" class="text-sm text-slate-500 hover:text-slate-700 flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:arrow-left-bold" width="16"></iconify-icon>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection