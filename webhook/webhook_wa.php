<?php
date_default_timezone_set('Asia/Jakarta');
header('Content-Type: application/json; charset=utf-8');

require_once 'db.php';
$time_sekarang = time();
// Ambil dan decode JSON dari Fonnte
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Ambil data dari JSON
$sender = $data['sender'] ?? '';
$message_request = trim($data['message'] ?? '');
$cleanSpasiMessage = strtolower(str_replace(' ', '', $message_request));
$allowedMessages = [
  'hallobga',
  'halobga',
  'hellobga',
  'helobga'
];
if (in_array($cleanSpasiMessage, $allowedMessages)) {
  $message = "hallo bga";
} else {
  $message = $message_request;
}

// FONTE SEND MESSAGE
function sendFonnte($target, $data)
{
  $curl = curl_init();
  curl_setopt_array($curl, array(
    CURLOPT_URL => "https://api.fonnte.com/send",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => array(
      'target' => $target,
      'message' => $data['message'],
    ),
    CURLOPT_HTTPHEADER => [
      "Authorization: CyxggFjTyvUWTxieQ7Jh"
    ],
  ));
  $response = curl_exec($curl);
  curl_close($curl);
  return $response;
}

// VALIDASI LOGIN
function isLoggedIn($sender, $conn_notification_apps, $timeout_minutes = 30)
{
  $status = 'active'; // pastikan ini sesuai dengan yang Anda set saat login
  $stmt = $conn_notification_apps->prepare("
        SELECT login_time 
        FROM wa_sessions 
        WHERE sender = ? AND status_session = ?
        ORDER BY login_time DESC
        LIMIT 1
    ");
  $stmt->bind_param("ss", $sender, $status);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($row = $result->fetch_assoc()) {
    $login_time = strtotime($row['login_time']);
    if (time() - $login_time < ($timeout_minutes * 60)) {
      $now = date('Y-m-d H:i:s');
      $update = $conn_notification_apps->prepare("
                UPDATE wa_sessions 
                SET login_time = ? 
                WHERE sender = ? AND status_session = ?
            ");
      $update->bind_param("sss", $now, $sender, $status);
      $update->execute();

      return true;
    } else {
      // update menjadi expired
      $update = $conn_notification_apps->prepare("
                UPDATE wa_sessions 
                SET status_session = 'expired' 
                WHERE sender = ? AND status_session = ?
            ");
      $update->bind_param("ss", $sender, $status);
      $update->execute();
    }
  }

  return false;
}

// SET LOGIN
function setLogin($sender, $username, $conn_notification_apps)
{
  date_default_timezone_set('Asia/Jakarta');
  $status = 'active';

  $startOfDay = date('Y-m-d 00:00:00');
  $endOfDay   = date('Y-m-d 23:59:59');

  $check = $conn_notification_apps->prepare("
        SELECT id FROM wa_sessions 
        WHERE sender = ? 
          AND login_time BETWEEN ? AND ? 
        LIMIT 1
    ");
  $check->bind_param("sss", $sender, $startOfDay, $endOfDay);
  $check->execute();
  $result = $check->get_result();

  if ($row = $result->fetch_assoc()) {
    // Sudah login hari ini → lakukan update
    $menu_choice = '';
    $update = $conn_notification_apps->prepare("
            UPDATE wa_sessions 
            SET login_time = NOW(), status_session = ? ,menu_choice= ?
            WHERE id = ?
        ");
    $update->bind_param("ssi", $status, $menu_choice, $row['id']);
    $update->execute();
  } else {
    // Belum login hari ini → lakukan insert
    $insert = $conn_notification_apps->prepare("
            INSERT INTO wa_sessions (sender, username, login_time, status_session) 
            VALUES (?, ?, NOW(), ?)
        ");
    $insert->bind_param("sss", $sender, $username, $status);
    $insert->execute();
  }
}


// Logika
if (strtolower($message) === "hallo bga") {
  $reply = [
    "message" => "Selamat datang di *SMART BGA*\n\nSilakan masukkan *username dan password* Anda dengan format:\n\n_username/password_\n\nContoh: `muhammad.nursani/123456`"
  ];

  // === LOGIN ===
} elseif (strpos($message, '/') !== false && !isLoggedIn($sender, $conn_notification_apps)) {
  $credentials = explode('/', $message);

  if (count($credentials) === 2) {
    $username = trim($credentials[0]) . '@bumitama.com';
    $password = trim($credentials[1]);
    $fullname = ucwords(str_replace('.', ' ', trim($credentials[0])));

    // LDAP login
    $ldaphost = "192.168.7.8";
    $ldapport = 389;
    $ldapconn = ldap_connect($ldaphost, $ldapport);
    ldap_set_option($ldapconn, LDAP_OPT_PROTOCOL_VERSION, 3);
    ldap_set_option($ldapconn, LDAP_OPT_REFERRALS, 0);

    if ($ldapconn && @ldap_bind($ldapconn, $username, $password)) {
      setLogin($sender, $username, $conn_notification_apps);
      $menu = menu('login_success');
      $reply = [
        "message" => "✅ Login berhasil sebagai *$fullname*\n\nMenu SMART BGA:\n" . $menu
      ];
      // $reply = [
      //   "message" => "✅ Login berhasil sebagai *$fullname*\n\nMenu SMART BGA:\n 1. Laporan produksi\n 2. Kanban TBS\n 3. Progress PR-PRO \n 4. Progress.. \n 9. Buka Aplikasi Bumitama\n 0. Logout\n\nKetik angka sesuai pilihan."
      // ];
    } else {
      $reply = [
        "message" => "❗ Username atau password salah. Silakan coba lagi dengan format: username/password"
      ];
    }
  } else {
    $reply = [
      "message" => "❗ Format salah. Gunakan: username/password"
    ];
  }
} elseif (strtolower($message) === "menu") {
  if (isLoggedIn($sender, $conn_notification_apps)) {
    $reset = reset_menu($sender, 'menu');
    $menu = menu('menu');
    $reply = [
      "message" => $menu
    ];
  } else {
    $reply = [
      "message" => "❗ Kamu belum login atau sesi habis. Ketik *Hallo BGA* untuk login."
    ];
  }
} elseif ($message === "1" || $message === "2" || $message === "3" || $message === "4" || $message === "9") {
  if (isLoggedIn($sender, $conn_notification_apps)) {
    $status = 'active';
    $cek_menu = cek_menu($sender);
    if (strpos($cek_menu, '.') !== false) {
      $parts = explode('.', $cek_menu);
      $cek_menu = $parts[0];
      $menu = $parts[1];
    }

    if ($cek_menu === '2') {
      $date = date('dmY', $time_sekarang);
      $menu_choice = $cek_menu . '.' . $message;
      $stmt = $conn_notification_apps->prepare("UPDATE wa_sessions SET menu_choice = ? WHERE sender = ? AND status_session = ?");
      $stmt->bind_param("sss", $menu_choice, $sender, $status);
      $stmt->execute();
      if ($menu_choice == '2.1') {
        $reply = [
          "message" => "Ketik lokasi dan tanggal dengan format (unit#ddmmyyyy) contoh: _*LMDM#{$date}*_."
        ];
      } else {
        $reply = [
          "message" => "Ketik lokasi dan tanggal dengan format (unit#ddmmyyyy) contoh: _*BBRE#{$date}*_."
        ];
      }
    } else {
      $date = date('dmY', $time_sekarang);
      $stmt = $conn_notification_apps->prepare("UPDATE wa_sessions SET menu_choice = ? WHERE sender = ? AND status_session = ?");
      $stmt->bind_param("sss", $message, $sender, $status);
      $stmt->execute();
      if ($message === "1") {
        $reply = [
          "message" => "Ketik lokasi dan tanggal dengan format (unit#ddmmyyyy) contoh: _*BGA#{$date}*_.\n\nKetik *Menu* untuk kembali ke menu laporan."
        ];
      } elseif ($message === "2") {
        $menu2 = menu('menu2');
        $reply = [
          "message" => $menu2
        ];
      } elseif ($message === "9") {
        $reply = [
          "message" => "Berikut adalah link akses ke aplikasi Bumitama:\n👉 https://dashboard.bumitama.co.id/ \n\n*99. Back*."
        ];
      } else {
        $reply = [
          "message" => "❗ Maaf data saat ini belum tersedia.\n_Sedang proses Development_\n\nKetik *Menu* untuk kembali ke menu laporan."
        ];
      }
    }
  } else {
    $reply = [
      "message" => "❗ Kamu belum login atau sesi habis. Ketik *Hallo BGA* untuk login."
    ];
  }
} elseif ($message === "99") {
  if (isLoggedIn($sender, $conn_notification_apps)) {
    $cek_menu = cek_menu($sender);
    if ($cek_menu === '1' || $cek_menu === '2' || $cek_menu === '9') {
      $reset = reset_menu($sender, $cek_menu);
      $menu = menu('menu');
      $reply = [
        "message" => $menu
      ];
    } elseif ($cek_menu === '2.1' || $cek_menu === '2.2') {
      $reset = reset_menu($sender, $cek_menu);
      $menu = menu('menu2');
      $reply = [
        "message" => $menu
      ];
    }
  } else {
    $reply = [
      "message" => "❗ Kamu belum login atau sesi habis. Ketik *Hallo BGA* untuk login."
    ];
  }
} elseif (preg_match('/^[A-Za-z0-9]+#\d{8}$/i', $message)) {
  list($lokasi, $tgl) = explode('#', $message);
  $tanggal = substr($tgl, 0, 2) . '-' . substr($tgl, 2, 2) . '-' . substr($tgl, 4, 4);
  $dateObj = DateTime::createFromFormat('d-m-Y', $tanggal);
  $validDate = $dateObj && $dateObj->format('d-m-Y') === $tanggal;

  if ($validDate && isLoggedIn($sender, $conn_notification_apps)) {
    $status = 'active';
    $stmt = $conn_notification_apps->prepare("
      SELECT menu_choice 
      FROM wa_sessions 
      WHERE sender = ? AND status_session = ?
      ORDER BY login_time DESC 
      LIMIT 1
    ");
    $stmt->bind_param("ss", $sender, $status);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $menu_choice = $row ? $row['menu_choice'] : null;

    $lokasi_input = strtoupper($lokasi);
    $tanggal_input = $tanggal;

    if ($menu_choice === "1") {
      include 'laporan_produksi.php';
    } elseif ($menu_choice === "2.1") {
      include 'kanban_mill.php';
    } elseif ($menu_choice === "2.2") {
      include 'kanban_estate.php';
    } elseif ($menu_choice === "3") {
      // include 'Informasi_c.php';
      $message = "❗ Maaf data saat ini belum tersedia.\n_Sedang proses Development_\n\nKetik *Menu* untuk kembali ke menu laporan.";
    } elseif ($menu_choice === "4") {
      // include 'Informasi_c.php';
      $message = "❗ Maaf data saat ini belum tersedia.\n_Sedang proses Development_\n\nKetik *Menu* untuk kembali ke menu laporan.";
    } else {
      $message = "❗ Maaf data saat ini belum tersedia.\n_Sedang proses Development_\n\nKetik *Menu* untuk kembali ke menu laporan.";
    }

    $reply = ["message" => $message];
  } else {
    $reply = [
      "message" => "❗ Format tanggal salah atau kamu belum login. Silahkan ulangi."
    ];
  }
} elseif (strtolower($message) === "0") {
  if (isLoggedIn($sender, $conn_notification_apps)) {
    $update = $conn_notification_apps->prepare("
                UPDATE wa_sessions 
                SET status_session = 'expired' 
                WHERE sender = ?
                AND status_session != 'expired'
            ");
    $update->bind_param("s", $sender);
    $update->execute();

    $reply = [
      "message" => "✅ Kamu berhasil logout dari *SMART BGA*.\n\n Terimakasih sudah menghubungi SMART BGA.\nKetik *Hallo BGA* untuk login kembali."
    ];
  } else {
    $reply = [
      "message" => "❗ Kamu belum login atau sesi habis. Ketik *Hallo BGA* untuk login."
    ];
  }
} else {
  if (strpos($message, '/') !== false && isLoggedIn($sender, $conn_notification_apps)) {
    $credentials = explode('/', $message);
    if (count($credentials) === 2) {
      $fullname = ucwords(str_replace('.', ' ', trim($credentials[0])));

      $reply = [
        "message" => "✅ Anda sudah login sebagai *$fullname* \n\nKetik *Menu* untuk kembali ke menu laporan."
      ];
    } else {
      $reply = [
        "message" => "❗ Maaf keyword yang anda masukan tidak dikenali.\n\n" .
          "Ketik *Hallo BGA* untuk memulai percakapan.\n\n" .
          "_Automation & Digitalization Plantation BGA_"
      ];
    }
  } elseif (strpos($message, '#') !== false && isLoggedIn($sender, $conn_notification_apps)) {
    $reply = [
      "message" => "❗ Format tanggal salah atau kamu belum login. Silahkan ulangi."
    ];
  } else {
    $reply = [
      "message" => "❗ Maaf keyword yang anda masukan tidak dikenali.\n\n" .
        "Ketik *Hallo BGA* untuk memulai percakapan.\n\n" .
        "_Automation & Digitalization Plantation BGA_"
    ];
  }
}


function menu($pesan)
{
  $menu = "  *1. Lap. Pencapaian & Growth Produksi*\n" .
    "       *Hi/sdHi/sdBi*\n" .
    "  *2. Lap. Kanban TBS Internal per Jam*\n" .
    "  *9. Buka Aplikasi BGA*\n" .
    "  *0. Logout*\n\n" .
    "Ketik angka sesuai pilihan.";

  $menu2 = "Anda telah memilih menu *Kanban TBS*,\npilih kembali menu laporan yang diinginkan:\n\n" .
    " *1. Monitoring by PKS:* Total kontribusi \n" .
    "     masing-masing Estate, Divisi, \n" .
    "     Tonase, Rit.\n" .
    " *2. Monitoring by Estate:* Detail per Jam,\n" .
    "     Tonase, Rit.\n" .
    " *99. Back*\n\n" .
    "Ketik angka sesuai pilihan.\n\n" .
    "_Note: Data kanban direload server per 1 jam sekali. Jika data anda belum masuk, tunggu 1 jam selanjutnya._";
  if ($pesan == 'login_success') {
    $message = $menu;
  } elseif ($pesan == 'menu') {
    $message = "Menu SMART BGA:\n" . $menu;
  } elseif ($pesan == 'menu2') {
    $message = $menu2;
  }
  return $message;
}

function cek_menu($sender)
{
  include 'db.php';
  $status = 'active';
  $stmt = $conn_notification_apps->prepare("
      SELECT menu_choice 
      FROM wa_sessions 
      WHERE sender = ? AND status_session = ?
      ORDER BY login_time DESC 
      LIMIT 1
    ");
  $stmt->bind_param("ss", $sender, $status);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();
  $existing_menu_choice = $row ? $row['menu_choice'] : null;

  // if ($message == '99') {
  //   $menu = $existing_menu_choice;
  // } else {
  //   $menu = $existing_menu_choice;
  // }

  return $existing_menu_choice;
}
function reset_menu($sender, $menu_choice)
{
  include 'db.php';
  $status = 'active';
  if ($menu_choice == 'menu' || $menu_choice == '1' || $menu_choice == '2' || $menu_choice == '9') {
    $menu_choice = '';
    $stmt = $conn_notification_apps->prepare("UPDATE wa_sessions SET menu_choice = ? WHERE sender = ? AND status_session = ?");
    $stmt->bind_param("sss", $menu_choice, $sender, $status);
    $stmt->execute();
  } else {
    if (strpos($menu_choice, '.') !== false) {
      $parts = explode('.', $menu_choice);
      $menu_choice = $parts[0];
    }
    $stmt = $conn_notification_apps->prepare("UPDATE wa_sessions SET menu_choice = ? WHERE sender = ? AND status_session = ?");
    $stmt->bind_param("sss", $menu_choice, $sender, $status);
    $stmt->execute();
  }
}
sendFonnte($sender, $reply);
echo json_encode(["status" => "received"]);
http_response_code(200);
exit;
