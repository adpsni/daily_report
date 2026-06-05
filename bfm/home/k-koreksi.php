<?php
include 'phpqrcode/qrlib.php';
include 'home.php';
include 'include.php';

$tempdir = 'temp/';
if (!file_exists($tempdir))
    mkdir($tempdir);

if (isset($_GET['reg']) == '') {
    $reg = $region;
} else {
    $reg = $_GET['reg'];
}
if (isset($_GET['code_region']) == '') {
    $code_region = $regionku;
} else {
    $code_region = str_replace('_', ' ', $_GET['code_region']);
}
if (isset($_GET['mulai']) == '') {
    $mulai = date('d-m-Y', strtotime($waktu));
} else {
    $mulai = $_GET['mulai'];
}
?>         
	
<main id="main" class="main">
<div class="pagetitle">
<h1>KOREKSI PENGELUARAN PETUGAS FUEL <?php echo $code_region ?></h1></div>

<div class="row"><div class="col-lg-12">
    <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get" > 
        <div class="col-md-3">
            <div class="input-group-prepend">
                <span class="input-group-text">Region : </span>
                    <input type="text" name="reg" id="reg" class="form-control" value="<?php echo $reg ?>" style="width:80px" readonly required />
                    <select name="code_region" id="code_region" class="form-control select2bs4" aria-describedby="inputGroupPrepend2">
                        <option value="<?php echo $code_region ?>"  selected><?php echo $code_region ?></option>                    
                        <?php
                            $query = mysqli_query($conn_carlog, "SELECT * FROM db_unit where CODE_GROUP='REGION' ");
                            while ($r = mysqli_fetch_array($query)) {
                                echo '<option value=' . str_replace(' ', '_', $r['DESCRIPTION']) . ' >' . ucfirst($r['DESCRIPTION']) . '</option>';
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
            <button type="submit"  id="kalkulasi" name="kalkulasi" class="btn btn-primary">Kalkulasi</button>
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
<th style="vertical-align:middle;text-align:center" colspan="4">Nomor</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Driver</th>
<th style="vertical-align:middle;text-align:center" colspan="3">HM/KM</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Kalibrasi</th>
<th style="vertical-align:middle;text-align:center" colspan="3">Fuel (Liter)</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Rasio<br>Aktual</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Keterangan</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Aksi</th>
<tr class="text-white bg-success">
<th style="vertical-align:middle;text-align:center">Transaksi</th>
<th style="vertical-align:middle;text-align:center">SPB</th>
<th style="vertical-align:middle;text-align:center">Reservasi</th>
<th style="vertical-align:middle;text-align:center">IO</th>
<th style="vertical-align:middle;text-align:center">NIK</th>
<th style="vertical-align:middle;text-align:center">Nama</th>
<th style="vertical-align:middle;text-align:center">Awal</th>
<th style="vertical-align:middle;text-align:center">Akhir</th>
<th style="vertical-align:middle;text-align:center">Total</th>
<th style="vertical-align:middle;text-align:center">Diminta</th>
<th style="vertical-align:middle;text-align:center">Verifikasi</th>
<th style="vertical-align:middle;text-align:center">SPBU</th>
<th style="vertical-align:middle;text-align:center">Edit</th>
<th style="vertical-align:middle;text-align:center">Del</th>
</thead>
<tbody>
<?php
$no = 1;
$tanggal = date('Y-m-d', strtotime($mulai));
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
	where a.CODE_REGION='$code_region' and a.status='DONE' and a.DATE='$tanggal' ");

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

    if ($total_hm_sekarang == 0 or $fuel_driver == 0) {
        $rasio_driver = '-';
    } else {
        if ($ket_sat == 'LTR/HM') {
            $rasio_driver = round($fuel_driver / $total_hm_sekarang, 2);
        } else {
            $rasio_driver = round($total_hm_sekarang / $fuel_driver, 2);
        }
    }
    if ($total_hm_sekarang == 0 or $fuel_manual == 0) {
        $rasio_manual = '-';
    } else {
        if ($ket_sat == 'LTR/HM') {
            $rasio_manual = round($fuel_manual / $total_hm_sekarang, 2);
        } else {
            $rasio_manual = round($total_hm_sekarang / $fuel_manual, 2);
        }
    }

    if ($total_hm_sekarang == 0 or $fuel_aktual == 0) {
        $rasio_aktual = 0;
    } else {
        if ($ket_sat == 'LTR/HM') {
            $rasio_aktual = round($fuel_aktual / $total_hm_sekarang, 2);
        } else {
            $rasio_aktual = round($total_hm_sekarang / $fuel_aktual, 2);
        }
    }

    if ($ket_sat == 'LTR/HM') {
        $fuel_sesuai_kalibrasi = round($total_hm_sekarang * $rasio_kalibrasi, 0);
    } else {
        $fuel_sesuai_kalibrasi = round($total_hm_sekarang / $rasio_kalibrasi, 0);
    }

    if ($no_bon > '' and $status > '') {
        $ply = ' style="pointer-events: none; cursor:move" ';
        $dl = 'light';
    } else {
        $ply = '';
        $dl = 'danger';
    }
    if (round($rasio_aktual, 2) > round($rasio_kalibrasi, 2)) {
        $clr_rasio = 'red';
    } else {
        $clr_rasio = 'blue';
    }
    //if($fuel_aktual>0){
    ?>
            <tr>
                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $no++; ?></td>
				<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $estate; ?></td>
				<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo str_replace('SPBU-', '', $spbu); ?></td>
                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo date('d-m-Y', strtotime($tgl_input)); ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_transaksi; ?></td>
				<td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_bon; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_reservasi; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $no_io; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $nik; ?></td>
                <td class="td" style="vertical-align:middle;text-align:left"><?php echo $driver; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php if ($hm_awal == 0) { echo ''; } else { echo number_format($hm_awal, 0, ',', '.'); } ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php if ($hm_ahir == 0) { echo ''; } else { echo number_format($hm_ahir, 0, ',', '.'); } ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php echo $total_hm_sekarang; ?></td>
				<td class="td" style="vertical-align:middle;text-align:right;font-style:italic;color:blue;"><?php echo $rasio_kalibrasi; ?></td>				
                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $fuel_driver; ?></td> 
                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $fuel_manual; ?></td>           
                <td class="td" style="vertical-align:middle;text-align:right;font-weight:bold"><?php echo $fuel_aktual; ?></td>                
                <td class="td" style="vertical-align:middle;text-align:right;font-style:italic;color:<?php echo $clr_rasio ?>;"><?php echo round($rasio_aktual, 2); ?></td>
                <td class="td" style="vertical-align:middle;text-align:left"><?php echo $ket_dikeluarkan; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center">
                <?php
                echo "<a class='btn btn-warning' data-bs-toggle='modal' href='#Form_Edit'
\t\t\t\t\tdata-region2='" . $region . "'
\t\t\t\t\tdata-traksi='" . $traksi . "'
\t\t\t\t\tdata-tgl_input='" . date('d-m-Y', strtotime($tgl_input)) . "'
                    data-trakhir_kalibrasi='" . date('d-m-Y', strtotime($trakhir_kalibrasi)) . "'
                    data-tgl_dikeluarkan='" . date('d-m-Y', strtotime($tgl_dikeluarkan)) . "'
\t\t\t\t\tdata-no_transaksi='" . $no_transaksi . "'
\t\t\t\t\tdata-no_bon='" . $no_bon . "'
\t\t\t\t\tdata-no_reservasi='" . $no_reservasi . "'
\t\t\t\t\tdata-no_io='" . $no_io . "'
\t\t\t\t\tdata-nik='" . $nik . "'
\t\t\t\t\tdata-driver='" . $driver . "'
\t\t\t\t\tdata-hm_awal='" . $hm_awal . "'
\t\t\t\t\tdata-hm_ahir='" . $hm_ahir . "'
\t\t\t\t\tdata-total_hm='" . $total_hm . "'
                    data-spbu='" . $spbu . "'
                    data-pengisian_ke='" . $pengisian_ke . "'
\t\t\t\t\tdata-rasio_kalibrasi='" . $rasio_kalibrasi . "'
\t\t\t\t\tdata-fuel_kalibrasi='" . $fuel_sesuai_kalibrasi . "'
\t\t\t\t\tdata-fuel_manual='" . $fuel_manual . "'
\t\t\t\t\tdata-fuel_driver='" . $fuel_driver . "'
\t\t\t\t\tdata-fuel_aktual='" . $fuel_aktual . "'
\t\t\t\t\tdata-ket_dikeluarkan='" . $ket_dikeluarkan . "'
                    data-ket_sat='" . $ket_sat . "'
\t\t\t\t\t>Edit</a>";
                ?>
				</td>  
                <td class="td" style="vertical-align:middle;text-align:center">
                <a href="javascript:void()"
				class="btn btn-danger" onclick="hapus_fuel('<?php echo $no_transaksi ?>')" >Del</a>
                </td>
            </tr>
        <?php } //} ?>
        </tbody>
    </table>
</div>
</div></div></div></div></section>

<div class="modal fade" id="Form_Edit" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">
    <div class="modal-header">
    <h4 class="modal-title">FORM EDIT PENGELUARAN FUEL</h4>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">X</button>
    </div>
<div class="modal-body">
<form class="row g-3" id="submit_form_edit" data-toggle="validator" method="GET">
<section class="section">
<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">


        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="id" id="id" class="form-control" readonly/>
        <label for="floating">ID</label>
        </div></div>
        <div class="col col-md-6">
        <div class="form-floating">
        <input type="text" name="no_bon" id="no_bon" class="form-control" style="text-align:left" readonly/>
        <label for="floating">No SPB</label>
        </div></div>        
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="region2" id="region2" class="form-control" style="text-align:left" readonly/>
        <label for="floating">Region</label>    
        </div></div></div></div>
        
        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="traksi" id="traksi" class="form-control" readonly/>
        <label for="floating">Traksi</label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
		<input type="text" name="no_io" id="no_io" class="form-control" readonly/>     
        <label for="floating">No IO</label>
        </div></div>
        <div class="col col-md-6">
        <div class="form-floating">
        <input type="text" name="driver" id="driver" class="form-control" readonly/>        
        <label for="floating">Driver</label>
        </div></div></div></div>
    
    <fieldset>
    <legend>Data Sebelumnya : </legend>
        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="spbu_ini" id="spbu_ini" class="form-control" style="text-align:left" readonly/>
        <label for="floating">Lokasi SPBU</label>
        </div></div>
        <div class="col col-md-2">
        <div class="form-floating">
        <input type="text" name="isi_bbm_ke_ini" id="isi_bbm_ke_ini" class="form-control" style="text-align:right" readonly/>
        <label for="floating">Isi ke-</label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="tgl_input" id="tgl_input" class="form-control" style="text-align:left" maxlength="10" disabled/>
        <label for="floating">Tanggal</label>
        </div></div>
        <div class="col col-md-2">
        <div class="form-floating">
        <input type="text" name="total_hm" id="total_hm" class="form-control currency" style="text-align:right" readonly/>
        <label for="floating" id="cini1">HM/KM</label>
		</div></div>
        <div class="col col-md-2">
        <div class="form-floating">
        <input type="text" name="fuel_aktual" id="fuel_aktual" class="form-control currency" style="text-align:right;border-color:gold" readonly/>
        <label for="floating">Liter</label>        
        </div></div></div></div>

        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="fuel_driver" id="fuel_driver" class="form-control currency" style="text-align:right" readonly/>
        <label for="floating">Req Driver (Liter)</label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="fuel_kalibrasi" id="fuel_kalibrasi" class="form-control currency" style="text-align:right" readonly/>
        <label for="floating">Kalibrasi (Liter)</label>  
		</div></div>        
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="fuel_manual" id="fuel_manual" class="form-control currency" style="text-align:right;border-color:aqua" readonly/>
        <label for="floating">Verfikasi (Liter)</label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="no_reservasi" id="no_reservasi" class="form-control" style="text-align:right;border-color:blueviolet" readonly/>
        <label for="floating">Nomor Reservasi</label>                
        </div></div></div></div>        
    </fieldset>
    
    <fieldset>
    <legend>Koreksi Verifikasi Estate/Traksi : </legend>
        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="tgl_edit" id="tgl_edit" class="form-control" value="<?php echo date('d-m-Y H:i', time()) ?>" style="text-align:right" readonly/>
        <label for="floating">Tanggal Edit</label>   
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="XXXX" id="XXXX" class="form-control" style="text-align:left" readonly/>
        <label for="floating">---------</label>     
        </div></div>                 
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="fuel_manual_edit" id="fuel_manual_edit" class="form-control" style="text-align:right;border-color:aqua" required/>
        <label for="floating">Verfikasi (Liter)</label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="reservasi_edit" id="reservasi_edit" class="form-control" style="text-align:right;border-color:blueviolet" required/>
        <label for="floating" id="crkm1">Nomor Reservasi</label>   
        </div></div></div></div>
    </fieldset>

    <fieldset>
    <legend>Koreksi Pengeluan Petugas SPBU Menjadi : </legend>
        <div class="form-group">
        <div class="row form-group">
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="rasio_kalibrasi" id="rasio_kalibrasi" class="form-control" style="text-align:right" readonly/>
        <label for="floating" name="crkm3" id="crkm3"></label>
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="trakhir_kalibrasi" id="trakhir_kalibrasi" class="form-control" style="text-align:left" readonly/>
        <label for="floating">Terakhir Kalibrasi</label>     
        </div></div>
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="tgl_dikeluarkan_edit" id="tgl_dikeluarkan_edit" class="form-select" maxlength="10" style="text-align:left" readonly required/>
        <label for="floating">Tgl Dikeluarkan</label>     
        </div></div>        
        <div class="col col-md-3">
        <div class="form-floating">
        <input type="text" name="fuel_aktual_edit" id="fuel_aktual_edit" class="form-control" style="text-align:right;border-color:gold" required/>
        <label for="floating">Fuel (Liter)</label>
        </div></div></div></div>
    </fieldset>
    
    <div class="form-group">
    <div class="row form-group">
    <div class="col col-md-12">
    <div class="form-floating">
    <textarea class="form-control" id="keterangan_edit" name="keterangan_edit" style="height:60px" required/></textarea>
    <label for="floating">Keterangan</label>
    </div></div></div></div>     
</div>

<div class="modal-footer">
</div>

<div class="form-group" align="right">
<div class="col-sm-12">
<button type="button" name="Tombol" id="Tombol" value="Edit" onClick="edit()" class="btn crud-submit btn-success">Koreksi Pengeluaran Fuel</button>
<button class="btn btn-primary" type="button" id="imgku" style="display:none" disabled>
<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
Loading...
</button>
</div></div>


</div></div></div>
</section>
</form>
</div>
</div></div></div>


<style type="text/css">
legend {
	background: linear-gradient( #97FFFF, #EFEFEF);
    color:#000;
    padding: 3px 6px;
}
</style> 
    

<link rel="stylesheet" type="text/css" href="../style/crop/zoom.css">
<script src="../style/crop/zoom.js"></script>


<script type="text/javascript">
//====================================
function hapus_fuel(id){  
		var checkstr =  confirm('Hapus : ' + id );
		if(checkstr == true){	
			$.ajax({
				type : 'get',
				url : 'proses/delete-salah-keluar-fuel.php',
				data : 'id=' + id ,
				success : function(data){ location.reload(); }
			});
        }else{ return false; }
};
//====================================    
//====================================
window.onload = function(){ 

};
//====================================
$(document).ready(function(){	
    $("#code_region").change(function(){
    $.ajax({
            type : 'get',
            url : 'proses/cari-region2.php',
            data : 'reg=' + $(this).val(),
            success : function(data){                
                $('#reg').val(data);
            } 
        });
	});
					
    $('#Form_Edit').on('show.bs.modal',function(e){ 
        $("#no_bon").val( $(e.relatedTarget).data('no_bon') );
        $("#traksi").val( $(e.relatedTarget).data('traksi') );
		$("#region2").val( $(e.relatedTarget).data('region2') );
		$("#tgl_input").val( $(e.relatedTarget).data('tgl_input') );
        $("#tgl_dikeluarkan_edit").val( $(e.relatedTarget).data('tgl_dikeluarkan') );
		$("#id").val( $(e.relatedTarget).data('no_transaksi') );
		$("#no_bon").val( $(e.relatedTarget).data('no_bon') );
        $("#spbu_ini").val( $(e.relatedTarget).data('spbu') );
        $("#driver").val( $(e.relatedTarget).data('driver') );
        $("#isi_bbm_ke_ini").val( $(e.relatedTarget).data('pengisian_ke') );
		$("#no_reservasi").val( $(e.relatedTarget).data('no_reservasi') );
        $("#reservasi_edit").val( $(e.relatedTarget).data('no_reservasi') );
		$("#no_io").val( $(e.relatedTarget).data('no_io') );
        $("#total_hm").val( Rp($(e.relatedTarget).data('total_hm')) );
		$("#fuel_manual").val( $(e.relatedTarget).data('fuel_manual') );
        $("#fuel_manual_edit").val( $(e.relatedTarget).data('fuel_manual') );
        $("#fuel_aktual").val( $(e.relatedTarget).data('fuel_aktual') );
        $("#fuel_aktual_edit").val( $(e.relatedTarget).data('fuel_aktual') );
		$("#fuel_driver").val( $(e.relatedTarget).data('fuel_driver') );
        $("#fuel_kalibrasi").val( $(e.relatedTarget).data('fuel_kalibrasi') );
        $("#rasio_kalibrasi").val( $(e.relatedTarget).data('rasio_kalibrasi') );
        $("#trakhir_kalibrasi").val( $(e.relatedTarget).data('trakhir_kalibrasi') );
        $("#crkm3").html('Rasio [' + $(e.relatedTarget).data('ket_sat') + ']' ); 
	//==========================================================================		
	}); 
	
});
</script>
<script type="text/javascript">
function edit(){
    if( $('#fuel_manual_edit').val()==''){ 	
        $('#fuel_manual_edit').focus();
    }else if( $('#reservasi_edit').val()==''){ 	
        $('#reservasi_edit').focus();
    }else if( $('#tgl_dikeluarkan_edit').val()=='' || $('#tgl_dikeluarkan_edit').val()=='30-11--0001'){ 	
        $('#tgl_dikeluarkan_edit').focus();                 
    }else if( $('#fuel_aktual_edit').val()==''){ 	
        $('#fuel_aktual_edit').focus();           
    }else if( $('#keterangan_edit').val()==''){ 	
        $('#keterangan_edit').focus();
    }else{
        var checkstr =  confirm('Koreksi Pengeluaran BBM No IO : ' + $('#no_io').val() + '?');
        if(checkstr == true){	
            //var d = new Date(); 
            //var tgl_create = d.getFullYear() + "/" + d.getMonth()  + "/" + d.getDate() + " "  + d.getHours() + ":"  + d.getMinutes() + ":" + d.getSeconds();				
                $.ajax({
                    type : 'get',
                    url : 'proses/koreksi-fuel.php',
                    data : "id=" + $('#id').val() + "&fuel_aktual=" + $('#fuel_aktual').val() + "&fuel_aktual_edit=" + $('#fuel_aktual_edit').val() +
                    "&fuel_manual=" + $('#fuel_manual').val() + "&fuel_manual_edit=" + $('#fuel_manual_edit').val() + 
                    "&reservasi_asli=" + $('#no_reservasi').val() + "&reservasi_edit=" + $('#reservasi_edit').val() + 
                    "&keterangan_edit=" + $('#keterangan_edit').val() + "&tgl_edit=" + $('#tgl_edit').val() +
                    "&tgl_dikeluarkan_edit=" + $('#tgl_dikeluarkan_edit').val(), 
                    success : function(data){ location.reload(true); } 
                }); 
        }else{
            return false;
        }	
    }
}
</script>