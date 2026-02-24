<?php
session_start();
$_SESSION = array(); // Mengosongkan variabel

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy(); // Menghancurkan sesi di server
header("Location: login.php?pesan=logout_berhasil"); // Kembali ke login.php (masih di folder auth)
exit();
?>