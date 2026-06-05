<?php include 'index.php';
include 'fungsi.php'; //include 'footer.php'; include 'conn.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();
$skr = date("Y-m-d", strtotime("-0 days", $time_sekarang));
$sekarang = substr($skr, 8, 2);

if (isset($_GET['bln'])) {
	$bln = $_GET['bln'];
} else {
	$bln = '';
}
if (isset($_GET['thn'])) {
	$thn1 = $_GET['thn'];
} else {
	$thn1 =  substr($skr, 0, 4);
}
if (substr(substr($skr, 5, 2), 0, 1) == 0) {
	$bulan = substr(substr($skr, 5, 2), 1);
} else {
	$bulan = substr($skr, 5, 2);
}
if (isset($_GET['bln'])) {
	$bln1 = $bln;
} else {
	$bln1 = $bulan;
}
if ($bln1 == 10) {
	$periode = 'OKTOBER';
} elseif ($bln1 == 11) {
	$periode = 'NOVEMBER';
} elseif ($bln1 == 12) {
	$periode = 'DESEMBER';
} else {
	$periode = bulan_angka($bln1);
}
?>
<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>Sincron Traksi Bulanan</h1>
			<nav>
				<ol class="breadcrumb">
				</ol>
			</nav>
		</div><!-- End Page Title -->

		<div class="row">
			<div class="col-lg-12">
				<form class="row g-2">

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Bulan</span>
							<select id="bln" name="bln" aria-describedby="inputGroupPrepend2" class="form-select" required>
								<option value="<?php echo $bln1 ?>" selected><?php echo $periode ?></option>
								<option value="1" <?php if ($bln1 == 1) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>JANUARI</option>
								<option value="2" <?php if ($bln1 == 2) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>FEBRUARI</option>
								<option value="3" <?php if ($bln1 == 3) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>MARET</option>
								<option value="4" <?php if ($bln1 == 4) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>APRIL</option>
								<option value="5" <?php if ($bln1 == 5) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>MEI</option>
								<option value="6" <?php if ($bln1 == 6) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>JUNI</option>
								<option value="7" <?php if ($bln1 == 7) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>JULI</option>
								<option value="8" <?php if ($bln1 == 8) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>AGUSTUS</option>
								<option value="9" <?php if ($bln1 == 9) {
																		echo 'disabled';
																	} else {
																		echo '';
																	} ?>>SEPTEMBER</option>
								<option value="10" <?php if ($bln1 == 10) {
																			echo 'disabled';
																		} else {
																			echo '';
																		} ?>>OKTOBER</option>
								<option value="11" <?php if ($bln1 == 11) {
																			echo 'disabled';
																		} else {
																			echo '';
																		} ?>>NOVEMBER</option>
								<option value="12" <?php if ($bln1 == 12) {
																			echo 'disabled';
																		} else {
																			echo '';
																		} ?>>DESEMBER</option>
							</select>
						</div>
					</div>

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Tahun</span>
							<select id="thn" name="thn" aria-describedby="inputGroupPrepend2" class="form-control" required>
								<option value="<?php echo $thn1 ?>" selected><?php echo $thn1 ?></option>
							</select>
						</div>
					</div>
					<div class="col-2">
						<button id="aksi" class="btn btn-primary">Kalkulasi</button>
					</div>
				</form>
			</div>
		</div>
		<!-- ============================================================== -->
		<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
		<div id="isian"></div>
	</div>
</main>

<?php
$today = date("d-m-Y");
$tmin = date('01-m-Y', strtotime($today));
$tmax = date('t-m-Y', strtotime($today));

if (isset($_GET['bln'])) {
	$tahun = $_GET['thn'];
	$bulan = $_GET['bln'];
	$db = 'b' . $bulan;
	//================================ 
	//$d = 0;
	//$data1=mysqli_query($conn, "select left(kendaraan,2) as intext,kendaraan,estate from db_produksi_btec where year(dateout)='$tahun' and month(dateout)='$bulan' ");
	//while($r = mysqli_fetch_array($data1)) {$ua = $r['intext']; $kendaraan = $r['kendaraan']; $estate = $r['estate']; if($ua=='DT'){$int_ext='I';}else{$int_ext='E';}
	//mysqli_query($conn,"update db_produksi_btec set int_ext='$int_ext' where year(dateout)='$tahun' and month(dateout)='$bulan' and kendaraan='$kendaraan' ");
	//$pt = intval($d/mysqli_num_rows($data1) * 100)."%";
	//echo '<script language="javascript">document.getElementById("isian").innerHTML=" Cek : '.mysqli_num_rows($data1).' | '.$pt.' | '.$estate.' | '.$kendaraan.' | '.$int_ext.' ";</script';	
	//}

	$data = array();
	$f = 0;
	$unhtks = mysqli_query($conn, "select * from db_trs_harian where tahun='$tahun' and periode='$bulan' group by traksi,status,id_detail,ket order by traksi,ket ");
	while ($r = mysqli_fetch_array($unhtks)) {
		$trs = $r['traksi'];
		$idd = $r['id_detail'];
		$sts = $r['status'];
		$lks = $r['id_lokasi'];
		$rgn = $r['id_region'];
		$are = $r['id_area'];
		$ket = $r['ket'];
		$dtl = $r['detail'];
		$f++;
		$sum = $j = 0;
		for ($t = 1; $t <= 31; $t++) {
			$tgl = 'tgl' . $t;
			$fr0 = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$tahun' and periode='$bulan' and tgl='$t' ");
			while ($fr = mysqli_fetch_array($fr0)) {
				$ml = $fr['ket'];
			}
			$pbg = mysqli_query($conn, "select sum($tgl) as tgl from db_trs_harian where tahun='$tahun' and periode='$bulan' and traksi='$trs' and id_detail='$idd' and ket='$ket' and status='$sts' ");
			while ($r2 = mysqli_fetch_array($pbg)) {
				if ($r2['tgl'] > 0) {
					if (($idd == 'UNOP' or $idd == 'OTAB') and ($ml == 'L' or $ml == 'M')) { //or $idd=='PPMT'
						$j = $j;
						$sum = $sum;
					} else {
						$j++;
						$sum += $r2['tgl'];
					}
				} else {
					$j = $j;
					$sum = $sum;
				}
			}
			$pt = intval($j / 31 * 100) . "%";
			echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: ' . $pt . '; height:25px; background-color:#006;\">' . $pt . '</div>";
		document.getElementById("isian").innerHTML=" Mempersiapkan : ' . $f . ' dari ' . mysqli_num_rows($unhtks) . ' | ' . $idd . ' | ' . $trs . ' | Tgl ' . $t . ' => ' . round($r2['tgl'], 0) . ' (' . $j . ') ";
		</script>';

			if ($sum == 0 or $j == 0) {
				$sum2 = 0;
			} else {
				if ($idd == 'UNOP'  or $idd == 'OTAB') { //or $idd=='PPMT'
					$sum2 = round($sum / $j, 0);
				} else {
					$sum2 = $sum;
				}	//$sum.'/'.$j.'='.$sum/$j;
			}
		}
		//echo $trs.' | '.$idd.' | '.$lks.' | '.$rgn.' | '.$are.' | '.$sts.' | '.$ket.' | '.$dtl.' | '.$sum2.'<br>';
		array_push($data, array('trs' => $trs, 'idd' => $idd, 'lks' => $lks, 'rgn' => $rgn, 'are' => $are, 'sts' => $sts, 'ket' => $ket, 'dtl' => $dtl, 'sum' => $sum2));
	}
	//echo json_encode($data);
	//================================
	$hsl = 0;
	foreach ($data as $key => $v) {
		$traksi = $v['trs'];
		$id_detail = $v['idd'];
		$id_lokasi = $v['lks'];
		$id_region = $v['rgn'];
		$id_area = $v['are'];
		$status = $v['sts'];
		$keterangan = $v['ket'];
		$detail = $v['dtl'];
		$total = $v['sum'];
		$hsl++;
		$percent = intval($hsl / count($data) * 100) . "%";
		$cek = mysqli_query($conn, "select * from db_trs_bln where tahun='$tahun' and traksi='$traksi' and status='$status' and id_detail='$id_detail' and ket='$keterangan' ");
		if (mysqli_num_rows($cek) == 0) {
			mysqli_query($conn, "INSERT INTO db_trs_bln (tahun,traksi,id_area,id_region,id_lokasi,ket,id_detail,detail,status, " . $db . ") VALUES 
						('$tahun','$traksi','$id_area','$id_region','$id_lokasi','$keterangan','$id_detail','$detail','$status','$total' );");
			echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
		document.getElementById("isian").innerHTML="Insert => ' . $traksi . ' | ID : ' . $id_detail . ' - ' . $detail . ' | ' . $keterangan . ' | (' . $i . ' dari 7)";
		</script>';
			//echo 'Insert : '.$traksi.' | '.$id_area.' | '.$id_region.' | '.$id_lokasi.' | '.$keterangan.' | '.$id_detail.' | '.$detail.' | '.$status.' | '.$total.'<br>';		
		} else {
			mysqli_query($conn, "update db_trs_bln set " . $db . "='$total' where tahun='$tahun' and traksi='$traksi' and status='$status' and id_detail='$id_detail' and ket='$keterangan' ");
			echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
		document.getElementById("isian").innerHTML="Update => ' . $traksi . ' | ID : ' . $id_detail . ' - ' . $detail . ' | ' . $keterangan . ' | (' . $i . ' dari 7)";
		</script>';
			//echo 'Update : '.$traksi.' | '.$id_area.' | '.$id_region.' | '.$id_lokasi.' | '.$keterangan.' | '.$id_detail.' | '.$detail.' | '.$status.' | '.$total.'<br>';
		}
	} //end foreach
	//================================
	echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
	echo '<script language="javascript">alert("Proses sincron Data [Management Panen Bulanan] selesai...");</script>';
} //$_GET['tgl'] 
?>