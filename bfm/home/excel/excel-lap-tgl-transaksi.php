<?php include '../conn.php';
$time_sekarang = time();	     

if(isset($_GET['traksi'])){
	$traksi = $_GET['traksi'];
	$mulai = $_GET['mulai'];
	$sampai = $_GET['sampai'];
	$ta = date("Y-m-d", strtotime($_GET['mulai']));
	$tb = date("Y-m-d", strtotime($_GET['sampai']));

	$dayList = array('Sun' => 'Mgu', 'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab');
	$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));
	$jlh = 1; 
	foreach ($period as $date) { $thr = $jlh++; }

	$arr1 = mysqli_query($conn, "SELECT * FROM db_request_fuel where CODE_TRAKSI='$traksi' and DATE BETWEEN '$ta' and '$tb' "); 
	$arr2 = mysqli_query($conn, "SELECT * FROM db_input_fuel where traksi='$traksi' and tgl_input BETWEEN '$ta' and '$tb' "); 
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Laporan Tanggal Transaksi BBM.xls");
	?>    
	<table border="1">                                                              
	<thead>
	<tr style="background:#33FF00">
	<th style="vertical-align:middle;text-align:center" rowspan="2">No</th>
	<th style="vertical-align:middle;text-align:center" rowspan="2">No IO</th>
	<th style="vertical-align:middle;text-align:center" rowspan="2">Alokasi</th>
	<th style="vertical-align:middle;text-align:center" rowspan="2">Ket</th>
	<th style="vertical-align:middle;text-align:center" colspan="<?php echo $thr ?>">Tanggal</th>
	<tr>
	<?php 
	foreach ($period as $date) { 
		$tgl=$date->format("Y-m-d"); $day = $dayList[date('D', strtotime($tgl))]; ?>
		<th style="vertical-align:middle;text-align:center;background:<?php if($day=='Mgu'){echo '#f5f5dc';}else{echo '#33FF00';} ?>;color:<?php if($day=='Mgu'){echo '#FF0000';}else{echo '#FFFFFF';} ?>" >
		<?php echo $date->format("d").'<br>'.$day; ?></th>
		<?php 
	} ?>
	</thead>
	<tbody>
	<?php
	$no = 0;
    $data = mysqli_query($conn, "SELECT * FROM db_input_fuel
	where traksi='$traksi' and tgl_input BETWEEN '$ta' and '$tb' 
	GROUP BY kode, no_io
	ORDER BY kode, substring(no_io,5,2) ");   
	while ($r = mysqli_fetch_array($data)) { 
		$no++;
		?>
		<tr>
		<td style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $no ?></td>
		<td style="vertical-align:middle;text-align:center;white-space:nowrap;background:honeydew;white-space:nowrap"><?php echo $r['no_io'] ?></td>
		<td style="vertical-align:middle;text-align:center;background:honeydew"><?php echo $r['estate'] ?></td>
		<td style="vertical-align:middle;text-align:left;background:honeydew;white-space:nowrap">Tgl Permintaan Driver</td> 
			<?php 
			foreach ($period as $date) { 
				$tgl = $date->format("Y-m-d");
				foreach($arr1 as $m=>$row){
					if($row['DATE'] == $tgl && $row['CODE_IO'] == $r['no_io']){
						$tgl_request = date('d-m-Y', strtotime($row['DATE']));
						break;
					}else{
						$tgl_request = '';
					}
				}
				?>
				<td style="vertical-align:middle;text-align:center;background:honeydew;white-space:nowrap"><?php echo $tgl_request; ?></td> 
			<?php } ?>   
		</tr>
		<tr>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:left;white-space:nowrap">Tgl Verifikasi BON</td> 
        <?php 
			foreach ($period as $date) { 
				$tgl = $date->format("Y-m-d");
				foreach($arr2 as $m=>$row){
					if($row['tgl_input'] == $tgl && $row['no_io'] == $r['no_io']){
						$tgl_Bon = date('d-m-Y', strtotime($row['tgl_input']));
						break;
					}else{
						$tgl_Bon = '';
					}
				}
				?>
				<td style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo $tgl_Bon; ?></td> 
			<?php } ?>      
		</tr>
		<tr>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:center"></td>
		<td style="vertical-align:middle;text-align:left;white-space:nowrap">Tgl Dikeluarkan Fuel</td> 
        <?php 
			foreach ($period as $date) { 
				$tgl = $date->format("Y-m-d");
				foreach($arr2 as $m=>$row){
					if($row['tgl_input'] == $tgl && $row['no_io'] == $r['no_io'] && substr(date('d-m-Y', strtotime($row['tgl_dikeluarkan'])), 8, 11) != '0001'){
						$tgl_dikeluarkan = date('d-m-Y', strtotime($row['tgl_dikeluarkan']));
						break;
					}else{
						$tgl_dikeluarkan = '';
					}
				}
				foreach($arr2 as $m=>$row){
					if($row['tgl_input'] == $tgl && $row['no_io'] == $r['no_io']){
						$tgl_Bon = date('d-m-Y', strtotime($row['tgl_input']));
						break;
					}else{
						$tgl_Bon = '';
					}
				}
				if($tgl_dikeluarkan == '' && $tgl_Bon != ''){$bg = '#ffe4c4';}else{$bg='';}
				if($tgl_dikeluarkan != $tgl_Bon && $tgl_dikeluarkan != ''){$fn = '#FF0000';}else{$fn='';}
				?>
				<td style="vertical-align:middle;text-align:center;white-space:nowrap;background:<?php echo $bg ?>;color:<?php echo $fn ?>"><?php echo $tgl_dikeluarkan; ?></td> 
			<?php } ?>      
		</tr>        
		<?php 
	} ?>
	</tbody>
	</table> 
	<?php 
} ?> 
