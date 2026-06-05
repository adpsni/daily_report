<?php
include 'conn.php';
$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];
if($bulan<=9){$bln = '0'.$bulan;}else{$bln=$bulan;}
$list_kd = array();
$list_ab = array();
$list_ms = array();
// $qr = mysqli_query($conn_carlog, "SELECT month(tgl) as bulan, year(tgl) as tahun, no_io, traksi From db_carlog_driver where 
//     month(tgl)='$bulan' and year(tgl)='$tahun' group by month(tgl),year(tgl),no_io,traksi ");
// while ($r = mysqli_fetch_array($qr)) { 
//     array_push($list_kd, array('tahun'=>$r['tahun'], 'bulan'=>$r['bulan'], 'traksi'=>$r['traksi'], 'no_io'=>$r['no_io']));
// }    
// //echo json_encode($list);
// foreach($list_kd as $key=>$v){
//     $cek = mysqli_query($conn, "SELECT tahun,periode,traksi,no_io From db_carlog_driver_hm_km where 
//     tahun='".$v['tahun']."' and periode='".$v['bulan']."' and traksi='".$v['traksi']."' and no_io='".$v['no_io']."' ");
//     if(mysqli_num_rows($cek)==0){
//         mysqli_query($conn, "INSERT INTO db_carlog_driver_hm_km set 
//             tahun='".$v['tahun']."', periode='".$v['bulan']."', traksi='".$v['traksi']."', no_io='".$v['no_io']."' ");
//     } 
// }
// //==========ALAT BERAT
// $qrab = mysqli_query($conn_carlog, "SELECT month(tgl) as bulan, year(tgl) as tahun, no_io, traksi From db_carlog_alat_berat where 
//     month(tgl)='$bulan' and year(tgl)='$tahun' group by month(tgl),year(tgl),no_io,traksi ");
// while ($r = mysqli_fetch_array($qrab)) { 
//     array_push($list_ab, array('tahun'=>$r['tahun'], 'bulan'=>$r['bulan'], 'traksi'=>$r['traksi'], 'no_io'=>$r['no_io']));
// }    
// //echo json_encode($list);
// foreach($list_ab as $key=>$v){
//     $cekab = mysqli_query($conn, "SELECT tahun,periode,traksi,no_io From db_carlog_alat_berat_hm_km where 
//     tahun='".$v['tahun']."' and periode='".$v['bulan']."' and traksi='".$v['traksi']."' and no_io='".$v['no_io']."' ");
//     if(mysqli_num_rows($cekab)==0){
//         mysqli_query($conn, "INSERT INTO db_carlog_alat_berat_hm_km set 
//             tahun='".$v['tahun']."', periode='".$v['bulan']."', traksi='".$v['traksi']."', no_io='".$v['no_io']."' ");
//     } 
// }
// //==========ALAT MESIN
// $qrms = mysqli_query($conn_carlog, "SELECT month(tgl) as bulan, year(tgl) as tahun, no_io, traksi From db_carlog_mesin where 
//     month(tgl)='$bulan' and year(tgl)='$tahun' group by month(tgl),year(tgl),no_io,traksi ");
// while ($r = mysqli_fetch_array($qrms)) { 
//     array_push($list_ms, array('tahun'=>$r['tahun'], 'bulan'=>$r['bulan'], 'traksi'=>$r['traksi'], 'no_io'=>$r['no_io']));
// }    
// //echo json_encode($list);
// foreach($list_ms as $key=>$v){
//     $cekms = mysqli_query($conn, "SELECT tahun,periode,traksi,no_io From db_carlog_mesin_hm_km where 
//     tahun='".$v['tahun']."' and periode='".$v['bulan']."' and traksi='".$v['traksi']."' and no_io='".$v['no_io']."' ");
//     if(mysqli_num_rows($cekms)==0){
//         mysqli_query($conn, "INSERT INTO db_carlog_mesin_hm_km set 
//             tahun='".$v['tahun']."', periode='".$v['bulan']."', traksi='".$v['traksi']."', no_io='".$v['no_io']."' ");
//     } 
// }


$proses1 = mysqli_query($conn, "SELECT tahun,periode,traksi,no_io From db_carlog_driver_hm_km where 
tahun='$tahun' and periode='$bulan' ");
$n = 0;
while ($r1 = mysqli_fetch_array($proses1)) { $n++;
    for($d=1;$d<=10;$d++){ $t_update = 'tgl'.$d;
        if($d<=9){$t='0'.$d;}else{$t=$d;}
        $tgl_update = $r1['tahun'].'-'.$bln.'-'.$t;
        $cek1 = mysqli_query($conn_carlog, "SELECT sum(total_hm) as total_hm From db_carlog_driver where 
        tgl='$tgl_update' and traksi='".$r1['traksi']."' and no_io='".$r1['no_io']."' ");
        while ($r2 = mysqli_fetch_array($cek1)) { $hasil = $r2['total_hm']; } 
        //echo $t_update.'|'.$hasil.'<br>';
        mysqli_query($conn, "UPDATE db_carlog_driver_hm_km set $t_update=$hasil where 
            tahun='".$r1['tahun']."' and periode='".$r1['bulan']."' and traksi='".$r1['traksi']."' and no_io='".$r1['no_io']."' ");
    }
}  
echo '<script>window.location=dashboard.php;</script>';