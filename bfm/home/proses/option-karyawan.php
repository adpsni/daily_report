<?php include '../conn.php';
// $nik = explode(' - ', $_GET['nik']);
// if(isset($_GET['estate'])==''){$estate = '';}else{$estate = $_GET['estate'];}
// if(isset($_GET['traksi'])==''){$traksi = '';}else{$traksi = $_GET['traksi'];}
// // if(isset($_GET['nik'])==''){$nik = '';}else{$nik = $_GET['nik'];}

// $api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
// $headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);
// $cu1 = curl_init();
//     curl_setopt($cu1, CURLOPT_URL			, '192.168.7.107:5005/api/GetKaryawan/'.$estate.'/active');
//     curl_setopt($cu1, CURLOPT_RETURNTRANSFER	, 1);
//     curl_setopt($cu1, CURLOPT_HTTPHEADER		, $headers);
// $result1 = curl_exec($cu1);
// $hasil1 = json_decode($result1);

// $cu2 = curl_init();
//     curl_setopt($cu2, CURLOPT_URL			, '192.168.7.107:5005/api/GetKaryawan/'.$traksi.'/active');
//     curl_setopt($cu2, CURLOPT_RETURNTRANSFER	, 1);
//     curl_setopt($cu2, CURLOPT_HTTPHEADER		, $headers);
// $result2 = curl_exec($cu2);
// $hasil2 = json_decode($result2);

// $data = array();
// // $all = array_merge($hasil1, $hasil2);
// foreach ($hasil1->reslt as $v) { 
//     $driver = $v->unit_kerja . ' - ' . $v->nik_new . ' - ' . $v->nama;
//     echo "<option value='".$driver."'>".$driver."</option>";
// }

// foreach ($hasil2->reslt as $v) { 
//     $driver = $v->unit_kerja . ' - ' . $v->nik_new . ' - ' . $v->nama;
//     echo "<option value='".$driver."'>".$driver."</option>";
// }


$conn_master_data = mysqli_connect('localhost', 'root', '', 'master_data');
$master_dbk = mysqli_query($conn_master_data, "SELECT * FROM master_dbk where id_region='$_GET[region]' ");
echo '<option value="" selected>-Pilih-</option>';
echo '<option value="0 - Vacant/Staf">Vacant/Staf</option>';
foreach ($master_dbk as $key1 => $f) {
        $slc = ($f['nik_new'] == $_GET['nik']) ? 'selected' : '';
        echo '<option value="' . $f['nik_new'] . ' - ' . $f['nama'] . '" '.$slc.'>' . $f['nik_new'] . ' - ' . $f['nama'] . ' - [' . $f['unit_kerja'] . ']</option>';
}
?>