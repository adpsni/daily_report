<?php
error_reporting(E_ALL);
ini_set('display_errors', 'Off');
session_start();

// koneksi LDAP
$ldaphost = "192.168.7.8";
$ldapport = 389;
$ldapconn = ldap_connect($ldaphost, $ldapport) or die("Could not connect to $ldaphost");
ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
ldap_set_option($ldapconn, LDAP_OPT_REFERRALS, 0);

// Ambil input dengan trim
$fullname = isset($_POST['fullname']) ? trim($_POST['fullname']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// Validasi input sederhana
if (empty($fullname) || empty($password)) {
    $_SESSION['error_message'] = 'Username and password tidak boleh kosong.';
    header("Location: /daily_report/login");
    exit;
}

// Batasi panjang & karakter (contoh: huruf, angka, dot, underscore, at, dash)
if (strlen($fullname) > 100 || !preg_match('/^[A-Za-z0-9._@-]+$/', $fullname)) {
    $_SESSION['error_message'] = 'Format username tidak valid.';
    header("Location: /daily_report/login");
    exit;
}

// Tentukan username untuk LDAP atau admin
if (substr($fullname, 0, 9) === 'admin.reg' || substr($fullname, 0, 9) === 'admin.are') {
    $username = $fullname;
} else {
    // Jika email-style diperlukan, validasi email
    $username = $fullname . '@bumitama.com';
    if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error_message'] = 'Format email tidak valid.';
        header("Location: /daily_report/login");
        exit;
    }
}

// Simpan cookie fullname (optional) dengan flags aman — jangan simpan password
$safe_fullname = htmlspecialchars($fullname, ENT_QUOTES, 'UTF-8');
setcookie('fullname', $safe_fullname, [
    'expires' => time() + 3600,
    'path' => '/',
    'domain' => 'dashboard.bumitama.co.id',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (substr($fullname, 0, 9) === 'admin.reg' || substr($fullname, 0, 9) === 'admin.are') {
    include 'login_check.php'; // pastikan file ini aman (lihat catatan)
    exit;
}

// LDAP bind flow
if ($ldapconn) {
    // (Jika Anda membangun filter di tempat lain: gunakan ldap_escape)
    $ldapbind = @ldap_bind($ldapconn, $username, $password);
    if ($ldapbind) {
        // sukses: lakukan inisialisasi session aman
        session_regenerate_id(true);
        // Set session variable sesuai kebutuhan (contoh)
        $_SESSION['user'] = $safe_fullname;
        // Redirect ke dashboard
			include 'login_check.php';
        exit;
    } else {
        $_SESSION['error_message'] = 'Username and password salah.';
        header("Location: /daily_report/login");
        exit;
    }
} else {
    // Gagal koneksi LDAP — log server-side, jangan tampilkan detail
    error_log("LDAP connection failed to {$ldaphost}");
    $_SESSION['error_message'] = 'Gagal menyambungkan ke otentikasi. Hubungi admin.';
    header("Location: /daily_report/login");
    exit;
}
