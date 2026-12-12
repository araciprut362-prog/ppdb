<?php
/**
 * Halaman Login Admin / Panitia PPDB
 * Autentikasi menggunakan Session, Prepared Statement, dan password_verify()
 * Aplikasi PPDB Online - SMK PGRI 2 Ponorogo
 */

declare(strict_types=1);

session_start();

// Jika admin sudah login, langsung arahkan ke dashboard admin
if (!empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin.php');
    exit;
}

require_once __DIR__ . '/config/koneksi.php';

$errorMessage = '';
$infoMessage  = '';
$infoType     = 'info';
$usernameVal  = '';

// Pesan status dari redirect (logout / belum login)
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'logout') {
        $infoMessage = 'Anda telah berhasil keluar dari sesi admin.';
        $infoType    = 'success';
    } elseif ($_GET['status'] === 'unauthorized') {
        $infoMessage = 'Silakan login terlebih dahulu untuk mengakses Dashboard Admin.';
        $infoType    = 'warning';
    }
}

// Proses autentikasi saat form dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameVal = trim((string) ($_POST['username'] ?? ''));
    $password    = (string) ($_POST['password'] ?? '');

    if ($usernameVal === '' || $password === '') {
        $errorMessage = 'Username dan password wajib diisi.';
    } else {
        try {
            $stmt = $conn->prepare(
                'SELECT id, username, password, nama_admin FROM admin WHERE username = ? LIMIT 1'
            );
            $stmt->bind_param('s', $usernameVal);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin  = $result->fetch_assoc() ?: null;
            $stmt->close();

            if ($admin !== null && password_verify($password, (string) $admin['password'])) {
                // Regenerasi session ID untuk keamanan (mencegah session fixation)
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id']        = (int) $admin['id'];
                $_SESSION['admin_username']  = (string) $admin['username'];
                $_SESSION['admin_nama']      = (string) $admin['nama_admin'];

                header('Location: admin.php');
                exit;
            }

            $errorMessage = 'Username atau password salah. Silakan periksa kembali.';
        } catch (mysqli_sql_exception $e) {
            $errorMessage = 'Terjadi kesalahan sistem saat memverifikasi akun. Pastikan tabel admin sudah tersedia di database.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin PPDB - SMK PGRI 2 Ponorogo</title>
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
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Login Card -->
    <main class="flex-grow-1 d-flex align-items-center py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-7 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="p-4 text-white text-center" style="background: linear-gradient(135deg, #091d3d 0%, #0f2c59 100%);">
                            <span class="brand-icon mx-auto mb-2" style="width: 54px; height: 54px; font-size: 1.5rem;">
                                <i class="bi bi-shield-lock-fill"></i>
                            </span>
                            <h1 class="h4 fw-bold mb-1">Login Panitia / Admin PPDB</h1>
                            <p class="small text-white-50 mb-0">SMK PGRI 2 Ponorogo</p>
                        </div>

                        <div class="card-body p-4 p-md-5">
                            <?php if ($infoMessage !== ''): ?>
                                <div class="alert alert-<?php echo e($infoType); ?> alert-dismissible fade show rounded-3 small d-flex align-items-center gap-2" role="alert">
                                    <i class="bi bi-info-circle-fill fs-6"></i>
                                    <span><?php echo e($infoMessage); ?></span>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($errorMessage !== ''): ?>
                                <div class="alert alert-danger alert-dismissible fade show rounded-3 small d-flex align-items-center gap-2" role="alert">
                                    <i class="bi bi-exclamation-triangle-fill fs-6"></i>
                                    <span><?php echo e($errorMessage); ?></span>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form action="login.php" method="POST" autocomplete="off">
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted">
                                            <i class="bi bi-person-fill"></i>
                                        </span>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="username"
                                            name="username"
                                            placeholder="Masukkan username admin"
                                            value="<?php echo e($usernameVal); ?>"
                                            required
                                            autofocus
                                        >
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light text-muted">
                                            <i class="bi bi-key-fill"></i>
                                        </span>
                                        <input
                                            type="password"
                                            class="form-control"
                                            id="password"
                                            name="password"
                                            placeholder="Masukkan password"
                                            required
                                        >
                                        <button
                                            type="button"
                                            class="btn btn-outline-secondary"
                                            id="btnTogglePassword"
                                            aria-label="Tampilkan atau sembunyikan password"
                                        >
                                            <i class="bi bi-eye" id="iconTogglePassword"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk ke Dashboard
                                </button>
                            </form>

                            <div class="text-center mt-4 pt-3 border-top">
                                <a href="index.php" class="text-decoration-none small text-muted">
                                    <i class="bi bi-house-door me-1"></i>Kembali ke Halaman Utama PPDB
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-ppdb py-3 mt-auto">
        <div class="container text-center">
            <small>&copy; <?php echo date('Y'); ?> SMK PGRI 2 Ponorogo &mdash; Portal Admin PPDB</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const btnToggle = document.getElementById('btnTogglePassword');
            const inputPass = document.getElementById('password');
            const iconToggle = document.getElementById('iconTogglePassword');

            if (btnToggle && inputPass && iconToggle) {
                btnToggle.addEventListener('click', function () {
                    const isHidden = inputPass.type === 'password';
                    inputPass.type = isHidden ? 'text' : 'password';
                    iconToggle.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }
        })();
    </script>
</body>
</html>
