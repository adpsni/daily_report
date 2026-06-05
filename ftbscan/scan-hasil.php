<?php include 'header.php'; include 'fnc_leadtime.php'; ?>
<link rel="stylesheet" type="text/css" href="assets_ms/css/datatables.min.css"/>
<script type="text/javascript" src="assets_ms/js/datatables.min.js"></script> 
                                             
<style>
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }	
</style>

<main id="main" class="main">
<div class="pagetitle"></div>

<section class="section">
<div class="row">

<div class="col-lg-9">
<div class="card">
<div class="card-body">
<h5 class="card-title" style="text-align:center">Hasil Scan [<?php echo $_POST['noid']; ?>]</h5>

<?php
if(isset($_POST['noid'])){
	$noid = $_POST['noid'];
	$pengguna = $_SESSION['namalengkap'];
	$kode = $_SESSION['id'];
	$username = $_SESSION['username'];
	$status = $_SESSION['status'];

	if(substr($kode,0,1) == 1){$ks2 = " (ket_proses='BELUM DITERIMA' OR ket_proses='BELUM DIKIRIM') ";}else{$ks2 = " (ket_proses='BELUM DITERIMA' OR ket_proses='BELUM DIKIRIM') ";}
	if($status == 'CREATE' and substr($username,0,3) == 'FTB' ){$ks = " dokumen_have='$pengguna' "; }else{$ks = " dokumen_have>'' ";}
		if($status == 'CREATE' and substr($username,0,3) == 'FTB' ){
			$query = mysqli_query($conn,"select 
			max(kali_proses) as kali_proses,No_doc,oleh_unit,tgl_krm_user,tjn,status,kali_proses,ket_proses,dokumen_have,ket_krm,kelompok,nama_trm,ket_trm,ket_krmkbl 
			From db_file_proses_ftb where  
			(dokumen_have='$pengguna' AND oleh_unit='$pengguna' AND tjn='REGION' AND ket_proses='BELUM DITERIMA') OR
			(dokumen_have='$pengguna' AND oleh_unit='REGION' AND tjn='$pengguna' AND status='BALIK' AND (ket_proses='BELUM DITERIMA' or ket_proses='BELUM DIKIRIM') )
			order by No_doc ");
		}else{
			$query = mysqli_query($conn,"select 
			max(kali_proses) as kali_proses,No_doc,oleh_unit,tgl_krm_user,tjn,status,kali_proses,ket_proses,dokumen_have,ket_krm,kelompok,nama_trm,ket_trm,ket_krmkbl
			From db_file_proses_ftb where dokumen_have>'' and tjn='$pengguna' 
			and (ket_proses='BELUM DITERIMA' OR ket_proses='BELUM DIKIRIM') order by No_doc ");
		}
	while ($f = mysqli_fetch_array($query)){ 
	$No_doc2 = $f['No_doc'];
	$oleh_unit2 = $f['oleh_unit'];
	$tgl_krm_user2 = $f['tgl_krm_user'];
	$tjn2 = $f['tjn'];
	$status_krm2 = $f['status'];
	$kali_proses2 = $f['kali_proses'];
	$ket_proses2 = $f['ket_proses'];
	$dokumen_have2 = $f['dokumen_have'];
	$ket_krm2 = $f['ket_krm'];
	$kelompok2 = $f['kelompok'];
	$nama_trm2 = $f['nama_trm'];
	$ket_trm2 = $f['ket_trm'];
	$ket_krmkbl2 = $f['ket_krmkbl'];

	$query2 = mysqli_query($conn,"select * From db_file_ftb where id='$noid' ");
	while ($r = mysqli_fetch_array($query2)){ 
	$dokumen_have = $r['oleh_unit']; 
	$doc_text2 = $r['doc_text'];
	$nominal2 = $r['nominal'];
	echo 'Dokumen '.$r['oleh_unit'].' : <strong>'.$r['doc_text'].'</strong>'; }

	//if($tgl_trm1=='' or $tgl_krm1==''){$ket_krmkbl='';}else{$ket_krmkbl=$ket_krmkbl;}

		//$id_tbh = mysqli_query($conn, "select * From db_file_proses_ftb where id='$noid' ");
		//$terakhir = mysqli_num_rows($id_tbh);
		//$id_proses = mysqli_num_rows($id_tbh)+1;
		
	//$max_kp = $kali_proses+1;
	//$max_tgl = max($tgl_trm1,$tgl_krm1,$tgl_krm_user);

	//if($kali_proses == 1){$min = 1; }else{$min = $kali_proses-1;}
	//$prg = mysqli_query($conn,"select * From db_file_proses_ftb where id='$id' and dokumen_have='$usr' and kali_proses='$max_kp' ");
	//while ($rg = mysqli_fetch_array($prg)){$tgl_trm_next = $rg['tgl_trm']; }
	//if(mysqli_num_rows($prg)>0){$tgl_trm2 = $tgl_trm_next; 
	//}else{$tgl_trm2 = $max_tgl;}

		$ttd = mysqli_query($conn,"select * From ttd_region where id='$noid' ");
		if(mysqli_num_rows($ttd)==0){
			$tmk_hrd2=''; $tkk_hrd2=''; $tmk_ktu2=''; $tkk_ktu2=''; $tmk_ac2=''; $tkk_ac2=''; $tmk_rh2=''; $tkk_rh2='';
			$ket_hrd2='';$ket_ktu2='';$ket_ac2='';$ket_rh2='';
		}else{
			while ($r = mysqli_fetch_array($ttd)){
				$ket_hrd2=$r['ket_hrd'];$ket_ktu2=$r['ket_ktu'];$ket_ac2=$r['ket_ac'];$ket_rh2=$r['ket_rh'];
				if(substr($r['tmk_hrd'],0,4)=='0000'){$tmk_hrd2='';}else{$tmk_hrd2=date("d-m-Y", strtotime($r['tmk_hrd']));} 
				if(substr($r['tkk_hrd'],0,4)=='0000'){$tkk_hrd2='';}else{$tkk_hrd2=date("d-m-Y", strtotime($r['tkk_hrd']));}
				if(substr($r['tmk_ktu'],0,4)=='0000'){$tmk_ktu2='';}else{$tmk_ktu2=date("d-m-Y", strtotime($r['tmk_ktu']));} 
				if(substr($r['tkk_ktu'],0,4)=='0000'){$tkk_ktu2='';}else{$tkk_ktu2=date("d-m-Y", strtotime($r['tkk_ktu']));}
				if(substr($r['tmk_ac'],0,4)=='0000'){$tmk_ac2='';}else{$tmk_ac2=date("d-m-Y", strtotime($r['tmk_ac']));} 
				if(substr($r['tkk_ac'],0,4)=='0000'){$tkk_ac2='';}else{$tkk_ac2=date("d-m-Y", strtotime($r['tkk_ac']));}
				if(substr($r['tmk_rh'],0,4)=='0000'){$tmk_rh2='';}else{$tmk_rh2=date("d-m-Y", strtotime($r['tmk_rh']));} 
				if(substr($r['tkk_rh'],0,4)=='0000'){$tkk_rh2='';}else{$tkk_rh2=date("d-m-Y", strtotime($r['tkk_rh']));}  
			} 
		}



		$nik_staff = substr($No_doc2,0,6);
		$qnst = mysqli_query($conn,"select * From db_kary where left(nik,6)='$nik_staff' ");
		while ($bst = mysqli_fetch_array($qnst)){$nama_staff2 = $bst['nama']; } 

		$qnst = mysqli_query($conn,"select * From db_kel_dokumen where ID='$kelompok2' ");
		while ($bst = mysqli_fetch_array($qnst)){$kelompok_detail2 = $bst['Kelompok']; } 
			
		if($tjn2 == $pengguna and $ket_proses2 == 'BELUM DITERIMA' ){
		$frm = '#MyUlang'; $bk = '#F9F';  $fn = '#F00';
		}elseif($tjn2 == $pengguna and $ket_proses2 == 'BELUM DIKIRIM' ){
		$frm = '#MyUlang'; $bk = '#FF9'; $fn = '#00F'; 	
		}elseif($tjn2 == 'REGION' and ($ket_proses2 == 'BELUM DITERIMA' or $ket_proses2 == 'BELUM DIKIRIM') ) { $frm = ''; $bk = '#0FF'; $fn = '#999'; }	
	}
	//=========================================================
	?>    
	<div class="table-responsive">     
	<table id="example" class="table-hover table-bordered" width="100%" style="font-size:9px">
	<thead class="text-uppercase bg-primary">
	<tr class="text-uppercase bg-primary text-white">
	<th style="position:sticky;left:0;z-index:3;text-align:center" rowspan="2">No</th>
	<th style="position:sticky;left:0;z-index:3;text-align:center" colspan="2">Pengirim</th>
	<th style="text-align:center" colspan="5">Penerima</th>
	<th style="text-align:center" rowspan="2">Lead<br>time</th>
	<tr class="text-uppercase bg-primary text-white">
	<th style="text-align:center">Dept</th>
	<th style="text-align:center;width:100px">Tgl</th>
	<th style="text-align:center">Dept</th>
	<th style="text-align:center;width:100px">Tgl Terima</th>
	<th style="text-align:center">Nama</th>
	<th style="text-align:center;width:100px">Tgl Kirim</th>
	<th style="text-align:center">Keterangan Kirim</th>
	</tr>
	</thead>
	<tbody>
	<?php
	$no = 0;
	$query = mysqli_query($conn,"select * From db_file_proses_ftb where id='$noid' and dokumen_have='$dokumen_have2' order by abjad ASC ");
	while ($buff = mysqli_fetch_array($query)){
	//$noid = $buff['id'];
	//$No_doc = $buff['No_doc'];
	//$oleh_unit = $buff['oleh_unit'];
	$tgl_krm_user = $buff['tgl_krm_user'];
	$tjn = $buff['tjn'];
	//$status_krm = $buff['status'];
	$ket_proses = $buff['ket_proses'];
	$dokumen_have = $buff['dokumen_have'];
	$ket_krm = $buff['ket_krm'];
	$tgl_trm1 = $buff['tgl_trm'];
	$tgl_krm1 = $buff['tgl_krm'];
	if($oleh_unit==$pengguna or $tjn==$pengguna){$biru='#FFC';}else{$biru='';}
	$alasan_kembali = mysqli_num_rows(mysqli_query($conn, "select * From db_alasan_ftb_kembali where id='$noid' and kali_proses='$kali_proses' "));

		$id_tbh = mysqli_query($conn, "select * From db_file_proses_ftb where id='$noid' ");
		$terakhir = mysqli_num_rows($id_tbh);
		$id_proses = mysqli_num_rows($id_tbh)+1;
		
	$max_kp = $kali_proses+1;
	$max_tgl = max($tgl_trm1,$tgl_krm1,$tgl_krm_user);

	if($kali_proses == 1){$min = 1; }else{$min = $kali_proses-1;}
	$prg = mysqli_query($conn,"select * From db_file_proses_ftb where id='$noid' and dokumen_have='$dokumen_have' and kali_proses='$max_kp' ");
	while ($rg = mysqli_fetch_array($prg)){$tgl_trm_next = $rg['tgl_trm']; }
	if(mysqli_num_rows($prg)>0){$tgl_trm2 = $tgl_trm_next; 
	}else{$tgl_trm2 = $max_tgl;}

		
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
			
	$no++; 

	?>
	<tr style="font-size:9px">
	<td class="td" style="position:sticky; left: 0; z-index: 2;text-align:center;background:<?php echo $biru ?>;color:<?php echo $fnt; ?>"><?php echo $no; ?></td> 
	<td class="td" style="position:sticky; left: 0; z-index: 2;text-align:left;background:<?php echo $biru ?>;color:<?php echo $fnt; ?>"><?php echo $oleh_unit; ?></td>
	<td class="td" style="position:sticky; left: 0; z-index: 2;text-align:center;background:<?php echo $biru ?>;color:<?php echo $fnt; ?>;width:100%"><?php echo substr($tgl_krm_user,0,10); ?></td>
	<td class="td" style="text-align:left;background:<?php echo $biru ?>;color:#009"><?php echo $tjn; ?></td>  
	<td class="td" style="text-align:center;background:<?php echo $biru ?>;color:<?php echo $fnt; ?>;width:100%"><?php echo substr($tgl_trm1,0,10); ?></td> 
	<td class="td" style="text-align:left;background:<?php echo $biru ?>;color:<?php echo $fnt; ?>"><?php echo ke_petik($nama_trm); ?></td> 
	<td class="td" style="text-align:center;background:<?php echo $biru ?>;color:<?php echo $fnt; ?>;width:100%"><?php echo substr($tgl_krm1,0,10); ?></td> 
	<td class="td" style="text-align:left;background:<?php echo $biru ?>;color:<?php echo $fnt; ?>">
	<?php if($alasan_kembali>0){ ?>
		<table id="tableku" border="none" width="100%">
			<tr style="border: none;background:<?php echo $biru ?>;">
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
	</td> 
	<td class="td" style="text-align:center;background:<?php echo $biru ?>;color:<?php echo $fnt; ?>"><?php echo $d; ?></td>
	</tr>
	<?php }  
	$qB = mysqli_query($conn,"select * From db_file_proses_ftb where id='$noid' and dokumen_have='$dokumen_have' and tjn='TREASURY' and status='BAYAR'  ");
	$qk = mysqli_query($conn,"select min(tgl_krm_user) as min_krm From db_file_proses_ftb where id='$noid' and dokumen_have='$dokumen_have'  ");
	while ($bk = mysqli_fetch_array($qk)){$min_krm = $bk['min_krm'];} 
	$qm = mysqli_query($conn,"select max(tgl_trm) as max_trm, max(tgl_krm) as max_krm From db_file_proses_ftb where id='$noid' and dokumen_have='$dokumen_have'  ");
	while ($bm = mysqli_fetch_array($qm)){$max_trm = $bm['max_trm']; $max_krm = $bm['max_krm'];}
	if(tgl(date('d/m/Y')) <> max($max_trm,$max_krm) and mysqli_num_rows($qB)== 0 ){
		$max_data = tgl(date('d/m/Y'));
	}else{
		$max_data = max($max_trm,$max_krm);}
	$min_data = tgl(str_replace('-','/',substr($min_krm,0,10)));
	$max_data = tgl(str_replace('-','/',substr($max_data,0,10))); ?>
	<td class="td" style="background:#C6FFC6"></td>
	<td class="td" style="background:#C6FFC6"></td>
	<td class="td" style="background:#C6FFC6"></td>
	<td class="td" colspan="5" style="background:#C6FFC6">LEAD TIME</td> 
	<td class="td" style="text-align:center;background:#C6FFC6"><?php echo $max_data-$min_data; ?></td> 
	</tbody>
	</table>
	<hr>
	<a href="javascript:void()" data-bs-toggle="modal" data-bs-target="<?php echo $frm; ?>"
	class="btn btn-success" onclick="sebelum_proses('
	<?php echo  
	$id." ','".
	$No_doc2." ','".
	ke_petik($doc_text2)." ','". 
	$oleh_unit2." ','".
	$tgl_krm_user2." ','".
	$tjn2." ','".
	$kelompok2." ','".
	$status_krm2." ','".
	$ket_proses2." ','".
	$id_proses2." ','".  
	$nominal2." ','".
	$nama_staff2." ','".
	$kelompok_detail2." ','". 
	$terakhir2." ','".
	ke_petik($nama_trm2)." ','".
	ke_petik($ket_trm2)." ','".
	ke_petik($ket_krm2)." ','".
	$usr." ','".
	$ket_hrd2." ','".
	$ket_ktu2." ','". 
	$ket_ac2." ','".
	$ket_rh2." ','".
	mysqli_num_rows($ttd2)." ','".
	$tmk_hrd2." ','".
	$tkk_hrd2." ','". 
	$tmk_ktu2." ','".
	$tkk_ktu2." ','".
	$tmk_ac2." ','". 
	$tkk_ac2." ','".
	$tmk_rh2." ','". 
	$tkk_rh2." ','". 
	$pengguna
		?>')">Proses Data</a>    

	</div>
	<?php 
} ?>        
</div></div></div>
</div></section> 

<!-- KIRIM ULANG DOKUMEN FTB ---------------------------------------------------->
<div class="modal fade" id="MyUlang" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
    <h4 class="modal-title" id="lbl_krm1" name="lbl_krm1"></h4>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button>
    </div>
<div class="modal-body">

<form class="row g-3" id="submit_form" data-toggle="validator" method="GET">
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">ID</label>
<div class="col-sm-9">
<input type="text" name="id3" id="id3" style="font-size:16px" class="form-control" required readonly/>
</div></div>
    
<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Nomor Dokumen</label>
<div class="col-sm-9">
<input type="text" name="No_doc3" id="No_doc3" class="form-control" required readonly/>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Nama Pemohon</label>
<div class="col-sm-9">
<input type="text" name="nama_staff" id="nama_staff" class="form-control" readonly/>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Text Header</label>
<div class="col-sm-9">
<textarea class="form-control" id="doc_text3" name="doc_text3" style="height:60px" readonly/></textarea>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Kode</label>
<div class="col-sm-9">
<select name="kelompok3" id="kelompok3" class="form-control" readonly>
</select>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Kelompok</label>
<div class="col-sm-9">
<input type="text" name="kelompok_detail3" id="kelompok_detail3" class="form-control" readonly/>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Unit Pengirim</label>
<div class="col-sm-9">
<input type="text" name="oleh_unit3" id="oleh_unit3" class="form-control" readonly/>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Tgl Kirim</label>
<div class="col-sm-9">
<input type='text' class="form-control" id="tgl_krm3" name="tgl_krm3" value="<?php echo date('d-m-Y H:i:s'); ?>" readonly/>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Unit Penerima</label>
<div class="col-sm-9">
<select name="tjn3" id="tjn3" class="form-select" required>
</select>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Status</label>
<div class="col-sm-9">
<input type="text" name="status_dokumen3" id="status_dokumen3" class="form-control" style="text-align:left" readonly>
</select>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Dokumen Have</label>
<div class="col-sm-9">
<input type='text' class="form-control" id="dokumen_have3" name="dokumen_have3" readonly/>	
</select>
</div></div>

<div class="row mb-3">
<label for="id" class="col-sm-2 col-form-label">Keterangan Pengirim</label>
<div class="col-sm-9">
<textarea class="form-control" id="alasan31" name="alasa31" style="height:60px" value="" readonly/></textarea>
</select>
</div></div>

<div class="form-group" id="01_alasan_dikembalikan" >

<div class="row form-group">
<div class="col col-md-8">
<div class="form-floating">
<textarea class="form-control" id="alasan3" name="alasan3" onFocus="startCalc();" onBlur="stopCalc();" style="background:#FFC;height:60px" required/></textarea>
<input type='hidden' class="form-control" id="penerimaDANalasan" name="penerimaDANalasan" />
<label for="floating" id="notes"></label>
</div></div>

<div class="col col-md-4">
<div class="form-floating">
<input class="form-control currency" id="bayar3" name="bayar3" onFocus="startCalc();" onBlur="stopCalc();" style="text-align:right"/>
<input type='hidden' class="form-control" id="bayar32" name="bayar32" style="text-align:right" readonly/>
<input type='hidden' class="form-control" id="bayar30" name="bayar30" readonly/>
<input type='hidden' class="form-control" id="bayar31" name="bayar31" readonly/>
<input type="hidden" name="type" id="type" value="ulg" class="form-control"/>
<input type='hidden' class="form-control" id="status3" name="status3" readonly/>
<input type="hidden" class="form-control" name="ket_kirim3" id="ket_kirim3" readonly>
<input type='hidden' class="form-control" id="id_krm3" name="id_krm3" readonly/>
<input type='hidden' class="form-control" id="terakhir" name="terakhir" readonly/>
<input type='hidden' class="form-control" id="user_pengguna" name="user_pengguna" value="<?php echo $pengguna ?>" readonly/>
<label for="floating">Nominal (Rupiah)</label>
</div></div></div></div>


<div id="hanya_region">
	<hr>
    <input type='hidden' class="form-control" id="cek_ttd" name="cek_ttd" reqiured/>
    <input type='hidden' class="form-control" id="status_ttd" name="status_ttd" reqiured/>	
	<p><strong><u><div id="cek">* Ceklist tanda tangan
    <span id='update_ttd' name='update_ttd' style="margin-left:170px"><a class="btn btn-warning">Update TTD</a></span>
    </div></u></strong></p>

<div class="row form-group">
<div class="col col-md-12">
<label class="form-check-label" for="checkItem" style="vertical-align:middle;cursor:pointer">HRD</label>
<input class="form-check-input" style="margin-left:60px;vertical-align:middle;cursor:pointer" type="checkbox" id="ttd_hrd" name="ttd_hrd" value="HRD" onclick="cek_hrd()">
</div></div>
    <div class="row form-group">
    <div class="col col-md-6">
        <div class="row mb-3">
        <label for="id" class="col-sm-2 col-form-label">Tgl Masuk | HRD</label>
        <div class="col-sm-9">
        <input type="text" name="tmk_hrd" id="tmk_hrd" class="form-select" maxlength="10" onFocus="startCalc();" onBlur="stopCalc();" onchange="stopCalc();" readonly disabled />
        </div>
        </div>
    </div>
    <div class="col col-md-6">
        <div class="row mb-3">
        <label for="id" class="col-sm-2 col-form-label">Tgl Keluar | HRD</label>
        <div class="col-sm-9">
        <input type="text" name="tkk_hrd" id="tkk_hrd" class="form-select" maxlength="10" onFocus="startCalc();" onBlur="stopCalc();" onchange="stopCalc();" readonly disabled />
        </div>
        </div>
    </div></div>
    <hr>

<div class="row form-group">
<div class="col col-md-12">
<label class="form-check-label" for="checkItem2" style="vertical-align:middle;cursor:pointer">KTU</label>
<input class="form-check-input" style="margin-left:60px;vertical-align:middle;cursor:pointer" type="checkbox" id="ttd_ktu" name="ttd_ktu" value="KTU" onclick="cek_ktu()">
</div></div>		
    <div class="row form-group">
    <div class="col col-md-6">
        <div class="row mb-3">
        <label for="id" class="col-sm-2 col-form-label">Tgl Masuk | KTU</label>
        <div class="col-sm-9">
        <input type="text" name="tmk_ktu" id="tmk_ktu" class="form-select" maxlength="10" onFocus="startCalc();" onBlur="stopCalc();" onchange="stopCalc();" readonly disabled />
        </div>
        </div>
    </div>
    <div class="col col-md-6">
        <div class="row mb-3">
        <label for="id" class="col-sm-2 col-form-label">Tgl Keluar | KTU</label>
        <div class="col-sm-9">
        <input type="text" name="tkk_ktu" id="tkk_ktu" class="form-select" maxlength="10" onFocus="startCalc();" onBlur="stopCalc();" onchange="stopCalc();" readonly disabled />
        </div>
        </div>
    </div></div>
    <hr>

<div class="row form-group">
<div class="col col-md-12">
<label class="form-check-label" for="checkItem3" style="vertical-align:middle;cursor:pointer">AC</label>
<input class="form-check-input" style="margin-left:60px;vertical-align:middle;cursor:pointer" type="checkbox" id="ttd_ac" name="ttd_ac" value="AC" onclick="cek_ac()">
</div></div>
    <div class="row form-group">
    <div class="col col-md-6">
        <div class="row mb-3">
        <label for="id" class="col-sm-2 col-form-label">Tgl Masuk | AC</label>
        <div class="col-sm-9">
        <input type="text" name="tmk_ac" id="tmk_ac" class="form-select" maxlength="10" onFocus="startCalc();" onBlur="stopCalc();" onchange="stopCalc();" readonly disabled />
        </div>
        </div>
    </div>
    <div class="col col-md-6">
        <div class="row mb-3">
        <label for="id" class="col-sm-2 col-form-label">Tgl Keluar | AC</label>
        <div class="col-sm-9">
        <input type="text" name="tkk_ac" id="tkk_ac" class="form-select" maxlength="10" onFocus="startCalc();" onBlur="stopCalc();" onchange="stopCalc();" readonly disabled />
        </div>
        </div>
    </div></div>
    <hr>

<div class="row form-group">
<div class="col col-md-12">
<label class="form-check-label" for="checkItem3" style="vertical-align:middle;cursor:pointer">RH</label>
<input class="form-check-input" style="margin-left:60px;vertical-align:middle;cursor:pointer" type="checkbox" id="ttd_rh" name="ttd_rh" value="RH" onclick="cek_rh()">
</div></div>
    <div class="row form-group">
    <div class="col col-md-6">
        <div class="row mb-3">
        <label for="id" class="col-sm-2 col-form-label">Tgl Masuk | RH</label>
        <div class="col-sm-9">
        <input type="text" name="tmk_rh" id="tmk_rh" class="form-select" maxlength="10" onFocus="startCalc();" onBlur="stopCalc();" onchange="stopCalc();" readonly disabled />
        </div>
        </div>
    </div>
    <div class="col col-md-6">
        <div class="row mb-3">
        <label for="id" class="col-sm-2 col-form-label">Tgl Keluar | RH</label>
        <div class="col-sm-9">
        <input type="text" name="tkk_rh" id="tkk_rh" class="form-select" maxlength="10" onFocus="startCalc();" onBlur="stopCalc();" onchange="stopCalc();" readonly disabled />
        </div>
        </div>
    </div></div>
         
</div>
<script>
function cek_hrd() {
var ck = document.getElementById("ttd_hrd");
  if (ck.checked == true){  
    document.getElementById("cek_ttd").value = 1;
  } if(ck.checked == false){  
	 document.getElementById("cek_ttd").value = '';
  }
}
function cek_ktu() {
var ck = document.getElementById("ttd_ktu");
  if (ck.checked == true){  
    document.getElementById("cek_ttd").value = 1;
  } if(ck.checked == false){  
	 document.getElementById("cek_ttd").value = '';
  }
}
function cek_ac() {
var ck = document.getElementById("ttd_ac");
  if (ck.checked == true){  
    document.getElementById("cek_ttd").value = 1;
  } if(ck.checked == false){  
	 document.getElementById("cek_ttd").value = '';
  }
}
function cek_rh() {
var ck = document.getElementById("ttd_rh");
  if (ck.checked == true){  
    document.getElementById("cek_ttd").value = 1;
  } if(ck.checked == false){  
	 document.getElementById("cek_ttd").value = '';
  }
}
</script>
<!-- -->

<div class="row" id="10_alasan_dikembalikan" style="display:none">
<div class="col-lg-12">
<div class="card">
<div class="card-body">

    <div class="form-group">
    <div class="row form-group">
    <div class="col col-md-12">
    <div class="form-floating">
    <table width="100%">
    <td width="70px" style="text-align:right">Note 1 :</td><td>
    <textarea class="form-control" id="dikembalikan1" name="dikembalikan1" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 4em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(2)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh2" style="display:none">
    <td style="text-align:right">2 :</td><td>
    <textarea class="form-control" id="dikembalikan2" name="dikembalikan2" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(3)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh3" style="display:none">
    <td style="text-align:right">3 :</td><td>
    <textarea class="form-control" id="dikembalikan3" name="dikembalikan3" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(4)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh4" style="display:none">
    <td style="text-align:right">4 :</td><td>
    <textarea class="form-control" id="dikembalikan4" name="dikembalikan4" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(5)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh5" style="display:none">
    <td style="text-align:right">5 :</td><td>
    <textarea class="form-control" id="dikembalikan5" name="dikembalikan5" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(6)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh6" style="display:none">
    <td style="text-align:right">6 :</td><td>
    <textarea class="form-control" id="dikembalikan6" name="dikembalikan6" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(7)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh7" style="display:none">
    <td style="text-align:right">7 :</td><td>
    <textarea class="form-control" id="dikembalikan7" name="dikembalikan7" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(8)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh8" style="display:none">
    <td style="text-align:right">8 :</td><td>
    <textarea class="form-control" id="dikembalikan8" name="dikembalikan8" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(9)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh9" style="display:none">
    <td style="text-align:right">9 :</td><td>
    <textarea class="form-control" id="dikembalikan9" name="dikembalikan9" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(10)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh10" style="display:none">
    <td style="text-align:right">10 :</td><td>
    <textarea class="form-control" id="dikembalikan10" name="dikembalikan10" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 4em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(11)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh11" style="display:none">
    <td style="text-align:right">11 :</td><td>
    <textarea class="form-control" id="dikembalikan11" name="dikembalikan11" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(12)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh12" style="display:none">
    <td style="text-align:right">12 :</td><td>
    <textarea class="form-control" id="dikembalikan12" name="dikembalikan12" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(13)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh13" style="display:none">
    <td style="text-align:right">13 :</td><td>
    <textarea class="form-control" id="dikembalikan13" name="dikembalikan13" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(14)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh14" style="display:none">
    <td style="text-align:right">14 :</td><td>
    <textarea class="form-control" id="dikembalikan14" name="dikembalikan14" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(15)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh15" style="display:none">
    <td style="text-align:right">15 :</td><td>
    <textarea class="form-control" id="dikembalikan15" name="dikembalikan15" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(16)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh16" style="display:none">
    <td style="text-align:right">16 :</td><td>
    <textarea class="form-control" id="dikembalikan16" name="dikembalikan16" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(17)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh17" style="display:none">
    <td style="text-align:right">17 :</td><td>
    <textarea class="form-control" id="dikembalikan17" name="dikembalikan17" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(18)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh18" style="display:none">
    <td style="text-align:right">18 :</td><td>
    <textarea class="form-control" id="dikembalikan18" name="dikembalikan18" style="height:20px" value="" /></textarea>
    </td>
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(19)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh19" style="display:none">
    <td style="text-align:right">19 :</td><td>
    <textarea class="form-control" id="dikembalikan19" name="dikembalikan19" style="height:20px" value="" /></textarea>
    </td> 
    <td style="text-align:center;cursor:pointer; background:#F2F2F2; border-radius: 1em;  box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 1px;" onclick="myFunction(20)"><i class="bx bxs-plus-circle"></i></td>
    <tr id="sh20" style="display:none">
    <td style="text-align:right">20 :</td><td>
    <textarea class="form-control" id="dikembalikan20" name="dikembalikan20" style="height:20px" value="" /></textarea>
    </td>        
    </table>         
</div></div></div></div>
<!-- -->
</div></div></div></div>

              
<div class="modal-footer">
</div>

<div class="form-group" align="right">
<div class="col-sm-12">
<button type="button" id="reject" name="reject" class="btn crud-submit btn-danger" value="Reject">Reject</button>
<button type="button" name="Tombol" id="Tombol" value="Tambah" class="btn crud-submit btn-success">Proses Dokumen</button>
<button class="btn btn-primary" type="button" id="imgku" style="display:none" disabled>
<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
Loading...
</button>
</div></div>



</section>
</form>

<script>
$(document).ready(function () {
			var table = $('#example').DataTable( {
						"aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
						"iDisplayLength": 50,   		
						bSort: false,fixedColumns: true,
						fixedColumns: {left: 3 },		
						fixedHeader: {header: true, footer: true}
					});			
});
</script>  
<script type="text/javascript">	
function myFunction(x) {
	  $("#sh" + x).fadeIn();
	  $("#sh" + x).focus();
}
  
$(document).ready(function(){	
    $( "#tmk_hrd, #tkk_hrd, #tmk_ktu, #tkk_ktu, #tmk_ac, #tkk_ac, #tmk_rh, #tkk_rh" ).datepicker({ 
	dateFormat: "dd-mm-yy", changeMonth: true, changeYear: true,
	        showButtonPanel: true,
        closeText: 'Clear', 
        onClose: function () {
			pastikan();
            var event = arguments.callee.caller.caller.arguments[0];                
            if ($(event.delegateTarget).hasClass('ui-datepicker-close')) {
                $(this).val('');
				
            }
        }		
		});		
});
$(document).ready(function(){
	
      $('#Tombol').click(function(){ 		   
           if($("#tjn3").val() == 'x') {  $('#tjn3').focus(); }	   
		   else if($('#alasan3').val() == '' && $("#status_dokumen3").val()=='KIRIM') {  $('#alasan3').focus(); }
		   else if($('#dikembalikan1').val() == '' && $("#status_dokumen3").val()=='BALIK') {  $('#dikembalikan1').focus(); }		   
           else if($("#status3").val()=='BELUM DITERIMA' && $('#cek_ttd').val() == '' && $("#user_pengguna").val() == 'REGION'  ) { $('#ttd_ktu').focus();}
           else {  
		   	$("#Tombol").hide();
			$("#imgku").fadeIn();
		   	sebelum_simpan()
                $.ajax({  
                     url:"Proses/s_pdoc_FTB.php",  
                     method:"GET",  
                     data:$('#submit_form').serialize(),  
                     success:function(data){  
					 	$('#MyUlang').modal('hide'); 
						location.reload(true); 
                     }  
                });  
           }  
      }); 

      $('#update_ttd').click(function(){  
		   	sebelum_simpan()
                $.ajax({  
                     url:"Proses/update_ttd_FTB.php",  
                     method:"GET",  
                     data:$('#submit_form').serialize(),  
                     success:function(data){  
					 	$('#MyUlang').modal('hide'); 
						location.reload(true); 
                     }  
                });  
      }); 
	  	  	
	$('#MyLeadTime').on('show.bs.modal',function(e){
		var  nodoc = $(e.relatedTarget).data('nd');
		var  rowid = $(e.relatedTarget).data('id');
		var  usrid = $(e.relatedTarget).data('usr');
		var  dtlkt = $(e.relatedTarget).data('ktr');
		//var  kblkr = $(e.relatedTarget).data('kbl');
		$("#No_doc6").children().remove().end().append('<h4>No. Dokumen : ' + nodoc + '</h4>');	
		$.ajax({
			type : 'post',
			url : 'modal/mp_doc_FTB.php',
			data : 'rowid=' + rowid + '&usr=' + usrid,
			success : function(data){ $('.fetched-data').html(data); } 
		}); 
	}); 

	$(document).on('click', '.Pnama', function (e) {	
	var nik = $(this).attr('nik');
	window.location='new_doc_FTB?nik=' + nik
	});	

    var tb1 = $('#example2').DataTable({ "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]], "iDisplayLength": 50, 
    columnDefs: [ { searchable: false, orderable: false, targets: [0], }, ], order: [[11, 'DESC']], }); 
    tb1.on('order.dt search.dt', function (){ let i = 1;
    tb1.cells(null, 0, { search: 'applied', order: 'applied' }).every(function (cell) { this.data(i++); });
    }).draw();
		
		$("#bt").click(function() { tb1.search("BELUM DITERIMA").draw(); });
		$("#bk").click(function() { tb1.search("BELUM DIKIRIM").draw(); });
		$("#al").click(function() { tb1.search("").draw(); });  
});			
</script>


<script type="text/javascript">	
function pastikan(){
var ck1 = document.getElementById("ttd_hrd");
var ck2 = document.getElementById("ttd_ktu");
var ck3 = document.getElementById("ttd_ac");
var ck4 = document.getElementById("ttd_rh");
	if(ck1.checked == true ){a1=1;}else{a1=0;}
	if(ck1.checked == true && $("#tmk_hrd").val()>'' && $("#tkk_hrd").val()>'' ){a2=1;}else{a2=0;}
	if(ck2.checked == true ){b1=1;}else{b1=0;}
	if(ck2.checked == true && $("#tmk_ktu").val()>'' && $("#tkk_ktu").val()>'' ){b2=1;}else{b2=0;}
	if(ck3.checked == true ){c1=1;}else{c1=0;}
	if(ck3.checked == true && $("#tmk_ac").val()>'' && $("#tkk_ac").val()>'' ){c2=1;}else{c2=0;}
	if(ck4.checked == true ){d1=1;}else{d1=0;}
	if(ck4.checked == true && $("#tmk_rh").val()>'' && $("#tkk_rh").val()>'' ){d2=1;}else{d2=0;}		
	ha = (Number(a1)-Number(a2)) + (Number(b1)-Number(b2)) + (Number(c1)-Number(c2)) + (Number(d1)-Number(d2))	
	$("#status_ttd").val(ha);
	if(ha==0){ $("#Tombol").removeAttr("disabled");}else{$('#Tombol').attr("disabled","disabled"); }
}
function startCalc(){interval=setInterval("calc()",1)};
	function calc(){	
		var rp = document.getElementById('bayar3').value;
		document.getElementById('bayar31').value = rp.replace(/\./g,'');	
		document.getElementById('penerimaDANalasan').value = document.getElementById('alasan3').value;			
	};
function stopCalc(){clearInterval(interval)};	
</script>

<script type="text/javascript">
function sebelum_simpan(){
		$('#ttd_hrd').removeAttr("disabled");
		$('#ttd_ktu').removeAttr("disabled");
		$('#ttd_ac').removeAttr("disabled");
		$('#ttd_rh').removeAttr("disabled");
	$('#tmk_hrd').removeAttr("disabled");
	$('#tmk_ktu').removeAttr("disabled");
	$('#tmk_ac').removeAttr("disabled");
	$('#tmk_rh').removeAttr("disabled");	
		$('#tkk_hrd').removeAttr("disabled");
		$('#tkk_ktu').removeAttr("disabled");
		$('#tkk_ac').removeAttr("disabled");
		$('#tkk_rh').removeAttr("disabled");		
}
function hilangkan(){
		$("#tmk_hrd").val('');
		$("#tkk_hrd").val(''); 
		$("#tmk_ktu").val('');
		$("#tkk_ktu").val(''); 
		$("#tmk_ac").val('');
		$("#tkk_ac").val(''); 
		$("#tmk_rh").val('');
		$("#tkk_rh").val(''); 
		$('#ttd_hrd').removeAttr("disabled");
		$('#ttd_ktu').removeAttr("disabled");
		$('#ttd_ac').removeAttr("disabled");
		$('#ttd_rh').removeAttr("disabled");
		document.getElementById('ttd_hrd').checked = false;
		document.getElementById('ttd_ktu').checked = false;
		document.getElementById('ttd_ac').checked = false;
		document.getElementById('ttd_rh').checked = false; 	
}
$("#MyUlang").modal("hide").on("hidden.bs.modal", function () {   
	hilangkan();  
	$("#hanya_region, #01_alasan_dikembalikan").show(); $("#10_alasan_dikembalikan").hide();               
});
	
//$(document).on('click', '.terima_kirim_FTB', function (e) {	
function sebelum_proses(noid, No_doc, doc_text, oleh_unit, tgl_krm_user, tjn, kelompok, status_krm, ket_proses, id_proses, nominal, nama_staff, kelompok_detail, terakhir, nama_terima
						ket_trm, ket_krm, dokumen_have, ket_hrd, ket_ktu, ket_ac, ket_rh, jlh_ttd, tmk_hrd, tkk_hrd, tmk_ktu, tkk_ktu, tmk_ac, tkk_ac, tmk_rh, tkk_rh, pengguna){
	$("#MyUlang").modal("show");
	$("#id3").val(noid);
	$("#No_doc3").val(No_doc);
	$("#doc_text3").val(doc_text);
	$("#kelompok3").children().remove().end().append("<option value='" + kelompok + "' selected>" + kelompok + "</option>");
	$("#kelompok_detail3").val(kelompok_detail);
	$("#status3").val(status_krm);
	$("#id_krm3").val(id_proses);
	$("#terakhir").val(terakhir);
	$("#nama_staff").val(nama_staff);
	$("#dokumen_have3").val(dokumen_have);
	$("#bayar3").val(currency(nominal)); 
	$("#bayar30").val(nominal); 
	$("#bayar32").val(currency(nominal)); 
	$("#alasan31").val(ket_krm);
	$("#reject").hide();
	$("#hanya_region").hide();
		
	if( ket_proses=='BELUM DITERIMA' && pengguna=='REGION' ){
		$("#update_ttd").hide();
		$("#hanya_region").show();
			document.getElementById('ttd_hrd').checked = false;
			document.getElementById('ttd_ktu').checked = false;
			document.getElementById('ttd_ac').checked = false;
			document.getElementById('ttd_rh').checked = false;
			$('#ttd_hrd').removeAttr("disabled");
			$('#ttd_ktu').removeAttr("disabled");
			$('#ttd_ac').removeAttr("disabled");
			$('#ttd_rh').removeAttr("disabled");	
			$("#Tombol").removeAttr("disabled");
	}	
	
	if( ket_proses=='BELUM DIKIRIM' && pengguna=='REGION' ){
		$("#update_ttd").show();
		$("#hanya_region").show();
			$('#ttd_hrd').attr('disabled', 'disabled');
			$('#ttd_ktu').attr('disabled', 'disabled');
			$('#ttd_ac').attr('disabled', 'disabled');
			$('#ttd_rh').attr('disabled', 'disabled');				
			//$('#ttd_hrd').attr("disabled","disabled");	
	
			$("#tmk_hrd").val( tmk_hrd );
			$("#tkk_hrd").val( tkk_hrd ); 
			$("#tmk_ktu").val( tmk_ktu );
			$("#tkk_ktu").val( tkk_ktu ); 
			$("#tmk_ac").val( tmk_ac );
			$("#tkk_ac").val( tkk_ac ); 
			$("#tmk_rh").val( tmk_rh );
			$("#tkk_rh").val( tkk_rh ); 
							
				if( ket_hrd>''){ 
					if(tmk_hrd==''){$('#tmk_hrd').removeAttr("disabled");}
					if(tkk_hrd==''){$('#tkk_hrd').removeAttr("disabled");}
					document.getElementById('ttd_hrd').checked = true;					
				}
				if( ket_ktu>''){ 
					if(tmk_ktu==''){$('#tmk_ktu').removeAttr("disabled");}
					if(tkk_ktu==''){$('#tkk_ktu').removeAttr("disabled");}
					document.getElementById('ttd_ktu').checked = true;					
				}
				if( ket_ac>''){ 
					if(tmk_ac==''){$('#tmk_ac').removeAttr("disabled");}
					if(tkk_ac==''){$('#tkk_ac').removeAttr("disabled");}
					document.getElementById('ttd_ac').checked = true;					
				}
				if( ket_rh>''){ 
					if(tmk_rh==''){$('#tmk_rh').removeAttr("disabled");}
					if(tkk_rh==''){$('#tkk_rh').removeAttr("disabled");}
					document.getElementById('ttd_rh').checked = true;					
				}
		
	 pastikan();
	}
	
	if(ket_proses=='BELUM DITERIMA'){
		$("#bayar32").hide();	
		$("#bayar3").css("background","#DBDBDB");
		$('#bayar3').attr('readonly', 'readonly');
					 	
		$("#oleh_unit3").val( oleh_unit );	
		$("#status_dokumen3").val('TERIMA');
		$("#ket_kirim3").val(0);
		$("#status_dokumen3").css("color","#00F");
		$("#lbl_krm1").children().remove().end().append('<h4>Penerimaan Dokumen FTB</h4>');	
		$("#lbl_krm2").children().remove().end().append('<label>Tanggal Terima</label>');
		$("#notes").children().remove().end().append('<label>Nama Penerima *</label>');
		$("#tjn3").children().remove().end().append("<option value='" + tjn + "' selected>" + tjn + "</option>");
		$("#tjn3").css("background","#DBDBDB");
	}
	if(ket_proses=='BELUM DIKIRIM'){	
		if(tjn=='FINANCIAL'){
			$('#bayar3').removeAttr("readonly");
			$("#bayar3").css("background","#FFC");
			$("#bayar32").toggle();
		} else {
			$('#bayar3').attr('readonly', 'readonly');
			$("#bayar32").hide();
		} 
		if(tjn=='REGION'){$("#reject").toggle();}

		$("#tjn3").attr('readonly', 'false');
		$("#tjn3").css("background","#FFC");	
		$("#ket_kirim3").val(0);
		$("#oleh_unit3").val( tjn );
		if(tjn=='TREASURY'){
			$("#status_dokumen3").val('BAYAR');
		}else{
			$("#status_dokumen3").val('KIRIM');
		}
			$("#status_dokumen3").css("color","#00F");
			$("#lbl_krm1").children().remove().end().append('<h4>Pengiriman Dokumen FTB</h4>');	
			$("#lbl_krm2").children().remove().end().append('<label>Tanggal Kirim</label>');
			$("#notes").children().remove().end().append('<label>Catatan *</label>');  
			$("#tjn3").children().remove().end().append("<option value='x' selected>-Pilih-</option>");

			$.ajax({
				type : 'post',
				url : 'modal/src_tjn.php',
				data : 'dh=' + $(this).attr('rdok'),
				success : function(data){ $('#tjn3').html(data); } 
			}); 			
	}
}
//})
</script>

<script>
$(document).ready(function(){
	$("#tjn3").change(function(){
		var t = $(this).val();
		var o = document.getElementById("oleh_unit3").value;
		var n = document.getElementById("dokumen_have3").value;	
		if(o == 'REGION' && t == 'FINANCIAL'){
			$("#ket_kirim3").val(0);
			$("#status_dokumen3").val('KIRIM');
			$("#status_dokumen3").css("color","#00F");
			$("#hanya_region, #01_alasan_dikembalikan").show(); $("#10_alasan_dikembalikan").hide();
		}else if(o == 'REGION' && t == n){	
			$("#ket_kirim3").val(1);
			$("#status_dokumen3").val('BALIK');
			$("#status_dokumen3").css("color","#F00");
			$("#hanya_region, #01_alasan_dikembalikan").hide(); $("#10_alasan_dikembalikan").show();
		}else if(o == 'FINANCIAL' && t == 'ACCOUNTING'){
			$("#ket_kirim3").val(0);
			$("#status_dokumen3").val('KIRIM');
			$("#status_dokumen3").css("color","#00F");
			$("#01_alasan_dikembalikan").show(); $("#10_alasan_dikembalikan").hide();
		}else if(o == 'FINANCIAL' && t == 'REGION'){	
			$("#ket_kirim3").val(1);
			$("#status_dokumen3").val('BALIK');
			$("#status_dokumen3").css("color","#F00");
			$("#01_alasan_dikembalikan").hide(); $("#10_alasan_dikembalikan").show();
		}else if(o == 'ACCOUNTING' && t == 'TREASURY'){
			$("#ket_kirim3").val(0);
			$("#status_dokumen3").val('KIRIM');
			$("#status_dokumen3").css("color","#00F");
			$("#01_alasan_dikembalikan").show(); $("#10_alasan_dikembalikan").hide();
		}else if(o == 'ACCOUNTING' && t == 'FINANCIAL'){	
			$("#ket_kirim3").val(1);
			$("#status_dokumen3").val('BALIK');
			$("#status_dokumen3").css("color","#F00");
			$("#01_alasan_dikembalikan").hide(); $("#10_alasan_dikembalikan").show();		
		}else if(o == 'TREASURY' && t == 'TREASURY'){
			$("#ket_kirim3").val(0);
			$("#status_dokumen3").val('BAYAR');
			$("#status_dokumen3").css("color","#00F");
			$("#01_alasan_dikembalikan").show(); $("#10_alasan_dikembalikan").hide();
		}else if(o == 'TREASURY' && t == 'ACCOUNTING'){	
			$("#ket_kirim3").val(1);
			$("#status_dokumen3").val('BALIK');
			$("#status_dokumen3").css("color","#F00");
			$("#01_alasan_dikembalikan").hide(); $("#10_alasan_dikembalikan").show();		
		}else{	
			$("#ket_kirim3").val(2);
			$("#status_dokumen3").val('PILIH');
			$("#status_dokumen3").css("color","#F00");
			if(o == 'REGION'){
				$("#hanya_region, #01_alasan_dikembalikan").show(); $("#10_alasan_dikembalikan").hide();
			}else{
				$("#01_alasan_dikembalikan").show(); $("#10_alasan_dikembalikan").hide();
			}
		}		
	}); 
	$('#reject').click(function (){	
		var id = document.getElementById("id3").value;
		var nd = document.getElementById("No_doc3").value;
		var dh = document.getElementById("dokumen_have3").value;
		var rj = document.getElementById("penerimaDANalasan").value; 
		if($('#alasan3').val() == '') {  $('#alasan3').focus(); }  
		else {		
			var checkstr =  confirm('Reject No Dokumen : ' + nd);
    		if(checkstr == true){
					href = "Proses/r_doc_FTB?id=" + id + "&nd=" + nd + "&dh=" + dh + "&rj=" + rj;
					window.location = href;				
    		}else{ return false; }	
		}		
	});	
});
</script>
