<?php
require_once __DIR__ . '/koneksi.php';
include __DIR__ . '/include/meta.php';

$contactStatus = '';
$contactStatusType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_contact'])) {
    $name = trim((string) ($_POST['first_name'] ?? ''));
    $company = trim((string) ($_POST['last_name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $message = trim((string) ($_POST['comments'] ?? ''));
    $token = (string) ($_POST['csrf_token'] ?? '');

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $contactStatus = 'Sesi formulir berakhir. Muat ulang halaman dan coba kembali.';
        $contactStatusType = 'error';
    } elseif ($name === '' || $phone === '' || $message === '') {
        $contactStatus = 'Nama, nomor WhatsApp, dan kebutuhan wajib diisi.';
        $contactStatusType = 'error';
    } elseif (mb_strlen($name) > 150 || mb_strlen($company) > 150 || mb_strlen($phone) > 40 || mb_strlen($message) > 10000) {
        $contactStatus = 'Sebagian isian terlalu panjang.';
        $contactStatusType = 'error';
    } elseif ($email !== '' && (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254)) {
        $contactStatus = 'Format email tidak valid.';
        $contactStatusType = 'error';
    } elseif ($conn === null) {
        $contactStatus = 'Pesan belum dapat disimpan. Silakan coba kembali nanti.';
        $contactStatusType = 'error';
    } else {
        try {
            $sql = 'INSERT INTO kontak (name, company, email, phone, message) VALUES (:name, :company, :email, :phone, :message)';
            $result = $conn->prepare($sql);
            $result->execute([
                ':name' => $name,
                ':company' => $company !== '' ? $company : null,
                ':email' => $email !== '' ? $email : null,
                ':phone' => $phone,
                ':message' => $message,
            ]);

            $contactStatus = 'Pesan berhasil dikirim. Terima kasih telah menghubungi kami.';
            $contactStatusType = 'success';
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        } catch (PDOException $exception) {
            error_log('Contact message could not be saved.');
            $contactStatus = 'Pesan belum dapat disimpan. Silakan coba kembali nanti.';
            $contactStatusType = 'error';
        }
    }
}
?>

<body class="building_version" data-spy="scroll" data-target=".header">
   <div id="preloader"><img class="preloader" src="images/loaders/loader-building2.gif" alt=""></div>
   <?php include __DIR__ . '/include/nav.php'; ?>
   <br><br><br>
   <?php include __DIR__ . '/include/kontak.php'; ?>
   <?php include __DIR__ . '/include/footer.php'; ?>
</body>
</html>
