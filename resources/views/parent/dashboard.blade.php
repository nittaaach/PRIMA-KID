@extends('layouts.app')

@section('title', 'Dashboard Orang Tua - PRIMA-KID')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-gradient-to-r from-teal-600 to-blue-600 text-white">
            <div class="max-w-7xl mx-auto px-6 py-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-1">Halo, {{ Auth::user()->name }}! 👋</h1>
                        <p class="text-teal-100">Pantau tumbuh kembang si kecil dengan mudah</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition flex items-center gap-2">
                            <iconify-icon icon="solar:logout-2-bold" width="20"></iconify-icon>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-6 py-8">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Total Children -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-14 h-14 bg-gradient-to-br from-teal-600 to-teal-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                            <iconify-icon icon="solar:user-bold" width="28"></iconify-icon>
                        </div>
                        <span class="text-4xl font-bold text-slate-800">{{ $totalChildren }}</span>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-600">Anak Terdaftar</h3>
                    <p class="text-xs text-slate-500 mt-1">Total anak yang dipantau</p>
                </div>

                <!-- Active Alerts -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-14 h-14 bg-gradient-to-br from-amber-600 to-teal-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                            <iconify-icon icon="solar:bell-bing-bold" width="28"></iconify-icon>
                        </div>
                        <span class="text-4xl font-bold text-slate-800">{{ $activeAlerts }}</span>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-600">Peringatan Aktif</h3>
                    <p class="text-xs text-slate-500 mt-1">Memerlukan perhatian</p>
                </div>

                <!-- Total Points -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <div
                            class="w-14 h-14 bg-gradient-to-br from-amber-600 to-amber-600 rounded-2xl flex items-center justify-center text-white shadow-lg">
                            <iconify-icon icon="solar:star-bold" width="28"></iconify-icon>
                        </div>
                        <span class="text-4xl font-bold text-slate-800">{{ $totalPoints }}</span>
                    </div>
                    <h3 class="text-sm font-semibold text-slate-600">Total Poin</h3>
                    <p class="text-xs text-slate-500 mt-1">Reward keaktifan</p>
                </div>
            </div>

            <!-- Children Cards -->
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-slate-800 mb-4">Data Anak</h2>

                @if($children->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($children as $child)
                            @php
                                $latestRecord = $child->growthRecords->first();
                                $statusInfo = null;
                                if ($latestRecord) {
                                    $statusInfo = match ($latestRecord->status ?? 'normal') {
                                        'normal' => ['label' => '🟢 Gizi Baik', 'color' => 'green'],
                                        'warning' => ['label' => '🟡 Perlu Perhatian', 'color' => 'yellow'],
                                        'critical' => ['label' => '🔴 Perlu Tindakan', 'color' => 'red'],
                                        default => ['label' => 'Normal', 'color' => 'gray']
                                    };
                                }
                            @endphp
                            <div
                                class="bg-white rounded-2xl border-2 border-slate-200 shadow-sm hover:shadow-lg transition overflow-hidden">
                                <!-- Header -->
                                <div class="bg-gradient-to-r from-teal-50 to-blue-50 p-6 border-b border-slate-200">
                                    <div class="flex items-start justify-between">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-16 h-16 bg-gradient-to-br from-teal-600 to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                                                {{ substr($child->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <h3 class="text-xl font-bold text-slate-800">{{ $child->name }}</h3>
                                                <p class="text-sm text-slate-600">{{ $child->getAgeDisplay() }} •
                                                    {{ $child->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                                            </div>
                                        </div>
                                        @if($statusInfo)
                                            <span
                                                class="px-3 py-1 bg-{{ $statusInfo['color'] }}-100 text-{{ $statusInfo['color'] }}-700 text-xs font-semibold rounded-full">
                                                {{ $statusInfo['label'] }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Stats -->
                                <div class="p-6">
                                    @if($latestRecord)
                                        <div class="grid grid-cols-2 gap-4 mb-4">
                                            <div class="p-3 bg-slate-50 rounded-xl">
                                                <p class="text-xs text-slate-500 mb-1">Berat Badan</p>
                                                <p class="text-2xl font-bold text-teal-600">{{ $latestRecord->weight }} <span
                                                        class="text-sm font-normal text-slate-500">kg</span></p>
                                            </div>
                                            <div class="p-3 bg-slate-50 rounded-xl">
                                                <p class="text-xs text-slate-500 mb-1">Tinggi Badan</p>
                                                <p class="text-2xl font-bold text-blue-600">{{ $latestRecord->height }} <span
                                                        class="text-sm font-normal text-slate-500">cm</span></p>
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-500 mb-4">Terakhir diukur:
                                            {{ $latestRecord->measurement_date->format('d M Y') }}</p>
                                    @else
                                        <div class="p-4 bg-slate-50 rounded-xl text-center mb-4">
                                            <p class="text-sm text-slate-600">Belum ada data pertumbuhan</p>
                                        </div>
                                    @endif

                                    <!-- Actions -->
                                    <div class="grid grid-cols-2 gap-3">
                                        <a href="{{ route('children.show', $child) }}"
                                            class="px-4 py-3 bg-teal-600 text-white text-sm font-semibold rounded-xl hover:bg-teal-700 transition text-center">
                                            📊 Lihat Detail
                                        </a>
                                        <a href="{{ route('growth.index', $child) }}"
                                            class="px-4 py-3 bg-blue-600 text-white text-sm font-semibold rounded-xl hover:bg-blue-700 transition text-center">
                                            📈 Grafik
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-2xl p-12 border-2 border-dashed border-slate-300 text-center">
                        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <iconify-icon icon="solar:user-plus-bold" class="text-slate-400" width="40"></iconify-icon>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-800 mb-2">Belum Ada Data Anak</h3>
                        <p class="text-slate-500 mb-4">Hubungi kader posyandu untuk mendaftarkan anak Anda</p>
                    </div>
                @endif
            </div>

            <!-- Alerts Section -->
            @if($alerts->count() > 0)
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-slate-800 mb-4">⚠️ Peringatan Aktif</h2>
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
                            @endphp
                            <div class="p-5 border-2 {{ $colorClass }} rounded-2xl">
                                <div class="flex items-start gap-4">
                                    <span class="text-3xl">{{ $severityInfo['icon'] }}</span>
                                    <div class="flex-1">
                                        <div class="flex items-start justify-between mb-2">
                                            <div>
                                                <h3 class="font-bold text-slate-800 text-lg">{{ $alert->title }}</h3>
                                                <p class="text-sm text-slate-600">{{ $alert->child->name }} •
                                                    {{ $alert->child->getAgeDisplay() }}</p>
                                            </div>
                                        </div>
                                        <p class="text-slate-700 mb-3">{{ $alert->description }}</p>
                                        @if($alert->recommendation)
                                            <div class="p-4 bg-white rounded-xl border border-slate-200">
                                                <p class="text-sm font-semibold text-teal-700 mb-1">💡 Rekomendasi</p>
                                                <p class="text-sm text-slate-700">{{ $alert->recommendation }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Quick Menu -->
            <div>
                <h2 class="text-2xl font-bold text-slate-800 mb-4">Menu Cepat</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="/meal-plans"
                        class="p-6 bg-white border-2 border-emerald-200 rounded-2xl hover:bg-emerald-50 hover:border-emerald-400 transition group text-center">
                        <div
                            class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                            <iconify-icon icon="solar:bag-smile-bold" class="text-emerald-600" width="28"></iconify-icon>
                        </div>
                        <h3 class="font-semibold text-slate-800 mb-1">Menu MPASI</h3>
                        <p class="text-xs text-slate-500">Resep & Budget</p>
                    </a>

                    <a href="/educational-content"
                        class="p-6 bg-white border-2 border-blue-200 rounded-2xl hover:bg-blue-50 hover:border-blue-400 transition group text-center">
                        <div
                            class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                            <iconify-icon icon="solar:notebook-bold" class="text-blue-600" width="28"></iconify-icon>
                        </div>
                        <h3 class="font-semibold text-slate-800 mb-1">Buku KIA</h3>
                        <p class="text-xs text-slate-500">Edukasi</p>
                    </a>

                    <a href="#"
                        class="p-6 bg-white border-2 border-amber-200 rounded-2xl hover:bg-amber-50 hover:border-amber-400 transition group text-center">
                        <div
                            class="w-14 h-14 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                            <iconify-icon icon="solar:star-bold" class="text-amber-600" width="28"></iconify-icon>
                        </div>
                        <h3 class="font-semibold text-slate-800 mb-1">Poin Saya</h3>
                        <p class="text-xs text-slate-500">Reward</p>
                    </a>

                    <a href="#"
                        class="p-6 bg-white border-2 border-blue-200 rounded-2xl hover:bg-blue-50 hover:border-blue-400 transition group text-center">
                        <div
                            class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                            <iconify-icon icon="solar:question-circle-bold" class="text-blue-600" width="28"></iconify-icon>
                        </div>
                        <h3 class="font-semibold text-slate-800 mb-1">Bantuan</h3>
                        <p class="text-xs text-slate-500">FAQ</p>
                    </a>
                </div>
            </div>
        </main>
    </div>
@endsection