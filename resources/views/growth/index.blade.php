@extends('layouts.app')

@section('title', 'Data Pertumbuhan - PRIMA-KID')

@push('styles')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-6xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ route('children.show', $child) }}"
                            class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                            <iconify-icon icon="solar:arrow-left-bold" width="20"></iconify-icon>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">Pertumbuhan {{ $child->name }}</h1>
                            <p class="text-sm text-slate-500">Riwayat & Input Data Tumbuh Kembang</p>
                        </div>
                    </div>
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
                @if(Auth::user()->isKader() || Auth::user()->isAdmin())
                <!-- Left Column - Input Form -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 sticky top-6">
                        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <iconify-icon icon="solar:add-circle-bold" class="text-teal-600" width="24"></iconify-icon>
                            Input Data Baru
                        </h2>

                        <form method="POST" action="{{ route('growth.store', $child) }}">
                            @csrf

                            <!-- Tanggal Pengukuran -->
                            <div class="mb-4">
                                <label for="measurement_date"
                                    class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Pengukuran <span
                                        class="text-teal-500">*</span></label>
                                <input type="date" id="measurement_date" name="measurement_date"
                                    value="{{ old('measurement_date', date('Y-m-d')) }}" required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                                @error('measurement_date')
                                    <p class="mt-1 text-sm text-teal-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Berat Badan -->
                            <div class="mb-4">
                                <label for="weight" class="block text-sm font-semibold text-slate-700 mb-2">Berat Badan (kg)
                                    <span class="text-teal-500">*</span></label>
                                <input type="number" step="0.1" id="weight" name="weight" value="{{ old('weight') }}"
                                    required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="12.5">
                                @error('weight')
                                    <p class="mt-1 text-sm text-teal-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tinggi/Panjang Badan -->
                            <div class="mb-4">
                                <label for="height" class="block text-sm font-semibold text-slate-700 mb-2">Tinggi/Panjang
                                    (cm) <span class="text-teal-500">*</span></label>
                                <input type="number" step="0.1" id="height" name="height" value="{{ old('height') }}"
                                    required
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="85.5">
                                @error('height')
                                    <p class="mt-1 text-sm text-teal-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Lingkar Kepala -->
                            <div class="mb-4">
                                <label for="head_circumference"
                                    class="block text-sm font-semibold text-slate-700 mb-2">Lingkar Kepala (cm)</label>
                                <input type="number" step="0.1" id="head_circumference" name="head_circumference"
                                    value="{{ old('head_circumference') }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="48.5">
                                @error('head_circumference')
                                    <p class="mt-1 text-sm text-teal-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Lingkar Lengan -->
                            <div class="mb-4">
                                <label for="arm_circumference"
                                    class="block text-sm font-semibold text-slate-700 mb-2">Lingkar Lengan (cm)</label>
                                <input type="number" step="0.1" id="arm_circumference" name="arm_circumference"
                                    value="{{ old('arm_circumference') }}"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="15.5">
                                @error('arm_circumference')
                                    <p class="mt-1 text-sm text-teal-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Catatan -->
                            <div class="mb-6">
                                <label for="notes" class="block text-sm font-semibold text-slate-700 mb-2">Catatan</label>
                                <textarea id="notes" name="notes" rows="3"
                                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition"
                                    placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <p class="mt-1 text-sm text-teal-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                class="w-full px-6 py-3 bg-gradient-to-r from-teal-600 to-teal-600 text-white rounded-xl hover:shadow-lg transition font-semibold flex items-center justify-center gap-2">
                                <iconify-icon icon="solar:diskette-bold" width="20"></iconify-icon>
                                Simpan Data
                            </button>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Right Column - Growth History -->
                <div class="{{ (Auth::user()->isKader() || Auth::user()->isAdmin()) ? 'lg:col-span-2' : 'lg:col-span-3' }}">
                    <!-- Child Info Card -->
                    <div class="bg-gradient-to-r from-teal-600 to-blue-600 rounded-2xl p-6 text-white mb-6">
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center">
                                <iconify-icon icon="solar:user-rounded-bold" width="32"></iconify-icon>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold mb-1">{{ $child->name }}</h3>
                                <p class="opacity-90">{{ $child->getAgeDisplay() }} •
                                    {{ $child->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm opacity-75">Total Catatan</p>
                                <p class="text-3xl font-bold">{{ $growthRecords->count() }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Growth Chart -->
                    @if($growthRecords->count() > 1)
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 mb-6">
                            <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                                <iconify-icon icon="solar:graph-bold" class="text-teal-600" width="24"></iconify-icon>
                                Grafik Pertumbuhan
                            </h2>
                            <div class="h-80">
                                <canvas id="growthChart"></canvas>
                            </div>
                        </div>
                    @endif

                    <!-- Growth Records List -->
                    @if($growthRecords->count() > 0)
                        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                            <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                                <iconify-icon icon="solar:calendar-mark-bold" class="text-teal-600" width="24"></iconify-icon>
                                Riwayat Pertumbuhan
                            </h2>

                            <div class="space-y-3">
                                @foreach($growthRecords as $record)
                                    <div
                                        class="p-4 border-2 border-slate-100 rounded-xl hover:border-teal-200 hover:bg-teal-50/50 transition">
                                        <div class="flex items-start justify-between mb-3">
                                            <div>
                                                <p class="font-bold text-slate-800">{{ $record->measurement_date->format('d F Y') }}
                                                </p>
                                                <p class="text-sm text-slate-500">{{ $record->measurement_date->diffForHumans() }}
                                                </p>
                                            </div>
                                            @php
                                                $statusColors = [
                                                    'normal' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => '🟢 Gizi Baik'],
                                                    'warning' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'label' => '🟡 Perlu Perhatian'],
                                                    'critical' => ['bg' => 'bg-teal-100', 'text' => 'text-teal-700', 'label' => '🔴 Perlu Tindakan'],
                                                ];
                                                $status = $record->status ?? 'normal';
                                                $color = $statusColors[$status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-700', 'label' => 'Normal'];
                                            @endphp
                                            <span
                                                class="px-3 py-1 {{ $color['bg'] }} {{ $color['text'] }} text-xs font-semibold rounded-full">
                                                {{ $color['label'] }}
                                            </span>
                                        </div>

                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                            <div class="p-3 bg-slate-50 rounded-lg">
                                                <p class="text-xs text-slate-500 mb-1">Berat Badan</p>
                                                <p class="text-lg font-bold text-slate-800">{{ $record->weight }} <span
                                                        class="text-sm font-normal">kg</span></p>
                                            </div>
                                            <div class="p-3 bg-slate-50 rounded-lg">
                                                <p class="text-xs text-slate-500 mb-1">Tinggi/Panjang</p>
                                                <p class="text-lg font-bold text-slate-800">{{ $record->height }} <span
                                                        class="text-sm font-normal">cm</span></p>
                                            </div>
                                            @if($record->head_circumference)
                                                <div class="p-3 bg-slate-50 rounded-lg">
                                                    <p class="text-xs text-slate-500 mb-1">Lingkar Kepala</p>
                                                    <p class="text-lg font-bold text-slate-800">{{ $record->head_circumference }} <span
                                                            class="text-sm font-normal">cm</span></p>
                                                </div>
                                            @endif
                                            @if($record->arm_circumference)
                                                <div class="p-3 bg-slate-50 rounded-lg">
                                                    <p class="text-xs text-slate-500 mb-1">Lingkar Lengan</p>
                                                    <p class="text-lg font-bold text-slate-800">{{ $record->arm_circumference }} <span
                                                            class="text-sm font-normal">cm</span></p>
                                                </div>
                                            @endif
                                        </div>

                                        @if($record->notes)
                                            <div class="mt-3 pt-3 border-t border-slate-100">
                                                <p class="text-sm text-slate-600"><span class="font-semibold">Catatan:</span>
                                                    {{ $record->notes }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="bg-white rounded-2xl p-12 shadow-sm border border-slate-200 text-center">
                            <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <iconify-icon icon="solar:chart-2-bold" class="text-slate-400" width="40"></iconify-icon>
                            </div>
                            <h3 class="text-lg font-semibold text-slate-800 mb-2">Belum Ada Data Pertumbuhan</h3>
                            <p class="text-slate-500 mb-4">Mulai input data pertumbuhan menggunakan form di sebelah kiri</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    @if($growthRecords->count() > 1)
        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const ctx = document.getElementById('growthChart').getContext('2d');
                    const chartData = @json($chartData);

                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: chartData.map(d => d.date),
                            datasets: [
                                {
                                    label: 'Berat Badan (kg)',
                                    data: chartData.map(d => d.weight),
                                    borderColor: '#FFCFDF',
                                    backgroundColor: 'rgba(255, 207, 223, 0.5)',
                                    tension: 0.4,
                                    fill: true,
                                    pointRadius: 5,
                                    pointHoverRadius: 7,
                                },
                                {
                                    label: 'Tinggi Badan (cm)',
                                    data: chartData.map(d => d.height),
                                    borderColor: '#A5DEE7',
                                    backgroundColor: 'rgba(165, 222, 231, 0.5)',
                                    tension: 0.4,
                                    fill: true,
                                    pointRadius: 5,
                                    pointHoverRadius: 7,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: {
                                        font: { size: 12 }
                                    }
                                },
                                tooltip: {
                                    mode: 'index',
                                    intersect: false,
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    title: {
                                        display: true,
                                        text: 'Tanggal Pengukuran'
                                    }
                                },
                                y: {
                                    beginAtZero: false,
                                    grid: {
                                        color: 'rgba(0, 0, 0, 0.05)'
                                    },
                                    title: {
                                        display: true,
                                        text: 'Nilai'
                                    }
                                }
                            }
                        }
                    });
                });
            </script>
        @endpush
    @endif
@endsection