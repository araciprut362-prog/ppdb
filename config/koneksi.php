<?php
/**
 * Konfigurasi Koneksi Database MySQL (PHP Native - mysqli)
 * Aplikasi PPDB Online - SMK PGRI 2 Ponorogo
 */

declare(strict_types=1);

// Konfigurasi default XAMPP / Laragon
$dbHost = 'localhost';
$dbUser = 'root';
$dbPass = '';
$dbName = 'db_ppdb';
$dbPort = 3306;

// Aktifkan pelaporan error mysqli dalam bentuk Exception agar lebih aman dan rapi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    $pesanError = htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
    echo <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kesalahan Koneksi Database - PPDB SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5 text-center">
                        <div class="badge bg-danger-subtle text-danger px-3 py-2 rounded-pill mb-3">Database Error</div>
                        <h4 class="fw-bold mb-2">Koneksi ke Database Gagal</h4>
                        <p class="text-muted mb-3">
                            Pastikan layanan <strong>MySQL</strong> (XAMPP / Laragon) sudah aktif dan file
                            <code>database/db_ppdb.sql</code> telah diimpor ke database <code>db_ppdb</code>.
                        </p>
                        <div class="alert alert-light border text-start small text-secondary mb-4">
                            <strong>Detail Teknis:</strong> {$pesanError}
                        </div>
                        <a href="index.php" class="btn btn-primary px-4">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
HTML;
    exit;
}

/**
 * Helper sanitasi output HTML untuk mencegah XSS.
 */
if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
