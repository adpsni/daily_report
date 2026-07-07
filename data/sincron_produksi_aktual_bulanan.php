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
			<h1>Sincron Produksi Aktual Bulanan</h1>
			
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


					<div class="col-4 d-flex gap-2">
						<button id="aksi" class="btn btn-primary">Sinc WB</button>
						<button type="submit" name="sync_blok" value="1" id="calc_blok" class="btn btn-info">Sinc TBS Internal / Blok </button>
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
<?php
if (isset($_GET['sync_blok']) && $_GET['sync_blok'] == 1) {
    $month = (int)$_GET['bln'];
    $year  = (int)$_GET['thn'];

    if (!function_exists('bagi')) {
        function bagi($a, $b) { return ($a == 0 || $b == 0) ? 0 : $a / $b; }
    }
    if (!function_exists('growth')) {
        function growth($a, $b) { return ($a == 0 || $b == 0) ? 0 : (($a - $b) / $a) * 100; }
    }

    $pesan = [];
    $yes = $no = 0;

    // Ambil data dari API eksternal
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_PORT => "5146",
        CURLOPT_URL => "http://192.168.7.80:5146/tbs/tbsblok?month=$month&year=$year",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_CUSTOMREQUEST => "GET",
        CURLOPT_HTTPHEADER => [
            "Accept: */*",
            "User-Agent: Thunder Client (https://www.thunderclient.com)"
        ],
    ]);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        echo "<div class='alert alert-danger m-3'>Gagal ambil data dari API: $err</div>";
    } else {
        $data = json_decode($response, true);
        if (!$data || count($data) === 0) {
            echo "<div class='alert alert-warning m-3'>Data kosong dari API. Tidak ada yang diproses.</div>";
        } else {
            $merged = [];
            foreach ($data as $row) {
                $key = $row['Estate'] . $row['Blok'];
                if (!isset($merged[$key])) {
                    $merged[$key] = [
                        'Tahun' => $row['Tahun'],
                        'Estate' => $row['Estate'],
                        'Blok'   => $row['Blok'],
                        'Divisi' => $row['Divisi'],
                        'Unit'   => $row['Estate'] . $row['Divisi'],
                        'TahunTanam' => $row['TahunTanam'],
                        'ActualProduksiTonase' => 0,
                        'ActualProduksiJenjang' => 0,
                    ];
                }
                $merged[$key]['ActualProduksiTonase'] += (float) $row['ActualProduksiTonase'];
                $merged[$key]['ActualProduksiJenjang'] += (float) $row['ActualProduksiJenjang'];
            }

            // TAMPILKAN TABEL PREVIEW
            echo '<div class="container-fluid mt-4">';
            echo '<div class="card p-3 shadow-sm">';
            echo '<div class="d-flex justify-content-between align-items-center mb-3">';
            echo '<h5 class="m-0">Preview Data Produksi Blok (Akan Diinsert)</h5>';
            
            echo '<div class="d-flex gap-2 align-items-center">';
            if (!isset($_GET['save_blok']) || $_GET['save_blok'] != 1) {
                echo '<form method="GET" action="" class="m-0">';
                foreach ($_GET as $key => $val) {
                    if ($key != 'save_blok') {
                        echo '<input type="hidden" name="'.htmlspecialchars($key).'" value="'.htmlspecialchars($val).'">';
                    }
                }
                echo '<input type="hidden" name="save_blok" value="1">';
                echo '<button type="submit" class="btn btn-success btn-sm"><i class="bi bi-save"></i> Simpan Data ke Database</button>';
                echo '</form>';
            }
            echo '<div class="input-group input-group-sm" style="width: auto;">';
            echo '<span class="input-group-text">Export</span>';
            echo '<select id="exportFormatBlok" class="form-select form-select-sm" style="min-width:140px;">';
            echo '<option value="" selected>--</option>';
            echo '<option value="1">Excel Indonesia</option>';
            echo '<option value="2">Excel English</option>';
            echo '</select>';
            echo '<span class="input-group-text" style="cursor:pointer;" onclick="doExportBlok()">';
            echo '<i class="bi bi-download"></i>';
            echo '</span>';
            echo '</div>';
            echo '</div>'; // close d-flex gap-2
            
            echo '</div>';
            echo '<div style="max-height: 500px; overflow-y: auto;">';
            echo '<table id="previewTableBlok" class="table table-bordered table-striped table-hover m-0">';
            echo '<thead class="table-dark" style="position: sticky; top: 0; z-index: 1;">';
            echo '<tr>';
            echo '<th>Tahun</th>';
            echo '<th>Estate</th>';
            echo '<th>Divisi</th>';
            echo '<th>Blok</th>';
            echo '<th>Tahun Tanam</th>';
            echo '<th style="text-align:right">Aktual Tonase (kg)</th>';
            echo '<th style="text-align:right">Aktual Janjang</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
            
            $total_ton = 0;
            $total_jjg = 0;
            foreach ($merged as $item) {
                echo '<tr>';
                echo '<td>' . htmlspecialchars($item['Tahun']) . '</td>';
                echo '<td>' . htmlspecialchars($item['Estate']) . '</td>';
                echo '<td>' . htmlspecialchars($item['Divisi']) . '</td>';
                echo '<td>' . htmlspecialchars($item['Blok']) . '</td>';
                echo '<td>' . htmlspecialchars($item['TahunTanam']) . '</td>';
                echo '<td style="text-align:right">' . number_format($item['ActualProduksiTonase'], 2) . '</td>';
                echo '<td style="text-align:right">' . number_format($item['ActualProduksiJenjang'], 0) . '</td>';
                echo '</tr>';
                $total_ton += $item['ActualProduksiTonase'];
                $total_jjg += $item['ActualProduksiJenjang'];
            }
            echo '</tbody>';
            echo '<tfoot style="background-color: #e9ecef; font-weight: bold; position: sticky; bottom: 0;">';
            echo '<tr><td colspan="5" style="text-align:right">TOTAL:</td>';
            echo '<td style="text-align:right">' . number_format($total_ton, 2) . '</td>';
            echo '<td style="text-align:right">' . number_format($total_jjg, 0) . '</td>';
            echo '</tr>';
            echo '</tfoot>';
            echo '</table>';
            echo '</div>'; // close table responsive
            
?>
<script>
function doExportBlok(){
	var f = document.getElementById("exportFormatBlok").value;
	if(f == ""){
		document.getElementById("exportFormatBlok").focus();
		return;
	}
	var locale = (f == "1") ? "id" : "en";
	exportTableToExcelBlok("previewTableBlok", "Data_Produksi_Blok_<?php echo $month . '_' . $year; ?>", locale);
}

function exportTableToExcelBlok(tableID, filename, locale){
	var table = document.getElementById(tableID);
	var cloneTable = table.cloneNode(true);
	
	cloneTable.setAttribute("border", "1");
	
	var ths = cloneTable.querySelectorAll("th");
	for(var i=0; i<ths.length; i++){
		ths[i].style.backgroundColor = "#d3d3d3"; 
		ths[i].style.color = "black";
	}

	// Konversi format angka jika Indonesia
	if(locale == "id"){
		var tds = cloneTable.querySelectorAll("td");
		for(var i=0; i<tds.length; i++){
			var txt = tds[i].innerText.trim();
			var numCheck = txt.replace(/,/g, "");
			if(!isNaN(numCheck) && numCheck !== "" && /[0-9]/.test(txt)){
				var parts = numCheck.split(".");
				var intPart = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
				var decPart = parts.length > 1 ? parts[1] : "";
				tds[i].innerText = decPart ? intPart + "," + decPart : intPart;
			}
		}
	}

	var html = '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
	html += '<head><meta charset="UTF-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>';
	html += '<x:Name>Sheet 1</x:Name>';
	html += '<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>';
	html += '</x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body>' + cloneTable.outerHTML + '</body></html>';
	
	var url = "data:application/vnd.ms-excel;base64," + btoa(unescape(encodeURIComponent(html)));
	var downloadLink = document.createElement("a");
	downloadLink.href = url;
	var suffix = (locale == "id") ? "_ID" : "_EN";
	downloadLink.download = filename ? filename + suffix + ".xls" : "data.xls";
	document.body.appendChild(downloadLink);
	downloadLink.click();
	document.body.removeChild(downloadLink);
}
</script>
<?php
            
            // TOMBOL SAVE
            if (!isset($_GET['save_blok']) || $_GET['save_blok'] != 1) {
                // Form dan tombol simpan sudah dipindahkan ke atas tabel
            } else {
                // PROSES INSERT
                $jml_data = count($merged);
                $t = 0;
                
                mysqli_autocommit($conn_monthly, false);
                mysqli_begin_transaction($conn_monthly);

                $success = true;
                
                foreach ($merged as $item) {
                    $t++;
                    $pt = intval($t / $jml_data * 50) . '%'; // 50% for insert phase
                    echo '<script>
                        document.getElementById("progress").innerHTML = "<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; text-align: right; line-height: 25px; background-color:#006;\">' . $pt . '&nbsp;</div>";
                        document.getElementById("isian").innerHTML = "INSERT MONTHLY REPORT ' . $item['Blok'] . ' : ' . $t . ' dari ' . $jml_data . ' ";
                    </script>';
                    if (ob_get_level()) ob_flush();
                    flush();

                    $tahun   = $item['Tahun'];
                    $estate  = $item['Estate'];
                    $divisi  = $item['Divisi'];
                    $unit    = $item['Estate'] . $item['Divisi'];
                    $blok    = $item['Blok'];
                    $tt      = $item['TahunTanam'];
                    $tonase  = $item['ActualProduksiTonase'] / 1000;
                    $janjang = $item['ActualProduksiJenjang'];
                    $kode_id = $tahun . $estate . $blok;

                    $sql_insert = "INSERT INTO tbl_produksi_blok (kode_id, tahun, unit, estate, divisi, blok, tt, prod_$month, jjg_$month) VALUES ('$kode_id','$tahun', '$unit', '$estate', '$divisi', '$blok', '$tt', '$tonase', '$janjang')
                        ON DUPLICATE KEY UPDATE 
                        unit = VALUES(unit),
                        divisi = VALUES(divisi),
                        tt = VALUES(tt),
                        prod_$month = VALUES(prod_$month),
                        jjg_$month = VALUES(jjg_$month)";
                    if (!mysqli_query($conn_monthly, $sql_insert)) {
                        $success = false;
                        break;
                    }
                }

                if ($success) {
                    echo '<script>document.getElementById("isian").innerHTML = "Mengkalkulasi Growth & Yields...";</script>';
                    if (ob_get_level()) ob_flush();
                    flush();
                    
                    $fields_blok = [];
                    $fields_blok2 = [];
                    $fields_blok_tl = [];
                    for ($i = 1; $i <= $month; $i++) {
                        $fields_blok[] = "a.prod_$i";
                        $fields_blok2[] = "prod_$i";
                        $fields_blok_tl[] = "b.tontl$i";
                    }
                    $sum_prod = implode("+", $fields_blok);
                    $sum_prod2 = implode("+", $fields_blok2);
                    $sum_ton = implode("+", $fields_blok_tl);

                    echo '<script>document.getElementById("isian").innerHTML = "Mengambil data blok THI...";</script>';
                    if (ob_get_level()) ob_flush();
                    flush();

                    $tbl_produksi_blok_thi = mysqli_query($conn_monthly, "SELECT a.estate, a.divisi, a.blok, a.luas_tanam, sum($sum_prod) as sdbi_thi, b.luas,sum($sum_ton) as sdbi_thl FROM tbl_produksi_blok a LEFT JOIN tbl_produksi_blok_tl b ON a.estate=b.estate AND a.blok=b.blok AND a.tahun=b.tahun WHERE a.tahun='$year' GROUP BY a.estate,a.blok");
                    
                    echo '<script>document.getElementById("isian").innerHTML = "Mengambil data blok SDBI...";</script>';
                    if (ob_get_level()) ob_flush();
                    flush();

                    $tbl_produksi_blok_sdbi = mysqli_query($conn_monthly, "SELECT estate, divisi, blok, luas_tanam,tt, sum($sum_prod2) as sdbi_thi,SUM(luas_after_rpt) as luas_after_replanting FROM tbl_produksi_blok WHERE tahun='$year' GROUP BY estate,blok");

                    $tbl_produksi_blok = mysqli_query($conn_monthly, "SELECT tahun,tt, SUM($sum_prod2) as sdbi_thi, SUM(luas_after_rpt) as luas_after_replanting FROM tbl_produksi_blok WHERE tahun='$year' GROUP BY tt");

                    echo '<script>document.getElementById("isian").innerHTML = "Menghitung Growth...";</script>';
                    if (ob_get_level()) ob_flush();
                    flush();

                    $thi_count = mysqli_num_rows($tbl_produksi_blok_thi);
                    $thi_i = 0;
                    foreach ($tbl_produksi_blok_thi as $row) {
                        $thi_i++;
                        if ($thi_i % 200 == 0 || $thi_i == $thi_count) {
                            $pt_g = intval(50 + ($thi_i / $thi_count * 15)) . '%';
                            echo '<script>
                                document.getElementById("progress").innerHTML = "<div style=\"width: ' . $pt_g . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; text-align: right; line-height: 25px; background-color:#006;\">' . $pt_g . '&nbsp;</div>";
                                document.getElementById("isian").innerHTML = "Menghitung Growth: ' . $thi_i . ' / ' . $thi_count . '";
                            </script>';
                            if (ob_get_level()) ob_flush();
                            flush();
                        }
                        $estate = $row['estate'];
                        $blok = $row['blok'];
                        $yield_blok = bagi($row['sdbi_thi'], $row['luas_tanam']);
                        $yield_blok_tl = bagi($row['sdbi_thl'], $row['luas']);

                        $hasil = growth($yield_blok, $yield_blok_tl);
                        $growth = $gr = '';
                        if (($yield_blok_tl == 0 && $yield_blok == 0) || ($yield_blok_tl > 0 && $yield_blok == 0)) {
                            $gr = 'Tidak Produksi';
                        } else if ($yield_blok_tl == 0 && $yield_blok > 0) {
                            $gr = 2;
                        } else {
                            $gr = $hasil;
                        }

                        if ($gr < 0) { $growth = 1; }
                        if (($gr >= 0 && $gr <= 5)) { $growth = 2; }
                        if ($gr > 5) { $growth = 3; }
                        if ($gr == 'Tidak Produksi') { $growth = 4; }

                        $update = "UPDATE tbl_produksi_blok set growth$month= '$growth' WHERE estate='$estate' AND blok='$blok' AND tahun='$year'";
                        if (!mysqli_query($conn_monthly, $update)) { $success = false; }
                    }

                    echo '<script>document.getElementById("isian").innerHTML = "Menghitung Std Low Yield...";</script>';
                    if (ob_get_level()) ob_flush();
                    flush();

                    // Index data_insert_std by 'tt' for O(1) lookup (instead of O(n) nested loop)
                    $data_insert_std = [];
                    foreach ($tbl_produksi_blok as $key => $row_prod) {
                        $luas = $row_prod['luas_after_replanting'];
                        $jumlah_prod_sbi = $row_prod['sdbi_thi'];
                        $tt_val = $row_prod['tt'];

                        if ($luas > 0 && $jumlah_prod_sbi > 0) {
                            $yieldsbi = $jumlah_prod_sbi / $luas;
                        } else {
                            $yieldsbi = 0;
                        }

                        $stdlow = $yieldsbi * 70 / 100;
                        $update = "UPDATE tbl_std_low_yield set luas_tanam= '$luas', prod$month= '$jumlah_prod_sbi',yieldsbi$month= '$yieldsbi',stdlow$month= '$stdlow' WHERE tt='$tt_val' AND tahun='$year'";
                        if (!mysqli_query($conn_monthly, $update)) { $success = false; }

                        // Index by 'tt' for fast lookup
                        $data_insert_std[$tt_val] = [
                            'tahun' => $row_prod['tahun'],
                            'bulan' => $month,
                            'tt' => $tt_val,
                            'luas' => $luas,
                            'jumlah_prod_sbi' => $jumlah_prod_sbi,
                            'yieldsbi' => $yieldsbi,
                            'stdlow' => $stdlow,
                        ];
                    }

                    echo '<script>document.getElementById("isian").innerHTML = "Menghitung Low Yield per Blok...";</script>';
                    if (ob_get_level()) ob_flush();
                    flush();

                    $sdbi_count = mysqli_num_rows($tbl_produksi_blok_sdbi);
                    $sdbi_i = 0;
                    foreach ($tbl_produksi_blok_sdbi as $key => $row_prod) {
                        $sdbi_i++;
                        if ($sdbi_i % 200 == 0 || $sdbi_i == $sdbi_count) {
                            $pt_ly = intval(65 + ($sdbi_i / $sdbi_count * 15)) . '%';
                            echo '<script>
                                document.getElementById("progress").innerHTML = "<div style=\"width: ' . $pt_ly . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; text-align: right; line-height: 25px; background-color:#006;\">' . $pt_ly . '&nbsp;</div>";
                                document.getElementById("isian").innerHTML = "Menghitung Low Yield: ' . $sdbi_i . ' / ' . $sdbi_count . '";
                            </script>';
                            if (ob_get_level()) ob_flush();
                            flush();
                        }
                        $estate = $row_prod['estate'];
                        $blok = $row_prod['blok'];
                        if ($row_prod['luas_after_replanting'] > 0) {
                            $yield = $row_prod['sdbi_thi'] / $row_prod['luas_after_replanting'];
                        } else {
                            $yield = 0;
                        }

                        // O(1) lookup by 'tt' instead of nested foreach
                        $tt_key = $row_prod['tt'];
                        if (isset($data_insert_std[$tt_key])) {
                            $stdlow = $data_insert_std[$tt_key]['stdlow'];
                            if ($yield < $stdlow) {
                                $ly = '1';
                            } else {
                                $ly = '0';
                            }
                            $update = "UPDATE tbl_produksi_blok set ly$month='$ly' WHERE estate='$estate' AND blok='$blok' AND tahun='$year'";
                            if (!mysqli_query($conn_monthly, $update)) { $success = false; }
                        }
                    }
                }

                if ($success) {
                    $field = "b$month";
                    $now   = date('Y-m-d H:i:s');
                    $sql = "UPDATE tbl_menu_calculation SET $field = '$now' WHERE tahun = '$year' AND key_menu = 'produksi_internal_blok'";
                    mysqli_query($conn_monthly, $sql);
                    mysqli_commit($conn_monthly);

                    // ================ SIMPAN DATA KE db_produksi_aktual_bulanan (FINAL - Replace data sementara WB) ================
                    echo '<script>document.getElementById("isian").innerHTML = "Menyimpan data final ke db_produksi_aktual_bulanan...";</script>';
                    if (ob_get_level()) ob_flush();
                    flush();
                    
                    $db_field = 'b' . $month; // kolom bulan (b1, b2, ..., b12)
                    
                    $estate_agg = [];
                    foreach ($merged as $item) {
                        $est = $item['Unit']; 
                        if (!isset($estate_agg[$est])) {
                            $estate_agg[$est] = [
                                'tonase'  => 0, 
                                'janjang' => 0,
                            ];
                        }
                        $estate_agg[$est]['tonase']  += (float) $item['ActualProduksiTonase'];
                        $estate_agg[$est]['janjang'] += (float) $item['ActualProduksiJenjang'];
                    }
                    
                    // 2. Ambil info id_area, id_region, id_lokasi dari db_produksi_aktual_harian
                    $info_estate = [];
                    $res_info = mysqli_query($conn, "SELECT estate, id_area, id_region, id_lokasi, ket FROM db_produksi_aktual_harian WHERE tahun='$year' AND periode='$month' AND id_detail='PRDT' GROUP BY estate");
                    while ($rw = mysqli_fetch_assoc($res_info)) {
                        $info_estate[$rw['estate']] = $rw;
                    }
                    
                    // 3. Ambil data bulanan yang sudah ada (untuk hitung Total SDBI)
                    $existing_bulanan = [];
                    $res_bln = mysqli_query($conn, "SELECT estate, id_detail, $db_field, total FROM db_produksi_aktual_bulanan WHERE tahun='$year' AND id_detail IN ('PRDT','PRDJ')");
                    while ($rw = mysqli_fetch_assoc($res_bln)) {
                        $key_eb = $rw['estate'] . '-' . $rw['id_detail'];
                        $existing_bulanan[$key_eb] = ['value' => (float)$rw[$db_field], 'total' => (float)$rw['total']];
                    }
                    
                    // 4. Insert/Update ke db_produksi_aktual_bulanan
                    $id_array_blok = [
                        'PRDT' => ['label' => 'Produksi (Ton)', 'field' => 'tonase', 'divisor' => 1000],
                        'PRDJ' => ['label' => 'Produksi (Janjang)', 'field' => 'janjang', 'divisor' => 1],
                    ];
                    
                    $t_blok = 0;
                    $jml_estate = count($estate_agg) * 2; // x2 karena PRDT dan PRDJ
                    
                    foreach ($estate_agg as $est => $agg_data) {
                        foreach ($id_array_blok as $id_detail => $cfg) {
                            $t_blok++;
                            $pt_blok = intval($t_blok / $jml_estate * 100) . '%';
                            echo '<script>
                                document.getElementById("progress").innerHTML = "<div style=\"width: ' . $pt_blok . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; text-align: right; line-height: 25px; background-color:#006;\">' . $pt_blok . '&nbsp;</div>";
                                document.getElementById("isian").innerHTML = "Simpan Daily Report ' . $est . ' (' . $id_detail . ') : ' . $t_blok . ' dari ' . $jml_estate . '";
                            </script>';
                            if (ob_get_level()) ob_flush();
                            flush();
                            
                            $value_new = $agg_data[$cfg['field']] / $cfg['divisor'];
                            
                            // Hitung Total SDBI: total_lama - value_lama_bulan_ini + value_baru
                            $key_eb = $est . '-' . $id_detail;
                            $old_value = $existing_bulanan[$key_eb]['value'] ?? 0;
                            $old_total = $existing_bulanan[$key_eb]['total'] ?? 0;
                            $new_total = $old_total - $old_value + $value_new;
                            
                            $est_escaped = mysqli_real_escape_string($conn, $est);
                            $info = $info_estate[$est] ?? ['id_area' => '', 'id_region' => '', 'id_lokasi' => '', 'ket' => 'Aktual'];
                            $detail_label = mysqli_real_escape_string($conn, $cfg['label']);
                           
                            $query_final = "INSERT INTO db_produksi_aktual_bulanan SET 
                                tahun='$year', 
                                estate='$est_escaped', 
                                ket='{$info['ket']}', 
                                id_detail='$id_detail', 
                                detail='$detail_label',
                                status='TOTAL', 
                                id_area='{$info['id_area']}', 
                                id_region='{$info['id_region']}', 
                                id_lokasi='{$info['id_lokasi']}',
                                $db_field='$value_new',
                                total='$new_total'
                                ON DUPLICATE KEY UPDATE 
                                    detail='$detail_label',
                                    id_area='{$info['id_area']}', 
                                    id_region='{$info['id_region']}', 
                                    id_lokasi='{$info['id_lokasi']}',
                                    $db_field='$value_new',
                                    total='$new_total'";
                            
                            mysqli_query($conn, $query_final) or die('Query error (final bulanan): ' . mysqli_error($conn));
                        }
                    }
                    // ================ END SIMPAN FINAL ================

                    echo '<script>
                        document.getElementById("progress").innerHTML = "<div style=\"width: 100%; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; text-align: right; line-height: 25px; background-color:#006;\">100%&nbsp;</div>";
                        document.getElementById("isian").innerHTML = "Insert Database Blok + Produksi Aktual Bulanan Sukses! Halaman akan kembali dalam 2 detik...";
                        setTimeout(function(){
                            window.location.href = window.location.pathname;
                        }, 2000);
                    </script>';
                } else {
                    mysqli_rollback($conn_monthly);
                    echo '<script>
                        document.getElementById("progress").innerHTML = "<div style=\"width: 100%; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; text-align: right; line-height: 25px; background-color:red;\">Error&nbsp;</div>";
                        document.getElementById("isian").innerHTML = "<b style=\"color:red;\">Proses dibatalkan karena ada kesalahan SQL!</b>";
                    </script>';
                }
            }
            
            echo '</div>'; // close card
            echo '</div>'; // close container
        }
    }

} else if (isset($_GET['bln']) && isset($_GET['thn'])) {
	$tahun = $_GET['thn'];
	$bulan = $_GET['bln'];
	$db = 'b' . $bulan;

	// Fetch all necessary data
	// $data_unit = [];
	$data_unit=mysqli_query($conn_master, "SELECT * FROM master_unit_usaha WHERE Kelompok='DIVISI' AND status='Y' AND tahun='$tahun'");
	
	// $res = mysqli_query($conn, "SELECT * FROM db_region WHERE em='DIVISI' AND kkr='AKTIF'");
	// while ($row = mysqli_fetch_assoc($res)) {
	// 	$data_unit[] = $row;
	// }

	$fr0 = [];
	$res = mysqli_query($conn, "SELECT * FROM db_tgl WHERE tahun='$tahun' AND periode='$bulan'");
	while ($row = mysqli_fetch_assoc($res)) {
		$fr0[$row['tgl']] = $row['ket'];
	}

	$data_harian = [];
	$res = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_harian WHERE tahun='$tahun' AND periode='$bulan' AND id_detail IN ('PRDT','PRDJ')");
	while ($row = mysqli_fetch_assoc($res)) {
		$data_harian[] = $row;
	}

	$data_bulanan = [];
	$res = mysqli_query($conn, "SELECT * FROM db_produksi_aktual_bulanan WHERE tahun='$tahun' AND id_detail IN ('PRDT','PRDJ')");
	while ($row = mysqli_fetch_assoc($res)) {
		$key_estate = $row['estate'] . '-' . $row['id_detail'];
		$data_bulanan[$key_estate] = ['total' => $row['total'], 'value' => $row[$db]];
	}

	$id_array = ['PRDT', 'PRDJ'];
	$data_prod_harian = [];

	foreach ($data_unit as $unit) {
		$estate = $unit['nama_unit'];

		foreach ($id_array as $row_id) {
			$key_estate = $estate . '-' . $row_id;
			$value = 0;

			// Inisialisasi semua estate agar muncul meskipun value 0
			// Cari info dari data_harian untuk ket, detail, id_area, dll
			$info_ket = 'Aktual';
			$info_detail = ($row_id === 'PRDT') ? 'Produksi (Ton)' : 'Produksi (Janjang)';
			$info_id_area = '';
			$info_id_region = '';
			$info_id_lokasi = '';
			foreach ($data_harian as $rw) {
				if ($rw['estate'] === $estate && $rw['id_detail'] === $row_id) {
					$info_ket = $rw['ket'];
					$info_detail = $rw['detail'];
					$info_id_area = $rw['id_area'];
					$info_id_region = $rw['id_region'];
					$info_id_lokasi = $rw['id_lokasi'];
					break;
				}
			}

			if (!isset($data_prod_harian[$key_estate])) {
				$data_prod_harian[$key_estate] = [
					'estate' => $estate,
					'id_area' => $info_id_area,
					'id_region' => $info_id_region,
					'id_lokasi' => $info_id_lokasi,
					'ket' => $info_ket,
					'id_detail' => $row_id,
					'detail' => $info_detail,
					'status' => 'TOTAL',
					'value' => 0,
					'total' => $data_bulanan[$key_estate]['total'] ?? 0
				];
			}

			for ($ns = 1; $ns <= 31; $ns++) {
				$tgl = 'tgl' . $ns;
				$ml = $fr0[$ns] ?? '';

				foreach ($data_harian as $rw) {
					if ($rw['estate'] === $estate && $rw['id_detail'] === $row_id ) {
						$val = (float) $rw[$tgl];
						if ($val > 0) {
							$value += $val;
						}
					}
				}
			}

			$data_prod_harian[$key_estate]['value'] = $value; // Nilai produksi bulan ini
			
			// Perhitungan untuk Total SDBI (Sampai Dengan Bulan Ini)
			if ($value > 0) {
				if (($data_bulanan[$key_estate]['value'] ?? 0) != $value) {
					// Jika ada perubahan/input baru bulan ini, kurangi value lama lalu tambahkan value baru ke Total SDBI
					$old_value = $data_bulanan[$key_estate]['value'] ?? 0;
					$old_total = $data_bulanan[$key_estate]['total'] ?? 0;
					$data_prod_harian[$key_estate]['total'] = $old_total - $old_value + $value;
				} else {
					// Jika tidak ada perubahan, gunakan Total SDBI lama
					$data_prod_harian[$key_estate]['total'] = $data_bulanan[$key_estate]['total'] ?? 0;
				}
			}
		}
	}

	$sum_value_ton = 0;
	$sum_total_ton = 0;
	$sum_value_janjang = 0;
	$sum_total_janjang = 0;
	
	foreach ($data_prod_harian as $v) {
		if ($v['value'] > 0) {
			$val_clean = (float)str_replace(',', '', $v['value']);
			$tot_clean = (float)str_replace(',', '', $v['total']);
			
			if ($v['id_detail'] === 'PRDT') {
				$sum_value_ton += $val_clean;
				$sum_total_ton += $tot_clean;
			} elseif ($v['id_detail'] === 'PRDJ') {
				$sum_value_janjang += $val_clean;
				$sum_total_janjang += $tot_clean;
			}
		}
	}

	// Tampilkan data sebelum insert
	echo '<div class="container-fluid mt-4" style="background: white; padding: 15px; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">';
	echo '<div class="d-flex justify-content-between align-items-center mb-3">';
	echo '<h5 class="m-0">Preview Data Produksi (Akan Diinsert)</h5>';
	
	echo '<div class="d-flex gap-2 align-items-center">';
	if (!isset($_GET['save']) || $_GET['save'] != 1) {
		echo '<form method="GET" action="" class="m-0">';
		foreach ($_GET as $key => $val) {
			if ($key != 'save') {
				echo '<input type="hidden" name="'.htmlspecialchars($key).'" value="'.htmlspecialchars($val).'">';
			}
		}
		echo '<input type="hidden" name="save" value="1">';
		echo '<button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save"></i> Simpan Data ke Database</button>';
		echo '</form>';
	}
	echo '<div class="input-group input-group-sm" style="width: auto;">';
	echo '<span class="input-group-text">Export</span>';
	echo '<select id="exportFormat" class="form-select form-select-sm" style="min-width:140px;">';
	echo '<option value="" selected>--</option>';
	echo '<option value="1">Excel Indonesia</option>';
	echo '<option value="2">Excel English</option>';
	echo '</select>';
	echo '<span class="input-group-text" style="cursor:pointer;" onclick="doExport()">';
	echo '<i class="bi bi-download"></i>';
	echo '</span>';
	echo '</div>';
	echo '</div>'; // close d-flex gap-2
	
	echo '</div>';
	echo '<div style="max-height: 500px; overflow-y: auto;">';
	echo '<table id="previewTable" class="table table-bordered table-striped table-hover table-sm">';
	echo '<thead class="table-dark" style="position: sticky; top: 0; z-index: 1;">';
	echo '<tr class="text-center">';
	echo '<th>Estate</th>';
	echo '<th>Keterangan</th>';
	echo '<th>ID Detail</th>';
	echo '<th>Detail</th>';
	echo '<th>' . bulan_angka($periode) . '</th>';
	echo '<th>Total SDBI</th>';
	echo '</tr>';
	echo '</thead>';
	echo '<tbody>';


	// Kumpulkan data PRDT saja dan kelompokkan berdasarkan base estate
	$prdt_rows = [];
	foreach ($data_prod_harian as $v) {
		if ($v['id_detail'] === 'PRDT') {
			$prdt_rows[] = $v;
		}
	}

	// Kelompokkan berdasarkan base estate (hapus angka di belakang)
	$prev_base = '';
	$group_value = 0;
	$group_total = 0;
	$group_count = 0;
	$buffer = ''; // buffer HTML untuk baris-baris dalam satu grup

	for ($i = 0; $i < count($prdt_rows); $i++) {
		$v = $prdt_rows[$i];
		$base = preg_replace('/[0-9]+$/', '', $v['estate']);

		// Jika base berubah dan sudah ada grup sebelumnya, cetak subtotal grup sebelumnya + baris-barisnya
		if ($prev_base !== '' && $base !== $prev_base && $group_count > 1) {
			echo '<tr style="background-color: #d1ecf1; font-weight: bold;">';
			echo '<td>' . htmlspecialchars($prev_base) . '</td>';
			echo '<td>'.htmlspecialchars($v['ket']).'</td>';
			echo '<td>' . htmlspecialchars($v['id_detail']) . '</td>';
			echo '<td>'.htmlspecialchars($v['detail']).'</td>';
			echo '<td style="text-align: right;">' . number_format($group_value, 2) . '</td>';
			echo '<td style="text-align: right;">' . number_format($group_total, 2) . '</td>';
			echo '</tr>';
			echo $buffer;
		} elseif ($prev_base !== '' && $base !== $prev_base) {
			echo $buffer;
		}

		// Reset grup jika base berubah
		if ($base !== $prev_base) {
			$group_value = 0;
			$group_total = 0;
			$group_count = 0;
			$buffer = '';
		}

		$val_clean = (float)str_replace(',', '', $v['value']);
		$tot_clean = (float)str_replace(',', '', $v['total']);
		$group_value += $val_clean;
		$group_total += $tot_clean;
		$group_count++;

		$buffer .= '<tr>';
		$buffer .= '<td>' . htmlspecialchars($v['estate']) . '</td>';
		$buffer .= '<td>' . htmlspecialchars($v['ket']) . '</td>';
		$buffer .= '<td>' . htmlspecialchars($v['id_detail']) . '</td>';
		$buffer .= '<td>' . htmlspecialchars($v['detail']) . '</td>';
		$buffer .= '<td style="text-align: right;">' . number_format($val_clean, 2) . '</td>';
		$buffer .= '<td style="text-align: right;">' . number_format($tot_clean, 2) . '</td>';
		$buffer .= '</tr>';

		$prev_base = $base;
	}

	// Cetak grup terakhir
	if ($group_count > 1) {
		echo '<tr style="background-color: #d1ecf1; font-weight: bold;">';
		echo '<td>' . htmlspecialchars($prev_base) . '</td>';
		echo '<td>'.htmlspecialchars($v['ket']).'</td>';
		echo '<td>' . htmlspecialchars($v['id_detail']) . '</td>';
		echo '<td>'.htmlspecialchars($v['detail']).'</td>';
		echo '<td style="text-align: right;">' . number_format($group_value, 2) . '</td>';
		echo '<td style="text-align: right;">' . number_format($group_total, 2) . '</td>';
		echo '</tr>';
	}
	if (!empty($buffer)) {
		echo $buffer;
	}
	
	echo '</tbody>';
	echo '<tfoot style="background-color: #e9ecef; font-weight: bold; position: sticky; bottom: 0;">';
	echo '<tr><td colspan="4" style="text-align:right">TOTAL PRODUKSI (TON):</td>';
	echo '<td style="text-align: right;">' . number_format($sum_value_ton, 2) . '</td>';
	echo '<td style="text-align: right;">' . number_format($sum_total_ton, 2) . '</td>';
	echo '</tr>';
	echo '</tfoot>';
	echo '</table></div></div><br>';
?>
<script>
function doExport(){
	var f = document.getElementById("exportFormat").value;
	if(f == ""){
		document.getElementById("exportFormat").focus();
		return;
	}
	var locale = (f == "1") ? "id" : "en";
	exportTableToExcel("previewTable", "Data_Produksi_Aktual_<?php echo $bulan . '_' . $tahun; ?>", locale);
}

function exportTableToExcel(tableID, filename, locale){
	var table = document.getElementById(tableID);
	var cloneTable = table.cloneNode(true);
	
	cloneTable.setAttribute("border", "1");
	
	var ths = cloneTable.querySelectorAll("th");
	for(var i=0; i<ths.length; i++){
		ths[i].style.backgroundColor = "#d3d3d3"; 
		ths[i].style.color = "black";
	}

	// Konversi format angka jika Indonesia
	if(locale == "id"){
		var tds = cloneTable.querySelectorAll("td");
		for(var i=0; i<tds.length; i++){
			var txt = tds[i].innerText.trim();
			var numCheck = txt.replace(/,/g, "");
			if(!isNaN(numCheck) && numCheck !== "" && /[0-9]/.test(txt)){
				var parts = numCheck.split(".");
				var intPart = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");
				var decPart = parts.length > 1 ? parts[1] : "";
				tds[i].innerText = decPart ? intPart + "," + decPart : intPart;
			}
		}
	}

	var html = '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
	html += '<head><meta charset="UTF-8"><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet>';
	html += '<x:Name>Sheet 1</x:Name>';
	html += '<x:WorksheetOptions><x:Panes></x:Panes></x:WorksheetOptions></x:ExcelWorksheet>';
	html += '</x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body>' + cloneTable.outerHTML + '</body></html>';
	
	var url = "data:application/vnd.ms-excel;base64," + btoa(unescape(encodeURIComponent(html)));
	var downloadLink = document.createElement("a");
	downloadLink.href = url;
	var suffix = (locale == "id") ? "_ID" : "_EN";
	downloadLink.download = filename ? filename + suffix + ".xls" : "data.xls";
	document.body.appendChild(downloadLink);
	downloadLink.click();
	document.body.removeChild(downloadLink);
}
</script>
<?php

	// Bersihkan URL agar reload kembali ke halaman awal
	echo '<script>
	if (window.history.replaceState) {
		window.history.replaceState({}, document.title, window.location.pathname);
	}
	</script>';

	if (!isset($_GET['save']) || $_GET['save'] != 1) {
		// Form dan tombol simpan sudah dipindahkan ke atas tabel
	} else {
		// ================ INSERT TO DB
		$jml_data = count($data_prod_harian);
		$t = 0;
	
		foreach ($data_prod_harian as $v) {
			if ($v['value'] > 0) {
				$t++;
				$pt = intval($t / $jml_data * 100) . '%';
	
				echo '<script>
					document.getElementById("progress").innerHTML = "<div style=\"width: ' . $pt . '; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; vertical-align: middle; background-color:#006;\">' . $pt . '</div>";
					document.getElementById("isian").innerHTML = "INSERT ' . $v['estate'] . ' : ' . $t . ' dari ' . $jml_data . ' ";
				</script>';
	
				$estate = mysqli_real_escape_string($conn, $v['estate']);
				$ket = mysqli_real_escape_string($conn, $v['ket']);
				$detail = mysqli_real_escape_string($conn, $v['detail']);
				
				$v_value_clean = (float)str_replace(',', '', $v['value']);
				$v_total_clean = (float)str_replace(',', '', $v['total']);
	
				$query = "INSERT INTO db_produksi_aktual_bulanan SET 
					tahun='$tahun', 
					estate='$estate', 
					ket='$ket', 
					id_detail='{$v['id_detail']}', 
					detail='$detail',
					status='{$v['status']}', 
					id_area='{$v['id_area']}', 
					id_region='{$v['id_region']}', 
					id_lokasi='{$v['id_lokasi']}',
					$db='$v_value_clean',
					total='$v_total_clean'
					ON DUPLICATE KEY UPDATE 
						detail='$detail',
						id_area='{$v['id_area']}', 
						id_region='{$v['id_region']}', 
						id_lokasi='{$v['id_lokasi']}',
						$db='$v_value_clean',
						total='$v_total_clean'";
	
				mysqli_query($conn, $query) or die('Query error: ' . mysqli_error($conn));
			}
		}
	
		echo '<script>
			document.getElementById("progress").innerHTML = "<div style=\"width: 100%; height:30px; border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px #fff; padding: 1px; color: white; font-size: 15px; vertical-align: middle; background-color:#006;\">100%</div>";
			document.getElementById("isian").innerHTML = "Insert Database Sukses! Halaman akan kembali dalam 2 detik...";
			
			// Redirect ke URL bersih tanpa parameter apapun
			setTimeout(function(){
				window.location.href = window.location.pathname;
			}, 2000);
		</script>';
	}
}
?>
</main>