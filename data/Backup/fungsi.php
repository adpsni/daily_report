<?php
error_reporting(0);
$time_sekarang = time();
//function hari_min0($fl){ $fl = date("Y-m-d",strtotime("-0 days",$fl)); return $fl; }
//function hari_min1($fl){ $fl = date("Y-m-d",strtotime("-1 days",$fl)); return $fl; }
//function hari_min2($fl){ $fl = date("Y-m-d",strtotime("-2 days",$fl)); return $fl; }

$merah = '#F00';
$kuning = '#FF0';
$lime = '#FC0';
$hijau = '#0F0';
$biru = '#00F';

function fn_font($penc)
{
    if ($penc > 0 and $penc <= 90) {
        $wfn = '#FFF';
    } elseif ($penc > 90 and $penc <= 100) {
        $wfn = '#000';
    } elseif ($penc > 100) {
        $wfn = '#000';
    } else {
        $wfn = '#FFF';
    }
    return $wfn;
}
function bg_grwn($penc)
{
    if ($penc > 0 and $penc <= 90) {
        $wbg = '#F00';
    } elseif ($penc > 90 and $penc <= 100) {
        $wbg = '#FF0';
    } elseif ($penc > 100) {
        $wbg = '#0F0';
    } else {
        $wbg = '';
    }
    return $wbg;
}

function ribu($nilai)
{
    return number_format($nilai, 0, ',', '.');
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
        $esum = "id_area>'' ";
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

function mbsum($region)
{
    $esum = "estate='" . $region . "'";
    return $esum;
}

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
function ch($ch)
{
    $ch = str_replace("1", "AR 1", $ch);
    $ch = str_replace("2", "AR 2", $ch);
    $ch = str_replace("3AB", "AR 3AB", $ch);
    $ch = str_replace("4AB", "AR 4AB", $ch);
    $ch = str_replace("5AB", "AR 5AB", $ch);
    $ch = str_replace("5C", "AR 5C", $ch);
    $ch = str_replace("6AB", "AR 6AB", $ch);
    $ch = str_replace("7A", "AR 7A", $ch);
    $ch = str_replace("7B", "AR 7B", $ch);
    $ch = str_replace("8A", "AR 8A", $ch);
    $ch = str_replace("8B", "AR 8B", $ch);
    $ch = str_replace("9", "AR 9", $ch);
    $ch = str_replace("10", " 10", $ch);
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

function sdbh($mb)
{
    if ($mb == '1') {
        $mb = '';
    } elseif ($mb == '2') {
        $mb = 'h1';
    } elseif ($mb == '3') {
        $mb = 'h1+h2';
    } elseif ($mb == '4') {
        $mb = 'h1+h2+h3';
    } elseif ($mb == '5') {
        $mb = 'h1+h2+h3+h4';
    } elseif ($mb == '6') {
        $mb = 'h1+h2+h3+h4+h5';
    } elseif ($mb == '7') {
        $mb = 'h1+h2+h3+h4+h5+h6';
    } elseif ($mb == '8') {
        $mb = 'h1+h2+h3+h4+h5+h6+h7';
    } elseif ($mb == '9') {
        $mb = 'h1+h2+h3+h4+h5+h6+h7+h8';
    } elseif ($mb == '10') {
        $mb =  'h1+h2+h3+h4+h5+h6+h7+h8+h9';
    } elseif ($mb == '11') {
        $mb =  'h1+h2+h3+h4+h5+h6+h7+h8+h9+h10';
    } elseif ($mb == '12') {
        $mb =  'h1+h2+h3+h4+h5+h6+h7+h8+h9+h10+h11';
    }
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
                $hari = 'UnKnown';
            }
            break;
    }
    $tanggalIndonesia = $hari . " | " . $tgl . " " . $bln . " " . $thn;
    return $tanggalIndonesia;
}


?>
<style>
    .num {
        mso-number-format: General;
    }

    .text {
        mso-number-format: "\@";
        /*force text*/
    }

    .str {
        mso-number-format: "#,##0_ ;-#,##0";
    }

    .spr {
        mso-number-format: "#,##0.00_ ;[white]-#,##0.00";
    }

    .strong {
        font-weight: bold;
    }

    /* background-color:#FFC;} */

    container {
        width: 100%;
        min-height: 200px;
    }
</style>