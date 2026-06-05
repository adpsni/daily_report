<?php
include '../conn.php';
$prs = $_POST['simpan'];
$id = $_POST['id'];
$user = $_POST['user'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$pengguna = $_POST['pengguna'];
$jabatan = $_POST['jabatan'];
$fullname_lama = $_POST['fullname_lama'];
$fullname_baru = $_POST['fullname_baru'];
$email = $_POST['email'];
$password = $_POST['password'];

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

$data  = array();
$query = mysqli_query($conn, "SELECT * FROM db_user WHERE ID='$id' ");

if (!$query) {
    die(json_encode(['tipe'=>'error','pesan'=>'Query SELECT gagal: '.mysqli_error($conn)]));
}

if (mysqli_num_rows($query) == 0) {
	$sql = "INSERT INTO db_user 
            (ID, user, pass, fullname, pengguna, first_name, last_name, jabatan, email, role, status, status_aktif, tipe)
            VALUES
            ('$id','$user','$password','$fullname_baru','$pengguna','$first_name','$last_name','$jabatan','$email','$user2','Aktif','Aktif','ldap')";

	if (!mysqli_query($conn, $sql)) {
		array_push($data, ['tipe'=>'error', 'pesan'=>'Insert gagal: '.mysqli_error($conn)]);
	} else {
		array_push($data, ['tipe'=>'success', 'pesan'=>'[User] : '.$fullname_baru.' berhasil ditambah']);
	}

} else {
	$sql = "UPDATE db_user SET 
                user='$user',
                fullname='$fullname_baru',
                first_name='$first_name',
                last_name='$last_name',
                pengguna='$pengguna',
                jabatan='$jabatan',
                email='$email',
                role='$user2',
                status='Aktif',
                status_aktif='Aktif',
                tipe='ldap'
            WHERE ID='$id'";

	if (!mysqli_query($conn, $sql)) {
		array_push($data, ['tipe'=>'error', 'pesan'=>'Update gagal: '.mysqli_error($conn)]);
	} else {
		array_push($data, ['tipe'=>'success', 'pesan'=>'[User] : '.$fullname_baru.' berhasil di edit']);
	}
}

echo json_encode($data);
