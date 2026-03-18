@extends('layouts.app')

@section('title', 'Buku KIA Digital - PRIMA-KID')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-gradient-to-r from-blue-600 via-blue-600 to-blue-600 text-white py-12 relative overflow-hidden">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-4 left-10 text-8xl">📚</div>
                <div class="absolute bottom-4 right-10 text-6xl">👶</div>
                <div class="absolute top-8 right-1/3 text-5xl">🍼</div>
            </div>
            <div class="max-w-7xl mx-auto px-6 relative z-10">
                <h1 class="text-4xl font-bold mb-2">📚 Buku KIA Digital</h1>
                <p class="text-blue-100 text-lg">Panduan lengkap untuk kesehatan dan tumbuh kembang anak</p>

                <!-- Result Info -->
                <div class="mt-4 flex items-center gap-3">
                    <span class="bg-white/20 backdrop-blur px-4 py-1.5 rounded-full text-sm font-medium">
                        📖 {{ $contents->total() }} konten edukasi
                    </span>
                    @if(request('search') || request('category') || request('age_group') || request('type'))
                        <a href="{{ route('educational.index') }}"
                            class="bg-white/20 backdrop-blur px-4 py-1.5 rounded-full text-sm font-medium hover:bg-white/30 transition">
                            ✕ Reset Filter
                        </a>
                    @endif
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-6 py-8">
            <!-- Filter Section -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 mb-8">
                <form method="GET" action="{{ route('educational.index') }}" id="filterForm">
                    <!-- Search Box -->
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">🔍 Cari Konten</label>
                        <div class="flex gap-2">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari topik, keyword, atau judul..."
                                class="flex-1 px-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                            <button type="submit"
                                class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition font-semibold">
                                Cari
                            </button>
                        </div>
                    </div>

                    <!-- Hidden fields to preserve filters -->
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('age_group'))
                        <input type="hidden" name="age_group" value="{{ request('age_group') }}">
                    @endif
                    @if(request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                </form>

                <!-- Age Group Filter -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">👶 Usia Anak</label>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('educational.index', array_merge(request()->except('age_group', 'page'), [])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('age_group') ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Semua Usia
                        </a>
                        @foreach($ageGroups as $key => $label)
                            @if($key !== 'semua_usia')
                                <a href="{{ route('educational.index', array_merge(request()->except('page'), ['age_group' => $key])) }}"
                                    class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('age_group') == $key ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                    {{ $label }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">📂 Kategori</label>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('educational.index', array_merge(request()->except('category', 'page'), [])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('category') ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Semua
                        </a>
                        @foreach($categories as $key => $label)
                            <a href="{{ route('educational.index', array_merge(request()->except('page'), ['category' => $key])) }}"
                                class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('category') == $key ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Type Filter -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">📝 Tipe Konten</label>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('educational.index', array_merge(request()->except('type', 'page'), [])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('type') ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            Semua
                        </a>
                        <a href="{{ route('educational.index', array_merge(request()->except('page'), ['type' => 'article'])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('type') == 'article' ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            📄 Artikel
                        </a>
                        <a href="{{ route('educational.index', array_merge(request()->except('page'), ['type' => 'video'])) }}"
                            class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('type') == 'video' ? 'bg-blue-600 text-white shadow-md shadow-blue-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                            🎥 Video
                        </a>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            @if($contents->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                    @foreach($contents as $content)
                        <a href="{{ route('educational.show', $content->slug) }}"
                            class="bg-white rounded-2xl overflow-hidden border border-slate-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 group">
                            <!-- Thumbnail -->
                            <div
                                class="aspect-video bg-gradient-to-br from-{{ $content->getCategoryColor() }}-400 to-{{ $content->getCategoryColor() }}-600 relative overflow-hidden">
                                @if($content->thumbnail)
                                    <img src="{{ asset('storage/' . $content->thumbnail) }}" alt="{{ $content->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-white text-6xl">
                                        @if($content->type === 'video')
                                            🎥
                                        @else
                                            📄
                                        @endif
                                    </div>
                                @endif
                                <!-- Type Badge -->
                                <div
                                    class="absolute top-3 right-3 px-3 py-1 bg-white/90 backdrop-blur rounded-full text-xs font-semibold">
                                    {{ $content->getTypeDisplay() }}
                                </div>
                                <!-- Age Group Badge -->
                                @if($content->target_age_group)
                                    <div
                                        class="absolute top-3 left-3 px-3 py-1 bg-black/50 backdrop-blur text-white rounded-full text-xs font-semibold">
                                        {{ $content->getAgeGroupDisplay() }}
                                    </div>
                                @endif
                            </div>

                            <!-- Content Info -->
                            <div class="p-5">
                                <!-- Badges Row -->
                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span
                                        class="inline-block px-3 py-1 bg-{{ $content->getCategoryColor() }}-100 text-{{ $content->getCategoryColor() }}-700 text-xs font-semibold rounded-full">
                                        {{ $content->getCategoryDisplay() }}
                                    </span>
                                    @if($content->sub_category)
                                        <span
                                            class="inline-block px-3 py-1 bg-slate-100 text-slate-600 text-xs font-semibold rounded-full">
                                            {{ $content->getSubCategoryDisplay() }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Title -->
                                <h3
                                    class="font-bold text-slate-800 text-lg mb-2 group-hover:text-blue-600 transition line-clamp-2">
                                    {{ $content->title }}
                                </h3>

                                <!-- Meta Info -->
                                <div class="flex items-center justify-between text-xs text-slate-500">
                                    <span>👁️ {{ number_format($content->view_count) }} views</span>
                                    <span>{{ $content->published_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $contents->withQueryString()->links() }}
                </div>
            @else
                <!-- Empty State -->
                <div class="bg-white rounded-2xl p-12 text-center border border-slate-200">
                    <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-5xl">📭</span>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Tidak Ada Konten</h3>
                    <p class="text-slate-500 mb-4">
                        @if(request('search'))
                            Tidak ditemukan hasil untuk "<strong>{{ request('search') }}</strong>"
                        @elseif(request('category') || request('age_group') || request('type'))
                            Belum ada konten untuk filter yang dipilih
                        @else
                            Belum ada konten edukasi tersedia
                        @endif
                    </p>
                    @if(request('search') || request('category') || request('age_group') || request('type'))
                        <a href="{{ route('educational.index') }}"
                            class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition font-semibold">
                            ← Lihat Semua Konten
                        </a>
                    @endif
                </div>
            @endif
        </main>
    </div>
@endsection