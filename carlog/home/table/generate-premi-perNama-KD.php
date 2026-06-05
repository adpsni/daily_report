<?php 
include '../conn.php';    
$traksi = $_GET['traksi'];
$nik = $_GET['nik'];
$mulai = date('Y-m-d', strtotime($_GET['mulai']));
$sampai = date('Y-m-d', strtotime($_GET['sampai']));

$bln1 = floatval(date('m', strtotime($_GET['mulai'])));
$bln2 = floatval(date('m', strtotime($_GET['sampai'])));
$thn1 = date('Y', strtotime($_GET['mulai']));
$thn2 = date('Y', strtotime($_GET['sampai']));
$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));
$gent = array();
$cek = mysqli_query($conn, "SELECT * FROM db_generate_premi where nik='$nik' and 
  tgl between '$mulai' and '$sampai' "); // month(tgl) in ('$bln1', '$bln2') and year(tgl) in ('$thn1', '$thn2')
while ($r = mysqli_fetch_array($cek)) {
    array_push($gent, array(
        'tgl'=>$r['tgl'],
        'nik'=>$r['nik'],
        'driver'=>$r['driver'],
        'traksi'=>$r['traksi'],
        'no_io' => $r['no_io'],
        'au' => $r['angkutan_utama'],
        'konversi' => $r['konversi'],
        'total_premi_rp' => $r['total_premi_rp'],
        // 'premi_batasan' => $r['premi_batasan'],
        // 'premi_dibayar' => $r['premi_dibayar'],
        'pending' => $r['pending']            
    ));
}
$dayList = array('Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu');  
$htmlContent = '';
//$htmlContent .= '<tbody>';

//A1=TBS NON BIN | A2=TBS BIN | B1=PUPUK GUDANG-BMS | B2=PUPUK BMS-BLOK | C1=JANGKOS NON PRESS | C2=JANGKOS PRESS | D1=LATERITE | E1=BIBIT | F=LAINNYA | F2=LAINNYA 5%
$au1 = array('A1','A2','B1','B2','C1','C2','D1','E1','F');
$au2 = array('A1','A2','B1','B2','C1','C2','D1','E1','F','H','O');
$count1 = count($au1)-1;
$count2 = count($au2)-1;
$sum_premi_driver = $sum_premi_dibayar = $sum_pending =  0;
foreach ($period as $date) {
    $tgl2 = $date->format("Y-m-d");
    $bln2 = $date->format("m");
    $thn2 = $date->format("Y");
    foreach($gent as $key=>$m){
        if($m['tgl'] == $tgl2 && $m['nik'] == $nik){ //$m['traksi'] == $traksi && 
            $no_io = $m['no_io'];
        }
    }
    $mg = mysqli_query($conn, "SELECT * FROM db_dt_kerja_minggu where tgl='$tgl2' "); 
    $hari = $dayList[date('D', strtotime($tgl2))];
    if(mysqli_num_rows($mg)>0){$clr='red';}else{$clr='';}               
    $sum_premi = $sum_konversi = 0;
    $htmlContent .= '
    <tr style="white-space:nowrap">
    <td style="position:sticky;left:0;z-index:2;text-align:center;background-color:white;color:'.$clr.';white-space: nowrap">'.date('d-m-Y', strtotime($tgl2)).'</td>
    <td style="text-align:center;color:'.$clr.'">'.$dayList[date('D', strtotime($tgl2))].'</td>
    <td style="text-align:center;white-space:nowrap;color:'.$clr.'">'.$no_io.'</td>';                    
    for($m1=0;$m1<=$count1;$m1++){
        $konversi = 0;
        foreach($gent as $key=>$m){
            if($m['tgl'] == $tgl2 && $m['nik'] == $nik && $m['au'] == $au1[$m1]){ // $m['traksi'] == $traksi && 
                $konversi += $m['konversi'];
            }
        }
        $sum_konversi += $konversi; 
        if($konversi==0){$konversi='';}else{$konversi=number_format($konversi);}
        $htmlContent .= '<td style="text-align:right;color:'.$clr.'">'.$konversi.'</td>';
    }
    if($sum_konversi == 0){$sum_konversi_td = '';}else{$sum_konversi_td = number_format($sum_konversi);}
    $htmlContent .= '<td style="text-align:right;font-weight:bold;color:'. $clr .'">'. $sum_konversi_td .'</td>';
    for($m2=0;$m2<=$count2;$m2++){
        $premi = 0;
        foreach($gent as $key=>$m){
            if($m['tgl'] == $tgl2 && $m['nik'] == $nik && $m['au'] == $au2[$m2]){ // $m['traksi'] == $traksi && 
                $premi += $m['total_premi_rp'];
            }
        }
        $sum_premi += $premi;
        if($premi==0){$premi2='';}else{$premi2=number_format($premi);}
        $htmlContent .= '<td style="text-align:right;color:'.$clr.'">'.$premi2.'</td>';
    }
        $total_premi_rp = $premi_batasan = $premi_dibayar = $pending = 0;
        foreach($gent as $key=>$m){
            if($m['tgl'] == $tgl2 &&  $m['nik'] == $nik && $m['au'] == 'P'){ // $m['traksi'] == $traksi && 
                $total_premi_rp += $m['total_premi_rp']; 
                // $premi_batasan += $m['premi_batasan']; 
                // $premi_dibayar += $m['premi_dibayar']; 
                $pending += $m['pending']; 
            }
        }
        if($sum_premi>$premi_batasan){$premi_batasan=number_format($premi_batasan);}else{$premi_batasan='';}
    if($total_premi_rp == 0){$total_premi_rp_td = '';}else{$total_premi_rp_td = number_format($total_premi_rp);}
    $htmlContent .= '<td style="text-align:right;font-weight:bold;color:' . $clr . '">' . $total_premi_rp_td . '</td>
    </tr>';
    $sum_premi_driver += $total_premi_rp; $sum_premi_dibayar += $premi_dibayar; $sum_pending += $pending; 
}

$au1 = array('A1','A2','B1','B2','C1','C2','D1','E1','F');
$au2 = array('A1','A2','B1','B2','C1','C2','D1','E1','F','H','O');
$count1 = count($au1)-1;
$count2 = count($au2)-1;
    $sum_konversi = 0;
    $htmlContent .= '
    <tr style="white-space:nowrap">
    <td style="position:sticky;left:0;z-index:2;text-align:center;background:#C8FF91;white-space: nowrap">TOTAL</td>
    <td style="text-align:center;background:#C8FF91"></td>
    <td style="text-align:center;background:#C8FF91"></td>';                    
    for($m1=0;$m1<=$count1;$m1++){
        $konversi = 0;
        foreach($gent as $key=>$m){
            if($m['tgl'] >= $tmin && $m['tgl'] <= $tmax && $m['nik'] == $nik && $m['au'] == $au1[$m1]){ // $m['traksi'] == $traksi && 
                $konversi += $m['konversi'];
            }
        }
        $sum_konversi += $konversi; 
        if($konversi==0){$konversi='';}else{$konversi=number_format($konversi);}
        $htmlContent .= '<td style="text-align:right;background:#C8FF91">'.$konversi.'</td>';
    }
    if($sum_konversi == 0){$sum_konversi_td = '';}else{$sum_konversi_td = number_format($sum_konversi);}
    $htmlContent .= '
    <td style="text-align:right;font-weight:bold;background:#C8FF91">'. $sum_konversi_td .'</td>';
    for($m2=0;$m2<=$count2;$m2++){
        $premi = 0;
        foreach($gent as $key=>$m){
            if($m['tgl'] >= $tmin && $m['tgl'] <= $tmax && $m['nik'] == $nik && $m['au'] == $au2[$m2]){ // $m['traksi'] == $traksi && 
                $premi += $m['total_premi_rp'];
            }
        }                
        if($premi==0){$premi='';}else{$premi=number_format($premi);}
        $htmlContent .= '
        <td style="text-align:right;background:#C8FF91">'.$premi.'</td>';
    } 
    if($sum_premi_driver==0){$sum_premi_driver_td = '';}else{$sum_premi_driver_td = number_format($sum_premi_driver);}
    $htmlContent .= '
    <td style="text-align:right;font-weight:bold;background:#C8FF91">'.$sum_premi_driver_td.'</td>    
    </tr>';   
    //$htmlContent .= '</tbody>';
    $htmlContent .= '</table>';
    echo $htmlContent;
