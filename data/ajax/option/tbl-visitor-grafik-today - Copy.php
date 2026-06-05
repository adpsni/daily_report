<?php include '../../conn.php';
$mulai = date('Y-m-01', strtotime($_GET['mulai']));
$sampai = date('Y-m-d', strtotime($_GET['mulai']));

$time_sekarang = time();
$day1 = date("Y-m-d", strtotime('+0 days', $mulai));
$day2 = date('Y-m-d', strtotime('-10 days', $mulai));
$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai.'+1 day'));

$query = mysqli_query(  $conn, "SELECT * FROM db_user_login_monitoring 
                        WHERE left(date_login,10) between '$mulai' and '$sampai' group by left(date_login,10), fullname, level_user 
                        order by left(date_login,10), level_user "); 

?>
<script>
var options = { 
    series: [
        {name: 'User', type: 'line', data: [
            <?php
            foreach($period as $date){ 
                $tgl1=$date->format("Y-m-d");
                $cn1 = 0;
                foreach($query as $key1 => $row1){
                    if(substr($row1['date_login'],0,10) == $tgl1){
                        $cn1++;
                    }
                }
                //if($cn1 == 0){$cn1 = '';}else{$cn1 = $cn1;}
                echo $cn1.',';
            }  ?>
            ]
        },{name: 'Level', type: 'line', data: [
            <?php
            foreach($period as $date){ 
                $tgl2=$date->format("Y-m-d");
                $cn2 = 0;
                foreach($query as $key2 => $row2){
                    if(substr($row2['date_login'],0,10) == $tgl2 && $row2['level_user'] == 'Level'){
                        $cn2++;
                    }
                }
                echo $cn2.',';
            }  ?>
            ]
        }
        ,{name: 'Non Level', type: 'line', data: [
            <?php 	
            foreach($period as $date){ 
                $tgl3=$date->format("Y-m-d");
                $cn3 = 0;
                foreach($query as $key3 => $row3){
                    if(substr($row3['date_login'],0,10) == $tgl3 && $row3['level_user'] == 'Non_Level'){
                        $cn3++;
                    }
                }
                echo $cn3.',';
            }  ?>		  
            ] 
        }
    ],
    chart: { 
        height: 300, 
        type: 'line', 
        stacked: false 
    },
	toolbar: {show: false},
	colors: ['#FF0000', '#00E396', '#9600e3'],
	grid: {
        yaxis: { 
            lines: { show: false, } 
        }, 
        xaxis: { 
            lines: { show: false, } 
        } 
    },
    stroke: { 
        width: [1, 2],
        curve: 'smooth' 
    },
	legend: {
        position: 'top', 
        horizontalAlign: 'left' 
    },
    plotOptions: { 
        bar: { 
            dataLabels: { orientation: 'vertical', position: 'top' } 
        } 
    },
	dataLabels: { 
        position: 'top', 
        enabled: true, 
        enabledOnSeries: [0, 1, 2], 
        background: {enabled: true}, 
        style: { 
            fontSize: '10pt', 
            colors: ['#FF0000', '#00E396', '#9600e3'] 
        },
        horizontal: true, 
        dropShadow: { enabled: true } 
    },
	fill: {opacity: 1},	
    labels: [<?php 	foreach($period as $date){ $lbl = $date->format("d"); echo $lbl.','; } ?> ],
	markers: {fillColors: ['#800000', '#775DD0', '#f5f5dc'] },
    markers: { size: 0},
	xaxis: {
        type: 'date', 
        lines: { show: false}, 
        labels: { show: true } 
    }, 
    yaxis: {
        min: (min) => {
            console.log(`Min value: ${min}`);
            return min;
        },
        max: (max) => {
            console.log(`Max value: ${max}`);
            return max;
        },
        title: { text: 'Grafik Pengujung' }
    },
    tooltip: {
      shared: true,
        intersect: false, y: {
            formatter: function (y) {
                if (typeof y !== "undefined") {
                    return y + " User"; 
                }
                return y; 
            } 
        } 
    }  
};

    var chart = new ApexCharts(document.querySelector("#grafik_user"), options);
    chart.render();	
</script>	