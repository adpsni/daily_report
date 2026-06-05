<?php
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_dashboard";
$serv = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
$time_sekarang = time();
if(isset($_GET['view'])==''){$view = '';}else{$view = $_GET['view'];}    
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}

$w0 = substr($pi,0,2);
$xb0 = substr($pi,3,2); 
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}

if(substr($view,0,3)<>'BGA' or substr($view,0,3)<>'REG' or substr($view,0,3)<>'ARE' or substr($view,0,3)<>'KAL' or substr($view,0,3)<>'RIA'){
if(strlen($view)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
if(substr($view,0,3)=='BGA'){ $esum = "id_area>'' "; }
elseif(substr($view,0,3)=='KAL' or substr($view,0,3)=='RIA'){ $esum = "id_lokasi='".$view."'"; }
elseif(substr($view,0,3)=='REG'){ $esum = "id_region='".$view."'"; }
elseif(substr($view,0,3)=='Are'){ $esum = "id_area='".$view."'"; }
else{ $esum = $est."='".$view."'"; }
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Pusingan per Blok ".$view.".xls");
//================================================ ?>
<table >
<thead >
<tr>
<th  style="vertical-align:middle;text-align:center">Tahun</th>
<th  style="vertical-align:middle;text-align:center">Bln</th>
<th  style="vertical-align:middle;text-align:center">Unit</th>
<th  style="vertical-align:middle;text-align:center">Status</th>
<th  style="vertical-align:middle;text-align:center">Area</th>
<th  style="vertical-align:middle;text-align:center">Region</th>
<th  style="vertical-align:middle;text-align:center">Lokasi</th>
<th  style="vertical-align:middle;text-align:center">Kadvel</th>
<th  style="vertical-align:middle;text-align:center">Blok</th>
<th  style="vertical-align:middle;text-align:center">TT</th>
<th  style="vertical-align:middle;text-align:center">Luas TM</th>
<th  style="vertical-align:middle;text-align:center">Luas Panen</th>
<th  style="vertical-align:middle;text-align:center">Ket</th>
<th  style="vertical-align:middle;text-align:center">Detail</th>
<?php for($t=1; $t<=31;$t++){
$fr0 = mysqli_query($serv, "SELECT * FROM db_tgl WHERE tahun='$thn1' and periode='$bln1' and tgl='$t' ");	
while ($fr = mysqli_fetch_array($fr0)){$ml = $fr['ket']; }
if($ml=='M' or $ml=='L'){$tm = '#F00'; $tm2='';}else{$tm=''; $tm2='';}	
echo '<th  style="vertical-align:middle;color:'.$tm.';text-align:center">'.$t.'</th>'; } ?>
</thead><tbody>
<?php //==========================REKAP ESTATE================= ?>
<?php
$rg = mysqli_query($serv, "SELECT * FROM db_pusingan_blok where tahun='$thn1' and periode='$bln1' and ".$esum." group by tahun,periode,estate,kadvel,blok,id_detail ");	
$i=1;
while ($f = mysqli_fetch_array($rg)){ $i++;
?>
<tr> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['tahun'] ?></td> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['periode'] ?></td> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['estate'] ?></td> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['status'] ?></td> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['id_area'] ?></td> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['id_region'] ?></td> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['id_lokasi'] ?></td> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['kadvel'] ?></td> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['blok'] ?></td> 
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['tt'] ?></td> 
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['luastm']) ?></td> 
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['luaspn']) ?></td>
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['id_detail'] ?></td>
<td  style="vertical-align:middle;text-align:left;"><?php echo $f['detail'] ?></td>

<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl1']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl2']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl3']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl4']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl5']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl6']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl7']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl8']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl9']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl10']) ?></td>

<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl11']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl12']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl13']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl14']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl15']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl16']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl17']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl18']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl19']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl20']) ?></td> 

<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl21']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl22']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl23']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl24']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl25']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl26']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl27']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl28']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl29']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl30']) ?></td>
<td  style="vertical-align:middle;text-align:right;"><?php echo str_replace($tt,$km,$f['tgl31']) ?></td> 
 </tr>
 <?php } ?>
 </tbody>
</table>