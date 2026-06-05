<table id="example" class="table-hover table-bordered" width="100%">                                                               
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">No</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Status</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Unit (IO)</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="2">Pemakai</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Jam</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">HM<br>/<br>KM</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="4">Lokasi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="6">Keterangan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="6">Perhitungan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Setara<br>Jam<br>Kerja</th>
</tr>
<tr class="text-white bg-primary" style="border: 1px solid black">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">NIK</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Nama</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Awal</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Akhir</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Total</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Dari</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Tujuan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Jarak<br>Km</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Zona</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Keperluan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Lokasi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Blok</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Output</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Sat</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Konversi<br>(Kg)</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Count</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Basis (Kg)</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Lebih<br>Basis (Kg)</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Capai<br>Basis (Kg)</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Premi Lebih<br>Basis (Rp)</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Total<br>Premi (Rp)</th>
</thead>
<tbody>
<?php 
include '../conn.php'; 

$no = 0; $list=array(); $list_pek=array();
$sub = "tgl";
$traksi = $_GET['traksi'];
$nik = $_GET['nik']; //substr($_GET['nik'],5,9);
$tgl_awal = date('Y-m-d', strtotime( $_GET['tgl_awal'] ));
$tgl_ahir = date('Y-m-d', strtotime( $_GET['tgl_ahir'] ));
	$whr = " tgl BETWEEN '$tgl_awal' and '$tgl_ahir' and nik='$nik' order by tgl ";
//===============================================================================

//===============================================================================	
$data = mysqli_query($conn, "SELECT * FROM db_carlog_driver where $whr "); 
while ($r = mysqli_fetch_array($data)) { 
	$dver = mysqli_query($conn, "SELECT * FROM db_carlog_validasi where id='".$r['id']."' "); 
	if(mysqli_num_rows($dver)>0){ 
		while ($r2 = mysqli_fetch_array($dver)) {
		$no_io=$r2['no_io']; $driver=$r2['driver']; $jam_awal=$r2['jam_awal']; $jam_ahir=$r2['jam_ahir']; $total_jam=$r2['total_jam'];
		$hm_awal=$r2['hm_awal']; $hm_ahir=$r2['hm_ahir']; $total_hm=$r2['total_hm']; $dari=$r2['dari'];
		$tujuan=$r2['tujuan']; $keperluan=$r2['keperluan']; $output=$r2['output']; $sat=$r2['sat']; $kelompok_angkut=$r2['kelompok_angkut'];
		$konversi=$r2['konversi']; 
		}
	}else{
		$no_io=$r['no_io']; $driver=$r['driver']; $jam_awal=$r['jam_awal']; $jam_ahir=$r['jam_ahir']; $total_jam=$r['total_jam'];
		$hm_awal=$r['hm_awal']; $hm_ahir=$r['hm_ahir']; $total_hm=$r['total_hm']; $dari=$r['dari'];
		$tujuan=$r['tujuan']; $keperluan=$r['keperluan']; $output=$r['output']; $sat=$r['sat']; $kelompok_angkut=$r['kelompok_ver'];
		$konversi=$r['konversi']; 
	}		
		$blok=$r['blok_ver']; $estate=$r['estate_ver'].$r['divisi_ver']; $jarak=$r['km_zona']; $zona=$r['zona'];
		$angkutan_utama=$r['angkutan_utama']; $basis_ton=$r['basis_ton']; $lebih_basis=$r['lebih_basis']; $rit_akhir=$r['ritase_terakhir'];

	$zna = mysqli_query($conn, "SELECT * FROM db_zona where kode='$angkutan_utama' and range1>='$jarak' and range2<='$jarak' "); 
	while ($r4 = mysqli_fetch_array($zna)) { $kapasitas=$r4['kapasitas']; $waktu=$r4['waktu_menit']; }

	$ver = mysqli_query($conn, "SELECT * FROM db_carlog_driver where id='".$r['id']."' and status='Simpan' "); //verifikasi
	$pst = mysqli_query($conn, "SELECT * FROM db_carlog_validasi where id='".$r['id']."' and status='Posting' "); //posting
	$val = mysqli_query($conn, "SELECT * FROM db_carlog_posting where id='".$r['id']."' and status='Validasi' "); //validasi
	if(mysqli_num_rows($ver)>0 and mysqli_num_rows($pst)==0){$status = 'Verifikasi';}
	elseif(mysqli_num_rows($pst)>0 and mysqli_num_rows($val)==0){$status = 'Posting';}
	elseif(mysqli_num_rows($val)>0){$status = 'Validasi';}else{$status='';}

	$konv = mysqli_query($conn,"SELECT * FROM db_keperluan where link='".strtoupper(str_replace(' ','_',$keperluan))."' ");
	while($r3 = mysqli_fetch_array($konv)) { $konversi_kali = $r3['konversi']; $per_sat = $r3['per_sat']; $yn_sat = $r3['yn_sat']; }
	/* $array = array("Kyle","Ben","Sue","Phil","Ben","Mary","Sue","Ben");
	$counts = array_count_values($array);
	echo $counts['Ben']; 
	$array = array("blue", "red", "green", "blue", "blue");
	echo count(array_keys($array, "blue"));	
	*/

	array_push($list_pek, array($keperluan));
	$jumlah = array_count_values($list_pek);
	$sub_angkutan = $jumlah[$keperluan]; 
	array_push($list, array('tgl'=>$r['tgl'], 'no_io'=>$no_io, 'nik'=>$nik, 'driver'=>$driver, 'jam_awal'=>$jam_awal, 'jam_ahir'=>$jam_ahir, 'total_jam'=>$total_jam,
	'hm_awal'=>$hm_awal, 'hm_ahir'=>$hm_ahir, 'total_hm'=>$total_hm, 'dari'=>$dari, 'tujuan'=>$tujuan, 'keperluan'=>$keperluan, 'sub_angkutan'=>$sub_angkutan,
	'output'=>$output, 'konversi'=>$konversi, 'sat'=>$sat, 'kelompok_angkut'=>$kelompok_angkut, 'blok'=>$blok, 'estate'=>$estate, 'jarak'=>$jarak, 
	'rit_akhir'=>$rit_akhir, 'konversi_kali'=>$konversi_kali, 'per_sat'=>$per_sat, 'yn_sat'=>$yn_sat,
	'zona'=>$zona, 'basis_ton'=>$basis_ton, 'lebih_basis'=>$lebih_basis, 'angkutan_utama'=>$angkutan_utama, 'kapasitas'=>$kapasitas, 'waktu'=>$waktu, 'status'=>$status ));
}

$tjam = $tmnt = $setara_jam = 0;
$total_jam2 = $total_hm = 0;  
$grand_total = 0;
foreach ($list as $key=>$v){ 
	if (@$list[$key-1][$sub] != $v[$sub]) {$nomor=1;}else{$nomor=$nomor+1;}
	$tjam += substr($v['total_jam'],0,2);
	$tmnt += substr($v['total_jam'],3,2);
	$total_jam2 += $v['total_jam']; 
	$total_hm += $v['total_hm']; 

	if(($v['angkutan_utama']=='A1' or $v['angkutan_utama']=='A2') and $v['output'] > $v['konversi_kali'] and $v['rit_akhir']=='' ){
		$konversi_sistem = $v['konversi_kali'];
	}else if(($v['angkutan_utama']=='A1' or $v['angkutan_utama']=='A2') and $v['output'] < $v['konversi_kali'] and $v['rit_akhir']==1 ){		
		$konversi_sistem = 5000;
	}else if( ($v['angkutan_utama'] != 'A1' or $v['angkutan_utama'] != 'A2') and $v['yn_sat'] == 'Y'){
		$konversi_sistem = $v['output']*$v['per_sat'];
	}else if( ($v['angkutan_utama'] != 'A1' or $v['angkutan_utama'] != 'A2') and $v['yn_sat'] == 'N'){
		$konversi_sistem = $v['konversi_kali'];
	}else{
		$konversi_sistem = $v['output'];
	}
	$setara = round( ($konversi_sistem/$v['kapasitas']/1000)*($v['waktu']/60),2);	
	$setara_jam += $setara;
	?>
	<tr class="child" style="border: 1px solid black; font-size:14px">
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo $nomor ?></td>
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo date("d-m-Y", strtotime($v['tgl'])) ?></td>
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['status'] ?></td>
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['no_io'] ?></td>
	<td class="td" style="vertical-align:middle;text-align:left"><?php echo $v['nik'] ?></td> 
	<td class="td" style="vertical-align:middle;text-align:left"><?php echo $v['driver'] ?></td> 
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo substr($v['jam_awal'],0,5) ?></td> 
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo substr($v['jam_ahir'],0,5) ?></td> 
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['total_jam'] ?></td> 
	<td class="td" style="vertical-align:middle;text-align:right"><?php echo number_format($v['total_hm']) ?></td> 
	<td class="td" style="vertical-align:middle;text-align:left"><?php echo str_replace(' Mill','',str_replace('Mill ','',$v['dari'])) ?></td> 
	<td class="td" style="vertical-align:middle;text-align:left"><?php echo str_replace(' Mill','',str_replace('Mill ','',$v['tujuan'])) ?></td>
	<td class="td" style="vertical-align:middle;text-align:right"><?php echo $v['jarak'] ?></td> 
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['zona'] ?></td>
	<td class="td" style="vertical-align:middle;text-align:left"><?php echo $v['keperluan'] ?></td>
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['estate'] ?></td>
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['blok'] ?></td> 
	<td class="td" style="vertical-align:middle;text-align:right"><?php echo number_format($v['output']) ?></td> 
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['sat'] ?></td> 
	<td class="td" style="vertical-align:middle;text-align:right"><?php echo number_format($v['konversi']) ?></td>
	<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['angkutan_utama'] ?></td>
	<td class="td" style="vertical-align:middle;text-align:right"><?php //echo number_format($v['basis_ton']*1000) ?></td>
	<td class="td" style="vertical-align:middle;text-align:right"></td>
	<td class="td" style="vertical-align:middle;text-align:right"></td>
	<td class="td" style="vertical-align:middle;text-align:right"><?php //echo $v['lebih_basis'] ?></td>
	<td class="td" style="vertical-align:middle;text-align:right"></td>
	<td class="td" style="vertical-align:middle;text-align:right"><?php echo $setara ?></td>
	</tr>

	<?php 
	if (@$list[$key+1][$sub] != $v[$sub]) { 
		$plus = floor($tmnt/60)*60;
		$sub_jam = $tjam+floor($tmnt/60);
		if($tmnt<60){$sub_mnt=$tmnt;}else{$sub_mnt = $tmnt-$plus;}

		$gua = $total_premi = $no = 0;
		$arr_data = array();
		$proporsi = array();
		$kel = mysqli_query($conn, "SELECT angkutan_utama, basis_ton, lebih_basis, sat, kelompok_ver, zona, SUM(output) AS output, sum(konversi) AS konversi 
		FROM db_carlog_driver WHERE tgl='".$v['tgl']."' AND nik='".$v['nik']."' AND angkutan_utama<>'G' GROUP BY tgl,nik,angkutan_utama,zona,sat ORDER BY angkutan_utama,zona ASC ");
		$count = mysqli_num_rows($kel);
		while ($r5 = mysqli_fetch_array($kel)) { 
			$no++; 
			$basis_ton2=$r5['basis_ton']; $lebih_basis_rp2=$r5['lebih_basis'];
			$output2=$r5['output']; $konversi2=$r5['konversi'];
			$kep = mysqli_query($conn, "SELECT * FROM db_zona where kode='".$r5['angkutan_utama']."' "); 
			while ($r6 = mysqli_fetch_array($kep)) {$kode2 = $r6['kode']; $keperluan2 = $r6['pekerjaan']; }
			if ($r5['angkutan_utama'] == 'H') {$keperluan3 = 'JANGKOS/KOMPOS TAMBAHAN';}else{$keperluan3 = $keperluan2;}
			$lebih_basis_kg2 = $konversi2-($basis_ton2*1000);
			if ($lebih_basis_kg2 >= 0) {$dapat = 1;}else{$dapat = 0;}
			$gua += $dapat; if ($gua > 0) {$gua = ($gua + 1);} else {$gua = $gua;}
					array_push($arr_data,array('urutan'=>$r5['angkutan_utama'], 'no'=>$no, 'zona'=>$r5['zona'], 
					'keperluan'=>$keperluan3, 'sat'=>$r5['sat'], 'output'=>$output2, 'konversi'=>$konversi2, 
					'basis'=>$basis_ton2*1000, 'dapat'=>$dapat, 'lebih_basis_kg'=>$lebih_basis_kg2, 'lebih_basis_rp'=>$lebih_basis_rp2, 
					'klp_angkut'=>$r5['kelompok_ver'], 'gua'=>$gua));
				if($lebih_basis_kg2<0){
					array_push($proporsi, array('LB'=>$r5['angkutan_utama'].$lebih_basis_kg2, 
												'UR'=>$r5['angkutan_utama'], 
												'MN'=>$lebih_basis_kg2, 
												'BS'=>$basis_ton2*1000,
												'OP'=>$output2));
				}
		}
		//==========================================================
		asort($proporsi);
		//===========================
		//$list = [['id' => 1, 'userId' => 5],['id' => 2, 'userId' => 5],['id' => 3, 'userId' => 6],];
		//$userId = 5;
		//echo array_count_values(array_column($list, 'userId'))[$userId]; // outputs: 2
		//$reverse	= array_reverse($proporsi); //mengurutkan
		//json_encode(array_slice($proporsi, 0, 3))
		/* $cek_jumlah = array();
		$count_A1 = array_count_values(array_column($proporsi, 'UR'))['A1'];
		$count_A2 = array_count_values(array_column($proporsi, 'UR'))['A2'];
		$count_B1 = array_count_values(array_column($proporsi, 'UR'))['B1'];
		$count_B2 = array_count_values(array_column($proporsi, 'UR'))['B2'];
		$count_C1 = array_count_values(array_column($proporsi, 'UR'))['C1'];
		$count_C2 = array_count_values(array_column($proporsi, 'UR'))['C2'];
		$count_D1 = array_count_values(array_column($proporsi, 'UR'))['D1'];
		$count_E1 = array_count_values(array_column($proporsi, 'UR'))['E1'];
		$count_F = array_count_values(array_column($proporsi, 'UR'))['F'];
		array_push($cek_jumlah, array('A1'=>$count_A1, 'A2'=>$count_A2, 'B1'=>$count_B1, 'B2'=>$count_B2, 'C1'=>$count_C1, 'C2'=>$count_C2, 'D1'=>$count_D1, 'E1'=>$count_E1)); */
		
		//===========================
		$lebi_dari_nol = array_reduce($arr_data, function ($prev, $item) { return $prev + $item['dapat']; });
		$n = 0; $sum_lainnya = 0; $lainnya_rata2 = array();
		foreach ($arr_data as $key=>$x){ $n++;
			$count = array_count_values(array_column($proporsi, 'UR'))[$x['urutan']];
			$URT = array_slice($proporsi, 0, 2)[0]['UR'];
			$MN1 = array_slice($proporsi, 0, 2)[0]['MN'];
			$BS1 = array_slice($proporsi, 0, 2)[0]['BS'];
			$MN2 = array_slice($proporsi, 0, 2)[1]['MN'];
			$BS2 = array_slice($proporsi, 0, 2)[1]['BS'];
			$OP2 = array_slice($proporsi, 0, 2)[1]['OP'];
			//======================================================
			if(($MN1 == $x['lebih_basis_kg'] or $MN2 == $x['lebih_basis_kg']) and $lebi_dari_nol == 0){
				$warna_proporsi = 'aquamarine';
			}else{
				$warna_proporsi = '';
			}
			if($x['lebih_basis_kg']>=0 and $x['gua']==2){
				$capai_basis_kg = $x['lebih_basis_kg'];
			}elseif($x['gua']<>2 and $lebi_dari_nol>0){ 
				$capai_basis_kg = $x['konversi'];
			}else{
			//============PROPORSI
				if ($lebi_dari_nol == 0 and $MN2 == $x['lebih_basis_kg']) { //and $count >= 2
					//if()
					$hitung_proporsi = (abs($MN1)/$BS1)*$BS2;
					if ($hitung_proporsi > 0) {
						$capai_basis_kg = $OP2 - $hitung_proporsi;
					}else{
						$capai_basis_kg = '';
					}
				}else{
					if($hitung_proporsi > 0 and $MN1 <> $x['lebih_basis_kg'] and $MN2 <> $x['lebih_basis_kg'] ){ //and $URT<>'F'
						$capai_basis_kg = $x['konversi'];
					}else{
						$capai_basis_kg = '';
					}
				} 				
			//====================
			}
			//======================================================
			if($capai_basis_kg>0){
				if($x['urutan']=='F'){
					$premi_akhir = '';
				}else{
					$premi_akhir = ($capai_basis_kg/1000)*$x['lebih_basis_rp'];
				}
			}else{
				$premi_akhir = '';
			}
			if ($x['urutan'] <> 'F' and $x['urutan'] <> 'H') {$sum_lainnya += $x['konversi'];}
			if($x['urutan'] == 'H'){$warna_tambahan = 'bisque';}else{$warna_tambahan = $warna_proporsi;}
			?>
			<tr class="parent" style="border: 1px solid black; font-size:14px">
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"><?php //echo $hitung_proporsi.'|'.$MN2.'|'.$x['lebih_basis_kg'] ?></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"><?php //echo $count ?></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:center"><?php //echo $x['gua'] ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:center"><?php //echo $lebi_dari_nol ?></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:center"><?php echo $x['zona'] ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left;background: <?php echo $warna_tambahan ?>"><?php echo $x['keperluan'] ?></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"><?php echo number_format($x['output']) ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:center"><?php echo $x['sat'] ?></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"><?php echo number_format($x['konversi']) ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:center"><?php echo $x['urutan']; ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"><?php echo number_format($x['basis']) ?></td>
			<td class="td" style="vertical-align:middle;color:<?php if($x['lebih_basis_kg']>=0){echo '#00F';}else{echo '#F00';} ?>;text-align:right">
			<?php echo number_format($x['lebih_basis_kg']); //if($premi_akhir>0){echo number_format($x['lebih_basis_kg']);}else{echo '';} ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;color:<?php if($capai_basis_kg>=0){echo '#00F';}else{echo '#F00';} ?>;text-align:right">
			<?php echo number_format($capai_basis_kg); ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"><?php if($capai_basis_kg>=0){echo number_format($x['lebih_basis_rp']/1000,2);}else{echo '';} ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"><?php echo number_format($premi_akhir) ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
				</tr>	
			<?php 
			$total_premi += $premi_akhir;
			if ($x['urutan'] == 'F') { array_push($lainnya_rata2, array('lyn'=>$x['lebih_basis_rp'])); }
		} 
		if($total_premi>0 ){
			$jml_lyn=count($lainnya_rata2);  
			$sum_lyn=array_sum(array_column($lainnya_rata2,'lyn'));
			$ttl_lyn= round($sum_lyn/$jml_lyn,0);
			if($sum_lainnya>0){
				$lima_persen = '5%';
				$hasil_lima_persen = number_format($sum_lainnya*0.05);
			}else{
				$lima_persen = '';
				$hasil_lima_persen = '';
			}
			if($sum_lainnya>0 and $ttl_lyn>0){
				$hasil_ahir_lyn = (($sum_lainnya*0.05)*$ttl_lyn)/1000;
			}else{
				$hasil_ahir_lyn = '';
			}
			
			?> 
				<!-- Total LAINNYA -->
				<tr class="parent" style="border: 1px solid black; font-size:14px">
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:left">TOTAL LAINNYA</td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:right"></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:right"></td> 
				<td class="td" style="vertical-align:middle;color:grey;text-align:right"><?php echo number_format($sum_lainnya) ?></td>
				
				<td class="td" style="vertical-align:middle;color:grey;text-align:right"></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:right"><?php echo $lima_persen ?></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:right"></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:right"><?php echo $hasil_lima_persen ?></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:right"><?php echo number_format($ttl_lyn/1000,2) ?></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:right"><?php if($hasil_ahir_lyn==''){echo '';}else{echo number_format($hasil_ahir_lyn);} ?></td>
				<td class="td" style="vertical-align:middle;color:grey;text-align:left"></td>
					</tr>
			<?php 
		} else {
			$hasil_ahir_lyn = 0;
		}
			?>	
			<!-- Total LAINNYA -->
			<?php 
		if($total_premi>0){ $dapat_capai_basis = 7500; ?>
			<tr class="parent" style="border: 1px solid black; font-size:14px">
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left">PREMI CAPAI BASIS</td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td> 
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td>
			
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:right"><?php echo number_format($dapat_capai_basis) ?></td>
			<td class="td" style="vertical-align:middle;color:#00F;text-align:left"></td>
				</tr>	
			<?php 
		}else{ 
			$dapat_capai_basis = 0;
		} ?>        
			<tr class="parent" style="border: 1px solid black; font-size:14px">
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center">Sub Total</td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"><?php echo $sub_jam.'.'.$sub_mnt ?></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:right"><?php echo number_format($total_hm) ?></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left">∑ <?php if ($lebi_dari_nol > 0) {echo ' CAPAI BASIS';} else {echo ' PROPORSI';} ?></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:right"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:right"></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:right; font-weight: bolder;"><?php echo number_format($total_premi+$dapat_capai_basis+$hasil_ahir_lyn) ?></td>
			<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:right"><?php echo round($setara_jam,2) ?></td>
			</tr>
			<?php 
		$grand_total += ($total_premi+$dapat_capai_basis+$hasil_ahir_lyn);
		$tjam = $tmnt = $total_jam2 = $total_hm = $total_premi = $setara_jam = 0;
		$sum_lainnya = 0;
	} ?>
	<?php 
} ?>
	<tr class="parent" style="border: 1px solid black; font-size:14px">
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:center"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:center"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:right"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left">∑ GRAND TOTAL</td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:right"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:right"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td> 
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:left"></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:right; font-weight: bolder;"><?php echo number_format($grand_total) ?></td>
	<td class="td" style="vertical-align:middle;background:burlywood;text-align:right"></td>
	</tr>	
</tbody>
</table> 

<?php 
/* 	$query = mysqli_query($conn,"SELECT 
													db_carlog_driver.tgl AS tgl,
													db_carlog_driver.id AS id,
	IF(db_carlog_validasi.no_io IS NULL, 			db_carlog_driver.no_io, 		db_carlog_validasi.no_io) AS no_io,
	IF(db_carlog_validasi.nik IS NULL, 				db_carlog_driver.nik, 			db_carlog_validasi.nik) AS nik,
	IF(db_carlog_validasi.driver IS NULL, 			db_carlog_driver.driver, 		db_carlog_validasi.driver) AS driver,
	IF(db_carlog_validasi.jam_awal IS NULL, 		db_carlog_driver.jam_awal, 		db_carlog_validasi.jam_awal) AS jam_awal,
	IF(db_carlog_validasi.jam_ahir IS NULL, 		db_carlog_driver.jam_ahir, 		db_carlog_validasi.jam_ahir) AS jam_ahir,
	IF(db_carlog_validasi.total_jam IS NULL,		db_carlog_driver.total_jam, 	db_carlog_validasi.total_jam) AS total_jam,
	IF(db_carlog_validasi.hm_awal IS NULL, 			db_carlog_driver.hm_awal, 		db_carlog_validasi.hm_awal) AS hm_awal,
	IF(db_carlog_validasi.hm_ahir IS NULL, 			db_carlog_driver.hm_ahir, 		db_carlog_validasi.hm_ahir) AS hm_ahir,
	IF(db_carlog_validasi.total_hm IS NULL, 		db_carlog_driver.total_hm, 		db_carlog_validasi.total_hm) AS total_hm,
	IF(db_carlog_validasi.dari IS NULL, 			db_carlog_driver.dari, 			db_carlog_validasi.dari) AS dari,
	IF(db_carlog_validasi.tujuan IS NULL, 			db_carlog_driver.tujuan, 		db_carlog_validasi.tujuan) AS tujuan,	
	IF(db_carlog_validasi.keperluan IS NULL, 		db_carlog_driver.keperluan, 	db_carlog_validasi.keperluan) AS keperluan,	
	IF(db_carlog_validasi.activity IS NULL, 		db_carlog_driver.activity, 		db_carlog_validasi.activity) AS activity,
	IF(db_carlog_validasi.output IS NULL, 			db_carlog_driver.output, 		db_carlog_validasi.output) AS output,
	IF(db_carlog_validasi.sat IS NULL, 				db_carlog_driver.sat, 			db_carlog_validasi.sat) AS sat,
	IF(db_carlog_validasi.konversi IS NULL, 		db_carlog_driver.konversi, 		db_carlog_validasi.konversi) AS konversi,
	IF(db_carlog_validasi.kelompok_angkut IS NULL, 	db_carlog_driver.kelompok_ver, 	db_carlog_validasi.kelompok_angkut) AS kelompok_angkut,
	IF(db_carlog_validasi.estate IS NULL, 			db_carlog_driver.estate_ver , 	db_carlog_validasi.estate ) AS lokasi,
	IF(db_carlog_validasi.blok IS NULL, 			db_carlog_driver.blok_ver, 		db_carlog_validasi.blok) AS blok,
													db_carlog_driver.keterangan as keterangan,
													db_carlog_driver.km_zona as km_zona,
													db_carlog_driver.zona as zona,
													db_carlog_driver.angkutan_utama as angkutan_utama,
													db_carlog_driver.basis_ton as basis_ton,
													db_carlog_driver.lebih_basis as lebih_basis,
	IF(db_carlog_driver.inputan='', 'Mobile', 'Manual') AS inputan,	
	IF(db_carlog_driver.status='Simpan' and db_carlog_validasi.status='Simpan' , 'Verifikasi',
	IF(db_carlog_driver.status='Simpan' and db_carlog_validasi.status='Posting', 'Posting', '')) AS status

		From db_carlog_driver 
		LEFT JOIN db_carlog_validasi
		ON db_carlog_driver.id = db_carlog_validasi.id    
		where nik='$nik' AND tgl BETWEEN '$tgl_awal' AND '$tgl_ahir' ");

	$results = array();
	while($row = mysqli_fetch_array($query)) { $results[] = $row; }
	//echo json_encode($results);
	foreach($results as $key){ 
        for ($i = 0; $i <= 20; $i++){    
            echo '<p>'.$key[$i].'</p>';
			echo '<br>';
        }
    } */
?>