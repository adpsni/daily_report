<?php
// login_check.php (diperbaiki)
// Pastikan file ini dijalankan di environment yang aman.
// Perubahan utama:
// - Menggunakan prepared statements untuk semua query
// - Tidak menyimpan password di cookie/session/DB
// - Perbaikan logika fetch / pemrosesan hasil
// - Perbaikan deteksi IP/hostname
// - session_regenerate_id() setelah login sukses
// - Set cookie non-sensitive dengan flags aman
// - Basic rate limiting (berdasarkan session) untuk mencegah brute force

// ===== konfigurasi koneksi DB =====
$conn = mysqli_connect("localhost", "root", "", "doc_dashboard");
if (mysqli_connect_errno()) {
    // Jangan echo detail error ke user; log server-side
    error_log('DB connect error: ' . mysqli_connect_error());
    // Anda dapat menampilkan halaman friendly atau redirect
    die('Internal server error. Silakan coba lagi nanti.');
}

date_default_timezone_set('Asia/Jakarta');

// ===== helper functions =====
function isMobileDevice()
{
    return preg_match('/(android|mobile|phone|tablet)/i', $_SERVER['HTTP_USER_AGENT'] ?? '');
}

function getClientIp()
{
    // Periksa header proxy (ingat: header bisa dipalsukan; gunakan hanya jika trusted proxy)
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // X_FORWARDED_FOR bisa berisi list IP, ambil yang pertama
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($parts[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

if (!function_exists('logUserLoginToPortal')) {
    function logUserLoginToPortal($username) {
        $isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1']);
        $portalUrl = $isLocal 
            ? "http://localhost/portal/api/log_external.php" 
            : "https://dashboard.bumitama.co.id/portal/api/log_external.php";
        
        $apiKey = "bumitama_portal_secret_key";
        
        $payload = json_encode([
            'username' => $username,
            'function_name' => 'daily_report'
        ]);
        
        $ch = curl_init($portalUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5); // 5 seconds timeout to avoid blocking
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'X-API-KEY: ' . $apiKey,
            'User-Agent: ' . ($_SERVER['HTTP_USER_AGENT'] ?? '')
        ]);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        return json_decode($response, true);
    }
}

// ===== mulai session & basic brute-force protection =====
session_start();

// simple rate limiter per session (in-memory)
// Untuk production, gunakan limit per IP/akun di DB/cache (Redis)
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['first_attempt_time'] = time();
}

// reset counter setiap 15 menit
if (time() - ($_SESSION['first_attempt_time'] ?? 0) > 900) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['first_attempt_time'] = time();
}

// block jika terlalu banyak percobaan
if ($_SESSION['login_attempts'] >= 10) {
    // lock selama 15 menit sejak percobaan pertama
    $_SESSION['error_message'] = 'Terlalu banyak percobaan login. Coba lagi nanti.';
    header('Location: login');
    exit;
}

// ===== proses login =====
if (isset($_POST['login'])) {
    $fullname = trim($_POST['fullname'] ?? '');
    $password = $_POST['password'] ?? ''; // jangan trim password (bisa mengubahnya)
    $resolution = $_POST['resolution'] ?? '';

    if ($fullname === '' || $password === '') {
        $_SESSION['error_message'] = 'Username dan password tidak boleh kosong.';
        header('Location: login');
        exit;
    }

    // basic validation untuk fullname supaya tidak terlalu panjang & hanya karakter yang diizinkan
    if (strlen($fullname) > 100 || !preg_match('/^[A-Za-z0-9._@-]+$/', $fullname)) {
        $_SESSION['error_message'] = 'Format username tidak valid.';
        header('Location: login');
        exit;
    }

    // Ambil user dari DB (prepared statement)
    $sql = "SELECT fullname, pengguna, user, `status`, level_user, level_akses, pass
            FROM db_user
            WHERE fullname = ?
              AND (status_aktif = 'Aktif' OR status_aktif = '')
            LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("DB prepare failed: " . $conn->error);
        $_SESSION['error_message'] = 'Internal error.';
        header('Location: login');
        exit;
    }
    $stmt->bind_param('s', $fullname);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        // increment attempts
        $_SESSION['login_attempts'] += 1;
        $_SESSION['error_message'] = 'Username tidak terdaftar untuk aplikasi ini.';
        header('Location: login');
        exit;
    }

    // if (!empty($user['password_hash'])) {
    //     if (!password_verify($password, $user['password_hash'])) {
    //         $_SESSION['login_attempts'] += 1;
    //         $_SESSION['error_message'] = 'Password salah.';
    //         header('Location: login');
    //         exit;
    //     }
    // } else {
    // }

    // cek akses mobile jika perlu
    $view_dengan = isMobileDevice() ? 'Mobile' : 'Desktop';
    if (($user['level_akses'] ?? '') === 'Admin_Upload' && $view_dengan === 'Mobile') {
        $_SESSION['error_message'] = 'Anda tidak diberi akses login dengan handphone';
        header('Location: login');
        exit;
    }

    // sukses -> reset attempts, setup session aman
    $_SESSION['login_attempts'] = 0;
    $_SESSION['first_attempt_time'] = time();

    // regenerate id untuk menghindari session fixation
    session_regenerate_id(true);

    // isi session (jangan simpan password)
    $_SESSION['loggedin'] = true;
    $_SESSION['daily_report'] = true;
    $_SESSION['username'] = $user['fullname'];
    $_SESSION['user_name'] = $user['user'];
    $_SESSION['pengguna'] = $user['pengguna'];
    $_SESSION['user_akses'] = $user['status'];
    $_SESSION['fullname'] = $user['fullname'];

    // Jika fullname NULL atau kosong, gunakan username sebagai fallback
    if (empty($_SESSION['fullname'])) {
        $_SESSION['fullname'] = $_SESSION['username'];
    }

    $_SESSION['last_login'] = date('Y-m-d H:i:s');
    $_SESSION['view_by'] = $view_dengan;
    $_SESSION['view_ip'] = getClientIp();
    $_SESSION['resolusi'] = $resolution;
    $_SESSION['kode_id'] = session_id();
    $_SESSION['level_user'] = $user['level_user'];

    // set cookie non-sensitive (fullname) dengan flag aman
    setcookie('fullname', $user['fullname'], [
        'expires' => time() + 3600,
        'path' => '/',
        'domain' => 'dashboard.bumitama.co.id', // sesuaikan domain
        'secure' => true,   // pastikan menggunakan HTTPS di production
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    // ===== UPDATE last_login & info lain (prepared statement) =====
    $updateSql = "UPDATE db_user
                  SET last_login = ?, view_by = ?, view_ip = ?, resolusi = ?, kode_id = ?, status_aktif = 'Aktif'
                  WHERE fullname = ?";
    $uStmt = $conn->prepare($updateSql);
    if ($uStmt) {
        $kode_id = session_id();
        $last_login = $_SESSION['last_login'];
        $view_ip = $_SESSION['view_ip'];
        $uStmt->bind_param('ssssss', $last_login, $view_dengan, $view_ip, $resolution, $kode_id, $fullname);
        $uStmt->execute();
        $uStmt->close();
    } else {
        error_log("DB update prepare failed: " . $conn->error);
        // jangan hentikan user hanya karena gagal update; log dan lanjutkan
    }

    // ===== INSERT monitoring login (prepared statement) =====
    $insSql = "INSERT INTO db_user_login_monitoring (fullname, view_by, view_ip, view_comp, kode_id, date_login, level_user)
               VALUES (?, ?, ?, ?, ?, ?, ?)";
    $iStmt = $conn->prepare($insSql);
    if ($iStmt) {
        $hostname = gethostbyaddr($_SERVER['REMOTE_ADDR']);
        $date_login = $_SESSION['last_login'];
        $level = $user['level_user'];
        $kode_id = session_id();
        $iStmt->bind_param('sssssss', $fullname, $view_dengan, $view_ip, $hostname, $kode_id, $date_login, $level);
        $iStmt->execute();
        $iStmt->close();
    } else {
        error_log("DB insert prepare failed: " . $conn->error);
    }

    // ===== INTEGRASI PORTAL EXTERNAL LOGGING API =====
    logUserLoginToPortal($fullname);

    // redirect ke dashboard setelah sukses
    header('Location: data/main-dashboard');
    exit;
} // end isset login

// Jika bukan POST login, arahkan ke halaman login
header('Location: login');
exit;
