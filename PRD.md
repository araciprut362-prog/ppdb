# Product Requirements Document (PRD): Aplikasi Pendaftaran Peserta Didik Baru (PPDB)

## 1. Informasi Proyek & Identitas Sekolah
- **Nama Proyek:** Aplikasi Web Pendaftaran Peserta Didik Baru (PPDB)
- **Instansi:** SMK PGRI 2 Ponorogo
- **Nama Folder Pengumpulan:** `UJIAN_PPDB_NAMA_SISWA` *(sesuaikan `NAMA_SISWA` sebelum pengumpulan)*
- **Tujuan Sistem:** Aplikasi berbasis web untuk calon siswa mengisi formulir pendaftaran secara digital dengan validasi interaktif (client & server), pratinjau konfirmasi data, serta penyimpanan permanen ke database MySQL.

---

## 2. Tech Stack & Batasan Wajib (Strict Constraints)
1. **Backend:** PHP Native (Dilarang keras menggunakan framework seperti Laravel, CodeIgniter, dll.).
2. **Frontend & Styling:** HTML5, CSS3, dan Bootstrap 5 (CDN atau lokal agar responsif di desktop maupun smartphone).
3. **Interaktivitas:** Vanilla JavaScript (`addEventListener` dan DOM manipulation).
4. **Database:** MySQL (dijalankan melalui XAMPP).
5. **Keamanan & Integritas Data:** Wajib menggunakan **PHP Prepared Statements** (`mysqli` atau `PDO`) untuk mencegah SQL Injection dan menangani duplikasi NISN.

---

## 3. Struktur Direktori Proyek
Buat struktur file yang bersih dan modular di dalam folder `UJIAN_PPDB_NAMA_SISWA/`:
```text
UJIAN_PPDB_NAMA_SISWA/
├── database/
│   └── db_ppdb.sql          # File SQL untuk membuat database dan tabel pendaftaran
├── assets/
│   ├── css/
│   │   └── style.css        # Custom styling pelengkap Bootstrap
│   └── js/
│       └── script.js        # Validasi client-side, modal preview, dan 5 event handling wajib
├── config/
│   └── koneksi.php          # Konfigurasi koneksi PHP Native ke MySQL (db_ppdb)
├── index.php                # Halaman Utama PPDB
├── daftar.php               # Halaman Formulir Pendaftaran + Modal Konfirmasi
├── proses_daftar.php        # Pemrosesan backend, validasi server-side, & INSERT prepared statement
└── hasil.php                # Halaman Hasil / Bukti Pendaftaran Berhasil
```

---

## 4. Spesifikasi Database (Tugas 6)
Buat file `database/db_ppdb.sql` dengan ketentuan wajib berikut:
- **Nama Database:** `db_ppdb`
- **Nama Tabel:** `pendaftaran`

### Skema Tabel `pendaftaran`
| Nama Kolom | Tipe Data | Constraint / Keterangan |
| :--- | :--- | :--- |
| `id` | `INT` | `PRIMARY KEY`, `AUTO_INCREMENT` |
| `nama_lengkap` | `VARCHAR(100)` | `NOT NULL` |
| `nisn` | `VARCHAR(10)` | `NOT NULL`, `UNIQUE` (Wajib 10 digit angka, disimpan sebagai teks) |
| `tempat_lahir` | `VARCHAR(50)` | `NOT NULL` |
| `tanggal_lahir` | `DATE` | `NOT NULL` |
| `jenis_kelamin` | `VARCHAR(20)` | `NOT NULL` (`Laki-laki` atau `Perempuan`) |
| `alamat` | `TEXT` | `NOT NULL` |
| `asal_sekolah` | `VARCHAR(100)` | `NOT NULL` |
| `no_hp` | `VARCHAR(15)` | `NOT NULL` |
| `jurusan` | `VARCHAR(10)` | `NOT NULL` (`RPL` atau `TKJ`) |
| `tanggal_daftar` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` |

---

## 5. Spesifikasi Antarmuka & Fitur (Tugas 3 & Tugas 4)

### A. Halaman Utama (`index.php`)
- Navbar dengan identitas **SMK PGRI 2 Ponorogo**.
- Hero section berisi informasi singkat penerimaan peserta didik baru (PPDB).
- Kartu informasi pilihan jurusan:
  1. **RPL (Rekayasa Perangkat Lunak)** — Penjelasan singkat kompetensi keahlian.
  2. **TKJ (Teknik Komputer dan Jaringan)** — Penjelasan singkat kompetensi keahlian.
- Tombol Call-to-Action (CTA) mencolok bertuliskan **DAFTAR SEKARANG** yang mengarahkan ke `daftar.php`.

### B. Halaman Formulir Pendaftaran (`daftar.php`)
Gunakan komponen form Bootstrap 5 yang rapi dan responsif dengan field berikut (semua wajib diisi):
1. **Nama lengkap** (`input type="text"`, `name="nama_lengkap"`)
2. **NISN** (`input type="text"`, `name="nisn"`, maxlength="10", harus tepat 10 digit angka)
3. **Tempat lahir** (`input type="text"`, `name="tempat_lahir"`)
4. **Tanggal lahir** (`input type="date"`, `name="tanggal_lahir"`)
5. **Jenis kelamin** (`input type="radio"`, `name="jenis_kelamin"`, opsi: `Laki-laki` dan `Perempuan`)
6. **Alamat** (`textarea`, `name="alamat"`)
7. **Asal sekolah** (`input type="text"`, `name="asal_sekolah"`)
8. **Nomor HP** (`input type="tel"`, `name="no_hp"`, hanya karakter angka `0-9`)
9. **Pilihan jurusan** (`select`, `name="jurusan"`, opsi: `RPL` dan `TKJ`)
10. **Tombol Aksi:** Tombol **Kembali** (ke `index.php`) dan tombol **Daftar / Konfirmasi** (memicu validasi JS lalu membuka Bootstrap Modal).

### C. Tampilan Konfirmasi Data (Bootstrap Modal di `daftar.php`)
- Ketika tombol **Daftar / Konfirmasi** ditekan dan validasi JavaScript lolos:
  - Munculkan **Bootstrap Modal** yang menampilkan ringkasan seluruh data yang baru saja diisi pengguna dalam bentuk tabel yang rapi.
  - Sediakan 2 tombol di dalam Modal:
    - **Perbaiki Data** (`data-bs-dismiss="modal"`): Menutup modal agar pengguna bisa mengedit formulir.
    - **Kirim Pendaftaran**: Melakukan submit form ke `proses_daftar.php`.

### D. Pemrosesan Server & Penanganan Error (`proses_daftar.php`)
- Menerima request `POST` dari `daftar.php`.
- Melakukan validasi ulang di sisi server (PHP):
  - Memastikan tidak ada field kosong.
  - Memastikan `nisn` tepat 10 digit angka (`/^[0-9]{10}$/`).
  - Memastikan `no_hp` hanya berisi angka (`/^[0-9]+$/`).
  - Memastikan `jurusan` bernilai `RPL` atau `TKJ` dan `jenis_kelamin` bernilai `Laki-laki` atau `Perempuan`.
- Mengecek apakah `nisn` sudah terdaftar di tabel `pendaftaran` menggunakan **Prepared Statement (`SELECT`)**:
  - Jika sudah terdaftar, kembalikan ke `daftar.php` dengan pesan Alert Bootstrap merah (*"Gagal! NISN sudah terdaftar dalam sistem."*), serta pertahankan isian form sebelumnya jika memungkinkan.
- Menyimpan data ke tabel `pendaftaran` menggunakan **Prepared Statement (`INSERT INTO`)**.
- Jika berhasil, arahkan pengguna ke `hasil.php` (misalnya melalui `$_SESSION` atau parameter ID yang aman) untuk menampilkan bukti pendaftaran.

### E. Halaman Hasil Pendaftaran (`hasil.php`)
- Menampilkan **Alert/Notifikasi Keberhasilan** (warna hijau) bahwa pendaftaran berhasil dan data telah tersimpan di database.
- Menampilkan ringkasan kartu bukti pendaftaran berisi minimal:
  - **Nama Lengkap** calon siswa
  - **NISN**
  - **Pilihan Jurusan** (RPL / TKJ)
  - Keterangan status: *"Data pendaftaran Anda telah berhasil tersimpan ke sistem database."*
- Tombol **Kembali ke Beranda** (`index.php`) dan tombol opsional **Cetak Bukti Pendaftaran** (`window.print()`).

---

## 6. Spesifikasi Event Handling JavaScript (Tugas 5)
AI Agent wajib mengimplementasikan minimal **5 event handling** di `assets/js/script.js` dengan fungsi nyata yang terlihat langsung di UI saat diuji:

| No | Event | Target Elemen | Implementasi & Indikator Keberhasilan |
| :--- | :--- | :--- | :--- |
| 1 | `onclick` | Tombol **Konfirmasi Pendaftaran** / Tombol di Modal | Menjalankan pengecekan validasi form, mengisi ringkasan data ke dalam Bootstrap Modal, lalu menampilkan Modal. |
| 2 | `onchange` | Dropdown **Pilihan Jurusan** (`#jurusan`) | Mendeteksi perubahan pilihan (`RPL` atau `TKJ`) dan menampilkan badge/kotak informasi deskripsi singkat jurusan yang dipilih secara dinamis di bawah dropdown. |
| 3 | `oninput` | Input **Nama Lengkap** (`#nama_lengkap`) | Memberikan umpan balik langsung di bawah input (misal: mengubah tampilan huruf kapital otomatis atau menampilkan indikator status validasi hijau/merah saat teks diubah). |
| 4 | `onsubmit` | Elemen `<form>` pendaftaran | Mencegah pengiriman form (`e.preventDefault()`) jika masih ada field kosong, NISN bukan 10 digit, atau Nomor HP mengandung huruf, serta menampilkan alert kesalahan. |
| 5 | `onkeyup` | Input **NISN** (`#nisn`) & **Nomor HP** (`#no_hp`) | Menghitung dan menampilkan jumlah digit NISN secara real-time (contoh: *"8/10 digit"*) serta memfilter/memperingatkan langsung saat tombol keyboard dilepas jika karakter bukan angka. |

---

## 7. Kriteria Pengujian & Penerimaan (Acceptance Criteria)
Pastikan seluruh skenario pengujian berikut berjalan 100% tanpa error PHP Notice/Warning:
1. Halaman utama (`index.php`) tampil responsif, memuat identitas sekolah, info PPDB, jurusan RPL & TKJ, serta tombol **DAFTAR SEKARANG**.
2. Mengosongkan salah satu field wajib memunculkan pesan kesalahan dan mencegah submit.
3. Mengisi NISN kurang atau lebih dari 10 digit (atau berisi huruf) ditolak oleh JS maupun PHP.
4. Mengisi Nomor HP dengan huruf ditolak oleh JS maupun PHP.
5. Mengubah dropdown jurusan memicu tampilan deskripsi jurusan secara langsung (`onchange`).
6. Menekan tombol daftar memunculkan Bootstrap Modal berisi ringkasan data yang akurat.
7. Menyetujui pengiriman pada Modal menyimpan baris data baru ke database `db_ppdb` tabel `pendaftaran`.
8. Halaman `hasil.php` menampilkan pesan sukses, Nama Lengkap, NISN, Jurusan, dan info data tersimpan.
9. Mencoba mendaftar ulang menggunakan **NISN yang sudah ada di database** akan ditolak oleh sistem dengan pesan peringatan duplikasi yang jelas.