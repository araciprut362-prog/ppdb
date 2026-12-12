<?php
/**
 * Pemrosesan Backend Formulir PPDB
 * Validasi Server-Side + Cek Duplikasi NISN & INSERT via Prepared Statement (mysqli)
 * Aplikasi PPDB Online - SMK PGRI 2 Ponorogo
 */

declare(strict_types=1);

session_start();

// Hanya izinkan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: daftar.php');
    exit;
}

require_once __DIR__ . '/config/koneksi.php';

// Ambil dan bersihkan input dari formulir
$nama_lengkap  = trim((string) ($_POST['nama_lengkap'] ?? ''));
$nisn          = trim((string) ($_POST['nisn'] ?? ''));
$tempat_lahir  = trim((string) ($_POST['tempat_lahir'] ?? ''));
$tanggal_lahir = trim((string) ($_POST['tanggal_lahir'] ?? ''));
$jenis_kelamin = trim((string) ($_POST['jenis_kelamin'] ?? ''));
$alamat        = trim((string) ($_POST['alamat'] ?? ''));
$asal_sekolah  = trim((string) ($_POST['asal_sekolah'] ?? ''));
$no_hp         = trim((string) ($_POST['no_hp'] ?? ''));
$jurusan       = strtoupper(trim((string) ($_POST['jurusan'] ?? '')));

// Simpan input lama agar tidak hilang jika terjadi kesalahan validasi
$oldInput = [
    'nama_lengkap'  => $nama_lengkap,
    'nisn'          => $nisn,
    'tempat_lahir'  => $tempat_lahir,
    'tanggal_lahir' => $tanggal_lahir,
    'jenis_kelamin' => $jenis_kelamin,
    'alamat'        => $alamat,
    'asal_sekolah'  => $asal_sekolah,
    'no_hp'         => $no_hp,
    'jurusan'       => $jurusan,
];

$errors = [];

// =========================================================================
// VALIDASI SERVER-SIDE (PHP)
// =========================================================================

// 1. Nama Lengkap
if ($nama_lengkap === '') {
    $errors[] = 'Nama lengkap wajib diisi.';
} elseif (mb_strlen($nama_lengkap, 'UTF-8') < 3) {
    $errors[] = 'Nama lengkap minimal 3 karakter.';
} elseif (mb_strlen($nama_lengkap, 'UTF-8') > 100) {
    $errors[] = 'Nama lengkap maksimal 100 karakter.';
} elseif (preg_match('/[0-9]/', $nama_lengkap) === 1) {
    $errors[] = 'Nama lengkap tidak boleh mengandung angka.';
}

// 2. NISN (tepat 10 digit angka)
if ($nisn === '') {
    $errors[] = 'NISN wajib diisi.';
} elseif (preg_match('/^[0-9]{10}$/', $nisn) !== 1) {
    $errors[] = 'NISN harus terdiri dari tepat 10 digit angka (0-9).';
}

// 3. Tempat Lahir
if ($tempat_lahir === '') {
    $errors[] = 'Tempat lahir wajib diisi.';
} elseif (mb_strlen($tempat_lahir, 'UTF-8') > 50) {
    $errors[] = 'Tempat lahir maksimal 50 karakter.';
}

// 4. Tanggal Lahir
if ($tanggal_lahir === '') {
    $errors[] = 'Tanggal lahir wajib diisi.';
} else {
    $dt = DateTime::createFromFormat('Y-m-d', $tanggal_lahir);
    $isDateValid = $dt !== false && $dt->format('Y-m-d') === $tanggal_lahir;
    if (!$isDateValid) {
        $errors[] = 'Format tanggal lahir tidak valid.';
    } elseif ($tanggal_lahir > date('Y-m-d')) {
        $errors[] = 'Tanggal lahir tidak boleh melebihi tanggal hari ini.';
    }
}

// 5. Jenis Kelamin
if (!in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true)) {
    $errors[] = 'Jenis kelamin wajib dipilih (Laki-laki atau Perempuan).';
}

// 6. Alamat
if ($alamat === '') {
    $errors[] = 'Alamat lengkap wajib diisi.';
}

// 7. Asal Sekolah
if ($asal_sekolah === '') {
    $errors[] = 'Asal sekolah wajib diisi.';
} elseif (mb_strlen($asal_sekolah, 'UTF-8') > 100) {
    $errors[] = 'Asal sekolah maksimal 100 karakter.';
}

// 8. Nomor HP (hanya karakter angka 0-9, maksimal 15 digit)
if ($no_hp === '') {
    $errors[] = 'Nomor HP wajib diisi.';
} elseif (preg_match('/^[0-9]+$/', $no_hp) !== 1) {
    $errors[] = 'Nomor HP hanya boleh berisi karakter angka (0-9).';
} elseif (strlen($no_hp) > 15) {
    $errors[] = 'Nomor HP maksimal 15 digit angka.';
}

// 9. Pilihan Jurusan
if (!in_array($jurusan, ['RPL', 'TKJ'], true)) {
    $errors[] = 'Pilihan jurusan tidak valid. Pilih RPL atau TKJ.';
}

// Jika terdapat error validasi, kembalikan ke daftar.php
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $oldInput;
    header('Location: daftar.php');
    exit;
}

// =========================================================================
// CEK DUPLIKASI NISN & SIMPAN DATA MENGGUNAKAN PREPARED STATEMENT
// =========================================================================
try {
    // 1. Cek apakah NISN sudah terdaftar (Prepared Statement SELECT)
    $stmtCek = $conn->prepare('SELECT id FROM pendaftaran WHERE nisn = ? LIMIT 1');
    $stmtCek->bind_param('s', $nisn);
    $stmtCek->execute();
    $stmtCek->store_result();

    if ($stmtCek->num_rows > 0) {
        $stmtCek->close();
        $_SESSION['errors'] = ['Gagal! NISN sudah terdaftar dalam sistem.'];
        $_SESSION['old']    = $oldInput;
        header('Location: daftar.php');
        exit;
    }
    $stmtCek->close();

    // 2. Simpan data pendaftar baru (Prepared Statement INSERT INTO)
    $stmtInsert = $conn->prepare(
        'INSERT INTO pendaftaran (
            nama_lengkap,
            nisn,
            tempat_lahir,
            tanggal_lahir,
            jenis_kelamin,
            alamat,
            asal_sekolah,
            no_hp,
            jurusan
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $stmtInsert->bind_param(
        'sssssssss',
        $nama_lengkap,
        $nisn,
        $tempat_lahir,
        $tanggal_lahir,
        $jenis_kelamin,
        $alamat,
        $asal_sekolah,
        $no_hp,
        $jurusan
    );

    $stmtInsert->execute();
    $insertedId = (int) $stmtInsert->insert_id;
    $stmtInsert->close();

    // Simpan ID hasil pendaftaran ke session (pola Post/Redirect/Get)
    $_SESSION['pendaftaran_berhasil_id'] = $insertedId;

    header('Location: hasil.php');
    exit;
} catch (mysqli_sql_exception $e) {
    // Tangani kondisi race-condition duplikat UNIQUE KEY (MySQL error 1062)
    if ((int) $e->getCode() === 1062) {
        $_SESSION['errors'] = ['Gagal! NISN sudah terdaftar dalam sistem.'];
    } else {
        $_SESSION['errors'] = ['Terjadi kesalahan saat menyimpan data ke database. Silakan coba lagi.'];
    }
    $_SESSION['old'] = $oldInput;
    header('Location: daftar.php');
    exit;
}
