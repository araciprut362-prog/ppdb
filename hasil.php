<?php
/**
 * Halaman Hasil / Bukti Pendaftaran Berhasil
 * Aplikasi PPDB Online - SMK PGRI 2 Ponorogo
 */

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/koneksi.php';

$pendaftar = null;
$idTerdaftar = isset($_SESSION['pendaftaran_berhasil_id']) ? (int) $_SESSION['pendaftaran_berhasil_id'] : 0;

if ($idTerdaftar > 0) {
    $stmt = $conn->prepare(
        'SELECT id, nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, tanggal_daftar
         FROM pendaftaran
         WHERE id = ?
         LIMIT 1'
    );
    $stmt->bind_param('i', $idTerdaftar);
    $stmt->execute();
    $result = $stmt->get_result();
    $pendaftar = $result->fetch_assoc() ?: null;
    $stmt->close();
}

/**
 * Format tanggal YYYY-MM-DD menjadi format Indonesia (misal: 14 Mei 2010).
 */
function formatTanggalIndo(string $tanggal): string
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $parts = explode('-', $tanggal);
    if (count($parts) !== 3) {
        return $tanggal;
    }
    $tahun = $parts[0];
    $bln   = (int) $parts[1];
    $hari  = (int) $parts[2];

    return ($bulan[$bln] ?? $parts[1]) !== ''
        ? $hari . ' ' . ($bulan[$bln] ?? $parts[1]) . ' ' . $tahun
        : $tanggal;
}

/**
 * Label lengkap untuk kode jurusan.
 */
function labelJurusan(string $kode): string
{
    return match ($kode) {
        'RPL' => 'RPL — Rekayasa Perangkat Lunak',
        'TKJ' => 'TKJ — Teknik Komputer dan Jaringan',
        default => $kode,
    };
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran PPDB - SMK PGRI 2 Ponorogo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-ppdb sticky-top py-3 no-print">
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

    <!-- Main Content -->
    <main class="flex-grow-1 py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <?php if ($pendaftar === null): ?>
                        <!-- Tampilan jika hasil.php diakses langsung tanpa proses pendaftaran -->
                        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center">
                            <div class="text-warning mb-3" style="font-size: 3rem;">
                                <i class="bi bi-exclamation-circle-fill"></i>
                            </div>
                            <h3 class="fw-bold mb-2">Belum Ada Data Pendaftaran</h3>
                            <p class="text-muted mb-4">
                                Halaman ini menampilkan bukti pendaftaran setelah Anda mengisi dan mengirimkan formulir PPDB.
                                Silakan lengkapi formulir pendaftaran terlebih dahulu.
                            </p>
                            <div class="d-flex justify-content-center flex-wrap gap-2">
                                <a href="daftar.php" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
                                    <i class="bi bi-pencil-square me-1"></i>Isi Formulir Pendaftaran
                                </a>
                                <a href="index.php" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                    <i class="bi bi-house-door me-1"></i>Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <?php
                            $nomorRegistrasi = sprintf('PPDB-%s-%04d', date('Y'), (int) $pendaftar['id']);
                            $jurusanKode     = (string) $pendaftar['jurusan'];
                            $badgeJurusan    = $jurusanKode === 'RPL' ? 'bg-primary' : 'bg-success';
                        ?>

                        <!-- Alert Keberhasilan Hijau -->
                        <div class="alert alert-success border-0 shadow-sm rounded-4 p-4 mb-4 no-print" role="alert">
                            <div class="d-flex align-items-start gap-3">
                                <span class="fs-2 text-success lh-1">
                                    <i class="bi bi-check-circle-fill"></i>
                                </span>
                                <div>
                                    <h4 class="alert-heading fw-bold mb-1">Pendaftaran Berhasil!</h4>
                                    <p class="mb-0">
                                        Data pendaftaran Anda telah berhasil tersimpan ke sistem database
                                        <strong>PPDB SMK PGRI 2 Ponorogo</strong>. Simpan atau cetak bukti pendaftaran di bawah ini sebagai arsip.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Kartu Bukti Pendaftaran -->
                        <div class="receipt-card">
                            <div class="receipt-header">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="brand-icon">
                                            <i class="bi bi-mortarboard-fill"></i>
                                        </span>
                                        <div>
                                            <div class="small text-warning fw-semibold text-uppercase">Bukti Pendaftaran Resmi</div>
                                            <h2 class="h4 fw-bold mb-0 text-white">SMK PGRI 2 Ponorogo</h2>
                                        </div>
                                    </div>
                                    <div class="text-md-end">
                                        <div class="small text-white-50">Nomor Registrasi</div>
                                        <div class="fw-bold font-monospace fs-5 text-warning"><?php echo e($nomorRegistrasi); ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 p-md-5">
                                <!-- Sorotan Utama: Nama Lengkap, NISN, Pilihan Jurusan -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-5">
                                        <div class="receipt-highlight h-100">
                                            <div class="small text-muted mb-1">Nama Lengkap</div>
                                            <div class="fw-bold fs-5 text-dark"><?php echo e($pendaftar['nama_lengkap']); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="receipt-highlight h-100">
                                            <div class="small text-muted mb-1">NISN</div>
                                            <div class="fw-bold fs-5 font-monospace text-dark"><?php echo e($pendaftar['nisn']); ?></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="receipt-highlight h-100">
                                            <div class="small text-muted mb-1">Pilihan Jurusan</div>
                                            <div>
                                                <span class="badge <?php echo $badgeJurusan; ?> px-3 py-2 rounded-pill fs-6">
                                                    <?php echo e($jurusanKode); ?>
                                                </span>
                                                <div class="small fw-semibold text-dark mt-1">
                                                    <?php echo e(labelJurusan($jurusanKode)); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detail Data Tersimpan -->
                                <h6 class="fw-bold text-uppercase text-primary small mb-3">
                                    <i class="bi bi-file-earmark-check-fill me-1"></i>Rincian Biodata Pendaftar
                                </h6>
                                <div class="table-responsive mb-4">
                                    <table class="table table-bordered align-middle mb-0 summary-table">
                                        <tbody>
                                            <tr>
                                                <th>Tempat, Tanggal Lahir</th>
                                                <td><?php echo e($pendaftar['tempat_lahir']); ?>, <?php echo e(formatTanggalIndo((string) $pendaftar['tanggal_lahir'])); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Jenis Kelamin</th>
                                                <td><?php echo e($pendaftar['jenis_kelamin']); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Asal Sekolah</th>
                                                <td><?php echo e($pendaftar['asal_sekolah']); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Nomor HP / WhatsApp</th>
                                                <td class="font-monospace"><?php echo e($pendaftar['no_hp']); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Alamat Lengkap</th>
                                                <td><?php echo e($pendaftar['alamat']); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Waktu Pendaftaran</th>
                                                <td><?php echo e((string) $pendaftar['tanggal_daftar']); ?></td>
                                            </tr>
                                            <tr>
                                                <th>Status Pendaftaran</th>
                                                <td>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                                        <i class="bi bi-database-check me-1"></i>Data pendaftaran Anda telah berhasil tersimpan ke sistem database.
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Tombol Aksi -->
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-2 no-print">
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="index.php" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-semibold">
                                            <i class="bi bi-house-door-fill me-1"></i>Kembali ke Beranda
                                        </a>
                                        <a href="daftar.php" class="btn btn-outline-primary px-4 py-2 rounded-3 fw-semibold">
                                            <i class="bi bi-person-plus-fill me-1"></i>Daftar Siswa Lain
                                        </a>
                                    </div>
                                    <button type="button" id="btnCetakBukti" onclick="window.print()" class="btn btn-primary px-4 py-2 rounded-3 fw-semibold">
                                        <i class="bi bi-printer-fill me-1"></i>Cetak Bukti Pendaftaran
                                    </button>
                                </div>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-ppdb py-4 mt-auto no-print">
        <div class="container text-center">
            <small>&copy; <?php echo date('Y'); ?> SMK PGRI 2 Ponorogo &mdash; Aplikasi PPDB Online</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
