@extends('layouts.app')

@section('title', 'Semua Peringatan Aktif - PRIMA-KID')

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
                            <h1 class="text-2xl font-bold text-slate-800">Semua Peringatan Aktif</h1>
                            <p class="text-sm text-slate-500">Daftar anak yang membutuhkan perhatian di Posyandu</p>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-6 py-8">
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200">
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
                            <div class="p-4 border-2 {{ $colorClass }} rounded-xl flex flex-col md:flex-row md:items-start justify-between gap-4">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-xl">{{ $severityInfo['icon'] }}</span>
                                        <h3 class="font-bold text-slate-800">{{ $alert->title }}</h3>
                                    </div>
                                    <p class="text-sm text-slate-600 mb-2">
                                        {{ $alert->child->name }} (Ortu: {{ optional($alert->child->user)->name ?? '-' }}) • {{ $alert->child->getAgeDisplay() }}
                                    </p>
                                    <p class="text-sm text-slate-700">{{ $alert->description }}</p>
                                    
                                    <div class="mt-3">
                                        <a href="{{ route('children.show', $alert->child) }}"
                                            class="inline-block px-4 py-2 bg-teal-600 text-white text-sm rounded-lg hover:bg-teal-700 transition font-semibold">
                                            Lihat Detail Anak
                                        </a>
                                    </div>
                                </div>
                                <div class="shrink-0">
                                    <span class="px-3 py-1 {{ $badgeClass }} text-xs font-semibold rounded-full">
                                        {{ $severityInfo['label'] }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-8 text-center flex flex-col items-center justify-center">
                        <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mb-4">
                            <iconify-icon icon="solar:check-circle-bold" class="text-emerald-600" width="40"></iconify-icon>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 mb-2">Tidak ada peringatan aktif</h3>
                        <p class="text-slate-600">Semua anak di Posyandu dalam kondisi baik saat ini.</p>
                    </div>
                @endif
            </div>
        </main>
    </div>
@endsection
