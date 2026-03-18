@extends('layouts.app')

@section('title', 'Daftar Anak - PRIMA-KID')

@section('content')
    <div class="min-h-screen bg-slate-50">
        <!-- Header -->
        <header class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <a href="{{ Auth::user()->isKader() ? '/kader/dashboard' : '/parent/dashboard' }}"
                            class="w-10 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-slate-600 hover:bg-slate-200 transition">
                            <iconify-icon icon="solar:arrow-left-bold" width="20"></iconify-icon>
                        </a>
                        <div>
                            <h1 class="text-2xl font-bold text-slate-800">Daftar Anak</h1>
                            <p class="text-sm text-slate-500">
                                {{ Auth::user()->isKader() ? 'Manajemen data anak & input pertumbuhan' : 'Daftar anak Anda' }}
                            </p>
                        </div>
                    </div>
                    @if(Auth::user()->isKader() || Auth::user()->isAdmin())
                        <a href="{{ route('children.create') }}"
                            class="px-4 py-2 bg-gradient-to-r from-teal-600 to-teal-600 text-white rounded-lg hover:shadow-lg transition flex items-center gap-2 font-semibold">
                            <iconify-icon icon="solar:user-plus-bold" width="20"></iconify-icon>
                            Tambah Anak
                        </a>
                    @endif
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-6 py-8">
            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3">
                    <iconify-icon icon="solar:check-circle-bold" class="text-emerald-500" width="24"></iconify-icon>
                    <p class="text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif

            @if(Auth::user()->isKader() || Auth::user()->isAdmin())
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
                            <!-- Header & Toolbar -->
                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
                                <h2 class="text-xl font-bold text-slate-800 flex items-center gap-2 min-w-max">
                                    <iconify-icon icon="solar:users-group-rounded-bold" class="text-pink-400" width="28"></iconify-icon>
                                    Data Anak Posyandu
                                </h2>

                                <form method="GET" action="{{ route('kader.children.index') }}" class="flex flex-col md:flex-row items-center gap-3 w-full justify-end">
                                    <!-- Search Input -->
                                    <div class="relative w-full md:w-64">
                                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/NIK..."
                                            class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                                        <iconify-icon icon="solar:magnifer-bold" class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" width="18"></iconify-icon>
                                    </div>
                                    
                                    <div class="flex items-center gap-2 shrink-0">
                                        <label for="per_page" class="text-sm text-slate-500 whitespace-nowrap">Tampilkan:</label>
                                        <select name="per_page" id="per_page" onchange="this.form.submit()" class="px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                            <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                        </select>
                                    </div>
                                    <div class="h-6 w-px bg-slate-200 hidden md:block"></div>
                                    <div class="flex items-center gap-2">
                                        <select name="sort_by" onchange="this.form.submit()" class="px-3 py-2 border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-teal-500 focus:border-transparent">
                                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Terbaru</option>
                                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Nama Anak</option>
                                            <option value="date_of_birth" {{ request('sort_by') == 'date_of_birth' ? 'selected' : '' }}>Usia</option>
                                            <option value="gender" {{ request('sort_by') == 'gender' ? 'selected' : '' }}>Jenis Kelamin</option>
                                        </select>
                                        
                                        <input type="hidden" name="order" value="{{ request('order') == 'desc' ? 'asc' : 'desc' }}">
                                        <button type="submit" class="p-2 border border-slate-200 rounded-lg text-slate-500 hover:bg-slate-50 transition" title="Pindah Urutan (Naik/Turun)">
                                            @if(request('order', 'desc') == 'desc')
                                                <iconify-icon icon="solar:sort-from-bottom-to-top-bold" width="20"></iconify-icon>
                                            @else
                                                <iconify-icon icon="solar:sort-from-top-to-bottom-bold" width="20"></iconify-icon>
                                            @endif
                                        </button>
                                    </div>
                                </form>
                            </div>
                            
                            @if($children->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="border-b-2 border-slate-100">
                                                <th class="py-4 font-semibold text-slate-500 text-sm">Nama Lengkap</th>
                                                <th class="py-4 font-semibold text-slate-500 text-sm">Usia</th>
                                                <th class="py-4 font-semibold text-slate-500 text-sm">L/P</th>
                                                <th class="py-4 font-semibold text-slate-500 text-sm">Status</th>
                                                <th class="py-4 font-semibold text-slate-500 text-sm text-center">Imunisasi</th>
                                                <th class="py-4 font-semibold text-slate-500 text-sm text-center">Kunjungan</th>
                                                <th class="py-4 font-semibold text-slate-500 text-sm text-right pr-4">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($children as $child)
                                                @php
                                                    $latestGrowth = $child->growthRecords->first();
                                                    $statusText = $latestGrowth ? $latestGrowth->status : 'Belum Ada';
                                                    $statusColor = match($statusText) {
                                                        'Gizi Baik' => 'bg-emerald-100 text-emerald-700',
                                                        'Gizi Kurang' => 'bg-amber-100 text-amber-700',
                                                        'Gizi Buruk' => 'bg-rose-100 text-rose-700',
                                                        'Beresiko Gizi Lebih' => 'bg-blue-100 text-blue-700',
                                                        'Belum Ada' => 'bg-slate-100 text-slate-500',
                                                        default => 'bg-slate-100 text-slate-600',
                                                    };
                                                @endphp
                                                <tr class="border-b border-slate-50 hover:bg-slate-50 transition">
                                                    <td class="py-5">
                                                        <a href="{{ route('children.show', $child) }}" class="font-bold text-slate-800 hover:text-teal-600 transition truncate block max-w-xs">{{ $child->name }}</a>
                                                        <span class="text-xs text-slate-400 block mt-1">{{ optional($child->user)->name ?? 'Ortu tidak tertaut' }}</span>
                                                    </td>
                                                    <td class="py-5 text-sm text-slate-500 whitespace-nowrap">{{ $child->getAgeDisplay() }}</td>
                                                    <td class="py-5 text-sm text-slate-600">
                                                        @if($child->gender == 'L')
                                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-xs" style="background-color: #E0F9B5; color: #5d7e2e;">
                                                                L
                                                            </div>
                                                        @else
                                                            <div class="w-8 h-8 rounded-lg flex items-center justify-center font-bold text-xs" style="background-color: #FFCFDF; color: #a43058;">
                                                                P
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td class="py-5 text-sm">
                                                        <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $statusColor }} whitespace-nowrap">
                                                            {{ $statusText }}
                                                        </span>
                                                    </td>
                                                    <td class="py-5 text-sm font-semibold text-slate-600 text-center">
                                                        {{ $child->immunizationRecords->count() }}x
                                                    </td>
                                                    <td class="py-5 text-sm font-semibold text-slate-600 text-center">
                                                        {{ $child->growthRecords->count() }}x
                                                    </td>
                                                    <td class="py-5 text-right pr-4">
                                                        <a href="{{ route('children.show', $child) }}" class="inline-flex items-center justify-center w-10 h-10 rounded-xl transition hover:opacity-80 shadow-sm" style="background-color: #FEFCC9;" title="Lihat Profil Anak">
                                                            <iconify-icon icon="solar:eye-bold" class="text-pink-400" width="20"></iconify-icon>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination Section -->
                                <div class="mt-6 flex flex-col md:flex-row items-center justify-between border-t border-slate-100 pt-6">
                                    <div class="text-sm text-slate-500 mb-4 md:mb-0">
                                        Menampilkan <span class="font-semibold text-slate-700">{{ $children->firstItem() }}</span> hingga <span class="font-semibold text-slate-700">{{ $children->lastItem() }}</span> dari <span class="font-semibold text-slate-700">{{ $children->total() }}</span> anak
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <!-- Previous Button -->
                                        @if ($children->onFirstPage())
                                            <span class="px-4 py-2 text-sm font-medium text-slate-400 bg-slate-50 rounded-xl cursor-not-allowed">
                                                Previous
                                            </span>
                                        @else
                                            <a href="{{ $children->previousPageUrl() }}" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition">
                                                Previous
                                            </a>
                                        @endif

                                        <!-- Next Button -->
                                        @if ($children->hasMorePages())
                                            <a href="{{ $children->nextPageUrl() }}" class="px-4 py-2 text-sm font-medium text-slate-700 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition">
                                                Next
                                            </a>
                                        @else
                                            <span class="px-4 py-2 text-sm font-medium text-slate-400 bg-slate-50 rounded-xl cursor-not-allowed">
                                                Next
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <iconify-icon icon="solar:users-group-rounded-bold" class="text-slate-400" width="32"></iconify-icon>
                                    </div>
                                    <p class="text-slate-500 mb-2">Belum ada data anak di Posyandu ini.</p>
                                    <a href="{{ route('children.create') }}" class="text-teal-600 font-semibold hover:underline">Tambah data anak pertama</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <!-- Layout for Parents -->
                @if($children->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($children as $child)
                            <a href="{{ route('children.show', $child) }}" class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 hover:shadow-md transition group">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-16 h-16 bg-gradient-to-br from-teal-100 to-blue-100 rounded-2xl flex items-center justify-center">
                                        <iconify-icon icon="solar:user-rounded-bold" class="text-teal-600" width="32"></iconify-icon>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-slate-800 text-lg group-hover:text-teal-600 transition">{{ $child->name }}</h3>
                                        <p class="text-sm text-slate-500">{{ $child->getAgeDisplay() }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between text-sm">
                                    <span class="text-slate-500">Jenis Kelamin:</span>
                                    <span class="font-semibold text-slate-700">{{ $child->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-2xl p-12 shadow-sm border border-slate-200 text-center">
                        <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <iconify-icon icon="solar:user-rounded-bold" class="text-slate-400" width="40"></iconify-icon>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-800 mb-2">Belum Ada Data Anak</h3>
                        <p class="text-slate-500">Silakan hubungi Kader Posyandu untuk menambahkan data anak Anda.</p>
                    </div>
                @endif
            @endif
        </main>
    </div>
@endsection
