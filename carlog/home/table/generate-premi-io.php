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

    $no_io = $_GET['no_io'];
    $gent = array();
    $cek = mysqli_query($conn, "SELECT * FROM db_generate_premi where traksi='$traksi' and no_io='$no_io' and 
    ( (month(tgl)='$bln1' and year(tgl)='$thn1') or (month(tgl)='$bln2' and year(tgl)='$thn2') )  ");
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
            'premi_batasan' => $r['premi_batasan'],
            'premi_dibayar' => $r['premi_dibayar'],
            'pending' => $r['pending']            
        ));
    }
    //echo json_encode($gent);
    $dayList = array('Sun' => 'Minggu', 'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu', 'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu');  
?>            
<table id="example3" class="table-hover table-bordered" width="100%">
    <thead class="text-uppercase bg-primary">
    <tr class="text-white bg-primary">
            <th class="text-white bg-primary" style="position:sticky;left:0;z-index:3;vertical-align:middle;text-align:center" rowspan="2">TGL</th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">HARI</th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="2">DRIVER</th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="10">TONASE JENIS ANGKUTAN (KILOGRAM)</th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="12">PEROLEHAN PREMI ANGKUTAN (RP)</th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" colspan="2">BATASAN PREMI</th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center" rowspan="2">PREMI<br>LEBIH<br>BATAS</th>
            <tr>            
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">NIK</th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center">NAMA</th>

            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">TBS NON BIN</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">TBS BIN</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">GDG-BMS</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">BMS-BLOK</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">JJK NON PRES</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">JJK PRES</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">LATERITE</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">BIBIT</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">LAINNYA</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">TOTAL</div></th>

            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">TBS NON BIN</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">TBS BIN</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">GDG-BMS</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">BMS-BLOK</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">JJK NON PRES</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">JJK PRES</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">LATERITE</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">BIBIT</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">LAINNYA</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">INSENTIF</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">CAPAI BASIS</div></th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px"><div class="a">TOTAL</div></th> 
            
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px">BATASAN<br>PREMI</th>
            <th class="text-white bg-primary" style="vertical-align:middle;text-align:center;font-size:12px">PREMI<br>DIBAYAR</th>
        </tr>
        </thead>
        <tbody>            
            <?php
            //A1=TBS NON BIN | A2=TBS BIN | B1=PUPUK GUDANG-BMS | B2=PUPUK BMS-BLOK | C1=JANGKOS NON PRESS | C2=JANGKOS PRESS | D1=LATERITE | E1=BIBIT | F=LAINNYA | F2=LAINNYA 5%
            $au1 = array('A1','A2','B1','B2','C1','C2','D1','E1','F');
            $au2 = array('A1','A2','B1','B2','C1','C2','D1','E1','F','H','O');
            $count1 = count($au1)-1;
            $count2 = count($au2)-1;
            $sum_premi_driver = $sum_premi_dibayar = $sum_pending =  0;
        
                $sum_premi = $sum_premi_driver = 0;
                foreach ($period as $date) {            
                    $tgl2 = $date->format("Y-m-d");
                    $bln2 = $date->format("m");
                    $thn2 = $date->format("Y");
                    $mg = mysqli_query($conn, "SELECT * FROM db_dt_kerja_minggu where tgl='$tgl2' "); 
                    if(mysqli_num_rows($mg)>0){$clr='red';}else{$clr='';} 
                    echo '<tr>';
                    echo '<td style="position:sticky;left:0;z-index:2;text-align:center;background:white;color:'.$clr.';white-space: nowrap;">'.date('d-m-Y', strtotime($tgl2)).'</td>';
                    echo '<td style="text-align:center;color:'.$clr.'">'.$dayList[date('D', strtotime($tgl2))].'</td>';
                    foreach($gent as $key=>$m){
                        if($m['traksi'] == $traksi && $m['tgl'] == $tgl2 && $m['no_io'] == $no_io){
                            $nik = $m['nik'];
                            $driver = $m['driver'];
                        }
                    }  
                    echo '<td style="text-align:center;white-space:nowrap;color:'.$clr.'">'.$nik.'</td>';    
                    echo '<td style="text-align:center;white-space:nowrap;color:'.$clr.'">'.$driver.'</td>';
                    $sum_konversi = 0;     
                    for($m1=0;$m1<=$count1;$m1++){
                        $konversi = 0;
                        foreach($gent as $key=>$m){
                            if($m['traksi'] == $traksi && $m['tgl'] == $tgl2 && $m['no_io'] == $no_io && $m['au'] == $au1[$m1]){
                                $konversi += $m['konversi'];
                            }
                        }
                        $sum_konversi += $konversi; 
                        if($konversi==0){$konversi='';}else{$konversi=number_format($konversi);}
                        echo '<td style="text-align:right;color:'.$clr.'">'.$konversi.'</td>';
                    }    
                    echo '<td style="text-align:right;font-weight:bold;color:'.$clr.'">'.number_format($sum_konversi).'</td>'; 
                    $sum_konversi = 0;                
                    for($m2=0;$m2<=$count2;$m2++){
                        $premi = 0;
                        foreach($gent as $key=>$m){
                            if($m['traksi'] == $traksi && $m['tgl'] == $tgl2 && $m['no_io'] == $no_io && $m['au'] == $au2[$m2]){
                                $premi += $m['total_premi_rp'];
                            }
                        }                        

                        $sum_premi += $premi;
                        if($premi==0){$premi='';}else{$premi=number_format($premi);}
                        echo '<td style="text-align:right;color:'.$clr.'">'.$premi.'</td>';
                    }

                    $total_premi_rp = $premi_batasan = $premi_dibayar = $pending = 0;
                    foreach($gent as $key=>$m){
                        if($m['traksi'] == $traksi && $m['tgl'] == $tgl2 &&  $m['no_io'] == $no_io && $m['au'] == 'P'){
                            $total_premi_rp += $m['total_premi_rp']; 
                            $premi_batasan += $m['premi_batasan']; 
                            $premi_dibayar += $m['premi_dibayar']; 
                            $pending += $m['pending']; 
                        }
                    } 
                    
                    if($total_premi_rp>$premi_batasan){$premi_batasan=number_format($premi_batasan);}else{$premi_batasan='';}                
                    ?>
                    <td style="text-align:right;font-weight:bold;color:<?php echo $clr ?>"><?php if($total_premi_rp == 0){echo '';}else{echo  number_format($total_premi_rp);} ?></td>
                    <td style="text-align:right;font-weight:bold;color:<?php echo $clr ?>"><?php echo $premi_batasan ?></td>
                    <td style="text-align:right;font-weight:bold;color:<?php echo $clr ?>"><?php if($premi_dibayar == 0){echo '';}else{echo  number_format($premi_dibayar);} ?></td>
                    <td style="text-align:right;font-weight:bold;color:<?php echo $clr ?>"><?php if($pending == 0){echo '';}else{echo  number_format($pending);} ?></td>     
                    </tr>
                    <?php $sum_premi_driver += $total_premi_rp; $sum_premi_dibayar += $premi_dibayar; $sum_pending += $pending; 
                } ?>

            <?php
            $au1 = array('A1','A2','B1','B2','C1','C2','D1','E1','F');
            $au2 = array('A1','A2','B1','B2','C1','C2','D1','E1','F','H','O');
            $count1 = count($au1)-1;
            $count2 = count($au2)-1;
                $sum_konversi = 0;
                echo '<tr>';
                echo '<td style="position:sticky;left:0;z-index:2;text-align:center;background:#C8FF91;white-space: nowrap;">TOTAL</td>';
                echo '<td style="text-align:center;background:#C8FF91"></td>';
                echo '<td style="text-align:center;background:#C8FF91"></td>';
                echo '<td style="text-align:center;background:#C8FF91"></td>';                    
                for($m1=0;$m1<=$count1;$m1++){
                    $konversi = 0;
                    foreach($gent as $key=>$m){
                        if($m['traksi'] == $traksi && $m['tgl'] >= $tmin && $m['tgl'] <= $tmax && $m['no_io'] == $no_io && $m['au'] == $au1[$m1]){
                            $konversi += $m['konversi'];
                        }
                    }
                    // $data1 = mysqli_query($conn, "SELECT sum(konversi) as konversi FROM db_generate_premi where 
                    // tgl BETWEEN '$tmin' and '$tmax' and no_io='$no_io' and angkutan_utama='$au1[$m1]' "); 
                    // while ($r1 = mysqli_fetch_array($data1)) { $konversi = $r1['konversi']; }
                    $sum_konversi += $konversi; 
                    if($konversi==0){$konversi='';}else{$konversi=number_format($konversi);}
                    echo '<td style="text-align:right;background:#C8FF91">'.$konversi.'</td>';
                }    
                echo '<td style="text-align:right;font-weight:bold;background:#C8FF91">'.number_format($sum_konversi).'</td>';                 
                for($m2=0;$m2<=$count2;$m2++){
                    $premi = 0;
                    foreach($gent as $key=>$m){
                        if($m['traksi'] == $traksi && $m['tgl'] >= $tmin && $m['tgl'] <= $tmax && $m['no_io'] == $no_io && $m['au'] == $au2[$m2]){
                            $premi += $m['total_premi_rp'];
                        }
                    }
                    // $data2 = mysqli_query($conn, "SELECT sum(total_premi_rp) as premi FROM db_generate_premi where 
                    // tgl BETWEEN '$tmin' and '$tmax' and no_io='$no_io' and angkutan_utama='$au2[$m2]' "); 
                    // while ($r2 = mysqli_fetch_array($data2)) { $premi = $r2['premi'];}                
                    if($premi==0){$premi='';}else{$premi=number_format($premi);}
                    echo '<td style="text-align:right;background:#C8FF91">'.$premi.'</td>';
                }
                echo '<td style="text-align:right;font-weight:bold;background:#C8FF91">'.number_format($sum_premi_driver).'</td>';
                echo '<td style="text-align:right;font-weight:bold;background:#C8FF91"></td>';
                echo '<td style="text-align:right;font-weight:bold;background:#C8FF91">'.number_format($sum_premi_dibayar).'</td>';
                echo '<td style="text-align:right;font-weight:bold;background:#C8FF91">'.number_format($sum_pending).'</td>';      
                ?>    
                </tr>        
        </tbody>
</table>
<style>
/* div {writing-mode: vertical-lr; border: solid black 0px;display: inline; transform: rotate(180deg);} */
div.a { text-orientation: mixed; word-break: break-all; height: 100px;
        writing-mode: vertical-lr; border: solid black 0px;display: inline; transform: rotate(180deg);}

/* th {
    vertical-align: bottom;
    text-align: center;
}

th span {
    -ms-writing-mode: tb-rl;
    -webkit-writing-mode: vertical-rl;
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    white-space: nowrap;
} */
</style>