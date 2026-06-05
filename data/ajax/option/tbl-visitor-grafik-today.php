<?php include '../../conn.php';
$sampai = date('Y-m-d', strtotime($_GET['enddate']));
$mulai = date('Y-m-01', strtotime($_GET['enddate']));

$time_sekarang = time();
$day1 = date("Y-m-d", strtotime('+0 days', $mulai));
$day2 = date('Y-m-d', strtotime('-10 days', $mulai));
$period = new DatePeriod(new DateTime($mulai), new DateInterval('P1D'), new DateTime($sampai . '+1 day'));

$query = mysqli_query($conn, "SELECT * FROM db_user_login_monitoring 
                        WHERE left(date_login,10) between '$mulai' and '$sampai' order by left(date_login,10), level_user ");

?>
<script>
    var options = {
        series: [{
            name: 'Visitor',
            type: 'line',
            data: [
                <?php
                foreach ($period as $date) {
                    $tgl1 = $date->format("Y-m-d");
                    $cn1 = 0;
                    foreach ($query as $key1 => $row1) {
                        if (substr($row1['date_login'], 0, 10) == $tgl1) {
                            $cn1++;
                        }
                    }
                    echo $cn1 . ',';
                }  ?>
            ]
        }, {
            name: 'Target',
            type: 'line',
            data: [
                <?php
                foreach ($period as $date) {
                    echo '50,';
                }  ?>
            ]
        }],
        chart: {
            height: 300,
            type: 'line',
            stacked: false
        },
        toolbar: {
            show: false
        },
        colors: ['#0341fc', '#fc0303'],
        grid: {
            yaxis: {
                lines: {
                    show: false,
                }
            },
            xaxis: {
                lines: {
                    show: false,
                }
            }
        },
        stroke: {
            width: [3, 3],
            curve: 'smooth'
        },
        legend: {
            position: 'top',
            horizontalAlign: 'left'
        },
        plotOptions: {
            bar: {
                dataLabels: {
                    orientation: 'vertical',
                    position: 'top'
                }
            }
        },
        dataLabels: {
            position: 'top',
            enabled: true,
           enabledOnSeries: [0],
            background: {
                enabled: true
            },
            style: {
                fontSize: '10pt',
                colors: ['#0341fc', '#fc0303'],
            },
            horizontal: true,
            dropShadow: {
                enabled: true
            }
        },
        fill: {
            opacity: 1
        },
        labels: [<?php foreach ($period as $date) {
                        $lbl = $date->format("d");
                        echo $lbl . ',';
                    } ?>],
        markers: {
            fillColors: ['#0341fc', '#fc0303'],
        },
        markers: {
            size: 0
        },
        xaxis: {
            type: 'date',
            lines: {
                show: false
            },
            labels: {
                show: true
            }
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
            title: {
                text: 'Grafik Pengujung'
            }
        },
        tooltip: {
            shared: true,
            intersect: false,
            y: {
                formatter: function(y) {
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