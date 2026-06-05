<?php 
date_default_timezone_set('Asia/Jakarta');
$lhpp_host = "192.168.7.177"; 
$lhpp_user = "timoria"; 
$lhpp_pass = "Bumitama2023"; 
$lhpp_name = "lhpp";
$lhpp_port = "3306";
$conn_lhpp = mysqli_connect($lhpp_host, $lhpp_user, $lhpp_pass, $lhpp_name, $lhpp_port);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}

$conn_dashboard = mysqli_connect('localhost', 'root', '', 'doc_dashboard');
$hari_ini = date('Y-m-d');
if(isset($_POST['tanggal'])){
    $tgl_post = date('Y-m-d', strtotime($_POST['tanggal']));
}else{
    $tgl_post = date('Y-m-d', strtotime($hari_ini . ' - 1 days'));
}


$TGL = date('Y-m-d', strtotime($tgl_post));
$tgl_awal_tahun = date('Y-01-01', strtotime($tgl_post));
$tgl_mulai = date('Y-m-01', strtotime($tgl_post));
$tgl_sampai = date('Y-m-d', strtotime($tgl_post));
$today = (int)date('d', strtotime($tgl_post));
$tahun = date('Y', strtotime($tgl_post));
$bulan = (int)date('m', strtotime($tgl_post));
$t = 'tgl'.$today;


$period1 = new DatePeriod(new DateTime($tgl_awal_tahun), new DateInterval('P1D'), new DateTime($tgl_sampai.'+1 day'));  
$period2 = new DatePeriod(new DateTime($tgl_mulai), new DateInterval('P1D'), new DateTime($tgl_sampai.'+1 day'));

if($tahun > 2023){
    $attr_mill = array();
    $query_mill = mysqli_query($conn_dashboard, "SELECT 
        nama_region AS MILL, 
        rg AS REGION,
        ar AS AREA,
        lokasi AS LOKASI 
        FROM db_region where em='MILL' ");
    while ($r = mysqli_fetch_array($query_mill)) {
        array_push($attr_mill, array(
            'MILL' => $r['MILL'],
            'AREA' => $r['AREA'],
            'REGION' => $r['REGION'],
            'LOKASI' => $r['LOKASI'],
        ));
    }

    $arr_mill = array();
    $attr_unit = mysqli_query($conn_dashboard, "SELECT * FROM db_region where em='MILL' ");
    foreach($attr_unit as $key => $m){
        $arr_mill[] = $m['nama_region'];
    }
    $string_mill = "'" . implode("','", $arr_mill) . "'";

    $array_all_data = array();
    $menu7 = [
            'TBSINT_HI'   => ['d' =>  ['TBSI', 'TBS INTERNAL', 'Budget', 'Ton'] ],
            'TBSEKS_HI'   => ['d' =>  ['TBSE', 'TBS EKSTERNAL', 'Budget', 'Ton'] ],
            'CPO_HI'      => ['d' =>  ['CPOK', 'CPO', 'Budget', 'Ton'] ],
            'PK_HI'       => ['d' =>  ['KRNL', 'KERNEL', 'Budget', 'Ton'] ],
            'RSTN'        => ['d' =>  ['RSOL', 'RESTAN OLAH', 'Budget', 'Ton'] ],
        ];
    $menu8 = [
            'TBS OLAH'    => ['d' =>  ['TOLH', 'TBS OLAH', 'Budget', 'Ton'] ],
            'TBS TERIMA'  => ['d' =>  ['TBSM', 'TERIMA TBS', 'Budget', 'Ton'] ],
        ];
    $list = [
        'KALTENG' => [
            'REG1' => ['area' => [
                'Area_1' => 'GMKM', 
                'Area_2A' => 'BMKM'
            ]],
            'REG2' => ['area' => [
                'Area_3A' => 'PNBM', 
                'Area_3B' => 'KAGM', 
                'Area_4A' => 'SAGM', 
                'Area_4B' => 'SCMM'
            ]],
            'REG3' => ['area' => [
                'Area_5A' => 'KTWM', 
                'Area_5B' => 'LMDM', 
                'Area_5C' => 'TRYM'
            ]]
        ],
        'KALBAR' => [
            'REG4A' => ['area' => [
                'Area_6A' => 'KNDM', 
                'Area_6B' => 'MSJM'
            ]],
            'REG4B' => ['area' => [
                'Area_7A' => 'PRYM', 
                'Area_7B' => 'SRSM'
            ]],
            'REG5' => ['area' => [
                'Area_8A' => 'BTJM', 
                'Area_8B' => 'BJYM'
            ]],
            'REG7' => ['area' => [
                'Area_10' => 'BBNM'
            ]],
        ],
        'RIAU' => [
            'REG6' => ['area' => [
                'Area_9' => 'SDMM'
            ]],
        ],
    ];
    $query_bgt = mysqli_query($conn_lhpp,"SELECT 
        a.MILLCODE as MILL,
        a.FMONTH as BLN,
        a.TBSINT_HI,
        a.TBSEKS_HI,
        a.CPO_HI,
        a.PK_HI,
        a.JAM_HI 
        FROM t_budget a where a.FYEAR='$tahun' and a.FMONTH='$bulan' ");
        
    //===================================BUDGET MILL
    $sebaran_harian = mysqli_query($conn_lhpp,"SELECT * FROM t_hke_daily where lyear='$tahun' and fmonth='$bulan' ");
    $kapasitas = mysqli_query($conn_lhpp, "SELECT MILLCODE AS MILL, KAPASITAS_TERPASANG FROM t_mill_profile a where a.FYEAR='$tahun' and a.FMONTH='$bulan' "); 
    // $max_sd = mysqli_query($conn_lhpp,"SELECT max(sdhi) as sdhi FROM t_hke_daily where lyear='$tahun' and fmonth='$bulan' ");
    // foreach($max_sd as $dr => $s){
    //     $hke_sd_bagi_budget = $s['sdhi'];
    // }
    foreach($attr_mill as $key => $row){
        foreach($menu7 as $key1 => $v){
            foreach($v as $dat2){
                $hasil = $hasil2 = 0;
                foreach($query_bgt as $key3 => $r){ 
                    if($r['MILL'] == $row['MILL'] && $key1 != 'RSTN'){
                        $hasil = $r[$key1];
                    }
                }
                $tph = 0;
                foreach($kapasitas as $key3 => $n){
                    if($n['MILL'] == $row['MILL']){
                        $tph = $n['KAPASITAS_TERPASANG']/1000;   
                    }
                }
                
                var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] );
                foreach($sebaran_harian as $nn => $x2){
                    $t2 = 'tgl'.$x2['fdate'];
                    $rsol = ($x2['hi'] == 0) ? 0 : 5*$tph;
                    $hasil2 = ($x2['hi'] == 0) ? 0 : $hasil; //*$hke_sd_bagi_budget;
                    // if($x2['hi'] == 1){
                        if($key1 == 'RSTN'){                            
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$row[MILL]',  
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t2='$rsol' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t2='$rsol'
                            ");
                        }else{                            
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$row[MILL]',  
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t2='$hasil2' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t2='$hasil2'
                            ");
                        }
                    // }
                }
            }
        }     
    }
    foreach($attr_mill as $key => $row){
        foreach($menu8 as $key1 => $v){
            foreach($v as $dat2){
                $hasil = $hasil2 = 0;
                foreach($query_bgt as $key3 => $r){ 
                    if($r['MILL'] == $row['MILL']){
                        $hasil = ($r['TBSINT_HI']+$r['TBSEKS_HI']);
                    }
                }
                $hasil2 = $hasil; //*$hke_sd_bagi_budget;
                var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] );
                foreach($sebaran_harian as $nn => $x2){
                    $t2 = 'tgl'.$x2['fdate'];
                    if($x2['hi'] == 1){
                        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$row[MILL]',  
                            id_area='$row[AREA]', 
                            id_region='$row[REGION]', 
                            id_lokasi='$row[LOKASI]', 
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t2='$hasil2' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='$row[AREA]', 
                            id_region='$row[REGION]', 
                            id_lokasi='$row[LOKASI]', 
                            $t2='$hasil2'
                        ");
                    }
                }
            }
        }     
    }
}
?>