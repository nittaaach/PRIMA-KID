# **PRD – PRIMA-KID**

**Program Riwayat & Intervensi Monitoring Anak Kesehatan Indonesia Digital**

Fokus: Anak sejak lahir – 6 tahun (utama 0–24 bulan / 1000 HPK)
Basis konten: Buku KIA 2024 + konsep Posyandu Cerdas

---

# 1. Product Overview

## 1.1 Latar Belakang

Permasalahan utama Posyandu:

* Pencatatan pertumbuhan masih manual
* Orang tua sulit memahami grafik pertumbuhan
* Buku KIA jarang dibaca karena terlalu padat dan tekstual
* Kehadiran Posyandu tidak konsisten

PRIMA-KID hadir sebagai sistem pendamping Posyandu untuk memperkuat pencatatan, edukasi, dan keterlibatan orang tua secara digital.

---

## 1.2 Solusi yang Ditawarkan

PRIMA-KID dibangun dengan empat pilar utama:

1. **Digitalisasi Pemantauan Tumbuh Kembang**
2. **Early Warning Non-Medis Berbasis Pola Data**
3. **Buku KIA Versi Digital yang Mudah Dipahami**
4. **Gamifikasi Komunitas Posyandu**

Inovasi tambahan:

* **Smart Budget MPASI** sebagai fitur edukasi gizi realistis dan terjangkau

PRIMA-KID tidak menggantikan tenaga kesehatan, melainkan memperkuat fungsi Posyandu sebagai pusat pemantauan dan edukasi berbasis komunitas.

---

# 2. Product Vision

Menjadi platform digital pendamping Posyandu untuk:

* Mencegah stunting sejak dini
* Meningkatkan literasi gizi orang tua
* Meningkatkan kehadiran Posyandu
* Menghadirkan Buku KIA dalam bentuk digital yang lebih sederhana dan mudah dipahami

---

# 3. Target Users

## 3.1 Primary Users

1. **Kader Posyandu** (aktif input dan monitoring data)
2. **Orang tua** (akses laporan dan edukasi)

## 3.2 Secondary Users

* Admin Puskesmas
* Ketua Posyandu / RW

---

# 4. Scope & Batasan

## Termasuk:

* Anak lahir – 6 tahun
* ASI dan menyusui
* MPASI
* Imunisasi
* Pertumbuhan (BB, TB/PB, lingkar kepala)
* Early warning non-medis
* Edukasi Buku KIA bagian anak

## Tidak termasuk:

* Kehamilan (fase ibu hamil tidak dibahas)
* Diagnosis medis
* Resep pengobatan

---

# 5. Core Features

---

## 5.1 Digital Growth Monitoring

### Input oleh Kader:

* Nama anak
* Tanggal lahir
* Jenis kelamin
* Berat badan
* Panjang/Tinggi badan
* Lingkar kepala
* Riwayat imunisasi
* Riwayat ASI
* Kehadiran Posyandu

### Output untuk Orang Tua:

* Grafik pertumbuhan
* Status warna:

  * 🟢 Normal
  * 🟡 Perlu perhatian
  * 🔴 Risiko perlambatan pertumbuhan

Dasar analisis mengacu pada prinsip 1000 HPK sebagai periode krusial pertumbuhan anak.

---

## 5.2 Early Warning Non-Medis

Sistem mendeteksi pola, bukan hanya angka tunggal.

Trigger alert jika:

* Berat badan tidak naik 2 bulan berturut-turut
* Anak jarang hadir ke Posyandu
* Imunisasi tidak lengkap
* Pola pertumbuhan melambat

Output:

* Notifikasi ke kader
* Notifikasi ke orang tua
* Rekomendasi edukatif (bukan diagnosis)

Tujuan: intervensi lebih dini sebelum masuk kategori risiko stunting.

---

## 5.3 Buku KIA Versi Digital yang Mudah Dipahami (Fitur Utama Edukasi)

Transformasi Buku KIA menjadi format digital yang:

* Ringkas
* Visual
* Bahasa sederhana
* Berbasis checklist

Konten meliputi:

* ASI dan menyusui
* IMD
* Imunisasi dasar
* Tanda bahaya bayi
* MPASI
* Perkembangan sesuai usia

Pendekatan:

* Tidak menampilkan istilah medis kompleks
* Fokus pada pemahaman praktis
* Disajikan per usia anak

Tujuan:
Meningkatkan literasi kesehatan tanpa membuat orang tua kewalahan.

---

## 5.4 Gamifikasi Komunitas

Poin didapat dari:

* Kehadiran Posyandu (scan QR)
* Kelengkapan data
* Partisipasi edukasi

Level:

* Posyandu Aktif
* Posyandu Tumbuh
* Posyandu Prima

Tujuan:
Mendorong partisipasi kolektif dan kehadiran rutin.

---

# 6. Inovasi Tambahan

## 6.1 Smart Budget MPASI

Fitur edukasi gizi realistis dan terjangkau.

Fungsi:

* Rekomendasi menu berdasarkan usia:

  * 6–8 bulan
  * 9–11 bulan
  * 12–24 bulan
* Alternatif bahan lokal
* Estimasi biaya
* Visual porsi sederhana

Tujuan:
Menghapus persepsi bahwa makanan bergizi selalu mahal.

---

# 7. User Flow

## Orang Tua

Register → Join WA Group → Login →
Melihat:

* Dashboard anak
* Status pertumbuhan
* Alert jika ada
* Buku KIA digital
* Menu MPASI
* Poin komunitas

## Kader

Login →

* Input data anak
* Scan QR kehadiran
* Melihat daftar anak berisiko
* Monitoring partisipasi

---

# 8. Success Metrics

1. Peningkatan kehadiran Posyandu ≥ 30%
2. ≥ 80% data anak tercatat lengkap
3. Penurunan kasus BB stagnan ≥ 15%
4. ≥ 60% orang tua membuka modul edukasi tiap bulan

---

# 9. Tech Requirements

Backend:

* Laravel 11
* MySQL

Frontend:

* Mobile-first responsive
* Dashboard sederhana

Integrasi:

* WhatsApp notification API
* QR generator

---

# 10. Future Roadmap

Phase 2:

* Analisis pertumbuhan berbasis Z-score WHO
* Dashboard Puskesmas
* Integrasi data per kecamatan
* Export laporan untuk Dinas Kesehatan
* Risk prediction model berbasis data historis