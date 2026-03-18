@extends('layouts.app')

@section('title', 'Login - PRIMA-KID')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-teal-50 to-blue-50 p-6">
        <div class="max-w-md w-full">
            <!-- Logo -->
            <div class="text-center mb-8">
                <a href="/" class="inline-flex items-center gap-3 mb-4">
                    <div class="w-16 h-16 bg-teal-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                        <iconify-icon icon="solar:heart-pulse-bold" width="32"></iconify-icon>
                    </div>
                    <h1 class="text-4xl font-bold text-teal-900">PRIMA-KID</h1>
                </a>
                <p class="text-slate-600">Masuk ke akun Anda</p>
            </div>

            <!-- Login Card -->
            <div class="bg-white rounded-2xl p-8 shadow-xl border border-slate-100">
                @if ($errors->any())
                    <div class="mb-6 p-4 bg-teal-50 border border-teal-200 rounded-xl">
                        <div class="flex items-start gap-3">
                            <iconify-icon icon="solar:danger-circle-bold" class="text-teal-500" width="20"></iconify-icon>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-teal-800 mb-1">Login gagal</p>
                                <ul class="text-sm text-teal-600 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Login Input -->
                    <div class="mb-4">
                        <label for="login" class="block text-sm font-semibold text-slate-700 mb-2">Nama Pengguna atau Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <iconify-icon icon="solar:user-bold" class="text-slate-400" width="20"></iconify-icon>
                            </div>
                            <input type="text" id="login" name="login" value="{{ old('login') }}" required
                                class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                placeholder="Masukkan nama atau email">
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <iconify-icon icon="solar:lock-password-bold" class="text-slate-400"
                                    width="20"></iconify-icon>
                            </div>
                            <input type="password" id="password" name="password" required
                                class="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                placeholder="••••••••">
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember"
                                class="w-4 h-4 text-teal-600 border-slate-300 rounded focus:ring-teal-500">
                            <span class="ml-2 text-sm text-slate-600">Ingat saya</span>
                        </label>
                        <a href="#" class="text-sm text-teal-600 hover:text-teal-700 font-medium">Lupa password?</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-teal-600 to-teal-600 text-white py-3 rounded-xl font-semibold shadow-lg shadow-teal-200 hover:shadow-xl hover:scale-[1.02] transition-all duration-300 flex items-center justify-center gap-2">
                        <iconify-icon icon="solar:login-3-bold" width="20"></iconify-icon>
                        Masuk
                    </button>
                </form>

                <!-- Register Link -->
                <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                    <p class="text-sm text-slate-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                            class="text-teal-600 hover:text-teal-700 font-semibold hover:underline">Daftar Sekarang</a>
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