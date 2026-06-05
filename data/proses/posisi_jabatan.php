<?php include '../conn.php';
$thn1 = $_POST['thn'];
$nik = $_POST['nik'];
$unit = $_POST['unit'];
$bln1 = $_POST['bln1'];

//$xb0 = substr(date("Y-m-d",strtotime("-0 days",time())),5,2);
//if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;}
?>

<table border="1" width="100%" style="height: 70px;padding: 0px 16px;">
<thead>
<tr bgcolor="#CCCCCC">
<th style="text-align:center">Periode</th>
<th style="text-align:center">Lokasi<br>Tugas</th>
<th style="text-align:center">Jabatan</th>
</tr>
</thead>
<tr>
<?php 


for($i=1;$i<=12;$i++){$b = 'b'.$i;
    switch ($i) {
        case 1 : {$bln = 'Januari'; }break;
        case 2 : { $bln = 'Februari'; }break;
        case 3 : { $bln = 'Maret'; }break;
        case 4 : { $bln = 'April'; }break;
        case 5 : { $bln = 'Mei'; }break;
        case 6 : { $bln = "Juni"; }break;
        case 7 : { $bln = 'Juli'; }break;
        case 8 : { $bln = 'Agustus'; }break;
        case 9 : { $bln = 'September'; }break;
        case 10 : { $bln = 'Oktober'; }break;
        case 11 : { $bln = 'November'; }break;
        case 12 : { $bln = 'Desember'; }break;
    }
$result = mysqli_query($conn,"SELECT * FROM db_pejabat_unit where tahun='$thn1' and ".$b."='$nik' ");
if(mysqli_num_rows($result)==0){$nama_unit='';}else{while($row = mysqli_fetch_array($result)) { $nama_unit = $row["estate"]; } }
if($nama_unit=='KALTENG' or $nama_unit=='KALBAR' or $nama_unit=='RIAU' ){$posisi = 'Head Of Production Operation';}
elseif(substr($nama_unit,0,3)=='REG'){$posisi = 'Regional Head';}
elseif(substr($nama_unit,0,4)=='Area'){$posisi = 'Area Controller';}
elseif(substr($nama_unit,3,1)=='E' and substr($nama_unit,4,1)==''){$posisi = 'Estate Manager';}
elseif(substr($nama_unit,3,1)=='E' and substr($nama_unit,4,1)>0){$posisi = 'Asisten Divisi';}
else{$posisi='';}

if($i==$bln1){$bg = '#FF9';}else{$bg='';}		
?>
<td style="background:<?php echo $bg ?>;text-align:center"><?php echo $bln; ?></td>
<td style="background:<?php echo $bg ?>;text-align:center"><?php echo str_replace("_"," ",$nama_unit) ?></td>
<td style="background:<?php echo $bg ?>;text-align:center"><?php echo $posisi ?></td>
</tr>
<?php } ?>
</table>