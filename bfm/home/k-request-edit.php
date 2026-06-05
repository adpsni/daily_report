<?php
//include "phpqrcode/qrlib.php";
include "home.php";
include "buat_barcode.php";
include 'include.php';

/* $tempdir_barcode = "temp_barcode/"; 
if (!file_exists($tempdir_barcode))
    mkdir($tempdir_barcode); */

//if($regionku>'' and isset($_GET['code_region'])>''){	
//	$region_user = $regionku;
if(isset($_GET['code_region'])){
$query = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_UNIT='".$_GET['code_region']."' ");
while ($r = mysqli_fetch_array($query)){$region_user = ucfirst($r['DESCRIPTION']);}
}else{ 
		if($regionku==''){
			$region_user = '-Pilih-';
		}else{
			$region_user = $regionku;
		}
} 

require_once 'delete-row-google-sheet/vendor/autoload.php';
$client = new Google\Client();
$client->setApplicationName ('Google Sheets API PHP Quickstart');
$client->setScopes(Google_Service_Sheets::SPREADSHEETS);
$client->setAuthConfig('delete-row-google-sheet/credentials.json');
$client->setAccessType('offline');
$client->setPrompt('select_account consent');
$service = new Google_Service_Sheets($client);
$spreadsheetId ='1GQRkGViA8n2AEcEiPH4Qcbhr9UqtcCfG-KvyrVxcIPQ';
$range = 'Users!A2:J';
$response = $service->spreadsheets_values->get($spreadsheetId, $range);
$kode_estate = $response->getValues();

?>         
	
<main id="main" class="main">
<div class="pagetitle">
<h1>PERMINTAAN BBM DRIVER</h1></div>

<div class="row"><div class="col-lg-12">
    <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" > 

                <div class="col-md-1">
                    <button type="button" id="ambil" onClick="segarkan()" class="btn btn-info">Refresh</button>
                </div>  

                <div class="col-md-3">
                <div class="input-group-prepend">
					<span class="input-group-text">Region : </span>
                    <select name="region" id="region" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo $region_user ?>"  selected><?php echo $region_user ?></option>                    
                        <?php $query = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_GROUP='REGION' ");
						while ($r = mysqli_fetch_array($query)){echo "<option value=".$r['CODE_UNIT']." >".ucfirst($r['DESCRIPTION'])."</option>"; } 													
						?> 
                    </select>
                </div>
                </div>  
                                
                <div class="col-md-3">
                <div class="input-group-prepend">
					<span class="input-group-text">Kalibrasi : </span>
                    <select name="noio" id="noio" class="form-control select2bs4" style="width: 100%;" >
                    <option value=""  selected>Cari..</option>                    
						<?php $query = mysqli_query($conn,"SELECT * FROM db_input_kalibrasi group by traksi,gkp,kode order by traksi,gkp,kode ");
							while ($r = mysqli_fetch_array($query)){												
								echo '<optgroup label="'.$r['traksi'].'-['.$r['gkp'].'-'.$r['kode'].']" >';
								$query2 = mysqli_query($conn,"SELECT * FROM db_input_kalibrasi where traksi='".$r['traksi']."' and gkp='".$r['gkp']."' and kode='".$r['kode']."' group by no_io order by no_io ");
								while ($r2 = mysqli_fetch_array($query2)){
								echo "<option value=".$r2['no_io']." >".$r2['no_io']."</option>"; }
								echo '</optgroup>';
							}
													
						?> 
                    <!-- </datalist>  -->
                    </select>
                </div>
                </div>                                                     
                                                
	</form>
</div></div>   
<br>
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">  
<table id="example" class="table-hover table-bordered" width="100%">                                                                
<thead class="bg-success">
<tr class="text-white bg-success" style="border: 1px solid black">
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">No</th>
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit<br>Kerja</th>
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">SPBU</th>
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>
<th style="vertical-align:middle;text-align:center" colspan="4">Nomor</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Driver</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Keperluan</th>
<th style="vertical-align:middle;text-align:center" colspan="3">HM/KM</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Kalibrasi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Diminta</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Diverifikasi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Disetujui</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Keterangan</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">View</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Hapus</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Barcode</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Aksi</th>
<tr class="text-white bg-success">
<th style="vertical-align:middle;text-align:center">Transaksi</th>
<th style="vertical-align:middle;text-align:center">SPB</th>
<th style="vertical-align:middle;text-align:center">Reservasi</th>
<th style="vertical-align:middle;text-align:center">IO</th>
<th style="vertical-align:middle;text-align:center">NIK</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<th style="vertical-align:middle;text-align:center">Keperluan</th>
<th style="vertical-align:middle;text-align:center">Isi<br>ke</th>
<th style="vertical-align:middle;text-align:center">Awal</th>
<th style="vertical-align:middle;text-align:center">Akhir</th>
<th style="vertical-align:middle;text-align:center">Total</th>
<th style="vertical-align:middle;text-align:center">Rasio</th>
<th style="vertical-align:middle;text-align:center">Ket</th>
<th style="vertical-align:middle;text-align:center">Liter</th>
<th style="vertical-align:middle;text-align:center">Rasio</th>
<th style="vertical-align:middle;text-align:center">Liter</th>
<th style="vertical-align:middle;text-align:center">Rasio</th>
<th style="vertical-align:middle;text-align:center">Liter</th>
<th style="vertical-align:middle;text-align:center">Rasio</th>
</thead>
<tbody>
        <?php
            $no = 1;
            $query = "SELECT * FROM db_request_fuel where CODE_REGION='$region_user' and STATUS<>'HAPUS' ";
            $arsip1 = $conn->prepare($query);
            $arsip1->execute();
            $res1 = $arsip1->get_result();
		while ($row = $res1->fetch_assoc()) {
			$status = $row['STATUS'];
			$id = $row['ID'];
			$cek = mysqli_num_rows(mysqli_query($conn, "select * from db_input_fuel where id='$id' "));
			if ($cek == 0) {
				$tgl_input = $row['DATE'];
				$no_transaksi = $row['ID'];
				$no_bon = '';
				$no_reservasi = '';
				$region = $row['CODE_REGION'];
				$traksi = $row['CODE_TRAKSI'];
				$estate = $row['CODE_ESTATE'];
				$spbu = '';
				$no_io = $row['CODE_IO'];
				$nik = $row['CODE_NIK'];
				$driver = $row['CODE_DRIVER'];
				$pengisian_ke = '';
				$hm_ahir = $row['LAST_HM'];
				$total_hm = '';
				$rasio_kalibrasi = '';
				$fuel_kalibrasi = '';
				$fuel_driver = $row['FUEL_REQUEST'];
				$fuel_manual = '';
				$fuel_aktual = '';
				$ket_dikeluarkan = '';
				$foto_km = $row['FOTO_KM'];
				$kode = $row['CODE_GROUP'];
				$gkp = '';
				$keperluan = $row['REMARKS'];
			} else {
				$data = mysqli_query($conn, "SELECT * FROM db_input_fuel where id='$id' ");
				while ($r2 = mysqli_fetch_array($data)) {
					$region = $r2['region'];
					$traksi = $r2['traksi'];
					$estate = $r2['estate'];
					$spbu = $r2['spbu'];
					$tgl_input = $r2['tgl_input'];
					$no_transaksi = $r2['id'];
					$no_bon = $r2['no_bon'];
					$no_reservasi = $r2['no_reservasi'];
					$no_io = $r2['no_io'];
					$nik = $r2['nik'];
					$driver = $r2['driver'];
					$pengisian_ke = $r2['pengisian_ke'] - 1;
					$hm_ahir = $r2['hm_ahir'];
					$total_hm = $r2['total_hm'];
					$rasio_kalibrasi = $r2['rasio_kalibrasi'];
					$fuel_kalibrasi = $r2['fuel_kalibrasi'];
					$fuel_manual = $r2['fuel_manual'];
					$fuel_driver = $r2['fuel_driver'];
					$fuel_aktual = $r2['fuel_aktual'];
					$ket_dikeluarkan = $r2['ket_dikeluarkan'];
					$foto_km = $r2['foto_km'];
					$kode = $r2['kode'];
					$gkp = $r2['gkp'];
					$keperluan = $r2['keperluan'];
				}
			}

			$sebelumnya = mysqli_query($conn, "select * from db_input_fuel where no_io='$no_io' and pengisian_ke='$pengisian_ke' ");
			if (mysqli_num_rows($sebelumnya) > 0) {
				while ($y = mysqli_fetch_array($sebelumnya)) {
					$hm_awal = $y['hm_ahir'];
				}
			} else {
				$hm_awal = '';
			}

			$stt = mysqli_query($conn, "select * from db_kelompok_kendaraan where kode='$kode' ");
			while ($y2 = mysqli_fetch_array($stt)) {$ket_sat = $y2['ket'];}

			if ($total_hm == 0 or $fuel_driver == 0) {
				$rasio_driver = '-';
			} else {
				if ($ket_sat == 'LTR/HM') {
					$rasio_driver = round($fuel_driver / $total_hm, 2);
				} else {
					$rasio_driver = round($total_hm / $fuel_driver, 2);
				}
			}
			if ($total_hm == 0 or $fuel_manual == 0) {
				$rasio_manual = '-';
			} else {
				if ($ket_sat == 'LTR/HM') {
					$rasio_manual = round($fuel_manual / $total_hm, 2);
				} else {
					$rasio_manual = round($total_hm / $fuel_manual, 2);
				}
			}

			if ($total_hm == 0 or $fuel_aktual == 0) {
				$rasio_aktual = 0;
			} else {
				if ($ket_sat == 'LTR/HM') {
					$rasio_aktual = round($fuel_aktual / $total_hm, 2);
				} else {
					$rasio_aktual = round($total_hm / $fuel_aktual, 2);
				}
			}

			if ($no_bon > '' and $status > '') {
				$ply = ' style="pointer-events: none; cursor:move" ';
				$dl = 'light';
			} else {
				$ply = '';
				$dl = 'danger';
			}
				if ($estate == $estate_user or $role<>'ESTATE') {	
				?>
            <tr>
                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $no++; ?></td>
				<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $estate; ?></td>
				<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo str_replace('SPBU-', '', $spbu); ?></td>
                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo date("d-m-Y", strtotime($tgl_input)); ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_transaksi; ?></td>
				<td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_bon; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_reservasi; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_io; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $nik; ?></td>
                <td class="td" style="vertical-align:middle;text-align:left"><?php echo $driver; ?></td>
				<td class="td" style="vertical-align:middle;text-align:left"><?php echo $keperluan; ?></td>
				<td class="td" style="vertical-align:middle;text-align:center"><?php echo $pengisian_ke; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php if ($hm_awal == 0) {
					echo '';
				} else {
					echo number_format($hm_awal, 0, ',', '.');
				} ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php if ($hm_ahir == 0) {
					echo '';
				} else {
					echo number_format($hm_ahir, 0, ',', '.');
				} ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php echo $total_hm; ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_kalibrasi; ?></td>				
                <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $ket_sat; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $fuel_driver; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_driver; ?></td>
                
                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $fuel_manual; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_manual; ?></td>             

                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $fuel_aktual; ?></td>                
                <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_aktual; ?></td>
                                                
                <td class="td" style="vertical-align:middle;text-align:left"><?php echo $ket_dikeluarkan; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center">
				<a data-bs-toggle="modal" href="#lihat_foto" data-foto2="<?php echo $foto_km ?>" class="btn btn-warning" >View</a>
				</td>
				<td class="td" style="vertical-align:middle;text-align:center">
				<a href="javascript:void()" id="hp<?php echo $no ?>" class="btn btn-<?php echo $dl ?>" onclick="hapus('<?php echo $no_transaksi."','".$no ?>')" <?php echo $ply ?> >Hapus</a>
				<a href="javascript:void()" id="ok<?php echo $no ?>" style="color:rgb(255,255,255);text-decoration:none;width:58px;display:none;" class="btn btn-success" ><i class="bi bi-check-circle"></i></a>  
				</td>
                <td class="td" style="vertical-align:middle;text-align:center">
                <a data-bs-toggle="modal" href="#lihat_barcode" data-barcode_code="<?php echo 'temp_barcode/' . $id . '.png' ?>"
				data-id_barcode="<?php echo $id ?>" class="btn btn-warning" >
				<img src="temp_barcode/<?php echo $id . '.png' ?>" width="35px">
                </a>
				</td>
                <td class="td" style="vertical-align:middle;text-align:center">
                <?php
				//if ($cek == 0) {
					echo "<a class='btn btn-warning' data-bs-toggle='modal' href='#Form_Bon'
					data-region2='" . $region . "'
					data-traksi='" . $traksi . "'
					data-estate='" . $estate . "'
					data-tgl_input='" . date("d-m-Y", strtotime($tgl_input)) . "'
					data-no_transaksi='" . $no_transaksi . "'
					data-no_bon='" . $no_bon . "'
					data-no_reservasi='" . $no_reservasi . "'
					data-no_io='" . $no_io . "'
					data-nik='" . $nik . "'
					data-driver='" . $driver . "'
					data-hm_awal='" . $hm_awal . "'
					data-hm_ahir='" . $hm_ahir . "'
					data-total_hm='" . $total_hm . "'
					data-kelompok='" . $gkp . "'
					data-rasio_kalibrasi='" . $rasio_kalibrasi . "'
					data-fuel_kalibrasi='" . $fuel_kalibrasi . "'
					data-fuel_manual='" . $fuel_manual . "'
					data-fuel_driver='" . $fuel_driver . "'
					data-fuel_aktual='" . $fuel_aktual . "'
					data-ket_dikeluarkan='" . $ket_dikeluarkan . "'
					data-keperluan='" . $keperluan . "'
					data-ket_sat='" . $ket_sat . "'
					><img src='../style/img/accep2.png' width='35px'/></a>";
				//} else {
				//	echo "<a class='btn btn-info' href='print_bon.php?id=" . $no_transaksi . "&code_region=" . $_GET['code_region'] . "'><img src='../style/img/cetak.png' width='35px'/></a>";
				//}
				?>
				</td>                
            </tr>
        <?php }
		} ?>
        </tbody>
    </table>
<?php //mysqli_close($conn); ?>
</div>
</div></div></div></div></section>

<div class="modal fade" id="Form_Bon" tabindex="-1" role="dialog">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
		<h4 class="modal-title" id="hdr_form" name="hdr_form"></h4>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button>
    </div>
	<div class="modal-body">
		<form class="row g-3" id="submit_form" data-toggle="validator" method="GET">
			<section class="section">
				<div class="row">
				<div class="col-lg-12">
				<div class="card">
					<div class="card-body">
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="id" id="id" class="form-control" disabled/>
							<label for="floating">ID</label>
							</div></div>
							<div class="col col-md-9">
							<div class="form-floating">
							<input type="text" name="no_bon" id="no_bon" class="form-control" style="text-align:left"/>
							<label for="floating">No SPB</label>
							</div></div></div></div>
							
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="estate" id="estate" class="form-control"/>     
							<label for="floating">Unit</label>
							</div></div>								
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="traksi" id="traksi" class="form-control" value="<?php echo $traksi ?>"/>
							<input type="hidden" name="traksi2" id="traksi2" class="form-control" value="<?php echo $traksi ?>"/>
							<label for="floating">Traksi</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="no_io" id="no_io" class="form-control"/>     
							<label for="floating">No IO</label>
							</div></div>
							<div class="col col-md-4">
							<div class="form-floating">
							<input type="hidden" name="nik" id="nik" class="form-control"/>
							<input type="text" name="driver" id="driver" class="form-control"/>        
							<label for="floating">Driver</label>
							</div></div></div></div>
							
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="thn_peroleh" id="thn_peroleh" class="form-control" style="text-align:left"/>
							<label for="floating">Tahun Perolehan</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="kelompok" id="kelompok" class="form-control" style="text-align:left"/>
							<label for="floating">Kelompok</label>
							</div></div>
							<div class="col col-md-4">
							<div class="form-floating">
							<input type="text" name="detail_kelompok" id="detail_kelompok" class="form-control" style="text-align:left"/>
							<label for="floating">Kelompok</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="region2" id="region2" class="form-control" style="text-align:left"/>
							<label for="floating">Region</label>        
							</div></div></div></div>
						
						<fieldset>
						<legend>Pengisian BBM Sebelumnya : </legend>
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="spbu_lalu" id="spbu_lalu" class="form-control" style="text-align:left"/>
							<label for="floating">Lokasi SPBU</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="isi_bbm_ke_lalu" id="isi_bbm_ke_lalu" class="form-control" style="text-align:right"/>
							<label for="floating">Isi ke-</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="tgl_lalu" id="tgl_lalu" class="form-control" style="text-align:left"/>
							<label for="floating">Tanggal</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="hm_awal" id="hm_awal" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right"/>
							<label for="floating" id="clalu1"></label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="bbm_ltr_lalu" id="bbm_ltr_lalu" class="form-control" style="text-align:right"/>
							<label for="floating">Liter</label>
							</div></div></div></div>
						</fieldset>
						
						<fieldset>
						<legend>Pengisian BBM saat ini : </legend>
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<select name="spbu_ini" class="form-select" id="spbu_ini" >
							<option value="<?php if($spbu_user=='-Pilih-'){ echo '';}else{echo $spbu_user;} ?>" selected><?php if($spbu_user=='-Pilih-'){ echo '';}else{echo $spbu_user;} ?></option>
							<?php 
							if($estate_user=='BGA'){$wh = " id_region>'' ";}
							elseif(substr($estate_user,0,3)=='KAL' or substr($estate_user,0,3)=='RIA'){$wh = " id_lokasi='$estate_user' ";}
							elseif(substr($estate_user,0,3)=='REG'){$wh = " id_region='$estate_user' ";}
							elseif(substr($estate_user,0,3)=='Are'){$wh = " id_area='$estate_user' ";}
							else{$wh =" $role='$estate_user' ";}
							$data = mysqli_query($conn, "SELECT * FROM db_user_fuel where $wh and left(spbu,4)='SPBU' group by spbu "); 
							while ($r = mysqli_fetch_array($data)) {
							echo '<option value="'.$r['spbu'].'">'.$r['spbu'].'</option>'; }
							?>      
							</select>
							<label for="floating">Lokasi SPBU</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="isi_bbm_ke_ini" id="isi_bbm_ke_ini" class="form-control" style="text-align:right"/>
							<label for="floating">Isi ke-</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="tgl_input" id="tgl_input" class="form-control" style="text-align:left" maxlength="10"/>
							<label for="floating">Tanggal</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="hm_ahir" id="hm_ahir" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right"/>
							<label for="floating" id="cini1"></label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="fuel_verifikasi" id="fuel_verifikasi" class="form-control currency" style="text-align:right"/>
							<input type="hidden" name="keperluan" id="keperluan" class="form-control currency" style="text-align:left" />
							<label for="floating">Liter</label>        
							</div></div></div></div>

							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="fuel_driver" id="fuel_driver" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right"/>
							<label for="floating">Req Driver (Liter)</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="fuel_manual" id="fuel_manual" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right"/>
							<label for="floating">Verfikasi (Liter)</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="fuel_kalibrasi2" id="fuel_kalibrasi2" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right"/>
							<label for="floating">Kalibrasi (Liter)</label>  
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="reservasi" id="reservasi" class="form-control" onkeyup="hitung_hm(this.value)" style="text-align:right"/>
							<label for="floating">Nomor Reservasi</label>                
							</div></div></div></div>        
						</fieldset>
						
						<fieldset>
						<legend>Rekomendasi BBM diminta saat ini : </legend>
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="rasio_kalibrasi" id="rasio_kalibrasi" class="form-control" style="text-align:right" />
							<label for="floating" id="crkm3">Rasio Kalibrasi</label>
							</div></div>
							<div class="col col-md-4">
							<div class="form-floating">
							<input type="text" name="tgl_rkm" id="tgl_rkm" class="form-control" style="text-align:left" />
							<label for="floating">Tanggal Terakhir Kalibrasi</label>     
							</div></div>
							<div class="col col-md-5">
							<div class="form-floating">
							<input type="hidden" name="ket_sat" id="ket_sat" class="form-control" style="text-align:right"/>
							<input type="text" name="ket_sat_tampil" id="ket_sat_tampil" class="form-control" style="text-align:left" />
							<label for="floating">Keterangan</label>     
							</div></div></div></div>

							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="hari_rkm" id="hari_rkm" class="form-control" style="text-align:right"/>
							<label for="floating">Selisih Hari</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="total_hm" id="total_hm" class="form-control" style="text-align:right"/>
							<label for="floating" id="crkm1">Selisih KM</label>
							<!-- id="crkm2" -->
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="fuel_kalibrasi" id="fuel_kalibrasi" class="form-control currency" style="text-align:right"/>
							<label for="floating">BBM Seharusnya</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="selisih" id="selisih" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right" />
							<input type="hidden" name="rasio_manual" id="rasio_manual" class="form-control" style="text-align:right" />
							<label for="floating">Selisih BBM</label>
							</div></div></div></div>
						</fieldset>
						
						<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-12">
							<div class="form-floating">
								<textarea class="form-control" id="keterangan" name="keterangan" style="height:60px" /></textarea>
								<input type="hidden" name="foto_km" id="foto_km" class="form-control" style="text-align:right"/>
								<label for="floating">Keterangan</label>
							</div></div></div>
						</div>     
					</div>

					<div class="modal-footer">
					</div>

					<div class="form-group" align="right">
						<div class="col-sm-12">
							<button type="button" name="Tombol" id="Tombol" value="Tambah" onClick="simpan()" class="btn crud-submit btn-success">Simpan dan Print</button>
							<button class="btn btn-primary" type="button" id="imgku" style="display:none" disabled>
							<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
							Loading...
							</button>
						</div>
					</div>
				</div></div></div>
			</section>
		</form>
	</div>
</div></div></div>

<div class="modal fade" id="lihat_barcode" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
			<h4 class="modal-title">Barcode</h4>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">x</span></button>
			</div>
			<div class="modal-body">
				<!-- style="border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 4px rgb(255, 255, 255); padding: 4px;" -->
				<div class="form-group">
					<img id='preview' data-action="zoom" width='465' height='460' >
				</div>
			</div>
			<div class="modal-footer">
			<input type="text" name="tutup" value="Close" class="btn btn-danger" data-bs-dismiss="modal" readonly>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal_kalibrasi2" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
			<h5 class="modal-title">KALIBRASI</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div id="table-respon"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="lihat_foto" tabindex="-1">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
			<h5 class="modal-title" id="Hdr">Foto KM Akhir</h5>
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
				<input type="hidden" id="link_foto" name="link_foto" class="form-control" readonly/>
				<img id='preview2' width='760' height='690' style="border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 2px rgb(255, 255, 255); padding: 2px;"  >
				</div>
			</div>
		</div>
	</div>
</div>
<style type="text/css">
legend {
	background: linear-gradient( #97FFFF, #EFEFEF);
    color:#000;
    padding: 3px 6px;
}
</style> 
<style>
input[type=text] {
border: none;
height:28px;
font-size:16px;
border-bottom: 1px solid black;
}
input[type=text]:focus {
border: 3px solid red;
}
</style>

<link rel="stylesheet" type="text/css" href="../style/crop/zoom.css">
<script src="../style/crop/zoom.js"></script>

<script>
function modal_kalibrasi2(str) {
if (str=="") {
    document.getElementById("table-respon").innerHTML="";
    return;
}
var xmlhttp=new XMLHttpRequest();
xmlhttp.onreadystatechange=function() {
    if (this.readyState==4 && this.status==200) {
    document.getElementById("table-respon").innerHTML=this.responseText;
    }
}
xmlhttp.open("GET","proses/table-modal-kalibrasi?io=" + $('#noio').val(),true);
xmlhttp.send();
}
</script>  

<script type="text/javascript">
//====================================
window.onload = function(){ 

};
//====================================
/* function hapus(id, no){  
		var checkstr =  confirm('Hapus : ' + id + ' \n' );
		if(checkstr == true){	
			$.ajax({
				type : 'get',
				url : 'proses/delete-permintaan.php',
				data : 'id=' + id ,
				success : function(data){ 
					$('#hp' + no).hide();
					$('#ok' + no).show();
					//location.reload(); 
				}
			});
        }else{ return false; }
}; */
//====================================
$(document).ready(function(){	
	$('#region').change(function(){ window.location = 'k-request-edit.php?code_region=' + $('#region').val();
});
			
	$('#fuel_manual, #hm_awal, #hm_ahir, #no_reservasi').on("keyup",function(){
		if($('#fuel_manual').val() > 0 ){
			$('#fuel_verifikasi').val( $('#fuel_manual').val() ); 
		}else{
			$('#fuel_verifikasi').val( $('#fuel_kalibrasi').val() );	
		}
		hitung_hm();
	});

	$("#Form_Bon").modal("hide").on("hidden.bs.modal", function () {   
		$("#fuel_verifikasi").val('');
	});
    $('#Form_Bon').on('show.bs.modal',function(e){ 
		$("#hdr_form").children().remove().end().append('<h4>FORM BON [' + $(e.relatedTarget).data('keperluan') + ']</h4>');	
        $("#keperluan").val( $(e.relatedTarget).data('keperluan') );
		$("#traksi").val( $(e.relatedTarget).data('traksi') );
		$("#estate").val( $(e.relatedTarget).data('estate') );
		$("#region2").val( $(e.relatedTarget).data('region2') );
		$("#tgl_input").val( $(e.relatedTarget).data('tgl_input') );
		$("#id").val( $(e.relatedTarget).data('no_transaksi') );
		$("#no_bon").val( $(e.relatedTarget).data('no_bon') );
		$("#no_reservasi").val( $(e.relatedTarget).data('no_reservasi') );
		$("#no_io").val( $(e.relatedTarget).data('no_io') );
		$("#nik").val( $(e.relatedTarget).data('nik') );
		$("#kelompok").val( $(e.relatedTarget).data('kelompok') );
		$("#driver").val( $(e.relatedTarget).data('driver') );
		$("#hm_ahir").val( $(e.relatedTarget).data('hm_ahir') );
		$("#fuel_manual").val( $(e.relatedTarget).data('fuel_manual') );
		$("#fuel_driver").val( $(e.relatedTarget).data('fuel_driver') );
		$("#ket_sat").val( $(e.relatedTarget).data('ket_sat') );

/* 			$.ajax({
				type : 'get',
				url : 'proses/option-no-bon.php',
				data : 'traksi=' + $("#traksi").val() ,
				success : function(data){ $('#no_bon').val(data); } 
			}); 
			$.ajax({
				type : 'get',
				url : 'proses/option-io-list.php',
				data : 'traksi=' + $("#traksi").val() ,
				success : function(data){ $('#no_io').html(data); } 
			});	
		//============================================================			
		$.ajax({
			type : 'get',
			url : 'proses/option-no-bon.php',
			data : 'traksi=' + $("#traksi").val() ,
			success : function(data){ $('#no_bon').val(data); } 
		}); 		
		$.ajax({
			type : 'get',
			url : 'proses/option-op-list.php',
			data : 'op=' + $("#no_io").val() + '&traksi=' + $("#traksi").val() ,
			success : function(data){ $('#driver').html(data); } 
		}); 
				$.ajax({
					type : 'get',
					url : 'proses/option-kelompok.php',
					data : 'io=' + $("#no_io").val() ,
					success : function(data){ $('#detail_kelompok').val(data); } 
				}); 

				$.ajax({
					type : 'get',
					url : 'proses/option-gkp.php',
					data : 'io=' + $("#no_io").val() ,
					success : function(data){ 
						$('#kelompok').val(data);
						if($('#ket_sat').val()=='LTR/HM'){
							$("#clalu1, #cini1").html('HM'); //HM saat isi BBM
							$("#clalu2, #cini2, #crkm2").html('HM');
							$("#crkm1").html('Selisih HM');
							$("#crkm3").html('Rasio (LTR/HM)');
						}else{
							$("#clalu1, #cini1").html('KM');//KM saat isi BBM
							$("#clalu2, #cini2, #crkm2").html('KM');
							$("#crkm1").html('Selisih KM');
							$("#crkm3").html('Rasio (KM/LTR)');						
						}
					} 
				});

				$.ajax({
					type : 'get',
					url : 'proses/option-thn.php',
					data : 'io=' + $("#no_io").val() ,
					success : function(data){ $('#thn_peroleh').val(data); } 
				});				

				$.ajax({
					type : 'get',
					url : 'proses/option-lalu-bbm-ke.php',
					data : 'io=' + $("#no_io").val() + '&traksi=' + $("#traksi").val() ,
					success : function(data){ 
						$('#isi_bbm_ke_lalu').val(data);
						$('#isi_bbm_ke_ini').val( Number(data)+1 );
					} 
				});

				$.ajax({
					type : 'get',
					url : 'proses/option-lalu-liter.php',
					data : 'io=' + $("#no_io").val() + '&traksi=' + $("#traksi").val() ,
					success : function(data){ $('#bbm_ltr_lalu').val(data); } 
				});

				$.ajax({
					type : 'get',
					url : 'proses/option-lalu-spbu.php',
					data : 'io=' + $("#no_io").val() + '&traksi=' + $("#traksi").val() ,
					success : function(data){ $('#spbu_lalu').val(data); } 
				});

				$.ajax({
					type : 'get',
					url : 'proses/option-lalu-tgl.php',
					data : 'io=' + $("#no_io").val() + '&traksi=' + $("#traksi").val() ,
					success : function(data){ $('#tgl_lalu').val(data); } 
				});
								
				$.ajax({
					type : 'get',
					url : 'proses/option-rasio.php',
					data : 'io=' + $("#no_io").val() + '&traksi=' + $("#traksi").val() ,
					success : function(data){$('#rasio_kalibrasi').val(data); } 
				}); 

				$.ajax({
					type : 'get',
					url : 'proses/option-tgl.php',
					data : 'io=' + $("#no_io").val() + '&traksi=' + $("#traksi").val() ,
					success : function(data){$('#tgl_rkm').val(data); } 
				});
													
				$.ajax({
					type : 'get',
					url : 'proses/option-hm-akhir.php',
					data : 'io=' + $("#no_io").val() + '&traksi=' + $("#traksi").val() ,
						success : function(data){
							if(data==''){
								$('#hm_awal').val(Rp(data)).toFixed(0);
							}else{
								$('#hm_awal').val(Rp(data)).toFixed(0);
							}
						} 
				}); */
	//==========================================================================		
	}); 

	$('#noio').change(function(){ $('#modal_kalibrasi2').modal('show'); });
	$('#modal_kalibrasi2').on('show.bs.modal',function(e){ modal_kalibrasi2(); }); 
	
	$('#lihat_barcode').on('show.bs.modal',function(e){
		document.getElementById("preview").src =  $(e.relatedTarget).data('barcode_code');
	});
	$('#lihat_foto').on('show.bs.modal',function(e){
		foto2 = $(e.relatedTarget).data('foto2');
		blf = 'https://www.appsheet.com/Template/gettablefileurl?appName=Carlog-4893701&tableName=database&fileName=' + foto2;
		document.getElementById("preview2").src = blf;
		$('#link_foto').val(foto2);
	}); 
});
</script>
<script type="text/javascript">
//window.onload = function(){
//	hitung_hm();
//}
	function hitung_hm(){		
		var hm_awal = $('#hm_awal').val().replace(".", "").replace(".", "");
		var hm_ahir = $('#hm_ahir').val().replace(".", "").replace(".", "");
		var fuel_kalibrasi = $('#fuel_kalibrasi').val().replace(".", "").replace(".", "");
		var fuel_manual = $('#fuel_manual').val().replace(".", "").replace(".", "");
		var fuel_verifikasi = $('#fuel_verifikasi').val().replace(".", "").replace(".", "");
		var rasio_kalibrasi = $('#rasio_kalibrasi').val();
		var total_hm = Number(hm_ahir)-Number(hm_awal);
		var selisih = fuel_manual-fuel_kalibrasi;
				$('#total_hm').val(Rp(total_hm));
		if($('#ket_sat').val()=='LTR/HM'){
			hasil = total_hm*rasio_kalibrasi;
			$('#ket_sat_tampil').val( 'KM x Rasio [' + total_hm + 'x' + rasio_kalibrasi + '=' + hasil.toFixed(0) + ' Liter]');				
		}else if($('#ket_sat').val()=='KM/LTR'){
			hasil = total_hm/rasio_kalibrasi;
			$('#ket_sat_tampil').val( 'KM / Rasio [' + total_hm + '/' + rasio_kalibrasi + '=' + hasil.toFixed(0) + ' Liter]');		
		}
			$('#selisih').val( Rp((fuel_verifikasi-(hasil).toFixed(0)).toFixed(0)) );
			$('#rasio_manual').val( (hasil).toFixed(2) );
			$('#fuel_kalibrasi, #fuel_kalibrasi2').val( Rp((hasil).toFixed(0)) );
				
	}


function simpan(){
if(	$('#rasio_kalibrasi').val()=='' || $('#rasio_kalibrasi').val()==0 ){
	alert('Tidak ada kalibrasi pada unit : ' + $('#no_io').val() );
}else if( $('#no_io').val()==''){
	$('#no_io').focus();
}else if( $('#traksi').val()==''){ 	
	$('#traksi').focus();
}else if( $('#driver').val()==''){ 	
	$('#driver').focus();
}else if( $('#spbu_ini').val()==''){ 	
	$('#spbu_ini').focus();	
}else if( $('#hm_awal').val()==''){ 	
	$('#hm_awal').focus();
}else if( $('#hm_ahir').val()==''){ 	
	$('#hm_ahir').focus();
}else if( $('#total_hm').val()<0){ 	
	alert('Total HM lebih kecil dari nol...');
	$('#hm_ahir').focus();		
}else if( $('#reservasi').val()==''){ 	
	$('#reservasi').focus();
}else{
	var checkstr =  confirm('Simpan No IO : ' + $('#no_io').val() + '?');
    if(checkstr == true){	
		var d = new Date(); 
		$('#id, #no_io, #nik, #driver, #hm_awal, #total_hm, #fuel_kalibrasi, #rasio_kalibrasi, #fuel_manual, #fuel_driver, #rasio_manual, #isi_bbm_ke_ini, #traksi, #tgl_rkm, #region2, #estate').removeAttr("disabled");
		var tgl_create = d.getFullYear() + "/" + d.getMonth()  + "/" + d.getDate() + " "  + d.getHours() + ":"  + d.getMinutes() + ":" + d.getSeconds();				
			$.ajax({
				type : 'get',
				url : 'proses/simpan-out-edit.php',
				data : "id=" + $('#id').val() + "&no_bon=" + $('#no_bon').val() + "&tgl_create=" + tgl_create + "&tgl_input=" + $('#tgl_input').val() + "&kelompok=" + $('#kelompok').val() + 
						"&no_io=" + $('#no_io').val() + "&nik=" + $('#nik').val() + "&driver=" + $('#driver').val() + "&hm_awal=" + $('#hm_awal').val() + "&hm_ahir=" + $('#hm_ahir').val() +  
						"&total_hm=" + $('#total_hm').val() + "&region=" + $('#region2').val() + "&traksi=" + $('#traksi').val() + "&keterangan=" + $('#keterangan').val() + "&reservasi=" + $('#reservasi').val() + 
						"&fuel_kalibrasi=" + $('#fuel_kalibrasi').val() +  "&rasio_kalibrasi=" + $('#rasio_kalibrasi').val() + "&fuel_manual=" + $('#fuel_manual').val() + 
						"&fuel_driver=" + $('#fuel_driver').val() + "&pengisian_ke=" + $('#isi_bbm_ke_ini').val() + "&spbu=" + $('#spbu_ini').val() + "&estate=" + $('#estate').val() + 
						"&terakhir_kalibrasi=" + $('#tgl_rkm').val() + "&foto_km=" + $('#foto_km').val() + "&keperluan=" + $('#keperluan').val(), 
				success : function(data){ location.reload(true); } 
			}); 

			$.ajax({
				type : 'get',
				url : 'buat_barcode.php',
				data : 'id=' + $('#id').val() ,
				success : function(data){ 
				} 
			}); 
    }else{
		return false;
    }	
}
}



//function segarkan(){ window.location = 'ambil_request_fuel.php?code_region=<?php echo $_GET['code_region'] ?>';	}
</script>