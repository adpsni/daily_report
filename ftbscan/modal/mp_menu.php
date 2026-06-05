<?php include '../fnc_leadtime.php';
include '../conn.php'; ?>        

<table id="example2" class="table-hover table-bordered" width="100%">
<thead class="text-uppercase bg-primary">
<tr class="text-white">
<th style="text-align:center" rowspan="2">No Urut</th>
<th style="text-align:center" rowspan="2">Unit/Dept</th>
<th style="text-align:center" rowspan="2">Total Dokumen</th>
<th style="text-align:center" colspan="5">Posisi Dokumen</th>
<th style="text-align:center" colspan="3">Keterangan Dokumen</th>
<tr class="text-white">
<th style="text-align:center">Unit</th>
<th style="text-align:center">Region</th>
<th style="text-align:center">Financial</th>
<th style="text-align:center">Acounting</th>
<th style="text-align:center">Treasury</th>
<th style="text-align:center">Progres</th>
<th style="text-align:center">Clear</th>
<th style="text-align:center">Reject</th>

</tr>
</thead>
<tbody>
<?php
if($_POST['rowid']){
$id = $_POST['rowid'];
$usr = $_POST['usr'];

if($akses == 'CREATE' and substr($user_name,0,3) == 'FTB' ){
$ks = "='$user_name'";  }else{$ks = ">''"; }

//$qrg = mysqli_query($conn,"SELECT * from db_file_proses_ftb   ");
	$no = 0;
    $qs = mysqli_query($conn,"select * from db_file_proses_ftb where dokumen_have".$ks." group by dokumen_have");
	while ($qsb = mysqli_fetch_array($qs)) { 
	$dept = $qsb['dokumen_have'];
$qtt = mysqli_query($conn,"SELECT * from db_file_ftb where oleh_unit='$dept' and bayar='' ");
	$rtt = mysqli_num_rows($qtt);	
$qtr = mysqli_query($conn,"SELECT * from db_file_ftb where oleh_unit='$dept' and bayar>'' ");
	$clr = mysqli_num_rows($qtr);
		
$qun = mysqli_query($conn,"select * From db_file_proses_ftb where kelompok='$usr' and dokumen_have='$dept' and 
	tjn<>'REGION' and tjn<>'FINANCIAL' and tjn<>'ACCOUNTING' and tjn<>'TREASURY'
	and kali_proses<>'1' and tgl_krm='' and status<>'REJECT' group by No_doc ");
	$run = mysqli_num_rows($qun);	
$qrg = mysqli_query($conn,"SELECT * from db_file_proses_ftb where tjn='REGION' and kelompok='$usr' and dokumen_have='$dept' and tgl_krm='' and status<>'REJECT'  ");
	$rgn = mysqli_num_rows($qrg);
$qfn = mysqli_query($conn,"SELECT * from db_file_proses_ftb where tjn='FINANCIAL' and kelompok='$usr' and dokumen_have='$dept' and tgl_krm='' and status<>'REJECT' ");
	$rfn = mysqli_num_rows($qfn);
$qac = mysqli_query($conn,"SELECT * from db_file_proses_ftb where tjn='ACCOUNTING' and kelompok='$usr' and dokumen_have='$dept' and tgl_krm='' and status<>'REJECT' ");
	$rac = mysqli_num_rows($qac);
$qtr = mysqli_query($conn,"SELECT * from db_file_proses_ftb where tjn='TREASURY' and kelompok='$usr' and dokumen_have='$dept' and tgl_krm='' and status<>'REJECT' ");
	$rtr = mysqli_num_rows($qtr);
$qjk = mysqli_query($conn,"select * From db_file_proses_ftb where kelompok='$usr' and dokumen_have='$dept' and tjn='REGION' and status='REJECT' ");
$rjk = mysqli_num_rows($qjk);
$op = $run + $rgn + $rfn + $rac + $rtr ;
$no++	
	?>	
<tr class="detail" r1="<?php echo $dept ?>" r2="<?php echo $usr ?>" onclick="OpenInNewTab();" style="cursor:pointer" >     
<td style="text-align:center; width:30"><?php echo $no; ?></td>  
<td style="text-align:center; width:60"><?php echo $dept; ?></td>    
<td style="text-align:right; width:60"><?php if($rtt==0){echo '';}else{echo $rtt;} ?></td>
<td style="text-align:right; width:60"><?php if($run==0){echo '';}else{echo $run;} ?></td>
<td style="text-align:right; width:60"><?php if($rgn==0){echo '';}else{echo $rgn;} ?></td>
<td style="text-align:right; width:60"><?php if($rfn==0){echo '';}else{echo $rfn;} ?></td>
<td style="text-align:right; width:60"><?php if($rac==0){echo '';}else{echo $rac;} ?></td>
<td style="text-align:right; width:60"><?php if($rtr==0){echo '';}else{echo $rtr;} ?></td>
<td style="text-align:right; width:60"><?php if($op==0){echo '';}else{echo $op;} ?></td>
<td style="text-align:right; width:60"><?php if($clr==0){echo '';}else{echo $clr;}//if(($rtt-$op-$rjk)==0){echo '-';}else{echo $rtt-$op-$rjk;} ?></td>
<td style="text-align:right; width:60"><?php if($rjk==0){echo '';}else{echo $rjk;} ?></td>
</tr>
<?php } } ?>
</tbody>
</table>