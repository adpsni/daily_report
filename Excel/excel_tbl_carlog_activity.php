<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<?php include '../data/conn.php'; include '../data/fungsi.php';
$time_sekarang = time();
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
$no = 0; $list_io=array(); $list_pek=array();
$cpkj = strpos($_GET['pkj'],"^");
$pkj = substr(str_replace("_"," ",$_GET['pkj']),0,$cpkj);
$sat = substr($_GET['pkj'],$cpkj+1,3);
$tgl = date("Y-m-d", strtotime($_GET['tgl']));
$tmin = date('Y-m-01', strtotime($tgl));
$tmax = date('Y-m-t', strtotime($tgl));
$max = substr($tmax,8,2);

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan Carlog Activity.xls");
?>
<h1>Laporan Carlog Activity</h1>             

<table id="example2" class="table-hover table-bordered" cellpadding="0" cellspacing="0" border="1" width="100%">                                                               
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border:1px solid black;background:#6464FF;color:#FFF">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit (IO)</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Uraian</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="<?php echo $max ?>">Output</th>
</tr>
<tr class="text-white bg-primary" style="border:1px solid black;background:#6464FF;color:#FFF">
<?php for($i=1;$i<=$max;$i++){ ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center"><?php echo $i ?></th>
<?php } ?>
</thead>
<tbody>	
<?php 
$data1 = mysqli_query($conn_carlog, "SELECT * FROM db_carlog group by no_io order by no_io "); 
while ($r1 = mysqli_fetch_array($data1)) { array_push($list_io, array('no_io'=>$r1['no_io'] )); }

foreach ($list_io as $key=>$v1){ $no_io = $v1['no_io']; 
?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $v1['no_io'] ?></td>
<td class="td" style="vertical-align:middle;text-align:left">Output (<?php echo $sat ?>)</td>
<?php
$period = new DatePeriod(new DateTime($tmin), new DateInterval('P1D'), new DateTime($tmax.'+1 day'));
foreach ($period as $date) { $tgl=$date->format("Y-m-d");
$data = mysqli_query($conn_carlog, "SELECT 
						SUM(CASE WHEN no_io='$no_io' and keperluan='$pkj' and sat='$sat' and tgl='$tgl' THEN output ELSE 0 END) AS prestasi,
						SUM(CASE WHEN no_io='$no_io' and keperluan='$pkj' and sat='$sat' and tgl='$tgl' THEN output ELSE 1 END) AS jumlah FROM db_carlog  ");	
while ($r = mysqli_fetch_array($data)) { $prestasi = $r['prestasi']; }
?>
<td class="str" style="vertical-align:middle;text-align:right"><?php if($prestasi==0){echo '';}else{echo str_replace($tt,$km,$prestasi);} ?></td>
<?php } ?>
</tr>

<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php //echo $v1['no_io'] ?></td>
<td class="td" style="vertical-align:middle;text-align:left">Rit</td>
<?php
$period = new DatePeriod(new DateTime($tmin), new DateInterval('P1D'), new DateTime($tmax.'+1 day'));
foreach ($period as $date) { $tgl=$date->format("Y-m-d");
$data = mysqli_query($conn_carlog, "SELECT SUM(CASE WHEN no_io='$no_io' and keperluan='$pkj' and sat='$sat' and tgl='$tgl' THEN 1 ELSE 0 END) AS jumlah FROM db_carlog  ");	
while ($r = mysqli_fetch_array($data)) { $jumlah = $r['jumlah']; }
?>
<td class="str" style="vertical-align:middle;text-align:right"><?php if($jumlah==0){echo '';}else{echo str_replace($tt,$km,$jumlah);} ?></td>
<?php } ?>
</tr>

<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php //echo $v1['no_io'] ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $sat.'/Rit' ?></td>
<?php
$period = new DatePeriod(new DateTime($tmin), new DateInterval('P1D'), new DateTime($tmax.'+1 day'));
foreach ($period as $date) { $tgl=$date->format("Y-m-d");
$data = mysqli_query($conn_carlog, "SELECT 
						SUM(CASE WHEN no_io='$no_io' and keperluan='$pkj' and sat='$sat' and tgl='$tgl' THEN output ELSE 0 END) AS prestasi,
						SUM(CASE WHEN no_io='$no_io' and keperluan='$pkj' and sat='$sat' and tgl='$tgl' THEN 1 ELSE 0 END) AS jumlah FROM db_carlog  ");	
while ($r = mysqli_fetch_array($data)) { $prestasi = $r['prestasi']; $jumlah = $r['jumlah']; }
if( $prestasi == 0 or $jumlah == 0){ $kg_rit=0;}else{ $kg_rit = ($prestasi/$jumlah)/1000;}
?>
<td class="spr" style="vertical-align:middle;text-align:right"><?php if($kg_rit==0){echo '';}else{echo round($kg_rit,2);} ?></td>
<?php } ?>
</tr>

<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php //echo $v1['no_io'] ?></td>
<td class="td" style="vertical-align:middle;text-align:left">Km</td>
<?php
$period = new DatePeriod(new DateTime($tmin), new DateInterval('P1D'), new DateTime($tmax.'+1 day'));
foreach ($period as $date) { $tgl=$date->format("Y-m-d");
$data = mysqli_query($conn_carlog, "SELECT SUM(CASE WHEN no_io='$no_io' and keperluan='$pkj' and sat='$sat' and tgl='$tgl' THEN total_hm ELSE 0 END) AS hm FROM db_carlog  ");	
while ($r = mysqli_fetch_array($data)) { $total_hm = $r['hm']; }
?>
<td class="spr" style="vertical-align:middle;text-align:right"><?php if($total_hm==0){echo '';}else{echo str_replace($tt,$km,$total_hm);} ?></td>
<?php } ?>
</tr>

<?php }  ?>
 </tr>
 </tbody>
</table>