<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <!-- <li class="nav-item d-none d-sm-inline-block">
        <a href="index3.html" class="nav-link">Home</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li> -->
    </ul>

    
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url() ?>" class="brand-link">
        <img 
            src="<?= base_url('assets/img/logonews.jpg') ?>" 
            alt="ITMNews Logo"
            class="brand-image img-circle elevation-3"
            style="opacity: .9"
        >
        <span class="brand-text font-weight-light">
            <b>ITMNews</b>
        </span>
    </a>


    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img 
            src="<?= base_url('assets/img/useradmin.jpg') ?>" 
            class="brand-image img-circle elevation-3" 
            alt="User Admin"
          >
        </div>
        <div class="info">
          <a href="#" class="d-block">Administrator</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
              <a href="<?= base_url('dashboard') ?>" class="nav-link inactive">
                <i class="nav-icon fas fa-tachometer-alt"></i>
                <p>Dashboard</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?= base_url('artikel') ?>" class="nav-link inactive">
                <i class="nav-icon fas fa-solid fa-newspaper "></i>
                <p>Artikel</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?= base_url('agenda') ?>" class="nav-link inactive">
                <i class="nav-icon fas fa-regular fa-calendar"></i>
                <p>Agenda</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?= base_url('experiences') ?>" class="nav-link inactive">
                <i class="nav-icon fas fa-solid fa-briefcase"></i>
                <p>Dokumentasi</p>
              </a>
            </li>

            <li class="nav-item">
              <a href="<?= base_url('student_works') ?>" class="nav-link inactive">
                <i class="nav-icon fas fa-solid fa-graduation-cap"></i>
                <p>Karya</p>
              </a>
            </li>

        </ul>
      </nav>
    <!-- /.sidebar -->
     <!-- LOGOUT BUTTON (BOTTOM SIDEBAR) -->
    <div class="mt-auto p-3 border-top">
      <a href="#" class="btn btn-danger btn-block"
        data-toggle="modal" data-target="#logoutModal">
        <i class="fas fa-sign-out-alt mr-2"></i> Logout
      </a>
    </div>
  </aside>

  <!-- LOGOUT MODAL -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header text-center bg-danger text-white">
        <h5 class="modal-title"> 
          Konfirmasi Logout
        </h5>
        <!-- <button type="button" class="close text-white" data-dismiss="modal">
          <span>&times;</span>
        </button> -->
      </div>

      <div class="modal-body text-center">
        <p class="mb-0">Apakah Anda yakin ingin keluar?</p>
      </div>

      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">
          Batal
        </button>
        <a href="<?= base_url('home/index') ?>" class="btn btn-danger">
          Ya, Logout
        </a>
      </div>

    </div>
  </div>
</div>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?= $title ?></h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active"><?= $title ?></li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->



    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">