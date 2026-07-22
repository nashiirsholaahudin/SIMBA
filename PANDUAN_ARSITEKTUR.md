# Panduan Arsitektur & Struktur Proyek SIMBA (Absensi Magang)

Dokumen ini disusun untuk membantu Anda memahami seluruh alur kerja proyek **SIMBA (Sistem Informasi Magang Bapenda)**, mulai dari tampilan depan (Front-end), logika sistem (Back-end), hingga struktur database. Panduan ini sangat berguna sebagai bahan persiapan untuk menjawab pertanyaan dosen penguji saat sidang.

---

## 1. Peta Lokasi Berkas Utama (Di Mana Letak Mengubahnya?)

Ketika dosen penguji bertanya *"Di mana letak file untuk mengubah bagian X?"*, gunakan tabel referensi ini:

| Bagian yang Ingin Diubah | Letak Berkas (File Path) | Deskripsi / Penjelasan |
| :--- | :--- | :--- |
| **Alur URL / Routing** | [routes/web.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/routes/web.php) | Mengatur rute URL halaman web dan hak akses peran (*middleware*). |
| **Rute Autentikasi** | [routes/auth.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/routes/auth.php) | Mengatur rute khusus masuk (*login*), keluar (*logout*), dan ubah kata sandi. |
| **Logika Absen & Izin** | [app/Http/Controllers/AbsensiController.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/app/Http/Controllers/AbsensiController.php) | Berisi logika pemrosesan Geofencing, kalkulasi jarak, penyimpanan foto kamera, dan persetujuan izin. |
| **Logika Kelola Pengguna** | [app/Http/Controllers/AdminController.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/app/Http/Controllers/AdminController.php) | Berisi logika admin untuk menambah, mengubah, menghapus akun pembimbing/peserta, serta rekap absensi. |
| **Logika Proses Login** | [app/Http/Requests/Auth/LoginRequest.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/app/Http/Requests/Auth/LoginRequest.php) | Mengatur validasi input username/password, pengecekan keaktifan akun, batas percobaan login (*rate limiting*). |
| **Struktur Database** | [database/migrations/](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/database/migrations) | Kumpulan berkas skema pembuat tabel-tabel database. |
| **Data Awal (Seeder)** | [database/seeders/DatabaseSeeder.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/database/seeders/DatabaseSeeder.php) | Berisi data awal bawaan seperti koordinat kantor Bapenda, jam kerja default, serta akun contoh admin, pembimbing, dan peserta. |

---

## 2. Struktur Database (Back-end)

Database kita memiliki **6 tabel utama** yang terhubung secara relasional:

```mermaid
erDiagram
    users ||--o| pembimbings : "memiliki profil"
    users ||--o| pesertas : "memiliki profil"
    users ||--o{ absensi : "melakukan"
    users ||--o{ pesertas : "membimbing (pembimbing_id)"
    locations ||--o{ absensi : "geofencing"
    work_hours ||--o{ absensi : "validasi waktu"

    users {
        id bigint PK
        name string "Nama lengkap pengguna"
        username string "Username untuk login"
        password string "Kata sandi terenkripsi (Hash)"
        role enum "admin, pembimbing, peserta"
        is_active boolean "Status akun aktif/nonaktif"
    }

    pembimbings {
        id bigint PK
        user_id bigint FK "Relasi ke tabel users"
        nip_nik string "Nomor identitas pembimbing"
        jabatan string "Jabatan pembimbing"
        bidang string "Divisi/Bidang kerja pembimbing"
        nomor_telepon string
    }

    pesertas {
        id bigint PK
        user_id bigint FK "Relasi ke tabel users"
        pembimbing_id bigint FK "Relasi ke users (pembimbing)"
        asal_instansi string "Sekolah/Kampus asal"
        periode_mulai date "Tanggal mulai magang"
        periode_selesai date "Tanggal selesai magang"
        nomor_telepon string
        bidang string "Bidang penempatan peserta"
    }

    locations {
        id bigint PK
        name string "Nama lokasi (Bapenda)"
        latitude decimal "Titik koordinat lintang"
        longitude decimal "Titik koordinat bujur"
        radius int "Radius absensi maksimal (meter)"
    }

    work_hours {
        id bigint PK
        day_of_week string "Nama hari (Senin - Minggu)"
        start_time time "Batasan jam mulai absensi masuk"
        end_time time "Batasan jam pulang"
        is_day_off boolean "Menandakan hari libur kerja"
    }

    absensi {
        id bigint PK
        user_id bigint FK "Relasi ke tabel users"
        date date "Tanggal kehadiran"
        clock_in_time time
        clock_in_photo string "Nama file foto absen masuk"
        clock_in_latitude decimal
        clock_in_longitude decimal
        clock_in_status string "Tepat Waktu / Terlambat"
        clock_in_accuracy decimal "Akurasi GPS (meter)"
        clock_out_time time
        clock_out_photo string "Nama file foto absen pulang"
        clock_out_latitude decimal
        clock_out_longitude decimal
        clock_out_status string "Tepat Waktu / Pulang Awal"
        clock_out_accuracy decimal
        activity_report text "Laporan harian peserta"
        status enum "hadir, izin, sakit, alfa"
        is_mocked boolean "Deteksi kecurangan fake GPS"
        izin_reason text "Alasan pengajuan izin"
        izin_photo string "Nama file bukti surat izin"
        izin_start_date date
        izin_end_date date
        izin_verified_by bigint FK "Relasi ke pembimbing"
        izin_status enum "menunggu, disetujui, ditolak"
        izin_verification_note text "Catatan dari pembimbing"
    }
```

---

## 3. Alur Tampilan & Halaman Depan (Front-end per Aktor)

Aplikasi ini membagi tampilan halaman ke dalam 3 jenis tata letak (*layout*) utama yang disimpan di folder [resources/views/layouts/](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/layouts):
1. **Admin Layout** ([layouts/admin.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/layouts/admin.blade.php)): Menampilkan panel admin dengan bilah samping (*sidebar*) menu navigasi lengkap.
2. **Pembimbing Layout** ([layouts/pembimbing.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/layouts/pembimbing.blade.php)): Didesain khusus untuk navigasi verifikasi absensi dan persetujuan izin anak magang bimbingannya.
3. **Peserta Layout** ([layouts/peserta.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/layouts/peserta.blade.php)): Didesain minimalis untuk memudahkan peserta melakukan absensi harian langsung melalui telepon pintar (*smartphone*).

Berikut adalah daftar halaman/fitur untuk setiap aktor:

### A. Fitur Aktor: Admin (Pengelola Sistem)
*   **Dashboard Utama** ([resources/views/admin/dashboard.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/admin/dashboard.blade.php)):
    *   Menampilkan ringkasan statistik (jumlah pembimbing aktif, peserta aktif).
    *   Pengaturan lokasi absensi kantor (mengubah koordinat Latitude, Longitude, dan Radius maksimal geofencing).
    *   Pengaturan jam kerja masuk dan pulang kantor.
*   **Kelola Pembimbing** ([resources/views/admin/pembimbing/index.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/admin/pembimbing/index.blade.php)):
    *   Menampilkan tabel daftar pembimbing.
    *   Menambah, mengubah informasi profil/password, dan menghapus akun pembimbing.
*   **Kelola Peserta** ([resources/views/admin/peserta/index.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/admin/peserta/index.blade.php)):
    *   Menampilkan daftar seluruh anak magang serta pembimbing yang ditugaskan.
    *   Menyediakan tombol sakelar *toggle* untuk mengaktifkan atau menonaktifkan akun peserta secara manual.
    *   Menghapus/mengubah data peserta.
*   **Rekap Absensi Bulanan** ([resources/views/admin/recap/index.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/admin/recap/index.blade.php)):
    *   Menghitung rekapitulasi jumlah kehadiran (*hadir*), izin (*izin*), terlambat (*terlambat*), dan tidak hadir (*alfa*) peserta magang dalam satu bulan secara otomatis.

### B. Fitur Aktor: Pembimbing (Mentor Lapangan)
*   **Dashboard Pembimbing** ([resources/views/pembimbing/dashboard.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/pembimbing/dashboard.blade.php)):
    *   Menampilkan daftar anak bimbingannya beserta status absensi hari ini.
    *   Menampilkan pintasan cepat pengajuan izin peserta yang memerlukan persetujuan.
*   **Verifikasi Pengajuan Izin** ([resources/views/pembimbing/izin/index.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/pembimbing/izin/index.blade.php)):
    *   Halaman persetujuan izin, menampilkan berkas surat bukti alasan izin peserta. Pembimbing dapat memilih *"Setujui"* atau *"Tolak"* disertai kolom catatan verifikasi.
*   **Log Kehadiran Peserta** ([resources/views/pembimbing/absensi.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/pembimbing/absensi.blade.php)):
    *   Melihat secara rinci foto masuk/pulang peserta, koordinat lokasi absensi saat diklik, akurasi GPS, serta waktu tepatnya. Pembimbing dapat menolak absensi jika dirasa tidak valid (misal: foto tidak sesuai wajah peserta).

### C. Fitur Aktor: Peserta Magang
*   **Dashboard Kamera & Geofencing** ([resources/views/peserta/dashboard.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/peserta/dashboard.blade.php)):
    *   **Peta Interaktif (Leaflet.js)**: Menampilkan posisi real-time peserta di atas peta dan lingkaran radius kantor Bapenda.
    *   **Kamera Kamera Snap**: Mengakses kamera depan peserta untuk swafoto (*selfie*) wajah sebagai bukti fisik.
    *   **Tombol Absen**: Tombol *"Absen Masuk"* atau *"Absen Pulang"* hanya akan aktif apabila posisi peserta berada di dalam area radius aman geofencing kantor.
    *   **Formulir Izin**: Menu unggah surat bukti ketidakhadiran (karena sakit/izin) dengan memilih rentang tanggal mulai dan selesai.
*   **Riwayat Absensi Pribadi** ([resources/views/peserta/history.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/peserta/history.blade.php)):
    *   Melihat daftar riwayat kehadiran pribadi hari demi hari beserta status verifikasi dari pembimbing.

---

## 4. Taktik Menjawab Pertanyaan Sidang Dosen Penguji

Berikut adalah simulasi pertanyaan yang paling sering ditanyakan oleh penguji dan cara menjawabnya:

### Pertanyaan 1: *"Bagaimana sistem mengunci lokasi peserta agar tidak bisa absen dari rumah?"*
> **Cara Menjawab:**
> "Sistem menggunakan teknik **Geofencing** dengan gabungan teknologi API Geolocation HTML5 di sisi *front-end* dan rumus matematika **Haversine** di sisi *back-end*.
> 1. Di front-end ([peserta/dashboard.blade.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/resources/views/peserta/dashboard.blade.php)), browser mengambil koordinat latitude & longitude perangkat peserta.
> 2. Koordinat ini dikirim ke back-end ([AbsensiController.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/app/Http/Controllers/AbsensiController.php#L419-L432) pada fungsi `calculateDistance`).
> 3. Back-end membandingkannya dengan koordinat kantor Bapenda yang disimpan di tabel `locations` menggunakan **Formula Haversine** untuk menghitung kelengkungan bumi dan menghasilkan jarak dalam satuan meter.
> 4. Jika jarak hasil perhitungan lebih besar dari batas radius (misalnya lebih dari 50 meter dari kantor), sistem secara otomatis menolak proses absensi."

### Pertanyaan 2: *"Bagaimana cara sistem mendeteksi aplikasi Fake GPS (GPS palsu)?"*
> **Cara Menjawab:**
> "Sistem memiliki 2 lapis keamanan deteksi GPS palsu:
> 1. Kami memanfaatkan properti `is_mocked` (atau `mocked`) yang disediakan secara bawaan oleh sistem operasi melalui koordinat GPS browser. Jika sistem mendeteksi koordinat tersebut dihasilkan oleh perangkat lunak tiruan, nilai `is_mocked` akan bernilai `true` dan disimpan ke database.
> 2. Pengecekan nilai akurasi (`accuracy` dalam meter). Aplikasi Fake GPS biasanya memalsukan akurasi lokasi hingga sangat presisi (di bawah 1 meter, bahkan 0 meter). Padahal, sensor GPS ponsel sipil pada umumnya memiliki margin error akurasi minimal 2 hingga 15 meter. Jika akurasi terbaca kurang dari 1 meter, sistem menandainya sebagai indikasi manipulasi lokasi."

### Pertanyaan 3: *"Mengapa tabel Spatie Permission dihapus dan bagaimana sistem tahu hak akses pengguna?"*
> **Cara Menjawab:**
> "Untuk menyederhanakan kode dan performa aplikasi, kami mengganti paket Spatie dengan sistem penanganan peran berbasis kolom bawaan (*native enum role*).
> - Pada tabel `users`, dibuat kolom `role` berjenis `ENUM` dengan nilai `admin`, `pembimbing`, dan `peserta`.
> - Kami membuat Middleware khusus bernama [RoleMiddleware.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/app/Http/Middleware/RoleMiddleware.php).
> - Di berkas [routes/web.php](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/routes/web.php), rute dibatasi menggunakan grup middleware peran tersebut, contoh: `Route::middleware('role:admin')->group(...)`. Jika pengguna yang masuk tidak memiliki peran yang sesuai, sistem akan mengembalikan respon error 403 (Forbidden/Akses Ditolak)."

### Pertanyaan 4: *"Bagaimana alur persetujuan izin oleh Pembimbing bekerja?"*
> **Cara Menjawab:**
> "1. Peserta mengunggah izin dengan memilih tanggal mulai, tanggal selesai, alasan, dan berkas foto surat izin ([AbsensiController.php@requestLeave](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/app/Http/Controllers/AbsensiController.php#L199)).
> 2. Sistem akan membuat baris catatan absensi harian untuk setiap tanggal dalam rentang izin tersebut di tabel `absensi` dengan status `'izin'` dan status verifikasi `'menunggu'`.
> 3. Di sisi pembimbing, berkas-berkas izin ini dikelompokkan berdasarkan pengguna dan rentang tanggal agar mudah dibaca ([AbsensiController.php@indexIzin](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/app/Http/Controllers/AbsensiController.php#L244)).
> 4. Saat pembimbing memberikan verifikasi setuju/tolak ([AbsensiController.php@verifyIzin](file:///c:/Users/nashiir%20sholaahudin/.gemini/antigravity-ide/scratch/absensi-magang/app/Http/Controllers/AbsensiController.php#L298)), status izin semua hari kerja pada tanggal tersebut akan diperbarui secara serentak di database."
