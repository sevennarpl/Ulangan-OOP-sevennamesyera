
<?php
$koneksi = require __DIR__ . '/koneksi.php';

$username = 'sevennauser';
$password = 'sevennauser';

$stmt = $koneksi->prepare(
    "SELECT iduser, username, password
     FROM user
     WHERE username = ?"
);

$stmt->bind_param("s", $username);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo "USERNAME TIDAK DITEMUKAN";
} else {
    echo "USERNAME DITEMUKAN<br>";

    if (password_verify($password, $user['password'])) {
        echo "PASSWORD BENAR";
    } else {
        echo "PASSWORD TIDAK COCOK";
    }
}
