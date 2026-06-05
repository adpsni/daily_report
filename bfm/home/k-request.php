<?php
include 'home.php';
include 'include.php';

include 'phpqrcode/qrlib.php';
$tempdir_barcode = 'temp_barcode/';
if (!file_exists($tempdir_barcode))
	mkdir($tempdir_barcode);

$reg = $region = $kalkulasi = ''; 
if(isset($_POST['data_post'])){
	$data_post = json_decode($_POST['data_post'], true);
	foreach ($data_post as $r) {
		$reg = $r['reg'];
		$region = $r['region'];
		$kalkulasi = $r['kalkulasi'];
	}
}
$reg = ($reg == '') ? $region : $reg;
$code_region = ($region == '') ? ucwords($regionku) : str_replace('_', ' ', $region);
if($code_region == 'REG1'){
	$code_region = 'MENTAYA';
}else if($code_region == 'REG2'){
	$code_region = 'PUNDU';
}else if($code_region == 'REG3'){
	$code_region = 'KOTAWARINGIN';
}else if($code_region == 'REG4A'){
	$code_region = 'KENDAWANGAN';
}else if($code_region == 'REG4B'){
	$code_region = 'SEI RASAU';
}else if($code_region == 'REG5'){
	$code_region = 'NANGA TAYAP';
}else if($code_region == 'REG6'){
	$code_region = 'ROKAN HULU';
}else if($code_region == 'REG7'){
	$code_region = 'SEI MELAYU';
}else{

}
?>         
	
<main id="main" class="main">
<div class="pagetitle">
<h1>PERMINTAAN BBM DRIVER</h1></div>

<div class="row">
<div class="col-lg-12">
    <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" > 
        <!-- <div class="col-md-1">
            <button type="button" id="ambil" onClick="segarkan()" class="btn btn-info">Refresh</button>
        </div>   -->
        <div class="col-md-3">
        <div class="input-group-prepend">
			<span class="input-group-text">Region : </span>
			<input type="hidden" name="reg" id="reg" class="form-control" value="<?php echo $reg ?>" style="width:80px" readonly required />
            <select name="region" id="region" class="form-control select2bs4" aria-describedby="inputGroupPrepend2">
				<option value="<?php echo str_replace(' ', '_', $code_region) ?>"  selected><?php echo ucwords($code_region) ?></option>
				<?php
					if ($role2 == 'Super') {
						$query = mysqli_query($conn_carlog, "SELECT * FROM db_unit where CODE_GROUP='REGION' ");
						while ($r = mysqli_fetch_array($query)) {
							echo '<option value=' . str_replace(' ', '_', $r['DESCRIPTION']) . ' >' . ucfirst($r['DESCRIPTION']) . '</option>';
						}
					}
				?> 
            </select>
        </div>
        </div>  
		<div class="col-md-2">
		<button type="button" id="kalkulasi" name="kalkulasi" class="btn btn-primary">Tampilkan</button>
			<button class="btn btn-primary" type="button" id="imgku" style="display:none" disabled>
				<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
				Loading...
			</button>
		</div> 
		<div class="col-md-7 text-end">
			<a href="javascript:void();" type="button" id="getData" name="getData" class="btn btn-primary" onclick="getData()">Get Data</a>
		</div>                                  
	</form>
</div>
</div> 

<div id="progressContainer" style="width: 100%; background-color: #f3f3f3; border-radius: 5px; display:none;margin-top:20px">
	<div id="progressBar" style="width: 0%; height: 20px; background-color: #4caf50; border-radius: 5px; text-align: center; color: white;">
		0%
	</div>
	<small id="info"></small>
</div>

<br>
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<div class="table-responsive">  
<table id="example" class="table-hover table-bordered" width="100%">                                                                
<thead class="bg-success">
<tr class="text-white bg-success" style="border: 1px solid black">
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">No</th>
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Unit<br>Kerja</th>
<!-- <th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">SPBU</th> -->
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Nomor IO</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Driver</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Keperluan</th>
<th style="vertical-align:middle;text-align:center" colspan="3">HM/KM</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Kalibrasi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Diminta</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Diverifikasi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Disetujui</th>
<!-- <th style="vertical-align:middle;text-align:center" rowspan="2">Keterangan</th> -->
<th style="vertical-align:middle;text-align:center" rowspan="2">View</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Hapus</th>
<!-- <th style="vertical-align:middle;text-align:center" rowspan="2">Barcode</th> -->
<th style="vertical-align:middle;text-align:center" rowspan="2">Aksi</th>
<tr class="text-white bg-success">
<!-- <th style="vertical-align:middle;text-align:center">Transaksi</th> -->
<!-- <th style="vertical-align:middle;text-align:center">SPB</th> -->
<!-- <th style="vertical-align:middle;text-align:center">Reservasi</th> -->
<!-- <th style="vertical-align:middle;text-align:center">IO</th> -->
<th style="vertical-align:middle;text-align:center">NIK</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<!-- <th style="vertical-align:middle;text-align:center">Keperluan</th> -->
<!-- <th style="vertical-align:middle;text-align:center">Isi<br>ke</th> -->
<!-- <th style="vertical-align:middle;text-align:center">Isi<br>ke</th> -->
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
if ($kalkulasi) {
	$data2 = array();
	$data_isi_ke = array();

	$hm_lalu = mysqli_query($conn, "SELECT pengisian_ke, no_bon, no_io, tgl_input, hm_ahir 
	from db_input_fuel 
	where region='$code_region' order by no_io, tgl_input ASC ");
	foreach ($hm_lalu as $item) {
		array_push($data2, array(
			'tgl_input' => $item['tgl_input'], 
			'no_io' => $item['no_io'],
			'no_bon' => $item['no_bon'], 
			'hm_ahir' => $item['hm_ahir'], 
			'pengisian_ke' => $item['pengisian_ke']));
	}
	foreach ($data2 as $key => $i) {
		if (@$data2[$key - 1]['no_io'] == $i['no_io'] && $i['no_bon'] == '') {
			array_push($data_isi_ke, array(
				'tgl_input' => $i['tgl_input'], 
				'no_bon' => $i['no_bon'], 
				'no_io' => $i['no_io'], 
				'hm_ahir' => $i['hm_ahir'], 
				'pengisian_ke' => $i['pengisian_ke']
			));
		}
	}

	$no = 1;
	$query = mysqli_query($conn, "SELECT
	a.ID,
	if(b.id = a.ID, 1, 0) as cek,
	if(b.id = a.ID, b.tgl_input, a.DATE) as tgl_input,
	if(b.id = a.ID, b.no_bon, '') as no_bon,
	if(b.id = a.ID, b.no_reservasi, '') as no_reservasi,
	if(b.id = a.ID, b.region, a.CODE_REGION) as region,
	if(b.id = a.ID, b.traksi, a.CODE_TRAKSI) as traksi,
	if(b.id = a.ID, b.estate, a.CODE_ESTATE) as estate,
	if(b.id = a.ID, b.spbu, '') as spbu,
	if(b.id = a.ID, b.no_io, a.CODE_IO) as no_io,
	if(b.id = a.ID, b.nik, a.CODE_NIK) as nik,
	if(b.id = a.ID, b.driver, a.CODE_DRIVER) as driver,
	if(b.id = a.ID, b.hm_awal, a.FIRST_HM) as hm_awal,
	if(b.id = a.ID, b.hm_ahir, a.LAST_HM) as hm_ahir,
	if(b.id = a.ID, b.total_hm, '') as total_hm,
	if(b.id = a.ID, b.pengisian_ke, '') as pengisian_ke,
	if(b.id = a.ID, b.rasio_kalibrasi, '') as rasio_kalibrasi,
	if(b.id = a.ID, b.fuel_kalibrasi, '') as fuel_kalibrasi,
	if(b.id = a.ID, b.fuel_driver, a.FUEL_REQUEST) as fuel_driver,
	if(b.id = a.ID, b.fuel_manual, '') as fuel_manual,
	if(b.id = a.ID, b.fuel_aktual, '') as fuel_aktual,
	if(b.id = a.ID, b.ket_dikeluarkan, '') as ket_dikeluarkan,
	a.FOTO_KM,
	a.STATUS,
	a.APK_VERSI,
	c.ket,
	if(b.id = a.ID, b.kode, a.CODE_GROUP) as kode,
	if(b.id = a.ID, b.gkp, '') as gkp,
	if(b.id = a.ID, b.keperluan, a.REMARKS) as keperluan
	FROM db_request_fuel a
	left join db_input_fuel b on b.id = a.ID
	left join db_kelompok_kendaraan c on c.kode = a.CODE_GROUP
	where a.CODE_REGION='$code_region' and a.STATUS='' 
	order by b.tgl_input ASC, b.no_io, b.pengisian_ke ASC ");

	while ($row = mysqli_fetch_array($query)) {
		$no_transaksi = $row['ID'];
		//========================================================================================
		$teks = $row['ID'];
		$isi_teks1 = $teks;
		$namafile1 = $teks . '.png';
		$quality1 = 'H';
		$ukuran1 = 4;
		$padding1 = 0;
		QRCode::png($isi_teks1, $tempdir_barcode . $namafile1, $quality1, $ukuran1, $padding1);
		//========================================================================================
		$pengisian_lalu = ($row['no_bon'] == '') ? (float)$row['pengisian_ke']-1 : (float)$row['pengisian_ke']-1;
		$pengisian_ini = ($row['no_bon'] == '') ? (float)$row['pengisian_ke']+1 : (float)$row['pengisian_ke'];

		$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal from db_input_kalibrasi WHERE no_io='$row[no_io]' ");
		$r = mysqli_fetch_array($max_kalibrasi); 
		$tgl_max_kalibrasi = $r['maksimal'];

		$max_kalibrasi2 = mysqli_query($conn,"SELECT rasio_bbm  from db_input_kalibrasi WHERE no_io='$row[no_io]' and tgl_input='$tgl_max_kalibrasi' ");
		if(mysqli_num_rows($max_kalibrasi2)==0){
			$rasio_kalibrasi = '';
		}else{
			while($r2 = mysqli_fetch_array($max_kalibrasi2)) { 
				$rasio_kalibrasi = $r2['rasio_bbm'];
			}
		}

		$total_hm = (float)$row['total_hm'];
		$total_hm_sekarang = number_format((float)$row['hm_ahir'] - (float)$row['hm_awal'], 0, ',', '.'); //$hm_awal
		//========================================================================================
		if ($total_hm_sekarang == 0 || $row['fuel_driver'] == 0) {
			$rasio_driver = '-';
		} else {
			if ($row['ket'] == 'LTR/HM') {
				$rasio_driver = round($row['fuel_driver'] / $total_hm_sekarang, 2);
			} else {
				$rasio_driver = round($total_hm_sekarang / $row['fuel_driver'], 2);
			}
		}
		if ($total_hm_sekarang == 0 || $row['fuel_manual'] == 0) {
			$rasio_manual = '-';
		} else {
			if ($row['ket'] == 'LTR/HM') {
				$rasio_manual = round($row['fuel_manual'] / $total_hm_sekarang, 2);
			} else {
				$rasio_manual = round($total_hm_sekarang / $row['fuel_manual'], 2);
			}
		}

		if ($total_hm_sekarang == 0 || $row['fuel_aktual'] == 0) {
			$rasio_aktual = 0;
		} else {
			if ($row['ket'] == 'LTR/HM') {
				$rasio_aktual = round($row['fuel_aktual'] / $total_hm_sekarang, 2);
			} else {
				$rasio_aktual = round($total_hm_sekarang / $row['fuel_aktual'], 2);
			}
		}

		if ($row['no_bon'] !== '' && $row['STATUS'] == 'DONE') {
			$ply = ' style="pointer-events: none; cursor:move" ';
			$dl = 'light';
		} else {
			$ply = '';
			$dl = 'danger';
		}
		if ($row['estate'] == $estate_user || $role <> 'ESTATE') {
?>
        <tr>
            <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $no++; ?></td>
			<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $row['estate']; ?></td>
			<!-- <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php //echo str_replace('SPBU-', '', $row['spbu']); ?></td> -->
            <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;white-space:nowrap"><?php echo date('d-m-Y', strtotime($row['tgl_input'])); ?></td>
            <!-- <td class="td" style="vertical-align:middle;text-align:center"><?php //echo $no_transaksi; ?></td> -->
			<!-- <td class="td" style="vertical-align:middle;text-align:center"><?php //echo $row['no_bon']; ?></td> -->
            <!-- <td class="td" style="vertical-align:middle;text-align:center"><?php //echo $row['no_reservasi']; ?></td> -->
            <td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo $row['no_io']; ?></td>
            <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['nik']; ?></td>
            <td class="td" style="vertical-align:middle;text-align:left"><?php echo $row['driver']; ?></td>
			<td class="td" style="vertical-align:middle;text-align:left"><?php echo $row['keperluan']; ?></td>
			<!-- <td class="td" style="vertical-align:middle;text-align:right"><?php //echo $pengisian_lalu ?></td> -->
			<!-- <td class="td" style="vertical-align:middle;text-align:right"><?php //echo $pengisian_ini ?></td> -->
			<td class="td" style="vertical-align:middle;text-align:right"><?php if ($row['hm_awal'] == 0) {
				echo '';
			} else {
				echo number_format($row['hm_awal'], 0, ',', '.');
			} ?></td>
            <td class="td" style="vertical-align:middle;text-align:right"><?php if ($row['hm_ahir'] == 0) {
				echo '';
			} else {
				echo number_format($row['hm_ahir'], 0, ',', '.');
			} ?></td>
            <td class="td" style="vertical-align:middle;text-align:right"><?php echo $total_hm_sekarang; ?></td>
			<td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo round($rasio_kalibrasi, 2); ?></td>				
            <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $row['ket']; ?></td>
            <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $row['fuel_driver']; ?></td>
            <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_driver; ?></td>
            
            <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $row['fuel_manual']; ?></td>
            <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_manual; ?></td>             

            <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $row['fuel_aktual']; ?></td>                
            <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_aktual; ?></td>
                                            
            <!-- <td class="td" style="vertical-align:middle;text-align:left"><?php //echo $row['ket_dikeluarkan']; ?></td> -->
            <td class="td" style="vertical-align:middle;text-align:center">
			<a data-bs-toggle="modal" href="#lihat_foto" 
			data-id_transaksi="<?php echo $row['ID']; ?>" 
			data-foto2="<?php echo $row['FOTO_KM'] ?>" class="btn btn-warning" >View</a>
			</td>
			<td class="td" style="vertical-align:middle;text-align:center">
			<a href="javascript:void()" id="hp<?php echo $no ?>" class="btn btn-<?php echo $dl ?>" onclick="hapus('<?php echo $no_transaksi . "','" . $no ?>')" <?php echo $ply ?> >Hapus</a>
			<a href="javascript:void()" id="ok<?php echo $no ?>" style="color:rgb(255,255,255);text-decoration:none;width:58px;display:none;" class="btn btn-success" ><i class="bi bi-check-circle"></i></a>  
			</td>
            <!-- <td class="td" style="vertical-align:middle;text-align:center"> -->
            <!-- <a data-bs-toggle="modal" href="#lihat_barcode" data-barcode_code="<?php //echo 'temp_barcode/' . $id . '.png' ?>" -->
			<!-- data-id_barcode="<?php //echo $id ?>" class="btn btn-warning" > -->
			<!-- <img width="35px"> -->
            <!-- </a> -->
			<!-- </td> -->
            <td class="td" style="vertical-align:middle;text-align:center">
            <?php
			if ($row['cek'] == 0) {
				echo "<a class='btn btn-warning' data-bs-toggle='modal' href='#Form_Bon'
				data-region2='" . $row['region'] . "'
				data-traksi='" . $row['traksi'] . "'
				data-estate='" . $row['estate'] . "'
				data-tgl_input='" . date('d-m-Y', strtotime($row['tgl_input'])) . "'
				data-no_transaksi='" . $no_transaksi . "'
				data-no_bon='" . $row['no_bon'] . "'
				data-no_reservasi='" . $row['no_reservasi'] . "'
				data-no_io='" . $row['no_io'] . "'
				data-nik='" . $row['nik'] . "'
				data-driver='" . $row['driver'] . "'
				data-hm_awal='" . $row['hm_awal'] . "'
				data-hm_ahir='" . str_replace('.', '', $row['hm_ahir']) . "'
				data-total_hm='" . $total_hm_sekarang . "'
				data-kelompok='" . $row['gkp'] . "'
				data-rasio_kalibrasi='" . $rasio_kalibrasi . "'
				data-fuel_kalibrasi='" . $row['fuel_kalibrasi'] . "'
				data-fuel_manual='" . $row['fuel_manual'] . "'
				data-fuel_driver='" . $row['fuel_driver'] . "'
				data-fuel_aktual='" . $row['fuel_aktual'] . "'
				data-ket_dikeluarkan='" . $row['ket_dikeluarkan'] . "'
				data-keperluan='" . $row['keperluan'] . "'
				data-ket_sat='" . $row['ket'] . "'
				><img src='../style/img/accep2.png' width='35px'/></a>";
			} else {
				echo "<a class='btn btn-info' href='print_bon.php?id=" . $no_transaksi . '&code_region=' . $code_region . '&reg=' . $reg . "'><img src='../style/img/cetak.png' width='35px'/></a>";
			}
			?>
			</td>                
        </tr>
		<?php }
	}
} ?>
        </tbody>
    </table>
</div>
</div></div></div></div>
</section>

<div class="modal fade" id="Form_Bon">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
		<h4 class="modal-title" id="hdr_form" name="hdr_form"></h4>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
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
							<label for="id">ID</label>
							</div></div>
							<div class="col col-md-9">
							<div class="form-floating">
							<input type="text" name="no_bon" id="no_bon" class="form-control" style="text-align:left" disabled/>
							<label for="no_bon">No SPB</label>
							</div></div></div></div>
							
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="estate" id="estate" class="form-control" disabled/>     
							<label for="estate">Unit</label>
							</div></div>								
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="traksi" id="traksi" class="form-control" value="<?php echo $traksi ?>" disabled/>
							<input type="hidden" name="traksi2" id="traksi2" class="form-control" value="<?php echo $traksi ?>" disabled/>
							<label for="traksi">Traksi</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="no_io" id="no_io" class="form-control" disabled/>     
							<label for="no_io">No IO</label>
							</div></div>
							<div class="col col-md-4">
							<div class="form-floating">
							<input type="hidden" name="nik" id="nik" class="form-control" disabled/>
							<input type="text" name="driver" id="driver" class="form-control" disabled/>        
							<label for="driver">Driver</label>
							</div></div></div></div>
							
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="thn_peroleh" id="thn_peroleh" class="form-control" style="text-align:left" disabled/>
							<label for="thn_peroleh">Tahun Perolehan</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="kelompok" id="kelompok" class="form-control" style="text-align:left" disabled/>
							<label for="kelompok">Kelompok</label>
							</div></div>
							<div class="col col-md-4">
							<div class="form-floating">
							<input type="text" name="detail_kelompok" id="detail_kelompok" class="form-control" style="text-align:left" disabled/>
							<label for="detail_kelompok">Kelompok</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="region2" id="region2" class="form-control" style="text-align:left" disabled/>
							<label for="region2">Region</label>        
							</div></div></div></div>
						
						<fieldset>
						<legend>Pengisian BBM Sebelumnya : 
							<i class="bi bi-search" style="color:blue" style="background:#FFC;cursor:pointer" id="lihat_histori"></i></legend>
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="spbu_lalu" id="spbu_lalu" class="form-control" style="text-align:left" disabled/>
							<label for="spbu_lalu">Lokasi SPBU</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="isi_bbm_ke_lalu" id="isi_bbm_ke_lalu" class="form-control" style="text-align:right" disabled/>
							<label for="isi_bbm_ke_lalu">Isi ke-</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="tgl_lalu" id="tgl_lalu" class="form-control" style="text-align:left" disabled/>
							<label for="tgl_lalu">Tanggal</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="hm_awal" id="hm_awal" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right" required/>
							<label for="hm_awal" id="clalu1"></label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="bbm_ltr_lalu" id="bbm_ltr_lalu" class="form-control" style="text-align:right" disabled/>
							<label for="bbm_ltr_lalu">Liter</label>
							</div></div></div></div>
						</fieldset>
						
						<fieldset>
						<legend id="jika_pernah"></legend>
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="spbu_ini" id="spbu_ini" class="form-select"
							value="<?php echo ($spbu_user == '-Pilih-') ? '': $spbu_user; ?>" 
							style="text-align:left" required readonly />
							<label for="spbu_ini">Lokasi SPBU (Pilih)</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="isi_bbm_ke_ini" id="isi_bbm_ke_ini" class="form-control" style="text-align:right" disabled/>
							<label for="isi_bbm_ke_ini">Isi ke-</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="tgl_input" id="tgl_input" class="form-control" style="text-align:left" maxlength="10" disabled/>
							<label for="tgl_input">Tanggal</label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="hm_ahir" id="hm_ahir" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right" required/>
							<label for="hm_ahir" id="cini1"></label>
							</div></div>
							<div class="col col-md-2">
							<div class="form-floating">
							<input type="text" name="fuel_verifikasi" id="fuel_verifikasi" class="form-control currency" style="text-align:right" disabled/>
							<input type="hidden" name="keperluan" id="keperluan" class="form-control currency" style="text-align:left" />
							<label for="fuel_verifikasi">Liter</label>        
							</div></div></div></div>

							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="fuel_driver" id="fuel_driver" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right" disabled/>
							<label for="fuel_driver">Req Driver (Liter)</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="fuel_manual" id="fuel_manual" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right"/>
							<label for="fuel_manual">Verfikasi (Liter)</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="fuel_kalibrasi2" id="fuel_kalibrasi2" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right" disabled/>
							<label for="fuel_kalibrasi2">Kalibrasi (Liter)</label>  
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="reservasi" id="reservasi" class="form-control" onkeyup="hitung_hm(this.value)" style="text-align:right" required/>
							<label for="reservasi">Nomor Reservasi</label>                
							</div></div></div></div>        
						</fieldset>
						
						<fieldset>
						<legend>Rekomendasi BBM diminta saat ini : </legend>
							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="rasio_kalibrasi" id="rasio_kalibrasi" class="form-control" style="text-align:right" disabled/>
							<label for="rasio_kalibrasi" id="crkm3">Rasio Kalibrasi</label>
							</div></div>
							<div class="col col-md-4">
							<div class="form-floating">
							<input type="text" name="tgl_rkm" id="tgl_rkm" class="form-control" style="text-align:left" disabled/>
							<label for="tgl_rkm">Tanggal Terakhir Kalibrasi</label>     
							</div></div>
							<div class="col col-md-5">
							<div class="form-floating">
							<input type="hidden" name="ket_sat" id="ket_sat" class="form-control" style="text-align:right" disabled/>
							<input type="text" name="ket_sat_tampil" id="ket_sat_tampil" class="form-control" style="text-align:left" disabled/>
							<label for="ket_sat_tampil">* Note</label>     
							</div></div></div></div>

							<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="hari_rkm" id="hari_rkm" class="form-control" style="text-align:right" disabled/>
							<label for="hari_rkm">Selisih Hari</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="total_hm" id="total_hm" class="form-control" style="text-align:right" disabled/>
							<label for="total_hm" id="crkm1">Selisih KM</label>							
							<!-- id="crkm2" -->
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="fuel_kalibrasi" id="fuel_kalibrasi" class="form-control currency" style="text-align:right" disabled/>
							<label for="fuel_kalibrasi">BBM Seharusnya</label>
							</div></div>
							<div class="col col-md-3">
							<div class="form-floating">
							<input type="text" name="selisih" id="selisih" class="form-control currency" onkeyup="hitung_hm(this.value)" style="text-align:right" disabled/>
							<input type="hidden" name="rasio_manual" id="rasio_manual" class="form-control" style="text-align:right" disabled/>
							<label for="selisih">Selisih BBM</label>
							</div></div></div></div>
						</fieldset>
						
						<div class="form-group">
							<div class="row form-group">
							<div class="col col-md-12">
							<div class="form-floating">
								<textarea class="form-control" id="keterangan" name="keterangan" style="height:60px" required/></textarea>
								<input type="hidden" name="foto_km" id="foto_km" class="form-control" style="text-align:right"/>
								<label for="keterangan">Keterangan</label>
							</div></div></div>
						</div>     
					</div>

					<div class="modal-footer">
					</div>

					<div class="form-group" align="right">
						<div class="col-sm-12">
							<input type="hidden" name="notif" id="notif" class="form-control"/>
							<button type="button" id="tampil" class="btn crud-submit btn-danger" style="display:none">Kendaraan ini sudah pernah mengisi BBM sebelumnya</button>
							<button type="button" id="simpan" class="btn crud-submit btn-success" style="display:none">Simpan dan Print</button>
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
</div></div>
</div>

<div class="modal fade" id="sudah_ada">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
			<h4 class="modal-title">List Pengisian Sebelumnya hari ini</h4>
			<span type="button" data-bs-dismiss="modal" style='color:red;font-size:25px; cursor:pointer'><i class='bi bi-x-circle-fill' disabled></i></span>
			</div>
			<div class="modal-body">
				<table id="table_sudah_ada" class="table-hover table-bordered" style="width:100%">                                                                
					<thead class="bg-danger">
					<tr class="text-white bg-danger" style="border: 1px solid black">
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">No</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">Unit<br>Kerja</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">SPBU</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">Nomor</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">Driver</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">Keperluan</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">KM Awal</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">KM Akhir</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">Diminta</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">Diverifikasi</th>
					<th class="text-white bg-danger" style="vertical-align:middle;text-align:center">Disetujui</th>
					</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
			<div class="modal-footer">
			<button type="button" id="cancel_verifikasi" value="Close" class="btn btn-danger" data-bs-dismiss="modal">Batalkan Verifikasi</button>
			<button type="button" id="lanjut_verifikasi" class="btn crud-submit btn-primary" >Lanjutkan Verifikasi</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalhistori">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
			<h4 class="modal-title">List Pengisian 10 kali Terakhir</h4>
			<span type="button" data-bs-dismiss="modal" style='color:red;font-size:25px; cursor:pointer'><i class='bi bi-x-circle-fill' disabled></i></span>
			</div>
			<div class="modal-body">
				<table id="table_histori" class="table-hover table-bordered" style="width:100%">                                                                
					<thead class="bg-info">
					<tr class="text-white bg-info" style="border: 1px solid black">
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Tanggal</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Unit<br>Kerja</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">SPBU</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">No IO</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Driver</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Keperluan</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Isi</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">KM Awal</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">KM Akhir</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Diminta</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Diverifikasi</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Disetujui</th>
					</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
			<div class="modal-footer">
			<button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalaktual">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
			<h4 class="modal-title">List Pengisian 10 kali Terakhir</h4>
			<span type="button" data-bs-dismiss="modal" style='color:red;font-size:25px; cursor:pointer'><i class='bi bi-x-circle-fill' disabled></i></span>
			</div>
			<div class="modal-body">
				<table id="table_aktual" class="table-hover table-bordered" style="width:100%">                                                                
					<thead class="bg-info">
					<tr class="text-white bg-info" style="border: 1px solid black">
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Tanggal</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Unit<br>Kerja</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">SPBU</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">No IO</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Driver</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Keperluan</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Isi</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">KM Awal</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">KM Akhir</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Diminta</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Diverifikasi</th>
					<th class="text-white bg-info" style="vertical-align:middle;text-align:center">Disetujui</th>
					</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
			<div class="modal-footer">
			<button type="button" class="btn btn-warning" data-bs-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="lihat_barcode">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
			<h4 class="modal-title">Barcode</h4>
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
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

<div class="modal fade" id="modal_kalibrasi2">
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

<div class="modal fade" id="lihat_foto">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
			<h5 class="modal-title" id="Hdr">Foto KM Akhir</h5>
			<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
				<input type="hidden" id="link_foto" name="link_foto" class="form-control" readonly/>
				<img id='preview2' class="img" width='760' height='690' style="border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 2px rgb(255, 255, 255); padding: 2px;"  >
				</div>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal_spbu">
    <div class="modal-dialog modal-lg">
	<div class="modal-content">
            <div class="modal-header" style="background-color:aliceblue">
            <h4 class="modal-title">Table SPBU</h4>
            <span type="button" data-bs-dismiss="modal" style='color:red;font-size:25px; cursor:pointer'><i class='bi bi-x-circle-fill' disabled></i></span>
            </div>
            <div class="modal-body">
                <table id="table_spbu" class="table-hover table-bordered" width="100%">
                <thead class="bg-info">
                <tr class="text-white">
                <th style="vertical-align:middle;text-align:center">No</th>
                <th style="vertical-align:middle;text-align:center">Region</th>
                <th style="vertical-align:middle;text-align:center">Area</th>
                <th style="vertical-align:middle;text-align:center">SPBU</th>
                </tr>
                </thead>
                <tbody>
                </tbody>
                </table> 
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
<style>
.rotated {
	transform: rotate(90deg);
	-ms-transform: rotate(90deg);
	-moz-transform: rotate(90deg);
	-webkit-transform: rotate(90deg);
	-o-transform: rotate(90deg);
}
.img{transition: all 0.5s ease;}    
</style>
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
function hapus(id, no){  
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
};
//====================================
$(document).ready(function(){	
    var degrees = 0;
    $('.img').click(function rotateMe(e) {
        degrees += 90;
        $('.img').css({
        'transform': 'rotate(' + degrees + 'deg)',
        '-ms-transform': 'rotate(' + degrees + 'deg)',
        '-moz-transform': 'rotate(' + degrees + 'deg)',
        '-webkit-transform': 'rotate(' + degrees + 'deg)',
        '-o-transform': 'rotate(' + degrees + 'deg)'
        });
    })

	$("#spbu_ini").click(function(){			
		$('#modal_spbu').modal('show');
	});
	$("#lihat_histori").click(function(){			
		$('#modalhistori').modal('show');
		table_histori.ajax.reload();
	});
	$('#modal_spbu').on('show.bs.modal',function(e){
		table_spbu.ajax.reload();
    });
	$('#region').change(function(){ 
		$.ajax({
			type : 'get',
			url : 'proses/cari-region2.php',
			data : 'reg=' + $(this).val(),
			success : function(data){                
				$('#reg').val(data);
			} 
		});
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
		$("#hm_awal, #hm_ahir").val('');
		$("#fuel_verifikasi").val('');
		$("#fuel_kalibrasi2").val('');
		$("#total_hm").val('');
		$("#fuel_kalibrasi").val('');
		$("#selisih").val('');
		$("#ket_sat_tampil").val('');
		// $("#spbu_ini").val('');
		$("#rasio_kalibrasi").val('');
	});
    $('#Form_Bon').on('show.bs.modal',function(e){ 
		$('.modal-backdrop').remove();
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
		$("#hm_ahir").val( Rp($(e.relatedTarget).data('hm_ahir')) );
		$("#hm_awal").val( Rp($(e.relatedTarget).data('hm_awal')) );
		$("#fuel_manual").val( $(e.relatedTarget).data('fuel_manual') );
		$("#fuel_driver").val( $(e.relatedTarget).data('fuel_driver') );
		$("#ket_sat").val( $(e.relatedTarget).data('ket_sat') );
		//========================================================================
			$.ajax({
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
			$.ajax({
				type : 'get',
				url : 'proses/get-isi-hari-ini.php',
				data : 'tgl=' + $("#tgl_input").val() + '&no_io=' + $("#no_io").val() ,
				success : function(data){ 
					if(data > 0){
						$('#jika_pernah').html('Pengisian BBM Hari ini : ' + data);
						$('#jika_pernah').css('color', 'red');
						$('#tampil').fadeIn();
						$('#simpan').fadeOut();
					}else{
						$('#jika_pernah').html('Pengisian BBM Hari ini : ' + data);
						$('#jika_pernah').css('color', 'blue');
						$('#tampil').fadeOut();
						$('#simpan').fadeIn();
					}
				} 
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
						if($('#kelompok').val()=='LTR/HM'){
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
					url : 'proses/option-lalu.php',
					data : 'io=' + $('#no_io').val() + '&traksi=' + $("#traksi").val() ,
					success : function(data){
						obj = JSON.parse(data);
						$.each(obj, function(index, item){
							$('#isi_bbm_ke_lalu').val(item.isi_bbm_ke_lalu);
							$('#isi_bbm_ke_ini').val( Number(item.isi_bbm_ke_lalu)+1 );
							$('#bbm_ltr_lalu').val(item.bbm_ltr_lalu);
							$('#spbu_lalu').val(item.spbu_lalu);
							$('#tgl_lalu').val(item.tgl_lalu);
							cari_selisih_hari(item.tgl_lalu);           
						});  				 
					} 
				}); 

				function cari_selisih_hari(tgl_lalu){
					$.ajax({
						type : 'get',
						url : 'proses/cari-selisih-hari.php',
						data : 'tgl_lalu=' + tgl_lalu + '&tgl_input=' + $(e.relatedTarget).data('tgl_input') ,
						success : function(data){ $('#hari_rkm').val(data); } 
					});
				}

				$.ajax({
					type : 'get',
					url : 'proses/option-lalu-kalibrasi.php',
					data : 'io=' + $('#no_io').val() + '&traksi=' + $("#traksi").val() ,
					success : function(data){
						obj = JSON.parse(data);
						$.each(obj, function(index, item){
							$('#tgl_rkm').val(item.tgl_kalibrasi_terakhir);
							$('#rasio_kalibrasi').val(item.rasio_kalibrasi);
						});                 
					} 
				});
		//==========================================================================
		table_sudah_ada.ajax.reload();
	});
	//==========================================================================
	var table_spbu = $('#table_spbu').DataTable({
		paging: false,	   		
		bSort: false,
		info:false,
		searching:true,
		"autoWidth": true,			
		'serverMethod': 'post',
        'ajax': {
            'url':'table/table-spbu.php',
            'data': function(data){ }
        },			
        'columns': [
            { data: 'no', 'className': 'dt-nowrap' },
            { data: 'region', 'className': 'dt-nowrap' },
            { data: 'area', 'className': 'dt-nowrap' },
            { data: 'spbu', 'className': 'dt-nowrap' },
		],
		columnDefs: [   { className: "dt-center", targets: [ 0, 1, 2, 3 ] } ]
    });
	$('#table_spbu tbody').on('click', 'tr', function () {
		$("#spbu_ini").val( $(this).closest('tr').find('td:eq(3)').text() ); 
		$('#modal_spbu').modal('hide');
		$('#Form_Bon').trigger('focus');
		hitung_hm();
		$('#fuel_manual').focus();
	});	
	//==========================================================================
	var table_sudah_ada = $('#table_sudah_ada').DataTable({
		paging: false,	   		
		bSort: false,
		info:false,
		searching:false,
		"autoWidth": true,			
		'serverMethod': 'post',
        'ajax': {
            'url':'table/table-sudah-ada.php',
            'data': function(data){
				data.tgl = $('#tgl_input').val();
				data.no_io = $('#no_io').val();
            }
        },			
        'columns': [
            { data: 'no', 'className': 'dt-nowrap' },
            { data: 'estate', 'className': 'dt-nowrap' },
            { data: 'spbu', 'className': 'dt-nowrap' },
            { data: 'no_bon', 'className': 'dt-nowrap' },
            { data: 'driver', 'className': 'dt-nowrap' },
			{ data: 'keperluan', 'className': 'dt-nowrap' },
			{ data: 'hm_awal', 'className': 'dt-nowrap' },
			{ data: 'hm_ahir', 'className': 'dt-nowrap' },
			{ data: 'fuel_driver', 'className': 'dt-nowrap' },
			{ data: 'fuel_manual', 'className': 'dt-nowrap' },
			{ data: 'fuel_aktual', 'className': 'dt-nowrap' },
		],
		columnDefs: [   { className: "dt-left", targets: [ 4, 5 ] },
                        { className: "dt-right", targets: [ 6, 7, 8, 9, 10 ] },
                        { className: "dt-center", targets: [ 0, 1, 2, 3 ] },
						{ targets: [ 6, 7, 8, 9, 10 ], render: $.fn.dataTable.render.number('.', ',', 0, '') }
                    ]
    });

	var table_histori = $('#table_histori').DataTable({
		paging: false,	   		
		bSort: false,
		info:false,
		searching:false,
		"autoWidth": true,			
		'serverMethod': 'post',
        'ajax': {
            'url':'table/table-histori.php',
            'data': function(data){
				data.no_io = $('#no_io').val();
            }
        },			
        'columns': [
            { data: 'tgl', 'className': 'dt-nowrap' },
            { data: 'estate', 'className': 'dt-nowrap' },
            { data: 'spbu', 'className': 'dt-nowrap' },
            { data: 'no_io', 'className': 'dt-nowrap' },
			{ data: 'driver', 'className': 'dt-nowrap' },
			{ data: 'keperluan', 'className': 'dt-nowrap' },
			{ data: 'isi_ke', 'className': 'dt-nowrap' },
			{ data: 'hm_awal', 'className': 'dt-nowrap' },
			{ data: 'hm_ahir', 'className': 'dt-nowrap' },
			{ data: 'fuel_driver', 'className': 'dt-nowrap' },
			{ data: 'fuel_manual', 'className': 'dt-nowrap' },
			{ data: 'fuel_aktual', 'className': 'dt-nowrap' },
		],
		columnDefs: [   { className: "dt-right", targets: [ 7, 8, 9, 10, 11 ] },
                        { className: "dt-center", targets: [ 0, 1, 2, 3, 6 ] },
						{ targets: [ 7, 8, 9, 10, 11 ], render: $.fn.dataTable.render.number('.', ',', 0, '') }
                    ]
    });

	$('#tampil').click(function(){ 		
		$('#sudah_ada').modal('show'); 
	});
	$('#lanjut_verifikasi').click(function(){ 		
		$('#sudah_ada').modal('hide');
		$('#tampil').fadeOut();
		$('#simpan').fadeIn(); 
	});
	$('#kalkulasi').click(function() {
        var topost=[];
			topost.push({                              
				"reg" : $('#region').val(),            
				"region" : $('#region').val(),
                "kalkulasi" : 'kalkulasi',
			});

		var form = document.createElement("form");
			form.method = "POST";
			form.action = "k-request";
			var input = document.createElement("input");
			input.type = "hidden";
			input.name = "data_post";
			input.value = JSON.stringify(topost);
			form.appendChild(input);
			document.body.appendChild(form);
			form.submit();
    });
	$('#simpan').click(function(){
		var hm_awal = $('#hm_awal').val().replace(".", "").replace(".", "");
		var hm_ahir = $('#hm_ahir').val().replace(".", "").replace(".", "");
		var total_hm = $('#total_hm').val().replace(".", "").replace(".", "");
		var fuel_verifikasi = $('#fuel_verifikasi').val().replace(".", "").replace(".", "");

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
		}else if( hm_awal=='' || hm_awal==0){ 	
			$('#hm_awal').focus();
		}else if( hm_ahir=='' || hm_ahir==0){ 	
			$('#hm_ahir').focus();
		}else if( fuel_verifikasi=='' || fuel_verifikasi==0){ 	
			$('#fuel_manual').focus();
		}else if( total_hm <= 0){ 	
			alert('Total HM lebih kecil dari nol...');
			$('#hm_ahir').focus();		
		}else if( $('#reservasi').val()==''){ 	
			$('#reservasi').focus();
		}else{
			var checkstr =  confirm('Simpan No IO : ' + $('#no_io').val() + '?');
			if(checkstr == true){	
				var d = new Date(); 
				$('#id, #no_io, #nik, #driver, #hm_awal, #total_hm, #fuel_kalibrasi, #rasio_kalibrasi, #fuel_manual, #fuel_driver, #rasio_manual, #isi_bbm_ke_ini, #traksi, #tgl_rkm, #region2, #estate').removeAttr("disabled");
				var tgl_create = d.getFullYear() + "-" + d.getMonth()  + "-" + d.getDate() + " "  + d.getHours() + ":"  + d.getMinutes() + ":" + d.getSeconds();				
					$.ajax({
						type : 'get',
						url : 'proses/simpan-out.php',
						data : "id=" + $('#id').val() + "&no_bon=" + $('#no_bon').val() + "&tgl_create=" + tgl_create + "&tgl_input=" + $('#tgl_input').val() + "&kelompok=" + $('#kelompok').val() + 
								"&no_io=" + $('#no_io').val() + "&nik=" + $('#nik').val() + "&driver=" + $('#driver').val() + "&hm_awal=" + $('#hm_awal').val() + "&hm_ahir=" + $('#hm_ahir').val() +  
								"&total_hm=" + $('#total_hm').val() + "&region=" + $('#region2').val() + "&traksi=" + $('#traksi').val() + "&keterangan=" + $('#keterangan').val() + "&reservasi=" + $('#reservasi').val() + 
								"&fuel_kalibrasi=" + $('#fuel_kalibrasi').val() +  "&rasio_kalibrasi=" + $('#rasio_kalibrasi').val() + "&fuel_manual=" + $('#fuel_manual').val() + 
								"&fuel_driver=" + $('#fuel_driver').val() + "&pengisian_ke=" + $('#isi_bbm_ke_ini').val() + "&spbu=" + $('#spbu_ini').val() + "&estate=" + $('#estate').val() + 
								"&terakhir_kalibrasi=" + $('#tgl_rkm').val() + "&foto_km=" + $('#foto_km').val() + "&keperluan=" + $('#keperluan').val(), 
						success : function(data){ 
							location.reload(true); 
						} 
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
	});

	$('#noio').change(function(){ 
		$('.modal-backdrop').remove();
		$('#modal_kalibrasi2').modal('show'); 
	});
	$('#modal_kalibrasi2').on('show.bs.modal',function(e){ 
		$('.modal-backdrop').remove();
		modal_kalibrasi2(); 
	}); 
	
	$('#lihat_barcode').on('show.bs.modal',function(e){
		$('.modal-backdrop').remove();
		document.getElementById("preview").src =  $(e.relatedTarget).data('barcode_code');
	});
	$('#lihat_foto').on('show.bs.modal',function(e){
		$('.modal-backdrop').remove();
			
		document.getElementById("preview2").src = '';
		id_transaksi = $(e.relatedTarget).data('id_transaksi');
		foto2 = $(e.relatedTarget).data('foto2');
		link1 = 'https://www.appsheet.com/Template/gettablefileurl?appName=Carlog-4893701&tableName=database&fileName=';
		// $.ajax({
		// 	type : 'post',
		// 	url : '../../../carlog/home/api/photo-request-bbm.php',
		// 	data : 'id=' + id_transaksi,
		// 	success : function(data){ 				
		// 		obj = JSON.parse(data);
		// 		$.each(obj , function(index, item) {
		// 			if(item.id_foto_km != ''){
		// 				document.getElementById("preview2").src = item.id_foto_km;	
		// 				$('#link_foto').val(item.id_foto_km);					
		// 			}else{
		// 				document.getElementById("preview2").src = link1 + foto2;
		// 				$('#link_foto').val(foto2);				
		// 			}				
		// 		});
		// 	} 
		// }); 

		link_azure = 'https://automationappsstorage.blob.core.windows.net/adp-file-services/carlog-mobile/';
		document.getElementById("preview2").src = link_azure + foto2;				

		// foto2 = $(e.relatedTarget).data('foto2');
		// blf = 'https://www.appsheet.com/Template/gettablefileurl?appName=Carlog-4893701&tableName=database&fileName=' + foto2;
		// document.getElementById("preview2").src = blf;
		// $('#link_foto').val(foto2);
	}); 
});
</script>
<script type="text/javascript">
window.onload = function(){
	// $('#kalkulasi').trigger();
}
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
		$('#ket_sat_tampil').val( 'KM x Rasio [' + total_hm + 'x' + rasio_kalibrasi + '=' + hasil.toFixed(0) + ' Ltr]');				
	}else if($('#ket_sat').val()=='KM/LTR'){
		hasil = total_hm/rasio_kalibrasi;
		$('#ket_sat_tampil').val( 'KM / Rasio [' + total_hm + '/' + rasio_kalibrasi + '=' + hasil.toFixed(0) + ' Ltr]');		
	}
		$('#selisih').val( Rp((fuel_verifikasi-(hasil).toFixed(0)).toFixed(0)) );
		$('#rasio_manual').val( (hasil).toFixed(2) );
		$('#fuel_kalibrasi, #fuel_kalibrasi2').val( Rp((hasil).toFixed(0)) );
		
		if(total_hm <=0 ){
			$('#total_hm').css('border-bottom', '1px solid red');
		}else{
			$('#total_hm').css('border-bottom', '1px solid black');
		}
}

function segarkan(){ window.location = 'ambil_request_fuel.php?code_region=<?php echo $code_region ?>';	}
</script>

<script>
	async function getData() {
		let progress = 0;
		document.getElementById("progressContainer").style.display = 'block';
		const progressBar = document.getElementById("progressBar");
		const info = document.getElementById("info");
		// Simulate loading progress
		const progressInterval = setInterval(() => {
			if (progress < 95) {
				progress += 5;
				progressBar.style.width = progress + '%';
				progressBar.innerText = progress + '%';
			}
		}, 100);
		try {
			const response = await fetch('proses-carlog-kendaraan-new.php');
			const data = await response.json();
			clearInterval(progressInterval);
			progress = 100;
			progressBar.style.width = progress + '%';
			progressBar.innerText = progress + '%';
			info.innerText = `Jumlah Data: Inserted= ${data.inserted} dan Updated= ${data.updated}`;
			// console.log('data', data, progress);
		} catch (error) {
			// console.error('Error fetching data:', error);
			clearInterval(progressInterval);
			progressBar.innerText = "Failed";
			progressBar.style.backgroundColor = "red";
		}
		$('#progressContainer').fadeOut();
	}
</script>