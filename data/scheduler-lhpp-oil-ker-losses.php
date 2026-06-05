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
            if(date('d', strtotime($tgl1)) == 1){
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

            if($olh_olh2 == 0 || $olh_olhsb == 0){ // xxsxssf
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
                            // if($x == 16 || $x == 17 || $x == 18){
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
                            // }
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
}