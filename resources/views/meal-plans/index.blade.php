@extends('layouts.app')

@section('title', 'Smart Budget MPASI - PRIMA-KID')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-gradient-to-r from-emerald-600 via-emerald-600 to-teal-600 text-white py-12 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-4 left-10 text-8xl">🥣</div>
                <div class="absolute bottom-2 right-16 text-6xl">🥕</div>
                <div class="absolute top-6 right-1/3 text-5xl">🍚</div>
            </div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <h1 class="text-4xl font-bold mb-2">🥣 Smart Budget MPASI</h1>
                <p class="text-emerald-100 text-lg">Resep MPASI bergizi dengan bahan lokal dan harga terjangkau</p>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <span class="bg-white/20 backdrop-blur px-4 py-1.5 rounded-full text-sm font-medium">
                        📋 {{ $mealPlans->count() }} resep tersedia
                    </span>
                    @if(request()->hasAny(['age_group', 'search', 'local_only', 'max_budget']))
                        <a href="{{ route('meals.index') }}"
                            class="bg-white/20 backdrop-blur px-4 py-1.5 rounded-full text-sm font-medium hover:bg-white/30 transition">
                            ✕ Reset Filter
                        </a>
                    @endif
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-6 py-8">
            <!-- Filter Section -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 mb-8">
                <!-- Search -->
                <div class="mb-5">
                    <form method="GET" action="{{ route('meals.index') }}">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">🔍 Cari Resep</label>
                        <div class="flex gap-2">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama resep atau bahan..."
                                class="flex-1 px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition">
                            @if(request('age_group'))
                                <input type="hidden" name="age_group" value="{{ request('age_group') }}">
                            @endif
                            <button type="submit"
                                class="px-6 py-3 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition font-semibold">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Age Group Filter -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">👶 Usia Anak</label>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('meals.index', array_merge(request()->except('age_group', 'page'), [])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('age_group') ? 'bg-emerald-600 text-white shadow-md shadow-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Semua Usia
                        </a>
                        @foreach($ageGroups as $key => $label)
                            <a href="{{ route('meals.index', array_merge(request()->except('page'), ['age_group' => $key])) }}"
                                class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('age_group') == $key ? 'bg-emerald-600 text-white shadow-md shadow-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Budget Filter -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">💰 Budget per Porsi</label>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('meals.index', array_merge(request()->except('max_budget', 'page'), [])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('max_budget') ? 'bg-amber-500 text-white shadow-md shadow-amber-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Semua
                        </a>
                        <a href="{{ route('meals.index', array_merge(request()->except('page'), ['max_budget' => 5000])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('max_budget') == 5000 ? 'bg-amber-500 text-white shadow-md shadow-amber-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            💚 < Rp 5.000
                        </a>
                        <a href="{{ route('meals.index', array_merge(request()->except('page'), ['max_budget' => 10000])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('max_budget') == 10000 ? 'bg-amber-500 text-white shadow-md shadow-amber-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            💛 < Rp 10.000
                        </a>
                        <a href="{{ route('meals.index', array_merge(request()->except('page'), ['max_budget' => 15000])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('max_budget') == 15000 ? 'bg-amber-500 text-white shadow-md shadow-amber-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            🧡 < Rp 15.000
                        </a>
                    </div>
                </div>
            </div>

            <!-- Meal Plans Display -->
            @if($mealPlans->count() > 0)
                @if(request('age_group'))
                    {{-- Single age group: flat grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($mealPlans as $meal)
                            @include('meal-plans._card', ['meal' => $meal])
                        @endforeach
                    </div>
                @else
                    {{-- All: grouped by age --}}
                    @foreach($grouped as $ageKey => $meals)
                        @php
                            $ageLabel = $ageGroups[$ageKey] ?? $ageKey;
                        @endphp
                        <div class="mb-10">
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-2xl font-bold text-slate-800">{{ $ageLabel }}</h2>
                                <a href="{{ route('meals.index', ['age_group' => $ageKey]) }}"
                                    class="text-emerald-600 hover:text-emerald-700 font-semibold text-sm">
                                    Lihat Semua →
                                </a>
                            </div>
                            <p class="text-slate-500 text-sm mb-4">{{ (new \App\Models\MealPlan(['age_group' => $ageKey]))->getAgeGroupTips() }}</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($meals as $meal)
                                    @include('meal-plans._card', ['meal' => $meal])
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @endif
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-2xl p-12 text-center border border-slate-200">
                    <div class="w-24 h-24 bg-emerald-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-5xl">🍽️</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Tidak Ada Resep</h3>
                    <p class="text-slate-500 mb-4">
                        @if(request('search'))
                            Tidak ditemukan resep untuk "<strong>{{ request('search') }}</strong>"
                        @else
                            Tidak ada resep untuk filter yang dipilih
                        @endif
                    </p>
                    <a href="{{ route('meals.index') }}"
                        class="inline-flex items-center px-6 py-3 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition font-semibold">
                        ← Lihat Semua Resep
                    </a>
                </div>
            @endif
        </main>
    </div>
@endsection
