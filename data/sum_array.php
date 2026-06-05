<?php include 'index.php';
include 'fungsi.php';
include 'include.php';  ?>

<!-- <link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>  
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
</style> -->


<?php $time_sekarang = time();
if ($user_name == 'Administrator' or $user_name == 'Admin') {
	$balik = 'BGA';
} elseif (substr($user_name, 0, 3) == 'REG' or substr($user_name, 0, 3) == 'Are' or substr($user_name, 0, 3) == 'KAL' or substr($user_name, 0, 3) == 'RIA') {
	$balik = $user_name;
} else {
	$balik = '';
}
if (isset($_GET['pu']) == '') {
	$pu = $balik;
} else {
	$pu = $_GET['pu'];
}
$pu0 = mysqli_query($conn, "SELECT * FROM db_region WHERE nama_region='$pu' and (em='BGA' or em='REGION' or em='ESTATE')  ");
if (mysqli_num_rows($pu0) == 0) {
	$pu = 'BGA';
} else {
	$pu = $pu;
}
if (!isset($_GET['pi']) || $_GET['pi'] == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = $_GET['pi'];
}
if (!isset($_GET['pl']) || $_GET['pl'] == '') {
	$pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
	$pl = $_GET['pl'];
}
if ($pi == '') {
	$pi = date("d-m-Y", strtotime("-1 days", $time_sekarang));
} else {
	$pi = date("d-m-Y", strtotime($pi));
}
if ($pl == '') {
	$pl = date("d-m-Y", strtotime("-2 days", $time_sekarang));
} else {
	$pl = date("d-m-Y", strtotime($pl));
}

$w0 = substr($pi, 0, 2);
$w1 = substr($pl, 0, 2);
$xb0 = substr($pi, 3, 2);
$xb1 = substr($pl, 3, 2);
$thn1 = substr($pi, 6, 4);
$thn2 = $thn1 - 1; //$thn2 = substr($pl,0,4);
if (substr($w0, 0, 1) == 0) {
	$ptg1 = 'tgl' . substr($w0, 1);
} else {
	$ptg1 = 'tgl' . $w0;
}
if (substr($w1, 0, 1) == 0) {
	$ptg2 = 'tgl' . substr($w1, 1);
} else {
	$ptg2 = 'tgl' . $w1;
}
if (substr($xb0, 0, 1) == 0) {
	$bln1 = substr($xb0, 1);
} else {
	$bln1 = $xb0;
}
$real_date =  $thn1 . '-' . $xb0 . '-' . $w0;
//GET BTEC	 ========================================================	
if (isset($_GET['ambil']) or isset($_GET['view']) or isset($_GET['detail'])) {
	$contoh = array();
	$mill = array();
	$per_mill = array();
	$gm = mysqli_query($conn, "SELECT * FROM db_region WHERE rank='MILL' order by nama_region  ");
	while ($m = mysqli_fetch_array($gm)) {
		array_push($mill, array("mill" => $m['nama_region']));
	}

	$api_bearer		= "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJleHAiOjE3MzcyNzY1NjIsImlzcyI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSIsImF1ZCI6Imh0dHA6Ly9sb2NhbGhvc3Q6NTAwNSJ9.oPGZ5GIaWbS4UY01lA5lcbkSS2ZDPyma91U6SXQbfvA";
	$mh_btec = curl_multi_init();
	$headers = array('Authorization: Bearer ' . $GLOBALS['api_bearer']);
	//$real_date
	foreach ($mill as $key => $val) {
		$btec = curl_init();
		curl_setopt($btec, CURLOPT_URL, 'http://btec.bumitama.com:5005/api/getdailyreport/internal/' . $real_date . "/" . $val['mill']);
		curl_setopt($btec, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($btec, CURLOPT_HTTPHEADER, $headers);
		curl_multi_add_handle($mh_btec, $btec);
		//}

		$running = null;
		do {
			curl_multi_exec($mh_btec, $running);
		} while ($running > 0);
		$result_btec =  json_decode(curl_multi_getcontent($btec), true);
		//print_r($result_btec).'<br>';
		$no = 0;
		foreach ($result_btec as $key => $val) {
			if (substr($val['vehnocode'], 0, 2) == 'DT' or substr($val['vehnocode'], 0, 2) == 'LT') {
				$int_ext_st = 'I';
			} else {
				$int_ext_st = 'E';
			}
			$divisi = substr($val['unitcode'] . $val['divcode'], 0, 4) . substr($val['unitcode'] . $val['divcode'], 5, 1);

			$ck = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$divisi' ");
			while ($r = mysqli_fetch_array($ck)) {
				$traksi = $r['traksi'];
				$status = $r['reg'];
				$idarea = $r['ar'];
				$idregion = $r['rg'];
				$idlokasi = $r['lokasi'];
			}

			if (strlen($val['unitcode']) == 4 and substr($val['dateout'], 0, 10) == $real_date) {
				$no = $no + 1;
				array_push($contoh, array("contoh" =>
				$no . '|' . $val['ticketnO2'] . '|' . $val['datein'] . '|' . $val['dateout'] . '|' . $val['millcode'] . '|' .
					$val['unigp'] . '|' . $val['unirg'] . '|' . $val['uniar'] . '|' . $val['unitcode'] .
					$val['divcode'] . '|' . $val['netto'] . '|' . $val['vehnocode'] . '|' . $int_ext . '<br>'));

				array_push($per_mill, array(
					"trpname" => $val['trpname'],
					"productcode" => $val['productcode'],
					"idwb" => $val['idwb'],
					"millcode" => $val['millcode'],
					"ticketnO2" => $val['ticketnO2'],
					"spbno" => $val['spbno'],
					"unigp" => $val['unigp'],
					"unirg" => $val['unirg'],
					"uniar" => $val['uniar'],
					"unitcode" => $val['unitcode'],
					"divcode" => $val['divcode'],
					"vehnocode" => $val['vehnocode'],
					"driver" => $val['driver'],
					"datein" => $val['datein'],
					"dateout" => $val['dateout'],
					"jmlhjjg" => $val['jmlhjjg'],
					"weI1ST" => $val['weI1ST'],
					"weI2ND" => $val['weI2ND'],
					"netto" => $val['netto'],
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
?>

<main id="main" class="main">
	<div id="zoom_content">
		<div class="pagetitle">
			<h1>Data btec.bumitama.com</h1>
		</div><!-- End Page Title -->


		<div class="row">
			<div class="col-lg-12">
				<!-- Browser Default Validation -->
				<form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">

					<div class="col-md-2">
						<div class="input-group-prepend">
							<span class="input-group-text">Unit</span>
							<select name="pu" class="form-control select2bs4">
								<option value="<?php echo $pu ?>"><?php echo uk($pu) ?></option>
								<?php $q2 = mysqli_query($conn, "select * from db_region where em='BGA' or em='REGION' or em='ESTATE' ");
								while ($data = mysqli_fetch_array($q2)) {
									if ($pu == $data['nama_region']) {
										$f = 'disabled';
									} else {
										$f = '';
									}
									echo "<option value=" . $data['nama_region'] . " $f>" . uk($data['nama_region']) . "</option>";
								} ?>
							</select>
						</div>
					</div>

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text">Tgl Hi</span>
							<input type="text" name="pi" id="pi" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />
							<span class="input-group-text">
								<a id="download" name="download"><img src="../img/excel-icon.jpeg" class="fa-align-center" style="cursor:pointer; width:17px; height:17px"></a>
							</span>
						</div>
					</div>

					<div class="col-1">
						<button type="submit" name="view" id="view" class="btn btn-primary">View btec</button>
					</div>
					<?php if ($fullname == 'fahrul.fauzi' or $fullname == 'muhammad.nursani') { ?>
						<div class="col-1">
							<button type="submit" name="ambil" id="ambil" class="btn btn-success">Get btec</button>
						</div>
						<div class="col-2">
							<button type="submit" name="simpan" id="simpan" class="btn btn-warning">Calculate to [Daily Report]</button>
						</div>
					<?php } ?>
					<div class="col-2">
						<a id="download2" name="download2" class="btn btn-success">Download Detail</a>
					</div>

				</form>
			</div>
		</div>
		<br>
		<div id="progress" class="progress-bar" role="progressbar" style="width:590px;border:1px solid #ccc;"></div>
		<div id="isian"></div>
	</div>
</main>
<?php
// MENGAMBIL DATA DARI btec.bumitama.com =============================================>
if (isset($_GET['ambil'])) {
	//INSERT DAN UPDATE KE TABLE db_produksi_aktual_harian		
	$udt = $total_tonase = 0;
	//======================================
	$db_hasil = mysqli_query($conn, 'select * from db_region');
	foreach ($result_btec as $key => $v0) {
		$ticketnO2 = $v0['ticketnO2'];
		$udt++;
		if (strlen($v0['unitcode']) == 4 and substr($v0['dateout'], 0, 10) == $real_date) {
			$tgl_btec = substr($v0['dateout'], 0, 10);
			$div_btec = $v0['unitcode'] . $v0['divcode'];
			$div_data = substr($div_btec, 0, 4) . substr($div_btec, 5, 1);
			$do = date('H', strtotime($v0['dateout']));
			if ($do >= 0 and $do < 2) {
				$jam = 2;
			} elseif ($do >= 2 and $do < 4) {
				$jam = 4;
			} elseif ($do >= 4 and $do < 6) {
				$jam = 6;
			} elseif ($do >= 6 and $do < 8) {
				$jam = 8;
			} elseif ($do >= 8 and $do < 10) {
				$jam = 10;
			} elseif ($do >= 10 and $do < 12) {
				$jam = 12;
			} elseif ($do >= 12 and $do < 14) {
				$jam = 14;
			} elseif ($do >= 14 and $do < 16) {
				$jam = 16;
			} elseif ($do >= 16 and $do < 18) {
				$jam = 18;
			} elseif ($do >= 18 and $do < 20) {
				$jam = 20;
			} elseif ($do >= 20 and $do < 22) {
				$jam = 22;
			} elseif ($do >= 22 and $do < 24) {
				$jam = 24;
			}

			foreach ($db_hasil as $row_hsl) {
				if ($row_hsl['nama_region'] == $div_data) {
					$id_area = $row_hsl['ar'];
					$id_region = $row_hsl['rg'];
					$id_lokasi = $row_hsl['lokasi'];
					$status = $row_hsl['reg'];
					$traksi_est = $row_hsl['traksi'];
				}
			}

			if (substr($v0['vehnocode'], 0, 2) == 'DT') {
				$int_ext = 'I';
			} else {
				$int_ext = 'E';
			}

			echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
		document.getElementById("isian").innerHTML="Update : ' . $udt . ' to ' . count($result_btec) . ' => ' . $real_date . ' | ' . $v0['millcode'] . ' => ' . $v0['ticketnO2'] . ' => ' . $v0['dateout'] . ')";</script>';

			$weI1ST = ($v0['weI1ST'] / 1000);
			$weI2ND = ($v0['weI2ND'] / 1000);
			$netto = ($v0['netto'] / 1000);
			$last_update = date('Y-m-d H:i:s');
			mysqli_query($conn, "INSERT INTO db_produksi_btec  set
				ticket='$v0[ticketnO2]',
				nospb='$v0[spbno]',
				transaksi='$real_date',
				datein='$v0[datein]',
				dateout='$v0[dateout]',
				mill='$v0[millcode]',
				traksi='$traksi_est',
				estate='$div_data',
				status='$status',
				id_area='$id_area',
				id_region='$id_region',
				id_lokasi='$id_lokasi',
				kendaraan='$v0[vehnocode]',
				driver='$v0[driver]',
				jjg='$v0[jmlhjjg]',
				wei1st='$weI1ST',
				wei2nd='$weI2ND',
				netto='$netto',
				int_ext='$int_ext',
				jam='$jam',
				last_update='$last_update'
				ON DUPLICATE KEY UPDATE
					transaksi='$real_date',
					datein='$v0[datein]',
					dateout='$v0[dateout]',
					traksi='$traksi_est',
					estate='$div_data',
					status='$status',
					id_area='$id_area',
					id_region='$id_region',
					id_lokasi='$id_lokasi',
					kendaraan='$v0[vehnocode]',
					driver='$v0[driver]',
					jjg='$v0[jmlhjjg]',
					wei1st='$weI1ST',
					wei2nd='$weI2ND',
					netto='$netto',
					int_ext='$int_ext',
					jam='$jam',
					last_update='$last_update'

				");
		}
	}
	//=======================================
	$stop = microtime(true);
	$durasi = $stop - $start;
	//=======================================	
	//echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';	
	//echo '<script language="javascript">alert("Proses ambil data dari [btec.bumitama.com] selesai...");</script>';
}
// MENAMPILKAN DATA DATI db_produksi_aktual_harian =============================================>
if (isset($_GET['view'])) {
	echo '                                       

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="table_list" class="table-hover table-bordered" width="100%">
<thead>   
<tr class="text-white bg-primary" style="border: 1px solid black">                            
<th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center">UNIT</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">WEI1ST</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">WEI2ND</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">NETTO</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">RIT</th></tr>';
	$no = 0;
	if ($pu == 'BGA') {
		$rg = mysqli_query($conn, "SELECT * FROM db_region where em='BGA' or em='REGION' order by bg ");
	} elseif ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU') {
		$rg = mysqli_query($conn, "SELECT * FROM db_region where kkr='$pu' and (rank='LOK' or rank='REG' or rank='AREA' or rank='ESTATE') order by data_order,kelompok ");
	} elseif (substr($pu, 0, 3) == 'REG') {
		$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (rank='AREA' and kelompok='$pu') or (rank='ESTATE' and reg='$pu') order by data_order,kelompok ");
	} elseif (substr($pu, 0, 4) == 'Area') {
		$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or (ar='$pu' and em='ESTATE') or (ar='$pu' and em='DIVISI' and kkr='AKTIF') order by ar ");
	} elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
		$rg = mysqli_query($conn, "SELECT * FROM db_region where nama_region='$pu' or(kelompok='$pu' and kkr='AKTIF')  ");
	}
	while ($tp = mysqli_fetch_array($rg)) {
		$no++;
		$region = $tp['nama_region'];
		if (substr($region, 0, 7) == 'Area_2A') {
			$region = 'Area_2';
		} else {
			$region = $region;
		}

		if ($no == 1) {
			$bb = '#96CBCB';
			$tebal = 'strong';
		} elseif ($pu == 'BGA' and ($region == 'KALTENG' or $region == 'KALBAR' or $region == 'RIAU')) {
			$bb = '#CFF';
			$tebal = 'strong';
		} elseif (substr($region, 0, 4) == 'Area' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
			$bb = '#FFC';
			$tebal = 'strong';
		} elseif (substr($region, 0, 3) == 'REG' and ($pu == 'KALTENG' or $pu == 'KALBAR' or $pu == 'RIAU' or substr($pu, 0, 3) == 'REG')) {
			$bb = '#CFF';
			$tebal = 'strong';
		} elseif (substr($region, 0, 3) == 'REG' and substr($pu, 0, 3) == 'BGA') {
			$bb = '#FFC';
			$tebal = 'strong';
		} elseif (substr($region, 0, 2) == 'Ar' and substr($pu, 0, 4) == 'Area') {
			$bb = '#FFC';
			$tebal = 'strong';
		} elseif (strlen($region) == 4 and substr($pu, 0, 4) == 'Area') {
			$bb = '#FFC';
			$tebal = 'strong';
		} else {
			$bb = '#FFF';
			$tebal = '';
		}


		if (substr($region, 0, 3) == 'BGA') {
			$a = "unigp";
			$b = "''";
			$c = "unitcode";
			$d = "dateout";
		} elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
			$a = "unigp";
			$b = $region;
			$c = "unitcode";
			$d = "dateout";
		} elseif (substr($region, 0, 3) == 'REG') {
			$a = "unirg";
			$b = ur($region);
			$c = "unitcode";
			$d = "dateout";
		} elseif (substr($region, 0, 3) == 'Are') {
			$a = "uniar";
			$b = uk($region);
			$c = "unitcode";
			$d = "dateout";
		} elseif (substr($region, 3, 1) == 'E' and strlen(substr($region, 4, 1)) == '') {
			$a = "unitcode";
			$b = substr($region, 0, 4);
			$c = "unitcode";
			$d = "dateout";
		}
		if (number_format(substr($region, 4, 1), 0) > 0) {
			$a1 = "unitcode";
			$a2 = "divcode";
			$b1 =  substr($region, 0, 4);
			$b2 =  '0' . substr($region, 4, 1);
		}

		$weI1ST = $weI2ND = $netto = $rit = 0;
		foreach ($per_mill as $key => $val) {
			//if(substr($val['dateout'],0,10)==$real_date){
			if (number_format(substr($region, 4, 1), 0) > 0) { //and substr($val['dateout'],0,10)==$real_date
				if ($val[$a1] == $b1 and $val[$a2] == $b2) {
					$weI1ST += $val['weI1ST'];
					$weI2ND += $val['weI2ND'];
					$netto += $val['netto'];
					$rit = $rit + 1;
				} else {
					$weI1ST = $weI1ST;
					$weI2ND = $weI2ND;
					$netto = $netto;
					$rit = $rit;
				}
			} elseif (substr($region, 0, 3) == 'BGA') {
				if ($val[$a] > '' and strlen($val[$c]) == 4) { //and substr($val[$d],0,10)==$real_date
					$weI1ST += $val['weI1ST'];
					$weI2ND += $val['weI2ND'];
					$netto += $val['netto'];
					$rit = $rit + 1;
				} else {
					$weI1ST = $weI1ST;
					$weI2ND = $weI2ND;
					$netto = $netto;
					$rit = $rit;
				}
			} else {
				if ($val[$a] == $b and strlen($val[$c]) == 4) {  //and substr($val[$d],0,10)==$real_date
					$weI1ST += $val['weI1ST'];
					$weI2ND += $val['weI2ND'];
					$netto += $val['netto'];
					$rit = $rit + 1;
				} else {
					$weI1ST = $weI1ST;
					$weI2ND = $weI2ND;
					$netto = $netto;
					$rit = $rit;
				}
			}
			//}
		}

		echo '<tr class="' . $tebal . '" >
			<td style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;background-color:' . $bb . '">' . uk($region) . '</td>
			<td style="vertical-align:middle;text-align:right;background-color:' . $bb . '">' . number_format($weI1ST, 0) . '</td>
			<td style="vertical-align:middle;text-align:right;background-color:' . $bb . '">' . number_format($weI2ND, 0) . '</td>
			<td style="vertical-align:middle;text-align:right;background-color:' . $bb . '">' . number_format($netto, 0) . '</td>
			<td style="vertical-align:middle;text-align:right;background-color:' . $bb . '">' . number_format($rit, 0) . '</td>
			</tr>';
	}
	echo '</table>
		</div>
		</div></div></div></div></section>';
}
// PROSES DATA KE db_produksi_aktual_harian =============================================>
if (isset($_GET['simpan'])) {
	$db_hasil = mysqli_query($conn, 'select * from db_region');
	// $real_date =  $thn1.'-'.$xb0.'-'.$w0;
	// foreach ($dtgl as $key => $y) {
	$loop = (int)date('d', strtotime($real_date));
	$bln1 = (int)date('m', strtotime($real_date));
	$thn1 = (int)date('Y', strtotime($real_date));

	$tgl_update = 'tgl' . $loop;

	$est_prd = array();
	$total_tonase = 0;
	$db_produksi = mysqli_query($conn, "SELECT estate,sum(netto) as netto, sum(jjg) as janjang from db_produksi_btec where
									year(dateout)='$thn1' and month(dateout)='$bln1' and day(dateout)='$loop' group by estate ");
	while ($row_prd = mysqli_fetch_array($db_produksi)) {
		array_push($est_prd, array('v' => $row_prd['estate'], 'n' => $row_prd['netto'], 'j' => $row_prd['janjang']));
	}
	$udt = 0;
	foreach ($est_prd as $key => $v2) {
		$udt++;
		$percent = intval($udt / count($est_prd) * 100) . "%";
		$bt_estate = $v2['v'];
		$bt_netto = $v2['n'];
		$bt_jjg = $v2['j'];

		foreach ($db_hasil as $row_hsl) {
			if ($row_hsl['nama_region'] == $bt_estate) {
				$id_area = $row_hsl['ar'];
				$id_region = $row_hsl['rg'];
				$id_lokasi = $row_hsl['lokasi'];
				$status = $row_hsl['reg'];
			}
		}

		$cek = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian where
			tahun='$thn1' and periode='$bln1' and estate='$bt_estate' and ket='Aktual' and id_detail='PRDT' ");
		$total_tonase += $bt_netto;
		$print_total = number_format($total_tonase, 0);

		mysqli_query($conn, "INSERT INTO db_produksi_aktual_harian set
					tahun='$thn1',
					periode='$bln1',
					estate='$bt_estate',
					id_area='$id_area',
					id_region='$id_region',
					id_lokasi='$id_lokasi',
					ket='Aktual',
					id_detail='PRDT',
					detail='Produksi (Ton)',
					status='$status',
					" . $tgl_update . "='$bt_netto'
					ON DUPLICATE KEY UPDATE
					id_area='$id_area',
					id_region='$id_region',
					id_lokasi='$id_lokasi',
					detail='Produksi (Ton)',
					status='$status',
					" . $tgl_update . "='$bt_netto'					
				");

		mysqli_query($conn, "INSERT INTO db_produksi_aktual_harian set
					tahun='$thn1',
					periode='$bln1',
					estate='$bt_estate',
					id_area='$id_area',
					id_region='$id_region',
					id_lokasi='$id_lokasi',
					ket='Aktual',
					id_detail='PRDJ',
					detail='Produksi (Janjang)',
					status='$status',
					" . $tgl_update . "='$bt_jjg'
					ON DUPLICATE KEY UPDATE
					id_area='$id_area',
					id_region='$id_region',
					id_lokasi='$id_lokasi',
					detail='Produksi (Janjang)',
					status='$status',
					" . $tgl_update . "='$bt_jjg'
				");
		echo '<script language="javascript">
				document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
				document.getElementById("isian").innerHTML="Update : ' . date_str($real_date) . ' | ' . $bt_estate . ' | ' . round($bt_netto, 2) . '/ ' . $print_total . ' ton => (' . $udt . ' dari ' . count($est_prd) . ')";</script>';
	}
	// }
	echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
	echo '<script language="javascript">alert("Proses ke Produksi Harian selesai...");</script>';
	// echo '<br>';
	// echo json_encode($est_prd);
}

if (isset($_GET['detailXX'])) {
	echo '	
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">'; ?>
	<a href="#" onclick="Copy1('example');return false;" class="btn btn-success">Copy Text</a>
	<br><br>
<?php echo '
<div class="table-responsive">        
<table id="table_list2" class="table-hover table-bordered" width="100%">
<thead>   
<tr class="text-white bg-primary" style="border: 1px solid black">                            
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Ticket</th>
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
		</tr>';
	foreach ($per_mill as $key => $f) {
		echo '<tr>
			<td style="vertical-align:middle;text-align:center;">' . $f['ticketnO2'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . date("Y-m-d", strtotime($f['dateout'])) . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['datein'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['dateout'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['millcode'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['traksi'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['divisi'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['status'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['area'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['region'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['lokasi'] . '</td>
			<td style="vertical-align:middle;text-align:left;">' . $f['vehnocode'] . '</td>
			<td style="vertical-align:middle;text-align:right;">' . $f['weI1ST'] . '</td>
			<td style="vertical-align:middle;text-align:right;">' . $f['weI2ND'] . '</td>
			<td style="vertical-align:middle;text-align:right;">' . $f['netto'] . '</td>
			<td style="vertical-align:middle;text-align:center;">' . $f['int_ext'] . '</td>
			</tr>';
	}
	echo '</table>
	</div>
			</div></div></div></div></section>';
} // end isset

// PISAH PRODUKSI INTERNAL/EKSTERNAL =============================================>
if (isset($_GET['status_angkutan'])) {
	$udt = 0;
	foreach ($per_mill as $key => $val) {
		$udt++;
		$percent = intval($udt / count($per_mill) * 100) . "%";
		$kendaraan = $val['vehnocode'];
		$int_ext = $val['int_ext'];
		echo $kendaraan . ' | ' . $int_ext . '<br>';
		mysqli_query($conn, "update db_produksi_btec set int_ext='$int_ext' where kendaraan='$kendaraan' and year(dateout)='$thn1' ");
		echo '<script language="javascript">
		document.getElementById("progress").innerHTML="<div style=\"width: ' . $percent . '; height:25px; background-color:#006;\">' . $percent . '</div>";
		document.getElementById("isian").innerHTML="Update : ' . $kendaraan . ' | ' . $int_ext . ')";</script>';
	}
	//=======================================	
	echo '<script language="javascript">document.getElementById("progress").innerHTML="<div style=\"width:100%; height:25px; background-color:#006;\">100%</div>";</script>';
	echo '<script language="javascript">alert("Proses Identitas Kendaraan selesai...");</script>';
}
?>

<script type="text/javascript">
	$(document).ready(function() {
		$("#pi, #pl").datepicker({
			buttonImageOnly: true,
			changeMonth: true,
			changeYear: true,
			dateFormat: "dd-mm-yy"
		});

		var table_list = $('#table_list').DataTable({
			"aLengthMenu": [
				[10, 25, 50, 100, -1],
				[10, 25, 50, 100, "All"]
			],
			"iDisplayLength": 50,
			//responsive: true,
			//paging: false,	   		
			bSort: false,
			fixedColumns: true,
			fixedColumns: {
				left: 2
			},
			fixedHeader: {
				header: true,
				footer: true
			}
		});

		var table_list2 = $('#table_list2').DataTable({
			"aLengthMenu": [
				[10, 25, 50, 100, -1],
				[10, 25, 50, 100, "All"]
			],
			"iDisplayLength": 50,
			//responsive: true,
			//paging: false,	   		
			bSort: false,
			fixedColumns: true,
			fixedColumns: {
				left: 2
			},
			fixedHeader: {
				header: true,
				footer: true
			}
		});
	});
</script>
<script type="text/javascript">
	$(document).ready(function() {
		$('#download').click(function() {
			unt = document.getElementById('pu').value;
			var url = "../Excel/excel_produksi_btec_xlsx?pu=" + unt + "&pi=<?php echo $real_date ?>";
			window.location.href = url;
		});

		$('#download2').click(function() {
			pu = document.getElementById('pu').value;
			pi = document.getElementById('pi').value;
			var url = "../Excel/excel_produksi_btec_detail?pu=" + pu + "&pi=" + pi;
			window.location.href = url;
		});

	});
</script>