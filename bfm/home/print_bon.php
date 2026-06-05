<!DOCTYPE html>
<html lang="en">
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>BGA Fuel Monitoring</title>
<meta content="" name="description">
<meta content="" name="keywords">

<!-- Favicons -->
<link href="../style/img/icon.jpg" rel="icon">
<body style="background:#FFF">
<style>
@media print {
#printPageButton {display: none;}
#Selesai {display: none;}  
#toPDF {display: none;} 
}

#tabel{
font-size:15px;
border-collapse:collapse;}
#tabel  td{
padding-left:5px;
border: 1px solid black;}

#options {
	align-content:center;
	align-items:center;
    text-align: center;}
</style>
<?php
include 'conn.php';
$data_post = json_decode($_POST['data_post'], true);
foreach ($data_post as $r) {
	$id = $r['id'];
    $reg = $r['reg'];
	$code_region = $r['code_region'];
	$mulai = $r['mulai'];
    $kembali = $r['kembali'];
}

// $id = $_POST['id'];
$qr = mysqli_query($conn, "SELECT * From db_input_fuel where id='$id' ");
while ($r = mysqli_fetch_array($qr)){
if(substr($r['terakhir_kalibrasi'],0,2)=='00'){$tk='';}else{$tk=date("d-m-Y", strtotime($r['terakhir_kalibrasi']));}
$terakhir_kalibrasi = $tk;	
$tgl = $r['tgl_input'];
$bln = date("m", strtotime($r['tgl_input']));
$thn = date("Y", strtotime($r['tgl_input']));
$spbu = $r['spbu'];
$estate = $r['estate'];
$gkp = $r['gkp'];
$kode = $r['kode'];
$no_io = $r['no_io'];
$nik = $r['nik'];
if($r['hm_awal']==0){$hawa='';}else{$hawa=number_format($r['hm_awal'],0,',','.');}
if($r['hm_ahir']==0){$hahi='';}else{$hahi=number_format($r['hm_ahir'],0,',','.');}
$selisih = $r['hm_ahir']-$r['hm_awal'];
$hm_awal = $hawa;
$hm_ahir = $hahi;
$total_hm = $r['total_hm'];
$fuel_kalibrasi = $r['fuel_kalibrasi'];
$fuel_aktual = $r['fuel_aktual'];
$fuel_manual = $r['fuel_manual'];
$rasio_kalibrasi = $r['rasio_kalibrasi'];
$traksi = $r['traksi'];
$keterangan = $r['keterangan'];
$keperluan = $r['keperluan'];
$no_bon = $r['no_bon'];

if($fuel_manual>0){$fuel_verfikasi=$fuel_manual;}else{$fuel_verfikasi=$fuel_kalibrasi;}

$stt = mysqli_query($conn, "select * from db_kelompok_kendaraan where kode='$kode' ");
while ($y2 = mysqli_fetch_array($stt)) {$ket_sat = $y2['ket'];}

    if ($ket_sat == 'LTR/HM') {
        $dtl = $ket_sat;
        $fuel_hasil_kali = round($total_hm * $rasio_kalibrasi, 0);
    }else if ($ket_sat == 'KM/LTR') {
        $dtl = $ket_sat;
        $fuel_hasil_kali = round($total_hm / $rasio_kalibrasi, 0);
    }    
$reservasi = $r['no_reservasi'];
$asisten = $r['asisten'];
$kasie = $r['kasie'];
$manager = $r['manager'];
$admin = $r['admin'];
$penerima = $r['penerima'];
}

$tr = mysqli_query($conn, "select * From db_master_pejabat where estate='$estate' and spbu='$spbu' ");
while ($r = mysqli_fetch_array($tr)){$kasie_menu = $r['diperiksa']; $manager_menu = $r['disetujui']; $admin_menu = $r['admin'];}

$tr = mysqli_query($conn_carlog, "select * From db_traksi where traksi='$traksi' ");
while ($r = mysqli_fetch_array($tr)){$uraian_traksi = $r['uraian_traksi']; $pt = $r['pt']; $uraian_pt = $r['uraian_pt'];}
	
$nb = mysqli_query($conn, "select * From db_input_fuel where traksi='$traksi' and year(tgl_input)='$thn' ");
$nomor = sprintf("%06d",mysqli_num_rows($nb)+1);
$rmw = array('I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII');
$brm = $rmw[$bln-1];


?>
<!-- <body style='font-family:tahoma; font-size:10pt;'> -->
<center>
<table style='width:1050px; font-size:10pt; font-family:calibri; border-collapse: collapse;' border = '0'>
<td width='1%' align='left' style='padding-right:10px; vertical-align:top'>
<img src="../style/img/bga2.png" width="40" height="50">
</td>
<td width='50%' align='left' style='padding-right:150px; vertical-align:top'>
BGA Plantation Group <?php echo $_POST['id'] ?>
<br>PT. <?php echo $uraian_pt ?>
<br><?php echo $uraian_traksi ?> (<?php echo $traksi ?>)
</td>
<td width='5%' align='center' style='padding-right:10px; vertical-align:center; text-align:center'>
<img id='preview' data-action="zoom" src="temp_barcode/<?php echo $id.'.png'; ?>" width="50px">
<br><?php //echo $id ?>
</td>
<td style='vertical-align:top' width='50%' align='left'>
<b><span style='font-size:14pt'>BON PERMINTAAN BARANG (BPB)</span></b>
<br>Nomor<span style="margin-left:20px"></span>: <?php echo $no_bon; ?>
<br>Tanggal<span style="margin-left:17px"></span>: <?php echo date("d-m-Y") ?>
</td>
</table>

<table style='width:1000px; font-size:10pt; font-family:calibri; border-collapse: collapse;' border = '0'>
<td width='70%' align='left' style='padding-right:80px; vertical-align:top'>
</td>
<td style='vertical-align:top' width='30%' align='left'>
</td>
</table>
<table cellspacing='0' style='width:1050px; font-size:12pt; font-family:calibri;  border-collapse: collapse;' border='1'>

<tr align='center'>
<td width='1%' style="background:#FF9">No</td>
<td width='10%' style="background:#FF9">No. Kode<br>Barang</td>
<td width='20%' style="background:#FF9">Nama / Spesifikasi Barang</td>
<td width='2%' style="background:#FF9">Sat</td>
<td width='10%' style="background:#FF9">Diminta</td>
<td width='10%' style="background:#FF9">Disetujui</td>
<td width='10%' style="background:#FF9">Beban Biaya<br>(Akun)</td>
<td width='100%' style="background:#FF9">Keterangan</td>
<tr>
<?php for($i=1;$i<=10;$i++){ 
?>
<td style="text-align:center"><?php echo $i ?></td>
<td style="text-align:center">
<?php 
if($i==1){ echo '11010010000000'; 
// }elseif($i==5){
// echo 
// '<img src="temp_barcode/'.$id.'.png" width="50px">';    
}
?>
</td>
<td style="text-align:left"><?php if($i==1){ echo 'Solar'; } ?></td>
<td style="text-align:center"><?php if($i==1){ echo 'Liter'; } ?></td>
<td style="text-align:center">
<?php if($i==1){if($fuel_verfikasi==0){echo '';}else{echo number_format($fuel_verfikasi);} } ?></td>
<td style="text-align:center">
<?php if($i==1){if($fuel_aktual==0){echo '';}else{echo number_format($fuel_aktual);} } ?></td>
<td style="text-align:center"></td>
<td style='text-align:left'>
<?php
if($i==1){
echo 'Untuk Alokasi Unit : '.$no_io;	
}elseif($i==2){
echo 'Terakhir Kalibrasi : '.$terakhir_kalibrasi;	
}elseif($i==3){
echo '<strong>Rasio : '.$rasio_kalibrasi.' '.$dtl.' </strong>';	
}elseif($i==4){
echo 'HM/KM Awal : '.$hawa;		
}elseif($i==5){	
echo 'HM/KM Sekarang : '.$hahi;	
}elseif($i==6){	
echo '<strong>Selisih HM/KM : '.$selisih.'</strong>';	
}elseif($i==7){
    if ($ket_sat == 'LTR/HM') {
        echo '<strong>Kebutuhan BBM : ' . $total_hm . ' X ' . round($rasio_kalibrasi, 2) . ' = ' . $fuel_hasil_kali . '</strong>';
    }else if ($ket_sat == 'KM/LTR') {
        echo '<strong>Kebutuhan BBM : ' . $total_hm . ' / ' . round($rasio_kalibrasi, 2) . ' = ' . $fuel_hasil_kali . '</strong>';
    }
}elseif($i==8){	
    echo '<strong>Solar Internal</strong>';	
}elseif($i==10){	
echo '<strong>Keperluan : '.$keperluan.'</strong>';				
}
?>

</td>
<tr/>
<?php } ?>
</table>

<table style='font-size:12pt;' cellspacing='2'>
<tr>
<td style="text-align:left" colspan="4"><span style="margin-left:30px"></span> Keterangan : <?php echo $keterangan ?>
</td>
<tr>

<td style="text-align:left" colspan="2"><span style="margin-left:30px"></span> Nomor Reservasi SAP : <u><input type="text" name="reservasi" id="reservasi" value="<?php echo $reservasi ?>" required></u>
<input type="hidden" name="id" id="id" value="<?php echo $id ?>">
<input type="hidden" name="no_bon" id="no_bon" value="<?php echo $no_bon ?>">
<input type="hidden" name="spbu" id="spbu" value="<?php echo $spbu ?>">
<input type="hidden" name="estate" id="estate" value="<?php echo $estate ?>">
</td>
<td style="text-align:center" colspan="3">Print date : <?php echo date("d-m-Y H:i:s", time()); ?></td>
<tr>
<br>
<br>

<td style="text-align:center; border:1">
<br>Diminta Oleh,<br><br><br><br><br><br><u><input type="text" name="asisten" id="asisten" value="<?php echo $asisten ?>" style="text-align:center;font-weight: bold;" required></u><br>Asisten</td>
<td style="text-align:center">
<br>Diperiksa,<br><br><br><br><br><br><u><input type="text" name="kasie" id="kasie" value="<?php if($kasie==''){echo $kasie_menu;}else{echo $kasie;} ?>" style="text-align:center;font-weight: bold;" required></u><br>Kasie</td>
<td style="text-align:center">
<br>Disetujui,<br><br><br><br><br><br><u><input type="text" name="manager" id="manager" value="<?php if($manager==''){echo $manager_menu;}else{echo $manager;} ?>" style="text-align:center;font-weight: bold;" required></u><br>Manager/Askep</td>
<td style="text-align:center">
<br>Dicatat,<br><br><br><br><br><br><u><input type="text" name="admin" id="admin" value="<?php if($admin==''){echo $admin_menu;}else{echo $admin;} ?>" style="text-align:center;font-weight: bold;" required></u><br>Admin Gudang</td>
<td style="text-align:center">
<br>Diterima,<br><br><br><br><br><br><u><input type="text" name="penerima" id="penerima" value="<?php echo $penerima ?>" style="text-align:center;font-weight: bold;" required></u><br>Penerima</td>
</tr>
<span></span>
</table>

</center>
<center>
<div id="options" style="vertical-align:left">
<br><br>
    <button type="button" id="printPageButton" onClick="simpan()" 
    style="cursor:pointer;height:40px;background-color:#8282FF;color:#FFF;" > Print Bon </button>
    <input id="toPDF" type="button" value=" Buat PDF " 
    style="cursor:pointer;height:40px;background-color: aqua;" onClick="buatPDF();"/>
    <input id="Selesai" type="button" value=" Selesai/Kembali " 
    style="cursor:pointer;height:40px;background-color:#B5FF6A;" onClick="kembali();"/>
</div>
</center>
</body>

</html>

<?php include 'footer.php'; ?>

<style>
input[type=text] {
border: none;
height:28px;
font-size:16px;
border-bottom: 1px solid black;
}
</style>
<?php
function penyebut($nilai) {
    $nilai = abs($nilai);
    $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    $temp = "";
    if ($nilai < 12) {
        $temp = " ". $huruf[$nilai];
    } else if ($nilai <20) {
        $temp = penyebut($nilai - 10). " belas";
    } else if ($nilai < 100) {
        $temp = penyebut($nilai/10)." puluh". penyebut($nilai % 10);
    } else if ($nilai < 200) {
        $temp = " seratus" . penyebut($nilai - 100);
    } else if ($nilai < 1000) {
        $temp = penyebut($nilai/100) . " ratus" . penyebut($nilai % 100);
    } else if ($nilai < 2000) {
        $temp = " seribu" . penyebut($nilai - 1000);
    } else if ($nilai < 1000000) {
        $temp = penyebut($nilai/1000) . " ribu" . penyebut($nilai % 1000);
    } else if ($nilai < 1000000000) {
        $temp = penyebut($nilai/1000000) . " juta" . penyebut($nilai % 1000000);
    } else if ($nilai < 1000000000000) {
        $temp = penyebut($nilai/1000000000) . " milyar" . penyebut(fmod($nilai,1000000000));
    } else if ($nilai < 1000000000000000) {
        $temp = penyebut($nilai/1000000000000) . " triliun" . penyebut(fmod($nilai,1000000000000));
    }     
    return $temp;
}

function terbilang($nilai) {
    if($nilai<0) {
        $hasil = "minus ". trim(penyebut($nilai));
    } else {
        $hasil = trim(penyebut($nilai));
    }     
    return $hasil;
}

?>
<script type="text/javascript">
//$(document).ready(function(){
function simpan(){
	if(	$('#reservasi').val()=='' ){
		$('#reservasi').focus();
	}else if( $('#asisten').val()==''){
			$('#asisten').focus();
	}else if( $('#kasie').val()==''){ 	
			$('#kasie').focus();
	}else if( $('#manager').val()==''){ 	
			$('#manager').focus();
	}else if( $('#admin').val()==''){ 	
			$('#admin').focus();	
	}else if( $('#penerima').val()==''){ 	
			$('#penerima').focus();
	}else{
	
			$.ajax({
				type : 'get',
				url : 'proses/simpan-ttd-bon.php',
				data : "id=" + $('#id').val() + "&reservasi=" + $('#reservasi').val() + 
					"&asisten=" + $('#asisten').val() + "&kasie=" + $('#kasie').val() + 
					"&manager=" + $('#manager').val() + "&admin=" + $('#admin').val() + 
					"&penerima=" + $('#penerima').val() + "&no_bon=" + $('#no_bon').val() +
                    "&estate=" + $('#estate').val() + "&spbu=" + $('#spbu').val(), 
					success : function(data){ 
                        // alert(data);
                        window.print(); 
                    } 
				}); 	
	}
}

function kembali() {
    // window.location = 'k-request.php?region=<?php //echo $_POST['code_region'] ?>&reg=<?php //echo $_POST['reg'] ?>&kalkulasi=';
    var topost=[];
			topost.push({                                        
				"reg" : '<?php echo $reg ?>',
				"code_region" : '<?php echo $code_region ?>',
                "mulai" : '<?php echo $mulai ?>',
                "kalkulasi" : '',
			});

		var form = document.createElement("form");
			form.method = "POST";
			form.action = "<?php echo $kembali ?>";
			var input = document.createElement("input");
			input.type = "hidden";
			input.name = "data_post";
			input.value = JSON.stringify(topost);
			form.appendChild(input);
			document.body.appendChild(form);
			form.submit(); 
}

function buatPDF(){
    window.location = 'pdf/print-bon-pdf.php?id=<?php echo $id ?>';
	/* $.ajax({
		type : 'get',
		url : 'pdf/print-bon-pdf.php',
		data : "id=", 
			success : function(data){ } 
	});  */	
}

//});
</script>
