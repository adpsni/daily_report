<?php
error_reporting(0);
$time_sekarang = time();

function replace($val)
{
    if (substr($val, 0, 1) == '-') {
        $hasil = '(' . str_replace('-', '', $val) . ')';
    } else {
        $hasil = $val;
    }
    return $hasil;
}

function date_sql($date)
{
    $exp = explode('/', $date);
    if (count($exp) == 3) {
        $date = $exp[2] . '-' . $exp[1] . '-' . $exp[0];
    }
    return $date;
}
function date_str($date)
{
    $exp = explode('-', $date);
    if (count($exp) == 3) {
        $date = $exp[2] . '/' . $exp[1] . '/' . $exp[0];
    }
    return $date;
}
function dmy($date)
{
    $exp = explode('-', $date);
    if (count($exp) == 3) {
        $date = $exp[2] . '-' . $exp[1] . '-' . $exp[0];
    }
    return $date;
}

$merah = '#F00';
$kuning = '#FF0';
$lime = '#FC0';
$hijau = '#0F0';
$biru = '#00F';
$putih = '#FFF';
$hitam = '#000';

function fn_font_slr($penc)
{
    if ($penc > 0 and $penc < 3.5) {
        $wfn = '#FFF';
    } elseif ($penc >= 3.5 and $penc <= 4) {
        $wfn = '#000';
    } elseif ($penc > 4) {
        $wfn = '#FFF';
    } else {
        $wfn = '#FFF';
    }
    return $wfn;
}
function bg_grwn_slr($penc)
{
    if ($penc > 0 and $penc < 3.5) {
        $wbg = '#F00';
    } elseif ($penc >= 3.5 and $penc <= 4) {
        $wbg = '#0F0';
    } elseif ($penc > 4) {
        $wbg = '#F00';
    } else {
        $wbg = '';
    }
    return $wbg;
}

function fn_font($penc)
{
    if ($penc > 0 and $penc <= 89) {
        $wfn = '#FFF';
    } elseif ($penc > 89 and $penc <= 99) {
        $wfn = '#000';
    } elseif ($penc > 99) {
        $wfn = '#000';
    } else {
        $wfn = '#FFF';
    }
    return $wfn;
}

function string_tgl_indo($tanggal)
{
    $bulan = array(
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    );

    $tanggal_parts = explode('-', $tanggal);
    $hari = $tanggal_parts[0];
    $bulan_index = (int)$tanggal_parts[1];
    $tahun = (int)$tanggal_parts[2];
    $nama_bulan = $bulan[$bulan_index];

    $tanggal_format = $hari . ' ' . $nama_bulan . ' ' . $tahun;

    return $tanggal_format;
}

function bg_grwn($penc)
{
    if ($penc > 0 and $penc <= 89) {
        $wbg = '#F00';
    } elseif ($penc > 89 and $penc <= 99) {
        $wbg = '#FF0';
    } elseif ($penc > 99) {
        $wbg = '#0F0';
    } else {
        $wbg = '';
    }
    return $wbg;
}

function fn_font_min($penc)
{
    if ($penc > 0 and $penc <= 89) {
        $wfn = '#000';
    } elseif ($penc > 89 and $penc <= 99) {
        $wfn = '#000';
    } elseif ($penc > 99) {
        $wfn = '#FFF';
    } else {
        $wfn = '#FFF';
    }
    return $wfn;
}
function bg_grwn_min($penc)
{
    if ($penc > 0 and $penc <= 89) {
        $wbg = '#0F0';
    } elseif ($penc > 89 and $penc <= 99) {
        $wbg = '#FF0';
    } elseif ($penc > 99) {
        $wbg = '#F00';
    } else {
        $wbg = '';
    }
    return $wbg;
}

function fn_font_trs($penc)
{
    //if($penc>0 and $penc<=3 ){$wfn = '#FFF';}
    //elseif($penc>3 and $penc<=5 ){$wfn = '#000';}
    //elseif($penc>5){ $wfn = '#000';}else{ $wfn = '#FFF';}
    if ($penc > 0 and $penc <= 3) {
        $wfn = '#000';
    } elseif ($penc > 3 and $penc <= 5) {
        $wfn = '#000';
    } elseif ($penc > 5) {
        $wfn = '#FFF';
    } else {
        $wfn = '#FFF';
    }
    return $wfn;
}
function bg_grwn_trs($penc)
{
    if ($penc > 0 and $penc <= 3) {
        $wbg = '#0F0';
    } elseif ($penc > 3 and $penc <= 5) {
        $wbg = '#FF0';
    } elseif ($penc > 5) {
        $wbg = '#F00';
    } else {
        $wbg = '';
    }
    return $wbg;
}

function rasio($bbm)
{
    if ($bbm > 0 and $bbm <= 3.5) {
        $wbm = '#F00';
    }
    return $wbm;
}

function ribu($nilai)
{
    return number_format($nilai, 0, ',', '.');
}
function ribu_koma($nilai)
{
    return number_format($nilai, 2, ',', '.');
}
function ke_petik($fl)
{
    $fl = str_replace("!", "'", $fl);
    return $fl;
}
function seru($fl)
{
    $fl = str_replace("'", "!", $fl);
    return $fl;
}
function koma_titik($fl)
{
    $fl = str_replace(",", ".", $fl);
    return $fl;
}
function uk($fl)
{
    $fl = str_replace("_", " ", $fl);
    return $fl;
}
function ur($fl)
{
    $fl = str_replace("REG", "Region ", $fl);
    return $fl;
}

function perf_count($region)
{
    if (substr($region, 0, 3) == 'REG') {
        $b = "lokasi='" . $region . "' and rank='AREA' ";
    } elseif (substr($region, 0, 4) == 'AREA') {
        $b = "ar='" . $region . "' and rank='ESTATE' ";
    } elseif (substr($region, 3, 1) == 'E') {
        $b = "kelompok='" . $region . "' and rank='DIVISI' and kkr='AKTIF' ";
    }
    return $b;
}

function perf_sum($region)
{
    //if(substr($region,0,3)<>'BGA' or substr($region,0,3)<>'REG' or substr($region,0,3)<>'ARE' or substr($region,0,3)<>'KAL' or substr($region,0,3)<>'RIA'){
    //if(strlen($region)==4){$est='LEFT(estate,4)';}else{$est = 'estate';} }else{$est='estate'; }
    if (substr($region, 0, 3) == 'BGA' or substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $esum = "id_lokasi=''";
    } elseif (substr($region, 0, 3) == 'REG') {
        $esum = "id_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $esum = "id_area='" . $region . "'";
    } else {
        $esum = "estate='" . $region . "'";
    }
    return $esum;
}

function esum($region)
{
    if (substr($region, 0, 3) <> 'BGA' or substr($region, 0, 3) <> 'REG' or substr($region, 0, 3) <> 'ARE' or substr($region, 0, 3) <> 'KAL' or substr($region, 0, 3) <> 'RIA') {
        if (strlen($region) == 4) {
            $est = 'LEFT(estate,4)';
        } else {
            $est = 'estate';
        }
    } else {
        $est = 'estate';
    }
    if (substr($region, 0, 3) == 'BGA') {
        $esum = "id_lokasi in('KALTENG','KALBAR','RIAU') ";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $esum = "id_lokasi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $esum = "id_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $esum = "id_area='" . $region . "'";
    } else {
        $esum = $est . "='" . $region . "'";
    }
    return $esum;
}

function msum_SQL($region)
{
    if (substr($region, 0, 3) == 'BGA') {
        $msum = "a.nama_provinsi >''";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $msum = "a.nama_provinsi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $msum = "a.nama_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $msum = "id_area='" . $region . "'";
    } else {
        $msum = "b.mill='" . $region . "'";
    }
    return $msum;
}

function esum_SQL($region)
{
    if (substr($region, 0, 3) <> 'BGA' or substr($region, 0, 3) <> 'REG' or substr($region, 0, 3) <> 'ARE' or substr($region, 0, 3) <> 'KAL' or substr($region, 0, 3) <> 'RIA') {
        if (strlen($region) == 4) {
            $est = 'LEFT(b.estate,4)';
        } else {
            $est = 'b.estate';
        }
    } else {
        $est = 'b.estate';
    }
    if (substr($region, 0, 3) == 'BGA') {
        $esum = "a.nama_provinsi >''";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $esum = "a.nama_provinsi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $esum = "a.nama_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $esum = "id_area='" . $region . "'";
    } else {
        $esum = $est . "='" . $region . "'";
    }
    return $esum;
}

function msum($region)
{
    if (substr($region, 0, 3) == 'BGA') {
        $msum = "id_area>'' ";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $msum = "id_lokasi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $msum = "id_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $msum = "id_area='" . $region . "'";
    } else {
        $msum = "mill='" . $region . "'";
    }
    return $msum;
}

function tsum($region)
{
    if (substr($region, 0, 3) == 'BGA') {
        $tsum = "id_area>'' ";
    } elseif (substr($region, 0, 3) == 'KAL' or substr($region, 0, 3) == 'RIA') {
        $tsum = "id_lokasi='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'REG') {
        $tsum = "id_region='" . $region . "'";
    } elseif (substr($region, 0, 3) == 'Are') {
        $tsum = "id_area='" . $region . "'";
    } else {
        $tsum = "traksi='" . $region . "'";
    }
    return $tsum;
}

function mbsum($region)
{
    $esum = "estate='" . $region . "'";
    return $esum;
}

//function ur($ml){ //Region Btec dengan Daily 
//$ml = str_replace('REG1','Region 1',$ml); 
//$ml = str_replace('REG2','Region 2',$ml); 
//$ml = str_replace('REG3','Region 3',$ml); 
//$ml = str_replace('REG4A','Region 4A',$ml); 
//$ml = str_replace('REG4B','Region 4B',$ml); 
//$ml = str_replace('REG5','Region 5',$ml); 
//$ml = str_replace('REG6','Region 6',$ml); 
//$ml = str_replace('REG7','Region 7',$ml); 
//return $ml; }

function hol_mill($ml)
{ //untuk pembagi hari olah 
    $ml = str_replace('BGA', 15, $ml);
    $ml = str_replace('KALTENG', 9, $ml);
    $ml = str_replace('KALBAR', 5, $ml);
    $ml = str_replace('RIAU', 1, $ml);
    $ml = str_replace('REG1', 2, $ml);
    $ml = str_replace('REG2', 4, $ml);
    $ml = str_replace('REG3', 3, $ml);
    $ml = str_replace('REG4A', 1, $ml);
    $ml = str_replace('REG4B', 2, $ml);
    $ml = str_replace('REG5', 1, $ml);
    $ml = str_replace('REG6', 1, $ml);
    $ml = str_replace('REG7', 1, $ml);
    $ml = str_replace('Area_1', 1, $ml);
    $ml = str_replace('Area_2A', 1, $ml);
    $ml = str_replace('Area_2B', 0, $ml);
    $ml = str_replace('Area_3A', 1, $ml);
    $ml = str_replace('Area_3B', 1, $ml);
    $ml = str_replace('Area_4A', 1, $ml);
    $ml = str_replace('Area_4B', 1, $ml);
    $ml = str_replace('Area_5A', 1, $ml);
    $ml = str_replace('Area_5B', 1, $ml);
    $ml = str_replace('Area_5C', 1, $ml);
    $ml = str_replace('Area_6A', 1, $ml);
    $ml = str_replace('Area_6B', 0, $ml);
    $ml = str_replace('Area_7A', 1, $ml);
    $ml = str_replace('Area_7B', 1, $ml);
    $ml = str_replace('Area_8A', 1, $ml);
    $ml = str_replace('Area_8B', 0, $ml);
    $ml = str_replace('Area_9', 1, $ml);
    $ml = str_replace('Area_10', 1, $ml);
    return $ml;
}
function hol_mill2($ml)
{ //untuk pembagi hari olah 
    $ml = str_replace('BGA', 17, $ml);
    $ml = str_replace('KALTENG', 9, $ml);
    $ml = str_replace('KALBAR', 7, $ml);
    $ml = str_replace('RIAU', 1, $ml);
    $ml = str_replace('REG1', 1, $ml);
    $ml = str_replace('REG2', 1, $ml);
    $ml = str_replace('REG3', 2, $ml);
    $ml = str_replace('REG4', 2, $ml);
    $ml = str_replace('REG5A', 2, $ml);
    $ml = str_replace('REG5B', 1, $ml);
    $ml = str_replace('REG6', 2, $ml);
    $ml = str_replace('REG7A', 1, $ml);
    $ml = str_replace('REG7B', 1, $ml);
    $ml = str_replace('REG8A', 1, $ml);
    $ml = str_replace('REG8B', 1, $ml);
    $ml = str_replace('REG9', 1, $ml);
    $ml = str_replace('REG10', 1, $ml);

    return $ml;
}

function hol_traksi($ml)
{ //jumlah Traksi yang ada di area/region/lokasi
    $ml = str_replace('BGA', 12, $ml);
    $ml = str_replace('KALTENG', 5, $ml);
    $ml = str_replace('KALBAR', 6, $ml);
    $ml = str_replace('RIAU', 1, $ml);
    $ml = str_replace('REG1', 2, $ml);
    $ml = str_replace('REG2', 2, $ml);
    $ml = str_replace('REG3', 1, $ml);
    $ml = str_replace('REG4A', 1, $ml);
    $ml = str_replace('REG4B', 2, $ml);
    $ml = str_replace('REG5', 2, $ml);
    $ml = str_replace('REG6', 1, $ml);
    $ml = str_replace('REG7', 1, $ml);
    $ml = str_replace('Area_1', 1, $ml);
    $ml = str_replace('Area_2A', 1, $ml);
    $ml = str_replace('Area_2B', 0, $ml);
    $ml = str_replace('Area_3A', 1, $ml);
    $ml = str_replace('Area_3B', 0, $ml);
    $ml = str_replace('Area_4A', 1, $ml);
    $ml = str_replace('Area_4B', 0, $ml);
    $ml = str_replace('Area_5A', 1, $ml);
    $ml = str_replace('Area_5B', 0, $ml);
    $ml = str_replace('Area_5C', 0, $ml);
    $ml = str_replace('Area_6A', 1, $ml);
    $ml = str_replace('Area_6B', 0, $ml);
    $ml = str_replace('Area_7A', 1, $ml);
    $ml = str_replace('Area_7B', 1, $ml);
    $ml = str_replace('Area_8A', 1, $ml);
    $ml = str_replace('Area_8B', 1, $ml);
    $ml = str_replace('Area_9', 1, $ml);
    $ml = str_replace('Area_10', 1, $ml);
    return $ml;
}

function hh_ch($hh)
{ //untuk pembagi Curah Hujan
    $hh = str_replace('BGA', 13, $hh);
    $hh = str_replace('KALTENG', 6, $hh);
    $hh = str_replace('KALBAR', 6, $hh);
    $hh = str_replace('RIAU', 1, $hh);
    $hh = str_replace('REG1', 2, $hh);
    $hh = str_replace('REG2', 2, $hh);
    $hh = str_replace('REG3', 2, $hh);
    $hh = str_replace('REG4A', 1, $hh);
    $hh = str_replace('REG4B', 2, $hh);
    $hh = str_replace('REG5', 2, $hh);
    $hh = str_replace('REG6', 1, $hh);
    $hh = str_replace('REG7', 1, $hh);
    return $hh;
}

function bulan_nama($bln)
{
    $bln = str_replace("JANUARI", "1", $bln);
    $bln = str_replace("FEBRUARI", "2", $bln);
    $bln = str_replace("MARET", "3", $bln);
    $bln = str_replace("APRIL", "4", $bln);
    $bln = str_replace("MEI", "5", $bln);
    $bln = str_replace("JUNI", "6", $bln);
    $bln = str_replace("JULI", "7", $bln);
    $bln = str_replace("AGUSTUS", "8", $bln);
    $bln = str_replace("SEPTEMBER", "9", $bln);
    $bln = str_replace("OKTOBER", "10", $bln);
    $bln = str_replace("NOVEMBER", "11", $bln);
    $bln = str_replace("DESEMBER", "12", $bln);
    return $bln;
}
function bulan_angka($bln)
{
    $bln = str_replace("1", "JANUARI", $bln);
    $bln = str_replace("2", "FEBRUARI", $bln);
    $bln = str_replace("3", "MARET", $bln);
    $bln = str_replace("4", "APRIL", $bln);
    $bln = str_replace("5", "MEI", $bln);
    $bln = str_replace("6", "JUNI", $bln);
    $bln = str_replace("7", "JULI", $bln);
    $bln = str_replace("8", "AGUSTUS", $bln);
    $bln = str_replace("9", "SEPTEMBER", $bln);
    $bln = str_replace("10", "OKTOBER", $bln);
    $bln = str_replace("11", "NOVEMBER", $bln);
    $bln = str_replace("12", "DESEMBER", $bln);
    return $bln;
}
function ba($flx)
{
    $flx = str_replace(1, "JAN", $flx);
    $flx = str_replace(2, "FEB", $flx);
    $flx = str_replace(3, "MAR", $flx);
    $flx = str_replace(4, "APR", $flx);
    $flx = str_replace(5, "MEI", $flx);
    $flx = str_replace(6, "JUN", $flx);
    $flx = str_replace(7, "JUL", $flx);
    $flx = str_replace(8, "AGT", $flx);
    $flx = str_replace(9, "SEP", $flx);
    $flx = str_replace(10, "OKT", $flx);
    $flx = str_replace(11, "NOV", $flx);
    $flx = str_replace(12, "DES", $flx);
    return $flx;
}
function tbln($fl)
{
    $fl = str_replace("b1", "JAN", $fl);
    $fl = str_replace("b2", "FEB", $fl);
    $fl = str_replace("b3", "MAR", $fl);
    $fl = str_replace("b4", "APR", $fl);
    $fl = str_replace("b5", "MEI", $fl);
    $fl = str_replace("b6", "JUN", $fl);
    $fl = str_replace("b7", "JUL", $fl);
    $fl = str_replace("b8", "AGT", $fl);
    $fl = str_replace("b9", "SEP", $fl);
    $fl = str_replace("b10", "OKT", $fl);
    $fl = str_replace("b11", "NOV", $fl);
    $fl = str_replace("b12", "DES", $fl);
    return $fl;
}

function hh_ch2($hh)
{ //untuk pembagi Curah Hujan
    $hh = str_replace('BGA', 13, $hh);
    $hh = str_replace('KALTENG', 6, $hh);
    $hh = str_replace('KALBAR', 6, $hh);
    $hh = str_replace('RIAU', 1, $hh);
    $hh = str_replace('REG1', 2, $hh);
    $hh = str_replace('REG2', 2, $hh);
    $hh = str_replace('REG3', 2, $hh);
    $hh = str_replace('REG4A', 1, $hh);
    $hh = str_replace('REG4B', 2, $hh);
    $hh = str_replace('REG5', 2, $hh);
    $hh = str_replace('REG6', 1, $hh);
    $hh = str_replace('REG7', 1, $hh);
    $hh = str_replace("1", 1, $hh);
    $hh = str_replace("2", 1, $hh);
    $hh = str_replace("3AB", 1, $hh);
    $hh = str_replace("4AB", 1, $hh);
    $hh = str_replace("5AB", 1, $hh);
    $hh = str_replace("5C", 1, $hh);
    $hh = str_replace("6AB", 1, $hh);
    $hh = str_replace("7A", 1, $hh);
    $hh = str_replace("7B", 1, $hh);
    $hh = str_replace("8A", 1, $hh);
    $hh = str_replace("8B", 1, $hh);
    $hh = str_replace("9", 1, $hh);
    $hh = str_replace("10", 1, $hh);
    return $hh;
}

function ch($ch)
{
    $ch = str_replace("1", "1", $ch);
    $ch = str_replace("2", "2", $ch);
    $ch = str_replace("3AB", "3AB", $ch);
    $ch = str_replace("4AB", "4AB", $ch);
    $ch = str_replace("5AB", "5AB", $ch);
    $ch = str_replace("5C", "5C", $ch);
    $ch = str_replace("6AB", "6AB", $ch);
    $ch = str_replace("7A", "7A", $ch);
    $ch = str_replace("7B", "7B", $ch);
    $ch = str_replace("8A", "8A", $ch);
    $ch = str_replace("8B", "8B", $ch);
    $ch = str_replace("9", "9", $ch);
    $ch = str_replace("10", "10", $ch);
    return $ch;
}

function mb($mb)
{
    $mb = str_replace(0, "-Pilih-", $mb);
    $mb = str_replace(1, "Ripeness", $mb);
    $mb = str_replace(2, "Kontaminasi", $mb);
    $mb = str_replace(3, "Losess", $mb);
    $mb = str_replace(4, "Unripe", $mb);
    $mb = str_replace(5, "V-cut", $mb);
    $mb = str_replace(6, "Underripe", $mb);
    $mb = str_replace(7, "Overripe", $mb);

    return $mb;
}
function trs($trs)
{
    $trs = str_replace('PR', "PRODUKSI TBS INTERNAL", $trs);
    $trs = str_replace('HM', "HM ALAT BERAT", $trs);
    return $trs;
}

function mn($trs)
{
    $trs = str_replace(1, "FFB PRODUCTION", $trs);
    $trs = str_replace(2, "MILL PROCESS", $trs);
    $trs = str_replace(3, "MILL EXTRACTION", $trs);
    $trs = str_replace(4, "HARVESTING", $trs);
    $trs = str_replace(5, "FFB QUALITY", $trs);
    $trs = str_replace(6, "RAINFALL", $trs);
    $trs = str_replace(7, "TRACTION", $trs);
    return $trs;
}

function grouping_traksi($tbl)
{
    $orderedKeys = ['BGA', 'CMNT', 'CKMT', 'CPNT', 'CCMT', 'RAYON 1', 'CMGT', 'CKNT', 'CBNT', 'CKBT', 'RAYON 2', 'CHJT', 'CNJT', 'CBJT', 'PNDT', 'RAYON 3'];

    $data = array_map(function ($key) use ($tbl) {
        foreach ($tbl as $item) {
            if ($item['nama_region'] === $key) {
                return $item;
            }
        }
    }, $orderedKeys);

    return $orderedKeys;
}


function sdhi($mb)
{
    if ($mb == '01') {
        $mb = 'tgl1';
    } elseif ($mb == '02') {
        $mb = 'tgl1+tgl2';
    } elseif ($mb == '03') {
        $mb = 'tgl1+tgl2+tgl3';
    } elseif ($mb == '04') {
        $mb = 'tgl1+tgl2+tgl3+tgl4';
    } elseif ($mb == '05') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5';
    } elseif ($mb == '06') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6';
    } elseif ($mb == '07') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7';
    } elseif ($mb == '08') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8';
    } elseif ($mb == '09') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9';
    } elseif ($mb == '10') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10';
    } elseif ($mb == '11') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11';
    } elseif ($mb == '12') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12';
    } elseif ($mb == '13') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13';
    } elseif ($mb == '14') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14';
    } elseif ($mb == '15') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15';
    } elseif ($mb == '16') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16';
    } elseif ($mb == '17') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17';
    } elseif ($mb == '18') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18';
    } elseif ($mb == '19') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19';
    } elseif ($mb == '20') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20';
    } elseif ($mb == '21') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21';
    } elseif ($mb == '22') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22';
    } elseif ($mb == '23') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23';
    } elseif ($mb == '24') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24';
    } elseif ($mb == '25') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25';
    } elseif ($mb == '26') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26';
    } elseif ($mb == '27') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27';
    } elseif ($mb == '28') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28';
    } elseif ($mb == '29') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29';
    } elseif ($mb == '30') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30';
    } elseif ($mb == '31') {
        $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31';
    }
    return $mb;
}
function sbln($mb)
{
    $mb = 'tgl1+tgl2+tgl3+tgl4+tgl5+tgl6+tgl7+tgl8+tgl9+tgl10+tgl11+tgl12+tgl13+tgl14+tgl15+tgl16+tgl17+tgl18+tgl19+tgl20+tgl21+tgl22+tgl23+tgl24+tgl25+tgl26+tgl27+tgl28+tgl29+tgl30+tgl31';
    return $mb;
}

function sthn($mb)
{
    $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11+b12';
    return $mb;
}

function sdbi($mb)
{
    if ($mb == '1') {
        $mb = 'b1';
    } elseif ($mb == '2') {
        $mb = 'b1+b2';
    } elseif ($mb == '3') {
        $mb = 'b1+b2+b3';
    } elseif ($mb == '4') {
        $mb = 'b1+b2+b3+b4';
    } elseif ($mb == '5') {
        $mb = 'b1+b2+b3+b4+b5';
    } elseif ($mb == '6') {
        $mb = 'b1+b2+b3+b4+b5+b6';
    } elseif ($mb == '7') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7';
    } elseif ($mb == '8') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8';
    } elseif ($mb == '9') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9';
    } elseif ($mb == '10') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10';
    } elseif ($mb == '11') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11';
    } elseif ($mb == '12') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11+b12';
    }
    return $mb;
}

function sdbl($mb)
{
    if ($mb == '1') {
        $mb = '';
    } elseif ($mb == '2') {
        $mb = 'b1';
    } elseif ($mb == '3') {
        $mb = 'b1+b2';
    } elseif ($mb == '4') {
        $mb = 'b1+b2+b3';
    } elseif ($mb == '5') {
        $mb = 'b1+b2+b3+b4';
    } elseif ($mb == '6') {
        $mb = 'b1+b2+b3+b4+b5';
    } elseif ($mb == '7') {
        $mb = 'b1+b2+b3+b4+b5+b6';
    } elseif ($mb == '8') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7';
    } elseif ($mb == '9') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8';
    } elseif ($mb == '10') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9';
    } elseif ($mb == '11') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10';
    } elseif ($mb == '12') {
        $mb = 'b1+b2+b3+b4+b5+b6+b7+b8+b9+b10+b11';
    }
    return $mb;
}

function tgl_indo($date)
{
    $date = date('Y-m-d', strtotime($date));
    if ($date == '0000-00-00')
        return 'Tanggal Kosong';
    $tgl = substr($date, 8, 2);
    $bln = substr($date, 5, 2);
    $thn = substr($date, 0, 4);
    switch ($bln) {
        case 1: {
                $bln = 'Januari';
            }
            break;
        case 2: {
                $bln = 'Februari';
            }
            break;
        case 3: {
                $bln = 'Maret';
            }
            break;
        case 4: {
                $bln = 'April';
            }
            break;
        case 5: {
                $bln = 'Mei';
            }
            break;
        case 6: {
                $bln = "Juni";
            }
            break;
        case 7: {
                $bln = 'Juli';
            }
            break;
        case 8: {
                $bln = 'Agustus';
            }
            break;
        case 9: {
                $bln = 'September';
            }
            break;
        case 10: {
                $bln = 'Oktober';
            }
            break;
        case 11: {
                $bln = 'November';
            }
            break;
        case 12: {
                $bln = 'Desember';
            }
            break;
        default: {
                $bln = 'UnKnown';
            }
            break;
    }
    $hari = date('N', strtotime($date));
    switch ($hari) {
        case 0: {
                $hari = 'Minggu';
            }
            break;
        case 1: {
                $hari = 'Senin';
            }
            break;
        case 2: {
                $hari = 'Selasa';
            }
            break;
        case 3: {
                $hari = 'Rabu';
            }
            break;
        case 4: {
                $hari = 'Kamis';
            }
            break;
        case 5: {
                $hari = "Jum'at";
            }
            break;
        case 6: {
                $hari = 'Sabtu';
            }
            break;
        default: {
                $hari = 'Minggu';
            }
            break; //UnKnown
    }
    $tanggalIndonesia = $hari . ", " . $tgl . " " . $bln . " " . $thn;
    return $tanggalIndonesia;
}

function hari($date)
{
    $date = date('Y-m-d', strtotime($date));
    if ($date == '0000-00-00')
        return 'xx';
    $hari = date('N', strtotime($date));
    switch ($hari) {
        case 0: {
                $hari = 'Mgu';
            }
            break;
        case 1: {
                $hari = 'Sen';
            }
            break;
        case 2: {
                $hari = 'Sel';
            }
            break;
        case 3: {
                $hari = 'Rab';
            }
            break;
        case 4: {
                $hari = 'Kam';
            }
            break;
        case 5: {
                $hari = "Jum";
            }
            break;
        case 6: {
                $hari = 'Sab';
            }
            break;
        default: {
                $hari = 'Mgu';
            }
            break;
    }
    return $hari;
}

function sum_tgl($b1, $tbl)
{
    $x = 0;
    foreach ($tbl as $kk => $row) {
        if ($row['periode'] == $b1 && $row['ket'] == '') {
            $x += 1;
        }
    }
    return $x;
}

function get_sdbi_est($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if (strtoupper($l['estate']) == strtoupper($pu)) {
            $bg1 = (float)$l[$b1];
            $bg2 = (float)$l[$b2];
            $bg3 = (float)$l[$b3];
            $bg4 = (float)$l[$b4];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3, $bg4];
        }
    }
    return $data;
}
function get_sum_sdbi_est($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if (strtoupper($l['estate']) == strtoupper($pu)) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3, $bg4];
        }
    }
    return $data;
}
function get_sum_sdbi_total($b1, $tbl, $pu)
{
    $total = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && $l['periode'] == $b1 && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $total += (float)$l['total'];
        } elseif ($l['id_lokasi'] == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
        } elseif ($l['id_region'] == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
        } elseif ($l['id_area'] == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
        } elseif (substr($l['estate'], 0, 4) == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
        } elseif ($l['estate'] == $pu && $l['periode'] == $b1) {
            $total += (float)$l['total'];
        }
        if ($kk === $long) {
            $total = $total;
        }
    }
    return $total;
}

function get_sum_mill_total($b1, $tbl, $pu)
{
    $total = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($l['mill'] == $pu && $l['periode'] == $b1) {
            $total = (float)$l['total'];
        }
        if ($kk === $long) {
            $total = $total;
        }
    }
    return $total;
}

function get_sum_sdbi_estate($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_lokasi'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_region'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_area'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['estate'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4,];
        }
    }
    return $data;
}

function get_sum_bi_estate_b5_avg($b1, $b2, $b3, $b4, $b5, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $bg5 = 0;
    $n = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        $value_b1 = (float)$l[$b1];
        $value_b2 = (float)$l[$b2];
        $value_b3 = (float)$l[$b3];
        $value_b4 = (float)$l[$b4];
        $value_b5 = (float)$l[$b5];

        // Cek jika semua nilai lebih dari 0
        if ($value_b1 > 0 || $value_b2 > 0 || $value_b3 > 0 || $value_b4 > 0 || $value_b5 > 0) {
            if ($pu == 'BGA' && $l['estate'] > '') {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $bg5 += $value_b5;
                $n++;
            } elseif ($l['id_lokasi'] == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $bg5 += $value_b5;
                $n++;
            } elseif ($l['id_region'] == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $bg5 += $value_b5;
                $n++;
            } elseif ($l['id_area'] == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $bg5 += $value_b5;
                $n++;
            } elseif (substr($l['estate'], 0, 4) == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $bg5 += $value_b5;
                $n++;
            } elseif ($l['estate'] == $pu) {
                $bg1 += $value_b1;
                $bg2 += $value_b2;
                $bg3 += $value_b3;
                $bg4 += $value_b4;
                $bg5 += $value_b5;
                $n++;
            }
        }

        if ($kk === $long) {
            $x1 = $bg1 / $n;
            $x2 = $bg2 / $n;
            $x3 = $bg3 / $n;
            $x4 = $bg4 / $n;
            $x5 = $bg5 / $n;
            $data = [$x1, $x2, $x3,  $x4, $x5];
        }
    }
    return $data;
}

function get_sum_bi_estate_b5($b1, $b2, $b3, $b4, $b5, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $bg5 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($l['estate'] == strtoupper($pu)) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4, $bg5];
        }
    }
    return $data;
}

function get_sum_sdbi_estate_b5($b1, $b2, $b3, $b4, $b5, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $bg5 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        } elseif ($l['id_lokasi'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        } elseif ($l['id_region'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        } elseif ($l['id_area'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        } elseif ($l['estate'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
            $bg5 += (float)$l[$b5];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4, $bg5];
        }
    }
    return $data;
}

function get_sum_sdbi_mill($b1, $b2, $b3, $b4, $tbl, $pu)
{
    $bg1 = 0;
    $bg2 = 0;
    $bg3 = 0;
    $bg4 = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_lokasi'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_region'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['id_area'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        } elseif ($l['mill'] == $pu) {
            $bg1 += (float)$l[$b1];
            $bg2 += (float)$l[$b2];
            $bg3 += (float)$l[$b3];
            $bg4 += (float)$l[$b4];
        }
        if ($kk === $long) {
            $data = [$bg1, $bg2, $bg3,  $bg4,];
        }
    }
    return $data;
}

function get_bi($bln, $tbl, $pu)
{
    $bl = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $bl = (float)$pt1[$bln];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $bl = (float)$pt1[$bln];
        } elseif ($pt1['id_region'] == $pu) {
            $bl = (float)$pt1[$bln];
        } elseif ($pt1['id_area'] == $pu) {
            $bl = (float)$pt1[$bln];
        } elseif (substr($pt1['estate'], 0, 4) == $pu) {
            $bl = (float)$pt1[$bln];
        } elseif ($pt1['estate'] == $pu) {
            $bl = (float)$pt1[$bln];
        }
        if ($b == $a) {
            $hasil_bl = $bl;
        }
    }
    return $hasil_bl;
}

function get_sum_bi_ancak($bln, $tbl, $pu)
{
    $lght = $tbl->num_rows - 1;
    $hck = 0;
    foreach ($tbl as $kk => $bh) {
        if ($pu == 'BGA' && $bh['id_area'] != '') {
            $hck += (float)$bh[$bln];
        } elseif ($bh['id_lokasi'] == $pu) {
            $hck += (float)$bh[$bln];
        } elseif ($bh['id_region'] == $pu) {
            $hck += (float)$bh[$bln];
        } elseif ($bh['id_area'] == $pu) {
            $hck += (float)$bh[$bln];
        } elseif (substr($bh['estate'], 0, 4) == $pu) {
            $hck += (float)$bh[$bln];
        } elseif ($bh['estate'] == $pu) {
            $hck += (float)$bh[$bln];
        }
        if ($kk === $lght) {
            $ancak = $hck;
        }
    }
    return $ancak;
}

function get_sum_bi_avarage($bln, $tbl, $pu)
{
    $bl = 0;
    $a = $tbl->num_rows - 1;
    $n = 0;
    foreach ($tbl as $b => $pt1) {
        $value = (float)$pt1[$bln];
        if ($value > 0) {
            if ($pu == 'BGA' && $pt1['estate'] != '') {
                $bl += $value;
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $bl += $value;
                $n++;
            } elseif ($pt1['class'] == $pu) {
                $bl += $value;
                $n++;
            } elseif ($pt1['id_region'] == $pu) {
                $bl += $value;
                $n++;
                // } elseif ($pt1['id_area'] == $pu) {
                //     $bl += $value;
                //     $n++;
            } elseif (substr($pt1['estate'], 0, 4) == $pu) {
                $bl += $value;
                $n++;
            } elseif ($pt1['estate'] == $pu) {
                $bl += $value;
                $n++;
            }
            if ($b == $a) {
                $hasil_bl = pembagian($bl, $n);
            }
        }
    }

    return $hasil_bl;
}

function get_sum_bl($bln, $tbl, $pu)
{
    $bl = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $bl += (float)$pt1[$bln];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $bl += (float)$pt1[$bln];
        } elseif ($pt1['id_region'] == $pu) {
            $bl += (float)$pt1[$bln];
        } elseif ($pt1['id_area'] == $pu) {
            $bl += (float)$pt1[$bln];
        } elseif (substr($pt1['estate'], 0, 4) == $pu) {
            $bl += (float)$pt1[$bln];
        } elseif ($pt1['estate'] == $pu) {
            $bl += (float)$pt1[$bln];
        }
        if ($b == $a) {
            $hasil_bl = $bl;
        }
    }
    return $hasil_bl;
}
function get_sum_sdhi_bi($ptg1, $bln, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU') && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_region'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_area'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['estate'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_sum_tsdhi_estate($w0, $bln, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($w0 == '01') {
            $tg = (float)$pt1['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
        }
        if ($pu == 'BGA' && $pt1['periode'] == $bln && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $lp += $tg;
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['id_region'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['id_area'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif (substr($pt1['estate'], 0, 4) == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['estate'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_tsdhi($w0, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($w0 == '01') {
            $tg = (float)$pt1['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
        }
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $lp += $tg;
        } elseif ($pt1['id_lokasi'] == $pu) {
            $lp += $tg;
        } elseif ($pt1['id_region'] == $pu) {
            $lp += $tg;
        } elseif ($pt1['id_area'] == $pu) {
            $lp += $tg;
        } elseif (substr($pt1['estate'], 0, 4) == $pu) {
            $lp += $tg;
        } elseif ($pt1['estate'] == $pu) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_tsdhi_2($w0, $bln, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($w0 == '01') {
            $tg = (float)$pt1['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
        }
        if ($pu == 'BGA' && $pt1['periode'] == $bln && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $lp += $tg;
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['id_region'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['id_area'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif (substr($pt1['estate'], 0, 4) == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['estate'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_setahun($tbl, $pu)
{
    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
        $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'] + (float)$bfr2['b12'];

        if ($pu == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
            $lp += $bl;
        } elseif ($bfr2['id_lokasi'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_region'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_area'] == $pu) {
            $lp += $bl;
        } elseif (substr($bfr2['estate'], 0, 4) == $pu) {
            $lp += $bl;
        } elseif ($bfr2['estate'] == $pu) {
            $lp += $bl;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_sbi($bln1, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
        if ($bln1 == '1') {
            $bl = '';
        } elseif ($bln1 == '2') {
            $bl = (float)$bfr2['b1'];
        } elseif ($bln1 == '3') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'];
        } elseif ($bln1 == '4') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
        } elseif ($bln1 == '5') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'];
        } elseif ($bln1 == '6') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'];
        } elseif ($bln1 == '7') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'];
        } elseif ($bln1 == '8') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'];
        } elseif ($bln1 == '9') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'];
        } elseif ($bln1 == '10') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'];
        } elseif ($bln1 == '11') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '12') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
        }
        if ($pu == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
            $lp += $bl;
        } elseif ($bfr2['id_lokasi'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_region'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_area'] == $pu) {
            $lp += $bl;
        } elseif (substr($bfr2['estate'], 0, 4) == $pu) {
            $lp += $bl;
        } elseif ($bfr2['estate'] == $pu) {
            $lp += $bl;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_sbi_mill_0($bln1, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
        if ($bln1 == '1') {
            $bl = '';
        } elseif ($bln1 == '2') {
            $bl = (float)$bfr2['b1'];
        } elseif ($bln1 == '3') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'];
        } elseif ($bln1 == '4') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
        } elseif ($bln1 == '5') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'];
        } elseif ($bln1 == '6') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'];
        } elseif ($bln1 == '7') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'];
        } elseif ($bln1 == '8') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'];
        } elseif ($bln1 == '9') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'];
        } elseif ($bln1 == '10') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '11') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '12') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
        }
        if ($pu == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
            $lp += $bl;
        } elseif ($bfr2['id_lokasi'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_region'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_area'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['mill'] == $pu) {
            $lp += $bl;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_sbi_mill($bln1, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
        if ($bln1 == '1') {
            $bl = (float)$bfr2['b1'];
        } elseif ($bln1 == '2') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'];
        } elseif ($bln1 == '3') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
        } elseif ($bln1 == '4') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'];
        } elseif ($bln1 == '5') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'];
        } elseif ($bln1 == '6') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'];
        } elseif ($bln1 == '7') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'];
        } elseif ($bln1 == '8') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'];
        } elseif ($bln1 == '9') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'];
        } elseif ($bln1 == '10') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '11') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
        } elseif ($bln1 == '12') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'] + (float)$bfr2['b12'];
        }
        if ($pu == 'BGA' && ($bfr2['id_lokasi'] == 'KALTENG' || $bfr2['id_lokasi'] == 'KALBAR' || $bfr2['id_lokasi'] == 'RIAU')) {
            $lp += $bl;
        } elseif ($bfr2['id_lokasi'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_region'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['id_area'] == $pu) {
            $lp += $bl;
        } elseif ($bfr2['mill'] == $pu) {
            $lp += $bl;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function sum_sbi_mill($bln1, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
        if ($bln1 == '1') {
            $bl = '';
        } elseif ($bln1 == '2') {
            $bl = (float)$bfr2['b1'];
        } elseif ($bln1 == '3') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'];
        } elseif ($bln1 == '4') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
        } elseif ($bln1 == '5') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'];
        } elseif ($bln1 == '6') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'];
        } elseif ($bln1 == '7') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'];
        } elseif ($bln1 == '8') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'];
        } elseif ($bln1 == '9') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'];
        } elseif ($bln1 == '10') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'];
        } elseif ($bln1 == '11') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '12') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
        }
        if ($bfr2['mill'] == $pu) {
            $lp += $bl;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function sum_tsdhi_mill($w0, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($w0 == '01') {
            $tg = (float)$pt1['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
        }
        if ($pt1['mill'] == $pu) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_hi($ptg1, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_region'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_area'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['estate'] == $pu) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_sum_tsdhi_mill($w0, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($w0 == '01') {
            $tg = (float)$pt1['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
        }
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $lp += $tg;
        } elseif ($pt1['id_lokasi'] == $pu) {
            $lp += $tg;
        } elseif ($pt1['id_region'] == $pu) {
            $lp += $tg;
        } elseif ($pt1['id_area'] == $pu) {
            $lp += $tg;
        } elseif ($pt1['mill'] == $pu) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_sum_hi_mill($ptg1, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_region'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_area'] == $pu) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['mill'] == $pu) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_sum_hi_mill_akhir($ptg1, $bln, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && $l['periode'] == $bln && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_region'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['id_area'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        } elseif ($l['mill'] == $pu && $l['periode'] == $bln) {
            $prhi += (float)$l[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_sum_tsdhi_mill_akhir($w0, $bln, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $pt1) {
        if ($w0 == '01') {
            $tg = (float)$pt1['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
        }
        if ($pu == 'BGA' && $pt1['periode'] == $bln && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $lp += $tg;
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['id_region'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['id_area'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        } elseif ($pt1['mill'] == $pu && $pt1['periode'] == $bln) {
            $lp += $tg;
        }
        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}

function get_bi_bl($bln, $tbl, $pu)
{
    $bi_bl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['id_lokasi'] == $pu) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['id_region'] == $pu) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['id_area'] == $pu) {
            $bi_bl += (float)$l[$bln];
        } elseif ($l['mill'] == $pu) {
            $bi_bl += (float)$l[$bln];
        }
        if ($kk === $long) {
            $bi = $bi_bl;
        }
    }
    return $bi;
}
function get_bi_work_quality($bln, $tbl, $pu)
{
    $bi_bl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if (strtoupper($l['estate']) == strtoupper($pu)) {
            $bi_bl += (float)$l[$bln];
        }
        if ($kk === $long) {
            $bi = $bi_bl;
        }
    }
    return $bi;
}
function get_sum_hl($ptg2, $tbl, $pu)
{
    $prhl = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_lokasi'] == $pu) {
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_region'] == $pu) {
            $prhl += (float)$l[$ptg2];
        } elseif ($l['id_area'] == $pu) {
            $prhl += (float)$l[$ptg2];
        } elseif (substr($l['estate'], 0, 4) == $pu) {
            $prhl += (float)$l[$ptg2];
        } elseif ($l['estate'] == $pu) {
            $prhl += (float)$l[$ptg2];
        }
        if ($kk === $long) {
            $hl = $prhl;
        }
    }
    return $hl;
}


function get_sdhi($w0, $tbl, $pu)
{
    $jshi = 0;
    for ($ns = 1; $ns <= $w0; $ns++) {
        $tgl = 'tgl' . $ns;
        $n0 = 0;
        $mm = $tbl->num_rows - 1;
        foreach ($tbl as $ky => $bfr) {

            if ($pu == 'BGA' && ($bfr['id_lokasi'] == 'KALTENG' || $bfr['id_lokasi'] == 'KALBAR' || $bfr['id_lokasi'] == 'RIAU')) {
                $n0 += (float)$bfr[$tgl];
            } elseif ($bfr['id_lokasi'] == $pu) {
                $n0 += (float)$bfr[$tgl];
            } elseif ($bfr['id_region'] == $pu) {
                $n0 += (float)$bfr[$tgl];
            } elseif ($bfr['id_area'] == $pu) {
                $n0 += (float)$bfr[$tgl];
            } elseif (substr($bfr['estate'], 0, 4) == $pu) {
                $n0 += (float)$bfr[$tgl];
            } elseif ($bfr['estate'] ==  $pu) {
                $n0 += (float)$bfr[$tgl];
            }
            if ($ky === $mm) {
                if ($n0 == 0) {
                    $jshi = $jshi;
                } else {
                    $jshi++;
                }
            }
        }
    }
    return $jshi;
}

function get_mbsum_sbi($bln1, $tbl, $pu)
{

    $lp = 0;
    $a = $tbl->num_rows - 1;
    foreach ($tbl as $b => $bfr2) {
        if ($bln1 == '1') {
            $bl = '';
        } elseif ($bln1 == '2') {
            $bl = (float)$bfr2['b1'];
        } elseif ($bln1 == '3') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'];
        } elseif ($bln1 == '4') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'];
        } elseif ($bln1 == '5') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'];
        } elseif ($bln1 == '6') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'];
        } elseif ($bln1 == '7') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'];
        } elseif ($bln1 == '8') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'];
        } elseif ($bln1 == '9') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'];
        } elseif ($bln1 == '10') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'];
        } elseif ($bln1 == '11') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'];
        } elseif ($bln1 == '12') {
            $bl = (float)$bfr2['b1'] + (float)$bfr2['b2'] + (float)$bfr2['b3'] + (float)$bfr2['b4'] + (float)$bfr2['b5'] + (float)$bfr2['b6'] + (float)$bfr2['b7'] + (float)$bfr2['b8'] + (float)$bfr2['b9'] + (float)$bfr2['b10'] + (float)$bfr2['b11'];
        }
        if (strtoupper($bfr2['estate']) == strtoupper($pu)) {
            $lp += $bl;
        }

        if ($b == $a) {
            $hasil = $lp;
        }
    }
    return $hasil;
}
function get_mbsum_tsdhi($w0, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($w0 == '01') {
            $tg = (float)$pt1['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$pt1['tgl1'] + (float)$pt1['tgl2'] + (float)$pt1['tgl3'] + (float)$pt1['tgl4'] + (float)$pt1['tgl5'] + (float)$pt1['tgl6'] + (float)$pt1['tgl7'] + (float)$pt1['tgl8'] + (float)$pt1['tgl9'] + (float)$pt1['tgl10'] + (float)$pt1['tgl11'] + (float)$pt1['tgl12'] + (float)$pt1['tgl13'] + (float)$pt1['tgl14'] + (float)$pt1['tgl15'] + (float)$pt1['tgl16'] + (float)$pt1['tgl17'] + (float)$pt1['tgl18'] + (float)$pt1['tgl19'] + (float)$pt1['tgl20'] + (float)$pt1['tgl21'] + (float)$pt1['tgl22'] + (float)$pt1['tgl23'] + (float)$pt1['tgl24'] + (float)$pt1['tgl25'] + (float)$pt1['tgl26'] + (float)$pt1['tgl27'] + (float)$pt1['tgl28'] + (float)$pt1['tgl29'] + (float)$pt1['tgl30'] + (float)$pt1['tgl31'];
        }
        if (strtoupper($pt1['estate']) == strtoupper($pu)) {
            $prhi += $tg;
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_esum_hi_avg($ptg1, $tbl, $pu)
{
    $prhi = 0;
    $n = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        $value = (float)$pt1[$ptg1];
        if ($value > 0) {
            if ($pu == 'BGA' && ($pt1['estate'] > '')) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['id_region'] == $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['id_area'] == $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif (substr($pt1['estate'], 0, 4) == $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            } elseif ($pt1['estate'] ==  $pu) {
                $prhi += (float)$pt1[$ptg1];
                $n++;
            }
        }
        if ($kk === $long) {
            $hi =  pembagian($prhi, $n);
        }
    }
    return $hi;
}

function get_esum_hi($ptg1, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['id_region'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['id_area'] == $pu) {
            $prhi += (float)$pt1[$ptg1];
        } elseif (substr($pt1['estate'], 0, 4) == $pu) {
            $prhi += (float)$pt1[$ptg1];
        } elseif ($pt1['estate'] ==  $pu) {
            $prhi += (float)$pt1[$ptg1];
        }

        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_sum_bi($bi, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if (strtoupper($pt1['estate']) == strtoupper($pu)) {
            $prhi += (float)$pt1[$bi];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_esum_hi_mill($ptg1, $tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if (strtoupper($pt1['mill']) == strtoupper($pu)) {
            $prhi += (float)$pt1[$ptg1];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_esum_bgt_mill($tbl, $pu)
{
    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($pt1['mill'] == strtoupper($pu)) {
            $prhi += (float)$pt1['budget'];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_sum_bgt_mill_avarage($tbl, $pu)
{

    $prhi = 0;
    $x = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        $budget = (float)$pt1['budget'];
        if ($budget > 0) {
            if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
                $prhi += $budget;
                $x++;
            } elseif ($pt1['id_lokasi'] == $pu) {
                $prhi += $budget;
                $x++;
            } elseif ($pt1['id_region'] == $pu) {
                $prhi += $budget;
                $x++;
            } elseif ($pt1['mill'] ==  $pu) {
                $prhi += $budget;
                $x++;
            }
        }

        if ($kk === $long) {
            $hi = pembagian($prhi, $x);
        }
    }
    return $hi;
}

function get_sum_bgt_mill($tbl, $pu)
{

    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && ($pt1['id_lokasi'] == 'KALTENG' || $pt1['id_lokasi'] == 'KALBAR' || $pt1['id_lokasi'] == 'RIAU')) {
            $prhi += (float)$pt1['budget'];
        } elseif ($pt1['id_lokasi'] == $pu) {
            $prhi += (float)$pt1['budget'];
        } elseif ($pt1['id_region'] == $pu) {
            $prhi += (float)$pt1['budget'];
        } elseif ($pt1['id_area'] == $pu) {
            $prhi += (float)$pt1['budget'];
        } elseif (substr($pt1['estate'], 0, 4) == $pu) {
            $prhi += (float)$pt1['budget'];
        } elseif ($pt1['mill'] ==  $pu) {
            $prhi += (float)$pt1['budget'];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}

function get_hi_mill($tbl, $pu, $thn, $bln, $id_detail, $tgl)
{

    $prhi = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $pt1) {
        if ($pu == 'BGA' && $pt1['mill'] > '' && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['id_lokasi'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['id_region'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['id_area'] == $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        } elseif ($pt1['mill'] ==  $pu && $pt1['tahun'] == $thn && $pt1['periode'] == $bln && $pt1['id_detail'] == $id_detail) {
            $prhi += (float)$pt1[$tgl];
        }
        if ($kk === $long) {
            $hi = $prhi;
        }
    }
    return $hi;
}
function get_esum_tsdhi_sbi_avg($pu, $w0, $tbl1, $bln1, $tbl2)
{
    $rata1 = [];

    // fungsi untuk cek apakah baris sesuai dengan PU
    $isMatch = function ($pu, $row) {
        if ($pu == 'BGA' && in_array($row['id_lokasi'], ['KALTENG', 'KALBAR', 'RIAU'])) {
            return true;
        }
        return (
            $row['id_lokasi'] == $pu ||
            $row['id_region'] == $pu ||
            $row['id_area'] == $pu ||
            substr($row['estate'], 0, 4) == $pu ||
            $row['estate'] == $pu
        );
    };

    // === Loop pertama (tbl1) ===
    foreach ($tbl1 as $dr) {
        if (!$isMatch($pu, $dr)) continue;

        for ($ns = 1; $ns <= $w0; $ns++) {
            $val = $dr['tgl' . $ns];
            if ($val > 0) {
                $rata1[] = $val;
            }
        }
    }

    $sum_rpns = array_sum($rata1);
    $jml_rpns = count($rata1);
    $rata_hi  = $jml_rpns > 0 ? $sum_rpns / $jml_rpns : 0;
    $shi      = $rata_hi;

    // === Loop kedua (tbl2) ===
    $sb1 = [];
    $bln3 = ($bln1 == 1) ? 1 : $bln1 - 1;

    for ($ns = 1; $ns <= $bln3; $ns++) {
        $col = 'b' . $ns;
        $total = 0;
        $count = 0;

        foreach ($tbl2 as $ds) {
            if (!$isMatch($pu, $ds)) continue;
            $val = $ds[$col];
            if ($val > 0) {
                $total += $val;
                $count++;
            }
        }

        $sb1[] = $count > 0 ? $total / $count : 0;
    }

    $sum_sb1  = array_sum($sb1);
    $jml_sb1  = count($sb1);

    $sbi = ($jml_sb1 + $jml_rpns) > 0
        ? ($sum_sb1 + $sum_rpns) / ($jml_sb1 + $jml_rpns)
        : 0;

    return [
        'rata2' => $rata_hi,
        'shi'   => $shi,
        'sbi'   => $sbi,
    ];
}

function get_esum_tsdhi_sbi($pu, $w0, $tbl1, $bln1, $tbl2)
{
    $rata1 = array();
    foreach ($tbl1 as $nn => $dr) {
        if ($dr['estate'] == strtoupper($pu)) {
            for ($ns = 1; $ns <= $w0; $ns++) {
                $tgl = 'tgl' . $ns;
                $dr1 = $dr[$tgl];
                if ($dr1 > 0) {
                    $rata1[] = ['rpns' => $dr1];
                }
            }
        }
    }
    $jml_rpns = count($rata1);
    $sum_rpns = array_sum(array_column($rata1, 'rpns'));
    $rata_hi = $sum_rpns / $jml_rpns;
    $shi = ($jml_rpns > 0) ? $sum_rpns / $jml_rpns : 0;

    $sb1 = array();
    if ($bln1 == 1) {
        $bln3 = 1;
    } else {
        $bln3 = $bln1 - 1;
    }
    for ($ns = 1; $ns <= $bln3; $ns++) {
        $bsbl = 'b' . $ns;

        $ds1 = 0;
        $ii = $tbl2->num_rows - 1;
        foreach ($tbl2 as $jj => $ds) {
            if ($ds['estate'] == strtoupper($pu)) {
                $ds1 = $ds[$bsbl];
            }
        }
        if ($jj == $ii) {
            if ($ds1 > 0) {
                $sb1[] = ['rpns' => $ds1];
            }
        }
    }

    $jml_sb1 = count($sb1);
    $sum_sb1 = array_sum(array_column($sb1, 'rpns'));

    $jml_rata1 = count($rata1);
    $sum_rata1 = array_sum(array_column($rata1, 'rpns'));


    $sbi = ($jml_sb1 + $jml_rata1) > 0 ? ($sum_sb1 + $sum_rata1) / ($jml_sb1 + $jml_rata1) : 0;
    $data = ['rata2' => $rata_hi, 'shi' => $shi, 'sbi' => $sbi];

    return $data;
}

function stot($tbl, $pu)
{
    $stot = array();
    if ($pu == 'BGA') {
        foreach ($tbl as $row) {
            $stot[] = ['nama_region' => $row['nama_region']];
        }
    } elseif ($pu == 'KALTENG' || $pu == 'KALBAR' || $pu == 'RIAU') {
        foreach ($tbl as $row) {
            if ($row['lokasi'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_region']];
            }
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        foreach ($tbl as $row) {
            if ($row['rg'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_region']];
            }
        }
    } elseif (substr($pu, 0, 3) == 'Are') {
        foreach ($tbl as $row) {
            if ($row['ar'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_region']];
            }
        }
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
        foreach ($tbl as $row) {
            if ($row['nama_region'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_region']];
            }
        }
    }
    return $stot;
}
function stot2($tbl, $pu)
{
    $stot = array();
    if ($pu == 'BGA') {
        foreach ($tbl as $row) {
            $stot[] = ['nama_region' => $row['nama_unit']];
        }
    } elseif ($pu == 'KALTENG' || $pu == 'KALBAR' || $pu == 'RIAU') {
        foreach ($tbl as $row) {
            if ($row['nama_provinsi'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_unit']];
            }
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        foreach ($tbl as $row) {
            if ($row['nama_region'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_unit']];
            }
        }
    } elseif (substr($pu, 0, 3) == 'Are') {
        foreach ($tbl as $row) {
            if ($row['nama_area'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_unit']];
            }
        }
    } elseif (substr($pu, 0, 3) <> 'BGA' or substr($pu, 0, 3) <> 'REG' or substr($pu, 0, 3) <> 'Are' or substr($pu, 0, 3) <> 'KAL' or substr($pu, 0, 3) <> 'RIA') {
        foreach ($tbl as $row) {
            if ($row['nama_unit'] == $pu) {
                $stot[] = ['nama_region' => $row['nama_unit']];
            }
        }
    }
    return $stot;
}
function bbc($bln1, $tbl, $pu)
{
    $snsbbc = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $v3 => $bc) {
        if ($bln1 == 1 or $bln1 == 2 or $bln1 == 3 or $bln1 == 4) {
            $tbbc = (float)$bc['b1'] + (float)$bc['b2'] + (float)$bc['b3'] + (float)$bc['b4'];
        } elseif ($bln1 == 5 or $bln1 == 6 or $bln1 == 7 or $bln1 == 8) {
            $tbbc = (float)$bc['b5'] + (float)$bc['b6'] + (float)$bc['b7'] + (float)$bc['b8'];
        } elseif ($bln1 == 9 or $bln1 == 10 or $bln1 == 11 or $bln1 == 12) {
            $tbbc = (float)$bc['b9'] + (float)$bc['b10'] + (float)$bc['b11'] + (float)$bc['b12'];
        }

        if ($pu == 'BGA' && ($bc['id_lokasi'] == 'KALTENG' || $bc['id_lokasi'] == 'KALBAR' || $bc['id_lokasi'] == 'RIAU')) {
            $snsbbc += $tbbc;
        } elseif ($bc['id_lokasi'] == $pu) {
            $snsbbc += $tbbc;
        } elseif ($bc['id_region'] == $pu) {
            $snsbbc += $tbbc;
        } elseif ($bc['id_area'] == $pu) {
            $snsbbc += $tbbc;
        } elseif (substr($bc['estate'], 0, 4) == $pu) {
            $snsbbc += $tbbc;
        } elseif ($bc['estate'] == $pu) {
            $snsbbc += $tbbc;
        }
        if ($v3 === $long) {
            $snsbbc = $snsbbc;
        }
    }
    return $snsbbc;
}

function ach($a, $b)
{

    if ($a == 0 || $b == 0) {
        $ach = 0;
    } else {
        $ach = ($a / $b) * 100;
    }
    return $ach;
}

function growth($a, $b)
{

    if ($a == 0 || $b == 0) {
        $growth =  0;
    } else {
        $growth = (($a - $b) / $b) * 100;
    }
    return $growth;
}


function bagi_kali_2v_100($a, $b)
{

    if ($a == 0 || $b == 0) {
        $hasil = 0;
    } else {
        $hasil = ($a / $b) * 100;
    }
    return $hasil;
}
function bagi_kali_3v_100($a, $b, $c)
{

    if ($a == 0 || $b == 0 || $c == 0) {
        $hasil = 0;
    } else {
        $hasil = ($a / ($b * $c)) * 100;
    }
    return $hasil;
}

function bagi_kali_2v_1000($a, $b)
{

    if ($a == 0 || $b == 0) {
        $hasil = 0;
    } else {
        $hasil = ($a / $b) * 1000;
    }
    return $hasil;
}

function kali_bagi_1000($a, $b)
{

    if ($a == 0 || $b == 0) {
        $hasil = 0;
    } else {
        $hasil = ($a * $b) / 1000;
    }
    return $hasil;
}

function pembagian($a, $b)
{

    if ($a == 0 || $b == 0) {
        $hasil = 0;
    } else {
        $hasil = $a / $b;
    }
    return $hasil;
}
function bagi_1000($a)
{

    if ($a == 0) {
        $hasil = 0;
    } else {
        $hasil = $a / 1000;
    }
    return $hasil;
}
function get_bi_unit4($bln, $tbl, $pu)
{
    $bi_bl = 0;
    $j = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($pu == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif ($l['id_lokasi'] == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif ($l['id_region'] == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif ($l['id_area'] == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif (substr($l['unit'], 0, 4) == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        } elseif ($l['unit'] == $pu) {
            if ($l[$bln] > 0) {
                $bi_bl += (float)$l[$bln];
                $j++;
            }
        }
        if ($kk === $long) {
            if ($bi_bl != 0 || $j != 0) {
                $bi = $bi_bl / $j;
            }
        }
    }
    return $bi;
}

function get_hi_traksi($var, $tbl, $region)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($region == 'BGA' && $l['traksi'] > '') {
            $hasil += (float)$l[$var];
        } elseif ($region == 'RAYON 1' && ($l['traksi'] == 'CMNT' || $l['traksi'] == 'CKMT' || $l['traksi'] == 'CPNT' || $l['traksi'] == 'CCMT')) {
            $hasil += (float)$l[$var];
        } elseif ($region == 'RAYON 2' && ($l['traksi'] == 'CMGT' || $l['traksi'] == 'CKNT' || $l['traksi'] == 'CBNT' || $l['traksi'] == 'CKBT')) {
            $hasil += (float)$l[$var];
        } elseif ($region == 'RAYON 3' && ($l['traksi'] == 'CHJT' || $l['traksi'] == 'CNJT' || $l['traksi'] == 'PNDT' || $l['traksi'] == 'CBJT')) {
            $hasil += (float)$l[$var];
        } elseif ($l['traksi'] == $region) {
            $hasil += (float)$l[$var];
        }
        if ($kk === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}

function get_sdhi_traksi($w0, $tbl, $region)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($w0 == '01') {
            $tg = (float)$l['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'] + (float)$l['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'] + (float)$l['tgl30'] + (float)$l['tgl31'];
        }
        if ($region == 'BGA' && $l['traksi'] > '') {
            $hasil += $tg;
        } elseif ($region == 'RAYON 1' && ($l['traksi'] == 'CMNT' || $l['traksi'] == 'CKMT' || $l['traksi'] == 'CPNT' || $l['traksi'] == 'CCMT')) {
            $hasil += $tg;
        } elseif ($region == 'RAYON 2' && ($l['traksi'] == 'CMGT' || $l['traksi'] == 'CKNT' || $l['traksi'] == 'CBNT' || $l['traksi'] == 'CKBT')) {
            $hasil += $tg;
        } elseif ($region == 'RAYON 3' && ($l['traksi'] == 'CHJT' || $l['traksi'] == 'CNJT' || $l['traksi'] == 'PNDT' || $l['traksi'] == 'CBJT')) {
            $hasil += $tg;
        } elseif ($l['traksi'] == $region) {
            $hasil += $tg;
        }
        if ($kk === $long) {
            $sdhi = $hasil;
        }
    }
    return $sdhi;
}

function get_count_traksi($tbl, $region)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($region == 'BGA' && $l['traksi'] > '') {
            $hasil++;
        } elseif ($region == 'RAYON 1' && ($l['traksi'] == 'CMNT' || $l['traksi'] == 'CKMT' || $l['traksi'] == 'CPNT' || $l['traksi'] == 'CCMT')) {
            $hasil++;
        } elseif ($region == 'RAYON 2' && ($l['traksi'] == 'CMGT' || $l['traksi'] == 'CKNT' || $l['traksi'] == 'CBNT' || $l['traksi'] == 'CKBT')) {
            $hasil++;
        } elseif ($region == 'RAYON 3' && ($l['traksi'] == 'CHJT' || $l['traksi'] == 'CNJT' || $l['traksi'] == 'PNDT' || $l['traksi'] == 'CBJT')) {
            $hasil++;
        } elseif ($l['traksi'] == $region) {
            $hasil++;
        }
        if ($key === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}

function get_count_traksi_sdhi($tbl, $region)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($region == 'BGA' && $l['traksi'] > '') {
            $hasil = $l['jumlah'];
        } elseif ($region == 'RAYON 1' && ($l['traksi'] == 'CMNT' || $l['traksi'] == 'CKMT' || $l['traksi'] == 'CPNT' || $l['traksi'] == 'CCMT')) {
            $hasil = $l['jumlah'];
        } elseif ($region == 'RAYON 2' && ($l['traksi'] == 'CMGT' || $l['traksi'] == 'CKNT' || $l['traksi'] == 'CBNT' || $l['traksi'] == 'CKBT')) {
            $hasil = $l['jumlah'];
        } elseif ($region == 'RAYON 3' && ($l['traksi'] == 'CHJT' || $l['traksi'] == 'CNJT' || $l['traksi'] == 'PNDT' || $l['traksi'] == 'CBJT')) {
            $hasil = $l['jumlah'];
        } elseif ($l['traksi'] == $region) {
            $hasil = $l['jumlah'];
        }
        if ($key === $long) {
            $sdhi = $hasil;
        }
    }
    return $sdhi;
}

function get_produksi_traksi($ptg1, $tbl, $unit)
{

    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($unit == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $hasil += (float)$l[$ptg1];
        } elseif ($l['id_lokasi'] == $unit) {
            $hasil += (float)$l[$ptg1];
        } elseif ($l['id_area'] == $unit) {
            $hasil += (float)$l[$ptg1];
        }
        if ($key === $long) {
            $hi = $hasil;
        }

        if ($key === $long) {
            $x = $hasil;
        }
    }
    return $hi;
}

function get_produksi_traksi_sdhi($w0, $tbl, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($w0 == '01') {
            $tg = (float)$l['tgl1'];
        } elseif ($w0 == '02') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'];
        } elseif ($w0 == '03') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'];
        } elseif ($w0 == '04') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'];
        } elseif ($w0 == '05') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'];
        } elseif ($w0 == '06') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'];
        } elseif ($w0 == '07') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'];
        } elseif ($w0 == '08') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'];
        } elseif ($w0 == '09') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'];
        } elseif ($w0 == '10') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'];
        } elseif ($w0 == '11') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'];
        } elseif ($w0 == '12') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'];
        } elseif ($w0 == '13') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'];
        } elseif ($w0 == '14') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'];
        } elseif ($w0 == '15') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'];
        } elseif ($w0 == '16') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'];
        } elseif ($w0 == '17') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'];
        } elseif ($w0 == '18') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'];
        } elseif ($w0 == '19') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'];
        } elseif ($w0 == '20') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'];
        } elseif ($w0 == '21') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'];
        } elseif ($w0 == '22') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'];
        } elseif ($w0 == '23') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'];
        } elseif ($w0 == '24') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'];
        } elseif ($w0 == '25') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'];
        } elseif ($w0 == '26') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'];
        } elseif ($w0 == '27') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'];
        } elseif ($w0 == '28') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'];
        } elseif ($w0 == '29') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'];
        } elseif ($w0 == '30') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'] + (float)$l['tgl30'];
        } elseif ($w0 == '31') {
            $tg = (float)$l['tgl1'] + (float)$l['tgl2'] + (float)$l['tgl3'] + (float)$l['tgl4'] + (float)$l['tgl5'] + (float)$l['tgl6'] + (float)$l['tgl7'] + (float)$l['tgl8'] + (float)$l['tgl9'] + (float)$l['tgl10'] + (float)$l['tgl11'] + (float)$l['tgl12'] + (float)$l['tgl13'] + (float)$l['tgl14'] + (float)$l['tgl15'] + (float)$l['tgl16'] + (float)$l['tgl17'] + (float)$l['tgl18'] + (float)$l['tgl19'] + (float)$l['tgl20'] + (float)$l['tgl21'] + (float)$l['tgl22'] + (float)$l['tgl23'] + (float)$l['tgl24'] + (float)$l['tgl25'] + (float)$l['tgl26'] + (float)$l['tgl27'] + (float)$l['tgl28'] + (float)$l['tgl29'] + (float)$l['tgl30'] + (float)$l['tgl31'];
        }
        if ($unit == 'BGA' && ($l['id_lokasi'] == 'KALTENG' || $l['id_lokasi'] == 'KALBAR' || $l['id_lokasi'] == 'RIAU')) {
            $hasil += $tg;
        } elseif ($l['id_lokasi'] == $unit) {
            $hasil += $tg;
        } elseif ($l['id_area'] == $unit) {
            $hasil += $tg;
        }
        if ($kk === $long) {
            $sdhi = $hasil;
        }
    }
    return $sdhi;
}

function get_standar_traksi($tbl, $region)
{
    $ton_unit = 0;
    $ton_rit = 0;
    $km_rit = 0;
    $length = 0;
    $previousTraksi = [];
    $long = $tbl->num_rows - 1;

    foreach ($tbl as $key => $l) {
        if ($region == 'BGA' && $l['traksi'] > '') {
            if ($l['ket'] == 'ton/unit/hari') {
                $ton_unit += $l['nilai'];
            } elseif ($l['ket'] == 'ton/rit') {
                $ton_rit += $l['nilai'];
            } elseif ($l['ket'] == 'km/rit') {
                $km_rit += $l['nilai'];
            }
            if (!in_array($l['traksi'], $previousTraksi)) {
                $length++;
                $previousTraksi[] = $l['traksi'];
            }
        } elseif ($region == 'RAYON 1' && ($l['traksi'] == 'CMNT' || $l['traksi'] == 'CKMT' || $l['traksi'] == 'CPNT' || $l['traksi'] == 'CCMT')) {
            if ($l['ket'] == 'ton/unit/hari') {
                $ton_unit += $l['nilai'];
            } elseif ($l['ket'] == 'ton/rit') {
                $ton_rit += $l['nilai'];
            } elseif ($l['ket'] == 'km/rit') {
                $km_rit += $l['nilai'];
            }
            if (!in_array($l['traksi'], $previousTraksi)) {
                $length++;
                $previousTraksi[] = $l['traksi'];
            }
        } elseif ($region == 'RAYON 2' && ($l['traksi'] == 'CMGT' || $l['traksi'] == 'CKNT' || $l['traksi'] == 'CBNT' || $l['traksi'] == 'CKBT')) {
            if ($l['ket'] == 'ton/unit/hari') {
                $ton_unit += $l['nilai'];
            } elseif ($l['ket'] == 'ton/rit') {
                $ton_rit += $l['nilai'];
            } elseif ($l['ket'] == 'km/rit') {
                $km_rit += $l['nilai'];
            }
            if (!in_array($l['traksi'], $previousTraksi)) {
                $length++;
                $previousTraksi[] = $l['traksi'];
            }
        } elseif ($region == 'RAYON 3' && ($l['traksi'] == 'CHJT' || $l['traksi'] == 'CNJT' || $l['traksi'] == 'PNDT' || $l['traksi'] == 'CBJT')) {
            if ($l['ket'] == 'ton/unit/hari') {
                $ton_unit += $l['nilai'];
            } elseif ($l['ket'] == 'ton/rit') {
                $ton_rit += $l['nilai'];
            } elseif ($l['ket'] == 'km/rit') {
                $km_rit += $l['nilai'];
            }
            if (!in_array($l['traksi'], $previousTraksi)) {
                $length++;
                $previousTraksi[] = $l['traksi'];
            }
        } elseif ($l['traksi'] == $region) {
            if ($l['ket'] == 'ton/unit/hari') {
                $ton_unit += $l['nilai'];
            } elseif ($l['ket'] == 'ton/rit') {
                $ton_rit += $l['nilai'];
            } elseif ($l['ket'] == 'km/rit') {
                $km_rit += $l['nilai'];
            }
            if (!in_array($l['traksi'], $previousTraksi)) {
                $length++;
                $previousTraksi[] = $l['traksi'];
            }
        }

        if ($key === $long) {
            if ($region == 'BGA' || $region == 'RAYON 1' || $region == 'RAYON 2' || $region == 'RAYON 3') {
                $tonUnit = pembagian($ton_unit, $length);
                $tonRit = pembagian($ton_rit, $length);
                $kmRit = pembagian($km_rit, $length);
            } else {
                $tonUnit = $ton_unit;
                $tonRit = $ton_rit;
                $kmRit = $km_rit;
            }
            $hasil = ['ton_unit' => $tonUnit, 'ton_rit' => $tonRit, 'km_rit' => $kmRit];
        }
    }

    return $hasil;
}

function get_rit_traksi($tbl, $region)
{
    $rit = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($region == 'BGA' && $l['traksi'] > '') {
            $rit++;
        } elseif ($region == 'RAYON 1' && ($l['traksi'] == 'CMNT' || $l['traksi'] == 'CKMT' || $l['traksi'] == 'CPNT' || $l['traksi'] == 'CCMT')) {
            $rit++;
        } elseif ($region == 'RAYON 2' && ($l['traksi'] == 'CMGT' || $l['traksi'] == 'CKNT' || $l['traksi'] == 'CBNT' || $l['traksi'] == 'CKBT')) {
            $rit++;
        } elseif ($region == 'RAYON 3' && ($l['traksi'] == 'CHJT' || $l['traksi'] == 'CNJT' || $l['traksi'] == 'PNDT' || $l['traksi'] == 'CBJT')) {
            $rit++;
        } elseif ($l['traksi'] == $region) {
            $rit++;
        }
        if ($kk === $long) {
            $hasil = $rit;
        }
    }
    return $hasil;
}

function get_count_alat_berat($tbl, $kode, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($unit == 'ALL UNIT') {
            $hasil++;
        } elseif ($unit != 'ALL UNIT' && $kode == substr($l['no_io'], 4, 2)) {
            $hasil++;
        }
        if ($key === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}

function get_hi_alat_berat($var, $tbl, $kode, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $kk => $l) {
        if ($unit == 'ALL UNIT') {
            $hasil += (float)$l[$var];
        } elseif ($unit != 'ALL UNIT' && $kode == substr($l['no_io'], 4, 2)) {
            $hasil += (float)$l[$var];
        }
        if ($kk === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}

function get_count_alat_berat_sdhi($tbl, $kode, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($unit == 'ALL UNIT') {
            $hasil += $l['jumlah'];
        } elseif ($unit != 'ALL UNIT' && $kode == substr($l['no_io'], 4, 2)) {
            $hasil += $l['jumlah'];
        }
        if ($key === $long) {
            $sdhi = $hasil;
        }
    }
    return $sdhi;
}
function get_populasi_alat_berat($tbl, $unit)
{
    $hasil = 0;
    $long = $tbl->num_rows - 1;
    foreach ($tbl as $key => $l) {
        if ($unit == 'ALL UNIT') {
            $hasil++;
        } elseif ($unit == strtoupper($l['jenis_unit'])) {
            $hasil++;
        } elseif ($unit == 'BACKHOE LOADER' && strtoupper($l['jenis_unit']) == 'BAKCHOE LOADER') {
            $hasil++;
        } elseif (substr($unit, 0, 3) == strtoupper($l['jenis_unit'])) {
            $hasil++;
        }
        if ($key === $long) {
            $hi = $hasil;
        }
    }
    return $hi;
}

function order_unit($pu, $result)
{
    $data =  [];
    // BGA
    if ($pu == 'BGA') {
        $data[] =  ['nama_region' => 'BGA'];
        $existingProvinsi = [];
        $regionUnitData = [];
        $lastRegion = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $region = $row['nama_region'];
            // $estate = $row['unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }
            if ($region !== $lastRegion) {
                $regionUnitData[] = [
                    'nama_region' => $region,
                    // 'estates' => [$estate],
                ];
                $lastRegion = $region;
            } else {
                // $regionUnitData[count($regionUnitData) - 1]['estates'][] = $estate;
            }
        }

        foreach ($regionUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
            foreach ($item['estates'] as $estate) {
                $data[] = ['nama_region' => $estate];
            }
        }
    } elseif (substr($pu, 0, 3) == 'KAL') {
        $existingProvinsi = [];
        $regionUnitData = [];
        $lastRegion = null;

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }
            if ($region !== $lastRegion) {
                $regionUnitData[] = [
                    'nama_region' => $region,
                    'estates' => [$estate],
                ];
                $lastRegion = $region;
            } else {
                $regionUnitData[count($regionUnitData) - 1]['estates'][] = $estate;
            }
        }
        foreach ($regionUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
            foreach ($item['estates'] as $estate) {
                $data[] = ['nama_region' => $estate];
            }
        }
    } elseif (substr($pu, 0, 3) == 'REG') {
        $existingRegion = [];
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];
            if (!in_array($region, $existingRegion)) {
                $data[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }

        foreach ($groupedUnits as $prefix => $units) {
            sort($units);
            $groupedUnits[$prefix] = $units;
        }
        $existingUnits = [];
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                if (!in_array($unit, $existingUnits)) {
                    $data[] = ['nama_region' => $unit];
                    $existingUnits[] = $unit;
                }
            }
        }
    }

    if (substr($pu, 3, 1) == 'E') {
        $groupedUnits = [];

        while ($row = $result->fetch_assoc()) {

            $estate = $row['nama_unit'];
            $prefix = substr($estate, 0, 4);
            $groupedUnits[$prefix][] = $estate;
        }
        foreach ($groupedUnits as &$units) {
            sort($units);
        }
        foreach ($groupedUnits as $units) {
            foreach ($units as $unit) {
                $data[] = ['nama_region' => $unit];
            }
        }
    } elseif ($pu == 'All') {
        $existingProvinsi = [];
        $existingRegion = [];
        $existingEstate = [];
        $provinsiData[] =  ['nama_region' => 'BGA'];
        $regionData = [];
        $estateData4 = [];
        $estateDataOther = [];
        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $region = $row['nama_region'];
            $estate = $row['nama_unit'];

            if (!in_array($provinsi, $existingProvinsi)) {
                $provinsiData[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            if (!in_array($region, $existingRegion)) {
                $regionData[] = ['nama_region' => $region];
                $existingRegion[] = $region;
            }

            if (!in_array($estate, $existingEstate)) {
                if (strlen($estate) == 4) {
                    $estateData4[] = ['nama_region' => $estate];
                } else {
                    $estateDataOther[] = ['nama_region' => $estate];
                }
                $existingEstate[] = $estate;
            }
            $data = array_merge($provinsiData, $regionData, $estateData4, $estateDataOther);
        }
    } else {
        // MILL
        while ($row = $result->fetch_assoc()) {
            $estate = $row['nama_unit'];
            $data[] = ['nama_region' => $estate];
        }
    }

    return $data;
}
function order_unit_pengolahan($pu, $result)
{
    $data =  [];
    if ($pu == 'BGA') {
        $data[] =  ['nama_region' => 'BGA'];
        $existingProvinsi = [];
        $estateUnitData = [];

        while ($row = $result->fetch_assoc()) {
            $provinsi = $row['nama_provinsi'];
            $estate = $row['nama_unit'];
            if (!in_array($provinsi, $existingProvinsi)) {
                $data[] = ['nama_region' => $provinsi];
                $existingProvinsi[] = $provinsi;
            }

            $estateUnitData[] = [
                'nama_region' => $estate,
            ];
        }

        foreach ($estateUnitData as $item) {
            $data[] = ['nama_region' => $item['nama_region']];
        }
        $regions = array_column($data, 'nama_region');
        $key = array_search('KALBAR', $regions);
        if ($key !== false) {
            array_splice($data, $key + 1, 0, [['nama_region' => 'RIAU']]);
        }
    }

    return $data;
}
