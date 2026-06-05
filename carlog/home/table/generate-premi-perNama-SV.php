<?php 
    include '../conn.php';    
    $traksi = $_GET['traksi'];
    $mulai = date('Y-m-d', strtotime($_GET['mulai']));
    $sampai = date('Y-m-d', strtotime($_GET['sampai']));
    $period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));

    $bln1 = floatval(date('m', strtotime($_GET['mulai'])));
    $bln2 = floatval(date('m', strtotime($_GET['sampai'])));
    $thn1 = date('Y', strtotime($_GET['mulai']));
    $thn2 = date('Y', strtotime($_GET['sampai']));
    $nik = $_GET['nik'];
    $dayList = array('Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu');  

    $htmlContent = '';
    //$htmlContent .= '<tbody>';

    $sum_hm = $sum_premi_hadir = $sum_premi_minggu = $sum_premi_vip = $sum_total_premi =  0;
    foreach ($period as $date) {
        $tgl2 = $date->format("Y-m-d");
        $bln2 = $date->format("m");
        $thn2 = $date->format("Y");
        $mg = mysqli_query($conn, "SELECT * FROM db_dt_kerja_minggu where tgl='$tgl2' "); 
        $hari = $dayList[date('D', strtotime($tgl2))];
        if(mysqli_num_rows($mg)>0){$clr='red';}else{$clr='';}                 
        $sum_premi = 0;
        $htmlContent .= '
        <tr style="white-space:nowrap">
        <td style="position:sticky;left:0;z-index:2;background-color:white;text-align:center;color:'.$clr.';white-space: nowrap;">'.date('d-m-Y', strtotime($tgl2)).'</td>
        <td style="text-align:center;color:'.$clr.'">'.$dayList[date('D', strtotime($tgl2))].'</td>'; 
        
        $list = mysqli_query($conn, "SELECT 
            traksi, 
            tgl, 
            no_io,
            total_jam,
            total_hm,
            premi_hadir,
            premi_minggu,
            premi_vip,
            total_premi,
            nik,
            driver,
            keterangan
            FROM db_generate_sv
            where nik='$nik' and tgl='$tgl2' "); //traksi='$traksi' and 
            if(mysqli_num_rows($list) == 0){
                $total_hm = 0;
                $total_jam = 0;
                $no_io = "";
                $nik_list = "";
                $driver = "";
                $premi_hadir = 0;
                $premi_minggu = 0;
                $premi_vip = 0;
                $total_premi = 0;
            }else{
                while ($v = mysqli_fetch_array($list)) {                     
                    $total_hm = $v['total_hm'];
                    $total_jam = $v['total_jam'];
                    $no_io = $v['no_io'];
                    $nik_list = $v['nik'];
                    $driver = $v['driver'];
                    $premi_hadir = (float)$v['premi_hadir'];
                    $premi_minggu = (float)$v['premi_minggu'];
                    $premi_vip = (float)$v['premi_vip'];
                    $total_premi = (float)$v['total_premi'];
                }
            }
        $hm = mysqli_query($conn, "SELECT min(hm_awal) as hm_awal, max(hm_ahir) as hm_ahir 
        FROM db_carlog_driver where no_io='$no_io' and tgl='$tgl2' "); //traksi='$traksi' and 
        if(mysqli_num_rows($hm) == 0){
            $hm_awal = 0;
            $hm_ahir = 0;
        }else{
            while ($f = mysqli_fetch_array($hm)) {
                $hm_awal = $f['hm_awal'];
                $hm_ahir = $f['hm_ahir'];
            }
        }
        if($hm_awal > 0 || $hm_ahir >0){
            $total_hm = (float)$hm_ahir-(float)$hm_awal;
        }else{
            $total_hm = 0;
        }
        if($hm_awal == ''){$hm_awal = '';}else{$hm_awal = number_format($hm_awal,0,',','.');}
        if($hm_ahir == ''){$hm_ahir = '';}else{$hm_ahir = number_format($hm_ahir,0,',','.');}
        $htmlContent .= '
            <td style="text-align:center;color:'.$clr.'">'. $no_io .'</td>
            <td style="text-align:center;color:'.$clr.'">'. $nik_list .'</td>
            <td style="text-align:left;color:'.$clr.'">'. $driver .'</td>
            <td style="text-align:right;color:'.$clr.'">'. $hm_awal .'</td>
            <td style="text-align:right;color:'.$clr.'">'. $hm_ahir .'</td>
            <td style="text-align:right;color:'.$clr.'">'. number_format($total_hm,0,',','.') .'</td>
            <td style="text-align:right;color:'.$clr.'">'. number_format($premi_hadir,0,',','.').'</td>
            <td style="text-align:right;color:'.$clr.'">'. number_format($premi_minggu,0,',','.').'</td>
            <td style="text-align:right;color:'.$clr.'">'. number_format($premi_vip,0,',','.') .'</td>
            <td style="text-align:right;color:'.$clr.';font-weight:bold">'. number_format($total_premi,0,',','.').'</td>   
        </tr>';

        $sum_hm += $total_hm;
        $sum_premi_hadir += $premi_hadir;
        $sum_premi_minggu += $premi_minggu;
        $sum_premi_vip += $premi_vip;
        $sum_total_premi += $premi_hadir+$premi_minggu+$premi_vip; 
    } 
    $htmlContent .= '
        <tr style="white-space:nowrap">
        <td style="position:sticky;left:0;z-index:2;text-align:center;background:beige;white-space: nowrap;">Total</td>
        <td style="text-align:center;background:beige"></td>
        <td style="text-align:right;background:beige"></td>
        <td style="text-align:right;background:beige"></td>
        <td style="text-align:right;background:beige"></td>
        <td style="text-align:right;background:beige"></td>
        <td style="text-align:right;background:beige"></td>
        <td style="text-align:right;background:beige">'. $sum_hm .'</td>
        <td style="text-align:right;background:beige">'. number_format($sum_premi_hadir,0,',','.').'</td>
        <td style="text-align:right;background:beige">'. number_format($sum_premi_minggu,0,',','.').'</td>
        <td style="text-align:right;background:beige">'. number_format($sum_premi_vip,0,',','.') .'</td>
        <td style="text-align:right;background:beige;font-weight:bold">'. number_format($sum_total_premi,0,',','.').'</td>
        </tr>';

$htmlContent .= '</tbody>';
$htmlContent .= '</table>';
echo $htmlContent;