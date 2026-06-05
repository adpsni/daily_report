<?php
//$db_host = "binari.site";$db_user = "binq9199_snifrl";$db_pass = "Snifrl2022";$db_name = "binq9199_doc_dashboard";
$conn = mysqli_connect("localhost", "root", "", "doc_dashboard");

if (mysqli_connect_errno()) {
  echo 'Gagal melakukan koneksi ke Database : ' . mysqli_connect_error();
}
date_default_timezone_set('Asia/Jakarta');
$ltime = 0;
$time_sekarang = time();
$Last_login = date("Y-m-d H:i:s", time());

$hostname = gethostbyaddr($_SERVER['REMOTE_ADDR']);
if (!empty($_SERVEER['HTTP_CLIENT_IP'])) {
  $view_ip = $_SERVER['HTTP_CLIENT_IP'];
} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
  $view_ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
} else {
  $view_ip = $_SERVER['REMOTE_ADDR'];
}


session_start();
$error = '';
if (isset($_POST['login'])) {
  if (empty($_POST['fullname']) || empty($_POST['password'])) {
    header("location: login");
  } else {
    //======================================  
    function isMobileDevice()
    {
      return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
    }
    if (isMobileDevice()) {
      $view_dengan = "Mobile";
    } else {
      $view_dengan = "Dekstop";
    }

    $fullname = $_POST['fullname'];
    $password = $_POST['password'];
    $resolusi = $_POST['resolution'];
    $pass = $password;

    $query = mysqli_query($conn, "SELECT * FROM db_user WHERE fullname='$fullname' and (status_aktif='Aktif' or status_aktif='') ");
    $rows = mysqli_num_rows($query);
    while ($usr = mysqli_fetch_array($query)) {
      $usr_aktif = $usr['pengguna'];
      $user_name = $usr['user'];
      $user_akses = $usr['status'];
      $level = $usr['level_user'];
      $level_akses = $usr['level_akses'];
    }

    if ($level_akses == 'Admin_Upload' && $view_dengan == 'Mobile') {
      $_SESSION['error_message'] = 'Anda tidak diberi akses login dengan handphone';
      header("Location: https://dashboard.bumitama.co.id/daily_report/login");
    } else {
      if ($rows > 0) {
        $a = mysqli_fetch_assoc($query);
        $sessionId = session_id();
        $cookiePath = 'C:/xampp/htdocs/' . $sessionId . '.txt';
        setcookie("fullname", "$fullname", time() + 3600, '/', 'dashboard.bumitama.co.id', false, true);
        setcookie("password", "$password", time() + 3600, '/', 'dashboard.bumitama.co.id', false, true);
        setcookie("user_name", "$user_name", time() + 3600, '/', 'dashboard.bumitama.co.id', false, true);
        setcookie("pengguna", "$usr_aktif", time() + 3600, '/', 'dashboard.bumitama.co.id', false, true);
        setcookie("username", "$username", time() + 3600, '/', 'dashboard.bumitama.co.id', false, true);
        setcookie("user_akses", "$user_akses", time() + 3600, '/', 'dashboard.bumitama.co.id', false, true);
        setcookie("level_user", "$level_user", time() + 3600, '/', 'dashboard.bumitama.co.id', false, true);

        $_SESSION['username'] = $fullname;
        $_SESSION['password'] = $password;
        $_SESSION['user_name'] = $user_name;
        $_SESSION['pengguna'] = $usr_aktif;
        $_SESSION['user_akses'] = $user_akses;
        $_SESSION['fullname'] = $fullname;
        $_SESSION['last_login'] = $Last_login;
        $_SESSION['view_by'] = $view_dengan;
        $_SESSION['view_ip'] = $view_ip;
        $_SESSION['pass'] = $password;
        $_SESSION['resolusi'] = $resolusi;
        $_SESSION['kode_id'] = session_id();
        $_SESSION['level_user'] = $level;

        mysqli_query($conn, "UPDATE db_user SET last_login='$Last_login', view_by='$view_dengan', view_ip='$view_ip', pass='$password',
          resolusi='$resolusi', kode_id='" . session_id() . "' status_aktif='Aktif', WHERE fullname='$fullname' ");
        mysqli_query($conn, "INSERT INTO db_user_login_monitoring SET fullname='$fullname', view_by='$view_dengan', view_ip='$view_ip', 
          view_comp='$hostname', kode_id='" . session_id() . "', date_login='$Last_login', level_user='$level' ");


        header("location: data/main-dashboard");
      } else {
        $_SESSION['error_message'] = 'Username tidak terdaftar untuk aplikasi ini.';
        include 'login.php';
        $full = explode('.', $fullname);
        $first_name = ucfirst($full[0]);
        $last_name = ucfirst($full[1]);
?>
        <script>
          $(document).ready(function() {
            $("#myModal").modal('show');
            $("#first_name").val("<?php echo $first_name; ?>");
            $("#last_name").val("<?php echo $last_name; ?>");
            $("#pengguna").val("<?php echo $fullname; ?>");
            $("#pass").val("<?php echo $password; ?>");

            if ($('#jabatan').val() == '') {
              $('#jabatan').focus();
            }
            window.history.pushState({}, '', 'login.php');
          });
        </script>

<?php
      }
    }
  }
}
