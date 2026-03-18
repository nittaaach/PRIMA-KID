@extends('layouts.app')

@section('title', $content->title . ' - Buku KIA Digital')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-4xl mx-auto px-6 py-4">
                <a href="{{ route('educational.index') }}"
                    class="inline-flex items-center text-blue-600 hover:text-blue-700 font-semibold mb-4 transition">
                    ← Kembali ke Daftar Artikel
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-4xl mx-auto px-6 py-8">
            <!-- Article Header -->
            <article class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 mb-8">
                <!-- Badges Row -->
                <div class="flex flex-wrap gap-2 mb-4">
                    <!-- Category Badge -->
                    <span
                        class="inline-block px-4 py-2 bg-{{ $content->getCategoryColor() }}-100 text-{{ $content->getCategoryColor() }}-700 text-sm font-semibold rounded-full">
                        {{ $content->getCategoryDisplay() }}
                    </span>

                    <!-- Age Group Badge -->
                    @if($content->target_age_group)
                        <span
                            class="inline-block px-4 py-2 bg-{{ $content->getAgeGroupColor() }}-100 text-{{ $content->getAgeGroupColor() }}-700 text-sm font-semibold rounded-full">
                            {{ $content->getAgeGroupDisplay() }}
                        </span>
                    @endif

                    <!-- Sub-category Badge -->
                    @if($content->sub_category)
                        <span
                            class="inline-block px-4 py-2 bg-slate-100 text-slate-600 text-sm font-semibold rounded-full">
                            {{ $content->getSubCategoryDisplay() }}
                        </span>
                    @endif
                </div>

                <!-- Title -->
                <h1 class="text-4xl font-bold text-slate-900 mb-4">{{ $content->title }}</h1>

                <!-- Meta Info -->
                <div class="flex flex-wrap items-center gap-4 text-sm text-slate-600 mb-6 pb-6 border-b border-slate-200">
                    @if($content->author)
                        <span class="flex items-center gap-1">✍️ {{ $content->author }}</span>
                    @endif
                    <span class="flex items-center gap-1">📅 {{ $content->published_at->format('d M Y') }}</span>
                    <span class="flex items-center gap-1">👁️ {{ number_format($content->view_count) }} views</span>
                    <span class="flex items-center gap-1">{{ $content->getTypeDisplay() }}</span>
                </div>

                <!-- Age Group Info Box -->
                @if($content->target_age_group && $content->target_age_group !== 'semua_usia')
                    <div class="bg-gradient-to-r from-blue-50 to-blue-50 border border-blue-200 rounded-xl p-4 mb-6 flex items-center gap-3">
                        <span class="text-2xl">👶</span>
                        <div>
                            <p class="font-semibold text-blue-800 text-sm">Konten ini cocok untuk usia:</p>
                            <p class="text-blue-600 font-bold">{{ $content->getAgeGroupDisplay() }}</p>
                        </div>
                    </div>
                @endif

                <!-- Video Embed -->
                @if($content->type === 'video' && $content->video_url)
                    <div class="aspect-video mb-8 rounded-xl overflow-hidden shadow-lg">
                        @if(str_contains($content->video_url, 'youtube.com') || str_contains($content->video_url, 'youtu.be'))
                            @php
                                // Extract YouTube ID
                                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\s]+)/', $content->video_url, $matches);
                                $youtubeId = $matches[1] ?? null;
                            @endphp
                            @if($youtubeId)
                                <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $youtubeId }}" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            @endif
                        @else
                            <video controls class="w-full h-full">
                                <source src="{{ $content->video_url }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @endif
                    </div>
                @endif

                <!-- Thumbnail for Articles -->
                @if($content->type === 'article' && $content->thumbnail)
                    <div class="mb-8 rounded-xl overflow-hidden">
                        <img src="{{ asset('storage/' . $content->thumbnail) }}" alt="{{ $content->title }}" class="w-full">
                    </div>
                @endif

                <!-- Content Body -->
                <div class="prose prose-lg max-w-none prose-headings:text-slate-800 prose-p:text-slate-600 prose-strong:text-slate-800">
                    {!! nl2br(e($content->content)) !!}
                </div>
            </article>

            <!-- Related Content -->
            @if($relatedContents->count() > 0)
                <div class="mt-12">
                    <h2 class="text-2xl font-bold text-slate-800 mb-6">📖 Artikel Terkait</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($relatedContents as $related)
                            <a href="{{ route('educational.show', $related->slug) }}"
                                class="bg-white rounded-xl overflow-hidden border border-slate-200 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group">
                                <!-- Thumbnail -->
                                <div
                                    class="aspect-video bg-gradient-to-br from-{{ $related->getCategoryColor() }}-400 to-{{ $related->getCategoryColor() }}-600 relative">
                                    @if($related->thumbnail)
                                        <img src="{{ asset('storage/' . $related->thumbnail) }}" alt="{{ $related->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-white text-4xl">
                                            @if($related->type === 'video')
                                                🎥
                                            @else
                                                📄
                                            @endif
                                        </div>
                                    @endif
                                    @if($related->target_age_group)
                                        <div class="absolute top-2 left-2 px-2 py-1 bg-black/50 backdrop-blur text-white rounded-full text-xs font-semibold">
                                            {{ $related->getAgeGroupDisplay() }}
                                        </div>
                                    @endif
                                </div>

                                <!-- Info -->
                                <div class="p-4">
                                    <h3 class="font-bold text-slate-800 group-hover:text-blue-600 transition line-clamp-2 mb-2">
                                        {{ $related->title }}
                                    </h3>
                                    <div class="flex items-center justify-between text-xs text-slate-500">
                                        <span>👁️ {{ number_format($related->view_count) }}</span>
                                        <span>{{ $related->published_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </main>
    </div>
@endsection