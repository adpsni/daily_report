<table class="table-hover table-bordered" width="100%" style="font-size:9px">
<thead>
<tr bgcolor="#99FF66">
<th style="text-align:center;vertical-align:middle" rowspan="2">No IO</th>
<th style="text-align:center;vertical-align:middle" rowspan="2">Tgl<br>Kalibrasi</th>
<th style="text-align:center;vertical-align:middle" colspan="3">HM/KM</th>
<th style="text-align:center;vertical-align:middle" colspan="2">BBM</th>
</tr>
<tr bgcolor="#99FF66">
<th style="text-align:center;vertical-align:middle">Awal</th>
<th style="text-align:center;vertical-align:middle">Akhir</th>
<th style="text-align:center;vertical-align:middle">Total</th>
<th style="text-align:center;vertical-align:middle">Liter</th>
<th style="text-align:center;vertical-align:middle">Rasio</th>
</tr>
</thead>
<?php 
include '../conn.php.';
$max_kalibrasi = mysqli_query($conn,"SELECT max(tgl_input) as maksimal from db_input_kalibrasi WHERE no_io='".$_GET['io']."'  ");
while($tgl_klb = mysqli_fetch_array($max_kalibrasi)) { $tgl_max_kalibrasi = $tgl_klb['maksimal']; }
$klbd = mysqli_query($conn,"SELECT * from db_input_kalibrasi WHERE no_io='".$_GET['io']."' order by tgl_input DESC ");
while($row6 = mysqli_fetch_array($klbd)) { 
$tgl_kalibrasi = $row6['tgl_input'];
$total_hm = ($row6['hm_ahir']-$row6['hm_awal']);

$ln2=mysqli_query($conn,"SELECT * from db_nama_kendaraan where no_io='".$_GET['io']."' ");	
while($r2=mysqli_fetch_array($ln2)){ $gkp = $r2['gkp']; }

if($total_hm==0 or $row6['fuel1']==0){$rasio=0;}else{
	if($gkp=='ABR' or $gkp=='LYN'){
		$rasio = $row6['fuel1']/$total_hm;
	}else{
		$rasio = $total_hm/$row6['fuel1'];
	}
}
 if($tgl_kalibrasi==$tgl_max_kalibrasi){$wn = '#9DCEFF';}else{$wn='';}
?>
<tr>
<td align="center"><?php echo $row6["no_io"] ?></td>
<td align="center"><?php echo date("d-m-Y", strtotime($tgl_kalibrasi)) ?></td>
<td align="right"><?php echo number_format($row6["hm_awal"],0,',','.') ?></td>
<td align="right"><?php echo number_format($row6["hm_ahir"],0,',','.') ?></td>
<td align="right"><?php echo number_format($total_hm,0,',','.') ?></td>
<td align="right"><?php echo number_format($row6["fuel1"],0,',','.') ?></td>
<td align="right" style="background-color:<?php echo $wn ?>"><?php echo number_format($rasio,2) ?></td>
</tr>
<?php } ?>
</table>