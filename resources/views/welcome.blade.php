@extends('layouts.app')

@section('title', 'PRIMA-KID - Platform Digital Posyandu untuk Pencegahan Stunting')

@section('content')
    <!-- Hero Section -->
    <section class="min-h-screen bg-gradient-to-br from-teal-50 to-blue-50 relative overflow-hidden">
        <!-- Decorative Background -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-teal-200 rounded-full blur-3xl opacity-20 -mr-48 -mt-48"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-blue-200 rounded-full blur-3xl opacity-20 -ml-48 -mb-48"></div>

        <div class="relative max-w-7xl mx-auto px-6 py-20">
            <!-- Logo & Brand -->
            <div class="text-center mb-16">
                <div class="inline-flex items-center gap-4 mb-6">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-teal-600 to-teal-600 rounded-3xl flex items-center justify-center text-white shadow-2xl shadow-teal-200">
                        <iconify-icon icon="solar:heart-pulse-bold" width="40"></iconify-icon>
                    </div>
                    <div class="text-left">
                        <h1
                            class="text-6xl font-bold bg-gradient-to-r from-teal-600 to-blue-600 bg-clip-text text-transparent">
                            PRIMA-KID</h1>
                        <p class="text-sm text-slate-500 tracking-wider">Digital Health Platform</p>
                    </div>
                </div>
                <p class="text-2xl text-slate-700 max-w-3xl mx-auto font-medium leading-relaxed">
                    Program Riwayat & Intervensi Monitoring Anak<br>
                    <span class="text-teal-600">Kesehatan Indonesia Digital</span>
                </p>
                <p class="text-lg text-slate-500 mt-4 max-w-2xl mx-auto">
                    Sistem pendamping Posyandu untuk pemantauan tumbuh kembang anak usia 0-6 tahun,<br>
                    dengan fokus pada <strong>1000 Hari Pertama Kehidupan</strong>
                </p>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-20">
                <a href="#features"
                    class="px-8 py-4 bg-gradient-to-r from-teal-600 to-teal-600 text-white rounded-2xl font-semibold shadow-lg shadow-teal-200 hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center gap-2">
                    <iconify-icon icon="solar:rocket-2-bold" width="24"></iconify-icon>
                    Jelajahi Fitur
                </a>
                <a href="#login"
                    class="px-8 py-4 bg-white text-teal-700 rounded-2xl font-semibold border-2 border-teal-200 hover:bg-teal-50 hover:border-teal-300 transition-all duration-300 flex items-center gap-2">
                    <iconify-icon icon="solar:login-3-bold" width="24"></iconify-icon>
                    Masuk Sekarang
                </a>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white/80 backdrop-blur-sm p-6 rounded-2xl border border-white shadow-lg text-center">
                    <div class="text-4xl font-bold text-teal-600 mb-2">0-6</div>
                    <p class="text-sm text-slate-600">Tahun Usia Anak</p>
                </div>
                <div class="bg-white/80 backdrop-blur-sm p-6 rounded-2xl border border-white shadow-lg text-center">
                    <div class="text-4xl font-bold text-emerald-600 mb-2">1000</div>
                    <p class="text-sm text-slate-600">HPK (Hari Pertama Kehidupan)</p>
                </div>
                <div class="bg-white/80 backdrop-blur-sm p-6 rounded-2xl border border-white shadow-lg text-center">
                    <div class="text-4xl font-bold text-blue-600 mb-2">100%</div>
                    <p class="text-sm text-slate-600">Digital & Real-time</p>
                </div>
                <div class="bg-white/80 backdrop-blur-sm p-6 rounded-2xl border border-white shadow-lg text-center">
                    <div class="text-4xl font-bold text-amber-600 mb-2">24/7</div>
                    <p class="text-sm text-slate-600">Akses Kapan Saja</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-slate-800 mb-4">Fitur Unggulan</h2>
                <p class="text-lg text-slate-500">Solusi komprehensif untuk pemantauan kesehatan anak</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div
                    class="group bg-gradient-to-br from-teal-50 to-teal-100 p-8 rounded-3xl border border-teal-200 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-teal-600 to-teal-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:scale-110 transition-transform">
                        <iconify-icon icon="solar:chart-2-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Digital Growth Monitoring</h3>
                    <p class="text-slate-600 mb-4">Pemantauan pertumbuhan digital dengan grafik interaktif. Status
                        ditampilkan dengan indikator warna:</p>
                    <ul class="space-y-2 text-sm">
                        <li class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-emerald-500 rounded-full"></span>
                            <span class="text-slate-700">Normal - Pertumbuhan baik</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-amber-500 rounded-full"></span>
                            <span class="text-slate-700">Perlu Perhatian</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-teal-500 rounded-full"></span>
                            <span class="text-slate-700">Risiko - Perlu tindakan</span>
                        </li>
                    </ul>
                </div>

                <!-- Feature 2 -->
                <div
                    class="group bg-gradient-to-br from-amber-50 to-amber-100 p-8 rounded-3xl border border-amber-200 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:scale-110 transition-transform">
                        <iconify-icon icon="solar:bell-bing-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Early Warning System</h3>
                    <p class="text-slate-600 mb-4">Deteksi dini masalah pertumbuhan dengan trigger otomatis:</p>
                    <ul class="space-y-2 text-sm text-slate-700">
                        <li class="flex items-start gap-2">
                            <iconify-icon icon="solar:check-circle-bold" class="text-amber-500 mt-1"
                                width="16"></iconify-icon>
                            <span>Berat badan stagnan 2+ bulan</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <iconify-icon icon="solar:check-circle-bold" class="text-amber-500 mt-1"
                                width="16"></iconify-icon>
                            <span>Kehadiran Posyandu rendah</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <iconify-icon icon="solar:check-circle-bold" class="text-amber-500 mt-1"
                                width="16"></iconify-icon>
                            <span>Imunisasi tidak lengkap</span>
                        </li>
                    </ul>
                </div>

                <!-- Feature 3 -->
                <div
                    class="group bg-gradient-to-br from-emerald-50 to-emerald-100 p-8 rounded-3xl border border-emerald-200 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:scale-110 transition-transform">
                        <iconify-icon icon="solar:notebook-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Buku KIA Digital</h3>
                    <p class="text-slate-600 mb-4">Edukasi kesehatan yang mudah dipahami dengan konten:</p>
                    <ul class="space-y-2 text-sm text-slate-700">
                        <li>📌 ASI & Menyusui (IMD)</li>
                        <li>🍲 MPASI sesuai usia</li>
                        <li>💉 Jadwal Imunisasi</li>
                        <li>👶 Perkembangan Anak</li>
                        <li>⚠️ Tanda Bahaya</li>
                    </ul>
                </div>

                <!-- Feature 4 -->
                <div
                    class="group bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-3xl border border-blue-200 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:scale-110 transition-transform">
                        <iconify-icon icon="solar:bag-smile-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Smart Budget MPASI</h3>
                    <p class="text-slate-600 mb-4">Rekomendasi menu bergizi dengan budget terjangkau:</p>
                    <ul class="space-y-2 text-sm text-slate-700">
                        <li>✓ Menu per kelompok usia (6-8, 9-11, 12-24 bulan)</li>
                        <li>✓ Estimasi biaya bahan</li>
                        <li>✓ Alternatif bahan lokal</li>
                        <li>✓ Panduan porsi sederhana</li>
                    </ul>
                </div>

                <!-- Feature 5 -->
                <div
                    class="group bg-gradient-to-br from-teal-50 to-teal-100 p-8 rounded-3xl border border-teal-200 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-teal-600 to-teal-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:scale-110 transition-transform">
                        <iconify-icon icon="solar:star-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Gamifikasi Komunitas</h3>
                    <p class="text-slate-600 mb-4">Sistem poin untuk meningkatkan partisipasi:</p>
                    <ul class="space-y-2 text-sm text-slate-700">
                        <li>🎯 Poin kehadiran (QR scan)</li>
                        <li>📊 Kelengkapan data</li>
                        <li>📚 Partisipasi edukasi</li>
                        <li>🏆 Level: Aktif → Tumbuh → Prima</li>
                    </ul>
                </div>

                <!-- Feature 6 -->
                <div
                    class="group bg-gradient-to-br from-amber-50 to-amber-100 p-8 rounded-3xl border border-amber-200 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center text-white mb-6 group-hover:scale-110 transition-transform">
                        <iconify-icon icon="solar:shield-check-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Data Aman & Terpercaya</h3>
                    <p class="text-slate-600 mb-4">Keamanan data terjamin:</p>
                    <ul class="space-y-2 text-sm text-slate-700">
                        <li>🔒 Enkripsi data</li>
                        <li>👥 Role-based access</li>
                        <li>☁️ Cloud backup</li>
                        <li>📱 Mobile-first design</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-slate-800 mb-4">Cara Kerja</h2>
                <p class="text-lg text-slate-500">Tiga langkah sederhana untuk memulai</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 relative">
                <!-- Connector Lines (hidden on mobile) -->
                <div
                    class="hidden md:block absolute top-24 left-1/3 right-1/3 h-1 bg-gradient-to-r from-teal-200 via-teal-600 to-teal-200">
                </div>

                <!-- Step 1 -->
                <div class="text-center relative">
                    <div
                        class="inline-flex w-20 h-20 bg-gradient-to-br from-teal-600 to-teal-600 rounded-full items-center justify-center text-white text-3xl font-bold mb-6 shadow-lg shadow-teal-200 relative z-10">
                        1
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Registrasi</h3>
                    <p class="text-slate-600">Kader Posyandu melakukan pendaftaran. Akun Orang Tua akan dibuatkan langsung oleh Kader.</p>
                </div>

                <!-- Step 2 -->
                <div class="text-center relative">
                    <div
                        class="inline-flex w-20 h-20 bg-gradient-to-br from-emerald-600 to-emerald-600 rounded-full items-center justify-center text-white text-3xl font-bold mb-6 shadow-lg shadow-emerald-200 relative z-10">
                        2
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Input Data</h3>
                    <p class="text-slate-600">Kader input data pertumbuhan anak di setiap kunjungan Posyandu</p>
                </div>

                <!-- Step 3 -->
                <div class="text-center relative">
                    <div
                        class="inline-flex w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-600 rounded-full items-center justify-center text-white text-3xl font-bold mb-6 shadow-lg shadow-blue-200 relative z-10">
                        3
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Monitoring</h3>
                    <p class="text-slate-600">Pantau perkembangan anak secara real-time dengan grafik dan alert</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-20 bg-gradient-to-br from-teal-600 to-blue-600 text-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold mb-4">Mengapa PRIMA-KID?</h2>
                <p class="text-lg text-teal-100">Keuntungan menggunakan sistem digital untuk Posyandu</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <iconify-icon icon="solar:clock-circle-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Hemat Waktu</h3>
                    <p class="text-teal-100">Pencatatan digital lebih cepat dari manual</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <iconify-icon icon="solar:file-check-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Data Akurat</h3>
                    <p class="text-teal-100">Minim kesalahan input dengan validasi otomatis</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <iconify-icon icon="solar:graph-up-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Analisis Real-time</h3>
                    <p class="text-teal-100">Grafik dan status langsung tersedia</p>
                </div>

                <div class="text-center">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <iconify-icon icon="solar:users-group-rounded-bold" width="32"></iconify-icon>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Libatkan Orang Tua</h3>
                    <p class="text-teal-100">Akses mudah untuk pantau anak kapan saja</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Login Section -->
    <section id="login" class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-gradient-to-br from-slate-50 to-teal-50 rounded-3xl p-12 border border-slate-100 shadow-2xl">
                <h2 class="text-3xl font-bold text-slate-800 mb-6 text-center">Mulai Sekarang</h2>
                <p class="text-center text-slate-600 mb-10">Pilih role Anda untuk mengakses sistem PRIMA-KID</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <a href="/login?role=kader"
                        class="group block p-8 bg-white border-2 border-teal-200 rounded-2xl hover:bg-gradient-to-br hover:from-teal-50 hover:to-teal-100 hover:border-teal-400 hover:shadow-xl transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-teal-100 to-teal-200 rounded-2xl flex items-center justify-center text-teal-600 mb-4 group-hover:scale-110 group-hover:shadow-lg transition-all">
                                <iconify-icon icon="solar:user-check-bold" width="40"></iconify-icon>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 mb-2">Kader Posyandu</h3>
                            <p class="text-sm text-slate-600 mb-4">Input dan kelola data pemantauan anak</p>
                            <div
                                class="flex items-center gap-2 text-teal-600 font-semibold group-hover:gap-3 transition-all">
                                Masuk
                                <iconify-icon icon="solar:arrow-right-bold" width="20"></iconify-icon>
                            </div>
                        </div>
                    </a>

                    <a href="/login?role=ortu"
                        class="group block p-8 bg-white border-2 border-blue-200 rounded-2xl hover:bg-gradient-to-br hover:from-blue-50 hover:to-blue-100 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                        <div class="flex flex-col items-center text-center">
                            <div
                                class="w-20 h-20 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center text-blue-600 mb-4 group-hover:scale-110 group-hover:shadow-lg transition-all">
                                <iconify-icon icon="solar:users-group-rounded-bold" width="40"></iconify-icon>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 mb-2">Orang Tua</h3>
                            <p class="text-sm text-slate-600 mb-4">Pantau perkembangan buah hati Anda</p>
                            <div
                                class="flex items-center gap-2 text-blue-600 font-semibold group-hover:gap-3 transition-all">
                                Masuk
                                <iconify-icon icon="solar:arrow-right-bold" width="20"></iconify-icon>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="text-center pt-6 border-t border-slate-200">
                    <p class="text-slate-600">
                        Belum punya akun?
                        <a href="/register"
                            class="text-teal-600 hover:text-teal-700 font-semibold hover:underline transition">Daftar
                            Sekarang →</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-teal-600 rounded-xl flex items-center justify-center">
                            <iconify-icon icon="solar:heart-pulse-bold" width="24"></iconify-icon>
                        </div>
                        <h3 class="text-2xl font-bold">PRIMA-KID</h3>
                    </div>
                    <p class="text-slate-400 mb-4">
                        Platform digital pendamping Posyandu untuk mencegah stunting sejak dini melalui pemantauan 1000 Hari
                        Pertama Kehidupan.
                    </p>
                    <div class="flex gap-3">
                        <a href="#"
                            class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-teal-600 transition">
                            <iconify-icon icon="solar:camera-bold" width="20"></iconify-icon>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-teal-600 transition">
                            <iconify-icon icon="solar:chat-round-bold" width="20"></iconify-icon>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-teal-600 transition">
                            <iconify-icon icon="solar:letter-bold" width="20"></iconify-icon>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold mb-4">Platform</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="#features" class="hover:text-teal-400 transition">Fitur</a></li>
                        <li><a href="#login" class="hover:text-teal-400 transition">Login</a></li>
                        <li><a href="/register" class="hover:text-teal-400 transition">Daftar</a></li>
                        <li><a href="#" class="hover:text-teal-400 transition">Bantuan</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold mb-4">Tentang</h4>
                    <ul class="space-y-2 text-slate-400">
                        <li><a href="#" class="hover:text-teal-400 transition">Tentang PRIMA-KID</a></li>
                        <li><a href="#" class="hover:text-teal-400 transition">Tim Kami</a></li>
                        <li><a href="#" class="hover:text-teal-400 transition">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-teal-400 transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-800 text-center text-slate-400 text-sm">
                <p>© 2026 PRIMA-KID. Platform Digital Posyandu untuk Pencegahan Stunting.</p>
                <p class="mt-2">Dikembangkan dengan ❤️ untuk masa depan anak Indonesia yang lebih sehat</p>
            </div>
        </div>
    </footer>

    <!-- Smooth Scroll Script -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
@endsection