<?php
require_once __DIR__ . '/koneksi.php';
header('Content-Type: application/json; charset=utf-8');

function testimonial_response($success, $message, $statusCode)
{
    http_response_code($statusCode);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    testimonial_response(false, 'Permintaan tidak valid.', 405);
}

$token = (string) ($_POST['csrf_token'] ?? '');
if (!hash_equals($_SESSION['csrf_token'], $token)) {
    testimonial_response(false, 'Sesi formulir berakhir. Muat ulang halaman dan coba kembali.', 403);
}

$name = trim((string) ($_POST['name'] ?? ''));
$company = trim((string) ($_POST['company'] ?? ''));
$role = trim((string) ($_POST['role'] ?? ''));
$rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
$title = trim((string) ($_POST['title'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

if ($name === '' || $title === '' || $message === '' || $rating === false || $rating < 1 || $rating > 5) {
    testimonial_response(false, 'Periksa kembali isian wajib dan rating.', 422);
}

if (
    mb_strlen($name) > 150
    || mb_strlen($company) > 150
    || mb_strlen($role) > 150
    || mb_strlen($title) > 200
    || mb_strlen($message) > 10000
) {
    testimonial_response(false, 'Sebagian isian terlalu panjang.', 422);
}

if ($conn === null) {
    testimonial_response(false, 'Testimoni belum dapat dikirim. Silakan coba kembali nanti.', 503);
}

try {
    $statement = $conn->prepare(
        'INSERT INTO testimoni (name, company, role, rating, title, message, is_approved)
         VALUES (:name, :company, :role, :rating, :title, :message, 1)'
    );
    $statement->execute([
        ':name' => $name,
        ':company' => $company !== '' ? $company : null,
        ':role' => $role !== '' ? $role : null,
        ':rating' => $rating,
        ':title' => $title,
        ':message' => $message,
    ]);

    testimonial_response(true, 'Terima kasih. Testimoni Anda berhasil dikirim dan langsung ditampilkan.', 200);
} catch (PDOException $exception) {
    error_log('Testimonial could not be saved.');
    testimonial_response(false, 'Testimoni belum dapat disimpan. Silakan coba kembali nanti.', 500);
}
