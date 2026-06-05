
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

      <li class="nav-item">
        <a class="nav-link " href="home">
          <i class="bi bi-grid"></i>
          <span>Dashboard</span>
        </a>
      </li><!-- End Dashboard Nav -->

<!-- SUB MASTER -->  
<li class="nav-item">
<a class="nav-link collapsed" data-bs-target="#nav-master" data-bs-toggle="collapse" href="#">
<i class="ri-shopping-cart-2-line"></i><span>Master</span><i class="bi bi-chevron-down ms-auto"></i></a>
<ul id="nav-master" class="nav-content collapse" data-bs-parent="#sidebar-nav">		
<li><a href="kontrak"><i class="bi bi-circle"></i><span style="color:blue">Kontrak</span></a></li>
<li><a href="sipb"><i class="bi bi-circle"></i><span style="color:blue">SIPB</span></a></li>																  		  
</ul></li>
<!-- SUB LAPORAN -->              
<li class="nav-item">
<a class="nav-link collapsed" data-bs-target="#nav-transaksi" data-bs-toggle="collapse" href="#">
<i class="ri-draft-line"></i><span>Transaksi</span><i class="bi bi-chevron-down ms-auto"></i></a>
<ul id="nav-transaksi" class="nav-content collapse" data-bs-parent="#sidebar-nav">	
<li><a href="create-kontrak"><i class="bi bi-circle"></i><span style="color:blue">Tambah Kontrak</span></a></li>
<li><a href="create-sipb"><i class="bi bi-circle"></i><span style="color:blue">Tambah SIPB</span></a></li>
<li><a href="transaksi"><i class="bi bi-circle"></i><span style="color:blue">Penjualan per SIPB</span></a></li>											  		  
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