{{-- Meal Plan Card Component --}}
<a href="{{ route('meals.show', $meal) }}"
    class="bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group block">
    <!-- Card Header with Color -->
    <div class="bg-gradient-to-br from-{{ $meal->getAgeGroupColor() }}-400 to-{{ $meal->getAgeGroupColor() }}-600 p-5 text-white relative">
        <div class="absolute top-3 right-3 px-3 py-1 bg-white/90 backdrop-blur rounded-full text-xs font-bold text-{{ $meal->getAgeGroupColor() }}-700">
            {{ $meal->getFormattedCost() }}
        </div>
        <span class="text-4xl block mb-2">🥣</span>
        <h3 class="font-bold text-lg leading-tight line-clamp-2 group-hover:underline">{{ $meal->name }}</h3>
    </div>

    <!-- Card Body -->
    <div class="p-5">
        <!-- Description -->
        <p class="text-slate-500 text-sm mb-4 line-clamp-2">{{ $meal->description }}</p>

        <!-- Ingredients Preview -->
        <div class="mb-4">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide mb-2">Bahan Utama</p>
            <div class="flex flex-wrap gap-1.5">
                @foreach(array_slice($meal->ingredients ?? [], 0, 4) as $ingredient)
                    <span class="px-2 py-1 bg-emerald-50 text-emerald-700 text-xs rounded-lg font-medium">
                        {{ $ingredient['name'] }}
                    </span>
                @endforeach
                @if(count($meal->ingredients ?? []) > 4)
                    <span class="px-2 py-1 bg-slate-100 text-slate-500 text-xs rounded-lg font-medium">
                        +{{ count($meal->ingredients) - 4 }} lagi
                    </span>
                @endif
            </div>
        </div>

        <!-- Nutrition Quick Info -->
        @if($meal->calories || $meal->protein)
            <div class="flex gap-3 mb-4">
                @if($meal->calories)
                    <div class="flex items-center gap-1.5 px-2.5 py-1.5 bg-amber-50 rounded-lg">
                        <span class="text-xs">🔥</span>
                        <span class="text-xs font-bold text-amber-700">{{ $meal->calories }} kkal</span>
                    </div>
                @endif
                @if($meal->protein)
                    <div class="flex items-center gap-1.5 px-2.5 py-1.5 bg-blue-50 rounded-lg">
                        <span class="text-xs">💪</span>
                        <span class="text-xs font-bold text-blue-700">{{ $meal->protein }}g protein</span>
                    </div>
                @endif
            </div>
        @endif

        <!-- Footer -->
        <div class="flex items-center justify-between text-xs text-slate-500 pt-3 border-t border-slate-100">
            <span class="flex items-center gap-1">
                {{ $meal->getAgeGroupDisplay() }}
            </span>
            @if($meal->uses_local_ingredients)
                <span class="flex items-center gap-1 text-emerald-600 font-medium">
                    🌿 Bahan Lokal
                </span>
            @endif
        </div>
    </div>
</a>
