<?php include '../conn.php';
echo "<option value='' selected>-Pilih-</option>";
$q2 = mysqli_query($conn, "SELECT * from mst_pt ");
while ($r = mysqli_fetch_array($q2)) {
    echo "<option value=" . $r['Mill'] . ">" . $r['Mill'] . "</option>";
}
?>