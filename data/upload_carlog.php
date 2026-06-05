<?php  include 'index.php';  include 'fungsi.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
   </script>  ';
$time_sekarang = time();	
$last_upload = date("Y-m-d H:i:s", time());

if(isset($_POST['tgl'])==''){$pi = date("d-m-Y",strtotime("-1 days",time()));}else{$pi = $_POST['tgl'];}
$w0 = substr($pi,0,2);
$xb0 = substr($pi,3,2);
$thn1 = substr($pi,6,4); $thn2 = $thn1-1;
if(substr($w0,0,1)==0){$ptg1 = 'tgl'.substr($w0,1);}else{$ptg1 = 'tgl'.$w0;}
if(substr($xb0,0,1)==0){$bln1 = substr($xb0,1);}else{$bln1 = $xb0;} ?>

<main id="main" class="main">
<div class="pagetitle">
<h1>Upload Carlog Driver/Operator</h1>
</div><!-- End Page Title -->

<script type="text/javascript" src="../Excel/excel-reader-html/xlsx.full.min.js"></script>    
<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>  
                                           
<style>
.table-responsive>.fixed-column {
    position: absolute;
    display: inline-block;
    width: auto;
    border-right: 1px solid #ddd;
    background:#FFF;}
@media(min-width:768px) {
    .table-responsive>.fixed-column {
        display: none; } }
</style>

<div class="row"><div class="col-lg-12">
<form class="row g-2" name="form_upload" id="form_upload" action="<?php echo $_SERVER['REQUEST_URI'] ?>" onSubmit="return validateForm()" method="post" enctype="multipart/form-data">              
<div class="col-md-5"><div class="input-group">
<input type="file" id="ambil" name="ambil" class="form-control" accept=".xlsx" aria-describedby="inputGroupPrepend2" >                 
</div></div> 
<div class="col-md-3"><div class="input-group">
<span class="input-group-text" id="inputGroupPrepend2">Tanggal Transaksi Laporan</span>
<input type="text" name="tgl" id="tgl" class="form-select" value="<?php echo $pi ?>" maxlength="10" readonly />            
</div></div>  
<div class="col-2">
<input name="upload" type="submit" value="Upload" class="btn btn-primary">
</div>              
</form>

<div id="excel_data" class="mt-5"></div>
</div></div>  
 <!-- ============================================================== -->    




                                                  
<script type="text/javascript">

    function validateForm(){
       function hasExtension(inputID, exts) {
           var fileName = document.getElementById(inputID).value;
          return (new RegExp('(' + exts.join('|').replace(/\./g, '\\.') + ')$')).test(fileName);
      }
 
       if(!hasExtension('ambil', ['.xlsx'])){
           alert("Hanya file xlsx (Excel Workbooks) yang diijinkan.");
           return false;
       }
    }
	
	
//const convertTime12to24 = (time12h) => {
//const [time, modifier] = time12h.split(' ');
//  let [hours, minutes] = time.split(':');
//  if (hours === '12') {hours = '00';}
//  if (modifier === 'PM') {hours = parseInt(hours, 10) + 12;}
//  return `${hours}:${minutes}`;
//}

//console.log(convertTime12to24('01:02 PM'));
//console.log(convertTime12to24('05:06 PM'));
//console.log(convertTime12to24('12:00 PM'));
//console.log(convertTime12to24('12:00 AM'));

//function getTwentyFourHourTime(amPmString) { 
//        var d = new Date("1/1/2013 " + amPmString); 
//        return d.getHours() + ':' + d.getMinutes(); }
//getTwentyFourHourTime("8:45 PM"); // "20:45"
//getTwentyFourHourTime("8:45 AM"); // "8:45"
</script>  
	<?php
	if (isset($_POST['upload'])) {
		date_default_timezone_set('Asia/Jakarta');
		require('../Excel/spreadsheet-reader-master/php-excel-reader/excel_reader2.php');
		require('../Excel/spreadsheet-reader-master/SpreadsheetReader.php');

		$target_dir = "../temp/".basename($_FILES['ambil']['name']);
		move_uploaded_file($_FILES['ambil']['tmp_name'],$target_dir);
		$Reader = new SpreadsheetReader($target_dir);

		$list_upload=array();
		foreach ($Reader as $Key => $r){
		if ($Key < 1 ) continue;	
		$tgl = 	date("Y-m-d", strtotime( substr($r[0],6,4).'-'.substr($r[0],0,2).'-'.substr($r[0],3,2) ));
		$no_io = $r[1];
		$driver = $r[2];
		//$jam_awal = date("H:i", strtotime($tgl.' '.$r[3]));
		//$jam_ahir = date("H:i", strtotime($tgl.' '.$r[4]));
		$jam_awal = $r[3];
		$jam_ahir = $r[4];
		$dari = $r[6];
		$tujuan = $r[8];
		$hm_awal = $r[7];
		$hm_ahir = $r[9];
		$total_hm = $hm_ahir-$hm_awal;
		$keperluan = $r[11];
		$output = $r[12];
		$sat = $r[13];
		$blok = $r[14];
		$estate = $r[15];
		$divisi = $r[16];

		$time1 = $jam_awal;
		$j1 = explode(':', $time1);
		if(strpos( $time1, 'AM') === false && $j1[0] !== '12'){ $j1[0] = $j1[0] ;} //+12
		elseif(strpos( $time1, 'PM') === false && $j1[0] == '12'){$j1[0] = '00';}
		$jam1 = preg_replace("/[^0-9 :]/", '', implode(':', $j1));
		
		$time2 = $jam_ahir;
		$j2 = explode(':', $time2);
		if (strpos( $time2, 'AM') === false && $j2[0] !== '12') {$j2[0] = $j2[0] ;} //+12
		else if (strpos( $time2, 'PM') === false && $j2[0] == '12') {$j2[0] = '00';}
		$jam2 = preg_replace('/[^0-9 :]/', '', implode(':', $j2));

		$diff  = strtotime($jam2) - strtotime($jam1);
		$jam   = floor($diff / (60 * 60));
		$menit = $diff - ( $jam * (60 * 60) );
		$detik = $diff % 60;
		$total_jam = $jam.'.'.floor( $menit / 60 );		
		
		array_push($list_upload, array('tgl'=>date("d-m-Y", strtotime($tgl)), 'no_io'=>$no_io, 'driver'=>$driver, 'jam_awal'=>$jam_awal, 'jam_ahir'=>$jam_ahir, 'total_jam'=>$total_jam,
		'dari'=>$dari, 'hm_awal'=>$hm_awal, 'hm_ahir'=>$hm_ahir, 'total_hm'=>$total_hm, 'keperluan'=>$keperluan, 'output'=>$output, 'sat'=>$sat, 'blok'=>$blok, 'estate'=>$estate,
		'divisi'=>$divisi ));
		//if($no_io>''){
		$cek=mysqli_query($conn_carlog, "select * from db_carlog where tgl='$tgl' and no_io='$no_io' and jam_awal='$jam_awal' ");
		if(mysqli_num_rows($cek) > 0){					
		mysqli_query($conn_carlog, "update db_carlog set driver='$driver', jam_ahir='$jam_ahir', total_jam='$total_jam', dari='$dari', tujuan='$tujuan', 
							hm_awal='$hm_awal', hm_ahir='$hm_ahir', total_hm='$total_hm', keperluan='$keperluan', output='$output', sat='$sat', 
							blok='$blok', estate='$estate', divisi='$divisi' where tgl='$tgl' and no_io='$no_io' and jam_awal='$jam_awal'  ");
		}else{
	mysqli_query($conn_carlog, "INSERT INTO db_carlog(tgl, no_io, driver, jam_awal, jam_ahir, total_jam, dari, tujuan, hm_awal, hm_ahir, total_hm, keperluan, output, sat, blok, estate, divisi) 
						VALUES ('$tgl', '$no_io', '$driver', '$jam_awal', '$jam_ahir', '$total_jam', '$dari', '$tujuan', '$hm_awal', '$hm_ahir', '$total_hm', '$keperluan', 
						'$output', '$sat', '$blok', '$estate', '$divisi' )");						
		}
		}

		//}


echo '	
<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        
<table id="example2" class="table-hover table-bordered" width="100%">  
<tr class="text-white bg-primary" style="border: 1px solid black">                            
<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Tanggal</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Unit</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Driver</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Jam Awal</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Jam Ahir</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Total jam</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Dari</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Tujuan</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">HM Awal</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">HM Ahir</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Total HM</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Keperluan</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Output</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Sat</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Blok</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Estate</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Div</th>
		</tr>';	
		foreach ($list_upload as $key=>$f){ 	
			echo '<tr>
			<td style="vertical-align:middle;text-align:center;">'.$f['tgl'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['no_io'].'</td>
			<td style="vertical-align:middle;text-align:left;">'.$f['driver'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['jam_awal'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['jam_ahir'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['total_jam'].'</td>
			<td style="vertical-align:middle;text-align:left;">'.$f['dari'].'</td>
			<td style="vertical-align:middle;text-align:left;">'.$f['tujuan'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['hm_awal'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['hm_ahir'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['total_hm'].'</td>
			<td style="vertical-align:middle;text-align:left;">'.$f['keperluan'].'</td>
			<td style="vertical-align:middle;text-align:right;">'.$f['output'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['sat'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['blok'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['estate'].'</td>
			<td style="vertical-align:middle;text-align:center;">'.$f['divisi'].'</td>
			</tr>';
		}
		echo '</table>
		      </div>
			  </div></div></div></div></section>';			

	}
	?>

	
<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../XJQuery/jquery-1.9.1.js"></script>
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>
<style type="text/css">div.ui-datepicker{font-size:16px; text-align:center; }</style> 
<script type="text/javascript">
$(document).ready(function(){
	$("#tgl").datepicker({buttonImageOnly: true, changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy"});
    $( "#tgl" ).datepicker({ 
        onClose: function() {
            var date2 = $('#tgl').datepicker('getDate');
            date2.setDate(date2.getDate()-1)
        } }); });		
</script>
<script>
$(document).ready(function () {
    var table = $('#example2').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 2 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );

    var table = $('#example3').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 2 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );

//$('#example tr').eq(i).children().eq(4).html(); 
			
    });
</script>

<script type="text/javascript">
const excel_file = document.getElementById('ambil');
//var hasil = document.getElementById('example2');
excel_file.addEventListener('change', (event) => {
	
    if(!['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'].includes(event.target.files[0].type)){
        document.getElementById('excel_data').innerHTML = '<div class="alert alert-danger">Only .xlsx or .xls file format are allowed</div>';
        excel_file.value = '';
        return false;
    }

//$('#hasil2').hide();

    var reader = new FileReader();
    reader.readAsArrayBuffer(event.target.files[0]);
    reader.onload = function(event){
        var data = new Uint8Array(reader.result);
        var work_book = XLSX.read(data, {type:'array'});
        var sheet_name = work_book.SheetNames;
        var sheet_data = XLSX.utils.sheet_to_json(work_book.Sheets[sheet_name[0]], {header:1});
        if(sheet_data.length > 0) {
            var table_output = '<table id="example3" class="table-hover table-bordered" width="100%">';
            for(var row = 0; row < sheet_data.length; row++){ //sheet_data.length;
                table_output += '<tr >';
                for(var cell = 0; cell < 16; cell++){ //sheet_data[row].length;
                    if(row == 0){
                        table_output += '<th>'+sheet_data[row][cell]+'</th>'; //sheet_data[row][cell]
                    } else {
                        table_output += '<td>'+sheet_data[row][cell]+'</td>';
                    }
                }
                table_output += '</tr>';
            }
            table_output += '</table>';
            document.getElementById('excel_data').innerHTML = table_output;
        }
        //excel_file.value = '';
    }
});

</script>