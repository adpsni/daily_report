<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <style type="text/css" media="print">
        @page
        {
            size: auto; /* auto is the initial value */
            margin: 2mm 4mm 0mm 0mm; /* this affects the margin in the printer settings */
        }
        thead
        {
            display: table-header-group;
        }
        tfoot
        {
            display: table-footer-group;
        }
    </style>
    <style type="text/css" media="screen">
        thead
        {
            display: block;
        }
        tfoot
        {
            display: block;
        }
    </style>
<?php
//error_reporting(E_ALL ^ E_NOTICE);
//ini_set('display_errors','Off');
include "../phpqrcode/qrlib.php";
define('_MPDF_PATH','../mpdf/');
include(_MPDF_PATH . "mpdf.php");

$mpdf=new mPDF('utf-8', 'A4', 11, 'calibri', 3, 3, 2, 2);
$mpdf->AddPage('P');//L - P
$mpdf->SetDisplayMode('fullpage');
ob_start();

?>

<?php
include '../conn.php';
$id = $_GET['id'];
$qr = mysqli_query($conn, "select * From db_input_fuel where id='$id' ");
while ($r = mysqli_fetch_array($qr)){
if(substr($r['terakhir_kalibrasi'],0,2)=='00'){$tk='';}else{$tk=date("d-m-Y", strtotime($r['terakhir_kalibrasi']));}
$terakhir_kalibrasi = $tk;	
$tgl = $r['tgl_input'];
$bln = date("m", strtotime($r['tgl_input']));
$thn = date("Y", strtotime($r['tgl_input']));
$spbu = $r['spbu'];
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
<head>
</head>
<body>

<!-- <center> -->
<table width="100%" style="font-size:12pt; border-collapse: collapse" border="0">
<thead class="bg-primary">
<tr class="text-white bg-primary">
<td width="2%" align="left" style="padding-right:5px; vertical-align:top">
<img src="../../style/img/bga2.png" width="40" height="50">
</td>
<td width="55%" align="left" style="padding-right:120px; vertical-align:top" >
<span style='font-size:14pt'>BGA Plantation Group</span>
<br><span style='font-size:14pt'>PT. <?php echo $uraian_pt ?></span>
<br><span style='font-size:14pt'><?php echo $uraian_traksi ?> (<?php echo $traksi ?>)</span>
</td>

<td width="1%" align="center" style="padding-right:3px; vertical-align:top" >
<img id='preview' data-action="zoom" src="../temp_barcode/<?php echo $id.'.png'; ?>" width="60px">
<br><?php //echo $id ?>
</td>

<td width="55%" align="left" style="padding-right:100px; vertical-align:top" >
<b><span style='font-size:14pt'>BON PERMINTAAN BARANG (BPB)</span></b>
<br>Nomor<span style="font-size:14pt;margin-left:20px"></span>: <?php echo $no_bon; ?>
<br>Tanggal<span style="font-size:14pt;margin-left:16px"></span>: <?php echo date("d-m-Y") ?>
</td>

</tr>
</thead>
</table>

<table width="100%" style='font-size:10pt; font-family:calibri; border-collapse: collapse;' border = '0'>
<td width='70%' align='left' style='padding-right:80px; vertical-align:top'>
</td>
<td style='vertical-align:top' width='30%' align='left'>
</td>
</table>

<table cellspacing='0' width="100%" style='font-size:12pt; font-family:calibri;  border-collapse: collapse;' border='1'>
<tr>
<td style="background:#FF9; text-align:center">No</td>
<td style="background:#FF9; text-align:center">No. Kode<br>Barang</td>
<td style="background:#FF9; text-align:center">Nama / Spesifikasi Barang</td>
<td style="background:#FF9; text-align:center">Sat</td>
<td style="background:#FF9; text-align:center">Diminta</td>
<td style="background:#FF9; text-align:center">Disetujui</td>
<td style="background:#FF9; text-align:center">Beban Biaya<br>(Akun)</td>
<td style="background:#FF9; text-align:center">Keterangan</td>

<?php for($i=1;$i<=10;$i++){ ?>
<tr>
<td style="text-align:center"><?php echo $i ?></td>
<td style="text-align:center"><?php if($i==1){ echo '11010010000000'; } ?></td>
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
</tr>
<?php } ?>
</table>
<br>
<table style='width:1000px; font-size:12pt;' cellspacing='2'>
<tr>
<td style="text-align:right" colspan="2">Nomor Reservasi SAP : <u><?php echo $reservasi ?></u>
<input type="hidden" name="id" id="id" value="<?php echo $id ?>">
<input type="hidden" name="no_bon" id="no_bon" value="<?php echo $no_bon ?>">
</td>
<td style="text-align:right" colspan="4">Print date : <?php echo date("d-m-Y H:i:s", time()); ?></td>
<tr>
<br><br>
<td style="text-align:center">
<br>Diminta Oleh,<br><br><br><br><br><br><u><?php echo $asisten ?></u><br>Asisten</td>
<td align='center'>
<br>Diperiksa,<br><br><br><br><br><br><u><?php echo $kasie ?></u><br>Kasie</td>
<td align='center'>
<br>Disetujui,<br><br><br><br><br><br><u><?php echo $manager ?></u><br>Manager/Askep</td>
<td align='center'>
<br>Dicatat,<br><br><br><br><br><br><u><?php echo $admin ?></u><br>Admin Gudang</td>
<td align='center'>
<br>Diterima,<br><br><br><br><br><br><u><?php echo $penerima ?></u><br>Penerima</td>
</tr>
<span></span>
</table>
<!-- </center> -->

</body>
</html>

<?php
mysqli_close($conn);
$html = ob_get_contents();
ob_end_clean();

$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output("".$id.'-'.$no_io.".pdf" ,'D');
?>