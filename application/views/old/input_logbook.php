<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Start your development with a Dashboard for Bootstrap 4.">
  <meta name="author" content="Creative Tim">
  <title>PAKOGROUP</title>
  <link rel="icon" href="<?php echo base_url();?>assets/img/brand/logo.png" type="image/png">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/nucleo/css/nucleo.css" type="text/css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/vendor/@fortawesome/fontawesome-free/css/all.min.css" type="text/css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/datatables.net-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/datatables.net-select-bs4/css/select.bootstrap4.min.css">
  <!-- Argon CSS -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/argon.css?v=1.2.0" type="text/css">
  <!-- Sweet Alert -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/sweetalert.css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/bootstrap/bootstrap-select.min.css" type="text/css">     
  <style>
    .pad{
      padding: 10px !important;
      text-align: justify;
    }
  </style>
</head>

<body>
  <!-- Sidenav -->
    <nav class="sidenav navbar navbar-vertical  fixed-left  navbar-expand-xs navbar-dark bg-default" id="sidenav-main">
    <div class="scrollbar-inner">
      <!-- Brand -->
      <div class="sidenav-header  d-flex  align-items-center">
<!--         <a class="navbar-brand" href="<?php echo base_url();?>pages/dashboards/dashboard.html">
          <img src="<?php echo base_url();?>assets/img/brand/blue.png" class="navbar-brand-img" alt="...">
        </a> -->
        <div class=" ml-auto ">
          <!-- Sidenav toggler -->
          <div class="sidenav-toggler d-none d-xl-block" data-action="sidenav-unpin" data-target="#sidenav-main">
            <div class="sidenav-toggler-inner">
              <i class="sidenav-toggler-line"></i>
              <i class="sidenav-toggler-line"></i>
              <i class="sidenav-toggler-line"></i>
            </div>
          </div>
        </div>
      </div>
      <div class="navbar-inner">
        <!-- Collapse -->
        <div class="collapse navbar-collapse" id="sidenav-collapse-main">
          <!-- Nav items -->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" href="<?= base_url();?>app/dashboard">
                <i class="ni ni-shop text-primary"></i>
                <span class="nav-link-text">Beranda</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo base_url();?>app/profile">
                <i class="ni ni-single-02 text-green"></i>
                <span class="nav-link-text">Profil</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo base_url();?>app/comp_employee">
                <i class="ni ni-chart-pie-35 text-info"></i>
                <span class="nav-link-text">Kompetensi</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="ni ni-ungroup text-yellow"></i>
                <span class="nav-link-text">Kondite</span>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link active text-default" href="<?php echo base_url();?>app/logbook">
                <i class="ni ni-single-copy-04 text-pink"></i>
                <span class="nav-link-text">Logbook Aktivitas</span>
              </a>
            </li>   
            <?php if($this->session->userdata('sesslvl')=='1'):?> 
            <li class="nav-item">
              <a class="nav-link" href="#navbar-laporan" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="navbar-dashboards">
              <i class="ni ni-settings-gear-65 text-info"></i>
                <span class="nav-link-text">Kelola Aplikasi</span>
              </a>
              <div class="collapse" id="navbar-laporan">
                <ul class="nav nav-sm flex-column">
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>app/users1" class="nav-link">
                      <span class="sidenav-normal"> Kelola Karyawan Magang </span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>app/users2" class="nav-link">
                      <span class="sidenav-normal"> Kelola Mentor </span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>app/competence" class="nav-link">
                      <span class="sidenav-normal"> Kelola Kompetensi </span>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>app/users2" class="nav-link">
                      <span class="sidenav-normal"> Absensi Karyawan </span>
                    </a>
                  </li> 
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>app/users2" class="nav-link">
                      <span class="sidenav-normal"> Surat Peringatan </span>
                    </a>
                  </li>                                                      
                </ul>
              </div>
            </li> 
            <?php endif; ?>                       
          </ul>
          <!-- Divider -->
          <hr class="my-3">
          <!-- Heading -->
        </div>
      </div>
    </div>
  </nav>
  <!-- Main content -->
  <div class="main-content" id="panel">
    <!-- Topnav -->
    <nav class="navbar navbar-top navbar-expand navbar-dark bg-info border-bottom">
      <div class="container-fluid">
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav align-items-center  ml-md-auto ">
            <li class="nav-item d-xl-none">
              <!-- Sidenav toggler -->
              <div class="pr-3 sidenav-toggler sidenav-toggler-light" data-action="sidenav-pin" data-target="#sidenav-main">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                  <i class="sidenav-toggler-line"></i>
                </div>
              </div>
            </li>
          </ul>
          <ul class="navbar-nav align-items-center  ml-auto ml-md-0 ">
            <li class="nav-item dropdown">
              <a class="nav-link pr-0" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="media align-items-center">
                  <span class="avatar avatar-sm rounded-circle">
                    <img alt="Image placeholder" src="<?php echo base_url();?>assets/img/user.png">
                  </span>
                  <div class="media-body  ml-2  d-none d-lg-block">
                    <span class="mb-0 text-sm  font-weight-bold"><?php echo $this->session->userdata('sessname');?></span>
                  </div>
                </div>
              </a>
              <div class="dropdown-menu  dropdown-menu-right ">
                <div class="dropdown-header noti-title">
                  <h6 class="text-overflow m-0">PORTAL HRD</h6>
                </div>
                <div class="dropdown-divider"></div>
                <a href="<?= base_url();?>auth/logout" class="dropdown-item">
                  <i class="ni ni-user-run"></i>
                  <span>Logout</span>
                </a>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- Header -->
    <!-- Header -->
    <div class="header bg-info opacity-7 pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-3">
            <div class="col-lg-6 col-7">
              <h6 class="h3 d-inline-block mb-0 text-white">PORTAL HRD</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links">
                  <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>app/dashboard"><i class="fas fa-home text-default"></i></a></li>
                  <!-- <li class="breadcrumb-item"><a href="# ">Survey</a></li> -->
                  <li class="breadcrumb-item" aria-current="page">Logbook Aktivitas</li>
                  <li class="breadcrumb-item active" aria-current="page">Input Data</li>
                </ol>
              </nav>
            </div>          
            <div class="col-lg-6 col-5 text-right">
            </div>
          </div>
        </div>
      </div>
    </div>
     
    <div class="container-fluid mt--7">
      <!-- notif -->
      <?php if ($code == 1):?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <div class="row">
          <div class="col-md-8">
            <span class="alert-icon"><i class="ni ni-check-bold"></i></span>
            <span class="alert-text"><strong>Terima kasih</strong>, Anda sudah mengisi logbook aktivitas hari ini </span> 
          </div>
          <div class="col-md-4">
          <a href="<?php echo base_url();?>app/personal">
          </a>            
          </div>
        </div>     
      </div> 
      <?php endif; ?>
    <!-- start container  -->
      <div class="card">
        <div class="card-header">
            <h2 class="mb-0">AKTIVITAS : <b><?php echo $comp; ?></b></h2>             
        </div>    
        <form method="POST" action="<?php echo base_url();?>app/submit_logbook?dept=<?= $id_dept; ?>&comp=<?= $id_comp; ?>">    
        <div class="card-body">
          <div class="row">
             <div class="col-md-12"> 
                <table id="myTable" class="order-list" width="100%">
                  <thead class="thead-light">
                    <tr>
                      <td></td>
                    </tr>
                  </thead>
                  <tbody>
                  <tr>
                      <td>
                      <div class="form-group row">
                        <label for="example-text-input" class="col-md-3 col-form-label form-control-label">Tanggal Aktivitas</label>
                        <div class="col-md-4">
                          <div class="input-group input-group-merge">
                            <input class="form-control datepicker" data-date-format="yyyy-mm-dd" placeholder="Select date" name="txt_date" autocomplete="off" required>
                            <div class="input-group-append">
                              <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                            </div>
                          </div>
                        </div>
                      </div>  
                      <div class="form-group row">
                        <label for="example-text-input" class="col-md-3 col-form-label form-control-label">Nama Aktivitas</label>
                        <div class="col-md-9">
                          <textarea rows="3" class="form-control" name="txt_name" class="form-control" placeholder="Aktivitas yang berlangsung" required></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="example-text-input" class="col-md-3 col-form-label form-control-label">Hal yang di dapat</label>
                        <div class="col-md-9">
                          <textarea rows="3" class="form-control" name="txt_experience" class="form-control" placeholder="Jelaskan hal apa yang anda dapatkan ..." required></textarea>
                        </div>
                      </div>  
                      <hr>                        
                      </td>
                      <td class="text-center" width="10%">
                        <center><a class="deleteRow"></a></center>
                      </td>
                  </tr>
                  </tbody>
                </table>
                <div style="padding: 10px;">
                  <button class="btn btn-block btn-primary" type="submit">SIMPAN AKTIVITAS</button>       
                </div>     
                </div>
              </div>
            </div>
          </form>        
        </div>   

      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="col">
                  <h3 class="mb-0 text-uppercase">History Aktivitas : <?php echo $comp; ?></h3>
                </div>
              </div>
            </div>
            <div class="table-responsive">
              <table class="table table-flush" id="datatable-basic" width="100%">
                <thead class="thead-light">
                  <tr class="text-center">
                    <th width="10%" class="pad">Tanggal</th>
                    <th width="40%">Aktivitas</th>
                    <th width="40%">Hal yang di dapat</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($listlogbook as $listdata) { ?>
                  <tr>
                    <td class="pad text-center"><?= $listdata['activity_date']; ?></td>    
                    <td class="pad" ><?= $listdata['activity']; ?></td>
                    <td class="pad" ><?= $listdata['experience']; ?></td>
                  </tr>
                <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>      
    </div>
      <!-- end container -->
    </div>
  </div>
  <!-- Argon Scripts -->
  <script src="<?php echo base_url();?>assets/vendor/jquery/dist/jquery.min.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/js-cookie/js.cookie.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/jquery.scrollbar/jquery.scrollbar.min.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js"></script>
  <!-- Optional JS -->
  <script src="<?php echo base_url();?>assets/vendor/chart.js/dist/Chart.min.js"></script>
  <script src="<?php echo base_url();?>assets/vendor/chart.js/dist/Chart.extension.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/select2/dist/js/select2.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/js/bootstrap-select.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>  
  <script src="<?php echo base_url(); ?>assets/js/argon.js?v=1.2.0"></script>
  <!-- DataTable -->
  <script src="<?php echo base_url(); ?>assets/vendor/datatables.net/js/jquery.dataTables.min.js?v=1.2"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>  
  <script src="<?php echo base_url(); ?>assets/js/sweetalert.min.js"></script>
  
  <script type="text/javascript">
    $('.datepicker').datepicker().datepicker('setDate',new Date());  

    $(document).ready(function() {
      $('#datatable-basic').DataTable( {
        "aaSorting": [[ 1, "asc" ]]
        } );
    });

    $(document).ready(function(){
        <?php if($this->session->flashdata('success') != null ) { ?>
            swal("Success","<?php echo $this->session->flashdata('success') ?>","success");
        <?php }else if($this->session->flashdata('error') != null) { ?>
            swal("Warning","<?php echo $this->session->flashdata('error') ?>","warning");
        <?php } ?>

    });        
  </script>
</body>

</html>