<aside id="sidebar" class="sidebar" style="background-color:forestgreen">
    <ul class="sidebar-nav" id="sidebar-nav">
<!-- SUB LAPORAN -->              
<li class="nav-item">
<a class="nav-link collapsed active" data-bs-target="#nav-laporan" data-bs-toggle="collapse" href="#">
<i class="ri-draft-line"></i><span>Laporan</span><i class="bi bi-chevron-down ms-auto"></i></a>
<ul id="nav-laporan" class="nav-content collapse show" data-bs-parent="#sidebar-nav">

<li><a href="lap_carlog_tgl_io"><i class="bi bi-circle"></i><span style="color:aliceblue">Laporan Mandor</span></a></li>
<li><a href="lap_carlog_harian_driver_pdf"><i class="bi bi-circle"></i><span style="color:aliceblue">Output Angkutan</span></a></li>
<li><a href="lap-premi-perNama-KD"><i class="bi bi-circle"></i><span style="color:aliceblue">Estimasi Premi Kend.</span></a></li>
<?php 
//if($fullname == 'fahrul.fauzi'){ ?>
    <li><a href="lap-premi-perNama-AB"><i class="bi bi-circle"></i><span style="color:aliceblue">Estimasi Premi AB</span></a></li>    
    <li><a href="lap-premi-perNama-SV"><i class="bi bi-circle"></i><span style="color:aliceblue">Estimasi Premi Supervisi</span></a></li>
    <li><a href="lap-premi-perNama-MS"><i class="bi bi-circle"></i><span style="color:aliceblue">Estimasi Premi Mesin</span></a></li>
    <?php 
//} ?>
<li><a href="lap_fuel"><i class="bi bi-circle"></i><span style="color:aliceblue">Fuel</span></a></li>											  		  
</ul></li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="logout">
            <i class="bx bx-power-off" style="color:black"></i><span style="color:black">Sign Out</span>
            </a>
        </li>
		
</ul>
</aside>