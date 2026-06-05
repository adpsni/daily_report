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
$hari_ini = date('Y-m-d');
if(isset($_POST['tanggal'])){
    $tgl_post = date('Y-m-d', strtotime($_POST['tanggal']));
}else{
    $tgl_post = date('Y-m-d', strtotime($hari_ini . ' - 1 days'));
}

// $y1 = date('Y-m-d', strtotime($tgl_post));
// $y2 = date('Y-m-d', strtotime($tgl_post . ' - 1 days'));
// $y3 = date('Y-m-d', strtotime($tgl_post . ' - 2 days'));
// $dtgl = array($y1, $y2, $y3);
// foreach ($dtgl as $key => $date_loop) {
// }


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
    $menu1 = [
        'TBS_INT'       => ['d' => ['TBSI', 'TBS INTERNAL', 'Aktual', 'Ton'] ],
        'TBS_EKS'       => ['d' => ['TBSE', 'TBS EKSTERNAL', 'Aktual', 'Ton'] ],
        'TBS_OLAH'      => ['d' => ['TOLH', 'TBS OLAH', 'Aktual', 'Ton'] ],
        'HSL_CPO'       => ['d' => ['CPOK', 'CPO', 'Aktual', 'Ton'] ],
        'HSL_KER'       => ['d' => ['KRNL', 'KERNEL', 'Aktual', 'Ton'] ],
        'JAM_OLAH'      => ['d' => ['JAMO', 'JAM OLAH', 'Aktual', 'Jam'] ],
        'HARI_OLAH'     => ['d' => ['HROL', 'HARI OLAH', 'Aktual', 'Hari'] ],
        'RESTAN_OLAH'   => ['d' => ['RSOL', 'RESTAN', 'Aktual', 'Ton'] ],
        'TBS_MSK'       => ['d' => ['TBSM', 'TERIMA TBS', 'Aktual', 'Ton'] ],
        ];
    $menu2 = [
            'KRM_CPO' => ['d' => ['MKSK', 'PENGIRIMAN CPO', 'Aktual', 'Ton'] ],
        ];
    $menu3 = [
            'KRM_KER' => ['d' => ['IKSK', 'PENGIRIMAN PK', 'Aktual', 'Ton'] ],
        ];
    $menu4 = [
            'Utilitas'      => [['UTLI', 'UTILITAS HI', 'Aktual', '%'], ['UTLD', 'UTILITAS SDHI', 'Aktual', '%'], ['UTLB', 'UTILITAS SDBI', 'Aktual', '%']],
            'CPO FFA'       => [['CPIF', 'CPO HI FFA', 'Aktual', '%'], ['CPDF', 'CPO SDHI FFA', 'Aktual', '%'] ,['CPSF', 'CPO SDBI FFA', 'Aktual', '%']],
            'CPO MOIST'     => [['CPIM', 'CPO HI MOIST', 'Aktual', '%'], ['CPDM', 'CPO SDHI MOIST', 'Aktual', '%'] ,['CPSM', 'CPO SDBI MOIST', 'Aktual', '%']],
            'CPO DIRT'      => [['CPID', 'CPO HI DIRT', 'Aktual', '%'], ['CPDD', 'CPO SDHI DIRT', 'Aktual', '%'] ,['CPSD', 'CPO SDBI DIRT', 'Aktual', '%']],
            'KER FFA'       => [['KRIF', 'KER HI FFA', 'Aktual', '%'], ['KRDF', 'KER SDHI FFA', 'Aktual', '%'] ,['KRBF', 'KER SDBI FFA', 'Aktual', '%']],
            'KER MOIST'     => [['KRIM', 'KER HI MOIST', 'Aktual', '%'], ['KRDM', 'KER SDHI MOIST', 'Aktual', '%'] ,['KRBM', 'KER SDBI MOIST', 'Aktual', '%']],
            'KER DIRT'      => [['KRID', 'KER HI DIRT', 'Aktual', '%'], ['KRDD', 'KER SDHI DIRT', 'Aktual', '%'] ,['KRBD', 'KER SDBI DIRT', 'Aktual', '%']],
            'Oil Losses'    => [
                ['CILF', 'CPO OIL HI Fruit Losess', 'Aktual', '%'],
                ['CDLF', 'CPO OIL SDHI Fruit Losess', 'Aktual', '%'],
                ['CBLF', 'CPO OIL SDBI Fruit Losess', 'Aktual', '%'],

                ['CIEB', 'CPO OIL HI Empty Bunch', 'Aktual', '%'],
                ['CDEB', 'CPO OIL SDHI Empty Bunch', 'Aktual', '%'],
                ['CBEB', 'CPO OIL SDBI Empty Bunch', 'Aktual', '%'],

                ['CIPC', 'CPO OIL HI Press Cake Fibre', 'Aktual', '%'],
                ['CDPC', 'CPO OIL SDHI Press Cake Fibre', 'Aktual', '%'],
                ['CBPC', 'CPO OIL SDBI Press Cake Fibre', 'Aktual', '%'],

                ['CINT', 'CPO OIL HI Nut', 'Aktual', '%'],
                ['CDNT', 'CPO OIL SDHI Nut', 'Aktual', '%'],
                ['CBNT', 'CPO OIL SDBI Nut', 'Aktual', '%'],

                ['CIFE', 'CPO OIL HI Final Effluent', 'Aktual', '%'],
                ['CDFE', 'CPO OIL SDHI Final Effluent', 'Aktual', '%'],
                ['CBFE', 'CPO OIL SDBI Final Effluent', 'Aktual', '%'],

                ['CITT', 'CPO OIL HI Total', 'Aktual', '%'],
                ['CDTT', 'CPO OIL SDHI Total', 'Aktual', '%'],
                ['CBTT', 'CPO OIL SDBI Total', 'Aktual', '%'],                
            ],
            'Kernel Losses' => [
                ['KILF', 'KER OIL HI Fruit Losess', 'Aktual', '%'],
                ['KDLF', 'KER OIL SDHI Fruit Losess', 'Aktual', '%'],
                ['KBLF', 'KER OIL SDBI Fruit Losess', 'Aktual', '%'],

                ['KICF', 'KER OIL HI Cyclone Fibre', 'Aktual', '%'],
                ['KDCF', 'KER OIL SDHI Cyclone Fibre', 'Aktual', '%'],
                ['KBCF', 'KER OIL SDBI Cyclone Fibre', 'Aktual', '%'],

                ['KILT', 'KER OIL HI LTDS', 'Aktual', '%'],
                ['KDLT', 'KER OIL SDHI LTDS', 'Aktual', '%'],
                ['KBLT', 'KER OIL SDBI LTDS', 'Aktual', '%'],

                ['KICB', 'KER OIL HI Claybath', 'Aktual', '%'],
                ['KDCB', 'KER OIL SDHI Claybath', 'Aktual', '%'],
                ['KBCB', 'KER OIL SDBI Claybath', 'Aktual', '%'],

                ['KITT', 'KER OIL HI Total', 'Aktual', '%'],
                ['KDTT', 'KER OIL SDHI Total', 'Aktual', '%'],
                ['KBTT', 'KER OIL SDBI Total', 'Aktual', '%'],
            ],
            'Stock CPO'     => [['SINT', 'STOCK INSPEC TON', 'Aktual', 'Ton'], ['SOTT', 'STOCK OUTSPEC TON', 'Aktual', 'Ton']], // = 

        ];
    $menu5 = [
            'TPH_ACT'    => [
                ['TPHI', 'TPH HI', 'Aktual', '%'],
                ['TPHD', 'TPH SDHI', 'Aktual', '%'],
                ['TPHB', 'TPH SDBI', 'Aktual', '%'],            
            ],
            'Kernel Losses' => [
                ['KILF', 'KER OIL HI Fruit Losess', 'Aktual', '%'],
                ['KDLF', 'KER OIL SDHI Fruit Losess', 'Aktual', '%'],
                ['KBLF', 'KER OIL SDBI Fruit Losess', 'Aktual', '%'],
            ],

        ];
    $menu6 = [
            'STOK CPO PER STORAGE'    => [
                ['CPT1', 'CPO TON ST01', 'Aktual', 'Ton'],
                ['CPF1', 'CPO FFA ST01', 'Aktual', '%'],
                ['CPT2', 'CPO TON ST02', 'Aktual', 'Ton'],
                ['CPF2', 'CPO FFA ST02', 'Aktual', '%'],
                ['CPT3', 'CPO TON ST03', 'Aktual', 'Ton'],
                ['CPF3', 'CPO FFA ST03', 'Aktual', '%'],
                ['CPT4', 'CPO TON ST04', 'Aktual', 'Ton'],
                ['CPF4', 'CPO FFA ST04', 'Aktual', '%'],
                ['CPT5', 'CPO TON ST05', 'Aktual', 'Ton'],
                ['CPF5', 'CPO FFA ST05', 'Aktual', '%'],          
            ],
            'STOK KERNEL'    => [
                ['KSTT', 'KER STOCK TON', 'Aktual', 'Ton'],
                ['KSTF', 'KER STOCK FFA', 'Aktual', '%'],
                ['KSTM', 'KER STOCK MOIST', 'Aktual', 'Ton'],
                ['KSTD', 'KER STOCK DIRT', 'Aktual', '%'],        
            ],

        ];
    $menu7 = [
            'TBSINT_HI'   => ['d' =>  ['TBSI', 'TBS INTERNAL', 'Budget', 'Ton'] ],
            'TBSEKS_HI'   => ['d' =>  ['TBSE', 'TBS EKSTERNAL', 'Budget', 'Ton'] ],
            'CPO_HI'      => ['d' =>  ['CPOK', 'CPO', 'Budget', 'Ton'] ],
            'PK_HI'       => ['d' =>  ['KRNL', 'KERNEL', 'Budget', 'Ton'] ],
            'RSTN'          => ['d' =>  ['RSOL', 'RESTAN OLAH', 'Budget', 'Ton'] ],
        ];
    $menu8 = [
            'TBS OLAH'      => ['d' =>  ['TOLH', 'TBS OLAH', 'Budget', 'Ton'] ],
            'TBS TERIMA'    => ['d' =>  ['TBSM', 'TERIMA TBS', 'Budget', 'Ton'] ],
        ];
    $kapasitas = mysqli_query($conn_lhpp, "SELECT MILLCODE AS MILL, KAPASITAS_TERPASANG FROM t_mill_profile a where a.FYEAR='$tahun' and a.FMONTH='$bulan' "); 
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
    $query_hke = mysqli_query($conn_lhpp,"SELECT * FROM t_hke_daily where lyear='$tahun' and fmonth='$bulan' and fdate='$today' ");
    $query_bgt = mysqli_query($conn_lhpp,"SELECT 
        a.MILLCODE as MILL,
        a.FMONTH as BLN,
        a.TBSINT_HI,
        a.TBSEKS_HI,
        a.CPO_HI,
        a.PK_HI,
        a.JAM_HI 
        FROM t_budget a where a.FYEAR='$tahun' and a.FMONTH='$bulan' ");
    $sum_data1 = mysqli_query($conn_lhpp,"SELECT 
        a.TANGGAL AS TGL,
        MONTH(a.TANGGAL) AS BLN,
        a.MILLCODE as MILL,
        a.TBS_INT as TBS_INT,
        a.TBS_EKS as TBS_EKS,
        a.TBS_MSK as TBS_MSK,
        a.TOT_TBS as TOT_TBS,
        a.TBS_OLAH as TBS_OLAH,
        a.REST_HI as RESTAN_OLAH,
        a.JLH_JAM_OLAH as JAM_OLAH,
        a.HR_OLAH as HARI_OLAH,
        b.HSL_CPO as HSL_CPO,
        c.HSL_KER as HSL_KER,
        if(a.TBS_OLAH = 0 or a.JLH_JAM_OLAH = 0, 0, a.TBS_OLAH/a.JLH_JAM_OLAH/1000) as TPH_ACT
        FROM t_buah_msk_diolah          a
        LEFT JOIN t_hasilmutu_cpo       b ON a.TANGGAL=b.TANGGAL AND a.MILLCODE=b.MILLCODE
        LEFT JOIN t_hasilmutu_kernel    c ON a.TANGGAL=c.TANGGAL AND a.MILLCODE=c.MILLCODE
        WHERE a.TANGGAL between '$tgl_awal_tahun' AND '$tgl_sampai'
        AND a.MILLCODE IN ($string_mill)
        ");
        //=============================================
        foreach($query_hke as $key2 => $m2){
            $day_hi = $m2['hi'];
            $day_sd = $m2['sdhi'];
            $day_sb = $m2['sdbi'];
        }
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
    //=============================================
    foreach($attr_mill as $key => $row){
        foreach($menu1 as $key1 => $v){
            foreach($v as $key2){ 
                $hasil = 0;                
                foreach($sum_data1 as $key3 => $r){ 
                    if($r['TGL'] == $TGL && $r['MILL'] == $row['MILL']){
                        if($key1 == 'JAM_OLAH' || $key1 == 'HARI_OLAH'){
                            $hasil = $r[$key1];
                        }else{
                            $hasil = $r[$key1]/1000;
                        }                        
                    }
                }
                var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $key2[1] . ' => ' . $hasil );
                $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                    tahun='$tahun', 
                    periode='$bulan', 
                    mill='$row[MILL]', 
                    id_area='$row[AREA]', 
                    id_region='$row[REGION]', 
                    id_lokasi='$row[LOKASI]',
                    ket='$key2[2]',
                    id_detail='$key2[0]', 
                    detail='$key2[1]', 
                    $t='$hasil' 
                    ON DUPLICATE KEY UPDATE
                    detail='$key2[1]', 
                    id_area='$row[AREA]', 
                    id_region='$row[REGION]', 
                    id_lokasi='$row[LOKASI]',
                    $t='$hasil'
                ");
            }
        }     
    }
    //============================================= THROUGHPUT (TON/HOUR)
    foreach($attr_mill as $key => $row){
        $olah_hi= $olah_sd = $olah_sb = 0;
        $jam_hi= $jam_sd = $jam_sb = 0;                
        foreach($sum_data1 as $key3 => $r){ 
            if($r['TGL'] == $TGL && $r['MILL'] == $row['MILL']){
                $olah_hi = $r['TBS_OLAH'];
                $jam_hi = $r['JAM_OLAH'];
            }
            if($r['TGL'] >= $tgl_mulai && $r['TGL'] <= $tgl_sampai && $r['MILL'] == $row['MILL']){
                $olah_sd += $r['TBS_OLAH'];
                $jam_sd += $r['JAM_OLAH'];
            }
            if($r['TGL'] <= $tgl_sampai && $r['MILL'] == $row['MILL']){
                $olah_sb += $r['TBS_OLAH'];
                $jam_sb += $r['JAM_OLAH'];
            }
        }
        $tph_hi = ($olah_hi == 0 || $jam_hi == 0) ? 0 : ($olah_hi/1000)/$jam_hi;
        $tph_sd = ($olah_sd == 0 || $jam_sd == 0) ? 0 : ($olah_sd/1000)/$jam_sd;
        $tph_sb = ($olah_sb == 0 || $jam_sb == 0) ? 0 : ($olah_sb/1000)/$jam_sb;
        foreach($menu5 as $key1 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key1 == 'TPH_ACT'){
                    if($x == 1){
                        $hasil = $tph_hi;
                    }else if($x == 2){
                        $hasil = $tph_sd;
                    }else if($x == 3){
                        $hasil = $tph_sb;
                    }
                    var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='$row[AREA]', 
                        id_region='$row[REGION]', 
                        id_lokasi='$row[LOKASI]',
                        $t='$hasil'
                    ");
                }        
            }
        }  
    }
    //============================================================================================ PENGIRIMAN CPO
    $sum_data2 = mysqli_query($conn_lhpp,"SELECT 
        a.TANGGAL AS TGL,
        MONTH(a.TANGGAL) AS BLN,
        a.MILLCODE as MILL,
        a.PENGIRIMAN as KRM_CPO
        FROM t_stock_cpo_storage a
        WHERE a.TANGGAL between '$tgl_awal_tahun' AND '$tgl_sampai'
        AND a.MILLCODE IN ($string_mill)
    ");

    foreach($attr_mill as $key => $row){
        foreach($menu2 as $key1 => $v){
            foreach($v as $key2){ 
                $hasil = 0;
                foreach($sum_data2 as $key3 => $r){ 
                    if($r['TGL'] == $TGL && $r['MILL'] == $row['MILL']){
                        $hasil = $r[$key1]/1000;
                    }
                }
                var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $key2[1] . ' => ' . $hasil );
                $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                    tahun='$tahun', 
                    periode='$bulan', 
                    mill='$row[MILL]', 
                    id_area='$row[AREA]', 
                    id_region='$row[REGION]', 
                    id_lokasi='$row[LOKASI]',
                    ket='$key2[2]',
                    id_detail='$key2[0]', 
                    detail='$key2[1]', 
                    $t='$hasil' 
                    ON DUPLICATE KEY UPDATE
                    detail='$key2[1]', 
                    id_area='$row[AREA]', 
                    id_region='$row[REGION]', 
                    id_lokasi='$row[LOKASI]',
                    $t='$hasil'
                ");
            }
        }     
    }
    //============================================================================================ PENGIRIMAN KERNEL
    $cek = 0;
    $sum_data3 = mysqli_query($conn_lhpp,"SELECT 
        a.TANGGAL AS TGL,
        MONTH(a.TANGGAL) AS BULAN,
        a.MILLCODE as MILL,
        a.PENGIRIMAN as KRM_KER
        FROM t_stock_pk_silo_mstr a
        WHERE a.TANGGAL between '$tgl_awal_tahun' AND '$tgl_sampai'
        AND a.MILLCODE IN ($string_mill)
    ");

    foreach($attr_mill as $key => $row){
        foreach($menu3 as $key1 => $v){
            foreach($v as $key2){ 
                $hasil = 0;
                foreach($sum_data3 as $key3 => $r){ 
                    if($r['TGL'] == $TGL && $r['MILL'] == $row['MILL']){
                        $hasil = $r[$key1]/1000;
                    }
                }
                var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $key2[1] . ' => ' . $hasil );
                $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                    tahun='$tahun', 
                    periode='$bulan', 
                    mill='$row[MILL]', 
                    id_area='$row[AREA]', 
                    id_region='$row[REGION]', 
                    id_lokasi='$row[LOKASI]',
                    ket='$key2[2]',
                    id_detail='$key2[0]', 
                    detail='$key2[1]', 
                    $t='$hasil' 
                    ON DUPLICATE KEY UPDATE
                    detail='$key2[1]', 
                    id_area='$row[AREA]', 
                    id_region='$row[REGION]', 
                    id_lokasi='$row[LOKASI]',
                    $t='$hasil'
                ");
            }
        }     
    }
    //============================================================================================ STOK CPO & PK
    $stock_cpo = mysqli_query($conn_lhpp, "SELECT 
        a.MILLCODE as MILL,
        a.TANGGAL as TGL,
        a.STORAGE_NO,
        a.PENGIRIMAN,
        a.STCK_HI,
        a.FFA,
        a.MOIST,
        a.DIRT,
        a.DOBI,
        a.BETA_CRTN
        FROM t_stock_cpo_storage a
        where a.TANGGAL='$tgl_sampai'
        order by a.TANGGAL ASC 
    ");

    foreach($attr_mill as $key => $row){
        $krm_st1 = $krm_st2 = $krm_st3 = $krm_st4 = $krm_st5 = 0;
        $st1_stk = $st2_stk = $st3_stk = $st4_stk = $st5_stk = 0;
        $st1_ffa = $st2_ffa = $st3_ffa = $st4_ffa = $st5_ffa = 0;
        $st1_mst = $st2_mst = $st3_mst = $st4_mst = $st5_mst = 0;
        $st1_dir = $st2_dir = $st3_dir = $st4_dir = $st5_dir = 0;
        $st1_dbi = $st2_dbi = $st3_dbi = $st4_dbi = $st5_dbi = 0;
        $st1_btc = $st2_btc = $st3_btc = $st4_btc = $st5_btc = 0;
        $bk1_stk = $bk1_ffa = $bk1_mst = $bk1_dir = $bk1_dbi = $bk1_btc = 0;
        $krm_tdy = $stk_tdy = 0;
        foreach($stock_cpo as $key1 => $m1){
            if($m1['TGL'] == $TGL){
                if($m1['MILL'] == $row['MILL'] && $m1['STORAGE_NO'] == 'ST01'){
                    $krm_st1 = $m1['PENGIRIMAN'];
                    $st1_stk = $m1['STCK_HI'];
                    $st1_ffa = $m1['FFA'];
                    $st1_mst = $m1['MOIST'];
                    $st1_dir = $m1['DIRT'];
                    $st1_dbi = $m1['DOBI'];
                    $st1_btc = $m1['BETA_CRTN'];
                }if($m1['MILL'] == $row['MILL'] && $m1['STORAGE_NO'] == 'ST02'){
                    $krm_st2 = $m1['PENGIRIMAN'];
                    $st2_stk = $m1['STCK_HI'];
                    $st2_ffa = $m1['FFA'];
                    $st2_mst = $m1['MOIST'];
                    $st2_dir = $m1['DIRT'];
                    $st2_dbi = $m1['DOBI'];
                    $st2_btc = $m1['BETA_CRTN'];
                }if($m1['MILL'] == $row['MILL'] && $m1['STORAGE_NO'] == 'ST03'){
                    $krm_st3 = $m1['PENGIRIMAN'];
                    $st3_stk = $m1['STCK_HI'];
                    $st3_ffa = $m1['FFA'];
                    $st3_mst = $m1['MOIST'];
                    $st3_dir = $m1['DIRT'];
                    $st3_dbi = $m1['DOBI'];
                    $st3_btc = $m1['BETA_CRTN'];
                }if($m1['MILL'] == $row['MILL'] && $m1['STORAGE_NO'] == 'ST04'){
                    $krm_st4 = $m1['PENGIRIMAN'];
                    $st4_stk = $m1['STCK_HI'];
                    $st4_ffa = $m1['FFA'];
                    $st4_mst = $m1['MOIST'];
                    $st4_dir = $m1['DIRT'];
                    $st4_dbi = $m1['DOBI'];
                    $st4_btc = $m1['BETA_CRTN'];
                }if($m1['MILL'] == $row['MILL'] && $m1['STORAGE_NO'] == 'ST05'){
                    $krm_st5 = $m1['PENGIRIMAN'];
                    $st5_stk = $m1['STCK_HI'];
                    $st5_ffa = $m1['FFA'];
                    $st5_mst = $m1['MOIST'];
                    $st5_dir = $m1['DIRT'];
                    $st5_dbi = $m1['DOBI'];
                    $st5_btc = $m1['BETA_CRTN'];
                }if($m1['MILL'] == $row['MILL'] && $m1['STORAGE_NO'] == 'BLK1'){
                    $bk1_stk = $m1['STCK_HI'];
                    $bk1_ffa = $m1['FFA'];
                    $bk1_mst = $m1['MOIST'];
                    $bk1_dir = $m1['DIRT'];
                    $bk1_dbi = $m1['DOBI'];
                    $bk1_btc = $m1['BETA_CRTN'];                
                }
            }
        }
        $krm_tdy = $krm_st1+$krm_st2+$krm_st3+$krm_st4+$krm_st5;
        $stk_tdy = $st1_stk+$st2_stk+$st3_stk+$st4_stk+$st5_stk+$bk1_stk;

        foreach($menu6 as $key1 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key1 == 'STOK CPO PER STORAGE'){
                    if($x == 1){
                        $hasil = $st1_stk/1000;
                    }else if($x == 2){
                        $hasil = $st1_ffa;
                    }else if($x == 3){
                        $hasil = $st2_stk/1000;
                    }else if($x == 4){
                        $hasil = $st2_ffa;
                    }else if($x == 5){
                        $hasil = $st3_stk/1000;
                    }else if($x == 6){
                        $hasil = $st3_ffa;
                    }else if($x == 7){
                        $hasil = $st4_stk/1000;
                    }else if($x == 8){
                        $hasil = $st4_ffa;
                    }else if($x == 9){
                        $hasil = $st5_stk/1000;
                    }else if($x == 10){
                        $hasil = $st5_ffa;
                    }
                    var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='$row[AREA]', 
                        id_region='$row[REGION]', 
                        id_lokasi='$row[LOKASI]',
                        $t='$hasil'
                    ");
                }        
            }
        }
    }

    $stock_ker = mysqli_query($conn_lhpp, "SELECT
        a.MILLCODE as MILL,
        a.TANGGAL as TGL,
        a.STCK_HI,
        a.FFA,
        a.MOIST,
        a.DIRT
        FROM t_stock_pk_silo a
        where a.TANGGAL='$tgl_sampai' and a.FFA>'0' 
    ");
    foreach($attr_mill as $key => $row){
        $stk_stk = $stk_ffa = $stk_mst = $stk_dir = 0;
        foreach($stock_ker as $key1 => $m1){
            if($m1['TGL'] == $TGL){
                if($m1['MILL'] == $row['MILL']){
                    $stk_stk = $m1['STCK_HI'];
                    $stk_ffa = $m1['FFA'];
                    $stk_mst = $m1['MOIST'];
                    $stk_dir = $m1['DIRT'];
                }
            }
        }

        foreach($menu6 as $key1 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key1 == 'STOK KERNEL'){
                    if($x == 1){
                        $hasil = $stk_stk/1000;
                    }else if($x == 2){
                        $hasil = $stk_ffa;
                    }else if($x == 3){
                        $hasil = $stk_mst;
                    }else if($x == 4){
                        $hasil = $stk_dir;
                    }
                    var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='$row[AREA]', 
                        id_region='$row[REGION]', 
                        id_lokasi='$row[LOKASI]',
                        $t='$hasil'
                    ");
                }        
            }
        }
    }
    // ================================ KAPASITAS OLAH TERPASANG MILL    
    $lks_tph = $klt_tph = $klb_tph = $ria_tph = 0;
    $bga_tph = 0;
    foreach($attr_mill as $key => $row){
        foreach($kapasitas as $key1 => $n){
            if($n['MILL'] == $row['MILL']){
                $tph = $n['KAPASITAS_TERPASANG']/1000;
                $bga_tph += $tph;     
            }
        }
        // $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
        //     tahun='$tahun', 
        //     unit='$row[MILLCODE]',  
        //     id_area='$row[AREA]', 
        //     id_region='$row[REGION]', 
        //     id_lokasi='$row[LOKASI]', 
        //     id_detail='MILTPHT', 
        //     keterangan='Througput', detail='Terpasang', sat='TPH', 
        //     ".$b."='$tph' 
        //     ON DUPLICATE KEY UPDATE 
        //     keterangan='Througput', detail='Terpasang', sat='TPH', 
        //     id_area='$row[AREA]', 
        //     id_region='$row[REGION]', 
        //     id_lokasi='$row[LOKASI]', 
        //     ".$b."='$tph' 
        // ");
    }

    // ================================ UTILITAS OLAH AKTUAL MILL
    foreach($attr_mill as $key => $row){
        $TPH = 0;        
        foreach($kapasitas as $key2 => $m2){
            if($m2['MILL'] == $row['MILL'] ){
                $TPH = $m2['KAPASITAS_TERPASANG']/1000;
            }
        }
        $tbs_olah_hi = $tbs_olah_sd = $tbs_olah_sb = 0;
        foreach($sum_data1 as $key => $r){
            if($r['TGL'] == $TGL && $r['MILL'] == $row['MILL']){
                $tbs_olah_hi = $r['TBS_OLAH']; 
            }
            if($r['TGL'] >= $tgl_mulai && $r['TGL'] <= $tgl_sampai && $r['MILL'] == $row['MILL']){
                $tbs_olah_sd += $r['TBS_OLAH'];
            }
            if($r['TGL'] <= $tgl_sampai && $r['MILL'] == $row['MILL']){
                $tbs_olah_sb = $r['TBS_OLAH']; 
            }
        }
        $utilitas_hi = ($tbs_olah_hi == 0 || $TPH == 0 || $day_hi == 0) ? 0 : (($tbs_olah_hi/((20*$TPH)*$day_hi))/1000)*100;
        $utilitas_sd = ($tbs_olah_sd == 0 || $TPH == 0 || $day_sd == 0) ? 0 : (($tbs_olah_sd/((20*$TPH)*$day_sd))/1000)*100;
        $utilitas_sb = ($tbs_olah_sb == 0 || $TPH == 0 || $day_sb == 0) ? 0 : (($tbs_olah_sb/((20*$TPH)*$day_sb))/1000)*100;
        foreach($menu4 as $key1 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key1 == 'Utilitas'){
                    if($x == 1){
                        $hasil = $utilitas_hi;
                    }else if($x == 2){
                        $hasil = $utilitas_sd;
                    }else if($x == 3){
                        $hasil = $utilitas_sb;
                    }
                    var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='$row[AREA]', 
                        id_region='$row[REGION]', 
                        id_lokasi='$row[LOKASI]',
                        $t='$hasil'
                    ");
                }        
            }
        }
    }

    // ================================ UTILITAS AKTUAL LOKASI    
    foreach($list as $key => $lokasi){
        $sum_tph = $tbs_olah_hi = $tbs_olah_sd = $tbs_olah_sb = 0;           
        foreach($kapasitas as $key3 => $r){
            $x1 = '';
            foreach($attr_mill as $key4 => $x){
                if($x['MILL'] == $r['MILL']){
                    $x1 = $x['LOKASI'];
                }                        
            }
            if($key == $x1){
                $sum_tph += $r['KAPASITAS_TERPASANG']/1000;
            }
        }
        foreach($sum_data1 as $key3 => $r) {
            $x1 = '';
            foreach($attr_mill as $key4 => $x){
                if($x['MILL'] == $r['MILL']){
                    $x1 = $x['LOKASI'];
                }                        
            }
            if($r['TGL'] == $TGL && $key == $x1){
                $tbs_olah_hi += $r['TBS_OLAH'];
            }
            if($r['TGL'] >= $tgl_mulai && $r['TGL'] <= $tgl_sampai && $key == $x1){
                $tbs_olah_sd += $r['TBS_OLAH'];
            }
            if($r['TGL'] <= $tgl_sampai && $key == $x1){
                $tbs_olah_sb += $r['TBS_OLAH'];
            }
        }
        $utilitas_hi = ($tbs_olah_hi == 0 || $sum_tph == 0 || $day_hi == 0) ? 0 : (($tbs_olah_hi/((20*$sum_tph)*$day_hi))/1000)*100;
        $utilitas_sd = ($tbs_olah_sd == 0 || $sum_tph == 0 || $day_sd == 0) ? 0 : (($tbs_olah_sd/((20*$sum_tph)*$day_sd))/1000)*100;
        $utilitas_sb = ($tbs_olah_sb == 0 || $sum_tph == 0 || $day_sb == 0) ? 0 : (($tbs_olah_sb/((20*$sum_tph)*$day_sb))/1000)*100;
        foreach($menu4 as $key1 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key1 == 'Utilitas'){
                    if($x == 1){
                        $hasil = $utilitas_hi;
                    }else if($x == 2){
                        $hasil = $utilitas_sd;
                    }else if($x == 3){
                        $hasil = $utilitas_sb;
                    }
                    var_dump('Get : ' . $TGL . ' => ' . $key . ' => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$key', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='',
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t='$hasil' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='',
                            $t='$hasil'
                        ");
                }
            }
        }        
    }
    
    //================================ UTILITAS AKTUAL REGION
    foreach($list as $key => $lokasi){ // $key = lokasi        
        foreach($lokasi as $key3 => $region){ // $key3 = region
            $sum_tph = $tbs_olah_hi = $tbs_olah_sd = $tbs_olah_sb = 0;              
                foreach($kapasitas as $key7 => $r){
                    $x1 = '';
                    foreach($attr_mill as $key4 => $x){
                        if($x['MILL'] == $r['MILL']){
                            $x1 = $x['REGION'];
                        }                        
                    }
                    if($key3 == $x1){
                        $sum_tph += $r['KAPASITAS_TERPASANG']/1000;
                    }
                }
                foreach($sum_data1 as $key7 => $r) {
                    $x1 = '';
                    foreach($attr_mill as $key4 => $x){
                        if($x['MILL'] == $r['MILL']){
                            $x1 = $x['REGION'];
                        }                        
                    }
                    if($r['TGL'] == $TGL && $key3 == $x1){
                        $tbs_olah_hi += $r['TBS_OLAH'];
                    }
                    if($r['TGL'] >= $tgl_mulai && $r['TGL'] <= $tgl_sampai && $key3 == $x1){
                        $tbs_olah_sd += $r['TBS_OLAH'];
                    }
                    if($r['TGL'] <= $tgl_sampai && $key3 == $x1){
                        $tbs_olah_sb += $r['TBS_OLAH'];
                    }
                }
                $utilitas_hi = ($tbs_olah_hi == 0 || $sum_tph == 0 || $day_hi == 0) ? 0 : (($tbs_olah_hi/((20*$sum_tph)*$day_hi))/1000)*100;
                $utilitas_sd = ($tbs_olah_sd == 0 || $sum_tph == 0 || $day_sd == 0) ? 0 : (($tbs_olah_sd/((20*$sum_tph)*$day_sd))/1000)*100;
                $utilitas_sb = ($tbs_olah_sb == 0 || $sum_tph == 0 || $day_sb == 0) ? 0 : (($tbs_olah_sb/((20*$sum_tph)*$day_sb))/1000)*100;
                foreach($menu4 as $key1 => $v){
                    $x = 0;
                    foreach($v as $dat2){
                        $x++;
                        if($key1 == 'Utilitas'){
                            if($x == 1){
                                $hasil = $utilitas_hi;
                            }else if($x == 2){
                                $hasil = $utilitas_sd;
                            }else if($x == 3){
                                $hasil = $utilitas_sb;
                            }
                            var_dump('Get : ' . $TGL . ' => ' . $key3 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key3', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='',
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='',
                                $t='$hasil'
                            ");
                        }
                    }
                }
        }            
    }
    
    //================================ UTILITAS AKTUAL AREA
    foreach($list as $key => $lokasi){ // $key = lokasi
        foreach($lokasi as $key1 => $region){ // $key1 = region            
            foreach($region['area'] as $key2 => $mill){ //$key2 = area 
                $sum_tph = $tbs_olah_hi = $tbs_olah_sd = $tbs_olah_sb = 0;              
                foreach($kapasitas as $key3 => $r){
                    $x1 = '';
                    foreach($attr_mill as $key4 => $x){
                        if($x['MILL'] == $r['MILL']){
                            $x1 = $x['AREA'];
                        }                        
                    }
                    if($key2 == $x1){
                        $sum_tph += $r['KAPASITAS_TERPASANG']/1000;
                    }
                }
                foreach($sum_data1 as $key3 => $r) {
                    $x1 = '';
                    foreach($attr_mill as $key4 => $x){
                        if($x['MILL'] == $r['MILL']){
                            $x1 = $x['AREA'];
                        }                        
                    }
                    if($r['TGL'] == $TGL && $key2 == $x1){
                        $tbs_olah_hi += $r['TBS_OLAH'];
                    }
                    if($r['TGL'] >= $tgl_mulai && $r['TGL'] <= $tgl_sampai && $key2 == $x1){
                        $tbs_olah_sd += $r['TBS_OLAH'];
                    }
                    if($r['TGL'] <= $tgl_sampai && $key2 == $x1){
                        $tbs_olah_sb += $r['TBS_OLAH'];
                    }
                }
                $utilitas_hi = ($tbs_olah_hi == 0 || $sum_tph == 0 || $day_hi == 0) ? 0 : (($tbs_olah_hi/((20*$sum_tph)*$day_hi))/1000)*100;
                $utilitas_sd = ($tbs_olah_sd == 0 || $sum_tph == 0 || $day_sd == 0) ? 0 : (($tbs_olah_sd/((20*$sum_tph)*$day_sd))/1000)*100;
                $utilitas_sb = ($tbs_olah_sb == 0 || $sum_tph == 0 || $day_sb == 0) ? 0 : (($tbs_olah_sb/((20*$sum_tph)*$day_sb))/1000)*100;
                foreach($menu4 as $dat1 => $v){
                    $x = 0;
                    foreach($v as $dat2){
                        $x++;
                        if($dat1 == 'Utilitas'){
                            if($x == 1){
                                $hasil = $utilitas_hi;
                            }else if($x == 2){
                                $hasil = $utilitas_sd;
                            }else if($x == 3){
                                $hasil = $utilitas_sb;
                            }
                            var_dump('Get : ' . $TGL . ' => ' . $key2 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key2', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='',
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='',
                                $t='$hasil'
                            ");
                        }
                    }
                }
            }
        }            
    }
    
    // UTILITAS AKTUAL BGA
    $tbs_olah_hi_bga = $tbs_olah_sd_bga = $tbs_olah_sb_bga = 0;
    foreach($sum_data1 as $key => $r) {
        if($r['TGL'] == $TGL){
            $tbs_olah_hi_bga += $r['TBS_OLAH'];
        }
    }
    $utilitas_hi = ($tbs_olah_hi_bga == 0 || $bga_tph == 0 || $day_hi == 0) ? 0 : (($tbs_olah_hi_bga/((20*$bga_tph)*$day_hi))/1000)*100;
    $utilitas_sd = ($tbs_olah_sd_bga == 0 || $bga_tph == 0 || $day_sd == 0) ? 0 : (($tbs_olah_sd_bga/((20*$bga_tph)*$day_sd))/1000)*100;
    $utilitas_sb = ($tbs_olah_sb_bga == 0 || $bga_tph == 0 || $day_sb == 0) ? 0 : (($tbs_olah_sb_bga/((20*$bga_tph)*$day_sb))/1000)*100;
    foreach($menu4 as $key1 => $v){
        $x = 0;
        foreach($v as $dat2){
            $x++;
            if($key1 == 'Utilitas'){
                if($x == 1){
                    $hasil = $utilitas_hi;
                }else if($x == 2){
                    $hasil = $utilitas_sd;
                }else if($x == 3){
                    $hasil = $utilitas_sb;
                }
                var_dump('Get : ' . $TGL . ' => BGA => ' . $dat2[1] . ' => ' . $hasil );
                $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                    tahun='$tahun', 
                    periode='$bulan', 
                    mill='BGA', 
                    id_area='', 
                    id_region='', 
                    id_lokasi='',
                    ket='$dat2[2]',
                    id_detail='$dat2[0]', 
                    detail='$dat2[1]', 
                    $t='$hasil' 
                    ON DUPLICATE KEY UPDATE
                    detail='$dat2[1]', 
                    id_area='', 
                    id_region='', 
                    id_lokasi='',
                    $t='$hasil'
                ");
            }
        }
    }

    //===================================STOCK CPO
    $stock_st = mysqli_query($conn_lhpp, "SELECT a.MILLCODE as MILL, a.STORAGE_NO, a.STCK_HI, a.FFA FROM t_stock_cpo_storage a
        where a.TANGGAL='$tgl_sampai' and (STORAGE_NO='ST01' OR STORAGE_NO='ST02' OR STORAGE_NO='ST03' OR STORAGE_NO='ST04' OR STORAGE_NO='ST05') ");

    foreach($attr_mill as $key => $row){
        $stok_min = $stok_pls = 0;
        foreach($stock_st as $key1 => $d1){
            $strg = $d1['STORAGE_NO'];
            if($d1['MILL'] == $row['MILL'] && $d1['FFA'] <= 4.7 && ($strg == 'ST01' || $strg == 'ST02' || $strg == 'ST03' || $strg == 'ST04' || $strg == 'ST05')){
                $stok_min += $d1['STCK_HI'];
            }
            if($d1['MILL'] == $row['MILL'] && $d1['FFA'] > 4.7 && ($strg == 'ST01' || $strg == 'ST02' || $strg == 'ST03' || $strg == 'ST04' || $strg == 'ST05')){
                $stok_pls += $d1['STCK_HI'];
            }
        }
        foreach($menu4 as $key1 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key1 == 'Stock CPO'){
                    $hasil = ($x == 1) ? ($stok_min/1000) : ($stok_pls/1000);
                    var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='$row[AREA]', 
                        id_region='$row[REGION]', 
                        id_lokasi='$row[LOKASI]',
                        $t='$hasil'
                    ");
                }
            }
        }
    }

    //===================================STOCK PK
    $stock_pk = mysqli_query($conn_lhpp, "SELECT a.MILLCODE as MILL, a.TOT_STCK_HI FROM t_stock_pk_silo_mstr a
        where a.TANGGAL='$tgl_sampai' ");
    foreach($attr_mill as $key => $row){
        $hasil = 0;
        foreach($stock_pk as $key1 => $d1){
            if($d1['MILL'] == $row['MILL']){
                $hasil += $d1['TOT_STCK_HI']/1000;
            }
        }
        var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
            $t='$hasil' 
            ON DUPLICATE KEY UPDATE
            detail='$dat2[1]', 
            id_area='$row[AREA]', 
            id_region='$row[REGION]', 
            id_lokasi='$row[LOKASI]',
            $t='$hasil'
        ");
    }

    //================================ FFA PRODUKSI CPO
    // $query_ffa = mysqli_query($conn_lhpp,"SELECT 
    //     a.MILLCODE AS MILL,
    //     a.TANGGAL AS TGL,
    //     a.HSL_CPO,
    //     a.FFA
    //     FROM t_hasilmutu_cpo a
    //     where a.TANGGAL between '$tgl_awal_tahun' and '$tgl_sampai'
    //     order by a.TANGGAL ASC ");
    $query_ffa = mysqli_query($conn_lhpp,"SELECT 
        a.MILLCODE as MILL,
        a.TANGGAL as TGL,
        a.HSL_CPO,
        a.FFA as FFC,
        a.MOIST_HI  as MSC,
        a.DIRT_HI AS DRC,
        b.HSL_KER,
        b.FFA as FFK,
        b.MOIST_KMRN as MSK,
        b.DIRT_KMRN as DRK
        FROM t_hasilmutu_cpo a
        LEFT JOIN t_hasilmutu_kernel b ON a.TANGGAL=b.TANGGAL and a.MILLCODE=b.MILLCODE
        where a.TANGGAL between '$tgl_awal_tahun' and '$tgl_sampai' order by a.TANGGAL ASC 
    ");
    $arr_per_mill = array();
    foreach($attr_mill as $key1 => $m1){ 
        $cpo1 = $cpo2 = 0;
        $cpos1 = $cpos2 = 0;
        $ker1 = $ker2 = 0;
        $kers1 = $kers2 = 0;

        $ffc_cpo1 = $ffc_cpo2 = 0;
        $msc_cpo1 = $msc_cpo2 = 0;
        $drc_cpo1 = $drc_cpo2 = 0;
        $ffk_ker1 = $ffk_ker2 = 0;
        $msk_ker1 = $msk_ker2 = 0;
        $drk_ker1 = $drk_ker2 = 0;
        
        $ffc_cpo_sd_hl = $ffc_cpo_sb_hl = 0;
        $msc_cpo_sd_hl = $msc_cpo_sb_hl = 0;
        $drc_cpo_sd_hl = $drc_cpo_sb_hl = 0;
        $ffk_ker_sd_hl = $ffk_ker_sb_hl = 0;
        $msk_ker_sd_hl = $msk_ker_sb_hl = 0;
        $drk_ker_sd_hl = $drk_ker_sb_hl = 0;

        $cposd = $cposb = 0;
        $kersd = $kersb = 0;
        foreach($period1 as $date){
            $tgl0 = $date->format("Y-m-d H:i:s");
            $tgl1 = $date->format("Y-m-d");
            $tgl2 = date('Y-m-d',strtotime ( '-1 day' , strtotime ( $tgl0 ) ));
            
            foreach($query_ffa as $key2 => $m2){
                if($m2['MILL'] == $m1['MILL'] && $m2['TGL'] >= $tgl_mulai && $m2['TGL'] <= $tgl1 ){
                    $cpo1 = $m2['HSL_CPO'];
                    $ker1 = $m2['HSL_KER'];
                    $ffc_cpo1 = $m2['FFC'];
                    $msc_cpo1 = $m2['MSC'];
                    $drc_cpo1 = $m2['DRC'];
                    $ffk_ker1 = $m2['FFK'];
                    $msk_ker1 = $m2['MSK'];
                    $drk_ker1 = $m2['DRK'];
                    
                }
                if($m2['MILL'] == $m1['MILL'] && $m2['TGL'] == $tgl1){
                    $cpo2 = $m2['HSL_CPO'];
                    $ker2 = $m2['HSL_KER'];
                    $ffc_cpo2 = $m2['FFC'];
                    $msc_cpo2 = $m2['MSC'];
                    $drc_cpo2 = $m2['DRC'];
                    $ffk_ker2 = $m2['FFK'];
                    $msk_ker2 = $m2['MSK'];
                    $drk_ker2 = $m2['DRK'];
                    $cposb += $m2['HSL_CPO'];
                    $cpos2 = $cposb-$m2['HSL_CPO'];
                    $kersb += $m2['HSL_KER'];
                    $kers2 = $kersb-$m2['HSL_KER'];
                }
            }

            $ffc_cpol1 = $ffc_cpol2 = 0;
            $msc_cpol1 = $msc_cpol2 = 0;
            $drc_cpol1 = $drc_cpol2 = 0;
            $ffk_kerl1 = $ffk_kerl2 = 0;
            $msk_kerl1 = $msk_kerl2 = 0;
            $drk_kerl1 = $drk_kerl2 = 0;
            foreach($arr_per_mill as $key3 => $x){
                if( $x['MILL'] == $m1['MILL'] && date('Y-m-d', strtotime($tgl2)) == $x['TGL']){
                    $ffc_cpol1 = $x['ffc_cpo_sdl'];
                    $ffc_cpol2 = $x['ffc_cpo_sbl'];
                    $msc_cpol1 = $x['msc_cpo_sdl'];
                    $msc_cpol2 = $x['msc_cpo_sbl'];
                    $drc_cpol1 = $x['drc_cpo_sdl'];
                    $drc_cpol2 = $x['drc_cpo_sbl'];

                    $ffk_kerl1 = $x['ffk_ker_sdl'];
                    $ffk_kerl2 = $x['ffk_ker_sbl'];
                    $msk_kerl1 = $x['msk_ker_sdl'];
                    $msk_kerl2 = $x['msk_ker_sbl'];
                    $drk_kerl1 = $x['drk_ker_sdl'];
                    $drk_kerl2 = $x['drk_ker_sbl'];
                }
            }

            if(date('d', strtotime($tgl1)) == 1){
                $cposd = $cpo1;
                $cpos1 = $cpo1;
                $ffc_cpo_sd_hl = $ffc_cpo1;
                $msc_cpo_sd_hl = $msc_cpo1;
                $drc_cpo_sd_hl = $drc_cpo1;

                $kersd = $ker1;
                $kers1 = $ker1;
                $ffk_ker_sd_hl = $ffk_ker1;
                $msk_ker_sd_hl = $msk_ker1;
                $drk_ker_sd_hl = $drk_ker1;
            }else{
                $cposd += $cpo1;
                $cpos1 = $cposd-$cpo1;
                $ffc_cpo_sd_hl = $ffc_cpol1;
                $msc_cpo_sd_hl = $msc_cpol1;
                $drc_cpo_sd_hl = $drc_cpol1;
                
                $kersd += $ker1;
                $kers1 = $kersd-$ker1;
                $ffk_ker_sd_hl = $ffk_kerl1;
                $msk_ker_sd_hl = $msk_kerl1;
                $drk_ker_sd_hl = $drk_kerl1;
            }
            if(date('d', strtotime($tgl1)) == 1){
                $ffc_cpo_sdi = $ffc_cpo_sd_hl;
                $msc_cpo_sdi = $msc_cpo_sd_hl;
                $drc_cpo_sdi = $drc_cpo_sd_hl;
                $ffk_ker_sdi = $ffk_ker_sd_hl;
                $msk_ker_sdi = $msk_ker_sd_hl;
                $drk_ker_sdi = $drk_ker_sd_hl;
            }else{
                $ffc_cpo_sdi = (($cpo1*$ffc_cpo1)+($cpos1*$ffc_cpo_sd_hl) == 0 || $cposd == 0) ? 0 : (($cpo1*$ffc_cpo1)+($cpos1*$ffc_cpo_sd_hl))/$cposd;
                $msc_cpo_sdi = (($cpo1*$msc_cpo1)+($cpos1*$msc_cpo_sd_hl) == 0 || $cposd == 0) ? 0 : (($cpo1*$msc_cpo1)+($cpos1*$msc_cpo_sd_hl))/$cposd;
                $drc_cpo_sdi = (($cpo1*$drc_cpo1)+($cpos1*$drc_cpo_sd_hl) == 0 || $cposd == 0) ? 0 : (($cpo1*$drc_cpo1)+($cpos1*$drc_cpo_sd_hl))/$cposd;
                $ffk_ker_sdi = (($ker1*$ffk_ker1)+($kers1*$ffk_ker_sd_hl) == 0 || $kersd == 0) ? 0 : (($ker1*$ffk_ker1)+($kers1*$ffk_ker_sd_hl))/$kersd;
                $msk_ker_sdi = (($ker1*$msk_ker1)+($kers1*$msk_ker_sd_hl) == 0 || $kersd == 0) ? 0 : (($ker1*$msk_ker1)+($kers1*$msk_ker_sd_hl))/$kersd;
                $drk_ker_sdi = (($ker1*$drk_ker1)+($kers1*$drk_ker_sd_hl) == 0 || $kersd == 0) ? 0 : (($ker1*$drk_ker1)+($kers1*$drk_ker_sd_hl))/$kersd;
            }

            if($cpo2 == 0 || $cposb == 0){
                $ffc_cpo_sdb = 0;
                $msc_cpo_sdb = 0;
                $drc_cpo_sdb = 0;
                $ffk_ker_sdb = 0;
                $msk_ker_sdb = 0;
                $drk_ker_sdb = 0;
            }else{
                $ffc_cpo_sdb = (($cpo2*$ffc_cpo2)+($cpos2*$ffc_cpol2) == 0 || $cposb == 0) ? 0 : (($cpo2*$ffc_cpo2)+($cpos2*$ffc_cpol2))/$cposb;
                $msc_cpo_sdb = (($cpo2*$msc_cpo2)+($cpos2*$msc_cpol2) == 0 || $cposb == 0) ? 0 : (($cpo2*$msc_cpo2)+($cpos2*$msc_cpol2))/$cposb;
                $drc_cpo_sdb = (($cpo2*$drc_cpo2)+($cpos2*$drc_cpol2) == 0 || $cposb == 0) ? 0 : (($cpo2*$drc_cpo2)+($cpos2*$drc_cpol2))/$cposb;
                $ffk_ker_sdb = (($ker2*$ffk_ker2)+($kers2*$ffk_kerl2) == 0 || $kersb == 0) ? 0 : (($ker2*$ffk_ker2)+($kers2*$ffk_kerl2))/$kersb;
                $msk_ker_sdb = (($ker2*$msk_ker2)+($kers2*$msk_kerl2) == 0 || $kersb == 0) ? 0 : (($ker2*$msk_ker2)+($kers2*$msk_kerl2))/$kersb;
                $drk_ker_sdb = (($ker2*$drk_ker2)+($kers2*$drk_kerl2) == 0 || $kersb == 0) ? 0 : (($ker2*$drk_ker2)+($kers2*$drk_kerl2))/$kersb;
            }
            if($ffc_cpo_sdb == 0){ $ffc_cpo_sdb = $ffc_cpol2; }else{ $ffc_cpo_sdb = $ffc_cpo_sdb; }
            if($msc_cpo_sdb == 0){ $msc_cpo_sdb = $msc_cpol2; }else{ $msc_cpo_sdb = $msc_cpo_sdb; }
            if($drc_cpo_sdb == 0){ $drc_cpo_sdb = $drc_cpol2; }else{ $drc_cpo_sdb = $drc_cpo_sdb; }
            if($ffk_ker_sdb == 0){ $ffk_ker_sdb = $ffk_kerl2; }else{ $ffk_ker_sdb = $ffk_ker_sdb; }
            if($msk_ker_sdb == 0){ $msk_ker_sdb = $msk_kerl2; }else{ $msk_ker_sdb = $msk_ker_sdb; }
            if($drk_ker_sdb == 0){ $drk_ker_sdb = $drk_kerl2; }else{ $drk_ker_sdb = $drk_ker_sdb; }

            array_push($arr_per_mill, array(
                'MILL' => $m1['MILL'],
                'TGL' => date('Y-m-d', strtotime($tgl1)),
                'cpo_cpo_thi' => $cpo2,
                'ffc_cpo_thi' => $ffc_cpo2,
                'msc_cpo_thi' => $msc_cpo2,
                'drc_cpo_thi' => $drc_cpo2,

                'ker_ker_thi' => $ker2,
                'ffk_ker_thi' => $ffk_ker2,
                'msk_ker_thi' => $msk_ker2,
                'drk_ker_thi' => $drk_ker2,

                'cpo_cpo_sdl' => $cpos1,
                'ffc_cpo_sdl' => $ffc_cpo_sdi,
                'msc_cpo_sdl' => $msc_cpo_sdi,
                'drc_cpo_sdl' => $drc_cpo_sdi,
                'cpo_cpo_sdi' => $cposd,

                'ker_ker_sdl' => $kers1,
                'ffk_ker_sdl' => $ffk_ker_sdi,
                'msk_ker_sdl' => $msk_ker_sdi,
                'drk_ker_sdl' => $drk_ker_sdi,
                'ker_ker_sdi' => $kersd,

                'cpo_cpo_sbl' => $cpos2,
                'ffc_cpo_sbl' => $ffc_cpo_sdb,
                'msc_cpo_sbl' => $msc_cpo_sdb,
                'drc_cpo_sbl' => $drc_cpo_sdb,
                'cpo_cpo_sbi' => $cposb,

                'ker_ker_sbl' => $kers2,
                'ffk_ker_sbl' => $ffk_ker_sdb,
                'msk_ker_sbl' => $msk_ker_sdb,
                'drk_ker_sbl' => $drk_ker_sdb,
                'ker_ker_sbi' => $kersb,
            ));
        }
    }
    // echo json_encode($arr_per_mill);
    // =================================== FFA PER MILL
    $untuk_rekap = array();
    foreach($attr_mill as $key => $row){
        foreach($arr_per_mill as $key1 => $m){
            if($m['MILL'] == $row['MILL'] && $m['TGL'] == $tgl_sampai){
                $ffc_cpo_sdi = (($m['cpo_cpo_thi']*$m['ffc_cpo_thi'])+($m['cpo_cpo_sdl']*$m['ffc_cpo_sdl']) == 0 || $m['cpo_cpo_sdi'] == 0) ? 0 : 
                (($m['cpo_cpo_thi']*$m['ffc_cpo_thi'])+($m['cpo_cpo_sdl']*$m['ffc_cpo_sdl']))/$m['cpo_cpo_sdi'];                
                $ffc_cpo_sbi = (($m['cpo_cpo_thi']*$m['ffc_cpo_thi'])+($m['cpo_cpo_sbl']*$m['ffc_cpo_sbl']) == 0 || $m['cpo_cpo_sbi'] == 0) ? 0 : 
                (($m['cpo_cpo_thi']*$m['ffc_cpo_thi'])+($m['cpo_cpo_sbl']*$m['ffc_cpo_sbl']))/$m['cpo_cpo_sbi'];

                $msc_cpo_sdi = (($m['cpo_cpo_thi']*$m['msc_cpo_thi'])+($m['cpo_cpo_sdl']*$m['msc_cpo_sdl']) == 0 || $m['cpo_cpo_sdi'] == 0) ? 0 : 
                (($m['cpo_cpo_thi']*$m['msc_cpo_thi'])+($m['cpo_cpo_sdl']*$m['msc_cpo_sdl']))/$m['cpo_cpo_sdi'];                
                $msc_cpo_sbi = (($m['cpo_cpo_thi']*$m['msc_cpo_thi'])+($m['cpo_cpo_sbl']*$m['msc_cpo_sbl']) == 0 || $m['cpo_cpo_sbi'] == 0) ? 0 : 
                (($m['cpo_cpo_thi']*$m['msc_cpo_thi'])+($m['cpo_cpo_sbl']*$m['msc_cpo_sbl']))/$m['cpo_cpo_sbi'];

                $drc_cpo_sdi = (($m['cpo_cpo_thi']*$m['drc_cpo_thi'])+($m['cpo_cpo_sdl']*$m['drc_cpo_sdl']) == 0 || $m['cpo_cpo_sdi'] == 0) ? 0 : 
                (($m['cpo_cpo_thi']*$m['drc_cpo_thi'])+($m['cpo_cpo_sdl']*$m['drc_cpo_sdl']))/$m['cpo_cpo_sdi'];                
                $drc_cpo_sbi = (($m['cpo_cpo_thi']*$m['drc_cpo_thi'])+($m['cpo_cpo_sbl']*$m['drc_cpo_sbl']) == 0 || $m['cpo_cpo_sbi'] == 0) ? 0 : 
                (($m['cpo_cpo_thi']*$m['drc_cpo_thi'])+($m['cpo_cpo_sbl']*$m['drc_cpo_sbl']))/$m['cpo_cpo_sbi'];

                $ffk_ker_sdi = (($m['ker_ker_thi']*$m['ffk_ker_thi'])+($m['ker_ker_sdl']*$m['ffk_ker_sdl']) == 0 || $m['ker_ker_sdi'] == 0) ? 0 : 
                (($m['ker_ker_thi']*$m['ffk_ker_thi'])+($m['ker_ker_sdl']*$m['ffk_ker_sdl']))/$m['ker_ker_sdi'];                
                $ffk_ker_sbi = (($m['ker_ker_thi']*$m['ffk_ker_thi'])+($m['ker_ker_sbl']*$m['ffk_ker_sbl']) == 0 || $m['ker_ker_sbi'] == 0) ? 0 : 
                (($m['ker_ker_thi']*$m['ffk_ker_thi'])+($m['ker_ker_sbl']*$m['ffk_ker_sbl']))/$m['ker_ker_sbi'];

                $msk_ker_sdi = (($m['ker_ker_thi']*$m['msk_ker_thi'])+($m['ker_ker_sdl']*$m['msk_ker_sdl']) == 0 || $m['ker_ker_sdi'] == 0) ? 0 : 
                (($m['ker_ker_thi']*$m['msk_ker_thi'])+($m['ker_ker_sdl']*$m['msk_ker_sdl']))/$m['ker_ker_sdi'];                
                $msk_ker_sbi = (($m['ker_ker_thi']*$m['msk_ker_thi'])+($m['ker_ker_sbl']*$m['msk_ker_sbl']) == 0 || $m['ker_ker_sbi'] == 0) ? 0 : 
                (($m['ker_ker_thi']*$m['msk_ker_thi'])+($m['ker_ker_sbl']*$m['msk_ker_sbl']))/$m['ker_ker_sbi'];

                $drk_ker_sdi = (($m['ker_ker_thi']*$m['drk_ker_thi'])+($m['ker_ker_sdl']*$m['drk_ker_sdl']) == 0 || $m['ker_ker_sdi'] == 0) ? 0 : 
                (($m['ker_ker_thi']*$m['drk_ker_thi'])+($m['ker_ker_sdl']*$m['drk_ker_sdl']))/$m['ker_ker_sdi'];                
                $drk_ker_sbi = (($m['ker_ker_thi']*$m['drk_ker_thi'])+($m['ker_ker_sbl']*$m['drk_ker_sbl']) == 0 || $m['ker_ker_sbi'] == 0) ? 0 : 
                (($m['ker_ker_thi']*$m['drk_ker_thi'])+($m['ker_ker_sbl']*$m['drk_ker_sbl']))/$m['ker_ker_sbi'];

                array_push($untuk_rekap, array(
                    'MILL' => $row['MILL'],
                    'lokasi' => $row['LOKASI'],
                    'region' => $row['REGION'],
                    'area' => $row['AREA'],
                    'ffchi' => $m['ffc_cpo_thi'],
                    'ffcsd' => $ffc_cpo_sdi,
                    'ffcsb' => $ffc_cpo_sbi,
                    'mschi' => $m['msc_cpo_thi'],
                    'mscsd' => $msc_cpo_sdi,
                    'mscsb' => $msc_cpo_sbi,
                    'drchi' => $m['drc_cpo_thi'],
                    'drcsd' => $drc_cpo_sdi,
                    'drcsb' => $drc_cpo_sbi,
                    'cpohi' => $m['cpo_cpo_thi'],
                    'cposd' => $m['cpo_cpo_sdi'],
                    'cposb' => $m['cpo_cpo_sbi'],

                    'ffkhi' => $m['ffk_ker_thi'],
                    'ffksd' => $ffk_ker_sdi,
                    'ffksb' => $ffk_ker_sbi,
                    'mskhi' => $m['msk_ker_thi'],
                    'msksd' => $msk_ker_sdi,
                    'msksb' => $msk_ker_sbi,
                    'drkhi' => $m['drk_ker_thi'],
                    'drksd' => $drk_ker_sdi,
                    'drksb' => $drk_ker_sbi,
                    'kerhi' => $m['ker_ker_thi'],
                    'kersd' => $m['ker_ker_sdi'],
                    'kersb' => $m['ker_ker_sbi'],
                ));

                foreach($menu4 as $key2 => $v){
                    $x = 0;
                    foreach($v as $dat2){
                        $x++;
                        if($key2 == 'CPO FFA'){
                            if($x == 1){
                                $hasil = $m['ffc_cpo_thi'];
                            }if($x == 2){
                                $hasil = $ffc_cpo_sdi;
                            }if($x == 3){
                                $hasil = $ffc_cpo_sbi;
                            }
                            var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t='$hasil'
                            ");
                        }
                        if($key2 == 'CPO MOIST'){
                            if($x == 1){
                                $hasil = $m['msc_cpo_thi'];
                            }if($x == 2){
                                $hasil = $msc_cpo_sdi;
                            }if($x == 3){
                                $hasil = $msc_cpo_sbi;
                            }
                            var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t='$hasil'
                            ");
                        }
                        if($key2 == 'CPO DIRT'){
                            if($x == 1){
                                $hasil = $m['drc_cpo_thi'];
                            }if($x == 2){
                                $hasil = $drc_cpo_sdi;
                            }if($x == 3){
                                $hasil = $drc_cpo_sbi;
                            }
                            var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t='$hasil'
                            ");
                        }

                        if($key2 == 'KER FFA'){
                            if($x == 1){
                                $hasil = $m['ffk_ker_thi'];
                            }if($x == 2){
                                $hasil = $ffk_ker_sdi;
                            }if($x == 3){
                                $hasil = $ffk_ker_sbi;
                            }
                            var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t='$hasil'
                            ");
                        }
                        if($key2 == 'KER MOIST'){
                            if($x == 1){
                                $hasil = $m['msk_ker_thi'];
                            }if($x == 2){
                                $hasil = $msk_ker_sdi;
                            }if($x == 3){
                                $hasil = $msk_ker_sbi;
                            }
                            var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t='$hasil'
                            ");
                        }
                        if($key2 == 'KER DIRT'){
                            if($x == 1){
                                $hasil = $m['drk_ker_thi'];
                            }if($x == 2){
                                $hasil = $drk_ker_sdi;
                            }if($x == 3){
                                $hasil = $drk_ker_sbi;
                            }
                            var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t='$hasil'
                            ");
                        }
                    }
                }
            }
        }
    }

    // =================================== FFA BGA
    // foreach($list as $key => $lokasi){ // $key = lokasi
        $sum_cpohi = $sum_cposd = $sum_cposb = 0; 
        $sum_kerhi = $sum_kersd = $sum_kersb = 0; 
        $hasil_ffchi = $hasil_ffcsd = $hasil_ffcsb = $sum_hasil_ffchi = $sum_hasil_ffcsd = $sum_hasil_ffcsb = 0;
        $hasil_mschi = $hasil_mscsd = $hasil_mscsb = $sum_hasil_mschi = $sum_hasil_mscsd = $sum_hasil_mscsb = 0;
        $hasil_drchi = $hasil_drcsd = $hasil_drcsb = $sum_hasil_drchi = $sum_hasil_drcsd = $sum_hasil_drcsb = 0;

        $hasil_ffkhi = $hasil_ffksd = $hasil_ffksb = $sum_hasil_ffkhi = $sum_hasil_ffksd = $sum_hasil_ffksb = 0;
        $hasil_mskhi = $hasil_msksd = $hasil_msksb = $sum_hasil_mskhi = $sum_hasil_msksd = $sum_hasil_msksb = 0;
        $hasil_drkhi = $hasil_drksd = $hasil_drksb = $sum_hasil_drkhi = $sum_hasil_drksd = $sum_hasil_drksb = 0;

        foreach($untuk_rekap as $de => $m){
            // if($m['lokasi'] == $key){
                $sum_cpohi += $m['cpohi'];
                $sum_cposd += $m['cposd'];
                $sum_cposb += $m['cposb'];

                $sum_kerhi += $m['kerhi'];
                $sum_kersd += $m['kersd'];
                $sum_kersb += $m['kersb'];
            // }
        }   
        foreach($untuk_rekap as $de => $m){
            // if($m['lokasi'] == $key){
                $hasil_ffchi = (($m['ffchi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['ffchi']*$m['cpohi'])/$sum_cpohi;
                $hasil_ffcsd = (($m['ffcsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['ffcsd']*$m['cposd'])/$sum_cposd;
                $hasil_ffcsb = (($m['ffcsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['ffcsb']*$m['cposb'])/$sum_cposb;
                $hasil_mschi = (($m['mschi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['mschi']*$m['cpohi'])/$sum_cpohi;
                $hasil_mscsd = (($m['mscsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['mscsd']*$m['cposd'])/$sum_cposd;
                $hasil_mscsb = (($m['mscsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['mscsb']*$m['cposb'])/$sum_cposb;
                $hasil_drchi = (($m['drchi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['drchi']*$m['cpohi'])/$sum_cpohi;
                $hasil_drcsd = (($m['drcsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['drcsd']*$m['cposd'])/$sum_cposd;
                $hasil_drcsb = (($m['drcsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['drcsb']*$m['cposb'])/$sum_cposb;

                $hasil_ffkhi = (($m['ffkhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['ffkhi']*$m['kerhi'])/$sum_kerhi;
                $hasil_ffksd = (($m['ffksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['ffksd']*$m['kersd'])/$sum_kersd;
                $hasil_ffksb = (($m['ffksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['ffksb']*$m['kersb'])/$sum_kersb;
                $hasil_mskhi = (($m['mskhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['mskhi']*$m['kerhi'])/$sum_kerhi;
                $hasil_msksd = (($m['msksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['msksd']*$m['kersd'])/$sum_kersd;
                $hasil_msksb = (($m['msksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['msksb']*$m['kersb'])/$sum_kersb;
                $hasil_drkhi = (($m['drkhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['drkhi']*$m['kerhi'])/$sum_kerhi;
                $hasil_drksd = (($m['drksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['drksd']*$m['kersd'])/$sum_kersd;
                $hasil_drksb = (($m['drksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['drksb']*$m['kersb'])/$sum_kersb;

                $sum_hasil_ffchi += $hasil_ffchi;
                $sum_hasil_ffcsd += $hasil_ffcsd;
                $sum_hasil_ffcsb += $hasil_ffcsb;
                $sum_hasil_mschi += $hasil_mschi;
                $sum_hasil_mscsd += $hasil_mscsd;
                $sum_hasil_mscsb += $hasil_mscsb;
                $sum_hasil_drchi += $hasil_drchi;
                $sum_hasil_drcsd += $hasil_drcsd;
                $sum_hasil_drcsb += $hasil_drcsb;

                $sum_hasil_ffkhi += $hasil_ffkhi;
                $sum_hasil_ffksd += $hasil_ffksd;
                $sum_hasil_ffksb += $hasil_ffksb;
                $sum_hasil_mskhi += $hasil_mskhi;
                $sum_hasil_msksd += $hasil_msksd;
                $sum_hasil_msksb += $hasil_msksb;
                $sum_hasil_drkhi += $hasil_drkhi;
                $sum_hasil_drksd += $hasil_drksd;
                $sum_hasil_drksb += $hasil_drksb;
            // }
        }           

        foreach($menu4 as $key2 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key2 == 'CPO FFA'){
                    if($x == 1){
                        $hasil = $sum_hasil_ffchi;
                    }if($x == 2){
                        $hasil = $sum_hasil_ffcsd;
                    }if($x == 3){
                        $hasil = $sum_hasil_ffcsb;
                    }
                    var_dump('Get : BGA => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='BGA',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'CPO MOIST'){
                    if($x == 1){
                        $hasil = $sum_hasil_mschi;
                    }if($x == 2){
                        $hasil = $sum_hasil_mscsd;
                    }if($x == 3){
                        $hasil = $sum_hasil_mscsb;
                    }
                    var_dump('Get : BGA => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='BGA',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'CPO DIRT'){
                    if($x == 1){
                        $hasil = $sum_hasil_drchi;
                    }if($x == 2){
                        $hasil = $sum_hasil_drcsd;
                    }if($x == 3){
                        $hasil = $sum_hasil_drcsb;
                    }
                    var_dump('Get : BGA => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='BGA',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }

                if($key2 == 'KER FFA'){
                    if($x == 1){
                        $hasil = $sum_hasil_ffkhi;
                    }if($x == 2){
                        $hasil = $sum_hasil_ffksd;
                    }if($x == 3){
                        $hasil = $sum_hasil_ffksb;
                    }
                    var_dump('Get : BGA => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='BGA',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'KER MOIST'){
                    if($x == 1){
                        $hasil = $sum_hasil_mskhi;
                    }if($x == 2){
                        $hasil = $sum_hasil_msksd;
                    }if($x == 3){
                        $hasil = $sum_hasil_msksb;
                    }
                    var_dump('Get : BGA => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='BGA',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'KER DIRT'){
                    if($x == 1){
                        $hasil = $sum_hasil_drkhi;
                    }if($x == 2){
                        $hasil = $sum_hasil_drksd;
                    }if($x == 3){
                        $hasil = $sum_hasil_drksb;
                    }
                    var_dump('Get : BGA => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='BGA',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
            }
        }          
    // }
    // =================================== FFA-MOIST-DIRT PER LOKASI
    foreach($list as $key => $lokasi){ // $key = lokasi
        $sum_cpohi = $sum_cposd = $sum_cposb = 0;
        $sum_kerhi = $sum_kersd = $sum_kersb = 0;
        $hasil_ffchi = $hasil_ffcsd = $hasil_ffcsb = $sum_hasil_ffchi = $sum_hasil_ffcsd = $sum_hasil_ffcsb = 0;
        $hasil_mschi = $hasil_mscsd = $hasil_mscsb = $sum_hasil_mschi = $sum_hasil_mscsd = $sum_hasil_mscsb = 0;
        $hasil_drchi = $hasil_drcsd = $hasil_drcsb = $sum_hasil_drchi = $sum_hasil_drcsd = $sum_hasil_drcsb = 0;
        $hasil_ffkhi = $hasil_ffksd = $hasil_ffksb = $sum_hasil_ffkhi = $sum_hasil_ffksd = $sum_hasil_ffksb = 0;
        $hasil_mskhi = $hasil_msksd = $hasil_msksb = $sum_hasil_mskhi = $sum_hasil_msksd = $sum_hasil_msksb = 0;
        $hasil_drkhi = $hasil_drksd = $hasil_drksb = $sum_hasil_drkhi = $sum_hasil_drksd = $sum_hasil_drksb = 0;

        foreach($untuk_rekap as $de => $m){
            if($m['lokasi'] == $key){
                $sum_cpohi += $m['cpohi'];
                $sum_cposd += $m['cposd'];
                $sum_cposb += $m['cposb'];

                $sum_kerhi += $m['kerhi'];
                $sum_kersd += $m['kersd'];
                $sum_kersb += $m['kersb'];
            }
        }   
        foreach($untuk_rekap as $de => $m){
            if($m['lokasi'] == $key){
                $hasil_ffchi = (($m['ffchi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['ffchi']*$m['cpohi'])/$sum_cpohi;
                $hasil_ffcsd = (($m['ffcsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['ffcsd']*$m['cposd'])/$sum_cposd;
                $hasil_ffcsb = (($m['ffcsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['ffcsb']*$m['cposb'])/$sum_cposb;
                $hasil_mschi = (($m['mschi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['mschi']*$m['cpohi'])/$sum_cpohi;
                $hasil_mscsd = (($m['mscsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['mscsd']*$m['cposd'])/$sum_cposd;
                $hasil_mscsb = (($m['mscsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['mscsb']*$m['cposb'])/$sum_cposb;
                $hasil_drchi = (($m['drchi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['drchi']*$m['cpohi'])/$sum_cpohi;
                $hasil_drcsd = (($m['drcsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['drcsd']*$m['cposd'])/$sum_cposd;
                $hasil_drcsb = (($m['drcsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['drcsb']*$m['cposb'])/$sum_cposb;

                $hasil_ffkhi = (($m['ffkhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['ffkhi']*$m['kerhi'])/$sum_kerhi;
                $hasil_ffksd = (($m['ffksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['ffksd']*$m['kersd'])/$sum_kersd;
                $hasil_ffksb = (($m['ffksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['ffksb']*$m['kersb'])/$sum_kersb;
                $hasil_mskhi = (($m['mskhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['mskhi']*$m['kerhi'])/$sum_kerhi;
                $hasil_msksd = (($m['msksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['msksd']*$m['kersd'])/$sum_kersd;
                $hasil_msksb = (($m['msksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['msksb']*$m['kersb'])/$sum_kersb;
                $hasil_drkhi = (($m['drkhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['drkhi']*$m['kerhi'])/$sum_kerhi;
                $hasil_drksd = (($m['drksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['drksd']*$m['kersd'])/$sum_kersd;
                $hasil_drksb = (($m['drksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['drksb']*$m['kersb'])/$sum_kersb;

                $sum_hasil_ffchi += $hasil_ffchi;
                $sum_hasil_ffcsd += $hasil_ffcsd;
                $sum_hasil_ffcsb += $hasil_ffcsb;
                $sum_hasil_mschi += $hasil_mschi;
                $sum_hasil_mscsd += $hasil_mscsd;
                $sum_hasil_mscsb += $hasil_mscsb;
                $sum_hasil_drchi += $hasil_drchi;
                $sum_hasil_drcsd += $hasil_drcsd;
                $sum_hasil_drcsb += $hasil_drcsb;

                $sum_hasil_ffkhi += $hasil_ffkhi;
                $sum_hasil_ffksd += $hasil_ffksd;
                $sum_hasil_ffksb += $hasil_ffksb;
                $sum_hasil_mskhi += $hasil_mskhi;
                $sum_hasil_msksd += $hasil_msksd;
                $sum_hasil_msksb += $hasil_msksb;
                $sum_hasil_drkhi += $hasil_drkhi;
                $sum_hasil_drksd += $hasil_drksd;
                $sum_hasil_drksb += $hasil_drksb;
            }
        }           

        foreach($menu4 as $key2 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key2 == 'CPO FFA'){
                    if($x == 1){
                        $hasil = $sum_hasil_ffchi;
                    }if($x == 2){
                        $hasil = $sum_hasil_ffcsd;
                    }if($x == 3){
                        $hasil = $sum_hasil_ffcsb;
                    }
                    var_dump('Get : ' . $key . ' => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='$key',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'CPO MOIST'){
                    if($x == 1){
                        $hasil = $sum_hasil_mschi;
                    }if($x == 2){
                        $hasil = $sum_hasil_mscsd;
                    }if($x == 3){
                        $hasil = $sum_hasil_mscsb;
                    }
                    var_dump('Get : ' . $key . ' => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='$key',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'CPO DIRT'){
                    if($x == 1){
                        $hasil = $sum_hasil_drchi;
                    }if($x == 2){
                        $hasil = $sum_hasil_drcsd;
                    }if($x == 3){
                        $hasil = $sum_hasil_drcsb;
                    }
                    var_dump('Get : ' . $key . ' => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='$key',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }

                if($key2 == 'KER FFA'){
                    if($x == 1){
                        $hasil = $sum_hasil_ffkhi;
                    }if($x == 2){
                        $hasil = $sum_hasil_ffksd;
                    }if($x == 3){
                        $hasil = $sum_hasil_ffksb;
                    }
                    var_dump('Get : ' . $key . ' => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='$key',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'KER MOIST'){
                    if($x == 1){
                        $hasil = $sum_hasil_mskhi;
                    }if($x == 2){
                        $hasil = $sum_hasil_msksd;
                    }if($x == 3){
                        $hasil = $sum_hasil_msksb;
                    }
                    var_dump('Get : ' . $key . ' => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='$key',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'KER DIRT'){
                    if($x == 1){
                        $hasil = $sum_hasil_drkhi;
                    }if($x == 2){
                        $hasil = $sum_hasil_drksd;
                    }if($x == 3){
                        $hasil = $sum_hasil_drksb;
                    }
                    var_dump('Get : ' . $key . ' => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='$key',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
            }
        }          
    }
    // =================================== FFA PER REGION
    foreach($list as $key => $lokasi){ // $key = lokasi
        foreach($lokasi as $key1 => $region){ // $key1 = region            
            $sum_cpohi = $sum_cposd = $sum_cposb = 0;
            $sum_kerhi = $sum_kersd = $sum_kersb = 0;
            $hasil_ffchi = $hasil_ffcsd = $hasil_ffcsb = $sum_hasil_ffchi = $sum_hasil_ffcsd = $sum_hasil_ffcsb = 0;
            $hasil_mschi = $hasil_mscsd = $hasil_mscsb = $sum_hasil_mschi = $sum_hasil_mscsd = $sum_hasil_mscsb = 0;
            $hasil_drchi = $hasil_drcsd = $hasil_drcsb = $sum_hasil_drchi = $sum_hasil_drcsd = $sum_hasil_drcsb = 0;
            $hasil_ffkhi = $hasil_ffksd = $hasil_ffksb = $sum_hasil_ffkhi = $sum_hasil_ffksd = $sum_hasil_ffksb = 0;
            $hasil_mskhi = $hasil_msksd = $hasil_msksb = $sum_hasil_mskhi = $sum_hasil_msksd = $sum_hasil_msksb = 0;
            $hasil_drkhi = $hasil_drksd = $hasil_drksb = $sum_hasil_drkhi = $sum_hasil_drksd = $sum_hasil_drksb = 0; 
            foreach($untuk_rekap as $de => $m){
                if($m['region'] == $key1){
                    $sum_cpohi += $m['cpohi'];
                    $sum_cposd += $m['cposd'];
                    $sum_cposb += $m['cposb'];
                    $sum_kerhi += $m['kerhi'];
                    $sum_kersd += $m['kersd'];
                    $sum_kersb += $m['kersb'];
                }
            }   
            foreach($untuk_rekap as $de => $m){
                if($m['region'] == $key1){
                    $hasil_ffchi = (($m['ffchi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['ffchi']*$m['cpohi'])/$sum_cpohi;
                    $hasil_ffcsd = (($m['ffcsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['ffcsd']*$m['cposd'])/$sum_cposd;
                    $hasil_ffcsb = (($m['ffcsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['ffcsb']*$m['cposb'])/$sum_cposb;
                    $hasil_mschi = (($m['mschi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['mschi']*$m['cpohi'])/$sum_cpohi;
                    $hasil_mscsd = (($m['mscsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['mscsd']*$m['cposd'])/$sum_cposd;
                    $hasil_mscsb = (($m['mscsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['mscsb']*$m['cposb'])/$sum_cposb;
                    $hasil_drchi = (($m['drchi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['drchi']*$m['cpohi'])/$sum_cpohi;
                    $hasil_drcsd = (($m['drcsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['drcsd']*$m['cposd'])/$sum_cposd;
                    $hasil_drcsb = (($m['drcsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['drcsb']*$m['cposb'])/$sum_cposb;

                    $hasil_ffkhi = (($m['ffkhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['ffkhi']*$m['kerhi'])/$sum_kerhi;
                    $hasil_ffksd = (($m['ffksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['ffksd']*$m['kersd'])/$sum_kersd;
                    $hasil_ffksb = (($m['ffksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['ffksb']*$m['kersb'])/$sum_kersb;
                    $hasil_mskhi = (($m['mskhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['mskhi']*$m['kerhi'])/$sum_kerhi;
                    $hasil_msksd = (($m['msksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['msksd']*$m['kersd'])/$sum_kersd;
                    $hasil_msksb = (($m['msksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['msksb']*$m['kersb'])/$sum_kersb;
                    $hasil_drkhi = (($m['drkhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['drkhi']*$m['kerhi'])/$sum_kerhi;
                    $hasil_drksd = (($m['drksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['drksd']*$m['kersd'])/$sum_kersd;
                    $hasil_drksb = (($m['drksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['drksb']*$m['kersb'])/$sum_kersb;

                    $sum_hasil_ffchi += $hasil_ffchi;
                    $sum_hasil_ffcsd += $hasil_ffcsd;
                    $sum_hasil_ffcsb += $hasil_ffcsb;
                    $sum_hasil_mschi += $hasil_mschi;
                    $sum_hasil_mscsd += $hasil_mscsd;
                    $sum_hasil_mscsb += $hasil_mscsb;
                    $sum_hasil_drchi += $hasil_drchi;
                    $sum_hasil_drcsd += $hasil_drcsd;
                    $sum_hasil_drcsb += $hasil_drcsb;

                    $sum_hasil_ffkhi += $hasil_ffkhi;
                    $sum_hasil_ffksd += $hasil_ffksd;
                    $sum_hasil_ffksb += $hasil_ffksb;
                    $sum_hasil_mskhi += $hasil_mskhi;
                    $sum_hasil_msksd += $hasil_msksd;
                    $sum_hasil_msksb += $hasil_msksb;
                    $sum_hasil_drkhi += $hasil_drkhi;
                    $sum_hasil_drksd += $hasil_drksd;
                    $sum_hasil_drksb += $hasil_drksb;
                }
            }           

            foreach($menu4 as $key2 => $v){
                $x = 0;
                foreach($v as $dat2){
                    $x++;
                    if($key2 == 'CPO FFA'){
                        if($x == 1){
                            $hasil = $sum_hasil_ffchi;
                        }if($x == 2){
                            $hasil = $sum_hasil_ffcsd;
                        }if($x == 3){
                            $hasil = $sum_hasil_ffcsb;
                        }
                        var_dump('Get : ' . $key1 . ' => ' . $dat2[1] . ' => ' . $hasil );
                        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$key1',  
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t='$hasil' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            $t='$hasil'
                        ");
                    }
                    if($key2 == 'CPO MOIST'){
                        if($x == 1){
                            $hasil = $sum_hasil_mschi;
                        }if($x == 2){
                            $hasil = $sum_hasil_mscsd;
                        }if($x == 3){
                            $hasil = $sum_hasil_mscsb;
                        }
                        var_dump('Get : ' . $key1 . ' => ' . $dat2[1] . ' => ' . $hasil );
                        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$key1',  
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t='$hasil' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            $t='$hasil'
                        ");
                    }
                    if($key2 == 'CPO DIRT'){
                        if($x == 1){
                            $hasil = $sum_hasil_drchi;
                        }if($x == 2){
                            $hasil = $sum_hasil_drcsd;
                        }if($x == 3){
                            $hasil = $sum_hasil_drcsb;
                        }
                        var_dump('Get : ' . $key1 . ' => ' . $dat2[1] . ' => ' . $hasil );
                        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$key1',  
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t='$hasil' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            $t='$hasil'
                        ");
                    }
    
                    if($key2 == 'KER FFA'){
                        if($x == 1){
                            $hasil = $sum_hasil_ffkhi;
                        }if($x == 2){
                            $hasil = $sum_hasil_ffksd;
                        }if($x == 3){
                            $hasil = $sum_hasil_ffksb;
                        }
                        var_dump('Get : ' . $key1 . ' => ' . $dat2[1] . ' => ' . $hasil );
                        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$key1',  
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t='$hasil' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            $t='$hasil'
                        ");
                    }
                    if($key2 == 'KER MOIST'){
                        if($x == 1){
                            $hasil = $sum_hasil_mskhi;
                        }if($x == 2){
                            $hasil = $sum_hasil_msksd;
                        }if($x == 3){
                            $hasil = $sum_hasil_msksb;
                        }
                        var_dump('Get : ' . $key1 . ' => ' . $dat2[1] . ' => ' . $hasil );
                        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$key1',  
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t='$hasil' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            $t='$hasil'
                        ");
                    }
                    if($key2 == 'KER DIRT'){
                        if($x == 1){
                            $hasil = $sum_hasil_drkhi;
                        }if($x == 2){
                            $hasil = $sum_hasil_drksd;
                        }if($x == 3){
                            $hasil = $sum_hasil_drksb;
                        }
                        var_dump('Get : ' . $key1 . ' => ' . $dat2[1] . ' => ' . $hasil );
                        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$key1',  
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t='$hasil' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            $t='$hasil'
                        ");
                    }
                }
            }
        }            
    }
    // =================================== FFA PER AREA
    foreach($list as $key => $lokasi){ // $key = lokasi
        foreach($lokasi as $key1 => $region){ // $key1 = region            
            foreach($region['area'] as $key2 => $mill){ //$key2 = area 
                $sum_cpohi = $sum_cposd = $sum_cposb = 0;
            $sum_kerhi = $sum_kersd = $sum_kersb = 0;
            $hasil_ffchi = $hasil_ffcsd = $hasil_ffcsb = $sum_hasil_ffchi = $sum_hasil_ffcsd = $sum_hasil_ffcsb = 0;
            $hasil_mschi = $hasil_mscsd = $hasil_mscsb = $sum_hasil_mschi = $sum_hasil_mscsd = $sum_hasil_mscsb = 0;
            $hasil_drchi = $hasil_drcsd = $hasil_drcsb = $sum_hasil_drchi = $sum_hasil_drcsd = $sum_hasil_drcsb = 0;
            $hasil_ffkhi = $hasil_ffksd = $hasil_ffksb = $sum_hasil_ffkhi = $sum_hasil_ffksd = $sum_hasil_ffksb = 0;
            $hasil_mskhi = $hasil_msksd = $hasil_msksb = $sum_hasil_mskhi = $sum_hasil_msksd = $sum_hasil_msksb = 0;
            $hasil_drkhi = $hasil_drksd = $hasil_drksb = $sum_hasil_drkhi = $sum_hasil_drksd = $sum_hasil_drksb = 0; 
            foreach($untuk_rekap as $de => $m){
                if($m['area'] == $key2){
                    $sum_cpohi += $m['cpohi'];
                    $sum_cposd += $m['cposd'];
                    $sum_cposb += $m['cposb'];
                    $sum_kerhi += $m['kerhi'];
                    $sum_kersd += $m['kersd'];
                    $sum_kersb += $m['kersb'];
                }
            }   
            foreach($untuk_rekap as $de => $m){
                if($m['area'] == $key2){
                    $hasil_ffchi = (($m['ffchi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['ffchi']*$m['cpohi'])/$sum_cpohi;
                    $hasil_ffcsd = (($m['ffcsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['ffcsd']*$m['cposd'])/$sum_cposd;
                    $hasil_ffcsb = (($m['ffcsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['ffcsb']*$m['cposb'])/$sum_cposb;
                    $hasil_mschi = (($m['mschi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['mschi']*$m['cpohi'])/$sum_cpohi;
                    $hasil_mscsd = (($m['mscsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['mscsd']*$m['cposd'])/$sum_cposd;
                    $hasil_mscsb = (($m['mscsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['mscsb']*$m['cposb'])/$sum_cposb;
                    $hasil_drchi = (($m['drchi']*$m['cpohi']) == 0 || $sum_cpohi == 0) ? 0 : ($m['drchi']*$m['cpohi'])/$sum_cpohi;
                    $hasil_drcsd = (($m['drcsd']*$m['cposd']) == 0 || $sum_cposd == 0) ? 0 : ($m['drcsd']*$m['cposd'])/$sum_cposd;
                    $hasil_drcsb = (($m['drcsb']*$m['cposb']) == 0 || $sum_cposb == 0) ? 0 : ($m['drcsb']*$m['cposb'])/$sum_cposb;

                    $hasil_ffkhi = (($m['ffkhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['ffkhi']*$m['kerhi'])/$sum_kerhi;
                    $hasil_ffksd = (($m['ffksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['ffksd']*$m['kersd'])/$sum_kersd;
                    $hasil_ffksb = (($m['ffksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['ffksb']*$m['kersb'])/$sum_kersb;
                    $hasil_mskhi = (($m['mskhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['mskhi']*$m['kerhi'])/$sum_kerhi;
                    $hasil_msksd = (($m['msksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['msksd']*$m['kersd'])/$sum_kersd;
                    $hasil_msksb = (($m['msksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['msksb']*$m['kersb'])/$sum_kersb;
                    $hasil_drkhi = (($m['drkhi']*$m['kerhi']) == 0 || $sum_kerhi == 0) ? 0 : ($m['drkhi']*$m['kerhi'])/$sum_kerhi;
                    $hasil_drksd = (($m['drksd']*$m['kersd']) == 0 || $sum_kersd == 0) ? 0 : ($m['drksd']*$m['kersd'])/$sum_kersd;
                    $hasil_drksb = (($m['drksb']*$m['kersb']) == 0 || $sum_kersb == 0) ? 0 : ($m['drksb']*$m['kersb'])/$sum_kersb;

                    $sum_hasil_ffchi += $hasil_ffchi;
                    $sum_hasil_ffcsd += $hasil_ffcsd;
                    $sum_hasil_ffcsb += $hasil_ffcsb;
                    $sum_hasil_mschi += $hasil_mschi;
                    $sum_hasil_mscsd += $hasil_mscsd;
                    $sum_hasil_mscsb += $hasil_mscsb;
                    $sum_hasil_drchi += $hasil_drchi;
                    $sum_hasil_drcsd += $hasil_drcsd;
                    $sum_hasil_drcsb += $hasil_drcsb;

                    $sum_hasil_ffkhi += $hasil_ffkhi;
                    $sum_hasil_ffksd += $hasil_ffksd;
                    $sum_hasil_ffksb += $hasil_ffksb;
                    $sum_hasil_mskhi += $hasil_mskhi;
                    $sum_hasil_msksd += $hasil_msksd;
                    $sum_hasil_msksb += $hasil_msksb;
                    $sum_hasil_drkhi += $hasil_drkhi;
                    $sum_hasil_drksd += $hasil_drksd;
                    $sum_hasil_drksb += $hasil_drksb;
                }
            }            

                foreach($menu4 as $key3 => $v){
                    $x = 0;
                    foreach($v as $dat2){
                        $x++;
                        if($key3 == 'CPO FFA'){
                            if($x == 1){
                                $hasil = $sum_hasil_ffchi;
                            }if($x == 2){
                                $hasil = $sum_hasil_ffcsd;
                            }if($x == 3){
                                $hasil = $sum_hasil_ffcsb;
                            }
                            var_dump('Get : ' . $key2 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key2',  
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                $t='$hasil'
                            ");
                        }
                        if($key3 == 'CPO MOIST'){
                            if($x == 1){
                                $hasil = $sum_hasil_mschi;
                            }if($x == 2){
                                $hasil = $sum_hasil_mscsd;
                            }if($x == 3){
                                $hasil = $sum_hasil_mscsb;
                            }
                            var_dump('Get : ' . $key2 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key2',  
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                $t='$hasil'
                            ");
                        }
                        if($key3 == 'CPO DIRT'){
                            if($x == 1){
                                $hasil = $sum_hasil_drchi;
                            }if($x == 2){
                                $hasil = $sum_hasil_drcsd;
                            }if($x == 3){
                                $hasil = $sum_hasil_drcsb;
                            }
                            var_dump('Get : ' . $key2 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key2',  
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                $t='$hasil'
                            ");
                        }
        
                        if($key3 == 'KER FFA'){
                            if($x == 1){
                                $hasil = $sum_hasil_ffkhi;
                            }if($x == 2){
                                $hasil = $sum_hasil_ffksd;
                            }if($x == 3){
                                $hasil = $sum_hasil_ffksb;
                            }
                            var_dump('Get : ' . $key2 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key2',  
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                $t='$hasil'
                            ");
                        }
                        if($key3 == 'KER MOIST'){
                            if($x == 1){
                                $hasil = $sum_hasil_mskhi;
                            }if($x == 2){
                                $hasil = $sum_hasil_msksd;
                            }if($x == 3){
                                $hasil = $sum_hasil_msksb;
                            }
                            var_dump('Get : ' . $key2 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key2',  
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                $t='$hasil'
                            ");
                        }
                        if($key3 == 'KER DIRT'){
                            if($x == 1){
                                $hasil = $sum_hasil_drkhi;
                            }if($x == 2){
                                $hasil = $sum_hasil_drksd;
                            }if($x == 3){
                                $hasil = $sum_hasil_drksb;
                            }
                            var_dump('Get : ' . $key2 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key2',  
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                $t='$hasil'
                            ");
                        }
                    }
                }
            }
        }            
    }

    // =========================== HASIL LOSSES OLAH (OIL & KERNEL) ====================================
    $query_los = mysqli_query($conn_lhpp,"SELECT 
        b.MILLCODE AS MILL,
        b.TANGGAL AS TGL,
        a.TBS_OLAH,
        b.OIL_EMPTY_BUNCH as oil_emt,
        b.OIL_PRESS_CAKE as oil_pcf,
        b.OIL_NUT_EX_PRESS as oil_nut,
        b.OIL_EFFLUENT as oil_eff,
        b.OIL_FRUIT_LOSS as oil_fru,
        b.TOT_OIL_LOSS as oil_ttl,

        b.KER_FBR_CYC as ker_cyc,
        b.KER_LTDS as ker_ltd,
        b.KER_CLAYBATH as ker_cla,
        b.KER_FRUIT_LOSS as ker_fru,
        b.TOT_KER_LOSS as ker_ttl

        FROM t_losses_olah b
        LEFT JOIN t_buah_msk_diolah a ON a.MILLCODE=b.MILLCODE and a.TANGGAL=b.TANGGAL
        where b.TANGGAL between '$tgl_awal_tahun' and '$tgl_sampai' order by b.TANGGAL ASC ");
        //Fruit Losess=>oil_fru, Empty Bunch=>oil_emt, Press Cake Fibre=>oil_pcf, Nut=>oil_nut, Final Effluent=>oil_eff, Total=>oil_ttl
        //Fruit Losess=>ker_fru, Cyclone Fibre=>ker_cyc, LTDS=>ker_ltd, Claybath=>ker_cla, Total=>ker_ttl

    $arr_per_mill = array();
    foreach($attr_mill as $key1 => $m1){ 
        $olh_olh1 = $olh_olh2 = 0;
        $olh_olhs1 = $olh_olhs2 = 0;
        $oil_emt1 = $oil_pcf1 = $oil_nut1 = $oil_eff1 = $oil_fru1 = $oil_ttl1 =
        $ker_cyc1 = $ker_ltd1 = $ker_cla1 = $ker_fru1 = $ker_ttl1 = 0;
        $oil_emt2 = $oil_pcf2 = $oil_nut2 = $oil_eff2 = $oil_fru2 = $oil_ttl2 =
        $ker_cyc2 = $ker_ltd2 = $ker_cla2 = $ker_fru2 = $ker_ttl2 = 0;

        $oil_emt_sd_hl = $oil_emt_sb_hl = 0;
        $oil_pcf_sd_hl = $oil_pcf_sb_hl = 0;
        $oil_nut_sd_hl = $oil_nut_sb_hl = 0;
        $oil_eff_sd_hl = $oil_eff_sb_hl = 0;
        $oil_fru_sd_hl = $oil_fru_sb_hl = 0;
        $oil_ttl_sd_hl = $oil_ttl_sb_hl = 0;

        $ker_cyc_sd_hl = $ker_cyc_sb_hl = 0;
        $ker_ltd_sd_hl = $ker_ltd_sb_hl = 0;
        $ker_cla_sd_hl = $ker_cla_sb_hl = 0;
        $ker_fru_sd_hl = $ker_fru_sb_hl = 0;
        $ker_ttl_sd_hl = $ker_ttl_sb_hl = 0;


        $olh_olhsd = $olh_olhsb = 0;
        foreach($period1 as $date){
            $tgl0 = $date->format("Y-m-d H:i:s");
            $tgl1 = $date->format("Y-m-d");
            $tgl2 = date('Y-m-d',strtotime ( '-1 day' , strtotime ( $tgl0 ) ));
            
            foreach($query_los as $key2 => $m2){
                if($m2['MILL'] == $m1['MILL'] && $m2['TGL'] >= $tgl_mulai && $m2['TGL'] <= $tgl1 ){
                    $olh_olh1 = $m2['TBS_OLAH'];
                    $oil_emt1 = $m2['oil_emt'];
                    $oil_pcf1 = $m2['oil_pcf'];
                    $oil_nut1 = $m2['oil_nut'];
                    $oil_eff1 = $m2['oil_eff'];
                    $oil_fru1 = $m2['oil_fru'];
                    $oil_ttl1 = $m2['oil_ttl'];
                    $ker_cyc1 = $m2['ker_cyc'];
                    $ker_ltd1 = $m2['ker_ltd'];
                    $ker_cla1 = $m2['ker_cla'];
                    $ker_fru1 = $m2['ker_fru'];
                    $ker_ttl1 = $m2['ker_ttl']; 
                }
                if($m2['MILL'] == $m1['MILL'] && $m2['TGL'] == $tgl1){ 
                    $olh_olh2 = $m2['TBS_OLAH'];                   
                    $oil_emt2 = $m2['oil_emt'];
                    $oil_pcf2 = $m2['oil_pcf'];
                    $oil_nut2 = $m2['oil_nut'];
                    $oil_eff2 = $m2['oil_eff'];
                    $oil_fru2 = $m2['oil_fru'];
                    $oil_ttl2 = $m2['oil_ttl'];
                    $ker_cyc2 = $m2['ker_cyc'];
                    $ker_ltd2 = $m2['ker_ltd'];
                    $ker_cla2 = $m2['ker_cla'];
                    $ker_fru2 = $m2['ker_fru'];
                    $ker_ttl2 = $m2['ker_ttl']; 

                    $olh_olh2 = $m2['TBS_OLAH'];
                    $olh_olhsb += $m2['TBS_OLAH'];
                    $olh_olhs2 = $olh_olhsb-$m2['TBS_OLAH'];
                }
            }

            $oil_emtl1 = $oil_emtl2 = 0;
            $oil_pcfl1 = $oil_pcfl2 = 0;
            $oil_nutl1 = $oil_nutl2 = 0;
            $oil_effl1 = $oil_effl2 = 0;
            $oil_frul1 = $oil_frul2 = 0;
            $oil_ttll1 = $oil_ttll2 = 0;

            $ker_cycl1 = $ker_cycl2 = 0;
            $ker_ltdl1 = $ker_ltdl2 = 0;
            $ker_clal1 = $ker_clal2 = 0;
            $ker_frul1 = $ker_frul2 = 0;
            $ker_ttll1 = $ker_ttll2 = 0;
            foreach($arr_per_mill as $key3 => $x){
                if( $x['MILL'] == $m1['MILL'] && date('Y-m-d', strtotime($tgl2)) == $x['TGL']){
                    $oil_emtl1 = $x['oil_emt_sdl'];
                    $oil_emtl2 = $x['oil_emt_sbl'];
                    $oil_pcfl1 = $x['oil_pcf_sdl'];
                    $oil_pcfl2 = $x['oil_pcf_sbl'];
                    $oil_nutl1 = $x['oil_nut_sdl'];
                    $oil_nutl2 = $x['oil_nut_sbl'];
                    $oil_effl1 = $x['oil_eff_sdl'];
                    $oil_effl2 = $x['oil_eff_sbl'];
                    $oil_frul1 = $x['oil_fru_sdl'];
                    $oil_frul2 = $x['oil_fru_sbl'];
                    $oil_ttll1 = $x['oil_ttl_sdl'];
                    $oil_ttll2 = $x['oil_ttl_sbl'];

                    $ker_cycl1 = $x['ker_cyc_sdl'];
                    $ker_cycl2 = $x['ker_cyc_sbl'];
                    $ker_ltdl1 = $x['ker_ltd_sdl'];
                    $ker_ltdl2 = $x['ker_ltd_sbl'];
                    $ker_clal1 = $x['ker_cla_sdl'];
                    $ker_clal2 = $x['ker_cla_sbl'];
                    $ker_frul1 = $x['ker_fru_sdl'];
                    $ker_frul2 = $x['ker_fru_sbl'];
                    $ker_ttll1 = $x['ker_ttl_sdl'];
                    $ker_ttll2 = $x['ker_ttl_sbl'];
                }
            }

            if(date('d', strtotime($tgl1)) == 1){
                $olh_olhsd = $olh_olh1;
                $olh_olhs1 = $olh_olh1;
                $oil_emt_sd_hl = $oil_emt1;
                $oil_pcf_sd_hl = $oil_pcf1;
                $oil_nut_sd_hl = $oil_nut1;
                $oil_eff_sd_hl = $oil_eff1;
                $oil_fru_sd_hl = $oil_fru1;
                $oil_ttl_sd_hl = $oil_ttl1;

                $ker_cyc_sd_hl = $ker_cyc1;
                $ker_ltd_sd_hl = $ker_ltd1;
                $ker_cla_sd_hl = $ker_cla1;
                $ker_fru_sd_hl = $ker_fru1;
                $ker_ttl_sd_hl = $ker_ttl1;

            }else{
                $olh_olhsd += $olh_olh1;
                $olh_olhs1 = $olh_olhsd-$olh_olh1;
                $oil_emt_sd_hl = $oil_emtl1;
                $oil_pcf_sd_hl = $oil_pcfl1;
                $oil_nut_sd_hl = $oil_nutl1;
                $oil_eff_sd_hl = $oil_effl1;
                $oil_fru_sd_hl = $oil_frul1;
                $oil_ttl_sd_hl = $oil_ttll1;

                $ker_cyc_sd_hl = $ker_cycl1;
                $ker_ltd_sd_hl = $ker_ltdl1;
                $ker_cla_sd_hl = $ker_clal1;
                $ker_fru_sd_hl = $ker_frul1;
                $ker_ttl_sd_hl = $ker_ttll1;
                
            }
            if(date('d', strtotime($tgl1)) == 1){ // SDHI
                $oil_emt_sdi = $oil_emt_sd_hl;
                $oil_pcf_sdi = $oil_pcf_sd_hl;
                $oil_nut_sdi = $oil_nut_sd_hl;
                $oil_eff_sdi = $oil_eff_sd_hl;
                $oil_fru_sdi = $oil_fru_sd_hl;
                $oil_ttl_sdi = $oil_ttl_sd_hl;

                $ker_cyc_sdi = $ker_cyc_sd_hl;
                $ker_ltd_sdi = $ker_ltd_sd_hl;
                $ker_cla_sdi = $ker_cla_sd_hl;
                $ker_fru_sdi = $ker_fru_sd_hl;
                $ker_ttl_sdi = $ker_ttl_sd_hl;
            }else{
                $oil_emt_sdi = (($olh_olh1*$oil_emt1)+($olh_olhs1*$oil_emt_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$oil_emt1)+($olh_olhs1*$oil_emt_sd_hl))/$olh_olhsd;
                $oil_pcf_sdi = (($olh_olh1*$oil_pcf1)+($olh_olhs1*$oil_pcf_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$oil_pcf1)+($olh_olhs1*$oil_pcf_sd_hl))/$olh_olhsd;
                $oil_nut_sdi = (($olh_olh1*$oil_nut1)+($olh_olhs1*$oil_nut_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$oil_nut1)+($olh_olhs1*$oil_nut_sd_hl))/$olh_olhsd;
                $oil_eff_sdi = (($olh_olh1*$oil_eff1)+($olh_olhs1*$oil_eff_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$oil_eff1)+($olh_olhs1*$oil_eff_sd_hl))/$olh_olhsd;
                $oil_fru_sdi = (($olh_olh1*$oil_fru1)+($olh_olhs1*$oil_fru_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$oil_fru1)+($olh_olhs1*$oil_fru_sd_hl))/$olh_olhsd;
                $oil_ttl_sdi = (($olh_olh1*$oil_ttl1)+($olh_olhs1*$oil_ttl_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$oil_ttl1)+($olh_olhs1*$oil_ttl_sd_hl))/$olh_olhsd;

                $ker_cyc_sdi = (($olh_olh1*$ker_cyc1)+($olh_olhs1*$ker_cyc_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$ker_cyc1)+($olh_olhs1*$ker_cyc_sd_hl))/$olh_olhsd;
                $ker_ltd_sdi = (($olh_olh1*$ker_ltd1)+($olh_olhs1*$ker_ltd_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$ker_ltd1)+($olh_olhs1*$ker_ltd_sd_hl))/$olh_olhsd;
                $ker_cla_sdi = (($olh_olh1*$ker_cla1)+($olh_olhs1*$ker_cla_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$ker_cla1)+($olh_olhs1*$ker_cla_sd_hl))/$olh_olhsd;
                $ker_fru_sdi = (($olh_olh1*$ker_fru1)+($olh_olhs1*$ker_fru_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$ker_fru1)+($olh_olhs1*$ker_fru_sd_hl))/$olh_olhsd;
                $ker_ttl_sdi = (($olh_olh1*$ker_ttl1)+($olh_olhs1*$ker_ttl_sd_hl) == 0 || $olh_olhsd == 0) ? 0 : (($olh_olh1*$ker_ttl1)+($olh_olhs1*$ker_ttl_sd_hl))/$olh_olhsd;
            }

            if($olh_olh2 == 0 || $olh_olhsb == 0){ // SDBI
                $oil_emt_sbi = 0;
                $oil_pcf_sbi = 0;
                $oil_nut_sbi = 0;
                $oil_eff_sbi = 0;
                $oil_fru_sbi = 0;
                $oil_ttl_sbi = 0;
                $ker_cyc_sbi = 0;
                $ker_ltd_sbi = 0;
                $ker_cla_sbi = 0;
                $ker_fru_sbi = 0;
                $ker_ttl_sbi = 0;
            }else{
                $oil_emt_sbi = (($olh_olh2*$oil_emt2)+($olh_olhs2*$oil_emtl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$oil_emt2)+($olh_olhs2*$oil_emtl2))/$olh_olhsb;
                $oil_pcf_sbi = (($olh_olh2*$oil_pcf2)+($olh_olhs2*$oil_pcfl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$oil_pcf2)+($olh_olhs2*$oil_pcfl2))/$olh_olhsb;
                $oil_nut_sbi = (($olh_olh2*$oil_nut2)+($olh_olhs2*$oil_nutl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$oil_nut2)+($olh_olhs2*$oil_nutl2))/$olh_olhsb;
                $oil_eff_sbi = (($olh_olh2*$oil_eff2)+($olh_olhs2*$oil_effl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$oil_eff2)+($olh_olhs2*$oil_effl2))/$olh_olhsb;
                $oil_fru_sbi = (($olh_olh2*$oil_fru2)+($olh_olhs2*$oil_frul2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$oil_fru2)+($olh_olhs2*$oil_frul2))/$olh_olhsb;
                $oil_ttl_sbi = (($olh_olh2*$oil_ttl2)+($olh_olhs2*$oil_ttll2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$oil_ttl2)+($olh_olhs2*$oil_ttll2))/$olh_olhsb;

                $ker_cyc_sbi = (($olh_olh2*$ker_cyc2)+($olh_olhs2*$ker_cycl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$ker_cyc2)+($olh_olhs2*$ker_cycl2))/$olh_olhsb;
                $ker_ltd_sbi = (($olh_olh2*$ker_ltd2)+($olh_olhs2*$ker_ltdl2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$ker_ltd2)+($olh_olhs2*$ker_ltdl2))/$olh_olhsb;
                $ker_cla_sbi = (($olh_olh2*$ker_cla2)+($olh_olhs2*$ker_clal2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$ker_cla2)+($olh_olhs2*$ker_clal2))/$olh_olhsb;
                $ker_fru_sbi = (($olh_olh2*$ker_fru2)+($olh_olhs2*$ker_frul2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$ker_fru2)+($olh_olhs2*$ker_frul2))/$olh_olhsb;
                $ker_ttl_sbi = (($olh_olh2*$ker_ttl2)+($olh_olhs2*$ker_ttll2) == 0 || $olh_olhsb == 0) ? 0 : (($olh_olh2*$ker_ttl2)+($olh_olhs2*$ker_ttll2))/$olh_olhsb;
            }
            if($oil_emt_sbi == 0){ $oil_emt_sbi = $oil_emtl2; }else{ $oil_emt_sbi = $oil_emt_sbi; }
            if($oil_pcf_sbi == 0){ $oil_pcf_sbi = $oil_pcfl2; }else{ $oil_pcf_sbi = $oil_pcf_sbi; }
            if($oil_nut_sbi == 0){ $oil_nut_sbi = $oil_nutl2; }else{ $oil_nut_sbi = $oil_nut_sbi; }
            if($oil_eff_sbi == 0){ $oil_eff_sbi = $oil_effl2; }else{ $oil_eff_sbi = $oil_eff_sbi; }
            if($oil_fru_sbi == 0){ $oil_fru_sbi = $oil_frul2; }else{ $oil_fru_sbi = $oil_fru_sbi; }
            if($oil_ttl_sbi == 0){ $oil_ttl_sbi = $oil_ttll2; }else{ $oil_ttl_sbi = $oil_ttl_sbi; }

            if($ker_cyc_sbi == 0){ $ker_cyc_sbi = $ker_cycl2; }else{ $ker_cyc_sbi = $ker_cyc_sbi; }
            if($ker_ltd_sbi == 0){ $ker_ltd_sbi = $ker_ltdl2; }else{ $ker_ltd_sbi = $ker_ltd_sbi; }
            if($ker_cla_sbi == 0){ $ker_cla_sbi = $ker_clal2; }else{ $ker_cla_sbi = $ker_cla_sbi; }
            if($ker_fru_sbi == 0){ $ker_fru_sbi = $ker_frul2; }else{ $ker_fru_sbi = $ker_fru_sbi; }
            if($ker_ttl_sbi == 0){ $ker_ttl_sbi = $ker_ttll2; }else{ $ker_ttl_sbi = $ker_ttl_sbi; }

            array_push($arr_per_mill, array(
                'MILL' => $m1['MILL'],
                'TGL' => date('Y-m-d', strtotime($tgl1)),
                'olh_olh_thi' => $olh_olh2,
                'oil_emt_thi' => $oil_emt2,
                'oil_pcf_thi' => $oil_pcf2,
                'oil_nut_thi' => $oil_nut2,
                'oil_eff_thi' => $oil_eff2,
                'oil_fru_thi' => $oil_fru2,
                'oil_ttl_thi' => $oil_ttl2,
                'ker_cyc_thi' => $ker_cyc2,
                'ker_ltd_thi' => $ker_ltd2,
                'ker_cla_thi' => $ker_cla2,
                'ker_fru_thi' => $ker_fru2,
                'ker_ttl_thi' => $ker_ttl2,

                'olh_olh_sdi' => $olh_olhsd,
                'olh_olh_sdl' => $olh_olhs1,                
                'oil_emt_sdl' => $oil_emt_sdi,
                'oil_pcf_sdl' => $oil_pcf_sdi,
                'oil_nut_sdl' => $oil_nut_sdi,
                'oil_eff_sdl' => $oil_eff_sdi,
                'oil_fru_sdl' => $oil_fru_sdi,
                'oil_ttl_sdl' => $oil_ttl_sdi,
                'ker_cyc_sdl' => $ker_cyc_sdi,
                'ker_ltd_sdl' => $ker_ltd_sdi,
                'ker_cla_sdl' => $ker_cla_sdi,
                'ker_fru_sdl' => $ker_fru_sdi,
                'ker_ttl_sdl' => $ker_ttl_sdi,

                'olh_olh_sbi' => $olh_olhsb,
                'olh_olh_sbl' => $olh_olhs2,                
                'oil_emt_sbl' => $oil_emt_sbi,
                'oil_pcf_sbl' => $oil_pcf_sbi,
                'oil_nut_sbl' => $oil_nut_sbi,
                'oil_eff_sbl' => $oil_eff_sbi,
                'oil_fru_sbl' => $oil_fru_sbi,
                'oil_ttl_sbl' => $oil_ttl_sbi,
                'ker_cyc_sbl' => $ker_cyc_sbi,
                'ker_ltd_sbl' => $ker_ltd_sbi,
                'ker_cla_sbl' => $ker_cla_sbi,
                'ker_fru_sbl' => $ker_fru_sbi,
                'ker_ttl_sbl' => $ker_ttl_sbi,
            ));
        }
    }
    // echo json_encode($arr_per_mill);
    // =================================== FFA PER MILL
    $untuk_rekap = array();
    foreach($attr_mill as $key => $row){
        foreach($arr_per_mill as $key1 => $m){
            if($m['MILL'] == $row['MILL'] && $m['TGL'] == $tgl_sampai){
                $oil_emt_sdi = (($m['olh_olh_thi']*$m['oil_emt_thi'])+($m['olh_olh_sdl']*$m['oil_emt_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_emt_thi'])+($m['olh_olh_sdl']*$m['oil_emt_sdl']))/$m['olh_olh_sdi']; 
                $oil_emt_sbi = (($m['olh_olh_thi']*$m['oil_emt_thi'])+($m['olh_olh_sbl']*$m['oil_emt_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_emt_thi'])+($m['olh_olh_sbl']*$m['oil_emt_sbl']))/$m['olh_olh_sbi']; 
                $oil_pcf_sdi = (($m['olh_olh_thi']*$m['oil_pcf_thi'])+($m['olh_olh_sdl']*$m['oil_pcf_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_pcf_thi'])+($m['olh_olh_sdl']*$m['oil_pcf_sdl']))/$m['olh_olh_sdi']; 
                $oil_pcf_sbi = (($m['olh_olh_thi']*$m['oil_pcf_thi'])+($m['olh_olh_sbl']*$m['oil_pcf_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_pcf_thi'])+($m['olh_olh_sbl']*$m['oil_pcf_sbl']))/$m['olh_olh_sbi']; 
                $oil_nut_sdi = (($m['olh_olh_thi']*$m['oil_nut_thi'])+($m['olh_olh_sdl']*$m['oil_nut_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_nut_thi'])+($m['olh_olh_sdl']*$m['oil_nut_sdl']))/$m['olh_olh_sdi']; 
                $oil_nut_sbi = (($m['olh_olh_thi']*$m['oil_nut_thi'])+($m['olh_olh_sbl']*$m['oil_nut_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_nut_thi'])+($m['olh_olh_sbl']*$m['oil_nut_sbl']))/$m['olh_olh_sbi']; 
                $oil_eff_sdi = (($m['olh_olh_thi']*$m['oil_eff_thi'])+($m['olh_olh_sdl']*$m['oil_eff_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_eff_thi'])+($m['olh_olh_sdl']*$m['oil_eff_sdl']))/$m['olh_olh_sdi']; 
                $oil_eff_sbi = (($m['olh_olh_thi']*$m['oil_eff_thi'])+($m['olh_olh_sbl']*$m['oil_eff_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_eff_thi'])+($m['olh_olh_sbl']*$m['oil_eff_sbl']))/$m['olh_olh_sbi']; 
                $oil_fru_sdi = (($m['olh_olh_thi']*$m['oil_fru_thi'])+($m['olh_olh_sdl']*$m['oil_fru_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_fru_thi'])+($m['olh_olh_sdl']*$m['oil_fru_sdl']))/$m['olh_olh_sdi']; 
                $oil_fru_sbi = (($m['olh_olh_thi']*$m['oil_fru_thi'])+($m['olh_olh_sbl']*$m['oil_fru_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_fru_thi'])+($m['olh_olh_sbl']*$m['oil_fru_sbl']))/$m['olh_olh_sbi']; 
                $oil_ttl_sdi = (($m['olh_olh_thi']*$m['oil_ttl_thi'])+($m['olh_olh_sdl']*$m['oil_ttl_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_ttl_thi'])+($m['olh_olh_sdl']*$m['oil_ttl_sdl']))/$m['olh_olh_sdi']; 
                $oil_ttl_sbi = (($m['olh_olh_thi']*$m['oil_ttl_thi'])+($m['olh_olh_sbl']*$m['oil_ttl_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['oil_ttl_thi'])+($m['olh_olh_sbl']*$m['oil_ttl_sbl']))/$m['olh_olh_sbi']; 

                $ker_cyc_sdi = (($m['olh_olh_thi']*$m['ker_cyc_thi'])+($m['olh_olh_sdl']*$m['ker_cyc_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_cyc_thi'])+($m['olh_olh_sdl']*$m['ker_cyc_sdl']))/$m['olh_olh_sdi']; 
                $ker_cyc_sbi = (($m['olh_olh_thi']*$m['ker_cyc_thi'])+($m['olh_olh_sbl']*$m['ker_cyc_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_cyc_thi'])+($m['olh_olh_sbl']*$m['ker_cyc_sbl']))/$m['olh_olh_sbi']; 
                $ker_ltd_sdi = (($m['olh_olh_thi']*$m['ker_ltd_thi'])+($m['olh_olh_sdl']*$m['ker_ltd_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_ltd_thi'])+($m['olh_olh_sdl']*$m['ker_ltd_sdl']))/$m['olh_olh_sdi']; 
                $ker_ltd_sbi = (($m['olh_olh_thi']*$m['ker_ltd_thi'])+($m['olh_olh_sbl']*$m['ker_ltd_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_ltd_thi'])+($m['olh_olh_sbl']*$m['ker_ltd_sbl']))/$m['olh_olh_sbi']; 
                $ker_cla_sdi = (($m['olh_olh_thi']*$m['ker_cla_thi'])+($m['olh_olh_sdl']*$m['ker_cla_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_cla_thi'])+($m['olh_olh_sdl']*$m['ker_cla_sdl']))/$m['olh_olh_sdi']; 
                $ker_cla_sbi = (($m['olh_olh_thi']*$m['ker_cla_thi'])+($m['olh_olh_sbl']*$m['ker_cla_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_cla_thi'])+($m['olh_olh_sbl']*$m['ker_cla_sbl']))/$m['olh_olh_sbi'];
                $ker_fru_sdi = (($m['olh_olh_thi']*$m['ker_fru_thi'])+($m['olh_olh_sdl']*$m['ker_fru_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_fru_thi'])+($m['olh_olh_sdl']*$m['ker_fru_sdl']))/$m['olh_olh_sdi']; 
                $ker_fru_sbi = (($m['olh_olh_thi']*$m['ker_fru_thi'])+($m['olh_olh_sbl']*$m['ker_fru_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_fru_thi'])+($m['olh_olh_sbl']*$m['ker_fru_sbl']))/$m['olh_olh_sbi'];  
                $ker_ttl_sdi = (($m['olh_olh_thi']*$m['ker_ttl_thi'])+($m['olh_olh_sdl']*$m['ker_ttl_sdl']) == 0 || $m['olh_olh_sdi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_ttl_thi'])+($m['olh_olh_sdl']*$m['ker_ttl_sdl']))/$m['olh_olh_sdi']; 
                $ker_ttl_sbi = (($m['olh_olh_thi']*$m['ker_ttl_thi'])+($m['olh_olh_sbl']*$m['ker_ttl_sbl']) == 0 || $m['olh_olh_sbi'] == 0) ? 0 : 
                    (($m['olh_olh_thi']*$m['ker_ttl_thi'])+($m['olh_olh_sbl']*$m['ker_ttl_sbl']))/$m['olh_olh_sbi'];                 

                array_push($untuk_rekap, array(
                    'MILL' => $row['MILL'],
                    'lokasi' => $row['LOKASI'],
                    'region' => $row['REGION'],
                    'area' => $row['AREA'],
                    'olh_olhhi' => $m['olh_olh_thi'],
                    'olh_olhsd' => $m['olh_olh_sdi'],
                    'olh_olhsb' => $m['olh_olh_sbi'],
                    'oil_emthi' => $m['oil_emt_thi'],
                    'oil_emtsd' => $oil_emt_sdi,
                    'oil_emtsb' => $oil_emt_sbi,
                    'oil_pcfhi' => $m['oil_pcf_thi'],
                    'oil_pcfsd' => $oil_pcf_sdi,
                    'oil_pcfsb' => $oil_pcf_sbi,
                    'oil_nuthi' => $m['oil_nut_thi'],
                    'oil_nutsd' => $oil_nut_sdi,
                    'oil_nutsb' => $oil_nut_sbi,
                    'oil_effhi' => $m['oil_eff_thi'],
                    'oil_effsd' => $oil_eff_sdi,
                    'oil_effsb' => $oil_eff_sbi,
                    'oil_fruhi' => $m['oil_fru_thi'],
                    'oil_frusd' => $oil_fru_sdi,
                    'oil_frusb' => $oil_fru_sbi,
                    'oil_ttlhi' => $m['oil_ttl_thi'],
                    'oil_ttlsd' => $oil_ttl_sdi,
                    'oil_ttlsb' => $oil_ttl_sbi,

                    'ker_cychi' => $m['ker_cyc_thi'],
                    'ker_cycsd' => $ker_cyc_sdi,
                    'ker_cycsb' => $ker_cyc_sbi,
                    'ker_ltdhi' => $m['ker_ltd_thi'],
                    'ker_ltdsd' => $ker_ltd_sdi,
                    'ker_ltdsb' => $ker_ltd_sbi,
                    'ker_clahi' => $m['ker_cla_thi'],
                    'ker_clasd' => $ker_cla_sdi,
                    'ker_clasb' => $ker_cla_sbi,
                    'ker_fruhi' => $m['ker_fru_thi'],
                    'ker_frusd' => $ker_fru_sdi,
                    'ker_frusb' => $ker_fru_sbi,
                    'ker_ttlhi' => $m['ker_ttl_thi'],
                    'ker_ttlsd' => $ker_ttl_sdi,
                    'ker_ttlsb' => $ker_ttl_sbi,
                ));

                foreach($menu4 as $key2 => $v){
                    $x = 0;
                    foreach($v as $dat2){
                        $x++;
                        if($key2 == 'Oil Losses'){
                            if($x == 1){
                                $hasil = $m['oil_fru_thi'];
                            }else if($x == 2){
                                $hasil = $oil_fru_sdi;
                            }else if($x == 3){
                                $hasil = $oil_fru_sbi;
                            }else if($x == 4){
                                $hasil = $m['oil_emt_thi'];
                            }else if($x == 5){
                                $hasil = $oil_emt_sdi;
                            }else if($x == 6){
                                $hasil = $oil_emt_sbi;
                            }else if($x == 7){
                                $hasil = $m['oil_pcf_thi'];
                            }else if($x == 8){
                                $hasil = $oil_pcf_sdi;
                            }else if($x == 9){
                                $hasil = $oil_pcf_sbi;
                            }else if($x == 10){
                                $hasil = $m['oil_nut_thi'];
                            }else if($x == 11){
                                $hasil = $oil_nut_sdi;
                            }else if($x == 12){
                                $hasil = $oil_nut_sbi;
                            }else if($x == 13){
                                $hasil = $m['oil_eff_thi'];
                            }else if($x == 14){
                                $hasil = $oil_eff_sdi;
                            }else if($x == 15){
                                $hasil = $oil_eff_sbi;
                            }else if($x == 16){
                                $hasil = $m['oil_ttl_thi'];
                            }else if($x == 17){
                                $hasil = $oil_ttl_sdi;
                            }else if($x == 18){
                                $hasil = $oil_ttl_sbi;
                            }
                            var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t='$hasil'
                            ");
                        }
                        if($key2 == 'Kernel Losses'){
                            if($x == 1){
                                $hasil = $m['ker_fru_thi'];
                            }else if($x == 2){
                                $hasil = $ker_fru_sdi;
                            }else if($x == 3){
                                $hasil = $ker_fru_sbi;
                            }else if($x == 4){
                                $hasil = $m['ker_cyc_thi'];
                            }else if($x == 5){
                                $hasil = $ker_cyc_sdi;
                            }else if($x == 6){
                                $hasil = $ker_cyc_sbi;
                            }else if($x == 7){
                                $hasil = $m['ker_ltd_thi'];
                            }else if($x == 8){
                                $hasil = $ker_ltd_sdi;
                            }else if($x == 9){
                                $hasil = $ker_ltd_sbi;
                            }else if($x == 10){
                                $hasil = $m['ker_cla_thi'];
                            }else if($x == 11){
                                $hasil = $ker_cla_sdi;
                            }else if($x == 12){
                                $hasil = $ker_cla_sbi;
                            }else if($x == 13){
                                $hasil = $m['ker_ttl_thi'];
                            }else if($x == 14){
                                $hasil = $ker_ttl_sdi;
                            }else if($x == 15){
                                $hasil = $ker_ttl_sbi;
                            }
                            var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1] . ' => ' . $hasil );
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
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='$row[AREA]', 
                                id_region='$row[REGION]', 
                                id_lokasi='$row[LOKASI]', 
                                $t='$hasil'
                            ");
                        }                        
                    }
                }
            }
        }
    }

    // =================================== FFA BGA
    // foreach($list as $key => $lokasi){
        $sum_olh_olhhi = $sum_olh_olhsd = $sum_olh_olhsb = 0; 
        $hasil_oil_emthi = $hasil_oil_emtsd = $hasil_oil_emtsb = $sum_hasil_oil_emthi = $sum_hasil_oil_emtsd = $sum_hasil_oil_emtsb = 0;
        $hasil_oil_pcfhi = $hasil_oil_pcfsd = $hasil_oil_pcfsb = $sum_hasil_oil_pcfhi = $sum_hasil_oil_pcfsd = $sum_hasil_oil_pcfsb = 0;
        $hasil_oil_nuthi = $hasil_oil_nutsd = $hasil_oil_nutsb = $sum_hasil_oil_nuthi = $sum_hasil_oil_nutsd = $sum_hasil_oil_nutsb = 0;
        $hasil_oil_effhi = $hasil_oil_effsd = $hasil_oil_effsb = $sum_hasil_oil_effhi = $sum_hasil_oil_effsd = $sum_hasil_oil_effsb = 0;
        $hasil_oil_fruhi = $hasil_oil_frusd = $hasil_oil_frusb = $sum_hasil_oil_fruhi = $sum_hasil_oil_frusd = $sum_hasil_oil_frusb = 0;
        $hasil_oil_ttlhi = $hasil_oil_ttlsd = $hasil_oil_ttlsb = $sum_hasil_oil_ttlhi = $sum_hasil_oil_ttlsd = $sum_hasil_oil_ttlsb = 0;

        $hasil_ker_cychi = $hasil_ker_cycsd = $hasil_ker_cycsb = $sum_hasil_ker_cychi = $sum_hasil_ker_cycsd = $sum_hasil_ker_cycsb = 0;
        $hasil_ker_ltdhi = $hasil_ker_ltdsd = $hasil_ker_ltdsb = $sum_hasil_ker_ltdhi = $sum_hasil_ker_ltdsd = $sum_hasil_ker_ltdsb = 0;
        $hasil_ker_clahi = $hasil_ker_clasd = $hasil_ker_clasb = $sum_hasil_ker_clahi = $sum_hasil_ker_clasd = $sum_hasil_ker_clasb = 0;
        $hasil_ker_fruhi = $hasil_ker_frusd = $hasil_ker_frusb = $sum_hasil_ker_fruhi = $sum_hasil_ker_frusd = $sum_hasil_ker_frusb = 0;
        $hasil_ker_ttlhi = $hasil_ker_ttlsd = $hasil_ker_ttlsb = $sum_hasil_ker_ttlhi = $sum_hasil_ker_ttlsd = $sum_hasil_ker_ttlsb = 0;

        foreach($untuk_rekap as $de => $m){
            $sum_olh_olhhi += $m['olh_olhhi'];
            $sum_olh_olhsd += $m['olh_olhsd'];
            $sum_olh_olhsb += $m['olh_olhsb'];
        }   

        foreach($untuk_rekap as $de => $m){
                $hasil_oil_emthi = (($m['oil_emthi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_emthi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_emtsd = (($m['oil_emtsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_emtsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_emtsb = (($m['oil_emtsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_emtsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_pcfhi = (($m['oil_pcfhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_pcfhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_pcfsd = (($m['oil_pcfsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_pcfsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_pcfsb = (($m['oil_pcfsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_pcfsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_nuthi = (($m['oil_nuthi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_nuthi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_nutsd = (($m['oil_nutsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_nutsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_nutsb = (($m['oil_nutsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_nutsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_effhi = (($m['oil_effhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_effhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_effsd = (($m['oil_effsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_effsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_effsb = (($m['oil_effsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_effsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_fruhi = (($m['oil_fruhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_fruhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_frusd = (($m['oil_frusd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_frusd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_frusb = (($m['oil_frusb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_frusb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_ttlhi = (($m['oil_ttlhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_ttlhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_ttlsd = (($m['oil_ttlsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_ttlsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_ttlsb = (($m['oil_ttlsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_ttlsb']*$m['olh_olhsb'])/$sum_olh_olhsb;

                $hasil_ker_cychi = (($m['ker_cychi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_cychi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_cycsd = (($m['ker_cycsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_cycsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_cycsb = (($m['ker_cycsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_cycsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_ker_ltdhi = (($m['ker_ltdhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_ltdhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_ltdsd = (($m['ker_ltdsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_ltdsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_ltdsb = (($m['ker_ltdsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_ltdsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_ker_clahi = (($m['ker_clahi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_clahi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_clasd = (($m['ker_clasd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_clasd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_clasb = (($m['ker_clasb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_clasb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_ker_fruhi = (($m['ker_fruhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_fruhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_frusd = (($m['ker_frusd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_frusd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_frusb = (($m['ker_frusb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_frusb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_ker_ttlhi = (($m['ker_ttlhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_ttlhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_ttlsd = (($m['ker_ttlsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_ttlsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_ttlsb = (($m['ker_ttlsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_ttlsb']*$m['olh_olhsb'])/$sum_olh_olhsb;

                $sum_hasil_oil_emthi += $hasil_oil_emthi;
                $sum_hasil_oil_emtsd += $hasil_oil_emtsd;
                $sum_hasil_oil_emtsb += $hasil_oil_emtsb;
                $sum_hasil_oil_pcfhi += $hasil_oil_pcfhi;
                $sum_hasil_oil_pcfsd += $hasil_oil_pcfsd;
                $sum_hasil_oil_pcfsb += $hasil_oil_pcfsb;
                $sum_hasil_oil_nuthi += $hasil_oil_nuthi;
                $sum_hasil_oil_nutsd += $hasil_oil_nutsd;
                $sum_hasil_oil_nutsb += $hasil_oil_nutsb;
                $sum_hasil_oil_effhi += $hasil_oil_effhi;
                $sum_hasil_oil_effsd += $hasil_oil_effsd;
                $sum_hasil_oil_effsb += $hasil_oil_effsb;
                $sum_hasil_oil_fruhi += $hasil_oil_fruhi;
                $sum_hasil_oil_frusd += $hasil_oil_frusd;
                $sum_hasil_oil_frusb += $hasil_oil_frusb;
                $sum_hasil_oil_ttlhi += $hasil_oil_ttlhi;
                $sum_hasil_oil_ttlsd += $hasil_oil_ttlsd;
                $sum_hasil_oil_ttlsb += $hasil_oil_ttlsb;

                $sum_hasil_ker_cychi += $hasil_ker_cychi;
                $sum_hasil_ker_cycsd += $hasil_ker_cycsd;
                $sum_hasil_ker_cycsb += $hasil_ker_cycsb;
                $sum_hasil_ker_ltdhi += $hasil_ker_ltdhi;
                $sum_hasil_ker_ltdsd += $hasil_ker_ltdsd;
                $sum_hasil_ker_ltdsb += $hasil_ker_ltdsb;
                $sum_hasil_ker_clahi += $hasil_ker_clahi;
                $sum_hasil_ker_clasd += $hasil_ker_clasd;
                $sum_hasil_ker_clasb += $hasil_ker_clasb;
                $sum_hasil_ker_fruhi += $hasil_ker_fruhi;
                $sum_hasil_ker_frusd += $hasil_ker_frusd;
                $sum_hasil_ker_frusb += $hasil_ker_frusb;
                $sum_hasil_ker_ttlhi += $hasil_ker_ttlhi;
                $sum_hasil_ker_ttlsd += $hasil_ker_ttlsd;
                $sum_hasil_ker_ttlsb += $hasil_ker_ttlsb;
        }           

        foreach($menu4 as $key2 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key2 == 'Oil Losses'){
                    if($x == 1){
                        $hasil = $sum_hasil_oil_fruhi;
                    }else if($x == 2){
                        $hasil = $sum_hasil_oil_frusd;
                    }else if($x == 3){
                        $hasil = $sum_hasil_oil_frusb;
                    }else if($x == 4){
                        $hasil = $sum_hasil_oil_emthi;
                    }else if($x == 5){
                        $hasil = $sum_hasil_oil_emtsd;
                    }else if($x == 6){
                        $hasil = $sum_hasil_oil_emtsb;
                    }else if($x == 7){
                        $hasil = $sum_hasil_oil_pcfhi;
                    }else if($x == 8){
                        $hasil = $sum_hasil_oil_pcfsd;
                    }else if($x == 9){
                        $hasil = $sum_hasil_oil_pcfsb;
                    }else if($x == 10){
                        $hasil = $sum_hasil_oil_nuthi;
                    }else if($x == 11){
                        $hasil = $sum_hasil_oil_nutsd;
                    }else if($x == 12){
                        $hasil = $sum_hasil_oil_nutsb;
                    }else if($x == 13){
                        $hasil = $sum_hasil_oil_effhi;
                    }else if($x == 14){
                        $hasil = $sum_hasil_oil_effsd;
                    }else if($x == 15){
                        $hasil = $sum_hasil_oil_effsb;
                    }else if($x == 16){
                        $hasil = $sum_hasil_oil_ttlhi;
                    }else if($x == 17){
                        $hasil = $sum_hasil_oil_ttlsd;
                    }else if($x == 18){
                        $hasil = $sum_hasil_oil_ttlsb;
                    }
                    var_dump('Get : BGA => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='BGA',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'Kernel Losses'){
                    if($x == 1){
                        $hasil = $sum_hasil_ker_fruhi;
                    }else if($x == 2){
                        $hasil = $sum_hasil_ker_frusd;
                    }else if($x == 3){
                        $hasil = $sum_hasil_ker_frusb;
                    }else if($x == 4){
                        $hasil = $sum_hasil_ker_cychi;
                    }else if($x == 5){
                        $hasil = $sum_hasil_ker_cycsd;
                    }else if($x == 6){
                        $hasil = $sum_hasil_ker_cycsb;
                    }else if($x == 7){
                        $hasil = $sum_hasil_ker_ltdhi;
                    }else if($x == 8){
                        $hasil = $sum_hasil_ker_ltdsd;
                    }else if($x == 9){
                        $hasil = $sum_hasil_ker_ltdsb;
                    }else if($x == 10){
                        $hasil = $sum_hasil_ker_clahi;
                    }else if($x == 11){
                        $hasil = $sum_hasil_ker_clasd;
                    }else if($x == 12){
                        $hasil = $sum_hasil_ker_clasb;
                    }else if($x == 13){
                        $hasil = $sum_hasil_ker_ttlhi;
                    }else if($x == 14){
                        $hasil = $sum_hasil_ker_ttlsd;
                    }else if($x == 15){
                        $hasil = $sum_hasil_ker_ttlsb;
                    }
                    var_dump('Get : BGA => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='BGA',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
            }
        }          
    // }

    // =================================== FFA PER LOKASI
    foreach($list as $key => $lokasi){
        $sum_olh_olhhi = $sum_olh_olhsd = $sum_olh_olhcposb = 0; 
        $hasil_oil_emthi = $hasil_oil_emtsd = $hasil_oil_emtsb = $sum_hasil_oil_emthi = $sum_hasil_oil_emtsd = $sum_hasil_oil_emtsb = 0;
        $hasil_oil_pcfhi = $hasil_oil_pcfsd = $hasil_oil_pcfsb = $sum_hasil_oil_pcfhi = $sum_hasil_oil_pcfsd = $sum_hasil_oil_pcfsb = 0;
        $hasil_oil_nuthi = $hasil_oil_nutsd = $hasil_oil_nutsb = $sum_hasil_oil_nuthi = $sum_hasil_oil_nutsd = $sum_hasil_oil_nutsb = 0;
        $hasil_oil_effhi = $hasil_oil_effsd = $hasil_oil_effsb = $sum_hasil_oil_effhi = $sum_hasil_oil_effsd = $sum_hasil_oil_effsb = 0;
        $hasil_oil_fruhi = $hasil_oil_frusd = $hasil_oil_frusb = $sum_hasil_oil_fruhi = $sum_hasil_oil_frusd = $sum_hasil_oil_frusb = 0;
        $hasil_oil_ttlhi = $hasil_oil_ttlsd = $hasil_oil_ttlsb = $sum_hasil_oil_ttlhi = $sum_hasil_oil_ttlsd = $sum_hasil_oil_ttlsb = 0;

        $hasil_ker_cychi = $hasil_ker_cycsd = $hasil_ker_cycsb = $sum_hasil_ker_cychi = $sum_hasil_ker_cycsd = $sum_hasil_ker_cycsb = 0;
        $hasil_ker_ltdhi = $hasil_ker_ltdsd = $hasil_ker_ltdsb = $sum_hasil_ker_ltdhi = $sum_hasil_ker_ltdsd = $sum_hasil_ker_ltdsb = 0;
        $hasil_ker_clahi = $hasil_ker_clasd = $hasil_ker_clasb = $sum_hasil_ker_clahi = $sum_hasil_ker_clasd = $sum_hasil_ker_clasb = 0;
        $hasil_ker_fruhi = $hasil_ker_frusd = $hasil_ker_frusb = $sum_hasil_ker_fruhi = $sum_hasil_ker_frusd = $sum_hasil_ker_frusb = 0;
        $hasil_ker_ttlhi = $hasil_ker_ttlsd = $hasil_ker_ttlsb = $sum_hasil_ker_ttlhi = $sum_hasil_ker_ttlsd = $sum_hasil_ker_ttlsb = 0;
        foreach($untuk_rekap as $de => $m){
            if($m['lokasi'] == $key){
                $sum_olh_olhhi += $m['olh_olhhi'];
                $sum_olh_olhsd += $m['olh_olhsd'];
                $sum_olh_olhsb += $m['olh_olhsb'];
            }
        }   
        foreach($untuk_rekap as $de => $m){
            if($m['lokasi'] == $key){
                $hasil_oil_emthi = (($m['oil_emthi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_emthi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_emtsd = (($m['oil_emtsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_emtsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_emtsb = (($m['oil_emtsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_emtsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_pcfhi = (($m['oil_pcfhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_pcfhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_pcfsd = (($m['oil_pcfsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_pcfsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_pcfsb = (($m['oil_pcfsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_pcfsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_nuthi = (($m['oil_nuthi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_nuthi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_nutsd = (($m['oil_nutsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_nutsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_nutsb = (($m['oil_nutsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_nutsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_effhi = (($m['oil_effhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_effhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_effsd = (($m['oil_effsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_effsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_effsb = (($m['oil_effsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_effsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_fruhi = (($m['oil_fruhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_fruhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_frusd = (($m['oil_frusd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_frusd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_frusb = (($m['oil_frusb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_frusb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_oil_ttlhi = (($m['oil_ttlhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_ttlhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_oil_ttlsd = (($m['oil_ttlsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_ttlsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_oil_ttlsb = (($m['oil_ttlsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_ttlsb']*$m['olh_olhsb'])/$sum_olh_olhsb;

                $hasil_ker_cychi = (($m['ker_cychi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_cychi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_cycsd = (($m['ker_cycsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_cycsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_cycsb = (($m['ker_cycsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_cycsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_ker_ltdhi = (($m['ker_ltdhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_ltdhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_ltdsd = (($m['ker_ltdsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_ltdsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_ltdsb = (($m['ker_ltdsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_ltdsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_ker_clahi = (($m['ker_clahi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_clahi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_clasd = (($m['ker_clasd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_clasd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_clasb = (($m['ker_clasb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_clasb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_ker_fruhi = (($m['ker_fruhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_fruhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_frusd = (($m['ker_frusd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_frusd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_frusb = (($m['ker_frusb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_frusb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                $hasil_ker_ttlhi = (($m['ker_ttlhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_ttlhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                $hasil_ker_ttlsd = (($m['ker_ttlsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_ttlsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                $hasil_ker_ttlsb = (($m['ker_ttlsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_ttlsb']*$m['olh_olhsb'])/$sum_olh_olhsb;

                $sum_hasil_oil_emthi += $hasil_oil_emthi;
                $sum_hasil_oil_emtsd += $hasil_oil_emtsd;
                $sum_hasil_oil_emtsb += $hasil_oil_emtsb;
                $sum_hasil_oil_pcfhi += $hasil_oil_pcfhi;
                $sum_hasil_oil_pcfsd += $hasil_oil_pcfsd;
                $sum_hasil_oil_pcfsb += $hasil_oil_pcfsb;
                $sum_hasil_oil_nuthi += $hasil_oil_nuthi;
                $sum_hasil_oil_nutsd += $hasil_oil_nutsd;
                $sum_hasil_oil_nutsb += $hasil_oil_nutsb;
                $sum_hasil_oil_effhi += $hasil_oil_effhi;
                $sum_hasil_oil_effsd += $hasil_oil_effsd;
                $sum_hasil_oil_effsb += $hasil_oil_effsb;
                $sum_hasil_oil_fruhi += $hasil_oil_fruhi;
                $sum_hasil_oil_frusd += $hasil_oil_frusd;
                $sum_hasil_oil_frusb += $hasil_oil_frusb;
                $sum_hasil_oil_ttlhi += $hasil_oil_ttlhi;
                $sum_hasil_oil_ttlsd += $hasil_oil_ttlsd;
                $sum_hasil_oil_ttlsb += $hasil_oil_ttlsb;

                $sum_hasil_ker_cychi += $hasil_ker_cychi;
                $sum_hasil_ker_cycsd += $hasil_ker_cycsd;
                $sum_hasil_ker_cycsb += $hasil_ker_cycsb;
                $sum_hasil_ker_ltdhi += $hasil_ker_ltdhi;
                $sum_hasil_ker_ltdsd += $hasil_ker_ltdsd;
                $sum_hasil_ker_ltdsb += $hasil_ker_ltdsb;
                $sum_hasil_ker_clahi += $hasil_ker_clahi;
                $sum_hasil_ker_clasd += $hasil_ker_clasd;
                $sum_hasil_ker_clasb += $hasil_ker_clasb;
                $sum_hasil_ker_fruhi += $hasil_ker_fruhi;
                $sum_hasil_ker_frusd += $hasil_ker_frusd;
                $sum_hasil_ker_frusb += $hasil_ker_frusb;
                $sum_hasil_ker_ttlhi += $hasil_ker_ttlhi;
                $sum_hasil_ker_ttlsd += $hasil_ker_ttlsd;
                $sum_hasil_ker_ttlsb += $hasil_ker_ttlsb;
            }
        }           

        foreach($menu4 as $key2 => $v){
            $x = 0;
            foreach($v as $dat2){
                $x++;
                if($key2 == 'Oil Losses'){
                    if($x == 1){
                        $hasil = $sum_hasil_oil_fruhi;
                    }else if($x == 2){
                        $hasil = $sum_hasil_oil_frusd;
                    }else if($x == 3){
                        $hasil = $sum_hasil_oil_frusb;
                    }else if($x == 4){
                        $hasil = $sum_hasil_oil_emthi;
                    }else if($x == 5){
                        $hasil = $sum_hasil_oil_emtsd;
                    }else if($x == 6){
                        $hasil = $sum_hasil_oil_emtsb;
                    }else if($x == 7){
                        $hasil = $sum_hasil_oil_pcfhi;
                    }else if($x == 8){
                        $hasil = $sum_hasil_oil_pcfsd;
                    }else if($x == 9){
                        $hasil = $sum_hasil_oil_pcfsb;
                    }else if($x == 10){
                        $hasil = $sum_hasil_oil_nuthi;
                    }else if($x == 11){
                        $hasil = $sum_hasil_oil_nutsd;
                    }else if($x == 12){
                        $hasil = $sum_hasil_oil_nutsb;
                    }else if($x == 13){
                        $hasil = $sum_hasil_oil_effhi;
                    }else if($x == 14){
                        $hasil = $sum_hasil_oil_effsd;
                    }else if($x == 15){
                        $hasil = $sum_hasil_oil_effsb;
                    }else if($x == 16){
                        $hasil = $sum_hasil_oil_ttlhi;
                    }else if($x == 17){
                        $hasil = $sum_hasil_oil_ttlsd;
                    }else if($x == 18){
                        $hasil = $sum_hasil_oil_ttlsb;
                    }
                    var_dump('Get : ' . $key . ' => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='$key',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
                if($key2 == 'Kernel Losses'){
                    if($x == 1){
                        $hasil = $sum_hasil_ker_fruhi;
                    }else if($x == 2){
                        $hasil = $sum_hasil_ker_frusd;
                    }else if($x == 3){
                        $hasil = $sum_hasil_ker_frusb;
                    }else if($x == 4){
                        $hasil = $sum_hasil_ker_cychi;
                    }else if($x == 5){
                        $hasil = $sum_hasil_ker_cycsd;
                    }else if($x == 6){
                        $hasil = $sum_hasil_ker_cycsb;
                    }else if($x == 7){
                        $hasil = $sum_hasil_ker_ltdhi;
                    }else if($x == 8){
                        $hasil = $sum_hasil_ker_ltdsd;
                    }else if($x == 9){
                        $hasil = $sum_hasil_ker_ltdsb;
                    }else if($x == 10){
                        $hasil = $sum_hasil_ker_clahi;
                    }else if($x == 11){
                        $hasil = $sum_hasil_ker_clasd;
                    }else if($x == 12){
                        $hasil = $sum_hasil_ker_clasb;
                    }else if($x == 13){
                        $hasil = $sum_hasil_ker_ttlhi;
                    }else if($x == 14){
                        $hasil = $sum_hasil_ker_ttlsd;
                    }else if($x == 15){
                        $hasil = $sum_hasil_ker_ttlsb;
                    }
                    var_dump('Get : ' . $key . ' => ' . $dat2[1] . ' => ' . $hasil );
                    $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                        tahun='$tahun', 
                        periode='$bulan', 
                        mill='$key',  
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        ket='$dat2[2]',
                        id_detail='$dat2[0]', 
                        detail='$dat2[1]', 
                        $t='$hasil' 
                        ON DUPLICATE KEY UPDATE
                        detail='$dat2[1]', 
                        id_area='', 
                        id_region='', 
                        id_lokasi='', 
                        $t='$hasil'
                    ");
                }
            }
        }          
    }
    // =================================== FFA PER REGION
    foreach($list as $key => $lokasi){
        foreach($lokasi as $key1 => $region){         
            $sum_olh_olhhi = $sum_olh_olhsd = $sum_olh_olhsb = 0; 
            $hasil_oil_emthi = $hasil_oil_emtsd = $hasil_oil_emtsb = $sum_hasil_oil_emthi = $sum_hasil_oil_emtsd = $sum_hasil_oil_emtsb = 0;
            $hasil_oil_pcfhi = $hasil_oil_pcfsd = $hasil_oil_pcfsb = $sum_hasil_oil_pcfhi = $sum_hasil_oil_pcfsd = $sum_hasil_oil_pcfsb = 0;
            $hasil_oil_nuthi = $hasil_oil_nutsd = $hasil_oil_nutsb = $sum_hasil_oil_nuthi = $sum_hasil_oil_nutsd = $sum_hasil_oil_nutsb = 0;
            $hasil_oil_effhi = $hasil_oil_effsd = $hasil_oil_effsb = $sum_hasil_oil_effhi = $sum_hasil_oil_effsd = $sum_hasil_oil_effsb = 0;
            $hasil_oil_fruhi = $hasil_oil_frusd = $hasil_oil_frusb = $sum_hasil_oil_fruhi = $sum_hasil_oil_frusd = $sum_hasil_oil_frusb = 0;
            $hasil_oil_ttlhi = $hasil_oil_ttlsd = $hasil_oil_ttlsb = $sum_hasil_oil_ttlhi = $sum_hasil_oil_ttlsd = $sum_hasil_oil_ttlsb = 0;
    
            $hasil_ker_cychi = $hasil_ker_cycsd = $hasil_ker_cycsb = $sum_hasil_ker_cychi = $sum_hasil_ker_cycsd = $sum_hasil_ker_cycsb = 0;
            $hasil_ker_ltdhi = $hasil_ker_ltdsd = $hasil_ker_ltdsb = $sum_hasil_ker_ltdhi = $sum_hasil_ker_ltdsd = $sum_hasil_ker_ltdsb = 0;
            $hasil_ker_clahi = $hasil_ker_clasd = $hasil_ker_clasb = $sum_hasil_ker_clahi = $sum_hasil_ker_clasd = $sum_hasil_ker_clasb = 0;
            $hasil_ker_fruhi = $hasil_ker_frusd = $hasil_ker_frusb = $sum_hasil_ker_fruhi = $sum_hasil_ker_frusd = $sum_hasil_ker_frusb = 0;
            $hasil_ker_ttlhi = $hasil_ker_ttlsd = $hasil_ker_ttlsb = $sum_hasil_ker_ttlhi = $sum_hasil_ker_ttlsd = $sum_hasil_ker_ttlsb = 0;
            foreach($untuk_rekap as $de => $m){
                if($m['region'] == $key1){
                    $sum_olh_olhhi += $m['olh_olhhi'];
                    $sum_olh_olhsd += $m['olh_olhsd'];
                    $sum_olh_olhsb += $m['olh_olhsb'];
                }
            }   
            foreach($untuk_rekap as $de => $m){
                if($m['region'] == $key1){
                    $hasil_oil_emthi = (($m['oil_emthi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_emthi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_oil_emtsd = (($m['oil_emtsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_emtsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_oil_emtsb = (($m['oil_emtsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_emtsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                    $hasil_oil_pcfhi = (($m['oil_pcfhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_pcfhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_oil_pcfsd = (($m['oil_pcfsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_pcfsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_oil_pcfsb = (($m['oil_pcfsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_pcfsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                    $hasil_oil_nuthi = (($m['oil_nuthi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_nuthi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_oil_nutsd = (($m['oil_nutsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_nutsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_oil_nutsb = (($m['oil_nutsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_nutsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                    $hasil_oil_effhi = (($m['oil_effhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_effhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_oil_effsd = (($m['oil_effsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_effsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_oil_effsb = (($m['oil_effsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_effsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                    $hasil_oil_fruhi = (($m['oil_fruhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_fruhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_oil_frusd = (($m['oil_frusd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_frusd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_oil_frusb = (($m['oil_frusb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_frusb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                    $hasil_oil_ttlhi = (($m['oil_ttlhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_ttlhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_oil_ttlsd = (($m['oil_ttlsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_ttlsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_oil_ttlsb = (($m['oil_ttlsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_ttlsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
    
                    $hasil_ker_cychi = (($m['ker_cychi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_cychi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_ker_cycsd = (($m['ker_cycsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_cycsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_ker_cycsb = (($m['ker_cycsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_cycsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                    $hasil_ker_ltdhi = (($m['ker_ltdhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_ltdhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_ker_ltdsd = (($m['ker_ltdsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_ltdsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_ker_ltdsb = (($m['ker_ltdsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_ltdsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                    $hasil_ker_clahi = (($m['ker_clahi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_clahi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_ker_clasd = (($m['ker_clasd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_clasd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_ker_clasb = (($m['ker_clasb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_clasb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                    $hasil_ker_fruhi = (($m['ker_fruhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_fruhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_ker_frusd = (($m['ker_frusd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_frusd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_ker_frusb = (($m['ker_frusb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_frusb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                    $hasil_ker_ttlhi = (($m['ker_ttlhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_ttlhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                    $hasil_ker_ttlsd = (($m['ker_ttlsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_ttlsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                    $hasil_ker_ttlsb = (($m['ker_ttlsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_ttlsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
    
                    $sum_hasil_oil_emthi += $hasil_oil_emthi;
                    $sum_hasil_oil_emtsd += $hasil_oil_emtsd;
                    $sum_hasil_oil_emtsb += $hasil_oil_emtsb;
                    $sum_hasil_oil_pcfhi += $hasil_oil_pcfhi;
                    $sum_hasil_oil_pcfsd += $hasil_oil_pcfsd;
                    $sum_hasil_oil_pcfsb += $hasil_oil_pcfsb;
                    $sum_hasil_oil_nuthi += $hasil_oil_nuthi;
                    $sum_hasil_oil_nutsd += $hasil_oil_nutsd;
                    $sum_hasil_oil_nutsb += $hasil_oil_nutsb;
                    $sum_hasil_oil_effhi += $hasil_oil_effhi;
                    $sum_hasil_oil_effsd += $hasil_oil_effsd;
                    $sum_hasil_oil_effsb += $hasil_oil_effsb;
                    $sum_hasil_oil_fruhi += $hasil_oil_fruhi;
                    $sum_hasil_oil_frusd += $hasil_oil_frusd;
                    $sum_hasil_oil_frusb += $hasil_oil_frusb;
                    $sum_hasil_oil_ttlhi += $hasil_oil_ttlhi;
                    $sum_hasil_oil_ttlsd += $hasil_oil_ttlsd;
                    $sum_hasil_oil_ttlsb += $hasil_oil_ttlsb;
    
                    $sum_hasil_ker_cychi += $hasil_ker_cychi;
                    $sum_hasil_ker_cycsd += $hasil_ker_cycsd;
                    $sum_hasil_ker_cycsb += $hasil_ker_cycsb;
                    $sum_hasil_ker_ltdhi += $hasil_ker_ltdhi;
                    $sum_hasil_ker_ltdsd += $hasil_ker_ltdsd;
                    $sum_hasil_ker_ltdsb += $hasil_ker_ltdsb;
                    $sum_hasil_ker_clahi += $hasil_ker_clahi;
                    $sum_hasil_ker_clasd += $hasil_ker_clasd;
                    $sum_hasil_ker_clasb += $hasil_ker_clasb;
                    $sum_hasil_ker_fruhi += $hasil_ker_fruhi;
                    $sum_hasil_ker_frusd += $hasil_ker_frusd;
                    $sum_hasil_ker_frusb += $hasil_ker_frusb;
                    $sum_hasil_ker_ttlhi += $hasil_ker_ttlhi;
                    $sum_hasil_ker_ttlsd += $hasil_ker_ttlsd;
                    $sum_hasil_ker_ttlsb += $hasil_ker_ttlsb;
                }
            }           

            foreach($menu4 as $key2 => $v){
                $x = 0;
                foreach($v as $dat2){
                    $x++;
                    if($key2 == 'Oil Losses'){
                        if($x == 1){
                            $hasil = $sum_hasil_oil_fruhi;
                        }else if($x == 2){
                            $hasil = $sum_hasil_oil_frusd;
                        }else if($x == 3){
                            $hasil = $sum_hasil_oil_frusb;
                        }else if($x == 4){
                            $hasil = $sum_hasil_oil_emthi;
                        }else if($x == 5){
                            $hasil = $sum_hasil_oil_emtsd;
                        }else if($x == 6){
                            $hasil = $sum_hasil_oil_emtsb;
                        }else if($x == 7){
                            $hasil = $sum_hasil_oil_pcfhi;
                        }else if($x == 8){
                            $hasil = $sum_hasil_oil_pcfsd;
                        }else if($x == 9){
                            $hasil = $sum_hasil_oil_pcfsb;
                        }else if($x == 10){
                            $hasil = $sum_hasil_oil_nuthi;
                        }else if($x == 11){
                            $hasil = $sum_hasil_oil_nutsd;
                        }else if($x == 12){
                            $hasil = $sum_hasil_oil_nutsb;
                        }else if($x == 13){
                            $hasil = $sum_hasil_oil_effhi;
                        }else if($x == 14){
                            $hasil = $sum_hasil_oil_effsd;
                        }else if($x == 15){
                            $hasil = $sum_hasil_oil_effsb;
                        }else if($x == 16){
                            $hasil = $sum_hasil_oil_ttlhi;
                        }else if($x == 17){
                            $hasil = $sum_hasil_oil_ttlsd;
                        }else if($x == 18){
                            $hasil = $sum_hasil_oil_ttlsb;
                        }
                        var_dump('Get : ' . $key1 . ' => ' . $dat2[1] . ' => ' . $hasil );
                        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$key1',  
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t='$hasil' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            $t='$hasil'
                        ");
                    }
                    if($key2 == 'Kernel Losses'){
                        if($x == 1){
                            $hasil = $sum_hasil_ker_fruhi;
                        }else if($x == 2){
                            $hasil = $sum_hasil_ker_frusd;
                        }else if($x == 3){
                            $hasil = $sum_hasil_ker_frusb;
                        }else if($x == 4){
                            $hasil = $sum_hasil_ker_cychi;
                        }else if($x == 5){
                            $hasil = $sum_hasil_ker_cycsd;
                        }else if($x == 6){
                            $hasil = $sum_hasil_ker_cycsb;
                        }else if($x == 7){
                            $hasil = $sum_hasil_ker_ltdhi;
                        }else if($x == 8){
                            $hasil = $sum_hasil_ker_ltdsd;
                        }else if($x == 9){
                            $hasil = $sum_hasil_ker_ltdsb;
                        }else if($x == 10){
                            $hasil = $sum_hasil_ker_clahi;
                        }else if($x == 11){
                            $hasil = $sum_hasil_ker_clasd;
                        }else if($x == 12){
                            $hasil = $sum_hasil_ker_clasb;
                        }else if($x == 13){
                            $hasil = $sum_hasil_ker_ttlhi;
                        }else if($x == 14){
                            $hasil = $sum_hasil_ker_ttlsd;
                        }else if($x == 15){
                            $hasil = $sum_hasil_ker_ttlsb;
                        }
                        var_dump('Get : ' . $key1 . ' => ' . $dat2[1] . ' => ' . $hasil );
                        $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                            tahun='$tahun', 
                            periode='$bulan', 
                            mill='$key1',  
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            ket='$dat2[2]',
                            id_detail='$dat2[0]', 
                            detail='$dat2[1]', 
                            $t='$hasil' 
                            ON DUPLICATE KEY UPDATE
                            detail='$dat2[1]', 
                            id_area='', 
                            id_region='', 
                            id_lokasi='', 
                            $t='$hasil'
                        ");
                    }
                }
            }
        }            
    }
    // =================================== FFA PER AREA
    foreach($list as $key => $lokasi){
        foreach($lokasi as $key1 => $region){          
            foreach($region['area'] as $key2 => $mill){
                $sum_olh_olhhi = $sum_olh_olhsd = $sum_olh_olhsb = 0; 
                $hasil_oil_emthi = $hasil_oil_emtsd = $hasil_oil_emtsb = $sum_hasil_oil_emthi = $sum_hasil_oil_emtsd = $sum_hasil_oil_emtsb = 0;
                $hasil_oil_pcfhi = $hasil_oil_pcfsd = $hasil_oil_pcfsb = $sum_hasil_oil_pcfhi = $sum_hasil_oil_pcfsd = $sum_hasil_oil_pcfsb = 0;
                $hasil_oil_nuthi = $hasil_oil_nutsd = $hasil_oil_nutsb = $sum_hasil_oil_nuthi = $sum_hasil_oil_nutsd = $sum_hasil_oil_nutsb = 0;
                $hasil_oil_effhi = $hasil_oil_effsd = $hasil_oil_effsb = $sum_hasil_oil_effhi = $sum_hasil_oil_effsd = $sum_hasil_oil_effsb = 0;
                $hasil_oil_fruhi = $hasil_oil_frusd = $hasil_oil_frusb = $sum_hasil_oil_fruhi = $sum_hasil_oil_frusd = $sum_hasil_oil_frusb = 0;
                $hasil_oil_ttlhi = $hasil_oil_ttlsd = $hasil_oil_ttlsb = $sum_hasil_oil_ttlhi = $sum_hasil_oil_ttlsd = $sum_hasil_oil_ttlsb = 0;
        
                $hasil_ker_cychi = $hasil_ker_cycsd = $hasil_ker_cycsb = $sum_hasil_ker_cychi = $sum_hasil_ker_cycsd = $sum_hasil_ker_cycsb = 0;
                $hasil_ker_ltdhi = $hasil_ker_ltdsd = $hasil_ker_ltdsb = $sum_hasil_ker_ltdhi = $sum_hasil_ker_ltdsd = $sum_hasil_ker_ltdsb = 0;
                $hasil_ker_clahi = $hasil_ker_clasd = $hasil_ker_clasb = $sum_hasil_ker_clahi = $sum_hasil_ker_clasd = $sum_hasil_ker_clasb = 0;
                $hasil_ker_fruhi = $hasil_ker_frusd = $hasil_ker_frusb = $sum_hasil_ker_fruhi = $sum_hasil_ker_frusd = $sum_hasil_ker_frusb = 0;
                $hasil_ker_ttlhi = $hasil_ker_ttlsd = $hasil_ker_ttlsb = $sum_hasil_ker_ttlhi = $sum_hasil_ker_ttlsd = $sum_hasil_ker_ttlsb = 0;
                foreach($untuk_rekap as $de => $m){
                    if($m['area'] == $key2){
                        $sum_olh_olhhi += $m['olh_olhhi'];
                        $sum_olh_olhsd += $m['olh_olhsd'];
                        $sum_olh_olhsb += $m['olh_olhsb'];
                    }
                }   
                foreach($untuk_rekap as $de => $m){
                    if($m['area'] == $key2){
                        $hasil_oil_emthi = (($m['oil_emthi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_emthi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_oil_emtsd = (($m['oil_emtsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_emtsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_oil_emtsb = (($m['oil_emtsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_emtsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                        $hasil_oil_pcfhi = (($m['oil_pcfhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_pcfhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_oil_pcfsd = (($m['oil_pcfsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_pcfsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_oil_pcfsb = (($m['oil_pcfsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_pcfsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                        $hasil_oil_nuthi = (($m['oil_nuthi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_nuthi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_oil_nutsd = (($m['oil_nutsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_nutsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_oil_nutsb = (($m['oil_nutsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_nutsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                        $hasil_oil_effhi = (($m['oil_effhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_effhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_oil_effsd = (($m['oil_effsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_effsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_oil_effsb = (($m['oil_effsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_effsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                        $hasil_oil_fruhi = (($m['oil_fruhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_fruhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_oil_frusd = (($m['oil_frusd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_frusd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_oil_frusb = (($m['oil_frusb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_frusb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                        $hasil_oil_ttlhi = (($m['oil_ttlhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['oil_ttlhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_oil_ttlsd = (($m['oil_ttlsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['oil_ttlsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_oil_ttlsb = (($m['oil_ttlsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['oil_ttlsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
        
                        $hasil_ker_cychi = (($m['ker_cychi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_cychi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_ker_cycsd = (($m['ker_cycsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_cycsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_ker_cycsb = (($m['ker_cycsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_cycsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                        $hasil_ker_ltdhi = (($m['ker_ltdhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_ltdhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_ker_ltdsd = (($m['ker_ltdsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_ltdsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_ker_ltdsb = (($m['ker_ltdsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_ltdsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                        $hasil_ker_clahi = (($m['ker_clahi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_clahi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_ker_clasd = (($m['ker_clasd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_clasd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_ker_clasb = (($m['ker_clasb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_clasb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                        $hasil_ker_fruhi = (($m['ker_fruhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_fruhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_ker_frusd = (($m['ker_frusd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_frusd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_ker_frusb = (($m['ker_frusb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_frusb']*$m['olh_olhsb'])/$sum_olh_olhsb;
                        $hasil_ker_ttlhi = (($m['ker_ttlhi']*$m['olh_olhhi']) == 0 || $sum_olh_olhhi == 0) ? 0 : ($m['ker_ttlhi']*$m['olh_olhhi'])/$sum_olh_olhhi;
                        $hasil_ker_ttlsd = (($m['ker_ttlsd']*$m['olh_olhsd']) == 0 || $sum_olh_olhsd == 0) ? 0 : ($m['ker_ttlsd']*$m['olh_olhsd'])/$sum_olh_olhsd;
                        $hasil_ker_ttlsb = (($m['ker_ttlsb']*$m['olh_olhsb']) == 0 || $sum_olh_olhsb == 0) ? 0 : ($m['ker_ttlsb']*$m['olh_olhsb'])/$sum_olh_olhsb;
        
                        $sum_hasil_oil_emthi += $hasil_oil_emthi;
                        $sum_hasil_oil_emtsd += $hasil_oil_emtsd;
                        $sum_hasil_oil_emtsb += $hasil_oil_emtsb;
                        $sum_hasil_oil_pcfhi += $hasil_oil_pcfhi;
                        $sum_hasil_oil_pcfsd += $hasil_oil_pcfsd;
                        $sum_hasil_oil_pcfsb += $hasil_oil_pcfsb;
                        $sum_hasil_oil_nuthi += $hasil_oil_nuthi;
                        $sum_hasil_oil_nutsd += $hasil_oil_nutsd;
                        $sum_hasil_oil_nutsb += $hasil_oil_nutsb;
                        $sum_hasil_oil_effhi += $hasil_oil_effhi;
                        $sum_hasil_oil_effsd += $hasil_oil_effsd;
                        $sum_hasil_oil_effsb += $hasil_oil_effsb;
                        $sum_hasil_oil_fruhi += $hasil_oil_fruhi;
                        $sum_hasil_oil_frusd += $hasil_oil_frusd;
                        $sum_hasil_oil_frusb += $hasil_oil_frusb;
                        $sum_hasil_oil_ttlhi += $hasil_oil_ttlhi;
                        $sum_hasil_oil_ttlsd += $hasil_oil_ttlsd;
                        $sum_hasil_oil_ttlsb += $hasil_oil_ttlsb;
        
                        $sum_hasil_ker_cychi += $hasil_ker_cychi;
                        $sum_hasil_ker_cycsd += $hasil_ker_cycsd;
                        $sum_hasil_ker_cycsb += $hasil_ker_cycsb;
                        $sum_hasil_ker_ltdhi += $hasil_ker_ltdhi;
                        $sum_hasil_ker_ltdsd += $hasil_ker_ltdsd;
                        $sum_hasil_ker_ltdsb += $hasil_ker_ltdsb;
                        $sum_hasil_ker_clahi += $hasil_ker_clahi;
                        $sum_hasil_ker_clasd += $hasil_ker_clasd;
                        $sum_hasil_ker_clasb += $hasil_ker_clasb;
                        $sum_hasil_ker_fruhi += $hasil_ker_fruhi;
                        $sum_hasil_ker_frusd += $hasil_ker_frusd;
                        $sum_hasil_ker_frusb += $hasil_ker_frusb;
                        $sum_hasil_ker_ttlhi += $hasil_ker_ttlhi;
                        $sum_hasil_ker_ttlsd += $hasil_ker_ttlsd;
                        $sum_hasil_ker_ttlsb += $hasil_ker_ttlsb;
                    }
                }           

                foreach($menu4 as $key3 => $v){
                    $x = 0;
                    foreach($v as $dat2){
                        $x++;
                        if($key3 == 'Oil Losses'){
                            if($x == 1){
                                $hasil = $sum_hasil_oil_fruhi;
                            }else if($x == 2){
                                $hasil = $sum_hasil_oil_frusd;
                            }else if($x == 3){
                                $hasil = $sum_hasil_oil_frusb;
                            }else if($x == 4){
                                $hasil = $sum_hasil_oil_emthi;
                            }else if($x == 5){
                                $hasil = $sum_hasil_oil_emtsd;
                            }else if($x == 6){
                                $hasil = $sum_hasil_oil_emtsb;
                            }else if($x == 7){
                                $hasil = $sum_hasil_oil_pcfhi;
                            }else if($x == 8){
                                $hasil = $sum_hasil_oil_pcfsd;
                            }else if($x == 9){
                                $hasil = $sum_hasil_oil_pcfsb;
                            }else if($x == 10){
                                $hasil = $sum_hasil_oil_nuthi;
                            }else if($x == 11){
                                $hasil = $sum_hasil_oil_nutsd;
                            }else if($x == 12){
                                $hasil = $sum_hasil_oil_nutsb;
                            }else if($x == 13){
                                $hasil = $sum_hasil_oil_effhi;
                            }else if($x == 14){
                                $hasil = $sum_hasil_oil_effsd;
                            }else if($x == 15){
                                $hasil = $sum_hasil_oil_effsb;
                            }else if($x == 16){
                                $hasil = $sum_hasil_oil_ttlhi;
                            }else if($x == 17){
                                $hasil = $sum_hasil_oil_ttlsd;
                            }else if($x == 18){
                                $hasil = $sum_hasil_oil_ttlsb;
                            }
                            var_dump('Get : ' . $key2 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key2',  
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                $t='$hasil'
                            ");
                        }
                        if($key3 == 'Kernel Losses'){
                            if($x == 1){
                                $hasil = $sum_hasil_ker_fruhi;
                            }else if($x == 2){
                                $hasil = $sum_hasil_ker_frusd;
                            }else if($x == 3){
                                $hasil = $sum_hasil_ker_frusb;
                            }else if($x == 4){
                                $hasil = $sum_hasil_ker_cychi;
                            }else if($x == 5){
                                $hasil = $sum_hasil_ker_cycsd;
                            }else if($x == 6){
                                $hasil = $sum_hasil_ker_cycsb;
                            }else if($x == 7){
                                $hasil = $sum_hasil_ker_ltdhi;
                            }else if($x == 8){
                                $hasil = $sum_hasil_ker_ltdsd;
                            }else if($x == 9){
                                $hasil = $sum_hasil_ker_ltdsb;
                            }else if($x == 10){
                                $hasil = $sum_hasil_ker_clahi;
                            }else if($x == 11){
                                $hasil = $sum_hasil_ker_clasd;
                            }else if($x == 12){
                                $hasil = $sum_hasil_ker_clasb;
                            }else if($x == 13){
                                $hasil = $sum_hasil_ker_ttlhi;
                            }else if($x == 14){
                                $hasil = $sum_hasil_ker_ttlsd;
                            }else if($x == 15){
                                $hasil = $sum_hasil_ker_ttlsb;
                            }
                            var_dump('Get : ' . $key2 . ' => ' . $dat2[1] . ' => ' . $hasil );
                            $send_data = mysqli_query($conn_dashboard," INSERT INTO db_mill_sistem set 
                                tahun='$tahun', 
                                periode='$bulan', 
                                mill='$key2',  
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                ket='$dat2[2]',
                                id_detail='$dat2[0]', 
                                detail='$dat2[1]', 
                                $t='$hasil' 
                                ON DUPLICATE KEY UPDATE
                                detail='$dat2[1]', 
                                id_area='', 
                                id_region='', 
                                id_lokasi='', 
                                $t='$hasil'
                            ");
                        }
                    }
                }
            }
        }            
    }


    //===================================BUDGET MILL
    $sebaran_harian = mysqli_query($conn_lhpp,"SELECT * FROM t_hke_daily where lyear='$tahun' and fmonth='$bulan' ");
    $max_sd = mysqli_query($conn_lhpp,"SELECT max(sdhi) as sdhi FROM t_hke_daily where lyear='$tahun' and fmonth='$bulan' ");
    foreach($max_sd as $dr => $s){
        $hke_sd_bagi_budget = $s['sdhi'];
    }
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
                $hasil2 = $hasil*$hke_sd_bagi_budget;
                var_dump('Get : ' . $TGL . ' => ' .$row['MILL'] . ' => ' . $dat2[1]);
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