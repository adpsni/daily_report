<table class="table-hover table-bordered" id="dataTable" width="100%" cellspacing="0" style="font-size:14px">
<thead>
<tr style="background:#3FC">
<th style="vertical-align:middle;text-align:center" rowspan="3">Tanggal</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">Isi<br>Ke-</th>
<th style="vertical-align:middle;text-align:center" rowspan="3">SPBU</th>
<th style="vertical-align:middle;text-align:center" colspan="3" rowspan="2">HM/KM</th>
<th style="vertical-align:middle;text-align:center" colspan="5">BBM</th>	
<!-- <th style="vertical-align:middle;text-align:center" rowspan="3">Keterangan</th>	                                              -->
</tr>
<tr style="background:#3FC">
<th style="vertical-align:middle;text-align:center" colspan="2">Kalibrasi</th>
<th style="vertical-align:middle;text-align:center" rowspan="2">Ver</th>
<th style="vertical-align:middle;text-align:center" colspan="2">Dikeluarkan</th>
</tr>
</tr>
<tr style="background:#3FC">
<th style="vertical-align:middle;text-align:center">Awal</th>
<th style="vertical-align:middle;text-align:center">Akhir</th>
<th style="vertical-align:middle;text-align:center">Total</th>
<th style="vertical-align:middle;text-align:center">Liter</th>
<th style="vertical-align:middle;text-align:center">Rasio</th>
<th style="vertical-align:middle;text-align:center">Liter</th>
<th style="vertical-align:middle;text-align:center">Rasio</th>
</tr>
</thead>
<tbody>
<?php 
include '../conn.php';
$query=mysqli_query($conn,"SELECT * from db_input_fuel where no_io='".$_GET['io']."' and traksi='".$_GET['traksi']."' order by no_io, tgl_input ");
$cnt=1;
while($row=mysqli_fetch_array($query)){
$ln1=mysqli_query($conn,"SELECT * from db_master_karyawan where nik='".$row['nik']."' ");	
while($r=mysqli_fetch_array($ln1)){ $nama = $r['nama']; }
$ln2=mysqli_query($conn,"SELECT * from db_nama_kendaraan where no_io='".$_GET['io']."' ");	
while($r2=mysqli_fetch_array($ln2)){ $tahun = $r2['tahun']; }

$stt = mysqli_query($conn, "select * from db_kelompok_kendaraan where kode='".$row['kode']."' ");
while ($y2 = mysqli_fetch_array($stt)) {$ket_sat = $y2['ket'];}

if($row['total_hm']==0 or $row['fuel_aktual']==0){
  $rasio_aktual = '';
}else{
  if ($ket_sat == 'LTR/HM') {
    $rasio_aktual = $row['fuel_aktual'] / $row['total_hm'];
  } else {
    $rasio_aktual = $row['total_hm'] / $row['fuel_aktual'];
  }              
}

 ?>      
<tr>
<td style="text-align:center"><?php echo htmlentities(date("d-m-Y", strtotime($row['tgl_input'])));?></td>
<td style="text-align:center"><?php echo $row['pengisian_ke'];?></td>
<td style="text-align:center"><?php echo str_replace('SPBU-','',$row['spbu']);?></td>
<td style="text-align:right"><?php echo number_format($row['hm_awal'],0,',','.');?></td>
<td style="text-align:right"><?php echo number_format($row['hm_ahir'],0,',','.');?></td>
<td style="text-align:right"><?php echo number_format($row['total_hm'],0,',','.');?></td>
<td style="text-align:right"><?php echo number_format($row['fuel_kalibrasi'],0,',','.');?></td>
<td style="text-align:right"><?php echo str_replace('.',',',$row['rasio_kalibrasi']);?></td> 
<td style="text-align:right"><?php echo number_format($row['fuel_manual'],0,',','.');?></td>
<td style="text-align:right"><?php echo number_format($row['fuel_aktual'],0,',','.');?></td>
<td style="text-align:right"><?php if($rasio_aktual==0){echo '';}else{echo round($rasio_aktual,2);} ?></td>  
<!-- <td style="text-align:left"><?php //echo $row['keterangan'];?></td>                                             -->
</tr>
<?php $cnt++; }
?>
</tbody>