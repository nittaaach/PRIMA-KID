<?php

namespace Database\Seeders;

use App\Models\EducationalContent;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EducationalContentSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $contents = [
            // ===== ASI & IMD =====
            [
                'title' => 'Inisiasi Menyusu Dini (IMD): Langkah Pertama untuk Bayi Sehat',
                'slug' => 'inisiasi-menyusu-dini-imd',
                'category' => EducationalContent::CATEGORY_NUTRITION,
                'target_age_group' => EducationalContent::AGE_0_6_BULAN,
                'sub_category' => EducationalContent::SUB_IMD,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Inisiasi Menyusu Dini (IMD) adalah proses meletakkan bayi di dada ibu segera setelah lahir agar bayi secara naluriah mencari dan menemukan puting untuk menyusu pertama kali.\n\nManfaat IMD untuk Bayi:\n- Mendapatkan kolostrum (susu pertama) yang kaya antibodi\n- Menstabilkan suhu tubuh bayi\n- Menstabilkan pernapasan dan detak jantung\n- Mengurangi stres bayi baru lahir\n- Meningkatkan peluang keberhasilan menyusui jangka panjang\n\nManfaat IMD untuk Ibu:\n- Membantu kontraksi rahim dan mengurangi perdarahan\n- Merangsang produksi ASI lebih cepat\n- Meningkatkan ikatan emosional ibu-bayi\n- Mengurangi risiko depresi pasca-melahirkan\n\nCara Melakukan IMD:\n1. Segera setelah lahir, bayi diletakkan di perut/dada ibu (skin-to-skin contact)\n2. Biarkan bayi merangkak mencari puting sendiri (breast crawl)\n3. Proses berlangsung minimal 1 jam\n4. Jangan dipaksa, biarkan bayi menemukan sendiri\n5. Pastikan ruangan hangat dan tenang\n\nKolostrum - Si 'Emas Cair':\n- Cairan kekuningan yang keluar sebelum ASI matang\n- Mengandung antibodi istimewa (IgA)\n- Volume kecil tapi sangat kaya nutrisi\n- Melindungi usus bayi dari infeksi\n- Membantu mengeluarkan mekonium (BAB pertama)",
                'author' => 'Bidan Ratna, S.ST',
                'published_at' => Carbon::now()->subDays(3),
                'is_published' => true,
                'view_count' => 189,
            ],

            [
                'title' => 'Tips Sukses Menyusui untuk Ibu Baru',
                'slug' => 'tips-sukses-menyusui-ibu-baru',
                'category' => EducationalContent::CATEGORY_NUTRITION,
                'target_age_group' => EducationalContent::AGE_0_6_BULAN,
                'sub_category' => EducationalContent::SUB_ASI,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Menyusui adalah proses alami, namun bisa jadi menantang bagi ibu baru. Berikut tips untuk membantu perjalanan menyusui Anda:\n\nPosisi Menyusui yang Benar:\n1. Cradle Hold (Pelukan Buaian)\n2. Cross-Cradle Hold\n3. Football Hold\n4. Side-Lying Position\n\nTanda Bayi Menyusu dengan Baik:\n- Mulut terbuka lebar\n- Bibir bayi melengkung keluar\n- Dagu menyentuh payudara\n- Lebih banyak areola terlihat di atas bibir daripada di bawah\n- Tidak ada bunyi \"klik\"\n- Pipi bayi tidak kempot\n\nTips Meningkatkan Produksi ASI:\n1. Susui sesering mungkin (on demand)\n2. Pastikan pelekatan benar\n3. Susui dari kedua payudara\n4. Pijat payudara saat menyusui\n5. Minum air yang cukup (8-10 gelas/hari)\n6. Istirahat yang cukup\n7. Konsumsi makanan bergizi\n8. Kelola stres\n\nMakanan Pelancar ASI:\n- Daun katuk\n- Kacang-kacangan\n- Oatmeal\n- Ikan salmon\n- Wortel\n- Bayam\n\nTanda Bayi Cukup ASI:\n- Pipis 6-8 kali sehari\n- BAB teratur\n- Berat badan naik\n- Tampak puas setelah menyusu\n- Kulit elastis\n\nKapan Perlu Konsultasi Laktasi:\n- Nyeri saat menyusui\n- Puting lecet/berdarah\n- Payudara bengkak parah\n- Berat badan bayi tidak naik\n- Bayi rewel terus menerus",
                'author' => 'Konselor Laktasi Rina',
                'published_at' => Carbon::now()->subDays(12),
                'is_published' => true,
                'view_count' => 356,
            ],

            // ===== MPASI =====
            [
                'title' => 'Panduan Lengkap MPASI 6 Bulan Pertama',
                'slug' => 'panduan-lengkap-mpasi-6-bulan-pertama',
                'category' => EducationalContent::CATEGORY_NUTRITION,
                'target_age_group' => EducationalContent::AGE_6_12_BULAN,
                'sub_category' => EducationalContent::SUB_MPASI,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Makanan Pendamping ASI (MPASI) dimulai saat bayi berusia 6 bulan. Pada usia ini, ASI saja sudah tidak cukup untuk memenuhi kebutuhan nutrisi bayi yang semakin berkembang.\n\nBerikut panduan memulai MPASI:\n\n1. TEKSTUR: Mulai dengan makanan yang dihaluskan (puree)\n2. PORSI: Mulai dari 2-3 sendok makan, tingkatkan bertahap\n3. FREKUENSI: 2-3 kali sehari\n4. VARIASI: Perkenalkan satu jenis makanan baru setiap 3 hari\n5. ALERGI: Perhatikan reaksi alergi seperti ruam, diare, atau muntah\n\nBahan MPASI Pertama yang Direkomendasikan:\n- Pisang\n- Alpukat\n- Ubi manis\n- Labu kuning\n- Bubur beras\n- Kentang\n\nTips Penting:\n- Jangan menambahkan gula atau garam\n- Berikan ASI sebelum MPASI\n- Ciptakan suasana makan yang menyenangkan\n- Gunakan alat makan yang aman untuk bayi",
                'author' => 'dr. Sarah Nutrisionis',
                'published_at' => Carbon::now()->subDays(10),
                'is_published' => true,
                'view_count' => 245,
            ],

            [
                'title' => 'Resep MPASI 9-12 Bulan: Tekstur Lebih Kasar',
                'slug' => 'resep-mpasi-9-12-bulan-tekstur-kasar',
                'category' => EducationalContent::CATEGORY_NUTRITION,
                'target_age_group' => EducationalContent::AGE_6_12_BULAN,
                'sub_category' => EducationalContent::SUB_MPASI,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Saat bayi berusia 9-12 bulan, tekstur MPASI perlu ditingkatkan menjadi lebih kasar untuk melatih kemampuan mengunyah.\n\nPerubahan Tekstur MPASI:\n- 6-8 bulan: Puree halus → puree kasar\n- 9-11 bulan: Cincang halus → finger food\n- 12 bulan ke atas: Makanan keluarga yang dipotong kecil\n\nResep Nasi Tim Ayam Sayur (9+ bulan):\nBahan:\n- 3 sdm nasi lembek\n- 30g dada ayam, cincang halus\n- 1 sdm wortel, parut\n- 1 sdm brokoli, potong kecil\n- 1 sdt minyak zaitun/unsalted butter\n\nCara membuat:\n1. Masak ayam cincang dengan sedikit air\n2. Tambahkan wortel dan brokoli\n3. Masak hingga lunak\n4. Campurkan dengan nasi lembek\n5. Tambahkan minyak zaitun\n6. Sajikan hangat\n\nResep Puding Buah (9+ bulan):\nBahan:\n- 1 buah pisang matang\n- 50ml ASI/sufor\n- 1 sdm tepung maizena\n\nCara membuat:\n1. Lumatkan pisang\n2. Larutkan maizena dengan ASI\n3. Masak sambil diaduk hingga mengental\n4. Campurkan dengan pisang\n5. Tuang ke cetakan, dinginkan\n\nTips Finger Food Aman:\n- Potong memanjang seukuran jari\n- Pastikan cukup lunak untuk dicubit\n- Selalu dampingi saat makan\n- Hindari makanan bulat kecil (risiko tersedak)",
                'author' => 'Ahli Gizi Dewi, S.Gz',
                'published_at' => Carbon::now()->subDays(8),
                'is_published' => true,
                'view_count' => 198,
            ],

            // ===== Tanda Bahaya Bayi =====
            [
                'title' => 'Tanda Bahaya pada Bayi Baru Lahir yang Wajib Diwaspadai',
                'slug' => 'tanda-bahaya-bayi-baru-lahir',
                'category' => EducationalContent::CATEGORY_HEALTH,
                'target_age_group' => EducationalContent::AGE_0_6_BULAN,
                'sub_category' => EducationalContent::SUB_TANDA_BAHAYA,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Mengenali tanda bahaya pada bayi baru lahir sangat penting agar orang tua dapat segera mencari pertolongan medis.\n\nTANDA BAHAYA - Segera ke Faskes:\n\n🔴 Suhu tubuh tidak normal:\n- Demam tinggi >38°C\n- Tubuh terasa dingin <36°C\n- Kulit teraba panas atau sangat dingin\n\n🔴 Masalah pernapasan:\n- Napas cepat (>60x/menit)\n- Napas terengah-engah\n- Dada mencekung saat bernapas\n- Bibir atau ujung jari membiru\n\n🔴 Masalah menyusu:\n- Menolak menyusu\n- Lemah saat menyusu\n- Tidak mau minum sama sekali\n\n🔴 Masalah kulit:\n- Kuning pada hari pertama\n- Kuning menyebar ke tangan dan kaki\n- Pustula atau bisul pada kulit\n- Tali pusat merah, bengkak, bernanah\n\n🔴 Tanda lainnya:\n- Kejang\n- Tidak bergerak/sangat lemah\n- Menangis terus tidak berhenti\n- BAB berdarah\n- Muntah proyektil (menyemprot)\n\nYang NORMAL pada Bayi Baru Lahir:\n✅ Bersin sesekali (membersihkan saluran napas)\n✅ Cegukan\n✅ Tangan & kaki agak kebiruan (saat dingin)\n✅ Kulit mengelupas ringan\n✅ Jerawat bayi kecil-kecil\n✅ Tidur 16-17 jam sehari\n✅ BAB 6-8x sehari (ASI)\n\nPrinsip Utama:\nJika ragu, SELALU konsultasikan ke bidan atau dokter. Lebih baik memeriksakan dan ternyata normal, daripada terlambat menangani.",
                'author' => 'dr. Fajar Neonatologis',
                'published_at' => Carbon::now()->subDays(2),
                'is_published' => true,
                'view_count' => 534,
            ],

            [
                'title' => 'Tanda Bahaya pada Balita 1-5 Tahun',
                'slug' => 'tanda-bahaya-balita-1-5-tahun',
                'category' => EducationalContent::CATEGORY_HEALTH,
                'target_age_group' => EducationalContent::AGE_2_6_TAHUN,
                'sub_category' => EducationalContent::SUB_TANDA_BAHAYA,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Orang tua perlu mengenali tanda bahaya pada balita agar bisa segera mendapat penanganan.\n\n🔴 SEGERA ke IGD/Faskes:\n\n1. Dehidrasi Berat:\n- Tidak mau minum\n- Mata cekung\n- Mulut sangat kering\n- Menangis tanpa air mata\n- Tidak BAK >6 jam\n- Kulit tidak kembali saat dicubit\n\n2. Masalah Pernapasan:\n- Napas cepat atau sangat lambat\n- Sesak napas\n- Bunyi \"ngik\" saat bernapas\n- Bibir kebiruan\n\n3. Demam Tinggi:\n- Suhu >39°C yang tidak turun dengan obat penurun panas\n- Demam disertai ruam\n- Demam disertai kejang\n- Demam >3 hari\n\n4. Tanda Gizi Buruk:\n- Berat badan tidak naik 3 bulan berturut-turut\n- Anak terlihat sangat kurus\n- Bengkak di kedua kaki\n- Rambut mudah dicabut\n\n5. Tanda Darurat Lainnya:\n- Kejang\n- Tidak sadarkan diri\n- Muntah terus-menerus\n- BAB berdarah\n- Keracunan\n- Cedera kepala\n\nPertolongan Pertama Kejang Demam:\n1. Tetap tenang\n2. Baringkan di tempat datar, aman\n3. Miringkan kepala ke samping\n4. JANGAN masukkan apapun ke mulut\n5. Catat lama kejang\n6. Bawa ke faskes setelah kejang berhenti",
                'author' => 'dr. Budi Pediatri',
                'published_at' => Carbon::now()->subDays(4),
                'is_published' => true,
                'view_count' => 312,
            ],

            // ===== Tumbuh Kembang =====
            [
                'title' => 'Milestone Perkembangan Bayi 0-12 Bulan',
                'slug' => 'milestone-perkembangan-bayi-0-12-bulan',
                'category' => EducationalContent::CATEGORY_DEVELOPMENT,
                'target_age_group' => EducationalContent::AGE_0_6_BULAN,
                'sub_category' => EducationalContent::SUB_STIMULASI,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Setiap bayi berkembang dengan kecepatannya sendiri, namun ada milestone umum yang bisa menjadi panduan orang tua.\n\n0-3 Bulan:\n- Mengangkat kepala saat tengkurap\n- Mengikuti objek dengan mata\n- Tersenyum pada orang\n- Mengeluarkan suara (berdehem)\n\n4-6 Bulan:\n- Berguling dari tengkurap ke telentang\n- Duduk dengan bantuan\n- Meraih mainan\n- Tertawa\n- Mengenali wajah orang tua\n\n7-9 Bulan:\n- Duduk tanpa bantuan\n- Merangkak\n- Berdiri dengan pegangan\n- Memindahkan mainan dari satu tangan ke tangan lain\n- Mengucapkan suku kata (ma-ma, da-da)\n\n10-12 Bulan:\n- Berdiri sendiri\n- Melangkah beberapa langkah\n- Menunjuk benda\n- Mengucapkan 1-2 kata\n- Memahami perintah sederhana\n\nKapan Harus Konsultasi:\nJika bayi belum mencapai milestone di usianya, konsultasikan dengan dokter anak untuk evaluasi lebih lanjut.",
                'author' => 'dr. Budi Pediatri',
                'published_at' => Carbon::now()->subDays(15),
                'is_published' => true,
                'view_count' => 312,
            ],

            [
                'title' => 'Stimulasi Tumbuh Kembang Anak 1-2 Tahun',
                'slug' => 'stimulasi-tumbuh-kembang-1-2-tahun',
                'category' => EducationalContent::CATEGORY_DEVELOPMENT,
                'target_age_group' => EducationalContent::AGE_12_24_BULAN,
                'sub_category' => EducationalContent::SUB_STIMULASI,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Usia 1-2 tahun adalah masa emas perkembangan anak. Stimulasi yang tepat akan membantu anak mencapai potensi optimalnya.\n\nStimulasi Motorik Kasar:\n🏃 12-15 bulan:\n- Berjalan dengan berpegangan\n- Berdiri sendiri\n- Bermain lempar bola\n\n🏃 15-18 bulan:\n- Berjalan sendiri\n- Naik tangga dengan bantuan\n- Mendorong mainan beroda\n\n🏃 18-24 bulan:\n- Berlari\n- Menendang bola\n- Naik turun tangga\n- Melompat di tempat\n\nStimulasi Motorik Halus:\n✋ Aktivitas yang bisa dilakukan:\n- Mencoret-coret dengan krayon\n- Menyusun balok (2-4 tumpukan)\n- Memasukkan benda ke wadah\n- Membuka tutup botol\n- Makan sendiri dengan sendok\n\nStimulasi Bahasa:\n🗣️ Tips merangsang bicara:\n- Ajak bicara sepanjang hari\n- Bacakan buku cerita\n- Nyanyikan lagu anak\n- Beri nama semua benda yang dilihat\n- Respon setiap ocehan anak\n- Hindari baby talk berlebihan\n\nStimulasi Sosial-Emosional:\n❤️ Cara melatih:\n- Bermain bersama anak lain\n- Ajari berbagi mainan\n- Validasi emosi anak\n- Beri pujian atas usahanya\n- Buat rutinitas harian yang konsisten\n\nPermainan Sederhana di Rumah:\n1. Petak umpet\n2. Main musik dengan panci/sendok\n3. Main air (dengan pengawasan)\n4. Bermain pasir/playdough\n5. Menirukan suara hewan",
                'author' => 'Psikolog Anak Maya, M.Psi',
                'published_at' => Carbon::now()->subDays(6),
                'is_published' => true,
                'view_count' => 267,
            ],

            // ===== Imunisasi =====
            [
                'title' => 'Jadwal Imunisasi Lengkap untuk Bayi dan Balita',
                'slug' => 'jadwal-imunisasi-lengkap-bayi-balita',
                'category' => EducationalContent::CATEGORY_IMMUNIZATION,
                'target_age_group' => EducationalContent::AGE_SEMUA,
                'sub_category' => null,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Imunisasi adalah cara terbaik melindungi anak dari penyakit berbahaya. Berikut jadwal imunisasi yang direkomendasikan:\n\nUsia 0-2 Bulan:\n- Hepatitis B (HB-0): Saat lahir\n- BCG: 1 bulan\n- Polio 1: 1 bulan\n\nUsia 2 Bulan:\n- DPT-HB-Hib 1\n- Polio 2\n- Rotavirus 1\n- PCV 1\n\nUsia 3 Bulan:\n- DPT-HB-Hib 2\n- Polio 3\n- Rotavirus 2\n\nUsia 4 Bulan:\n- DPT-HB-Hib 3\n- Polio 4 (IPV)\n- Rotavirus 3\n- PCV 2\n\nUsia 9 Bulan:\n- Campak/MR 1\n\nUsia 12 Bulan:\n- PCV 3\n\nUsia 15 Bulan:\n- MMR\n\nUsia 18 Bulan:\n- DPT-HB-Hib 4\n- Polio 5\n- Campak/MR 2\n\nEfek Samping Normal:\n- Demam ringan\n- Rewel\n- Bengkak di lokasi suntikan\n- Menurunnya nafsu makan sementara\n\nSegera ke dokter jika:\n- Demam tinggi >39°C\n- Kejang\n- Sesak napas\n- Reaksi alergi berat",
                'author' => 'dr. Ani Vaksinolog',
                'published_at' => Carbon::now()->subDays(20),
                'is_published' => true,
                'view_count' => 189,
            ],

            // ===== Perawatan Bayi =====
            [
                'title' => 'Cara Memandikan Bayi Baru Lahir dengan Aman',
                'slug' => 'cara-memandikan-bayi-baru-lahir',
                'category' => EducationalContent::CATEGORY_HEALTH,
                'target_age_group' => EducationalContent::AGE_0_6_BULAN,
                'sub_category' => EducationalContent::SUB_PERAWATAN_BAYI,
                'type' => EducationalContent::TYPE_VIDEO,
                'content' => "Tutorial lengkap memandikan bayi baru lahir dengan teknik yang aman dan benar. Video ini mencakup persiapan, teknik memegang bayi, suhu air yang tepat, dan tips membuat bayi nyaman saat mandi.",
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'author' => 'Bidan Siti',
                'published_at' => Carbon::now()->subDays(5),
                'is_published' => true,
                'view_count' => 421,
            ],

            [
                'title' => 'Perawatan Tali Pusat Bayi Baru Lahir',
                'slug' => 'perawatan-tali-pusat-bayi-baru-lahir',
                'category' => EducationalContent::CATEGORY_HEALTH,
                'target_age_group' => EducationalContent::AGE_0_6_BULAN,
                'sub_category' => EducationalContent::SUB_PERAWATAN_BAYI,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Tali pusat bayi biasanya akan lepas sendiri dalam 1-3 minggu. Berikut cara merawatnya dengan benar:\n\nCara Perawatan Tali Pusat:\n1. Jaga agar tetap KERING dan BERSIH\n2. Biarkan terbuka (tidak ditutup kain/plester)\n3. Lipat popok di bawah tali pusat\n4. Bersihkan dengan air bersih jika kotor\n5. Keringkan dengan kain bersih setelah mandi\n\nYANG HARUS DIHINDARI:\n❌ Jangan mengoleskan apapun (betadine, alkohol, abu, dll)\n❌ Jangan menarik meskipun sudah hampir lepas\n❌ Jangan menutup dengan plester/perban\n❌ Jangan mencelupkan bayi ke air sebelum tali pusat lepas\n\nTanda Infeksi Tali Pusat (Segera ke Faskes):\n⚠️ Kulit sekitar tali pusat merah dan bengkak\n⚠️ Keluar nanah atau cairan berbau\n⚠️ Bayi demam\n⚠️ Bayi menangis saat tali pusat disentuh\n⚠️ Perdarahan dari tali pusat\n\nSetelah Tali Pusat Lepas:\n- Luka kering biasanya dalam 1-2 hari\n- Sedikit darah/cairan bening normal\n- Pusar bisa menonjol (umbilical hernia) - biasanya hilang sendiri\n- Sudah boleh mandi dengan dicelupkan ke air",
                'author' => 'Bidan Ratna, S.ST',
                'published_at' => Carbon::now()->subDays(9),
                'is_published' => true,
                'view_count' => 287,
            ],

            // ===== Parenting =====
            [
                'title' => 'Mengatasi Tantrum pada Balita',
                'slug' => 'mengatasi-tantrum-pada-balita',
                'category' => EducationalContent::CATEGORY_PARENTING,
                'target_age_group' => EducationalContent::AGE_12_24_BULAN,
                'sub_category' => null,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Tantrum adalah bagian normal dari perkembangan anak usia 1-3 tahun. Ini adalah cara anak mengekspresikan frustrasi karena belum bisa mengomunikasikan kebutuhannya dengan baik.\n\nCara Mengatasi Tantrum:\n\n1. TETAP TENANG\n- Jangan ikut marah atau berteriak\n- Tarik napas dalam-dalam\n- Ingat ini adalah fase normal\n\n2. VALIDASI PERASAAN\n- \"Ibu tahu kamu kesel\"\n- \"Adik marah ya karena...\"\n- Bantu anak memberi nama emosinya\n\n3. BERIKAN PILIHAN TERBATAS\n- \"Kamu mau susu atau air?\"\n- \"Pakai baju merah atau biru?\"\n- Ini memberi anak rasa kontrol\n\n4. DISTRAKSI\n- Alihkan perhatian ke hal lain\n- Tunjukkan sesuatu yang menarik\n- Ajak bermain\n\n5. KONSISTEN\n- Tetapkan aturan yang jelas\n- Konsisten dalam penerapannya\n- Jangan menyerah pada tantrum\n\nYang TIDAK Boleh Dilakukan:\n- Memukul atau menghukum fisik\n- Berteriak atau mengancam\n- Membiarkan sendirian saat tantrum\n- Memberikan apa yang diminta untuk menghentikan tantrum\n\nKapan Harus Khawatir:\n- Tantrum berlangsung lebih dari 15 menit secara rutin\n- Anak menyakiti diri sendiri\n- Tantrum makin sering seiring bertambahnya usia\n- Disertai perilaku agresif ekstrem",
                'author' => 'Psikolog Dewi, M.Psi',
                'published_at' => Carbon::now()->subDays(7),
                'is_published' => true,
                'view_count' => 278,
            ],

            // ===== Video - Tumbuh Kembang =====
            [
                'title' => 'Cara Stimulasi Bayi 0-6 Bulan di Rumah',
                'slug' => 'cara-stimulasi-bayi-0-6-bulan',
                'category' => EducationalContent::CATEGORY_DEVELOPMENT,
                'target_age_group' => EducationalContent::AGE_0_6_BULAN,
                'sub_category' => EducationalContent::SUB_STIMULASI,
                'type' => EducationalContent::TYPE_VIDEO,
                'content' => "Video panduan stimulasi bayi 0-6 bulan yang bisa dilakukan di rumah. Mencakup tummy time, permainan sensori, dan cara merangsang perkembangan motorik dan kognitif bayi.",
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'author' => 'Psikolog Anak Maya, M.Psi',
                'published_at' => Carbon::now()->subDays(11),
                'is_published' => true,
                'view_count' => 198,
            ],

            // ===== Gizi Balita =====
            [
                'title' => 'Menu Gizi Seimbang untuk Balita 2-5 Tahun',
                'slug' => 'menu-gizi-seimbang-balita-2-5-tahun',
                'category' => EducationalContent::CATEGORY_NUTRITION,
                'target_age_group' => EducationalContent::AGE_2_6_TAHUN,
                'sub_category' => EducationalContent::SUB_GIZI,
                'type' => EducationalContent::TYPE_ARTICLE,
                'content' => "Balita usia 2-5 tahun membutuhkan nutrisi yang tepat untuk mendukung pertumbuhan dan perkembangannya.\n\nKebutuhan Nutrisi Harian Balita:\n- Energi: 1000-1400 kkal\n- Protein: 20-25 gram\n- Lemak: 30-35% total energi\n- Karbohidrat: 50-60% total energi\n- Serat: 10-15 gram\n\nPola Makan yang Dianjurkan:\n🍽️ 3x makan utama + 2x snack sehat\n\nContoh Menu Sehari:\n\nSarapan (07.00):\n- Nasi/roti + telur dadar + sayur\n- Susu 1 gelas\n\nSnack Pagi (10.00):\n- Buah potong (pisang/pepaya/jeruk)\n\nMakan Siang (12.00):\n- Nasi + ayam/ikan + tahu/tempe + sayur\n\nSnack Sore (15.00):\n- Biskuit + susu ATAU\n- Bubur kacang hijau\n\nMakan Malam (18.00):\n- Nasi + lauk pauk + sayur\n\nTips Mengatasi Anak Susah Makan:\n1. Buat makanan menarik (bentuk lucu)\n2. Libatkan anak memilih/menyiapkan makanan\n3. Makan bersama keluarga\n4. Jangan memaksa\n5. Berikan porsi kecil, tambah jika minta\n6. Batasi snack tidak sehat\n7. Jadwalkan waktu makan teratur\n8. Jadikan makan sebagai aktivitas menyenangkan\n\nMakanan yang Harus Dibatasi:\n❌ Makanan tinggi gula (permen, minuman manis)\n❌ Makanan cepat saji\n❌ Snack kemasan berlebihan\n❌ Minuman bersoda\n❌ Makanan yang terlalu asin",
                'author' => 'Ahli Gizi Dewi, S.Gz',
                'published_at' => Carbon::now()->subDays(14),
                'is_published' => true,
                'view_count' => 178,
            ],
        ];

        foreach ($contents as $content) {
            EducationalContent::updateOrCreate(
                ['slug' => $content['slug']],
                $content
            );
        }
    }
}
