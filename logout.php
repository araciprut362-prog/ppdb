<?php
/**
 * Proses Logout Admin
 * Menghapus seluruh data session admin dan mengarahkan kembali ke halaman login.
 * Aplikasi PPDB Online - SMK PGRI 2 Ponorogo
 */

declare(strict_types=1);

session_start();

// Kosongkan variabel session
$_SESSION = [];

// Hapus cookie session di browser jika digunakan
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        (bool) $params['secure'],
        (bool) $params['httponly']
    );
}

// Hancurkan session di server
session_destroy();

header('Location: login.php?status=logout');
exit;
