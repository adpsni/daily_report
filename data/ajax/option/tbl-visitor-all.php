<?php include '../../conn.php';
$startdate = date('Y-m-d', strtotime($_POST['startdate']));
$enddate = date('Y-m-d', strtotime($_POST['enddate']));

$query = mysqli_query($conn, "SELECT pengguna, jabatan, email, last_login, view_by 
FROM db_user 
WHERE LEFT(last_login, 10) BETWEEN '$startdate' AND '$enddate'
ORDER BY last_login DESC");

$rows = mysqli_num_rows($query);
if ($rows <> 0) {
	$response         = array();
	$response["data"] = array();
	$no = 0;
	while ($row = mysqli_fetch_assoc($query)) {
		$no++;
		$data['no']		    = $no;
		$data['pengguna']	= $row['pengguna'] ?? '-';
		$data['jabatan']	= $row['jabatan'] ?? '-';
		$data['email']		= $row['email'] ?? '-';
		$data['last_login']	= $row['last_login'] ? date("d-m-Y H:i:s", strtotime($row['last_login'])) : '-';
		$data['view_by']	= $row['view_by'] ?? '-';
		array_push($response["data"], $data);
	}

	echo json_encode($response);
} else {
	$response         = array();
	$response["data"] = array();
	$data['no']		    = "-";
	$data['pengguna']	= "-";
	$data['jabatan']	= "-";
	$data['email']		= "-";
	$data['last_login']	= "-";
	$data['view_by']	= "-";

	array_push($response["data"], $data);
	echo json_encode($response);
}
