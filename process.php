<?php
// Cek method request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "Akses tidak valid.";
    exit;
}

// Tangkap & sanitasi data
$name = trim(htmlspecialchars($_POST['name'] ?? ''));
$message = trim(htmlspecialchars($_POST['message'] ?? ''));

// Validasi
$errors = [];

if (strlen($name) < 3) {
    $errors[] = "Nama harus minimal 3 karakter.";
}

if (strlen($message) < 10) {
    $errors[] = "Pesan harus minimal 10 karakter.";
}

// Jika tidak valid
if (!empty($errors)) {
    echo "<h3>Terjadi Kesalahan:</h3>";
    echo "<ul>";
    foreach ($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    echo "<a href='index.php'>Kembali ke Form</a>";
    exit;
}

// Jika valid
echo "<h2>Terima kasih $name</h2>";
echo "<p>Pesan Anda: $message</p>";
echo "<a href='index.php'>Kirim Pesan Lagi</a>";
