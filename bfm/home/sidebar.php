<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link " href="dashboard">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->
<!-- SUB MASTER -->              
<li class="nav-item">
<a class="nav-link collapsed" data-bs-target="#nav-transaksi" data-bs-toggle="collapse" href="#">
<i class="ri-draft-line"></i><span>Menu</span><i class="bi bi-chevron-down ms-auto"></i></a>
<ul id="nav-transaksi" class="nav-content collapse" data-bs-parent="#sidebar-nav">
  <?php if($view_by=='Dekstop'){ ?>		
    <?php 
      if($role2=='Super'){ // ?>
      <!-- <li><a href="ambil-hm-km"><i class="bi bi-circle"></i><span style="color:dodgerblue">Ambil HM/KM</span></a></li>
      <li><a href="proses-hm-km-kendaraan.php?bulan=4&tahun=2023"><i class="bi bi-circle"></i><span style="color:dodgerblue">Proses HM/KM Driver</span></a></li>
      <li><a href="proses-hm-km-alat-berat.php?bulan=4&tahun=2023"><i class="bi bi-circle"></i><span style="color:dodgerblue">Proses HM/KM Alat Berat</span></a></li>
      <li><a href="proses-hm-km-mesin.php?bulan=4&tahun=2023"><i class="bi bi-circle"></i><span style="color:dodgerblue">Proses HM/KM Mesin</span></a></li> -->
      <!-- <li><a href="k-request-edit"><i class="bi bi-circle"></i><span>Edit Error</span></a></li> -->
      <!-- <li><a href="update-data-fuel-aktual"><i class="bi bi-circle"></i><span>Tes Update Fuel Aktual</span></a></li> -->
      <!-- <li><a href="ambil_request_fuel_manual"><i class="bi bi-circle"></i><span style="color:dodgerblue">Get Request Manual</span></a></li> -->
      <!-- <li><a href="k-users-io"><i class="bi bi-circle"></i><span style="color:dodgerblue">Users IO</span></a></li> -->
      <li><a href="k-users"><i class="bi bi-circle"></i><span style="color:dodgerblue">Users Fuel</span></a></li>
      <!-- <li><a href="k-koreksi"><i class="bi bi-circle"></i><span>Koreksi Pengeluaran Fuel</span></a></li> -->
      <li><a href="k-fuel2"><i class="bi bi-circle"></i><span>Request Fuel Manual</span></a></li>
      <!-- <li><a href="k-request2"><i class="bi bi-circle"></i><span>Bon Permintaan BBM 2</span></a></li> -->
      <!-- <li><a href="k-list_hp"><i class="bi bi-circle" style="color:blue"></i><span>Laporan HP</span></a></li>	 -->
      <?php }
      if($role=='TRAKSI' ){ ?>
        <!-- <li><a href="k-users-io"><i class="bi bi-circle"></i><span style="color:dodgerblue">Users IO</span></a></li> -->
        <?php } ?>              
        <li><a href="m-ttd"><i class="bi bi-circle"></i><span>Master TTD Unit</span></a></li>
        <!-- <li><a href="k-fuel2"><i class="bi bi-circle"></i><span>Request Fuel Manual</span></a></li> -->
        <li><a href="k-request"><i class="bi bi-circle"></i><span>Bon Permintaaan BBM</span></a></li>
        <li><a href="k-print"><i class="bi bi-circle"></i><span>Print BON BBM</span></a></li>
        <!-- <li><a href="k-request2"><i class="bi bi-circle"></i><span>Bon Permintaan BBM 2</span></a></li> -->

  <?php } 
  if($view_by=='Mobile'){
      if($role2=='Kasie'){ ?>		  
      <li><a href="k-request"><i class="bi bi-circle"></i><span>Bon Permintaaan BBM</span></a></li>
      <!-- <li><a href="k-request2"><i class="bi bi-circle"></i><span>Bon Permintaan BBM 2</span></a></li> -->
      <li><a href="k-print"><i class="bi bi-circle"></i><span>Print BON BBM</span></a></li>
      <?php }
      if($role2=='Super'){ ?>
      <li><a href="k-users-io"><i class="bi bi-circle"></i><span>Users IO</span></a></li>
      <li><a href="k-users"><i class="bi bi-circle"></i><span>Users Fuel</span></a></li>
      <li><a href="k-fuel2"><i class="bi bi-circle"></i><span>Request Fuel Web</span></a></li>
      <!-- <li><a href="k-request2"><i class="bi bi-circle"></i><span>Bon Permintaan BBM 2</span></a></li> -->
      <li><a href="k-koreksi"><i class="bi bi-circle"></i><span>Koreksi Pengeluaran Fuel</span></a></li>      	
      <?php } 
      if($role=='TRAKSI' && $username=='ardheno.thirafi' ){ ?>
      <!-- <li><a href="k-users-io"><i class="bi bi-circle"></i><span>Users IO</span></a></li> -->
      <?php } ?>      
  <li><a href="k-scan2"><i class="bi bi-circle"></i><span>Scan Pengeluaran BBM</span></a></li>
  <?php } ?>	

</ul></li>     

<!-- SUB LAPORAN -->              
<li class="nav-item">
<a class="nav-link collapsed" data-bs-target="#nav-laporan" data-bs-toggle="collapse" href="#">
<i class="ri-draft-line"></i><span>Laporan</span><i class="bi bi-chevron-down ms-auto"></i></a>
<ul id="nav-laporan" class="nav-content collapse" data-bs-parent="#sidebar-nav">
<?php if($view_by=='Dekstop'){ ?>		
<li><a href="k-list"><i class="bi bi-circle"></i><span>Laporan 1</span></a></li>
<li><a href="lap-kelompok"><i class="bi bi-circle"></i><span>Laporan Per Kelompok Unit</span></a></li>
<li><a href="lap-tgl-transaksi"><i class="bi bi-circle"></i><span>Laporan Tanggal Transaksi</span></a></li>	
<li><a href="lap-tgl-gi"><i class="bi bi-circle"></i><span>Laporan BBM & GI</span></a></li>	
<?php } if($view_by=='Mobile'){ ?>
  <li><a href="k-list"><i class="bi bi-circle"></i><span>Laporan 1</span></a></li>	
<?php } ?>									  		  
</ul></li>  

<!-- SUB 1 REPORT -->              
      <li class="nav-heading">Setting</li>
      <li class="nav-item">
        <a class="nav-link collapsed" href="logout">
        <i class="bx bx-power-off"></i><span>Sign Out</span>
        </a>
      </li>

</ul>
</aside>