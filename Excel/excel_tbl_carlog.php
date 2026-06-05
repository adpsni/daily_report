<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<?php include '../data/conn.php'; include '../data/fungsi.php';
$time_sekarang = time();
if(isset($_GET['ep'])==''){$ep = '';}else{$ep = $_GET['ep'];}
$kode = $_GET['kode'];
$pu = $_GET['pu'];
if($kode=='tgl'){
	$pilih = date("Y-m-d", strtotime($_GET['pilih']));
	$sub = "no_io";
	$whr = " tgl='$pilih' order by tgl,no_io ";
}elseif($kode=='noi'){
	$pilih = $_GET['pilih'];
	$sub = "tgl";
	$whr = "no_io='$pilih' order by tgl,no_io ";
}elseif($kode=='drv'){
	$pilih = $_GET['pilih'];
	$sub = "tgl";
	$whr = "driver='$pilih' order by tgl,driver ";
}
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan Carlog.xls");
?>
<h1>Laporan Carlog</h1>             

<table id="example2" class="table-hover table-bordered" cellpadding="0" cellspacing="0" border="1" width="100%">                                                               
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border:1px solid black;background:#6464FF;color:#FFF">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Tanggal<br></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">Unit (IO)<br></th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" rowspan="2">Driver/Operator</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">Jam</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="3">HM/KM</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="2">Lokasi</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;" colspan="5">Keterangan</th>
</tr>
<tr class="text-white bg-primary" style="border:1px solid black;background:#6464FF;color:#FFF">
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Mulai</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Akhir</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Total</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Awal</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Akhir</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Total</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Dari</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Tujuan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Keperluan</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Output</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Sat</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Blok</th>
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Lokasi</th>
</thead>
<tbody>	
<?php 
$no = 0; $list=array();
$data = mysqli_query($conn_carlog, "SELECT * FROM db_carlog where $whr "); 
while ($r = mysqli_fetch_array($data)) { 
array_push($list, array('tgl'=>$r['tgl'],'no_io'=>$r['no_io'],'driver'=>$r['driver'],'jam_awal'=>$r['jam_awal'],'jam_ahir'=>$r['jam_ahir'],'total_jam'=>$r['total_jam'],
'hm_awal'=>$r['hm_awal'],'hm_ahir'=>$r['hm_ahir'],'total_hm'=>$r['total_hm'],'dari'=>$r['dari'],'tujuan'=>$r['tujuan'],'keperluan'=>$r['keperluan'],
'output'=>$r['output'],'sat'=>$r['sat'],'blok'=>$r['blok'],'lokasi'=>$r['estate'].$r['divisi'] ));
}
$total_jam = $total_hm = 0;
foreach ($list as $key=>$v){ $total_jam += $v['total_jam']; $total_hm += $v['total_hm']; ?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo date("d-m-Y", strtotime($v['tgl'])) ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['no_io'] ?></td>
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $v['driver'] ?></td> 
<td class="td" style="vertical-align:middle;text-align:center"><?php echo substr($v['jam_awal'],0,5) ?></td>
<td class="td" style="vertical-align:middle;text-align:center"><?php echo substr($v['jam_ahir'],0,5) ?></td> 
<td class="spr" style="vertical-align:middle;text-align:center"><?php echo str_replace($tt,$km,$v['total_jam']) ?></td> 
<td class="str" style="vertical-align:middle;text-align:right"><?php echo str_replace($tt,$km,$v['hm_awal']) ?></td> 
<td class="str" style="vertical-align:middle;text-align:right"><?php echo str_replace($tt,$km,$v['hm_ahir']) ?></td> 
<td class="str" style="vertical-align:middle;text-align:right"><?php echo str_replace($tt,$km,$v['total_hm']) ?></td> 
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $v['dari'] ?></td> 
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $v['tujuan'] ?></td> 
<td class="td" style="vertical-align:middle;text-align:left"><?php echo $v['keperluan'] ?></td> 
<td class="str" style="vertical-align:middle;text-align:right"><?php echo str_replace($tt,$km,$v['output']) ?></td> 
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['sat'] ?></td> 
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['blok'] ?></td> 
<td class="td" style="vertical-align:middle;text-align:center"><?php echo $v['lokasi'] ?></td>  
</tr>
<?php if (@$list[$key+1][$sub] != $v[$sub]) { ?>
<tr style="border: 1px solid black">
<td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;background:#C8FF91;text-align:center">Sub Total</td>
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"></td>
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"></td>
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"></td> 
<td class="str" style="vertical-align:middle;background:#C8FF91;text-align:center"><?php echo str_replace($tt,$km,$total_jam) ?></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:right"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:right"></td> 
<td class="str" style="vertical-align:middle;background:#C8FF91;text-align:right"><?php echo str_replace($tt,$km,$total_hm) ?></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:left"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:right"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"></td> 
<td class="td" style="vertical-align:middle;background:#C8FF91;text-align:center"></td>
		</tr>
<?php $total_jam = $total_hm = 0;
} ?>
<?php } ?>
 </tr>
 </tbody>
</table>