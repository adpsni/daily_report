<?php include '../data/conn.php';
$time_sekarang = time();
include '../data/fungsi.php';
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }	

if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}

if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}

$w0 = substr($pi,0,2);
$xb0 = substr($pi,3,2);
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
$real_date =  $thn1.'-'.$xb0.'-'.$w0;
//GET BTEC	 ========================================================	
$mill = array();
$per_mill = array();
$gm = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='MILL' order by nama_region  ");	
while ($m = mysqli_fetch_array($gm)) { array_push($mill, array("mill" => $m['nama_region'] ));  

$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
$mh_btec = curl_multi_init();
$headers = array('Authorization: Bearer '.$GLOBALS['api_bearer']);	
foreach($mill as $key=>$val){
$btec = curl_init();	
curl_setopt($btec, CURLOPT_URL			, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/'.$real_date."/".$val['mill']);
curl_setopt($btec, CURLOPT_RETURNTRANSFER	, 1);
curl_setopt($btec, CURLOPT_HTTPHEADER		, $headers);
curl_multi_add_handle($mh_btec,$btec);	
		
$running=null;
do { curl_multi_exec($mh_btec,$running); } while ($running > 0);
$result_btec =  json_decode(curl_multi_getcontent($btec),true);
//print_r($result_btec).'<br>';
$no=0;
	foreach($result_btec as $key=>$v){ 
	if(substr($v['vehnocode'],0,2)=='DT'){$int_ext_st='I';}else{$int_ext_st='E';}
	$divisi = substr($v['unitcode'].$v['divcode'],0,4).substr($v['unitcode'].$v['divcode'],5,1); 
	
			$ck = mysqli_query($conn,"SELECT * FROM db_region where nama_region='$divisi' ");
			while($r = mysqli_fetch_array($ck)) { $traksi = $r['traksi']; $status = $r['reg']; $idarea = $r['ar']; $idregion = $r['rg']; $idlokasi = $r['lokasi']; }	
			
		if( strlen($v['unitcode'])==4 and substr($v['dateout'],0,10)==$real_date ){ $no=$no+1;
				array_push($per_mill, array(
							"millcode" => $v['millcode'],
							"ticketnO2" => $v['ticketnO2'],
							"vehnocode" => $v['vehnocode'],
							"datein" => $v['datein'],
							"dateout" => $v['dateout'],
							"weI1ST" => $v['weI1ST'],
							"weI2ND" => $v['weI2ND'],
							"netto" => $v['netto'],
							"divisi" => $divisi,
							"status" => $status,
							"traksi" => $traksi,
							"area" => $idarea,
							"region" => $idregion,
							"lokasi" => $idlokasi,
							"int_ext" => $int_ext_st
							));	
		}	
	}
}
curl_multi_close($mh_btec);
}

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Produksi ".$w0.$xb0.$thn1.".xls");
?>
<h4>PRODUKSI HARIAN</h4>             
Tanggal : <?php echo date("d-m-Y", strtotime($real_date)); ?>

<table cellpadding="0" cellspacing="0" border="1" class="display" id="example">
<thead>   
<tr class="text-white bg-primary" style="border: 1px solid black">                            
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;height:30px">Ticket</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Transaksi</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Datein</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Dateout</th>
		<th sclass="text-white bg-primary" style="vertical-align:middle;text-align:center;">Mill</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Traksi</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Divisi</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Status</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Area</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Region</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Lokasi</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Kendaraan</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">wei1st</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">wei2nd</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">netto</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">I/E</th>
		</tr>
		<?php foreach ($per_mill as $key=>$f){ 	?>
			<tr>
			<td style="vertical-align:middle;text-align:center;"><?php echo $f['ticketnO2'] ?></td>
			<td style="vertical-align:middle;text-align:center;"><?php echo date("Y-m-d",strtotime($f['dateout'])) ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['datein'] ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['dateout'] ?></td>
			<td style="vertical-align:middle;text-align:center;"><?php echo $f['millcode'] ?></td>
			<td style="vertical-align:middle;text-align:center;"><?php echo $f['traksi'] ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['divisi'] ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['status'] ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['area'] ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['region'] ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['lokasi'] ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['vehnocode'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['weI1ST'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['weI2ND'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['netto'] ?></td>
			<td style="vertical-align:middle;text-align:center;"><?php echo $f['int_ext'] ?></td>
			</tr>
		<?php } ?>
		</table>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>