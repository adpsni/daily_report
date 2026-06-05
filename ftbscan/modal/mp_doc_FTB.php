<?php include '../fnc_leadtime.php'; include '../conn.php'; 
if($_POST['rowid']){
$id = $_POST['rowid'];
$usr = $_POST['usr'];
$query2 = mysqli_query($conn,"select * From db_file_ftb where id='$id' ");
while ($buff2 = mysqli_fetch_array($query2)){ echo 'Keterangan '.$buff2['dokumen_have'].' : <strong>'.$buff2['doc_text'].'</strong>'; } }
?>        
<table id="example2" class="table-hover table-bordered" width="100%">
<thead class="text-uppercase bg-primary">
<tr class="text-uppercase bg-primary text-white">
<th style="text-align:center" rowspan="2">No</th>
<th style="text-align:center" colspan="2">Pengirim</th>
<th style="text-align:center" colspan="5">Penerima</th>
<th style="text-align:center" rowspan="2">Lead<br>time</th>
<tr class="text-uppercase bg-primary text-white">
<th style="text-align:center">Dept</th>
<th style="text-align:center">Tgl</th>
<th style="text-align:center">Dept</th>
<th style="text-align:center">Tgl Terima</th>
<th style="text-align:center">Nama</th>
<th style="text-align:center">Tgl Kirim</th>
<th style="text-align:center">Keterangan Kirim</th>
</tr>
</thead>
<tbody>
<?php
if($_POST['rowid']){
$no = 0;
$query = mysqli_query($conn,"select * From db_file_proses_ftb where id='$id' and dokumen_have='$usr' order by abjad ASC ");
while ($buff = mysqli_fetch_array($query)){
$noid = $buff['id'];
$No_doc = $buff['No_doc'];
$oleh_unit = $buff['oleh_unit'];
$tgl_krm_user = $buff['tgl_krm_user'];
$tjn = $buff['tjn'];
$status_krm = $buff['status'];
$kali_proses = $buff['kali_proses'];
$tgl_trm1 = $buff['tgl_trm'];
$tgl_krm1 = $buff['tgl_krm'];

$alasan_kembali = mysqli_num_rows(mysqli_query($conn, "select * From db_alasan_ftb_kembali where id='$noid' and kali_proses='$kali_proses' "));

$max_kp = $kali_proses+1;
$max_tgl = max($tgl_trm1,$tgl_krm1,$tgl_krm_user);

if($kali_proses == 1){$min = 1; }else{$min = $kali_proses-1;}
$prg = mysqli_query($conn,"select * From db_file_proses_ftb where id='$id' and dokumen_have='$usr' and kali_proses='$max_kp' ");
while ($rg = mysqli_fetch_array($prg)){$tgl_trm_next = $rg['tgl_trm']; }
if(mysqli_num_rows($prg)>0){$tgl_trm2 = $tgl_trm_next; 
}else{$tgl_trm2 = $max_tgl;}//date('d/m/Y'); }

	
$tgl0 = tgl(str_replace('-','/',substr($tgl_krm_user,0,10)));
$tgl1 = tgl(str_replace('-','/',substr($tgl_trm1,0,10)));	
$tgl2 = tgl(str_replace('-','/',substr($tgl_krm1,0,10)));
$tgl3 = tgl(str_replace('-','/',substr($tgl_trm2,0,10)));
$tgl_min = min($tgl0,$tgl1,$tgl2,$tgl3);
$tgl4 = tgl(date('d/m/Y'));

if($kali_proses==1 and $tgl1==0 and $tgl2==0){
	$d = ($tgl4-$tgl0).' | 0';
}elseif($kali_proses==1 and $tgl1>0 and $tgl2==0){
	$d = ($tgl1-$tgl0).' | '.($tgl4-$tgl1);
}elseif($kali_proses==1 and $tgl1>0 and $tgl3>0){	
	$d = ($tgl1-$tgl0).' | '.($tgl3-$tgl1);
}else{
	if($tgl1>0 and $tgl3>0){$d = $tgl3-$tgl1;}
	elseif($tgl3==0 and $tgl1>0 and $tgl2>0){$d = $tgl2-$tgl1;}	
	else{$d=0;}
	}	

if($oleh_unit=='REGION' and $tjn<>'FINANCIAL'){
$fnt = '#F00';	
}elseif($oleh_unit=='FINANCIAL' and $tjn=='REGION'){
$fnt = '#F00';	
}elseif($oleh_unit=='ACCOUNTING' and $tjn=='FINANCIAL'){
$fnt = '#F00';	
}elseif($oleh_unit=='TREASURY' and $tjn=='ACCOUNTING'){
$fnt = '#F00';	
}else{ $fnt = '#000'; }

$tbh2 = mysqli_query($conn,"select * From db_file_proses_ftb where id='$id' and kali_proses='$kali_proses' ");
while ($buff2 = mysqli_fetch_array($tbh2)){
$nama_trm = $buff2['nama_trm'];
$ket_trm = $buff2['ket_trm'];
$ket_krmkbl = $buff2['ket_krmkbl'];
}
if($tgl_trm1=='' or $tgl_krm1==''){$ket_krmkbl='';}else{$ket_krmkbl=$ket_krmkbl;}
$qtampil = mysqli_query($conn,"select * From db_file_ftb where id='$id' ");
while ($btpl = mysqli_fetch_array($qtampil)){
$kelompok = $btpl['kelompok'];
$doc_text = $btpl['doc_text'];
$nominal = $btpl['nominal'];	 }
$no++; ?>
<tr style="font-size:14px">
<td style="text-align:center;color:<?php echo $fnt; ?>"><?php echo $no; ?></td> 
<td style="text-align:left;color:<?php echo $fnt; ?>"><?php echo $oleh_unit; ?></td>
<td style="text-align:center;color:<?php echo $fnt; ?>;width:100px"><?php echo substr($tgl_krm_user,0,10); ?></td>
<td style="text-align:left;color:#009"><?php echo $tjn; ?></td>  
<td style="text-align:center;color:<?php echo $fnt; ?>;width:100px"><?php echo substr($tgl_trm1,0,10); ?></td> 
<td style="text-align:left;color:<?php echo $fnt; ?>"><?php echo ke_petik($nama_trm); ?></td> 
<td style="text-align:center;color:<?php echo $fnt; ?>;width:100px"><?php echo substr($tgl_krm1,0,10); ?></td> 
<td style="text-align:left;color:<?php echo $fnt; ?>">
<?php if($alasan_kembali>0){ ?>
      <table id="tableku" border="none" width="100%">
        <tr style="border: none;">
        <?php $n=1;
		$dtl = mysqli_query($conn, "select * From db_alasan_ftb_kembali where id='$noid' and kali_proses='$kali_proses' ");
		while ($rw = mysqli_fetch_array($dtl)){
		?>
          <td style="width:20px; text-align:center;border: none;"><?php echo $n++ ?></td>
          <td style="border: none;"><?php echo $rw['alasan'] ?></td>
        </tr>
        <?php } ?>
      </table>
<?php }else{ echo ke_petik($ket_krmkbl); } ?>      
<?php //if($alasan_kembali>0){echo '<a href="" >View<span class="badge bg-danger badge-number" style="margin-left:10px">'.$alasan_kembali.'</span> Comment Returned</a>';
//}else{echo ke_petik($ket_krmkbl);} ?>
</td> 
<td style="text-align:center;color:<?php echo $fnt; ?>"><?php echo $d; ?></td>
</tr>
<?php } } 
$qB = mysqli_query($conn,"select * From db_file_proses_ftb where id='$id' and dokumen_have='$usr' and tjn='TREASURY' and status='BAYAR'  ");
$qk = mysqli_query($conn,"select min(tgl_krm_user) as min_krm From db_file_proses_ftb where id='$id' and dokumen_have='$usr'  ");
while ($bk = mysqli_fetch_array($qk)){$min_krm = $bk['min_krm'];} 
$qm = mysqli_query($conn,"select max(tgl_trm) as max_trm, max(tgl_krm) as max_krm From db_file_proses_ftb where id='$id' and dokumen_have='$usr'  ");
while ($bm = mysqli_fetch_array($qm)){$max_trm = $bm['max_trm']; $max_krm = $bm['max_krm'];}
if(tgl(date('d/m/Y')) <> max($max_trm,$max_krm) and mysqli_num_rows($qB)== 0 ){
	$max_data = tgl(date('d/m/Y'));
}else{
	$max_data = max($max_trm,$max_krm);}
$min_data = tgl(str_replace('-','/',substr($min_krm,0,10)));
$max_data = tgl(str_replace('-','/',substr($max_data,0,10))); ?>
<td colspan="8" style="background:#C6FFC6">LEAD TIME</td> 
<td style="text-align:center;background:#C6FFC6"><?php echo $max_data-$min_data; ?></td> 
</tbody>
</table>