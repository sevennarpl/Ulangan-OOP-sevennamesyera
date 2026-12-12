
<?php
$koneksi = require __DIR__ . '/koneksi.php';

$username = 'admin';
$passwordBaru = password_hash('admin123', PASSWORD_DEFAULT);

$stmt = $koneksi->prepare(
    "UPDATE user SET password = ? WHERE username = ?"
);

$stmt->bind_param("ss", $passwordBaru, $username);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo "Password admin berhasil diperbaiki!";
} else {
    echo "Password tidak berubah atau username admin tidak ditemukan.";
}

$stmt->close();
$koneksi->close();
?>
