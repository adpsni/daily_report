<?php include '../data/conn.php'; include '../data/fungsi.php';
$time_sekarang = time();
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }	
$time_sekarang = time();	     
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (rank='BGA' or rank='MILL' or rank='ESTATE' )  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 
if(isset($_GET['pi'])==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($pi==''){$pi = date("Y-m-d",strtotime("-1 days",$time_sekarang));}else{$pi = $pi;}

$w0=substr($pi,8,2); 
$xb0 = substr($pi,5,2); 
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$thn1 = substr($pi,0,4); $thn2 = $thn1-1;

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Data Kanban ".$pi.".xls");
?>
<h1>DATA KANBAN</h1>             
Tanggal : <?php echo $pi; ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead class="bg-primary">
<tr class="text-white" >
<th style="vertical-align:middle;text-align:center" >MILLCODE</th>
<th style="vertical-align:middle;text-align:center" >TICKETNO2</th>
<th style="vertical-align:middle;text-align:center" >SPBNO</th>
<th style="vertical-align:middle;text-align:center" >UNIT</th>
<th style="vertical-align:middle;text-align:center" >DIV</th>
<th style="vertical-align:middle;text-align:center" >DRIVER</th>
<th style="vertical-align:middle;text-align:center" >VEHNOCODE</th>
<th style="vertical-align:middle;text-align:center" >DATEIN</th>
<th style="vertical-align:middle;text-align:center" >DATEOUT</th>
<th style="vertical-align:middle;text-align:center" >WEI1ST</th>
<th style="vertical-align:middle;text-align:center" >WEI2ND</th>
<th style="vertical-align:middle;text-align:center" >NETTO</th>
</tr>
</thead>
<tbody>
<?php 
$tabel = $db['dbname'].".wbdata";
$data = array();
if($pu=='BGA'){$get_sort = "millcode>''"; $order_data='order by millcode, datein';}
elseif(substr($pu,3,1)=='M'){$get_sort = "millcode='".$pu."'"; $order_data='order by datein';}
elseif(substr($pu,3,1)=='E'){$get_sort = "unitcode='".$pu."'"; $order_data='order by datein';}
$sql = mysqli_query($GLOBALS['kanban'], "SELECT * FROM ".$db['dbname'].".wbdata where ".$get_sort." and left(dateout,10)='$pi' ".$order_data." " );
while ($row = mysqli_fetch_array($sql)){
	array_push($data, array("MILLCODE" => $row['MILLCODE'], "IDWB" => $row['IDWB'],
							"TICKETNO2" => $row['TICKETNO2'], "TRPNAME" => $row['TRPNAME'],
							"PRODUCTCODE" => $row['PRODUCTCODE'], "SPBNO" => $row['SPBNO'],
							"UNITCODE" => $row['UNITCODE'], "DIVCODE" => $row['DIVCODE'],
							"VEHNOCODE" => $row['VEHNOCODE'], "DRIVER" => $row['DRIVER'],
							"DATEIN" => $row['DATEIN'], "DATEOUT" => $row['DATEOUT'],
							"TAHUNTANAM" => $row['TAHUNTANAM'], "JMLHJJG" => $row['JMLHJJG'],
							"BRONDOLAN" => $row['BRONDOLAN'], "WEI1ST" => $row['WEI1ST'],
							"WEI2ND" => $row['WEI2ND'], "NETTO" => $row['NETTO'],
							"updateby" => $row['updateby'], "Revised" => $row['Revised'] ));  };

		foreach($data as $key=>$val){
			echo '<tr><td style="position:sticky; left: 0; z-index: 2;text-align:center">'.$val['MILLCODE'].'</td>
			<td style="text-align:center">'.$val['TICKETNO2'].'</td>
			<td class="text" style="text-align:center">'.$val['SPBNO'].'</td>
			<td style="text-align:center">'.$val['UNITCODE'].'</td>
			<td class="text" style="text-align:center">'.$val['DIVCODE'].'</td>			
			<td style="text-align:left"">'.$val['DRIVER'].'</td>
			<td style="text-align:center">'.$val['VEHNOCODE'].'</td>
			<td style="text-align:center">'.$val['DATEIN'].'</td>
			<td style="text-align:center">'.$val['DATEOUT'].'</td>
			<td style="text-align:right">'.str_replace($tt,$km,$val['WEI1ST']).'</td>
			<td style="text-align:right">'.str_replace($tt,$km,$val['WEI2ND']).'</td>
			<td style="text-align:right">'.str_replace($tt,$km,$val['NETTO']).'</td>
			</tr>';
 } ?>
 </tbody>
</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>