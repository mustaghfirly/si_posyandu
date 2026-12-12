# 🏥 Sistem Informasi Pelayanan Posyandu (SI Posyandu)

Sistem Informasi Pelayanan Terpadu Posyandu berbasis web yang dirancang untuk mendigitalkan seluruh siklus pelayanan Posyandu: mulai dari pencatatan kehadiran, alur pemeriksaan kesehatan dua tahap (Kader & Petugas Kesehatan), rekapitulasi laporan bulanan ke Puskesmas Pembina, hingga akses riwayat mandiri bagi warga/keluarga melalui Portal Pengunjung.

---

## 📌 Ringkasan Proyek

Aplikasi ini dibangun untuk mengatasi kendala pencatatan manual pada buku register Posyandu dan buku KIA, mempercepat deteksi dini masalah kesehatan (gizi balita, risiko kehamilan, dan penyakit tidak menular pada lansia), serta mempermudah koordinasi pelaporan antara Posyandu dan Puskesmas secara terstruktur dan aman.

- **Framework Utama:** Laravel 12 (PHP 8.2+)
- **Sistem Autentikasi:** Laravel Breeze & Spatie Laravel Permission
- **Antarmuka (Frontend):** Tailwind CSS, Alpine.js, Vite
- **Tema Tampilan:** *Deep Teal (Eksekutif)*
- **Basis Data:** MySQL (Pengujian otomatis terisolasi via SQLite In-Memory)

---

## 🎯 Sasaran Layanan Posyandu

Sistem ini mencakup 3 kelompok sasaran utama pelayanan kesehatan masyarakat:
1. **Balita (Bayi & Anak Bawah Lima Tahun):** Pemantauan tumbuh kembang (berat badan, tinggi badan), penentuan status gizi, serta riwayat imunisasi.
2. **Ibu Hamil:** Pemantauan usia kehamilan (minggu), pengukuran lingkar lengan atas (LILA), tensi darah, dan deteksi dini risiko kehamilan.
3. **Lansia (Lanjut Usia):** Pemeriksaan tekanan darah, skrining kadar gula darah, kolesterol, tes mental emosional, serta kalkulasi otomatis Indeks Massa Tubuh (IMT).

---

## 👥 Hak Akses & Kredensial Login Sistem

Aplikasi membagi hak akses ke dalam 4 peran dengan tanggung jawab yang jelas:

| Peran (Role) | Halaman Masuk | Kredensial Default | Tanggung Jawab & Hak Akses |
| :--- | :--- | :--- | :--- |
| **Kader Posyandu** | `/login` | **Email:** `kader@posyandu.test`<br>**Password:** `password` | • Mengelola jadwal pelaksanaan Posyandu.<br>• Mendaftarkan pengunjung baru & mencari data.<br>• Melakukan **Pemeriksaan Dasar (Tahap 1)**: BB, TB, dan Tensi.<br>• Membuat rekapitulasi laporan bulanan & mengirimkannya ke Puskesmas.<br>• Mengelola akun kader dan petugas kesehatan posyandu. |
| **Petugas Kesehatan (Nakes / Bidan)** | `/login` | **Email:** `petugas@posyandu.test`<br>**Password:** `password` | • Membuka antrian **Pemeriksaan Lanjutan (Tahap 2)**.<br>• Mendiagnosis status gizi balita & hasil periksa kehamilan bumil.<br>• Memeriksa gula darah, kolesterol, dan tes mental lansia.<br>• Memberikan catatan rekomendasi medis, rujukan faskes, serta PMT. |
| **Puskesmas Pembina** | `/login` | **Email:** `puskesmas@posyandu.test`<br>**Password:** `password` | • Menerima dan memverifikasi laporan bulanan dari Posyandu.<br>• Menandai laporan diterima (setelah diverifikasi).<br>• Menginformasikan jadwal Posyandu berikutnya.<br>• Mengelola akun internal dan koordinasi faskes. |
| **Pengunjung (Warga / Orang Tua)** | `/portal/masuk` | **NIK (16 Digit)** & **Tanggal Lahir** *(Tanpa Sandi)* | • Akses *read-only* riwayat pemeriksaan kesehatan mandiri/anak.<br>• Melihat status selesai/menunggu pemeriksaan hari ini.<br>• Membaca catatan saran tindak lanjut dari petugas kesehatan. |

---

## 🔄 Alur Pelayanan (Two-Stage Examination)

```
[ Meja 1: Pendaftaran ] ──> [ Meja 2: Pemeriksaan Kader (Tahap 1) ]
                                            │
                                            ▼
[ Portal Warga (Pantau Hasil) ] <── [ Meja 3: Pemeriksaan Nakes (Tahap 2) ]
                                            │
                                            ▼
                               [ Rekap Laporan Bulanan ] ──> [ Puskesmas ]
```

1. **Pemeriksaan Tahap 1 (Kader):**
   - Kader mencatat kedatangan pengunjung sesuai jadwal, menimbang BB, mengukur TB, dan mengukur tensi (khusus bumil & lansia).
   - Pengunjung otomatis mendapatkan status **Sudah diperiksa kader** dan masuk ke antrian Petugas Kesehatan.
2. **Pemeriksaan Tahap 2 (Petugas Kesehatan):**
   - Nakes melanjutkan pemeriksaan laboratorium sederhana/skrining klinis sesuai kelompok sasaran.
   - **Sistem Peringatan Otomatis (*Smart Health Alert*):**
     - Jika tensi $\ge$ 140/90 mmHg atau gula darah lansia > 200 mg/dL, sistem otomatis menampilkan peringatan amber dan mewajibkan petugas mengisi rekomendasi atau mencentang rujukan.
   - Status kunjungan diperbarui menjadi **Selesai diperiksa**.
3. **Pelaporan & Penguncian Data:**
   - Di akhir bulan, Kader menyusun laporan rekapitulasi bulanan dan mengirimkannya ke sistem Puskesmas.
   - Begitu laporan dikirim, data kunjungan pada periode tersebut otomatis **terkunci (*read-only*)** untuk mencegah manipulasi data historis.

---

## 💻 Panduan Instalasi & Menjalankan Aplikasi

### 1. Kebutuhan Sistem
- PHP versi 8.2 atau lebih baru
- Composer versi 2.x
- Node.js & NPM
- MySQL / MariaDB (melalui XAMPP, Laragon, atau Docker)

### 2. Langkah Pengaturan Proyek

1. **Salin / Buka direktori proyek:**
   ```bash
   cd si_posyandu
   ```

2. **Instal paket dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Lingkungan (`.env`):**
   Pastikan file `.env` sudah ada (jika belum, salin dari `.env.example`):
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Pengaturan Database:**
   Sesuaikan parameter database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=si_posyandu
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan Migrasi & Seeder Akun:**
   ```bash
   php artisan migrate --seed
   ```
   *(Opsional: Untuk mengisi data contoh simulasi seperti jadwal terdekat dan pengunjung balita/bumil/lansia, jalankan perintah: `php artisan db:seed --class=DummyDataSeeder`)*

6. **Kompilasi Aset Frontend:**
   ```bash
   npm run build
   ```

7. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Buka aplikasi di peramban web: [http://127.0.0.1:8000](http://127.0.0.1:8000)

---

## 🧪 Pengujian Otomatis (Automated Testing)

Aplikasi telah dilengkapi unit & feature test lengkap (mencakup alur login, hak akses Spatie, alur pemeriksaan 2 tahap, validasi ambang batas, dan portal pengunjung). Pengujian telah diisolasi menggunakan basis data SQLite memori sehingga aman dijalankan kapan saja tanpa menghapus data MySQL lokal:

```bash
php artisan test
```

---

## 📄 Lisensi

Proyek Sistem Informasi Posyandu ini dikembangkan di bawah lisensi terbuka [MIT License](https://opensource.org/licenses/MIT).
