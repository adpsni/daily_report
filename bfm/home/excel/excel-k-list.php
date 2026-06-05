<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<style> 
.num {mso-number-format:General;}
.text{mso-number-format:"\@";/*force text*/}
.str{mso-number-format:"#,##0_ ;-#,##0";}
.spr{mso-number-format:"#,##0.00_ ;[white]-#,##0.00";}
.stg{mso-number-format:"hh:mm";}
.stt{mso-number-format:"hh:mm:ss";}
.strong{font-weight: bold;} /* background-color:#FFC;} */

container {
	width :100%;
	min-height:200px;
}
</style>
<?php
include "../conn.php";
$region_user = $_GET['code_region'];
$query = mysqli_query($conn_carlog,"SELECT * FROM db_unit where CODE_UNIT='$region_user' ");
while ($r = mysqli_fetch_array($query)){$region_print = ucfirst($r['DESCRIPTION']);}
$mulai = $_GET['mulai'];
$sampai = $_GET['sampai'];
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan Pengeluaran BBM.xls");
?>
<h1>Laporan Pengeluaran BBM <?php echo $region_user ?></h1>
<table id="example-lap" class="table-hover table-bordered" width="100%" border="1">                                                                
<thead class="bg-success">
<tr style="border: 1px solid black">
<th style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center;background-color:gold" rowspan="2">No</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" rowspan="2">Tanggal</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" rowspan="2">Traksi</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" colspan="4">Nomor</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" rowspan="2">Alokasi Unit</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" rowspan="2">SPBU</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" rowspan="2">Isi Ke</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" colspan="2">Driver</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" colspan="3">HM/KM</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" colspan="2">Kalibrasi</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" colspan="2">Bon/SPBU Liter</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" rowspan="2">Rasio Aktual</th>
<th style="vertical-align:middle;text-align:center;background-color:gold" rowspan="2">Keterangan</th>
<tr>
<th style="vertical-align:middle;text-align:center;background-color:gold">Transaksi</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">SPB</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">Reservasi</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">IO</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">NIK</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">Nama</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">Awal</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">Akhir</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">Total</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">Rasio</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">Liter</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">Manual</th>
<th style="vertical-align:middle;text-align:center;background-color:gold">SPBU</th>
</thead>
<tbody>
        <?php
            $no = 1;
            $tm = date('Y-m-d', strtotime($mulai));
            $ta = date('Y-m-d', strtotime($sampai));
            $query2 = "SELECT * FROM db_input_fuel where id_region='$region_user' and tgl_input BETWEEN '$tm' and '$ta' order by no_io,pengisian_ke ASC  ";
            $arsip1 = $conn->prepare($query2);
            $arsip1->execute();
            $res1 = $arsip1->get_result();
            while ($row = $res1->fetch_assoc()) {
            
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

        if ( ($row['estate'] == $estate_user or $role<>'ESTATE') ) { 
        ?>
            <tr>
                <td class="td" style="position:sticky;left:0;z-index:2;vertical-align:middle;text-align:center"><?php echo $no++; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo date("d-m-Y", strtotime($row['tgl_input'])); ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['traksi']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['id']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['no_bon']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['no_reservasi']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['no_io']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['estate']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['spbu']; ?></td>
                <td class="str" style="vertical-align:middle;text-align:center"><?php echo $row['pengisian_ke']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:center"><?php echo $row['nik']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:left"><?php echo $row['driver']; ?></td>
                <td class="str" style="vertical-align:middle;text-align:right"><?php if($row['hm_awal']==0){echo '';}else{echo $row['hm_awal'];} ?></td>
                <td class="str" style="vertical-align:middle;text-align:right"><?php if($row['hm_ahir']==0){echo '';}else{echo $row['hm_ahir'];} ?></td>
                <td class="td" style="vertical-align:middle;text-align:right"><?php echo $row['total_hm']; ?></td>
                <td class="td" style="vertical-align:middle;text-align:right;color:blue;"><?php echo $row['rasio_kalibrasi']; ?></td>
                <td class="spr" style="vertical-align:middle;text-align:right"><?php echo $row['fuel_kalibrasi']; ?></td>
                <td class="str" style="vertical-align:middle;text-align:right"><?php echo $row['fuel_manual']; ?></td>
                <td class="str" style="vertical-align:middle;text-align:right"><?php echo $row['fuel_aktual']; ?></td>
                <td class="spr" style="vertical-align:middle;text-align:right;color:blue;"><?php echo round($rasio_aktual,2); ?></td>
                <td class="td" style="vertical-align:middle;text-align:left"><?php echo $row['ket_dikeluarkan']; ?></td>               
            </tr>
        <?php } } ?>
</tbody>
</table>