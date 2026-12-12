<?php
/**
 * Halaman Formulir Pendaftaran + Modal Konfirmasi
 * Aplikasi PPDB Online - SMK PGRI 2 Ponorogo
 */

declare(strict_types=1);

session_start();

// Ambil pesan error dan input sebelumnya dari session (jika gagal validasi server / duplikat NISN)
$errors = $_SESSION['errors'] ?? [];
$old    = $_SESSION['old'] ?? [];

// Hapus flash session setelah dibaca agar tidak muncul kembali saat refresh
unset($_SESSION['errors'], $_SESSION['old']);

// Dukung pra-pilih jurusan dari link kartu di index.php (?jurusan=RPL atau ?jurusan=TKJ)
if (empty($old['jurusan']) && isset($_GET['jurusan'])) {
    $jurusanQuery = strtoupper(trim((string) $_GET['jurusan']));
    if (in_array($jurusanQuery, ['RPL', 'TKJ'], true)) {
        $old['jurusan'] = $jurusanQuery;
    }
}

/**
 * Helper sanitasi output HTML agar aman dari XSS.
 */
function oldVal(array $oldData, string $key): string
{
    return htmlspecialchars((string) ($oldData[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran PPDB - SMK PGRI 2 Ponorogo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-ppdb sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3" href="index.php">
                <span class="brand-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </span>
                <div>
                    <div class="brand-title text-white">SMK PGRI 2 Ponorogo</div>
                    <div class="brand-subtitle">Portal PPDB Online</div>
                </div>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
                    <i class="bi bi-house-door-fill me-1"></i>Beranda
                </a>
            </div>
        </div>
    </nav>

    <!-- Header Banner -->
    <header class="page-header-banner">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2 fw-semibold">
                        <i class="bi bi-file-earmark-text-fill me-1"></i>Formulir PPDB Online
                    </span>
                    <h1 class="h2 fw-bold mb-1">Formulir Pendaftaran Calon Peserta Didik Baru</h1>
                    <p class="text-white-50 mb-0">
                        Lengkapi seluruh data di bawah ini dengan benar. Anda akan melihat ringkasan konfirmasi sebelum data dikirim ke server.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Form Container -->
    <main class="flex-grow-1 pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="form-wrapper-card p-4 p-md-5">

                        <!-- Alert Error dari Server (PHP) -->
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
                                    <div>
                                        <h6 class="alert-heading fw-bold mb-1">Pendaftaran Tidak Dapat Diproses</h6>
                                        <?php if (count($errors) === 1): ?>
                                            <p class="mb-0"><?php echo htmlspecialchars((string) $errors[0], ENT_QUOTES, 'UTF-8'); ?></p>
                                        <?php else: ?>
                                            <ul class="mb-0 ps-3">
                                                <?php foreach ($errors as $err): ?>
                                                    <li><?php echo htmlspecialchars((string) $err, ENT_QUOTES, 'UTF-8'); ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Alert Error dari Client-Side (JavaScript onsubmit / onclick) -->
                        <div id="formAlert" class="alert alert-danger rounded-3 mb-4 d-none" role="alert"></div>

                        <form id="formPendaftaran" action="proses_daftar.php" method="POST" novalidate>

                            <!-- Bagian 1: Identitas Pribadi -->
                            <div class="section-divider">
                                <i class="bi bi-person-vcard-fill me-1"></i>1. Data Pribadi Calon Siswa
                            </div>

                            <div class="row g-3 mb-4">
                                <!-- Nama Lengkap (Event: oninput) -->
                                <div class="col-md-7">
                                    <label for="nama_lengkap" class="form-label">
                                        Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nama_lengkap"
                                        name="nama_lengkap"
                                        maxlength="100"
                                        placeholder="Contoh: Budi Santoso"
                                        value="<?php echo oldVal($old, 'nama_lengkap'); ?>"
                                        required
                                    >
                                    <div id="feedbackNama" class="live-feedback text-muted">
                                        Ketik nama lengkap sesuai ijazah/akta kelahiran.
                                    </div>
                                </div>

                                <!-- NISN (Event: onkeyup) -->
                                <div class="col-md-5">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="nisn" class="form-label mb-0">
                                            NISN (10 Digit Angka) <span class="text-danger">*</span>
                                        </label>
                                        <span id="counterNisn" class="digit-counter-badge">0/10 digit</span>
                                    </div>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nisn"
                                        name="nisn"
                                        maxlength="10"
                                        inputmode="numeric"
                                        placeholder="Contoh: 0091234567"
                                        value="<?php echo oldVal($old, 'nisn'); ?>"
                                        required
                                    >
                                    <div id="feedbackNisn" class="live-feedback text-muted">
                                        Wajib tepat 10 digit angka tanpa spasi atau huruf.
                                    </div>
                                </div>

                                <!-- Tempat Lahir -->
                                <div class="col-md-6">
                                    <label for="tempat_lahir" class="form-label">
                                        Tempat Lahir <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="tempat_lahir"
                                        name="tempat_lahir"
                                        maxlength="50"
                                        placeholder="Contoh: Ponorogo"
                                        value="<?php echo oldVal($old, 'tempat_lahir'); ?>"
                                        required
                                    >
                                    <div id="feedbackTempatLahir" class="invalid-feedback">
                                        Tempat lahir wajib diisi.
                                    </div>
                                </div>

                                <!-- Tanggal Lahir -->
                                <div class="col-md-6">
                                    <label for="tanggal_lahir" class="form-label">
                                        Tanggal Lahir <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="date"
                                        class="form-control"
                                        id="tanggal_lahir"
                                        name="tanggal_lahir"
                                        max="<?php echo date('Y-m-d'); ?>"
                                        value="<?php echo oldVal($old, 'tanggal_lahir'); ?>"
                                        required
                                    >
                                    <div id="feedbackTanggalLahir" class="invalid-feedback">
                                        Tanggal lahir wajib dipilih.
                                    </div>
                                </div>

                                <!-- Jenis Kelamin -->
                                <div class="col-12">
                                    <label class="form-label d-block">
                                        Jenis Kelamin <span class="text-danger">*</span>
                                    </label>
                                    <?php $oldJK = (string) ($old['jenis_kelamin'] ?? ''); ?>
                                    <div class="row g-2" id="groupJenisKelamin">
                                        <div class="col-sm-6">
                                            <label class="gender-option d-flex align-items-center gap-2 w-100 <?php echo $oldJK === 'Laki-laki' ? 'is-selected' : ''; ?>" for="jk_laki">
                                                <input
                                                    class="form-check-input mt-0"
                                                    type="radio"
                                                    name="jenis_kelamin"
                                                    id="jk_laki"
                                                    value="Laki-laki"
                                                    <?php echo $oldJK === 'Laki-laki' ? 'checked' : ''; ?>
                                                    required
                                                >
                                                <i class="bi bi-gender-male text-primary"></i>
                                                <span class="fw-medium">Laki-laki</span>
                                            </label>
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="gender-option d-flex align-items-center gap-2 w-100 <?php echo $oldJK === 'Perempuan' ? 'is-selected' : ''; ?>" for="jk_perempuan">
                                                <input
                                                    class="form-check-input mt-0"
                                                    type="radio"
                                                    name="jenis_kelamin"
                                                    id="jk_perempuan"
                                                    value="Perempuan"
                                                    <?php echo $oldJK === 'Perempuan' ? 'checked' : ''; ?>
                                                    required
                                                >
                                                <i class="bi bi-gender-female text-danger"></i>
                                                <span class="fw-medium">Perempuan</span>
                                            </label>
                                        </div>
                                    </div>
                                    <div id="feedbackJenisKelamin" class="live-feedback text-danger d-none">
                                        Silakan pilih jenis kelamin.
                                    </div>
                                </div>

                                <!-- Alamat -->
                                <div class="col-12">
                                    <label for="alamat" class="form-label">
                                        Alamat Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <textarea
                                        class="form-control"
                                        id="alamat"
                                        name="alamat"
                                        rows="3"
                                        placeholder="Masukkan alamat lengkap (Jalan/Dusun, RT/RW, Desa/Kelurahan, Kecamatan, Kabupaten)"
                                        required
                                    ><?php echo oldVal($old, 'alamat'); ?></textarea>
                                    <div id="feedbackAlamat" class="invalid-feedback">
                                        Alamat lengkap wajib diisi.
                                    </div>
                                </div>
                            </div>

                            <!-- Bagian 2: Data Sekolah & Kontak -->
                            <div class="section-divider">
                                <i class="bi bi-building-fill me-1"></i>2. Asal Sekolah, Kontak &amp; Pilihan Jurusan
                            </div>

                            <div class="row g-3 mb-4">
                                <!-- Asal Sekolah -->
                                <div class="col-md-6">
                                    <label for="asal_sekolah" class="form-label">
                                        Asal Sekolah (SMP/MTs) <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="asal_sekolah"
                                        name="asal_sekolah"
                                        maxlength="100"
                                        placeholder="Contoh: SMPN 1 Ponorogo"
                                        value="<?php echo oldVal($old, 'asal_sekolah'); ?>"
                                        required
                                    >
                                    <div id="feedbackAsalSekolah" class="invalid-feedback">
                                        Asal sekolah wajib diisi.
                                    </div>
                                </div>

                                <!-- Nomor HP (Event: onkeyup) -->
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="no_hp" class="form-label mb-0">
                                            Nomor HP / WhatsApp <span class="text-danger">*</span>
                                        </label>
                                        <span id="counterNoHp" class="digit-counter-badge">0 digit</span>
                                    </div>
                                    <input
                                        type="tel"
                                        class="form-control"
                                        id="no_hp"
                                        name="no_hp"
                                        maxlength="15"
                                        inputmode="numeric"
                                        placeholder="Contoh: 081234567890"
                                        value="<?php echo oldVal($old, 'no_hp'); ?>"
                                        required
                                    >
                                    <div id="feedbackNoHp" class="live-feedback text-muted">
                                        Hanya boleh berisi angka 0-9 (maksimal 15 digit).
                                    </div>
                                </div>

                                <!-- Pilihan Jurusan (Event: onchange) -->
                                <div class="col-12">
                                    <label for="jurusan" class="form-label">
                                        Pilihan Jurusan <span class="text-danger">*</span>
                                    </label>
                                    <?php $oldJurusan = (string) ($old['jurusan'] ?? ''); ?>
                                    <select class="form-select" id="jurusan" name="jurusan" required>
                                        <option value="">-- Pilih Kompetensi Keahlian --</option>
                                        <option value="RPL" <?php echo $oldJurusan === 'RPL' ? 'selected' : ''; ?>>
                                            RPL - Rekayasa Perangkat Lunak
                                        </option>
                                        <option value="TKJ" <?php echo $oldJurusan === 'TKJ' ? 'selected' : ''; ?>>
                                            TKJ - Teknik Komputer dan Jaringan
                                        </option>
                                    </select>
                                    <div id="feedbackJurusan" class="invalid-feedback">
                                        Pilihan jurusan wajib dipilih.
                                    </div>

                                    <!-- Kotak Deskripsi Dinamis (diisi lewat event onchange di script.js) -->
                                    <div id="infoJurusan" class="d-none" aria-live="polite"></div>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <hr class="my-4">
                            <div class="d-flex flex-column-reverse flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-3">
                                <button type="button" id="btnKembali" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                    <i class="bi bi-arrow-left me-1"></i>Kembali
                                </button>
                                <button type="button" id="btnKonfirmasi" class="btn btn-primary btn-lg px-4 py-2 rounded-3 fw-semibold shadow-sm">
                                    <i class="bi bi-check2-circle me-2"></i>Daftar / Konfirmasi
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap Modal Konfirmasi Pendaftaran -->
    <div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="modalKonfirmasiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                <div class="modal-header text-white py-3 px-4" style="background: linear-gradient(135deg, #091d3d 0%, #0f2c59 100%);">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="modalKonfirmasiLabel">
                            <i class="bi bi-clipboard2-check-fill text-warning me-2"></i>Konfirmasi Data Pendaftaran
                        </h5>
                        <small class="text-white-50">Periksa kembali seluruh data sebelum dikirim ke database PPDB</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-info d-flex align-items-center gap-2 py-2 px-3 rounded-3 mb-3 small">
                        <i class="bi bi-info-circle-fill fs-5"></i>
                        <span>Pastikan <strong>NISN</strong> dan seluruh biodata sudah sesuai. Jika ada kesalahan, klik <strong>Perbaiki Data</strong>.</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0 summary-table">
                            <tbody>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td id="previewNama">-</td>
                                </tr>
                                <tr>
                                    <th>NISN</th>
                                    <td id="previewNisn" class="font-monospace">-</td>
                                </tr>
                                <tr>
                                    <th>Tempat, Tanggal Lahir</th>
                                    <td id="previewTtl">-</td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td id="previewJk">-</td>
                                </tr>
                                <tr>
                                    <th>Alamat Lengkap</th>
                                    <td id="previewAlamat">-</td>
                                </tr>
                                <tr>
                                    <th>Asal Sekolah</th>
                                    <td id="previewAsalSekolah">-</td>
                                </tr>
                                <tr>
                                    <th>Nomor HP</th>
                                    <td id="previewNoHp" class="font-monospace">-</td>
                                </tr>
                                <tr>
                                    <th>Pilihan Jurusan</th>
                                    <td id="previewJurusan">-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light px-4 py-3 d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary px-4 rounded-3 fw-semibold" data-bs-dismiss="modal">
                        <i class="bi bi-pencil-fill me-1"></i>Perbaiki Data
                    </button>
                    <button type="button" id="btnKirimFinal" class="btn btn-success px-4 rounded-3 fw-semibold">
                        <i class="bi bi-send-check-fill me-1"></i>Kirim Pendaftaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-ppdb py-4 mt-auto">
        <div class="container text-center">
            <small>&copy; <?php echo date('Y'); ?> SMK PGRI 2 Ponorogo &mdash; Aplikasi PPDB Online</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
