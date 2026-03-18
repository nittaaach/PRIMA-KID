@extends('layouts.app')

@section('title', $mealPlan->name . ' - Smart Budget MPASI')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-4xl mx-auto px-6 py-4">
                <a href="{{ route('meals.index') }}"
                    class="inline-flex items-center text-emerald-600 hover:text-emerald-700 font-semibold transition">
                    ← Kembali ke Daftar Resep
                </a>
            </div>
        </header>

        <main class="max-w-4xl mx-auto px-6 py-8">
            <!-- Recipe Header -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-8">
                <!-- Color Banner -->
                <div class="bg-gradient-to-r from-{{ $mealPlan->getAgeGroupColor() }}-600 to-{{ $mealPlan->getAgeGroupColor() }}-600 p-8 text-white">
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="px-4 py-1.5 bg-white/20 backdrop-blur rounded-full text-sm font-semibold">
                            {{ $mealPlan->getAgeGroupDisplay() }}
                        </span>
                        @if($mealPlan->uses_local_ingredients)
                            <span class="px-4 py-1.5 bg-white/20 backdrop-blur rounded-full text-sm font-semibold">
                                🌿 Bahan Lokal
                            </span>
                        @endif
                    </div>
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $mealPlan->name }}</h1>
                    <p class="text-white/80">{{ $mealPlan->description }}</p>
                </div>

                <div class="p-8">
                    <!-- Quick Info Cards -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        <div class="bg-emerald-50 rounded-xl p-4 text-center">
                            <span class="text-2xl block mb-1">💰</span>
                            <p class="text-xs text-slate-500">Estimasi Biaya</p>
                            <p class="font-bold text-emerald-700 text-lg">{{ $mealPlan->getFormattedCost() }}</p>
                        </div>
                        <div class="bg-blue-50 rounded-xl p-4 text-center">
                            <span class="text-2xl block mb-1">👶</span>
                            <p class="text-xs text-slate-500">Usia</p>
                            <p class="font-bold text-blue-700 text-lg">{{ $mealPlan->age_group }} bulan</p>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-4 text-center">
                            <span class="text-2xl block mb-1">🍽️</span>
                            <p class="text-xs text-slate-500">Porsi</p>
                            <p class="font-bold text-amber-700 text-lg">{{ $mealPlan->portion_guide ?? '1 porsi' }}</p>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-4 text-center">
                            <span class="text-2xl block mb-1">🔥</span>
                            <p class="text-xs text-slate-500">Kalori</p>
                            <p class="font-bold text-amber-700 text-lg">{{ $mealPlan->calories ?? '-' }} kkal</p>
                        </div>
                    </div>

                    <!-- Nutrition Info -->
                    @if($mealPlan->protein || $mealPlan->fat || $mealPlan->carbs)
                        <div class="bg-gradient-to-r from-blue-50 to-blue-50 border border-blue-200 rounded-xl p-5 mb-8">
                            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                                <span>📊</span> Kandungan Gizi per Porsi
                            </h3>
                            <div class="grid grid-cols-3 gap-4">
                                <!-- Protein -->
                                <div class="text-center">
                                    <div class="w-16 h-16 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-2">
                                        <span class="text-blue-700 font-bold text-lg">{{ $mealPlan->protein ?? 0 }}g</span>
                                    </div>
                                    <p class="text-xs font-semibold text-blue-700">💪 Protein</p>
                                    <div class="mt-1 h-1.5 bg-blue-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-blue-500 rounded-full" style="width: {{ min(($mealPlan->protein ?? 0) / 15 * 100, 100) }}%"></div>
                                    </div>
                                </div>
                                <!-- Fat -->
                                <div class="text-center">
                                    <div class="w-16 h-16 mx-auto bg-amber-100 rounded-full flex items-center justify-center mb-2">
                                        <span class="text-amber-700 font-bold text-lg">{{ $mealPlan->fat ?? 0 }}g</span>
                                    </div>
                                    <p class="text-xs font-semibold text-amber-700">🧈 Lemak</p>
                                    <div class="mt-1 h-1.5 bg-amber-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-amber-500 rounded-full" style="width: {{ min(($mealPlan->fat ?? 0) / 15 * 100, 100) }}%"></div>
                                    </div>
                                </div>
                                <!-- Carbs -->
                                <div class="text-center">
                                    <div class="w-16 h-16 mx-auto bg-emerald-100 rounded-full flex items-center justify-center mb-2">
                                        <span class="text-emerald-700 font-bold text-lg">{{ $mealPlan->carbs ?? 0 }}g</span>
                                    </div>
                                    <p class="text-xs font-semibold text-emerald-700">🌾 Karbo</p>
                                    <div class="mt-1 h-1.5 bg-emerald-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(($mealPlan->carbs ?? 0) / 35 * 100, 100) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Age Group Tips -->
                    <div class="bg-gradient-to-r from-blue-50 to-blue-50 border border-blue-200 rounded-xl p-4 mb-8 flex items-start gap-3">
                        <span class="text-2xl">💡</span>
                        <div>
                            <p class="font-semibold text-blue-800 text-sm">Tips untuk Usia {{ $mealPlan->age_group }} Bulan</p>
                            <p class="text-blue-600 text-sm">{{ $mealPlan->getAgeGroupTips() }}</p>
                        </div>
                    </div>

                    <!-- Ingredients Table -->
                    <div class="mb-8">
                        <h2 class="text-xl font-bold text-slate-800 mb-4 flex items-center gap-2">
                            🥕 Bahan-Bahan
                        </h2>
                        <div class="bg-slate-50 rounded-xl overflow-hidden">
                            <table class="w-full">
                                <thead>
                                    <tr class="bg-slate-100">
                                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Bahan</th>
                                        <th class="text-left px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Jumlah</th>
                                        <th class="text-right px-4 py-3 text-xs font-semibold text-slate-600 uppercase">Harga</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mealPlan->ingredients ?? [] as $ingredient)
                                        <tr class="border-t border-slate-200">
                                            <td class="px-4 py-3 font-medium text-slate-700">{{ $ingredient['name'] }}</td>
                                            <td class="px-4 py-3 text-slate-500">{{ $ingredient['qty'] }} {{ $ingredient['unit'] }}</td>
                                            <td class="px-4 py-3 text-right text-slate-600 font-medium">Rp {{ number_format($ingredient['price'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="border-t-2 border-emerald-200 bg-emerald-50">
                                        <td colspan="2" class="px-4 py-3 font-bold text-emerald-800">Total Estimasi</td>
                                        <td class="px-4 py-3 text-right font-bold text-emerald-700 text-lg">{{ $mealPlan->getFormattedCost() }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- Preparation Steps -->
                    @if($mealPlan->preparation_steps)
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-slate-800 mb-4 flex items-center gap-2">
                                👩‍🍳 Cara Membuat
                            </h2>
                            <div class="space-y-3">
                                @foreach(explode("\n", $mealPlan->preparation_steps) as $i => $step)
                                    @if(trim($step))
                                        <div class="flex gap-4 items-start">
                                            <span class="flex-shrink-0 w-8 h-8 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center font-bold text-sm">
                                                {{ $i + 1 }}
                                            </span>
                                            <p class="text-slate-600 pt-1">{{ trim($step) }}</p>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Related Meals -->
            @if($relatedMeals->count() > 0)
                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6">🥣 Resep Lainnya untuk Usia {{ $mealPlan->age_group }} Bulan</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedMeals as $meal)
                            @include('meal-plans._card', ['meal' => $meal])
                        @endforeach
                    </div>
                </div>
            @endif
        </main>
    </div>
@endsection
