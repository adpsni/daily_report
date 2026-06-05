<?php include '../conn.php';
$time_sekarang = time();	     

if(isset($_GET['traksi'])){
	$traksi = $_GET['traksi'];
	$gkp = $_GET['gkp'];
	$mulai = $_GET['mulai'];
	$sampai = $_GET['sampai'];
	$ta = date("Y-m-d", strtotime($_GET['mulai']));
	$tb = date("Y-m-d", strtotime($_GET['sampai']));

	$dayList = array('Sun' => 'Mgu', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab');
	$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));
	$jlh = 1; 
	foreach ($period as $date) { $thr = $jlh++; }
	$data1 = mysqli_query($conn, "SELECT * FROM db_input_fuel where traksi='$traksi' ");
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan Pengeluaran BBM.xls");
	?> 
	<h6>Monitoring Fuel</h6>
	Print Date : <?php echo date('d-m-Y H:i:s'); ?>    
	<table border="1">                                                               
	<thead>
	<tr style="background:#33FF00">
	<th style="vertical-align:middle;text-align:center" rowspan="2">No</th>
	<th style="vertical-align:middle;text-align:center" rowspan="2">No IO</th>
	<th style="vertical-align:middle;text-align:center" rowspan="2">Alokasi</th>
	<th style="vertical-align:middle;text-align:center" rowspan="2">Uraian</th>
	<th style="vertical-align:middle;text-align:center" rowspan="2">Ket</th>
	<th style="vertical-align:middle;text-align:center" colspan="<?php echo $thr ?>">Tanggal</th>
	<th style="vertical-align:middle;text-align:center" rowspan="2">Total</th>
	<tr>
	<?php 
	foreach ($period as $date) { 
		$tgl=$date->format("Y-m-d"); $day = $dayList[date('D', strtotime($tgl))]; ?>
		<th style="vertical-align:middle;text-align:center;background:<?php if($day=='Mgu'){echo '#F5F5DC';}else{echo '#33FF00';} ?>;color:<?php if($day=='Mgu'){echo '#FF0000';}else{echo '#FFFFFF';} ?>" >
		<?php echo $date->format("d").'<br>'.$day; ?></th>
		<?php 
	} ?>
	</thead>
	<tbody>
	<?php
	$no = 0;
	$data = mysqli_query($conn, "SELECT * FROM db_input_fuel where traksi='$traksi' and gkp='$gkp' and tgl_input BETWEEN '$ta' and '$tb' group by no_io order by no_io "); 
	while ($r = mysqli_fetch_array($data)) { 
		$no++; 
		$total_mnl = $total_brc = $total_thm = 0;
		$arr_manl = array();
		$arr_brcd = array();
		$arr_hmkm = array();
		$arr_spbu = array();
		foreach ($period as $date) { 
			$tgl = $date->format("Y-m-d");
			$mnl=$brc=$thm=0;
			foreach($data1 as $row){
				if($row['no_io'] == $r['no_io'] && $row['tgl_input'] == $tgl){
					$mnl += $row['fuel_manual'];
					$brc += $row['fuel_aktual'];
					$thm += $row['total_hm'];
					$spbu = substr($row['spbu'],5,4);
				}
			}
				if($gkp=='AKT' || $gkp=='LYN'){
					if($thm!=0 && $mnl != 0){$rso_mnl = round($thm/$mnl,2);}else{$rso_mnl = '';}
					if($thm!=0 && $brc != 0){$rso_brc = round($thm/$brc,2);}else{$rso_brc = '';}
				}else if($gkp=='ABR' || $gkp=='PNJ'){
					if($thm!=0 && $mnl != 0){$rso_mnl = round($mnl/$thm,2);}else{$rso_mnl = '';}	
					if($thm!=0 && $brc != 0){$rso_brc = round($brc/$thm,2);}else{$rso_brc = '';}	
				}
				if($dayList[date('D', strtotime($tgl))]=='Mgu' && $mnl > 0 && $brc > 0){					
					$wrn_mnl = 'beige';
					$wrn_brc = 'beige';
					$wrn_thm = 'beige';
					$wrn_sbu = 'beige';
				}elseif($mnl > 0 && $brc == 0){
					$wrn_brc = 'red';
				}else{					
					$wrn_mnl = 'honeydew';
					$wrn_brc = 'honeydew';
					$wrn_thm = '';
					$wrn_sbu = '';
				}					
				array_push($arr_manl, array('tgl'=>$tgl, 'bbm'=>$mnl, 'rso'=>$rso_mnl, 'wrn'=>$wrn_mnl));
				array_push($arr_brcd, array('tgl'=>$tgl, 'bbm'=>$brc, 'rso'=>$rso_brc, 'wrn'=>$wrn_brc, 'wso'=>$wrn_thm));
				array_push($arr_hmkm, array('tgl'=>$tgl, 'thm'=>$thm, 'wrn'=>$wrn_thm));
				array_push($arr_spbu, array('tgl'=>$tgl, 'spbu'=>$spbu, 'wrn'=>$wrn_sbu));
			$total_mnl += $mnl;
			$total_brc += $brc;
			$total_thm += $thm;
		}
	
		if($gkp=='AKT' || $gkp=='LYN'){
			if($total_thm!=0 && $total_mnl != 0){$rasio_mnl = $total_thm/$total_mnl;}else{$rasio_mnl = '';}
			if($total_thm!=0 && $total_brc != 0){$rasio_brc = $total_thm/$total_brc;}else{$rasio_brc = '';}
		}else if($gkp=='ABR' || $gkp=='PNJ'){
			if($total_thm!=0 && $total_mnl != 0){$rasio_mnl = $total_mnl/$total_thm;}else{$rasio_mnl = '';}	
			if($total_thm!=0 && $total_brc != 0){$rasio_brc = $total_brc/$total_thm;}else{$rasio_brc = '';}	
		}
		?>
		<tr>
		<td style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $no ?></td>
		<td style="vertical-align:middle;text-align:center;white-space:nowrap;background:honeydew"><?php echo $r['no_io'] ?></td>
		<td style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $r['estate'] ?></td>
		<td style="vertical-align:middle;text-align:center;background:honeydew">BBM Diminta</td>
		<td style="vertical-align:middle;text-align:center;background:honeydew">Liter</td>
		<?php			
		foreach($arr_manl as $k =>$v){ ?>
			<td style="vertical-align:middle;text-align:center;background:<?php echo $v['wrn']; ?>"><?php if($v['bbm']==0){echo '';}else{echo $v['bbm'];} ?></td> 
			<?php
		} ?>
		<td style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $total_mnl; ?></td>
		</tr>
		<tr>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center;white-space:nowrap"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center">Rasio</td> 
		<?php			
		foreach($arr_manl as $k =>$v){ ?>
			<td style="vertical-align:middle;text-align:center;background:<?php echo $v['wso']; ?>"><?php if($v['rso']==0){echo '';}else{echo $v['rso'];} ?></td> 
			<?php
		} ?>
		<td style="vertical-align:middle;text-align:center"><?php echo round($rasio_mnl,2); ?></td>
		</tr>

		<tr>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center;white-space:nowrap"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center">BBM Dikeluarkan (Scan)</td>
		<td style="vertical-align:middle;text-align:center;background:honeydew">Liter</td>
		<?php			
		foreach($arr_brcd as $k =>$v){ ?>
			<td style="vertical-align:middle;text-align:center;background:<?php echo $v['wrn']; ?>"><?php if($v['bbm']==0){echo '';}else{echo $v['bbm'];} ?></td> 
			<?php
		} ?>
		<td style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $total_brc; ?></td>
		</tr>
		<tr>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center;white-space:nowrap"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center">Rasio</td> 
		<?php			
		foreach($arr_brcd as $k =>$v){ ?>
			<td style="vertical-align:middle;text-align:center;background:<?php echo $v['wso']; ?>"><?php if($v['rso']==0){echo '';}else{echo $v['rso'];} ?></td> 
			<?php
		} ?>
		<td style="vertical-align:middle;text-align:center"><?php echo round($rasio_brc,2); ?></td>
		</tr>


		<tr>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center">HM/KM</td> 
		<?php			
		foreach($arr_hmkm as $k =>$v){ ?>
			<td style="vertical-align:middle;text-align:center;background:<?php echo $v['wrn']; ?>"><?php if($v['thm']==0){echo '';}else{echo $v['thm'];} ?></td> 
			<?php
		} ?> 
		<td style="vertical-align:middle;text-align:center"><?php echo $total_thm; ?></td>
		</tr>

		<tr>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center">SPBU</td> 
		<?php			
		foreach($arr_spbu as $k =>$v){ ?>
			<td style="vertical-align:middle;text-align:center;background:<?php echo $v['wrn']; ?>"><?php if($v['spbu']==0){echo '';}else{echo $v['spbu'];} ?></td> 
			<?php
		} ?>
		<td style="vertical-align:middle;text-align:center"></td>  
		</tr>				
		<?php 
	} ?>	
	</tbody>
	</table> 
	<?php 
} ?>
