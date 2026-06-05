<?php include '../conn.php'; include '../fungsi.php';
$thn1 = $_POST['thn'];
$ket = $_POST['ket'];
$unit = $_POST['unit'];
$sts = $_POST['sts'];

$std = mysqli_query($conn, "SELECT * FROM db_mutubuah_std where tahun='$thn1' and id='$ket' and detail='Standar'  ");	
while ($s = mysqli_fetch_array($std)) {	$rpns1 = $s['sub1']; $rpns2 = $s['sub2']; }	
$n = mysqli_query($conn, "SELECT 
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Excellent' THEN sub1 ELSE 0 END) AS exce1,
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Excellent' THEN sub2 ELSE 0 END) AS exce2,
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Good' THEN sub1 ELSE 0 END) AS good1,
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Good' THEN sub2 ELSE 0 END) AS good2,
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Satisfactory' THEN sub1 ELSE 0 END) AS sati1,
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Satisfactory' THEN sub2 ELSE 0 END) AS sati2,
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Fair' THEN sub1 ELSE 0 END) AS fair1,
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Fair' THEN sub2 ELSE 0 END) AS fair2,
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Poor' THEN sub1 ELSE 0 END) AS poor1,
	sum(CASE WHEN tahun='$thn1' and id='$ket' and detail='Poor' THEN sub2 ELSE 0 END) AS poor2
  FROM db_mutubuah_std  ");	
while ($d = mysqli_fetch_array($n)) { 
$good1 = $d['good1'];$good2 = $d['good2'];
$sati1 = $d['sati1'];$sati2 = $d['sati2'];
$fair1 = $d['fair1'];$fair2 = $d['fair2'];
$poor1 = $d['poor1'];$poor2 = $d['poor2']; 
}  
?>

<table class="table-hover table-bordered" border="1" width="100%" style="height: 70px;padding: 0px 16px;">
<thead>
<tr bgcolor="#CCCCCC">
<th style="text-align:center">Periode</th>
<th style="text-align:center">Pejabat</th>
<th style="text-align:center">Point</th>
</tr>
</thead>
<tr>
<?php 
for($i=1;$i<=12;$i++){$b = 'b'.$i;
	$pj = mysqli_query($conn, "SELECT * FROM db_pejabat_unit where tahun='$thn1' and estate='$unit'  ");
	while ($f = mysqli_fetch_array($pj)){ $nik = $f[$b];}
	$nm = mysqli_query($conn, "SELECT * FROM db_pejabat where nik='$nik' ");
	if(mysqli_num_rows($nm)==0){$pejabat='';}else{while ($f2 = mysqli_fetch_array($nm)){ $pejabat = $f2['nama'];} }

	switch ($i) {
		case 1 : {$bln = 'Januari'; }break;
		case 2 : { $bln = 'Februari'; }break;
		case 3 : { $bln = 'Maret'; }break;
		case 4 : { $bln = 'April'; }break;
		case 5 : { $bln = 'Mei'; }break;
		case 6 : { $bln = "Juni"; }break;
		case 7 : { $bln = 'Juli'; }break;
		case 8 : { $bln = 'Agustus'; }break;
		case 9 : { $bln = 'September'; }break;
		case 10 : { $bln = 'Oktober'; }break;
		case 11 : { $bln = 'November'; }break;
		case 12 : { $bln = 'Desember'; }break;
	}
	if($sts == 'perf'){$db='db_work_quality_bln';}else{$db='db_mutubuah_bln';}
	$ls = mysqli_query($conn, "SELECT SUM(CASE WHEN tahun='$thn1' and id_detail='$ket' and estate='$unit' THEN $b ELSE 0 END) AS pin FROM $db ");								 
	while ($f = mysqli_fetch_array($ls)){ $point = $f['pin']; }
	if($sts == 'perf'){
		if($point>0 && $point<=50){$wb0 = $merah; $wf0 = $putih;}//Poor // Merah
		elseif($point>50 && $point<=70){$wb0 = $kuning; $wf0 = $hitam;}//Fair // Kuning
		elseif($point>70 && $point<=80){$wb0 = $lime; $wf0 = $hitam;}//Satisfactory // Kuning Tua
		elseif($point>80 && $point<=90){$wb0 = $hijau; $wf0 = $hitam;}//Good // Biru
		elseif($point>90 && $point<=1000){$wb0 = $biru; $wf0 = $putih;}//Excellent // Hijau	
		else{$wb0 = ''; $wf0 = $hitam;}	
	} 
	if($sts == 'ffb'){
		if($point>0 && $point>$poor1 and $point<=$poor2 ){$wf0 = '#FFF'; $wb0 = $merah;}
        elseif($point>0 && $point>$sati1 && $point<=$sati2 ){$wf0 = '#000'; $wb0 = $lime;}
        elseif($point>0 && $point>$fair1 && $point<=$fair2 ){$wf0 = '#000'; $wb0 = $kuning;}
        elseif($point>0 && $point>$good1 && $point<=$good2 ){$wf0 = '#000'; $wb0 = $hijau;}
        else{$wf0 = '#FFF'; $wb0 = '';}	
	}

	if($i==$bln1){$bg = '#FF9';}else{$bg='';}		
	?>
	<td style="background:<?php echo $bg ?>;text-align:center"><?php echo $bln; ?></td>
	<td style="background:<?php echo $bg ?>;text-align:left"><?php echo str_replace("!","'",$pejabat) ?></td>
	<td style="background:<?php echo $bg ?>;text-align:center;background:<?php if($point==0){echo '';}else{echo $wb0;} ?>;color:<?php echo $wf0 ?>">
	<?php if($point==0){echo '';}else{echo number_format($point,2);} ?></td>
	</tr>
	<?php 
} ?>
</table>