<?php include '../conn.php';
echo "<option value='' selected>-Pilih-</option>";
$q2 = mysqli_query($conn, "SELECT * from mst_buyer ");
while ($r = mysqli_fetch_array($q2)) {
    echo "<option value=" . $r['Buyer'] . ">" . $r['Buyer'] . "</option>";
}
?>