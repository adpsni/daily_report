<table id="example2" class="table-hover table-bordered" width="100%">                                                               
<thead class="bg-primary">
<tr class="text-white bg-primary" style="border: 1px solid black">
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center">Tanggal</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Vehicle Name</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Vehicle Type</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Driver Name</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Odometer</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Driving Time (Minutes)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Stop Duration (Minutes)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Idle Duration (Minutes)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Effective Driving Time (Minutes)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Total Distance (Km)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Max Speed (Km/h)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Overspeed Duration (Seconds)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Harsh Accel</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Harsh Breaking</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Harsh Cornering Count</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Total Refuelling</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Total Fuel Consumption</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Fuel Economy (Km/L)</th>
		<th class="text-white bg-primary" style="vertical-align:middle;text-align:center;">Fuel Efficiency (L / 100 Km)</th>
</thead>
<tbody>							
<?php 
include '../conn.php';
include '../fungsi.php';
$no = 0; $list=array();
$kode = $_GET['kode'];
$pu = $_GET['pu'];
//$pilih = $_GET['pilih'];
if($kode=='tgl'){
	$pilih = date("Y-m-d", strtotime($_GET['pilih']));
	$sub = "no_io";
	$whr = " tgl='$pilih' order by tgl,no_io ";
}elseif($kode=='noi'){
	$pilih = $_GET['pilih'];
	$sub = "tgl";
	$whr = "no_io='$pilih' order by tgl,no_io ";
}
$data = mysqli_query($conn, "SELECT * FROM db_fms where $whr "); 
while ($r = mysqli_fetch_array($data)) { 
		array_push($list, array('tgl'=>date("d-m-Y", strtotime($r['tgl'])), 'no_io'=>$r['no_io'], 'type_kend'=>$r['type_kend'], 'driver'=>$r['driver'], 'odometer'=>$r['odometer'], 
		'driving_time'=>$r['driving_time'],'stop_duration'=>$r['stop_duration'], 'idle_duration'=>$r['idle_duration'], 'effective_driving'=>$r['effective_driving'], 
		'total_distance'=>$r['total_distance'],'max_speed'=>$r['max_speed'],'overspeed_duration'=>$r['overspeed_duration'], 'harsh_accel'=>$r['harsh_accel'], 
		'harsh_breaking'=>$r['harsh_breaking'],'harsh_cornering_count'=>$r['harsh_cornering_count'],'total_refuelling'=>$r['total_refuelling'],
		'total_fuel_consumption'=>$r['total_fuel_consumption'],'fuel_economy'=>$r['fuel_economy'],'fuel_efficiency'=>$r['fuel_efficiency'] ));
}
foreach ($list as $key=>$f){ ?>
<tr style="border: 1px solid black">
			<td style="vertical-align:middle;text-align:center; width:100px"><?php echo $f['tgl'] ?></td>
			<td style="vertical-align:middle;text-align:center;"><?php echo $f['no_io'] ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['type_kend'] ?></td>
			<td style="vertical-align:middle;text-align:left;"><?php echo $f['driver'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['odometer'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['driving_time'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['stop_duration'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['idle_duration'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['effective_driving'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['total_distance'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['max_speed'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['overspeed_duration'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['harsh_accel'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['harsh_breaking'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['harsh_cornering_count'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['total_refuelling'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['total_fuel_consumption'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['fuel_economy'] ?></td>
			<td style="vertical-align:middle;text-align:right;"><?php echo $f['fuel_efficiency'] ?></td>
</tr>
<?php } ?>
 </tr>
 </tbody>
</table>
