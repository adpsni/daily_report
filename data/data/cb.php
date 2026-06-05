<?php include '../conn.php';
//if($_POST['type'] == 'nid'){	
//$estate = $_POST["kel"];	
//$query = mysqli_query($conn,"SELECT * FROM db_pompa where estate='$estate' ");
//echo '<option value="" selected>-Pilih-</option>';
//while ($buff = mysqli_fetch_array($query)){
//echo '<option value="'.$buff['no_pompa'].'">'.$buff['no_pompa'].'</option>'; }  } 


if(isset($_POST['kel'])){
//$ftb = $_POST["kel"];	
//echo '<option value="'.$ftb.'" selected>'.$ftb.'</option>';
//$query = mysqli_query($conn, "SELECT * FROM db_pompa where estate='$estate' ");
//while ($buff = mysqli_fetch_array($query)){ $kel = $buff['no_pompa'];
//if ($kel <> $ftb){ 
//echo '<option value="'.$kel.'">'.$kel.'</option>';}
// } 
echo '<option value="">PP-01</option>';
echo '<option value="">PP-02</option>';
echo '<option value="">PP-03</option>';
}

?>