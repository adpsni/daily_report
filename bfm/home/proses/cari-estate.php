<?php include '../conn.php';
// echo '<option value="'.$_GET['hasil'].'" selected>'.$_GET['hasil'].'</option>';
// $query = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_GROUP in ('TRAKSI', 'ESTATE', 'MILL', 'METRO') ");
// while ($r = mysqli_fetch_array($query)){echo "<option value=".$r['CODE_UNIT']." >".ucfirst($r['DESCRIPTION'])."</option>"; }

$conn_master = mysqli_connect('localhost', 'root', '', 'master_data');
if (mysqli_connect_errno()) {
    echo 'Gagal melakukan koneksi ke Database : ' . mysqli_connect_error();
}
echo '<option value="'.$_GET['hasil'].'" selected>'.$_GET['hasil'].'</option>';
$query = mysqli_query($conn_master,"SELECT nama_unit FROM master_unit_usaha where kelompok in ('TRAKSI', 'ESTATE', 'MILL', 'METRO') ");
while ($r = mysqli_fetch_array($query)){echo "<option value=".$r['nama_unit']." >".$r['nama_unit']."</option>"; }
?>