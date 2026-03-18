@extends('layouts.app')

@section('title', 'Detail Anak - PRIMA-KID')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ Auth::user()->isKader() ? '/children' : '/parent/dashboard' }}"
                            class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                            <iconify-icon icon="solar:arrow-left-bold" width="20"></iconify-icon>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">{{ $child->name }}</h1>
                            <p class="text-sm text-slate-500">Detail Data Anak</p>
                        </div>
                    </div>
                    <a href="{{ route('children.edit', $child) }}"
                        class="px-4 py-2 bg-teal-600 text-white rounded-lg hover:bg-teal-700 transition flex items-center gap-2">
                        <iconify-icon icon="solar:pen-bold" width="18"></iconify-icon>
                        Edit Data
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-6xl mx-auto px-6 py-8">
            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3">
                    <iconify-icon icon="solar:check-circle-bold" class="text-emerald-500" width="24"></iconify-icon>
                    <p class="text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left Column - Profile Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 sticky top-6">
                        <!-- Avatar -->
                        <div
                            class="w-32 h-32 bg-gradient-to-br from-teal-100 to-blue-100 rounded-3xl flex items-center justify-center mx-auto mb-4">
                            <iconify-icon icon="solar:user-rounded-bold" class="text-teal-600" width="64"></iconify-icon>
                        </div>

                        <!-- Basic Info -->
                        <div class="text-center mb-6">
                            <h2 class="text-xl font-bold text-slate-800 mb-1">{{ $child->name }}</h2>
                            <span
                                class="inline-block px-3 py-1 bg-{{ $child->gender == 'L' ? 'blue' : 'pink' }}-100 text-{{ $child->gender == 'L' ? 'blue' : 'pink' }}-700 text-sm font-semibold rounded-full">
                                {{ $child->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </span>
                        </div>

                        <!-- Quick Stats -->
                        <div class="space-y-3">
                            <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl">
                                <div class="w-10 h-10 bg-teal-100 rounded-lg flex items-center justify-center">
                                    <iconify-icon icon="solar:calendar-bold" class="text-teal-600"
                                        width="20"></iconify-icon>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-slate-500">Usia</p>
                                    <p class="font-semibold text-slate-800">{{ $child->getAgeDisplay() }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <iconify-icon icon="solar:chart-2-bold" class="text-blue-600" width="20"></iconify-icon>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-slate-500">Data Pertumbuhan</p>
                                    <p class="font-semibold text-slate-800">{{ $child->growthRecords->count() }} catatan</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <iconify-icon icon="solar:shield-check-bold" class="text-blue-600"
                                        width="20"></iconify-icon>
                                </div>
                                <div class="flex-1">
                                    <p class="text-xs text-slate-500">Imunisasi</p>
                                    <p class="font-semibold text-slate-800">{{ $child->immunizationRecords->count() }} dosis
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Detailed Info -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Growth Charts -->
                    @if($child->growthRecords->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Weight Chart -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                                <h3 class="text-md font-bold text-slate-800 mb-4 flex items-center justify-center gap-2">
                                    <iconify-icon icon="solar:scale-bold" class="text-pink-400" width="20"></iconify-icon>
                                    Berat Badan (kg)
                                </h3>
                                <div class="relative w-full aspect-video">
                                    <canvas id="weightChart"></canvas>
                                </div>
                            </div>
                            
                            <!-- Height Chart -->
                            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                                <h3 class="text-md font-bold text-slate-800 mb-4 flex items-center justify-center gap-2">
                                    <iconify-icon icon="solar:ruler-pen-bold" class="text-teal-600" width="20"></iconify-icon>
                                    Tinggi Badan (cm)
                                </h3>
                                <div class="relative w-full aspect-video">
                                    <canvas id="heightChart"></canvas>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Identitas -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <iconify-icon icon="solar:user-id-bold" class="text-teal-600" width="24"></iconify-icon>
                            Identitas Lengkap
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <p class="text-sm text-slate-500 mb-1">NIK</p>
                                <p class="font-semibold text-slate-800">{{ $child->nik ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500 mb-1">Tanggal Lahir</p>
                                <p class="font-semibold text-slate-800">{{ $child->date_of_birth->format('d F Y') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500 mb-1">Tempat Lahir</p>
                                <p class="font-semibold text-slate-800">{{ $child->place_of_birth ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500 mb-1">Golongan Darah</p>
                                <p class="font-semibold text-slate-800">{{ $child->blood_type ?? '-' }}</p>
                            </div>
                            @if($child->posyandu)
                                <div class="md:col-span-2">
                                    <p class="text-sm text-slate-500 mb-1">Posyandu</p>
                                    <p class="font-semibold text-slate-800">{{ $child->posyandu->name }} -
                                        {{ $child->posyandu->kecamatan }}
                                    </p>
                                </div>
                            @endif
                            @if($child->user)
                                <div class="md:col-span-2">
                                    <p class="text-sm text-slate-500 mb-1">Orang Tua</p>
                                    <p class="font-semibold text-slate-800">{{ $child->user->name }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Data Kelahiran -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <iconify-icon icon="solar:health-bold" class="text-teal-600" width="24"></iconify-icon>
                            Data Kelahiran
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="p-4 bg-slate-50 rounded-xl">
                                <p class="text-sm text-slate-500 mb-1">Berat Lahir</p>
                                <p class="text-2xl font-bold text-slate-800">{{ $child->birth_weight ?? '-' }}</p>
                                <p class="text-xs text-slate-500">kilogram</p>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-xl">
                                <p class="text-sm text-slate-500 mb-1">Panjang Lahir</p>
                                <p class="text-2xl font-bold text-slate-800">{{ $child->birth_length ?? '-' }}</p>
                                <p class="text-xs text-slate-500">sentimeter</p>
                            </div>
                            <div class="p-4 bg-slate-50 rounded-xl">
                                <p class="text-sm text-slate-500 mb-1">Lingkar Kepala</p>
                                <p class="text-2xl font-bold text-slate-800">{{ $child->birth_head_circumference ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">sentimeter</p>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions (Kader Only) -->
                    @if(Auth::user()->isKader() || Auth::user()->isAdmin())
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                            <h3 class="text-lg font-bold text-slate-800 mb-4">Aksi Cepat</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <a href="/children/{{ $child->id }}/growth"
                                    class="p-4 border-2 border-teal-200 rounded-xl hover:bg-teal-50 hover:border-teal-400 transition text-center group">
                                    <div
                                        class="w-12 h-12 bg-teal-100 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                                        <iconify-icon icon="solar:chart-2-bold" class="text-teal-600" width="24"></iconify-icon>
                                    </div>
                                    <p class="font-semibold text-slate-800">Input Pertumbuhan</p>
                                </a>

                                <a href="#"
                                    class="p-4 border-2 border-blue-200 rounded-xl hover:bg-blue-50 hover:border-blue-400 transition text-center group">
                                    <div
                                        class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                                        <iconify-icon icon="solar:shield-check-bold" class="text-blue-600"
                                            width="24"></iconify-icon>
                                    </div>
                                    <p class="font-semibold text-slate-800">Catat Imunisasi</p>
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Growth Records -->
                    @if($child->growthRecords->count() > 0)
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                                <iconify-icon icon="solar:calendar-mark-bold" class="text-teal-600" width="24"></iconify-icon>
                                Riwayat Pertumbuhan
                            </h3>
                            <div class="space-y-3">
                                @foreach($child->growthRecords->take(5) as $record)
                                    <div class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl">
                                        <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center">
                                            <iconify-icon icon="solar:chart-bold" class="text-teal-600" width="20"></iconify-icon>
                                        </div>
                                        <div class="flex-1">
                                            <p class="font-semibold text-slate-800">{{ $record->measurement_date->format('d M Y') }}
                                            </p>
                                            <p class="text-sm text-slate-600">BB: {{ $record->weight }}kg | TB:
                                                {{ $record->height }}cm
                                            </p>
                                        </div>
                                        <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">
                                            {{ $record->status ?? 'Normal' }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="bg-white rounded-2xl p-12 shadow-sm border border-slate-200 text-center">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <iconify-icon icon="solar:chart-2-bold" class="text-slate-400" width="32"></iconify-icon>
                            </div>
                            <p class="text-slate-500 mb-4">Belum ada data pertumbuhan</p>
                            @if(Auth::user()->isKader() || Auth::user()->isAdmin())
                                <a href="/children/{{ $child->id }}/growth"
                                    class="inline-block px-6 py-3 bg-teal-600 text-white rounded-xl hover:bg-teal-700 transition font-semibold">
                                    Tambah Data Pertumbuhan
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    @push('scripts')
        <!-- Load Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        
        @if($child->growthRecords->count() > 0)
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Data injected from PHP Controller
                    const labels = @json($chartLabels);
                    const weightData = @json($weightData);
                    const heightData = @json($heightData);

                    // Reusable Chart options for a clean, pastel look
                    const commonOptions = {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: 'rgba(255, 255, 255, 0.9)',
                                titleColor: '#1e293b',    // slate-800
                                bodyColor: '#475569',     // slate-600
                                borderColor: '#e2e8f0',   // slate-200
                                borderWidth: 1,
                                padding: 10,
                                displayColors: false,
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                grid: { color: '#f1f5f9', drawBorder: false }, // slate-100
                                border: { display: false },
                                ticks: { color: '#94a3b8', font: { size: 11 } } // slate-400
                            },
                            x: {
                                grid: { display: false, drawBorder: false },
                                border: { display: false },
                                ticks: { color: '#94a3b8', font: { size: 11 } }
                            }
                        },
                        interaction: {
                            intersect: false,
                            mode: 'index',
                        },
                    };

                    // ---- Weight Chart (Pink Theme) ----
                    const ctxWeight = document.getElementById('weightChart').getContext('2d');
                    new Chart(ctxWeight, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Berat Badan (kg)',
                                data: weightData,
                                borderColor: '#fb7185', // rose-400
                                backgroundColor: 'rgba(251, 113, 133, 0.1)',
                                borderWidth: 3,
                                pointBackgroundColor: '#fff',
                                pointBorderColor: '#fb7185',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                fill: true,
                                tension: 0.4 // Smooth curves
                            }]
                        },
                        options: commonOptions
                    });

                    // ---- Height Chart (Teal Theme) ----
                    const ctxHeight = document.getElementById('heightChart').getContext('2d');
                    new Chart(ctxHeight, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Tinggi Badan (cm)',
                                data: heightData,
                                borderColor: '#0d9488', // teal-600
                                backgroundColor: 'rgba(13, 148, 136, 0.1)',
                                borderWidth: 3,
                                pointBackgroundColor: '#fff',
                                pointBorderColor: '#0d9488',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                fill: true,
                                tension: 0.4
                            }]
                        },
                        options: commonOptions
                    });
                });
            </script>
        @endif
    @endpush
@endsection