<link rel="stylesheet" href="../include/select2/css/select2.min.css">
<link rel="stylesheet" href="../include/select2-bootstrap4-theme/select2-bootstrap4.min.css">
<script src="../include/select2/js/select2.full.min.js"></script>

<link href="../JQuery/smoothness/jquery-ui-1.10.3.custom.css" rel="stylesheet">
<script src="../JQuery/jquery-ui-1.10.3.custom.js"></script>

<link rel="stylesheet" type="text/css" href="DataTables/datatables.min.css" />
<script type="text/javascript" src="DataTables/datatables.min.js"></script>

<style type="text/css">
    div.ui-datepicker {
        font-size: 16px;
        text-align: center;
    }
</style>

<style>
    .table-responsive>.fixed-column {
        position: absolute;
        display: inline-block;
        width: auto;
        border-right: 1px solid #ddd;
        background: #FFF;
    }

    @media(min-width:768px) {
        .table-responsive>.fixed-column {
            display: none;
        }
    }
</style>

<script>
    $(function() {
        $('.select2').select2()
        $('.select2bs4').select2({
            theme: 'bootstrap4'
        })
    });
</script>


<script type="text/javascript">
    $(document).ready(function() {
			var tanggalSekarang = new Date();
		var tahunSekarang = tanggalSekarang.getFullYear();
        $("#pi").datepicker({
            dateFormat: "dd-mm-yy",
            changeMonth: true,
            changeYear: true,
            beforeShowDay: function(date) {
                if (date.getFullYear() <= tahunSekarang) {
                    return [true, ''];
                } else {
                    return [false, '', 'Unavailable'];
                }
            },
            onClose: function() {
                var date2 = $('#pi').datepicker('getDate');
                date2.setDate(date2.getDate() - 1)
                $("#pl").datepicker("setDate", date2);
            }
        });
        $("#pl").datepicker({
            dateFormat: "dd-mm-yy",
            changeMonth: true,
            changeYear: true,
            beforeShowDay: function(date) {
                if (date.getFullYear() <= tahunSekarang) {
                    return [true, ''];
                } else {
                    return [false, '', 'Unavailable'];
                }
            },
        });
        $( "#mulai, #sampai" ).datepicker({ changeMonth: true, changeYear: true, dateFormat: "dd-mm-yy", 
        closeText: 'Clear',
        showButtonPanel: true,
        onClose: function() {        
            var event = arguments.callee.caller.caller.arguments[0];                
            if ($(event.delegateTarget).hasClass('ui-datepicker-close')) {
                $(this).val('');				
            }
        } 
    }); 
    });
</script>