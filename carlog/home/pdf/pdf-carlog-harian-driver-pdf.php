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
error_reporting(E_ALL ^ E_NOTICE);
ini_set('display_errors','Off');
$db_host = "localhost"; $db_user = "root"; $db_pass = ""; $db_name = "doc_carlog";
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

include "../phpqrcode/qrlib.php";
define('_MPDF_PATH','../mpdf/');
include(_MPDF_PATH . "mpdf.php");

$mpdf=new mPDF('utf-8', 'A4', 11, 'calibri', 3, 3, 2, 2);
$mpdf->AddPage('P');//L
$mpdf->SetDisplayMode('fullpage');
ob_start();

$lkp2 = mysqli_query($conn, "SELECT * FROM db_traksi where traksi='".$_GET['traksi']."' "); 
while ($r = mysqli_fetch_array($lkp2)) { $reg = $r['region']; $pt = $r['uraian_pt']; }

?>

<head>
</head>
<body>


<table width="100%" style="border-collapse: collapse" border="0">
<thead class="bg-primary">
<tr class="text-white bg-primary">
<td width="2%" align="left" style="padding-right:2px; vertical-align:top">
<img src="../../style/img/bga2.png" height="40" width="30"/>
</td>
<td width="90%" align="left" style="padding-right:60px; vertical-align:top" >PT. <?php echo ucfirst($pt) ?><br><?php echo $reg ?></td>
</tr>
<tr>
<td align="center" style="vertical-align:center;font-size:20px; font-weight:bold" colspan="2">LAPORAN PRESTASI HARIAN DRIVER</td>
</tr>
</thead>
</table>


<table id="coba" width="100%" style="border-collapse: collapse" border="0">
<thead class="bg-primary">
<tr class="text-white bg-primary">
<td align="left" style="padding-right:4px; vertical-align:top">Nama<br>Periode</td>
<td align="center" style="padding-right:1px; vertical-align:top">:<br>:</td>
<td align="left" style="padding-right:170px; vertical-align:top"><?php echo $_GET['nik'].'|'.$_GET['driver'] ?><br><?php echo $_GET['mulai'].' sd '.$_GET['sampai'] ?></td>
</tr>
</thead>
</table>
<!-- Lanjut -->
<table class="table-bordered" width="100%" border="0" style="font-size:9px">                                                               
<thead class="bg-primary">
<tr class="text-white bg-primary">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">No</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Tanggal</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Nomor<br>Kendaraan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Kegiatan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Sat</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Hasil</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="2">Total</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Lokasi<br>Kerja</th>
</tr>
<tr class="text-white bg-primary">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">KM/HM</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Jam</th>
</tr>
</thead>
<tbody>
<?php 

$no = 0; $list=array();
$sub = "tgl";
$traksi = $_GET['traksi'];
$nik = $_GET['nik'];
$mulai = date('Y-m-d', strtotime( $_GET['mulai'] ));
$sampai = date('Y-m-d', strtotime( $_GET['sampai'] ));

$crl = mysqli_query($conn, "SELECT 
	a.tgl,
	a.inputan,
	a.status as status_a,
	b.status as status_b,
	c.status as status_c,
	if(b.id=a.id, b.no_io, a.no_io) as no_io,
	if(b.id=a.id, b.nik, a.nik ) as nik,
	if(b.id=a.id, b.driver, a.driver) as driver,
	if(b.id=a.id, b.jam_awal, a.jam_awal) as jam_awal,
	if(b.id=a.id, b.jam_ahir, a.jam_ahir) as jam_ahir,
	if(b.id=a.id, b.total_jam, a.total_jam) as total_jam,
	if(b.id=a.id, b.hm_awal, a.hm_awal) as hm_awal,
	if(b.id=a.id, b.hm_ahir, a.hm_ahir) as hm_ahir,
	if(b.id=a.id, b.total_hm, a.total_hm) as total_hm,
	if(b.id=a.id, b.dari, a.dari) as dari,
	if(b.id=a.id, b.tujuan, a.tujuan) as tujuan,
	if(b.id=a.id, b.keperluan, a.keperluan) as keperluan,
	if(b.id=a.id, b.output, a.output) as output,
	if(b.id=a.id, b.sat, a.sat) as sat,
	if(b.id=a.id, b.konversi, a.konversi) as konversi,
	if(b.id=a.id, b.blok, a.blok_ver) as blok,
	if(b.id=a.id, b.estate, a.estate_ver) as estate,
	if(b.id=a.id, b.divisi, a.divisi_ver) as divisi,
	if(e.fuso=a.no_io,'FUSO','DT') as jkend

	FROM db_carlog_driver a
	LEFT JOIN db_carlog_validasi b	ON b.id = a.id
	LEFT JOIN db_carlog_posting c	ON c.id = a.id
	LEFT JOIN db_keperluan d 		ON d.keperluan = a.keperluan
	LEFT JOIN db_fuso e 			ON e.fuso = a.no_io
	where a.tgl BETWEEN '$mulai' and '$sampai' and a.nik='$nik' and a.status<>'HAPUS' order by a.tgl, a.no_io ");
while ($r = mysqli_fetch_array($crl)) {


	$lokasi_kerja = str_replace($r['dari'],'Mill ','').str_replace($r['tujuan'],'Mill ','');
	$estate=$r['estate'].$r['divisi']; 
	if ($r['status_a'] == 'Simpan' && $r['status_b'] == 'Simpan') {
		$status = 'Ver';
	} elseif ($r['status_b'] == 'Posting' && $r['status_c'] == NULL) {
		$status = 'Pst';
	} elseif ($r['status_c'] == 'Validasi') {
		$status = 'Val';
	} else {
		$status = '';
	}
	
array_push($list, array('tgl'=>$r['tgl'],'no_io'=>$r['no_io'],'driver'=>$r['driver'],'total_jam'=>$r['total_jam'],
'total_hm'=>$r['total_hm'],'lokasi_kerja'=>$lokasi_kerja,'keperluan'=>$r['keperluan'],
'output'=>$r['output'],'sat'=>$r['sat'],'konversi'=>$r['konversi'],'blok'=>$r['blok'],'estate'=>$estate ,'status'=>$status )); //, 'status'=>$status
}

$nomor = 0;
$tjam = $tmnt = 0;
$total_jam2 = $total_hm = 0;   
foreach ($list as $key=>$v){ 
if (@$list[$key-1][$sub] != $v[$sub]) {$nomor=1;}else{$nomor=$nomor+1;}
if($v['blok']>''){$lokasi=$v['estate'].'/'.$v['blok'];}else{$lokasi=$v['estate'];}
$tjam += substr($v['total_jam'],0,2);
$tmnt += substr($v['total_jam'],3,2);
$total_jam2 += $v['total_jam']; 
$total_hm += $v['total_hm'];

$rjam = str_replace('.',':',$v['total_jam']);
$sjam = explode(':', $rjam);
?>
<tr class="child" style="font-size:9px">
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $nomor ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo date("d-m-Y", strtotime($v['tgl'])) ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo substr($v['no_io'],4,6) ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $v['keperluan'] ?></td> 
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['sat'] ?></td> 
<td class="td" style="vertical-align:middle;text-align:right"><?php echo number_format($v['output']) ?></td>
<td class="td" style="vertical-align:middle;text-align:right"><?php echo number_format($v['total_hm']) ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo sprintf('%02d', $sjam[0]) . ':' . sprintf('%02d', $sjam[1]) ?></td> 
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $lokasi ?></td> 
</tr>
<?php if (@$list[$key+1][$sub] != $v[$sub]) { 
$plus = floor($tmnt/60)*60;
$sub_jam = $tjam+floor($tmnt/60);
if($tmnt<60){$sub_mnt=$tmnt;}else{$sub_mnt = $tmnt-$plus;}
?>
<tr class="parent" style="font-size:9px">
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"></td>
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"></td>
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center">Sub Total</td>
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td>
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:right"><?php echo number_format($total_hm) ?></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"><?php echo sprintf("%02d",$sub_jam).':'.sprintf("%02d",$sub_mnt) ?></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
		</tr>
<?php $tjam = $tmnt = $total_jam2 = $total_hm = 0;
} ?>
<?php } ?>
</tbody>
</table> 

<hr>
<u>Rekap Sampai dengan tanggal <?php echo date("d-m-Y", strtotime($sampai)) ?></u>
<table class="table-bordered" width="100%" border="0" style="font-size:9px">                                                                
<thead class="bg-primary">
<tr class="text-white bg-primary">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">No</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Keperluan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Sat</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Hasil</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Konversi<br>(Kg)</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">KM/HM</th>
</tr>
</thead>
<tbody>
<?php
$no=0;
$arr_data=array();
$kel = mysqli_query($conn, "SELECT keperluan, sat, sum(output) as output, sum(konversi) as konversi , sum(total_hm) as total_hm 
FROM db_carlog_driver where tgl BETWEEN '$mulai' and '$sampai' and nik='$nik' group by keperluan,sat "); 
while ($r = mysqli_fetch_array($kel)) { $no++;
?>
<tr class="child" style="font-size:9px">
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $no ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo strtoupper($r['keperluan']) ?></td> 
<td class="td" style="vertical-align:middle;text-align:center"><?php echo strtoupper($r['sat']) ?></td> 
<td class="td" style="vertical-align:middle;text-align:right"><?php echo number_format($r['output']) ?></td>
<td class="td" style="vertical-align:middle;text-align:right"><?php echo number_format($r['konversi']) ?></td>
<td class="td" style="vertical-align:middle;text-align:right"><?php echo number_format($r['total_hm']) ?></td> 
</tr>
<?php } ?>
</tbody>
</table>

</body>
</html>
<?php
mysqli_close($conn);
$html = ob_get_contents();
ob_end_clean();

$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output("Prestasi Carlog.pdf" ,'D');
?>