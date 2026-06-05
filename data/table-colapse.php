<?php include 'index.php';  include 'fungsi.php'; ?>
<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css"/>
<script type="text/javascript" src="DataTables/datatables.min.js"></script>  

<main id="main" class="main">
<div class="pagetitle">
<h1>Collapse</h1></div>

<section class="section"><div class="row">
<div class="col-lg-12">
<div class="card"><div class="card-body">
<div class="table-responsive">   
<table class="detail table-hover table-bordered" width="100%">
    <col style="width: 40px;">
    <col style="width: 80px;">
    <col style="width: 150px;">
    <col style="width: 40px;">
    <thead>
        <tr><th colspan="4">
        <div class="row"><div class="col-lg-12">
        <div class="col-md-2"><div class="input-group">
        <button class="show form-control">Show All</button>
        </div></div>
        <div class="col-md-2"><div class="input-group">
        <button class="hide form-control">Hide All</button>
        </div></div>
        </div></div></th></tr>
        <tr>
            <th>ID</th>
            <th colspan="2">Name</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <tr class="parent" style="background:#9FF">
            <td>123</td>
            <td colspan="2">Bill Gates</td>
            <td>100</td>
        </tr>
        
        <tr class="test" >
            <td>&nbsp;</td>
            <td colspan="2">This is a clickable second level</td>
            <td>15</td>
        </tr>
        <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td colspan="2">This is a third level</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
           <td colspan="2">This is a clickable second level</td>
            <td>45</td>
        </tr>
        <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td colspan="2">This is a third level</td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>2007-03-04</td>
            <td>More Stuff</td>
            <td>40</td>
        </tr>
        
        <tr class="parent" style="background:#9FF">
            <td>456</td>
            <td colspan="2">Bill Brasky</td>
            <td>50</td>
        </tr>
        <tr class="child">
            <td>&nbsp;</td>
            <td colspan="2">This is a clickable second level</td>
            
            <td>10</td>
        </tr>
        <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td colspan="2">This is a third level</td>
        </tr>
        <tr class="child">
            <td>&nbsp;</td>
            <td>2007-03-04</td>
            <td>More Stuff</td>
            <td>20</td>
        </tr>
        
        <tr class="parent" style="background:#9FF">
            <td>789</td>
            <td colspan="2">Phil Upspace</td>
            <td>75</td>
        </tr>
        <tr class="child">
            <td>&nbsp;</td>
            <td>2007-01-02</td>
            <td>A short description</td>
            <td>33</td>
        </tr>
        <tr class="child">
            <td>&nbsp;</td>
            <td>2007-02-03</td>
            <td>Another description</td>
            <td>22</td>
        </tr>
        <tr class="child">
            <td>&nbsp;</td>
            <td>2007-03-04</td>
            <td>More Stuff</td>
            <td>20</td>
        </tr>
    </tbody>
</table>

</div></div></div></div></section>

<style>
.parent{cursor:pointer}
</style>
<script>
$(document).ready(function() {

    var table = $('#detail').DataTable( {
         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "iDisplayLength": 50,
		//responsive: true,
		//paging: false,	   		
		bSort: false,
		fixedColumns: true,
		fixedColumns: {left: 1 },		
        fixedHeader: {
            header: true,
            footer: true
        }
    } );	
//=========================================		
      $('table.detail').each(function() {
        var $table = $(this);
        $table.find('.parent').click(function() {
            $(this).nextUntil('.parent').toggle(); // must use jQuery 1.4 for nextUntil() method
            
    });
         
        var $childRows = $table.find('tbody tr').not('.parent').hide();
        $table.find('button.hide').click(function() {
            $childRows.hide();
        });
        $table.find('button.show').click(function() {
            $childRows.show();
        });
          
    });
});
</script>