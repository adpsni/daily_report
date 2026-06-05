<?php include 'index.php';
echo '	<script type="text/javascript">
		var currURL = window.location.href;
		var url = (currURL.split(window.location.host)[1]).split("?")[0];
		window.history.pushState({}, document.title, url);
    </script>  ';
$time_sekarang = time();	     
$prd = array('JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER');
$data = array();
$lst=mysqli_query($conn, "select * from db_menu_detail where id='4' and scdl_bln='1' ");
while($r = mysqli_fetch_array($lst)) { 
    array_push($data, array('id'=>$r['id_detail'], 'dt'=>$r['sub_menu'] )) ; 
}                

?>
<link rel="stylesheet" href="../include/select2/css/select2.min.css">
<link rel="stylesheet" href="../include/select2-bootstrap4-theme/select2-bootstrap4.min.css"> 
<script src="../include/select2/js/select2.full.min.js"></script>
<main id="main" class="main">
<div class="pagetitle">Scheduler Bulanan Harvesting
</div>

<div class="row">
    <div class="col-lg-12">
        <form class="row g-2" id="form-data" enctype="multipart/form-data" method="get">
            <div class="col-md-3">
                <div class="input-group-prepend">
                    <span class="input-group-text">Bulan</span>
                        <select name="bulan" id="bulan" class="form-control select2bs4" style="width:100%">
                        <?php for($n=0;$n<=11;$n++){ ?>
                        <option value="<?php echo $n ?>"><?php echo $prd[$n] ?></option>
                        <?php } ?>
                        </select>
                    <select name="tahun" id="tahun" class="form-control select2bs4" style="width:40%">
                        <?php $x = 2023;
                        for($n=$x;$n<=$x+3;$n++){ ?>
                        <option value="<?php echo $n ?>"><?php echo $n ?></option>
                        <?php } ?>
                        </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="input-group-prepend">
                    <span class="input-group-text">Item</span>
                    <input name="id_detail" id="id_detail" class="form-control" style="width:30%" readonly>
                    <select name="detail" id="detail" class="form-control select2bs4" style="width:100%">
                        <?php
                        foreach($data as $key=>$v){ ?>
                        <option value="<?php echo $v['dt'] ?>"><?php echo $v['dt'] ?></option>
                        <?php } ?>
                        </select>
                </div>
            </div>
            <div class="col-2">
                <button type="button" id="kalkulasi" class="btn btn-primary">Kalkulasi</button>
                <button class="btn btn-warning" type="button" id="imgku" style="display:none" disabled>
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Proses
                </button>
            </div>
        </form>
    </div>
</div>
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

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">        

</div>
</div></div></div></div></section>

<script>
$(function () {
    $('.select2').select2()
    $('.select2bs4').select2({ theme: 'bootstrap4'})
});   
$(document).ready(function () {	
    $("#detail").change(function(){
        $("#kalkulasi").hide();
        $("#imgku").fadeIn();
        $.ajax( {
                url : 'list/cari-id-detail.php',
                type: "get",
                data : 'detail='+ $('#detail').val(),
                success: function(data) {
                    $("#id_detail").val(data);
                    $("#imgku").fadeOut();
                    $("#kalkulasi").show();
                }
        });        
    });
    $("#kalkulasi").on('click', function () {
        $("#kalkulasi").hide();
        $("#imgku").fadeIn();
        //window.Location = 'scheduler-data-bulanan-harvesting.php?id_detail=LSPN&bulan='+ $('#bulan').val() + '&tahun=' + $('#tahun').val() ;
        $.ajax( {
                url : 'scheduler-data-bulanan-harvesting.php',
                type: "get",
                data : 'id_detail=LSPN&bulan='+ $('#bulan').val() + '&tahun='+ $('#tahun').val() + '&detail=LUAS DIPANEN',
                success: function(data) {
                    $("#imgku").fadeOut();
                    $("#kalkulasi").show();
                }
        });
    });
});
</script> 