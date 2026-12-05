<?php
// Siapkan tempat untuk koneksi database.
$conn = null;


// Baca pengaturan database dari file .env.
$envFile = __DIR__ . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $envLine) {
        $envLine = trim($envLine);
        if ($envLine === '' || strpos($envLine, '#') === 0 || strpos($envLine, '=') === false) {
            continue;
        }

        list($key, $value) = explode('=', $envLine, 2);
        $key = trim($key);
        $value = trim($value);
        if ($key === '') {
            continue;
        }

        if (strlen($value) >= 2 && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
            $value = substr($value, 1, -1);
        }

        // Gunakan pengaturan server jika nilainya sudah tersedia.
        if (getenv($key) === false) {
            putenv($key . '=' . $value);
            $_ENV[$key] = $value;
        }
    }
}

// Ambil data yang diperlukan untuk masuk ke database.
$dbHost = getenv('DB_HOST');
$dbName = getenv('DB_NAME');
$dbUser = getenv('DB_USER');
$dbPassword = getenv('DB_PASSWORD');

// Sambungkan aplikasi jika semua data database sudah lengkap.
if ($dbHost !== false && $dbName !== false && $dbUser !== false && $dbPassword !== false) {
    try {
        $conn = new PDO(
            'mysql:host=' . $dbHost . ';dbname=' . $dbName . ';charset=utf8mb4',
            $dbUser,
            $dbPassword,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    } catch (PDOException $exception) {
        // Catat masalah di log server tanpa menampilkan detailnya ke pengunjung.
        error_log('Database connection failed. Check server configuration.');
    }
}

// Mulai sesi agar data sementara pengunjung bisa dipakai.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Buat kode rahasia untuk melindungi formulir dari kiriman palsu.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Amankan teks sebelum ditampilkan di halaman.
function cm_h($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
