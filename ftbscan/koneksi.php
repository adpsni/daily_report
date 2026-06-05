<?php
//variabel koneksi
$conn = mysqli_connect("localhost","root","","doc_wil5");

if(mysqli_connect_errno()){
	echo 'Gagal melakukan koneksi ke Database : '.mysqli_connect_error();}   
date_default_timezone_set('Asia/Jakarta');
$lst = date("Y-m-d H:i:s", time());

if(!$conn){
	echo "Koneksi Database Gagal...!!!";
}

function indonesian_date ($timestamp = '', $date_format = 'l, j F Y | ') {
    if (trim ($timestamp) == '')
    {$timestamp = time ();}
    elseif (!ctype_digit ($timestamp))
    { $timestamp = strtotime ($timestamp); }

    $date_format = preg_replace ("/S/", "", $date_format);
    $pattern = array (
        '/Mon[^day]/','/Tue[^sday]/','/Wed[^nesday]/','/Thu[^rsday]/',
        '/Fri[^day]/','/Sat[^urday]/','/Sun[^day]/','/Monday/','/Tuesday/',
        '/Wednesday/','/Thursday/','/Friday/','/Saturday/','/Sunday/',
        '/Jan[^uary]/','/Feb[^ruary]/','/Mar[^ch]/','/Apr[^il]/','/May/',
        '/Jun[^e]/','/Jul[^y]/','/Aug[^ust]/','/Sep[^tember]/','/Oct[^ober]/',
        '/Nov[^ember]/','/Dec[^ember]/','/January/','/February/','/March/',
        '/April/','/June/','/July/','/August/','/September/','/October/',
        '/November/','/December/',
    );
    $replace = array ( 'Sen','Sel','Rab','Kam','Jum','Sab','Min',
        'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu',
        'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des',
        'Januari','Februari','Maret','April','Juni','Juli','Agustus','Sepember',
        'Oktober','November','Desember',
    );
    $tgl_indo = date ($date_format, $timestamp);
    $tgl_indo = preg_replace ($pattern, $replace, $tgl_indo);
    $tgl_indo = "{$tgl_indo}";
    return $tgl_indo;
}
//$tgl_indo = date ($date_format);
//$tgl_indo = "{$tgl_indo}";
//===========================================

?>