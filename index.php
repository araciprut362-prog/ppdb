<?php
/**
 * Halaman Utama PPDB Online
 * SMK PGRI 2 Ponorogo
 */

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - SMK PGRI 2 Ponorogo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar Identitas Sekolah -->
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
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPPDB" aria-controls="navbarPPDB" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarPPDB">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active fw-medium" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="#jurusan">Pilihan Jurusan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="#alur">Alur Pendaftaran</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-cta-accent btn-sm px-3 py-2 rounded-pill" href="daftar.php">
                            <i class="bi bi-pencil-square me-1"></i>Daftar Sekarang
                        </a>
                    </li>
                    <li class="nav-item ms-lg-1 mt-2 mt-lg-0">
                        <a class="btn btn-outline-light btn-sm px-3 py-2 rounded-pill" href="login.php">
                            <i class="bi bi-shield-lock-fill me-1"></i>Login Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header id="beranda" class="hero-section">
        <div class="container position-relative" style="z-index: 1;">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <span class="hero-badge mb-3">
                        <i class="bi bi-stars"></i>
                        Penerimaan Peserta Didik Baru (PPDB) Online
                    </span>
                    <h1 class="display-5 fw-800 fw-bold mb-3">
                        Selamat Datang di PPDB <span class="text-warning">SMK PGRI 2 Ponorogo</span>
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        Wujudkan masa depan unggul di bidang teknologi informasi dan komunikasi.
                        Daftarkan diri Anda secara digital melalui sistem pendaftaran online yang cepat,
                        mudah, terverifikasi, dan langsung tersimpan di database sekolah.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="daftar.php" id="btnDaftarHero" class="btn btn-cta-accent btn-lg px-4 py-3 rounded-3">
                            <i class="bi bi-rocket-takeoff-fill me-2"></i>DAFTAR SEKARANG
                        </a>
                        <a href="#jurusan" class="btn btn-outline-light btn-lg px-4 py-3 rounded-3 fw-semibold">
                            <i class="bi bi-grid-fill me-2"></i>Lihat Jurusan
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-highlight-card p-4">
                        <h5 class="fw-bold text-white mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle-fill text-warning"></i>
                            Informasi Singkat PPDB
                        </h5>
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge bg-warning text-dark rounded-3 p-2">
                                    <i class="bi bi-calendar-check-fill fs-5"></i>
                                </span>
                                <div>
                                    <div class="fw-semibold text-white">Pendaftaran Digital 24 Jam</div>
                                    <small class="text-white-50">Isi formulir dari rumah melalui komputer maupun smartphone.</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge bg-info text-dark rounded-3 p-2">
                                    <i class="bi bi-shield-check fs-5"></i>
                                </span>
                                <div>
                                    <div class="fw-semibold text-white">Validasi NISN Otomatis</div>
                                    <small class="text-white-50">Data pendaftar diverifikasi agar akurat dan tidak terjadi duplikasi NISN.</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start gap-3">
                                <span class="badge bg-success text-white rounded-3 p-2">
                                    <i class="bi bi-printer-fill fs-5"></i>
                                </span>
                                <div>
                                    <div class="fw-semibold text-white">Bukti Pendaftaran Instan</div>
                                    <small class="text-white-50">Dapatkan bukti pendaftaran resmi segera setelah data berhasil tersimpan.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow-1">

        <!-- Section Pilihan Jurusan -->
        <section id="jurusan" class="py-5">
            <div class="container py-2">
                <div class="text-center mx-auto mb-5" style="max-width: 680px;">
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2 fw-semibold">
                        Program Keahlian Unggulan
                    </span>
                    <h2 class="fw-bold mb-2">Pilihan Jurusan SMK PGRI 2 Ponorogo</h2>
                    <p class="text-muted mb-0">
                        Pilih kompetensi keahlian yang sesuai dengan minat dan bakat Anda untuk siap kerja,
                        siap kuliah, maupun siap berwirausaha di era industri digital.
                    </p>
                </div>

                <div class="row g-4 justify-content-center">
                    <!-- Kartu RPL -->
                    <div class="col-md-6">
                        <div class="major-card major-card-rpl h-100 d-flex flex-column">
                            <div class="major-top-bar"></div>
                            <div class="p-4 p-lg-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="major-icon major-icon-rpl">
                                        <i class="bi bi-code-slash"></i>
                                    </div>
                                    <span class="badge bg-primary text-white px-3 py-2 rounded-pill">Kode: RPL</span>
                                </div>
                                <h3 class="h4 fw-bold mb-2">RPL (Rekayasa Perangkat Lunak)</h3>
                                <p class="text-muted mb-3">
                                    Kompetensi keahlian yang berfokus pada perancangan, pengembangan, pengujian,
                                    dan pemeliharaan perangkat lunak berbasis web, mobile, dan desktop modern.
                                </p>
                                <div class="mb-4">
                                    <div class="small fw-bold text-uppercase text-primary mb-2">Materi Kompetensi Utama:</div>
                                    <ul class="list-unstyled small text-secondary mb-0 d-flex flex-column gap-1">
                                        <li><i class="bi bi-check-circle-fill text-primary me-2"></i>Pemrograman Web (HTML5, CSS3, JavaScript, PHP)</li>
                                        <li><i class="bi bi-check-circle-fill text-primary me-2"></i>Pemrograman Mobile &amp; Aplikasi Desktop</li>
                                        <li><i class="bi bi-check-circle-fill text-primary me-2"></i>Perancangan Basis Data (MySQL) &amp; UI/UX Design</li>
                                        <li><i class="bi bi-check-circle-fill text-primary me-2"></i>Prospek Karir: Web Developer, Software Engineer, QA Tester</li>
                                    </ul>
                                </div>
                                <div class="mt-auto pt-2">
                                    <a href="daftar.php?jurusan=RPL" class="btn btn-outline-primary w-100 fw-semibold rounded-3">
                                        Pilih Jurusan RPL <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu TKJ -->
                    <div class="col-md-6">
                        <div class="major-card major-card-tkj h-100 d-flex flex-column">
                            <div class="major-top-bar"></div>
                            <div class="p-4 p-lg-4 d-flex flex-column flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="major-icon major-icon-tkj">
                                        <i class="bi bi-hdd-network-fill"></i>
                                    </div>
                                    <span class="badge text-white px-3 py-2 rounded-pill" style="background-color: var(--ppdb-teal);">Kode: TKJ</span>
                                </div>
                                <h3 class="h4 fw-bold mb-2">TKJ (Teknik Komputer dan Jaringan)</h3>
                                <p class="text-muted mb-3">
                                    Kompetensi keahlian yang mempelajari perakitan komputer, instalasi sistem operasi,
                                    administrasi infrastruktur jaringan, server, cloud, hingga keamanan siber.
                                </p>
                                <div class="mb-4">
                                    <div class="small fw-bold text-uppercase mb-2" style="color: var(--ppdb-teal);">Materi Kompetensi Utama:</div>
                                    <ul class="list-unstyled small text-secondary mb-0 d-flex flex-column gap-1">
                                        <li><i class="bi bi-check-circle-fill me-2" style="color: var(--ppdb-teal);"></i>Instalasi &amp; Konfigurasi Jaringan (MikroTik &amp; Cisco)</li>
                                        <li><i class="bi bi-check-circle-fill me-2" style="color: var(--ppdb-teal);"></i>Administrasi Server Linux, Fiber Optik &amp; Cloud</li>
                                        <li><i class="bi bi-check-circle-fill me-2" style="color: var(--ppdb-teal);"></i>Keamanan Jaringan &amp; Troubleshooting Perangkat Keras</li>
                                        <li><i class="bi bi-check-circle-fill me-2" style="color: var(--ppdb-teal);"></i>Prospek Karir: Network Engineer, SysAdmin, IT Support</li>
                                    </ul>
                                </div>
                                <div class="mt-auto pt-2">
                                    <a href="daftar.php?jurusan=TKJ" class="btn w-100 fw-semibold rounded-3" style="border-color: var(--ppdb-teal); color: var(--ppdb-teal);">
                                        Pilih Jurusan TKJ <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section Alur Pendaftaran -->
        <section id="alur" class="py-5 bg-white border-top border-bottom">
            <div class="container py-2">
                <div class="text-center mx-auto mb-5" style="max-width: 640px;">
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2 mb-2 fw-semibold">
                        Mudah &amp; Terstruktur
                    </span>
                    <h2 class="fw-bold mb-2">Alur Pendaftaran Online</h2>
                    <p class="text-muted mb-0">
                        Ikuti 4 langkah mudah berikut untuk menyelesaikan pendaftaran PPDB Anda di SMK PGRI 2 Ponorogo.
                    </p>
                </div>

                <div class="row g-4">
                    <div class="col-sm-6 col-lg-3">
                        <div class="p-4 rounded-4 border h-100 bg-light-subtle">
                            <span class="step-number mb-3">1</span>
                            <h5 class="fw-bold mb-2">Isi Formulir</h5>
                            <p class="small text-muted mb-0">Lengkapi biodata calon siswa, NISN 10 digit, asal sekolah, nomor HP, dan pilihan jurusan.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="p-4 rounded-4 border h-100 bg-light-subtle">
                            <span class="step-number mb-3">2</span>
                            <h5 class="fw-bold mb-2">Konfirmasi Data</h5>
                            <p class="small text-muted mb-0">Periksa kembali ringkasan seluruh data Anda pada jendela pop-up konfirmasi sebelum dikirim.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="p-4 rounded-4 border h-100 bg-light-subtle">
                            <span class="step-number mb-3">3</span>
                            <h5 class="fw-bold mb-2">Verifikasi Sistem</h5>
                            <p class="small text-muted mb-0">Server memvalidasi kelengkapan data, memastikan NISN unik, dan menyimpannya ke database.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="p-4 rounded-4 border h-100 bg-light-subtle">
                            <span class="step-number mb-3">4</span>
                            <h5 class="fw-bold mb-2">Bukti Pendaftaran</h5>
                            <p class="small text-muted mb-0">Halaman hasil menampilkan bukti pendaftaran yang dapat langsung dicetak sebagai arsip.</p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <a href="daftar.php" class="btn btn-cta-accent btn-lg px-5 py-3 rounded-3">
                        <i class="bi bi-pencil-square me-2"></i>DAFTAR SEKARANG
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="footer-ppdb py-4 mt-auto">
        <div class="container">
            <div class="row align-items-center gy-2">
                <div class="col-md-6 text-center text-md-start">
                    <div class="fw-bold text-white">SMK PGRI 2 Ponorogo</div>
                    <small>Sistem Pendaftaran Peserta Didik Baru (PPDB) Online</small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <small>&copy; <?php echo date('Y'); ?> SMK PGRI 2 Ponorogo. All rights reserved.</small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
