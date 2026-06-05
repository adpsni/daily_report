<?php 
date_default_timezone_set('Asia/Jakarta');
$lhpp_host = "192.168.7.177"; 
$lhpp_user = "timoria"; 
$lhpp_pass = "Bumitama2023"; 
$lhpp_name = "lhpp";
$lhpp_port = "3306";
$conn_lhpp = mysqli_connect($lhpp_host, $lhpp_user, $lhpp_pass, $lhpp_name, $lhpp_port);
if(mysqli_connect_errno()){echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}//else{ echo 'Connect';} 

$conn_dashboard = mysqli_connect('localhost', 'root', '', 'doc_dashboard');

if(isset($_POST['tanggal'])){
    $tgl_post = date('Y-m-d', strtotime($_POST['tanggal']));
}else{
    $tgl_post = date('Y-m-d');
}


$TGL = date('Y-m-d', strtotime($tgl_post));
$tgl_awal_tahun = date('Y-01-01', strtotime($tgl_post));
$tgl_mulai = date('Y-m-01', strtotime($tgl_post));
$tgl_sampai = date('Y-m-d', strtotime($tgl_post));
$today = (int)date('d', strtotime($tgl_post));
$tahun = date('Y', strtotime($tgl_post));
$bulan = (int)date('m', strtotime($tgl_post));
$t = 'tgl'.$today;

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

    $sum_data1 = mysqli_query($conn_lhpp,"SELECT 
        a.TANGGAL AS TGL,
        MONTH(a.TANGGAL) AS BLN,
        a.MILLCODE as MILL,
        a.TBS_OLAH as TBS_OLAH,
        b.HSL_CPO as HSL_CPO,
        c.HSL_KER as HSL_KER
        FROM t_buah_msk_diolah          a
        LEFT JOIN t_hasilmutu_cpo       b ON a.TANGGAL=b.TANGGAL AND a.MILLCODE=b.MILLCODE
        LEFT JOIN t_hasilmutu_kernel    c ON a.TANGGAL=c.TANGGAL AND a.MILLCODE=c.MILLCODE
        WHERE a.TANGGAL between '$tgl_awal_tahun' AND '$tgl_sampai'
        AND a.MILLCODE IN ($string_mill)
        ");
    //============================================= OER & KER PER MILL
    $data_oer_ker = array();
    foreach($attr_mill as $key => $row){
        $tbs_olah = $cpo = $kkr = $oer = $ker = 0;             
        foreach($sum_data1 as $key3 => $r){ 
            if($r['TGL'] == $TGL && $r['MILL'] == $row['MILL']){
                $tbs_olah = $r['TBS_OLAH']/1000;
                $cpo = $r['HSL_CPO']/1000;
                $kkr = $r['HSL_KER']/1000;
                $oer = ($cpo == 0 || $tbs_olah == 0) ? 0 : ($cpo/$tbs_olah)*100;
                $ker = ($kkr == 0 || $tbs_olah == 0) ? 0 : ($kkr/$tbs_olah)*100;
                array_push($data_oer_ker, array(
                    'MILL' => $row['MILL'],
                    'LOKASI' => $row['LOKASI'],
                    'REGION' => $row['REGION'],
                    'AREA' => $row['AREA'],
                    'TBS_OLAH' => $r['TBS_OLAH'],
                    'HSL_CPO' => $r['HSL_CPO'],
                    'HSL_KER' => $r['HSL_KER'],
                ));
            }
        }

        var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $oer . ' | ' . $ker );
        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
            tahun='$tahun', 
            periode='$bulan', 
            mill='$row[MILL]', 
            id_area='$row[AREA]', 
            id_region='$row[REGION]', 
            id_lokasi='$row[LOKASI]',
            ket='Aktual',
            id_detail='OER1', 
            detail='OER %', 
            $t='$oer' 
            ON DUPLICATE KEY UPDATE
            detail='OER %', 
            id_area='$row[AREA]', 
            id_region='$row[REGION]', 
            id_lokasi='$row[LOKASI]',
            $t='$oer'
        ");
        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
            tahun='$tahun', 
            periode='$bulan', 
            mill='$row[MILL]', 
            id_area='$row[AREA]', 
            id_region='$row[REGION]', 
            id_lokasi='$row[LOKASI]',
            ket='Aktual',
            id_detail='KER1', 
            detail='KER %', 
            $t='$ker' 
            ON DUPLICATE KEY UPDATE
            detail='KER %', 
            id_area='$row[AREA]', 
            id_region='$row[REGION]', 
            id_lokasi='$row[LOKASI]',
            $t='$ker'
        ");    
    }

    // ================================ OER & KER LOKASI    
    foreach($list as $key => $lokasi){
        $tbs_olah = $cpo = $kkr = $oer = $ker = 0;           
        foreach($data_oer_ker as $key3 => $r) {
            $x1 = '';
            foreach($attr_mill as $key4 => $x){
                if($x['MILL'] == $r['MILL']){
                    $x1 = $x['LOKASI'];
                }                        
            }
            if($key == $x1){
                $tbs_olah += $r['TBS_OLAH']/1000;
                $cpo += $r['HSL_CPO']/1000;
                $kkr += $r['HSL_KER']/1000;
            }
        }
        $oer = ($cpo == 0 || $tbs_olah == 0) ? 0 : ($cpo/$tbs_olah)*100;
        $ker = ($kkr == 0 || $tbs_olah == 0) ? 0 : ($kkr/$tbs_olah)*100;
        var_dump('Get : ' . $TGL . ' => ' .$key . ' => ' . $oer . ' | ' . $ker );
        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
            tahun='$tahun', 
            periode='$bulan', 
            mill='$key', 
            id_area='', 
            id_region='', 
            id_lokasi='',
            ket='Aktual',
            id_detail='OER1', 
            detail='OER %', 
            $t='$oer' 
            ON DUPLICATE KEY UPDATE
            detail='OER %', 
            id_area='', 
            id_region='', 
            id_lokasi='',
            $t='$oer'
        ");
        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
            tahun='$tahun', 
            periode='$bulan', 
            mill='$key', 
            id_area='', 
            id_region='', 
            id_lokasi='',
            ket='Aktual',
            id_detail='KER1', 
            detail='KER %', 
            $t='$ker' 
            ON DUPLICATE KEY UPDATE
            detail='KER %', 
            id_area='', 
            id_region='', 
            id_lokasi='',
            $t='$ker'
        ");     
    }
    
    //================================ OER & KER REGION
    foreach($list as $key => $lokasi){ // $key = lokasi        
        foreach($lokasi as $key3 => $region){ // $key3 = region
            $tbs_olah = $cpo = $kkr = $oer = $ker = 0;             
            foreach($data_oer_ker as $key7 => $r) {
                $x1 = '';
                foreach($attr_mill as $key4 => $x){
                    if($x['MILL'] == $r['MILL']){
                        $x1 = $x['REGION'];
                    }                        
                }
                if($key3 == $x1){
                    $tbs_olah += $r['TBS_OLAH']/1000;
                    $cpo += $r['HSL_CPO']/1000;
                    $kkr += $r['HSL_KER']/1000;
                }
            }
            $oer = ($cpo == 0 || $tbs_olah == 0) ? 0 : ($cpo/$tbs_olah)*100;
            $ker = ($kkr == 0 || $tbs_olah == 0) ? 0 : ($kkr/$tbs_olah)*100;
            var_dump('Get : ' . $TGL . ' => ' .$key3 . ' => ' . $oer . ' | ' . $ker );
            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                tahun='$tahun', 
                periode='$bulan', 
                mill='$key3', 
                id_area='', 
                id_region='', 
                id_lokasi='',
                ket='Aktual',
                id_detail='OER1', 
                detail='OER %', 
                $t='$oer' 
                ON DUPLICATE KEY UPDATE
                detail='OER %', 
                id_area='', 
                id_region='', 
                id_lokasi='',
                $t='$oer'
            ");
            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                tahun='$tahun', 
                periode='$bulan', 
                mill='$key3', 
                id_area='', 
                id_region='', 
                id_lokasi='',
                ket='Aktual',
                id_detail='KER1', 
                detail='KER %', 
                $t='$ker' 
                ON DUPLICATE KEY UPDATE
                detail='KER %', 
                id_area='', 
                id_region='', 
                id_lokasi='',
                $t='$ker'
            ");
        }            
    }
    
    //================================ OER & KER AREA
    foreach($list as $key => $lokasi){ // $key = lokasi
        foreach($lokasi as $key1 => $region){ // $key1 = region            
            foreach($region['area'] as $key2 => $mill){ //$key2 = area 
                $tbs_olah = $cpo = $kkr = $oer = $ker = 0;           
                foreach($data_oer_ker as $key3 => $r) {
                    $x1 = '';
                    foreach($attr_mill as $key4 => $x){
                        if($x['MILL'] == $r['MILL']){
                            $x1 = $x['AREA'];
                        }                        
                    }
                    if($key2 == $x1){
                        $tbs_olah += $r['TBS_OLAH']/1000;
                        $cpo += $r['HSL_CPO']/1000;
                        $kkr += $r['HSL_KER']/1000;
                    }
                }
                $oer = ($cpo == 0 || $tbs_olah == 0) ? 0 : ($cpo/$tbs_olah)*100;
                $ker = ($kkr == 0 || $tbs_olah == 0) ? 0 : ($kkr/$tbs_olah)*100;
                var_dump('Get : ' . $TGL . ' => ' .$key2 . ' => ' . $oer . ' | ' . $ker );
                $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                    tahun='$tahun', 
                    periode='$bulan', 
                    mill='$key2', 
                    id_area='', 
                    id_region='', 
                    id_lokasi='',
                    ket='Aktual',
                    id_detail='OER1', 
                    detail='OER %', 
                    $t='$oer' 
                    ON DUPLICATE KEY UPDATE
                    detail='OER %', 
                    id_area='', 
                    id_region='', 
                    id_lokasi='',
                    $t='$oer'
                ");
                $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                    tahun='$tahun', 
                    periode='$bulan', 
                    mill='$key2', 
                    id_area='', 
                    id_region='', 
                    id_lokasi='',
                    ket='Aktual',
                    id_detail='KER1', 
                    detail='KER %', 
                    $t='$ker' 
                    ON DUPLICATE KEY UPDATE
                    detail='KER %', 
                    id_area='', 
                    id_region='', 
                    id_lokasi='',
                    $t='$ker'
                ");
            }
        }            
    }

    //================================ OER & KER BGA
    $tbs_olah = $cpo = $kkr = $oer = $ker = 0;
    foreach($data_oer_ker as $key => $r) {
        $tbs_olah += $r['TBS_OLAH']/1000;
        $cpo += $r['HSL_CPO']/1000;
        $kkr += $r['HSL_KER']/1000;
    }
    $oer = ($cpo == 0 || $tbs_olah == 0) ? 0 : ($cpo/$tbs_olah)*100;
    $ker = ($kkr == 0 || $tbs_olah == 0) ? 0 : ($kkr/$tbs_olah)*100;
    var_dump('Get : ' . $TGL . ' => BGA => ' . $oer . ' | ' . $ker );
    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
        tahun='$tahun', 
        periode='$bulan', 
        mill='BGA', 
        id_area='', 
        id_region='', 
        id_lokasi='',
        ket='Aktual',
        id_detail='OER1', 
        detail='OER %', 
        $t='$oer' 
        ON DUPLICATE KEY UPDATE
        detail='OER %', 
        id_area='', 
        id_region='', 
        id_lokasi='',
        $t='$oer'
    ");
    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
        tahun='$tahun', 
        periode='$bulan', 
        mill='BGA', 
        id_area='', 
        id_region='', 
        id_lokasi='',
        ket='Aktual',
        id_detail='KER1', 
        detail='KER %', 
        $t='$ker' 
        ON DUPLICATE KEY UPDATE
        detail='KER %', 
        id_area='', 
        id_region='', 
        id_lokasi='',
        $t='$ker'
    ");
}
?>