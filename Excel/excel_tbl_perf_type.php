<?php include '../data/conn.php'; include '../data/comp_ip.php'; 
$time_sekarang = time();
include '../data/fungsi.php';
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
if($ep == 1){$tt = '.'; $km = ','; }elseif($ep == 2){ $tt = '.'; $km = '.'; }
$time_sekarang = date("Y-m-d",strtotime("-1 days",time() ));  
if($user_name=='Administrator' or $user_name=='Admin'){$balik = 'BGA';}
elseif(substr($user_name,0,3)=='REG' or substr($user_name,0,3)=='Are' or substr($user_name,0,3)=='KAL' or substr($user_name,0,3)=='RIA'){
$balik = $user_name;}else{$balik = '';}
if(isset($_GET['pu'])==''){$pu = $balik;}else{$pu = $_GET['pu'];}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");	
if(mysqli_num_rows($pu0)==0){$pu ='BGA'; }else{$pu = $pu;} 

if(isset($_GET['pi'])==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = $_GET['pi'];}
if(isset($_GET['pl'])==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = $_GET['pl'];}
if($pi==''){$pi = date("d-m-Y",strtotime("-1 days",$time_sekarang));}else{$pi = date("d-m-Y",strtotime($pi));}
if($pl==''){$pl = date("d-m-Y",strtotime("-2 days",$time_sekarang));}else{$pl = date("d-m-Y",strtotime($pl));}
   
if(isset($_GET['ket'])==''){$ket = 'QLHV';}else{$ket = $_GET['ket'];}
if(isset($_GET['tipe'])==''){$tipe = $pu;}else{$tipe = $_GET['tipe'];}
if(isset($_GET['bln'])==''){$bln1 = date('m', strtotime('-1 month', strtotime( $time_sekarang )));}else{$bln1 = $_GET['bln'];}
if(isset($_GET['thn'])==''){$thn1 = date('Y', strtotime('-0 year', strtotime( $time_sekarang )));}else{$thn1 = $_GET['thn'];}
$bln1 = str_replace('b','',$bln1); 
if(substr($bln1,0,1)==0){$bln1 = substr($bln1,1);}else{$bln1 = $bln1;}

if($bln1==10){$periode ='OKTOBER';}elseif($bln1==11){$periode ='NOVEMBER';}elseif($bln1==12){$periode ='DESEMBER';}
else{$periode = bulan_angka($bln1);}

$bi = 'b'.$bln1;
$sbi = sdbi($bln1);
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Work Quality.xls");
?>
<h1>WORK QUALITY</h1>             

<?php 
 $tp = array();
if(substr($pu,0,3)=='BGA'){ $fln = 1; }
elseif(substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA'){ $fln = 2; }
elseif(substr($pu,0,3)=='REG'){ $fln = 3; }
elseif(substr($pu,0,3)=='Are'){ $fln = 4; }
elseif(substr($pu,3,1)=='E'){ $fln = 5; }
for($fl=$fln;$fl<=5;$fl++){
	    switch ($fl) {
        case 1 : {$dt = 'PROVINSI'; }break;
        case 2 : {$dt = 'REGION'; }break;
        case 3 : {$dt = 'AREA'; }break;
        case 4 : {$dt = 'ESTATE'; }break;
        case 5 : {$dt = "DIVISI"; }break; }
		array_push($tp, array("tp" => $dt ));
		}
?>	
           
             
<?php $nt=0; foreach($tp as $key=>$v1){ $nt++; if($nt==1){$ac = 'active';}else{$ac='';} ?>       
<table class="table-hover table-bordered" width="100%" border="1">
<thead class="bg-primary">
<tr class="text-white"  style="border: 1px solid black">
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;background:#0CF" >No</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center; width:100px;background:#0CF" >Unit</th>
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;background:#0CF" >Nama<br>Pejabat</th>
<?php for($i=1;$i<=12;$i++){ if($i==10){$i2 ='OKT';}elseif($i==11){$i2 ='NOV';}elseif($i==12){$i2 ='DES';} else{$i2 = ba($i);} ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#0CF"><?php echo $i2 ?></th> 
<?php } ?>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#0CF" >Bi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;background:#0CF" >sdBi</th>
</tr>
</thead>
<tbody>
<?php 
	if($pu=='BGA' and $v1['tp']=='PROVINSI'){$whr = "lokasi<>'' and rank='LOK' ";}
elseif($pu=='BGA' and $v1['tp']=='REGION'){$whr = "lokasi<>'' and rank='REG' ";}
elseif($pu=='BGA' and $v1['tp']=='AREA'){$whr = "lokasi<>'' and rank='AREA' ";}
elseif($pu=='BGA' and $v1['tp']=='ESTATE'){$whr = "lokasi<>'' and rank='ESTATE' ";}	
elseif($pu=='BGA' and $v1['tp']=='DIVISI'){$whr = "lokasi<>'' and rank='DIVISI' ";}	
elseif((substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA') and $v1['tp']=='REGION'){$whr = "lokasi='$pu' and rank='REG' ";}
elseif((substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA') and $v1['tp']=='AREA'){$whr = "lokasi='$pu' and rank='AREA' ";}
elseif((substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA') and $v1['tp']=='ESTATE'){$whr = "lokasi='$pu' and rank='ESTATE' ";}
elseif((substr($pu,0,3)=='KAL' or substr($pu,0,3)=='RIA') and $v1['tp']=='DIVISI'){$whr = "lokasi='$pu' and rank='DIVISI' ";}
elseif(substr($pu,0,3)=='REG' and $v1['tp']=='AREA'){$whr = "rg='$pu' and rank='AREA' ";} 
elseif(substr($pu,0,3)=='REG' and $v1['tp']=='ESTATE'){$whr = "rg='$pu' and rank='ESTATE' ";}
elseif(substr($pu,0,3)=='REG' and $v1['tp']=='DIVISI'){$whr = "rg='$pu' and rank='DIVISI' and kkr='AKTIF' ";}
elseif(substr($pu,0,3)=='Are' and $v1['tp']=='ESTATE'){$whr = "ar='$pu' and rank='ESTATE' ";}
elseif(substr($pu,0,3)=='Are' and $v1['tp']=='DIVISI'){$whr = "ar='$pu' and rank='DIVISI' and kkr='AKTIF' ";}
elseif(substr($pu,3,1)=='E' and $v1['tp']=='DIVISI'){$whr = "left(nama_region,4)='$pu' and rank='DIVISI' and kkr='AKTIF' ";}
$list_data=array();
$ck = mysqli_query($conn, "SELECT * FROM db_region where ".$whr."  ");
while ($f = mysqli_fetch_array($ck)){ $lokasi = $f['lokasi']; $region =  $f['rg']; $area =  $f['ar']; $unit = $f['nama_region'];
//$ls = mysqli_query($conn, "SELECT * FROM db_work_quality_bln WHERE tahun='$thn1' and id_detail='$ket' and estate='$unit' ");
$ls = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b1 ELSE 0 END) AS b1,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b2 ELSE 0 END) AS b2,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b3 ELSE 0 END) AS b3,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b4 ELSE 0 END) AS b4,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b5 ELSE 0 END) AS b5,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b6 ELSE 0 END) AS b6,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b7 ELSE 0 END) AS b7,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b8 ELSE 0 END) AS b8,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b9 ELSE 0 END) AS b9,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b10 ELSE 0 END) AS b10,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b11 ELSE 0 END) AS b11,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN b12 ELSE 0 END) AS b12,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN $bi ELSE 0 END) AS bbi,
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN $sbi ELSE 0 END) AS sdbi						
                                     FROM db_work_quality_bln ");
									 
while ($f = mysqli_fetch_array($ls)){ $b1 = $f['b1']; $b2 = $f['b2']; $b3 = $f['b3']; $b4 = $f['b4']; $b5 = $f['b5']; $b6 = $f['b6']; 
									  $b7 = $f['b7']; $b8 = $f['b8']; $b9 = $f['b9']; $b10 = $f['b10']; $b11 = $f['b11']; $b12 = $f['b12']; $bbi = $f['bbi']; $sdbi = $f['sdbi']; } 
$bbl = 0;
for($bg=1;$bg<=$bln1;$bg++){ $bl = 'b'.$bg;
$lh = mysqli_query($conn, "SELECT 
						SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN $bl ELSE 0 END) AS bln FROM db_work_quality_bln ");	
while ($f = mysqli_fetch_array($lh)){ if($f['bln']>0){$bbl=$bbl+1;}else{$bbl=$bbl;} }
}
$pj = mysqli_query($conn, "SELECT * FROM db_pejabat_unit where tahun='$thn1' and estate='$unit'  ");
while ($f = mysqli_fetch_array($pj)){ $nik = $f[$bi];}
$nm = mysqli_query($conn, "SELECT * FROM db_pejabat where nik='$nik' ");
if(mysqli_num_rows($nm)==0){$pejabat='';}else{while ($f2 = mysqli_fetch_array($nm)){ $pejabat = $f2['nama']; $cek=$f2['foto'];} }
if( ($sdbi/$bbl)>0){ 
array_push($list_data, array('sbi'=> ($sdbi/$bbl), 'region' =>  $region, 'area' =>  $area, 'unit' =>  $unit, 'pejabat' => $pejabat, 'nik' => $nik, 'cek' => $cek, 
							 'b1'=> $b1, 'b2'=> $b2, 'b3'=> $b3, 'b4'=> $b4, 'b5'=> $b5, 'b6'=> $b6,
							 'b7'=> $b7, 'b8'=> $b8, 'b9'=> $b9, 'b10'=> $b10, 'b11'=> $b11, 'b12'=> $b12, 'bi'=> $bbi )); 
}
}
arsort($list_data);
 ?>
<tr> 
<?php $no=0; foreach($list_data as $key=>$v2){$no++; ?>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:#FFF"><?php echo $no; ?></td>
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background:#FFF"><?php echo uk($v2['unit']); ?></td> 
<td class="td" style="position:sticky;left:0;z-index:2;width:300px;vertical-align:middle;text-align:left;background:#FFF;cursor:pointer; color:<?php if($v2['cek']==1){echo '#00F';}else{echo '';} ?>" 
data-bs-toggle="modal" href="#lihat_foto" 
data-nik="<?php echo $v2['nik'] ?>"
data-nama="<?php echo $v2['pejabat'] ?>" 
data-region="<?php echo $v2['region'] ?>" 
data-area="<?php echo uk($v2['area']) ?>"
data-unit="<?php echo $v2['unit'] ?>" 
data-cda="<?php echo $v2['cek'] ?>" ><?php echo $v2['pejabat'] ?></td>
<?php for($i3=1;$i3<=12;$i3++){ 
		if($v2['b'.$i3]>0 and $v2['b'.$i3]<=50 and $i3<=$bln1){$wb0 = $merah; $wf0 = $putih;}//Poor // Merah
		elseif($v2['b'.$i3]>50 and $v2['b'.$i3]<=70 and $i3<=$bln1){$wb0 = $kuning; $wf0 = $hitam;}//Fair // Kuning
		elseif($v2['b'.$i3]>70 and $v2['b'.$i3]<=80 and $i3<=$bln1){$wb0 = $lime; $wf0 = $hitam;}//Satisfactory // Kuning Tua
		elseif($v2['b'.$i3]>80 and $v2['b'.$i3]<=90 and $i3<=$bln1){$wb0 = $hijau; $wf0 = $hitam;}//Good // Biru
		elseif($v2['b'.$i3]>90 and $v2['b'.$i3]<=1000 and $i3<=$bln1){$wb0 = $biru; $wf0 = $putih;}//Excellent // Hijau	
		else{$wb0 = ''; $wf0 = $hitam;}	
?> 
<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wb0 ?>;color:<?php echo $wf0 ?>">
<?php if($i3<=$bln1){if($v2['b'.$i3]>0){echo number_format($v2['b'.$i3],2);}else{echo '';} }else{echo '';} ?></td> 
<?php } 
			if($v2['bi']>0 and $v2['bi']<=50 ){$wb1 = $merah; $wf1 = $putih;}//Poor // Merah
		elseif($v2['bi']>50 and $v2['bi']<=70 ){$wb1 = $kuning; $wf1 = $hitam;}//Fair // Kuning
		elseif($v2['bi']>70 and $v2['bi']<=80 ){$wb1 = $lime; $wf1 = $hitam;}//Satisfactory // Kuning Tua
		elseif($v2['bi']>80 and $v2['bi']<=90 ){$wb1 = $hijau; $wf1 = $hitam;}//Good // Biru
		elseif($v2['bi']>90 and $v2['bi']<=1000 ){$wb1 = $biru; $wf1 = $putih;}//Excellent // Hijau	
		else{$wb1 = ''; $wf1 = $hitam;}	
			if($v2['sbi']>0 and $v2['sbi']<=50 ){$wb2 = $merah; $wf2 = $putih;}//Poor // Merah
		elseif($v2['sbi']>50 and $v2['sbi']<=70 ){$wb2 = $kuning; $wf2 = $hitam;}//Fair // Kuning
		elseif($v2['sbi']>70 and $v2['sbi']<=80 ){$wb2 = $lime; $wf2 = $hitam;}//Satisfactory // Kuning Tua
		elseif($v2['sbi']>80 and $v2['sbi']<=90 ){$wb2 = $hijau; $wf2 = $hitam;}//Good // Biru
		elseif($v2['sbi']>90 and $v2['sbi']<=1000 ){$wb2 = $biru; $wf2 = $putih;}//Excellent // Hijau	
		else{$wb2 = ''; $wf2 = $hitam;}	
?>
<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wb1 ?>;color:<?php echo $wf1 ?>">
<?php if($v2['bi']>0){echo number_format($v2['bi'],2);}else{echo '';} ?></td> 
<td class="td" style="vertical-align:middle;text-align:right;background:<?php echo $wb2 ?>;color:<?php echo $wf2 ?>">
<?php if($v2['sbi']>0){echo number_format($v2['sbi'],2);}else{echo '';} ?></td> 
 </tr>
 <?php } ?>
 </tbody>
</table>
<?php } ?>
<br>Print date : <?php echo date('d-m-Y H:i:s'); ?>