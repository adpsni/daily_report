<?php
include 'index.php';
include 'include.php';
function bulan_angka($x)
{
	$x = str_replace("1", "JANUARI", $x);
	$x = str_replace("2", "FEBRUARI", $x);
	$x = str_replace("3", "MARET", $x);
	$x = str_replace("4", "APRIL", $x);
	$x = str_replace("5", "MEI", $x);
	$x = str_replace("6", "JUNI", $x);
	$x = str_replace("7", "JULI", $x);
	$x = str_replace("8", "AGUSTUS", $x);
	$x = str_replace("9", "SEPTEMBER", $x);
	$x = str_replace("10", "OKTOBER", $x);
	$x = str_replace("11", "NOVEMBER", $x);
	$x = str_replace("12", "DESEMBER", $x);
	return $x;
}

$time_sekarang = time();
$skr = date('Y-m-d', strtotime('-0 days', $time_sekarang));
$sekarang = substr($skr, 8, 2);

$tgl = $_GET['tgl'];
if (isset($_GET['bln'])) {
	$bln = $_GET['bln'];
} else {
	$bln = '';
}
if (isset($_GET['thn'])) {
	$thn1 = $_GET['thn'];
} else {
	$thn1 = substr($skr, 0, 4);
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
			<h1>Sincron FFB Quality Bulanan</h1>

		</div><!-- End Page Title -->

		<div class="row mt-3">
			<div class="col-lg-12">
				<form class="row g-2">

					<div class="col-md-2">
						<div class="input-group">
							<span class="input-group-text" id="inputGroupPrepend2">Bulan</span>
							<select id="bln" name="bln" aria-describedby="inputGroupPrepend2" class="form-control select2bs4" required>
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
							<span class="input-group-text" id="inputGroupPrepend2">Thn</span>
							<select id="thn" name="thn" aria-describedby="inputGroupPrepend2" class="form-control select2bs4" required>
								<option value="<?php echo $thn1 - 1 ?>"><?php echo $thn1 - 1 ?></option>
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
		<br>

		<div id="progress" class="progress-bar" role="progressbar" style="width:800px;height:30px;
				border-radius: 2em; 
				border: 1px solid #089975; 
				box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); 
				padding: 1px; 
				color: white; 
				font-size: 20px; 
				vertical-align: middle"></div>
		<div id="isian"></div>
	</div>
</main>


<?php
if (isset($_GET['bln']) && isset($_GET['thn'])) {
	$tahun = $_GET['thn'];
	$bulan = $_GET['bln'];
	$db = 'b' . $bulan;

	// Fetch all necessary data
	$data_unit = [];
	$res = mysqli_query($conn, "SELECT * FROM db_region WHERE em='DIVISI' AND kkr='AKTIF'");
	while ($row = mysqli_fetch_assoc($res)) {
		$data_unit[] = $row;
	}

	$fr0 = [];
	$res = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$tahun' AND periode='$bulan'");
	while ($row = mysqli_fetch_assoc($res)) {
		$fr0[$row['tgl']] = $row['ket'];
	}

	$data_harian = [];
	$res = mysqli_query($conn, "SELECT * FROM db_mutubuah WHERE tahun='$tahun' AND periode='$bulan' AND id_detail IN ('RPNS','UNRP','UNDR','KONT','LOSE','OVER','VCUT')");
	while ($row = mysqli_fetch_assoc($res)) {
		$data_harian[] = $row;
	}

	$data_bulanan = [];
	$res = mysqli_query($conn, "SELECT * FROM db_mutubuah_bln WHERE tahun='$tahun' AND id_detail IN ('RPNS','UNRP','UNDR','KONT','LOSE','OVER','VCUT')");
	while ($row = mysqli_fetch_assoc($res)) {
		$key_estate = $row['estate'] . '-' . $row['id_detail'];
		$data_bulanan[$key_estate] = ['value' => $row[$db]];
	}

	$id_array = ['RPNS', 'UNRP', 'UNDR', 'KONT', 'LOSE', 'OVER', 'VCUT'];
	$data_mutubuah = [];

	foreach ($data_unit as $unit) {
		$estate = $unit['nama_region'];

		foreach ($id_array as $row_id) {
			$total = 0;       // total nilai
			$count = 0;       // jumlah data yang dihitung

			for ($ns = 1; $ns <= 31; $ns++) {
				$tgl = 'tgl' . $ns;
				$ml = $fr0[$ns] ?? '';

				foreach ($data_harian as $rw) {
					if ($rw['estate'] === $estate && $rw['id_detail'] === $row_id && $ml === '') {
						$val = (float) $rw[$tgl];
						if ($val > 0) {
							$total += $val;
							$count++;

							$key_estate = $estate . '-' . $row_id;
							if (!isset($data_mutubuah[$key_estate])) {
								$data_mutubuah[$key_estate] = [
									'estate'    => $estate,
									'id_area'   => $rw['id_area'],
									'id_region' => $rw['id_region'],
									'id_lokasi' => $rw['id_lokasi'],
									'ket'       => $rw['ket'],
									'id_detail' => $row_id,
									'detail'    => $rw['detail'],
									'status'    => '',
									'value'     => 0,
								];
							}
						}
					}
				}
			}

			if ($total > 0 && $count > 0) {
				$key_estate = $estate . '-' . $row_id;
				$hasil_bagi = $total / $count;
				$data_mutubuah[$key_estate]['value'] = (float)$hasil_bagi; // rata-rata
			}
		}
	}


	// ================ INSERT TO DB
	$jml_data = count($data_mutubuah);
	$t = 0;

	foreach ($data_mutubuah as $v) {
		if ($v['value'] > 0) {
			$t++;
			$pt = intval($t / $jml_data * 100) . '%';

			echo '<script>
				document.getElementById("progress").innerHTML = "<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; vertical-align: middle; background-color:#006;\">' . $pt . '</div>";
				document.getElementById("isian").innerHTML = "' . $v['estate'] . ' => ' . $v['detail'] . ' : ' . $t . ' dari ' . $jml_data . ' ";
			</script>';

			$estate = mysqli_real_escape_string($conn, $v['estate']);
			$ket = mysqli_real_escape_string($conn, $v['ket']);
			$detail = mysqli_real_escape_string($conn, $v['detail']);

			$query = "INSERT INTO db_mutubuah_bln SET 
				tahun='$tahun', 
				estate='$estate', 
				ket='$ket', 
				id_detail='{$v['id_detail']}', 
				detail='$detail',
				status='{$v['status']}', 
				id_area='{$v['id_area']}', 
				id_region='{$v['id_region']}', 
				id_lokasi='{$v['id_lokasi']}',
				$db='{$v['value']}'
				ON DUPLICATE KEY UPDATE 
					detail='$detail',
					id_area='{$v['id_area']}', 
					id_region='{$v['id_region']}', 
					id_lokasi='{$v['id_lokasi']}',
					$db='{$v['value']}'";

			mysqli_query($conn, $query) or die('Query error: ' . mysqli_error($conn));
		}
	}

	echo '<script>
		document.getElementById("progress").innerHTML = "<div style=\"width: 100%; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; vertical-align: middle; background-color:#006;\">100%</div>";
		document.getElementById("isian").innerHTML = "Sukses...... ";
	</script>';
}
?>