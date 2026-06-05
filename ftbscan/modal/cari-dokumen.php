<?php include '../conn.php';
$id = $_POST['id'];

$f = mysqli_query($conn, "select * From db_file_ftb where id='$id' ");
while ($r = mysqli_fetch_array($f)){$keterangan = $r['doc_text'];}
echo $keterangan;
}//------------------------------- ?>