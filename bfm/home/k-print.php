<?php
include 'home.php';
include 'include.php';

$reg = $code_region = $mulai = '';
if(isset($_POST['data_post'])){
	$data_post = json_decode($_POST['data_post'], true);
	foreach ($data_post as $r) {
		$reg = $r['reg'];
		$code_region = $r['code_region'];
		$mulai = $r['mulai'];
	}
}

if ($reg == '') {
	$reg = $region;
} else {
	$reg = $reg;
}
if ($code_region == '') {
	$code_region = ucwords($regionku);
} else {
	$code_region = str_replace('_', ' ', ucwords($code_region));
}
if ($mulai == '') {
	$mulai = date('d-m-Y', strtotime($waktu));
} else {
	$mulai = $mulai;
}

?>         
	
<main id="main" class="main">
<div class="pagetitle">
<h1>PRINT BON PERMINTAAN BBM</h1></div>

<div class="row"><div class="col-lg-12">
    <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" > 

                <div class="col-md-3">
                <div class="input-group-prepend">
					<span class="input-group-text">Region : </span>
					<input type="text" name="reg" id="reg" class="form-control" value="<?php echo $reg ?>" style="width:80px" readonly required />
                    <select name="code_region" id="code_region" class="form-select" aria-describedby="inputGroupPrepend2">
                    <option value="<?php echo str_replace(' ', '_', $code_region) ?>"  selected><?php echo $code_region ?></option>                    
                        <?php
							if ($role2 == 'Super') {
								$query = mysqli_query($conn_carlog, "SELECT * FROM db_unit where CODE_GROUP='REGION' ");
								while ($r = mysqli_fetch_array($query)) {
									echo '<option value=' . str_replace(' ', '_', ucfirst($r['DESCRIPTION'])) . ' >' . ucfirst($r['DESCRIPTION']) . '</option>';
								}
							}
						?> 
                    </select>
                </div>
                </div>  

                <div class="col-md-2">
				<div class="input-group-prepend">
                    <span class="input-group-text">Tanggal</span>
					<input type="text" name="mulai" id="mulai" class="form-select" value="<?php echo $mulai ?>" maxlength="10" style="font-size:14px" readonly />
				</div>                  
                </div>                                                   
                <div class="col-md-2">
                    <button type="button" id="kalkulasi" class="btn btn-primary">Kalkulasi</button>
                    <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    Loading...
                    </button>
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
<th class="text-white bg-success" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">Aksi</th>
<th style="vertical-align:middle;text-align:center" colspan="4">Nomor</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Keperluan</th>
<th style="vertical-align:middle;text-align:center" colspan="3">HM/KM</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Kalibrasi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Diminta</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Diverifikasi</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Disetujui</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">View</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Barcode</th>

<tr class="text-white bg-success">
<th style="vertical-align:middle;text-align:center">Transaksi</th>
<th style="vertical-align:middle;text-align:center">SPB</th>
<th style="vertical-align:middle;text-align:center">Reservasi</th>
<th style="vertical-align:middle;text-align:center">IO</th>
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
			if ($code_region != '') {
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
						if(b.id = a.ID, b.pengisian_ke, '') as pengisian_ke,
						if(b.id = a.ID, b.hm_awal, '') as hm_awal,
						if(b.id = a.ID, b.hm_ahir, a.LAST_HM) as hm_ahir,
						if(b.id = a.ID, b.total_hm, '') as total_hm,
						if(b.id = a.ID, b.rasio_kalibrasi, '') as rasio_kalibrasi,
						if(b.id = a.ID, b.fuel_kalibrasi, '') as fuel_kalibrasi,
						if(b.id = a.ID, b.fuel_driver, a.FUEL_REQUEST) as fuel_driver,
						if(b.id = a.ID, b.fuel_manual, '') as fuel_manual,
						if(b.id = a.ID, b.fuel_aktual, '') as fuel_aktual,
						if(b.id = a.ID, b.ket_dikeluarkan, '') as ket_dikeluarkan,
						a.FOTO_KM,
						a.STATUS,
						c.ket,
						if(b.id = a.ID, b.kode, a.CODE_GROUP) as kode,
						if(b.id = a.ID, b.gkp, '') as gkp,
						if(b.id = a.ID, b.keperluan, a.REMARKS) as keperluan
						FROM db_request_fuel a
						left join db_input_fuel b on b.id = a.ID
						left join db_kelompok_kendaraan c on c.kode = a.CODE_GROUP
						where upper(a.CODE_REGION)='$code_region' and a.STATUS='DONE' and a.DATE='" . date('Y-m-d', strtotime($mulai)) . "' 
				");

				while ($row = mysqli_fetch_array($query)) {
					$status = $row['STATUS'];
					$id = $row['ID'];
					$region = $row['region'];
					$traksi = $row['traksi'];
					$estate = $row['estate'];
					$spbu = $row['spbu'];
					$tgl_input = $row['tgl_input'];
					$no_transaksi = $row['ID'];
					$no_bon = $row['no_bon'];
					$no_reservasi = $row['no_reservasi'];
					$no_io = $row['no_io'];
					$nik = $row['nik'];
					$driver = $row['driver'];
					$hm_awal = $row['hm_awal'];
					$hm_ahir = $row['hm_ahir'];
					$total_hm_sekarang = $row['total_hm'];
					$pengisian_ke = $row['pengisian_ke'];
					$rasio_kalibrasi = $row['rasio_kalibrasi'];
					$fuel_kalibrasi = $row['fuel_kalibrasi'];
					$fuel_manual = $row['fuel_manual'];
					$fuel_driver = $row['fuel_driver'];
					$fuel_aktual = $row['fuel_aktual'];
					$ket_dikeluarkan = $row['ket_dikeluarkan'];
					$foto_km = $row['FOTO_KM'];
					$kode = $row['kode'];
					$gkp = $row['gkp'];
					$keperluan = $row['keperluan'];
					$ket_sat = $row['ket'];
					//========================================================================================

					if ($total_hm_sekarang == 0 || $fuel_driver == 0) {
						$rasio_driver = '-';
					} else {
						if ($ket_sat == 'LTR/HM') {
							$rasio_driver = round($fuel_driver / $total_hm_sekarang, 2);
						} else {
							$rasio_driver = round($total_hm_sekarang / $fuel_driver, 2);
						}
					}
					if ($total_hm_sekarang == 0 || $fuel_manual == 0) {
						$rasio_manual = '-';
					} else {
						if ($ket_sat == 'LTR/HM') {
							$rasio_manual = round($fuel_manual / $total_hm_sekarang, 2);
						} else {
							$rasio_manual = round($total_hm_sekarang / $fuel_manual, 2);
						}
					}

					if ($total_hm_sekarang == 0 || $fuel_aktual == 0) {
						$rasio_aktual = 0;
					} else {
						if ($ket_sat == 'LTR/HM') {
							$rasio_aktual = round($fuel_aktual / $total_hm_sekarang, 2);
						} else {
							$rasio_aktual = round($total_hm_sekarang / $fuel_aktual, 2);
						}
					}

					if ($no_bon != '' && $status == 'DONE') {
						$ply = ' style="pointer-events: none; cursor:move" ';
						$dl = 'light';
					} else {
						$ply = '';
						$dl = 'danger';
					}
					if ($estate == $estate_user || $role <> 'ESTATE') {
					?>
            <tr>
                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $no++; ?></td>
				<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $estate; ?></td>
				<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo str_replace('SPBU-', '', $spbu); ?></td>
                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center;white-space:nowrap"><?php echo date('d-m-Y', strtotime($tgl_input)); ?></td>
				<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center">
					<span class='btn btn-info' id='print' onclick="print_bon('<?php echo $no_transaksi ?>')" '>
						<img src='../style/img/cetak.png' width='35px'/>
					</span>
				</td> 
				<td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_transaksi; ?></td>
				<td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_bon; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_reservasi; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center;white-space:nowrap"><?php echo $no_io; ?></td>
				<td class="td" style="vertical-align:middle;text-align:left;white-space:nowrap"><?php echo $keperluan; ?></td>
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
                <td class="td" style="vertical-align:middle;text-align:right"><?php echo $total_hm_sekarang; ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_kalibrasi; ?></td>				
                <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $ket_sat; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $fuel_driver; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_driver; ?></td>
                
                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $fuel_manual; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_manual; ?></td>             

                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $fuel_aktual; ?></td>                
                <td class="td" style="vertical-align:middle;text-align:right;font-style:italic"><?php echo $rasio_aktual; ?></td>
                                                
                <td class="td" style="vertical-align:middle;text-align:center">
				<a data-bs-toggle="modal" href="#lihat_foto" 
				data-id_transaksi="<?php echo $row['ID']; ?>"
				data-foto2="<?php echo $foto_km ?>" class="btn btn-warning" >View</a>
				</td>
                <td class="td" style="vertical-align:middle;text-align:center">
                <a data-bs-toggle="modal" href="#lihat_barcode" data-barcode_code="<?php echo 'temp_barcode/' . $id . '.png' ?>"
				data-id_barcode="<?php echo $id ?>" class="btn btn-warning" >
				<img src="temp_barcode/<?php echo $id . '.png' ?>" width="35px">
                </a>
				</td>               
            </tr>
        <?php }
				}
			} ?>
        </tbody>
    </table>
</div>
</div></div></div></div></section>

<div class="modal fade" id="lihat_barcode" tabindex="-1">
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

<div class="modal fade" id="modal_kalibrasi2" tabindex="-1">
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
				<img id='preview2' class="img" width='760' height='690' style="border-radius: 2em; border: 1px solid #089975; box-shadow: 1px 1px 1px 2px rgb(255, 255, 255); padding: 2px;"  >
				</div>
			</div>
		</div>
	</div>
</div>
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
function print_bon(transaksi){
        var topost=[];
			topost.push({                              
				"id" : transaksi,            
				"reg" : $('#reg').val(),
				"code_region" : $('#code_region').val(),
                "mulai" : $('#mulai').val(),
				"kembali" : 'k-print',
			});

		var form = document.createElement("form");
			form.method = "POST";
			form.action = "print_bon";
			var input = document.createElement("input");
			input.type = "hidden";
			input.name = "data_post";
			input.value = JSON.stringify(topost);
			form.appendChild(input);
			document.body.appendChild(form);
			form.submit();
}
$(document).ready(function(){	
    var degrees = 0;
    $('.img').click(function rotateMe(e) {
        degrees += 90;
        //$('.img').addClass('rotated'); // for one time rotation
        $('.img').css({
        'transform': 'rotate(' + degrees + 'deg)',
        '-ms-transform': 'rotate(' + degrees + 'deg)',
        '-moz-transform': 'rotate(' + degrees + 'deg)',
        '-webkit-transform': 'rotate(' + degrees + 'deg)',
        '-o-transform': 'rotate(' + degrees + 'deg)'
        });
    })	
	$('#kalkulasi').click(function() {
        var topost=[];
			topost.push({                              
				"reg" : $('#reg').val(),            
				"code_region" : $('#code_region').val(),
                "mulai" : $('#mulai').val(),
			});

		var form = document.createElement("form");
			form.method = "POST";
			form.action = "k-print";
			var input = document.createElement("input");
			input.type = "hidden";
			input.name = "data_post";
			input.value = JSON.stringify(topost);
			form.appendChild(input);
			document.body.appendChild(form);
			form.submit();
    });	

	$('#code_region').change(function(){ 
		$.ajax({
			type : 'get',
			url : 'proses/cari-region2.php',
			data : 'reg=' + $(this).val(),
			success : function(data){                
				$('#reg').val(data);
			} 
		});
	});		
	
	$('#lihat_barcode').on('show.bs.modal',function(e){
		document.getElementById("preview").src =  $(e.relatedTarget).data('barcode_code');
	});
	$('#lihat_foto').on('show.bs.modal',function(e){

		document.getElementById("preview2").src = '';
		id_transaksi = $(e.relatedTarget).data('id_transaksi');
		foto2 = $(e.relatedTarget).data('foto2');
		link1 = 'https://www.appsheet.com/Template/gettablefileurl?appName=Carlog-4893701&tableName=database&fileName=';
		$.ajax({
			type : 'post',
			url : '../../../carlog/home/api/photo-request-bbm.php',
			data : 'id=' + id_transaksi,
			success : function(data){ 				
				obj = JSON.parse(data);
				$.each(obj , function(index, item) {
					if(item.id_foto_km != ''){
						document.getElementById("preview2").src = item.id_foto_km;	
						$('#link_foto').val(item.id_foto_km);					
					}else{
						document.getElementById("preview2").src = link1 + foto2;
						$('#link_foto').val(foto2);				
					}				
				});
			} 
		});

		// foto2 = $(e.relatedTarget).data('foto2');
		// blf = 'https://www.appsheet.com/Template/gettablefileurl?appName=Carlog-4893701&tableName=database&fileName=' + foto2;
		// document.getElementById("preview2").src = blf;
		// $('#link_foto').val(foto2);
	}); 
});
</script>