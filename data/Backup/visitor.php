<?php include 'index.php';  include 'fungsi.php'; //include 'footer.php'; include 'conn.php'; ?>
<link rel="stylesheet" href="../checked/bootstrap.min.css">
<script src="../checked/jquery.min.js"></script>
<style type="text/css">
.table { font-family: arial, sans-serif;
 /* border-collapse: collapse; */
}
.th {
/*  width: 126px; */
  height: 20px; padding: 0px 16px; text-align: left; background-color: #fafafa; }
.td { height: 20px; max-height: 56px; overflow: hidden; border-bottom: 2px solid #dddddd; border-left: 2px solid #dddddd;}
.pink_color {background-color: pink;}
.table_wrapper { position: relative;}
.table_scroll {  height: 73vh; overflow: auto;}
.table_wrapper table { width: 100%;}
.table_wrapper table thead th .text { position: absolute; z-index: 2;}
.tableFixHead{  overflow: auto; height: 70vh; }
.tableFixHead thead th { position: sticky; top: 0; z-index: 1; }
@media only screen and (min-width: 1440px) {
  .table_scroll { height: 77vh; overflow: auto; } }
</style>

<main id="main" class="main">
<div class="pagetitle">
<h1></h1>
</div><!-- End Page Title -->

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<h5 class="card-title">VISITOR</h5> 

<div style="padding-top: 3px;">
    <div class="table_wrapper">
        <div class="tableFixHead">
            <table class="table">
                <thead>
<th class="text th" style="position: sticky;text-align:center; background-color:#FF8080;">No</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">Nama User</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">Jabatan</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">Email</th>
<th class="text th" style="text-align:center; background-color:#FF8080;">Last Login</th>
</thead>
<?php
$i=1;
$result = mysqli_query($conn,"SELECT * FROM db_user order by last_login DESC");
while($row = mysqli_fetch_array($result)) { 
			$nama = $row["pengguna"];
			$jabatan = $row["jabatan"];
			$email = $row["email"];
			$lokasi = $row["user"];
			$last_login = $row["last_login"];				
?>
<tr>
<td class="td" style="text-align:center; width:30px"><?php echo $i; ?></td>
<td class="td" align="left"><?php echo $nama ?></td>
<td class="td" align="left"><?php echo $jabatan ?></td>
<td class="td" align="left"><?php echo $email ?></td>
<td class="td" align="center"><?php echo $last_login ?></td>
</tr>
<?php
$i++;
}
?>
</table>
</div></div></div>

</div></div></div></div></section>

<script>

//window.onload = function(){ }
$("#checkAl").click(function () {
$('input:checkbox').not(this).prop('checked', this.checked);
});
</script>
