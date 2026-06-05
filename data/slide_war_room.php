<?php  include 'conn.php';
//if(isset($_COOKIE['pengguna'])){ $fuser = $_COOKIE['pengguna'];}else{$fuser='';}
//$qr = mysqli_query($conn,"select * From db_user where fullname='$fuser' ");
//while ($bf = mysqli_fetch_array($qr)){ $zoom = $bf['zoom']; }

if(isset($_GET['c'])==1){ 
$nf = str_replace("/daily_report/data/","",$_SERVER['PHP_SELF']);
$nf2 = str_replace(".php","",$nf);
$sld = mysqli_query($conn, "SELECT max(slide) as mx, slide, head FROM db_menu where file_link='$nf2' ");
while ($sl = mysqli_fetch_array($sld)){ $sk = $sl['slide']; $mx = $sl['mx']; $head = $sl['head']; }
if($sk==1){$bs=$mx;}else{$bs = $sk-1;} $cs = $sk+1;
$bck = mysqli_query($conn, "SELECT file_link as bck FROM db_menu where slide='$bs' ");
while ($sl = mysqli_fetch_array($bck)){ $back_menu = $sl['bck']; }
$nxt = mysqli_query($conn, "SELECT file_link as nxt FROM db_menu where slide='$cs' ");
while ($sl = mysqli_fetch_array($nxt)){ $next_menu = $sl['nxt']; }
if($sk==1){$back = 'javascript:close_window();'; $next = $next_menu.'.php'; $tbl = 'exampleX';}else{$back = $back_menu.'.php'; $next = $next_menu.'.php'; $tbl = 'example';}
}//end if
?>

<?php if(isset($_GET['c'])==1){  ?>
    <!doctype html>
    <html class="no-js" lang="zxx">
    
    <title>Slide Show</title>
    <meta content="" name="description">
    <meta content="" name="keywords">
    <link rel="shortcut icon" href="../img/bga2.png" />  
    <link href="../img/bga2.png" rel="apple-touch-icon">
    
    <head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
	<?php if($mode=='Dekstop'){
    echo '<meta http-equiv="refresh" content="20;URL='.$next.'?pu='.$pu.'&pi='.$pi.'&pl='.$pl.'&c=1" />';
	echo '<br><br>';
	echo '<link rel="shortcut icon" type="image/x-icon" href="../../img/bga2.png">';
	echo '<a class="left carousel-control" href="'.$back.'?pu='.$pu.'&pi='.$pi.'&pl='.$pl.'&c=1"" role="button" data-slide="prev">
    <span class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
    <span class="back">Back</span>
    </a>	
	<a class="right carousel-control" href="'.$next.'?pu='.$pu.'&pi='.$pi.'&pl='.$pl.'&c=1" role="button" data-slide="next">
    <span class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
    <span class="next">Next</span>
    </a>';	} ?>  
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,700,900" rel="stylesheet">
    <link rel="stylesheet" href="../style_perf/css/bootstrap.min.css">
    <link rel="stylesheet" href="../style_perf/css/font-awesome.min.css">
    <link rel="stylesheet" href="../style_perf/css/owl.carousel.css">
<?php } ?>
    
<?php 
//if(isset($_GET['c'])==1){ 
//$header = ' <h1 style="font-family:Bernard MT Condensed; text-align:center">
//<button class="btn btn-info" onclick="plus()"><i class="bi bi-zoom-in"></i> +</button>
// '.$head.'
//<button class="btn btn-info" onclick="minus()"><i class="bi bi-zoom-out"></i> --</button> </h1>';
//}else{
//$header = '<h1>'.$head.'</h1>';
//}

if(isset($_GET['c'])==1){ echo '<body style="zoom:'.$zoom.'">'; } ?>
<center>
<button type="button" id="stop" class="btn btn-info">Stop</button>
<span style="margin-left:10px"></span>
<button type="button" id="lnjt" class="btn btn-info">Next</button>
</center>
<?php if(isset($_GET['c'])==1){  include 'footer.php'; ?>
<!-- ======================================================== -->
    <script type="text/javascript" src="canvasjs.min.js"></script>
    
    <script src="../xstyle_perf/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="../style_perf/js/bootstrap.min.js"></script> 
    <script src="../style_perf/js/jquery-price-slider.js"></script>
    <script src="../style_perf/js/owl.carousel.min.js"></script>

<style> a {    
text-decoration: none;    display: inline-block;    
padding: 20px;    font-size: 35px;    width: 40px;    text-align: center; } 
.back:hover {    background-color: #ddd;    color: black; } 
.next:hover {    background-color: rgb(121, 37, 133);    color: white; } 
.back {    border-radius: 50%;    background-color: #acacac;    color: black; } 
.next {    border-radius: 50%;    background-color: rgb(68, 30, 112);    color: white; } </style>
</body>

<script src="../media/js/jquery-zoom.js"></script>

<script>
$("#stop").click(function(){
	$(this).text('Next');
	var delay = 3000000; 
	var url = '<?php echo $next ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&c=1';
	setTimeout(function(){ window.location = url; }, delay);
})

$('#lnt').click(function() {
    window.location.href = '<?php echo $next ?>?pu=<?php echo $pu ?>&pi=<?php echo $pi ?>&pl=<?php echo $pl ?>&c=1';
    return false;
});	
</script>

        <script>
        var currFFZoom = 1;
        var currIEZoom = <?php echo str_replace("%","",$zoom) ?>;

        function plus(){
            //alert('sad');
                var step = 0.01;
                currFFZoom += step;
                $('body').css('MozTransform','scale(' + currFFZoom + ')');
				//document.window.style.zoom = currIEZoom + '%';
                var stepie = 5;
                currIEZoom += stepie;
                $('body').css('zoom', ' ' + currIEZoom + '%');
				//document.window.style.zoom = currIEZoom + '%';
        
				$.ajax({ method: 'POST', url: 'zoom',
				data: {u : currIEZoom + '%'}, success: function(data){ 
				//alert(currIEZoom); 
				} });
				
		       //var url = "zoom?u=" + currIEZoom + '%';
               //window.location.href = url;				
        
        };

        function minus(){
            //alert('sad');
                var step = 0.01;
                currFFZoom -= step;
                $('body').css('MozTransform','scale(' + currFFZoom + ')');
				//document.window.style.zoom = currFFZoom + '%';
                var stepie = 5;
                currIEZoom -= stepie;
                $('body').css('zoom', ' ' + currIEZoom + '%');
				//document.window.style.zoom = currIEZoom + '%';

				$.ajax({ method: 'POST', url: 'zoom',
				data: {u : currIEZoom + '%'}, success: function(data){ 
				//alert(currIEZoom);
				} });
				
		       //var url = "zoom?u=" + currIEZoom + '%';
               //window.location.href = url;			
        };	
    </script>
<?php } ?>    