<?php

$conn = mysqli_connect('localhost', 'root', '', 'doc_dashboard');
$conn_monthly = mysqli_connect('localhost', 'root', '', 'db_monthly_report');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

	$response = [];


	if (empty($_POST['location'])) {
		$response['error_location'] =  'Location tidak boleh kosong.';
	}
	if (empty($_POST['jabatan'])) {
		$response['error_jabatan'] =  'Posisi tidak boleh kosong.';
	}


	if (empty($response)) {
		$hostname = gethostbyaddr($_SERVER['REMOTE_ADDR']);
		if (!empty($_SERVEER['HTTP_CLIENT_IP'])) {
			$view_ip = $_SERVER['HTTP_CLIENT_IP'];
		} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
			$view_ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
		} else {
			$view_ip = $_SERVER['REMOTE_ADDR'];
		}

		function isMobileDevice()
		{
			return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
		}
		if (isMobileDevice()) {
			$view_dengan = "Mobile";
		} else {
			$view_dengan = "Dekstop";
		}
		$sql = "SELECT MAX(CAST(ID AS UNSIGNED)) AS max_id FROM db_user";

		// Melakukan query
		$result = $conn->query($sql);
		$row = $result->fetch_assoc();
		// Mendapatkan ID terakhir
		$last_id = $row["max_id"];
		// Menambahkan 1 untuk mendapatkan ID berikutnya
		$next_id = $last_id + 1;

		$user = $_POST['location'];
		$first_name = ucfirst($_POST['first_name']);
		$last_name = ucfirst($_POST['last_name']);
		$fullname = $_POST['pengguna'];
		$pengguna = ucwords(str_replace('.', ' ', $_POST['pengguna']));
		$jabatan = str_replace('_', ' ', $_POST['jabatan']);
		$email = $fullname . '@bumitama.com';
		$password = $_POST['password'];
		$last_login = date("Y-m-d H:i:s", time());

		if ($user == 'REG1') {
			$user2 = 'Mentaya';
		} elseif ($user == 'REG2') {
			$user2 = 'Pundu';
		} elseif ($user == 'REG3') {
			$user2 = 'Kotawaringin';
		} elseif ($user == 'REG4A') {
			$user2 = 'Kendawangan';
		} elseif ($user == 'REG4B') {
			$user2 = 'Sei Rasau';
		} elseif ($user == 'REG5') {
			$user2 = 'Nanga Tayap';
		} elseif ($user == 'REG6') {
			$user2 = 'Rokan Hulu';
		} elseif ($user == 'REG7') {
			$user2 = 'Sei Melayu';
		} else {
			$user2 = $user;
		}

		mysqli_query($conn, "INSERT INTO db_user SET ID='$next_id', user='$user', pass='$password', fullname='$fullname', pengguna='$pengguna', first_name='$first_name', last_name='$last_name', jabatan='$jabatan', email='$email', role='$user2',last_login='$last_login', zoom='100%',kode_id='" . session_id() . "', status='Aktif',status_aktif='Aktif',tipe='ldap',level_user='Non_Level',level_akses='General' ");
		mysqli_query($conn_monthly, "INSERT INTO tbl_user SET ID='$next_id', user='$user', pass='$password', fullname='$fullname', pengguna='$pengguna', first_name='$first_name', last_name='$last_name', jabatan='$jabatan', email='$email', role='$user2',last_login='$last_login', zoom='100%',kode_id='" . session_id() . "', status='Aktif',level_user='Non_Level',level_akses='General' ");

		mysqli_query($conn, "INSERT INTO db_user_login_monitoring SET fullname='$fullname', view_by='$view_dengan', view_ip='$view_ip', 
		view_comp='$hostname', kode_id='" . session_id() . "', date_login='$last_login'");


		$_SESSION['username'] = $fullname;
		$_SESSION['password'] = $password;
		$_SESSION['user_name'] = $user;
		$_SESSION['pengguna'] = $pengguna;
		$_SESSION['user_akses'] = 'Aktif';
		$_SESSION['fullname'] = $fullname;
		$_SESSION['last_login'] = $last_login;
		$_SESSION['pass'] = $password;
		$_SESSION['level_user'] = 'Non_Level';

		$sessionId = session_id();
		$cookiePath = 'C:/xampp/htdocs/' . $sessionId . '.txt';
		setcookie("fullname", "$fullname", time() + 3600, '/', 'localhost', false, true);
		setcookie("password", "$password", time() + 3600, '/', 'localhost', false, true);
		setcookie("user_name", "$user", time() + 3600, '/', 'localhost', false, true);
		setcookie("pengguna", "$pengguna", time() + 3600, '/', 'localhost', false, true);
		setcookie("username", "$fullname", time() + 3600, '/', 'localhost', false, true);

		echo json_encode(['success' => 'success']);

		exit();
	}
	echo json_encode($response);
}
