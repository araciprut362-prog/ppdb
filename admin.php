<?php
/**
 * Halaman Dashboard Admin PPDB - Daftar Peserta Pendaftar
 * Fitur: Proteksi Session, Statistik Jurusan, Filter & Pencarian (Prepared Statement), Hapus Data
 * Aplikasi PPDB Online - SMK PGRI 2 Ponorogo
 */

declare(strict_types=1);

session_start();

// Pengecekan session di paling atas: jika belum login, redirect otomatis ke login.php
if (empty($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php?status=unauthorized');
    exit;
}

require_once __DIR__ . '/config/koneksi.php';

// Siapkan CSRF token untuk aksi hapus data
if (empty($_SESSION['admin_csrf_token'])) {
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = (string) $_SESSION['admin_csrf_token'];

// =========================================================================
// PROSES HAPUS DATA PENDAFTAR (POST + PREPARED STATEMENT)
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'hapus') {
    $postedToken = (string) ($_POST['csrf_token'] ?? '');
    $deleteId    = (int) ($_POST['id'] ?? 0);

    if (!hash_equals($csrfToken, $postedToken)) {
        $_SESSION['admin_flash'] = [
            'type'    => 'danger',
            'message' => 'Permintaan tidak valid (token keamanan tidak cocok).',
        ];
    } elseif ($deleteId <= 0) {
        $_SESSION['admin_flash'] = [
            'type'    => 'danger',
            'message' => 'ID peserta yang akan dihapus tidak valid.',
        ];
    } else {
        try {
            // Ambil nama untuk pesan konfirmasi sebelum dihapus
            $stmtInfo = $conn->prepare('SELECT nama_lengkap, nisn FROM pendaftaran WHERE id = ? LIMIT 1');
            $stmtInfo->bind_param('i', $deleteId);
            $stmtInfo->execute();
            $targetRow = $stmtInfo->get_result()->fetch_assoc() ?: null;
            $stmtInfo->close();

            if ($targetRow === null) {
                $_SESSION['admin_flash'] = [
                    'type'    => 'warning',
                    'message' => 'Data peserta tidak ditemukan atau sudah terhapus sebelumnya.',
                ];
            } else {
                $stmtDelete = $conn->prepare('DELETE FROM pendaftaran WHERE id = ? LIMIT 1');
                $stmtDelete->bind_param('i', $deleteId);
                $stmtDelete->execute();
                $affected = $stmtDelete->affected_rows;
                $stmtDelete->close();

                if ($affected > 0) {
                    $_SESSION['admin_flash'] = [
                        'type'    => 'success',
                        'message' => 'Data pendaftar "' . $targetRow['nama_lengkap'] . '" (NISN: ' . $targetRow['nisn'] . ') berhasil dihapus.',
                    ];
                } else {
                    $_SESSION['admin_flash'] = [
                        'type'    => 'warning',
                        'message' => 'Tidak ada data yang dihapus.',
                    ];
                }
            }
        } catch (mysqli_sql_exception $e) {
            $_SESSION['admin_flash'] = [
                'type'    => 'danger',
                'message' => 'Gagal menghapus data peserta dari database.',
            ];
        }
    }

    // Pertahankan filter/pencarian saat redirect (Post/Redirect/Get)
    $redirectParams = [];
    $retJurusan = strtoupper(trim((string) ($_POST['return_jurusan'] ?? '')));
    $retQuery   = trim((string) ($_POST['return_q'] ?? ''));
    if (in_array($retJurusan, ['RPL', 'TKJ'], true)) {
        $redirectParams['jurusan'] = $retJurusan;
    }
    if ($retQuery !== '') {
        $redirectParams['q'] = $retQuery;
    }

    $redirectUrl = 'admin.php' . (!empty($redirectParams) ? '?' . http_build_query($redirectParams) : '');
    header('Location: ' . $redirectUrl);
    exit;
}

// Ambil flash message (jika ada) lalu bersihkan
$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);

// =========================================================================
// RINGKASAN STATISTIK PENDAFTAR (TOTAL, RPL, TKJ)
// =========================================================================
$statTotal = 0;
$statRpl   = 0;
$statTkj   = 0;

$stmtStat = $conn->prepare(
    "SELECT
        COUNT(*) AS total_pendaftar,
        COALESCE(SUM(CASE WHEN jurusan = 'RPL' THEN 1 ELSE 0 END), 0) AS total_rpl,
        COALESCE(SUM(CASE WHEN jurusan = 'TKJ' THEN 1 ELSE 0 END), 0) AS total_tkj
     FROM pendaftaran"
);
$stmtStat->execute();
$statRow = $stmtStat->get_result()->fetch_assoc();
$stmtStat->close();

if ($statRow) {
    $statTotal = (int) $statRow['total_pendaftar'];
    $statRpl   = (int) $statRow['total_rpl'];
    $statTkj   = (int) $statRow['total_tkj'];
}

// =========================================================================
// FILTER JURUSAN & PENCARIAN (NAMA / NISN) MENGGUNAKAN PREPARED STATEMENT
// =========================================================================
$rawJurusan    = strtoupper(trim((string) ($_GET['jurusan'] ?? 'SEMUA')));
$filterJurusan = in_array($rawJurusan, ['RPL', 'TKJ'], true) ? $rawJurusan : 'SEMUA';
$searchKeyword = trim((string) ($_GET['q'] ?? ''));

$sql = 'SELECT id, nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, tanggal_daftar
        FROM pendaftaran';

$conditions = [];
$types      = '';
$params     = [];

if ($filterJurusan !== 'SEMUA') {
    $conditions[] = 'jurusan = ?';
    $types       .= 's';
    $params[]     = $filterJurusan;
}

if ($searchKeyword !== '') {
    $conditions[] = '(nama_lengkap LIKE ? OR nisn LIKE ?)';
    $types       .= 'ss';
    $likeParam    = '%' . $searchKeyword . '%';
    $params[]     = $likeParam;
    $params[]     = $likeParam;
}

if (!empty($conditions)) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' ORDER BY tanggal_daftar DESC, id DESC';

$stmtList = $conn->prepare($sql);
if (!empty($params)) {
    $stmtList->bind_param($types, ...$params);
}
$stmtList->execute();
$resultList = $stmtList->get_result();
$pendaftarList = [];
while ($row = $resultList->fetch_assoc()) {
    $pendaftarList[] = $row;
}
$stmtList->close();

/**
 * Format tanggal lahir YYYY-MM-DD menjadi format Indonesia (misal: 14 Mei 2010).
 */
function formatTanggalIndo(string $tanggal): string
{
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];
    $parts = explode('-', $tanggal);
    if (count($parts) !== 3) {
        return $tanggal;
    }
    $tahun = $parts[0];
    $bln   = (int) $parts[1];
    $hari  = (int) $parts[2];

    return $hari . ' ' . ($bulan[$bln] ?? $parts[1]) . ' ' . $tahun;
}

/**
 * Format timestamp tanggal_daftar menjadi lebih mudah dibaca.
 */
function formatWaktuDaftar(string $timestamp): string
{
    $dt = DateTime::createFromFormat('Y-m-d H:i:s', $timestamp);
    if ($dt === false) {
        return $timestamp;
    }
    return $dt->format('d/m/Y H:i');
}

$namaAdmin = (string) ($_SESSION['admin_nama'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin PPDB - SMK PGRI 2 Ponorogo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Navbar Admin -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-ppdb sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3" href="admin.php">
                <span class="brand-icon">
                    <i class="bi bi-shield-check"></i>
                </span>
                <div>
                    <div class="brand-title text-white">SMK PGRI 2 Ponorogo</div>
                    <div class="brand-subtitle">Dashboard Panitia PPDB</div>
                </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin" aria-controls="navbarAdmin" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarAdmin">
                <div class="ms-auto d-flex flex-column flex-lg-row align-items-lg-center gap-2 gap-lg-3 mt-3 mt-lg-0">
                    <span class="text-white-50 small d-flex align-items-center gap-2">
                        <i class="bi bi-person-circle text-warning fs-5"></i>
                        <span>Halo, <strong class="text-white"><?php echo e($namaAdmin); ?></strong></span>
                    </span>
                    <a href="index.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
                        <i class="bi bi-house-door me-1"></i>Lihat Beranda
                    </a>
                    <a href="logout.php" class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold text-dark">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header Ringkas -->
    <header class="page-header-banner">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-2 fw-semibold">
                        <i class="bi bi-speedometer2 me-1"></i>Panel Admin PPDB
                    </span>
                    <h1 class="h3 fw-bold mb-1">Data Calon Peserta Didik Baru</h1>
                    <p class="text-white-50 mb-0 small">
                        Pantau statistik peminat jurusan, cari pendaftar berdasarkan nama/NISN, dan kelola data pendaftaran secara real-time.
                    </p>
                </div>
                <div>
                    <a href="daftar.php" class="btn btn-outline-light btn-sm rounded-3 px-3 py-2 fw-semibold">
                        <i class="bi bi-person-plus-fill me-1"></i>Tambah Pendaftar Baru
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Dashboard Content -->
    <main class="flex-grow-1 pb-5">
        <div class="container">

            <!-- Kartu Statistik Ringkasan -->
            <div class="row g-3 g-md-4 mb-4" style="margin-top: -2.75rem;">
                <!-- Total Pendaftar -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold text-uppercase mb-1">Total Pendaftar</div>
                                <div class="display-6 fw-bold text-dark mb-0"><?php echo $statTotal; ?></div>
                                <small class="text-muted">Seluruh calon siswa terdaftar</small>
                            </div>
                            <div class="rounded-4 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px; background: #eff6ff; color: #0f2c59; font-size: 1.65rem;">
                                <i class="bi bi-people-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Peminat RPL -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-4 border-primary">
                        <div class="card-body p-4 d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-primary small fw-semibold text-uppercase mb-1">Peminat Jurusan RPL</div>
                                <div class="display-6 fw-bold text-primary mb-0"><?php echo $statRpl; ?></div>
                                <small class="text-muted">Rekayasa Perangkat Lunak</small>
                            </div>
                            <div class="major-icon major-icon-rpl">
                                <i class="bi bi-code-slash"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Peminat TKJ -->
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 border-start border-4 border-success">
                        <div class="card-body p-4 d-flex align-items-center justify-content-between">
                            <div>
                                <div class="small fw-semibold text-uppercase mb-1" style="color: #0d9488;">Peminat Jurusan TKJ</div>
                                <div class="display-6 fw-bold mb-0" style="color: #0d9488;"><?php echo $statTkj; ?></div>
                                <small class="text-muted">Teknik Komputer &amp; Jaringan</small>
                            </div>
                            <div class="major-icon major-icon-tkj">
                                <i class="bi bi-hdd-network-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flash Alert (Hasil Aksi Hapus) -->
            <?php if ($flash !== null): ?>
                <div class="alert alert-<?php echo e((string) $flash['type']); ?> alert-dismissible fade show rounded-3 shadow-sm mb-4 d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-info-circle-fill fs-5"></i>
                    <span><?php echo e((string) $flash['message']); ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Panel Filter, Pencarian & Tabel Peserta -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom p-4">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-4">
                            <h2 class="h5 fw-bold mb-1">Daftar Peserta Terdaftar</h2>
                            <p class="text-muted small mb-0">
                                Menampilkan <strong><?php echo count($pendaftarList); ?></strong> dari <strong><?php echo $statTotal; ?></strong> pendaftar (terbaru di atas).
                            </p>
                        </div>

                        <div class="col-lg-8">
                            <form action="admin.php" method="GET" class="row g-2 justify-content-lg-end">
                                <!-- Filter Jurusan -->
                                <div class="col-sm-4 col-md-3">
                                    <label for="filterJurusan" class="form-label small text-muted mb-1">Filter Jurusan</label>
                                    <select class="form-select form-select-sm" id="filterJurusan" name="jurusan">
                                        <option value="SEMUA" <?php echo $filterJurusan === 'SEMUA' ? 'selected' : ''; ?>>Semua Jurusan</option>
                                        <option value="RPL" <?php echo $filterJurusan === 'RPL' ? 'selected' : ''; ?>>RPL</option>
                                        <option value="TKJ" <?php echo $filterJurusan === 'TKJ' ? 'selected' : ''; ?>>TKJ</option>
                                    </select>
                                </div>

                                <!-- Pencarian Nama / NISN -->
                                <div class="col-sm-8 col-md-5">
                                    <label for="inputCari" class="form-label small text-muted mb-1">Cari Nama atau NISN</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-muted">
                                            <i class="bi bi-search"></i>
                                        </span>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="inputCari"
                                            name="q"
                                            placeholder="Ketik nama lengkap atau NISN..."
                                            value="<?php echo e($searchKeyword); ?>"
                                        >
                                    </div>
                                </div>

                                <!-- Tombol Submit & Reset -->
                                <div class="col-md-4 d-flex align-items-end gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm px-3 py-2 rounded-3 fw-semibold flex-grow-1">
                                        <i class="bi bi-funnel-fill me-1"></i>Terapkan
                                    </button>
                                    <?php if ($filterJurusan !== 'SEMUA' || $searchKeyword !== ''): ?>
                                        <a href="admin.php" class="btn btn-outline-secondary btn-sm px-3 py-2 rounded-3 fw-semibold" title="Reset Filter">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tabel Data Pendaftar -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-uppercase text-muted">
                                <th class="ps-4" style="width: 55px;">No</th>
                                <th>Nama Lengkap</th>
                                <th>NISN</th>
                                <th>TTL</th>
                                <th>Jenis Kelamin</th>
                                <th>Asal Sekolah</th>
                                <th>No. HP</th>
                                <th>Jurusan</th>
                                <th>Tanggal Daftar</th>
                                <th class="text-center pe-4" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pendaftarList)): ?>
                                <tr>
                                    <td colspan="10" class="text-center py-5">
                                        <div class="text-muted mb-2" style="font-size: 2.25rem;">
                                            <i class="bi bi-inbox"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">Data Pendaftar Tidak Ditemukan</h6>
                                        <p class="small text-muted mb-3">
                                            <?php if ($filterJurusan !== 'SEMUA' || $searchKeyword !== ''): ?>
                                                Tidak ada peserta yang cocok dengan filter jurusan atau kata kunci pencarian Anda.
                                            <?php else: ?>
                                                Belum ada calon peserta didik yang mendaftar ke sistem PPDB.
                                            <?php endif; ?>
                                        </p>
                                        <?php if ($filterJurusan !== 'SEMUA' || $searchKeyword !== ''): ?>
                                            <a href="admin.php" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                                Tampilkan Semua Data
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; ?>
                                <?php foreach ($pendaftarList as $row): ?>
                                    <?php
                                        $jurusanKode = (string) $row['jurusan'];
                                        $isRpl       = $jurusanKode === 'RPL';
                                    ?>
                                    <tr>
                                        <td class="ps-4 fw-semibold text-muted"><?php echo $no++; ?></td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?php echo e($row['nama_lengkap']); ?></div>
                                            <div class="small text-muted text-truncate" style="max-width: 220px;" title="<?php echo e($row['alamat']); ?>">
                                                <i class="bi bi-geo-alt me-1"></i><?php echo e($row['alamat']); ?>
                                            </div>
                                        </td>
                                        <td class="font-monospace fw-medium"><?php echo e($row['nisn']); ?></td>
                                        <td class="small text-nowrap">
                                            <?php echo e($row['tempat_lahir']); ?>,
                                            <br class="d-none d-xl-inline">
                                            <?php echo e(formatTanggalIndo((string) $row['tanggal_lahir'])); ?>
                                        </td>
                                        <td class="small text-nowrap">
                                            <?php if ($row['jenis_kelamin'] === 'Laki-laki'): ?>
                                                <span class="text-primary"><i class="bi bi-gender-male me-1"></i>Laki-laki</span>
                                            <?php else: ?>
                                                <span class="text-danger"><i class="bi bi-gender-female me-1"></i>Perempuan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="small"><?php echo e($row['asal_sekolah']); ?></td>
                                        <td class="font-monospace small text-nowrap"><?php echo e($row['no_hp']); ?></td>
                                        <td>
                                            <?php if ($isRpl): ?>
                                                <span class="badge bg-primary rounded-pill px-3 py-2">RPL</span>
                                            <?php else: ?>
                                                <span class="badge rounded-pill px-3 py-2 text-white" style="background-color: #0d9488;">TKJ</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="small text-muted text-nowrap">
                                            <?php echo e(formatWaktuDaftar((string) $row['tanggal_daftar'])); ?>
                                        </td>
                                        <td class="text-center pe-4">
                                            <button
                                                type="button"
                                                class="btn btn-outline-danger btn-sm rounded-3 btn-hapus-peserta"
                                                data-id="<?php echo (int) $row['id']; ?>"
                                                data-nama="<?php echo e($row['nama_lengkap']); ?>"
                                                data-nisn="<?php echo e($row['nisn']); ?>"
                                                title="Hapus Data Pendaftar"
                                            >
                                                <i class="bi bi-trash3-fill me-1"></i>Hapus
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <!-- Bootstrap Modal Konfirmasi Hapus Data -->
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                <div class="modal-header bg-danger text-white py-3 px-4">
                    <h5 class="modal-title fw-bold mb-0" id="modalHapusLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Data
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="admin.php" method="POST">
                    <div class="modal-body p-4">
                        <input type="hidden" name="action" value="hapus">
                        <input type="hidden" name="csrf_token" value="<?php echo e($csrfToken); ?>">
                        <input type="hidden" name="id" id="hapusIdInput" value="">
                        <input type="hidden" name="return_jurusan" value="<?php echo e($filterJurusan); ?>">
                        <input type="hidden" name="return_q" value="<?php echo e($searchKeyword); ?>">

                        <p class="mb-2">Apakah Anda yakin ingin menghapus data pendaftar berikut dari database?</p>
                        <div class="p-3 rounded-3 bg-light border mb-3">
                            <div class="fw-bold text-dark" id="hapusNamaText">-</div>
                            <div class="small text-muted">NISN: <span class="font-monospace fw-semibold text-dark" id="hapusNisnText">-</span></div>
                        </div>
                        <p class="small text-danger mb-0">
                            <i class="bi bi-info-circle-fill me-1"></i>Tindakan ini permanen dan data yang dihapus tidak dapat dikembalikan.
                        </p>
                    </div>
                    <div class="modal-footer bg-light px-4 py-3 d-flex justify-content-between">
                        <button type="button" class="btn btn-outline-secondary rounded-3 px-4 fw-semibold" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-danger rounded-3 px-4 fw-semibold">
                            <i class="bi bi-trash3-fill me-1"></i>Ya, Hapus Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-ppdb py-3 mt-auto">
        <div class="container text-center">
            <small>&copy; <?php echo date('Y'); ?> SMK PGRI 2 Ponorogo &mdash; Dashboard Admin PPDB</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl   = document.getElementById('modalHapus');
            const idInput   = document.getElementById('hapusIdInput');
            const namaText  = document.getElementById('hapusNamaText');
            const nisnText  = document.getElementById('hapusNisnText');
            const tombolHapus = document.querySelectorAll('.btn-hapus-peserta');

            if (modalEl && idInput && namaText && nisnText) {
                const modalHapus = new bootstrap.Modal(modalEl);

                tombolHapus.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        idInput.value        = btn.getAttribute('data-id') || '';
                        namaText.textContent = btn.getAttribute('data-nama') || '-';
                        nisnText.textContent = btn.getAttribute('data-nisn') || '-';
                        modalHapus.show();
                    });
                });
            }
        });
    </script>
</body>
</html>
