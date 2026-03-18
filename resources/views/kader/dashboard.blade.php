@extends('layouts.app')

@section('title', 'Dashboard Kader - PRIMA-KID')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-teal-600 rounded-xl flex items-center justify-center text-white">
                            <iconify-icon icon="solar:heart-pulse-bold" width="24"></iconify-icon>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">PRIMA-KID</h1>
                            <p class="text-sm text-slate-500">Dashboard Kader</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-sm text-slate-600">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 text-sm text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition">
                                <iconify-icon icon="solar:logout-2-bold" width="20"></iconify-icon>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-6 py-8">
            <!-- Welcome Message -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3">
                    <iconify-icon icon="solar:check-circle-bold" class="text-emerald-500" width="24"></iconify-icon>
                    <p class="text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-teal-50 rounded-xl flex items-center justify-center text-teal-600">
                            <iconify-icon icon="solar:users-group-rounded-bold" width="28"></iconify-icon>
                        </div>
                        <span class="text-3xl font-bold text-slate-800">{{ $totalChildren }}</span>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-600">Total Anak</h3>
                    <p class="text-xs text-slate-500 mt-1">Di posyandu ini</p>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                            <iconify-icon icon="solar:calendar-mark-bold" width="28"></iconify-icon>
                        </div>
                        <span class="text-3xl font-bold text-slate-800">{{ $attendanceThisMonth }}</span>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-600">Kehadiran Bulan Ini</h3>
                    <p class="text-xs text-slate-500 mt-1">Kunjungan posyandu</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-amber-600">
                            <iconify-icon icon="solar:bell-bing-bold" width="28"></iconify-icon>
                        </div>
                        <span class="text-3xl font-bold text-slate-800">{{ $alerts->count() }}</span>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-600">Alert Aktif</h3>
                    <p class="text-xs text-slate-500 mt-1">Perlu perhatian</p>
                </div>
            </div>

            <!-- Active Alerts Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-slate-800">Peringatan Aktif</h2>
                    <a href="{{ route('kader.alerts.index') }}" class="text-teal-600 hover:text-teal-700 text-sm font-semibold">
                        Lihat Semua →
                    </a>
                </div>

                @if($alerts->count() > 0)
                    <div class="space-y-4">
                        @foreach($alerts as $alert)
                            @php
                                $severityInfo = $alert->getSeverityInfo();
                                $colorClass = match ($severityInfo['color']) {
                                    'red' => 'border-teal-300 bg-teal-50',
                                    'yellow' => 'border-amber-300 bg-amber-50',
                                    'blue' => 'border-blue-300 bg-blue-50',
                                    default => 'border-gray-300 bg-gray-50'
                                };
                                $badgeClass = match ($severityInfo['color']) {
                                    'red' => 'bg-teal-100 text-teal-700',
                                    'yellow' => 'bg-amber-100 text-amber-700',
                                    'blue' => 'bg-blue-100 text-blue-700',
                                    default => 'bg-gray-100 text-gray-700'
                                };
                            @endphp
                            <div class="p-4 border-2 {{ $colorClass }} rounded-xl">
                                <div class="flex items-start justify-between mb-2">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="text-xl">{{ $severityInfo['icon'] }}</span>
                                            <h3 class="font-bold text-slate-800">{{ $alert->title }}</h3>
                                        </div>
                                        <p class="text-sm text-slate-600 mb-2">
                                            {{ $alert->child->name }} (Ortu: {{ optional($alert->child->user)->name ?? '-' }}) • {{ $alert->child->getAgeDisplay() }}
                                        </p>
                                        <p class="text-sm text-slate-700">{{ $alert->description }}</p>
                                    </div>
                                    <span class="px-3 py-1 {{ $badgeClass }} text-xs font-semibold rounded-full ml-4">
                                        {{ $severityInfo['label'] }}
                                    </span>
                                </div>
                                <div class="mt-3 flex gap-2">
                                    <a href="{{ route('children.show', $alert->child) }}"
                                        class="px-4 py-2 bg-teal-600 text-white text-sm rounded-lg hover:bg-teal-700 transition">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 bg-white border-2 border-slate-200 rounded-xl text-center">
                        <div class="w-16 h-16 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-3">
                            <iconify-icon icon="solar:check-circle-bold" class="text-emerald-600" width="32"></iconify-icon>
                        </div>
                        <p class="text-slate-600">Tidak ada peringatan aktif saat ini</p>
                        <p class="text-sm text-slate-500 mt-1">Semua anak dalam kondisi baik 👍</p>
                    </div>
                @endif
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm mb-8">
                <h2 class="text-xl font-bold text-slate-800 mb-6">Aksi Cepat</h2>
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <a href="{{ route('kader.parents.create') }}"
                        class="p-6 border-2 border-teal-200 rounded-xl hover:bg-teal-50 hover:border-teal-400 transition group">
                        <div
                            class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center text-teal-600 mb-4 group-hover:scale-110 transition">
                            <iconify-icon icon="solar:users-group-rounded-bold" width="24"></iconify-icon>
                        </div>
                        <h3 class="font-semibold text-slate-800 mb-1">Tambah Ortu</h3>
                        <p class="text-sm text-slate-500">Buat akun orang tua</p>
                    </a>

                    <a href="/children/create"
                        class="p-6 border-2 border-teal-200 rounded-xl hover:bg-teal-50 hover:border-teal-400 transition group">
                        <div
                            class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center text-teal-600 mb-4 group-hover:scale-110 transition">
                            <iconify-icon icon="solar:user-plus-bold" width="24"></iconify-icon>
                        </div>
                        <h3 class="font-semibold text-slate-800 mb-1">Tambah Anak</h3>
                        <p class="text-sm text-slate-500">Daftar anak baru</p>
                    </a>

                    <a href="/kader/children"
                        class="p-6 border-2 border-blue-200 rounded-xl hover:bg-blue-50 hover:border-blue-400 transition group">
                        <div
                            class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mb-4 group-hover:scale-110 transition">
                            <iconify-icon icon="solar:chart-2-bold" width="24"></iconify-icon>
                        </div>
                        <h3 class="font-semibold text-slate-800 mb-1">Input Data</h3>
                        <p class="text-sm text-slate-500">Pemantauan tumbuh kembang</p>
                    </a>

                    <a href="/educational-content"
                        class="p-6 border-2 border-blue-200 rounded-xl hover:bg-blue-50 hover:border-blue-400 transition group">
                        <div
                            class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mb-4 group-hover:scale-110 transition">
                            <iconify-icon icon="solar:notebook-bold" width="24"></iconify-icon>
                        </div>
                        <h3 class="font-semibold text-slate-800 mb-1">Buku KIA</h3>
                        <p class="text-sm text-slate-500">Materi edukasi</p>
                    </a>

                    <a href="/meal-plans"
                        class="p-6 border-2 border-emerald-200 rounded-xl hover:bg-emerald-50 hover:border-emerald-400 transition group">
                        <div
                            class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600 mb-4 group-hover:scale-110 transition">
                            <iconify-icon icon="solar:bag-smile-bold" width="24"></iconify-icon>
                        </div>
                        <h3 class="font-semibold text-slate-800 mb-1">MPASI</h3>
                        <p class="text-sm text-slate-500">Resep & budget</p>
                    </a>
                </div>
            </div>

            <!-- Recent Activity / To-do -->
            <div class="bg-white rounded-2xl p-8 border border-slate-200 shadow-sm">
                <h2 class="text-xl font-bold text-slate-800 mb-6">Yang Perlu Dilakukan</h2>
                <div class="space-y-4">
                    <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl">
                        <iconify-icon icon="solar:clipboard-list-bold" class="text-slate-400" width="24"></iconify-icon>
                        <div class="flex-1">
                            <p class="text-sm text-slate-600">Belum ada data untuk ditampilkan</p>
                            <p class="text-xs text-slate-500 mt-1">Mulai dengan menambahkan data anak</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection