<?php 
session_start();
if(isset($_SESSION['portal'])){
    echo "<script>window.close();</script>";
}else{
   $_SESSION = [];

// Hapus cookie session (PHPSESSID)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hapus cookie non-sensitive (fullname)
setcookie('fullname', '', [
    'expires' => time() - 3600,
    'path' => '/',
    'domain' => 'dashboard.bumitama.co.id', // sesuaikan domain kamu
    'secure' => true,    // false kalau belum pakai HTTPS
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Hancurkan session sepenuhnya
session_destroy();

// Arahkan ke halaman login
header('Location: login');
exit;
}
?>