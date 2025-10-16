<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Start your development with a Dashboard for Bootstrap 4.">
  <meta name="author" content="Creative Tim">
  <title>PAKO PINTAR</title>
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
  <style type="text/css">

  .filter-option-inner-inner {
    color: #000;
    font-weight: bold;
  }

  .btn.dropdown-toggle.btn-light {
    background-color: #fff;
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
              <a class="nav-link <?php if($header == 'beranda'){ echo 'active text-dark'; }else{ echo 'text-white'; } ?>" href="<?= base_url();?>admin/index">
                <i class="ni ni-shop text-primary"></i>
                <span class="nav-link-text">Beranda</span>
              </a>
            </li>   
            <li class="nav-item">
              <a class="nav-link <?php if($header == 'upload'){ echo 'active text-dark'; }else{ echo 'text-white'; } ?>"" href="<?= base_url();?>admin/upload_training">
                <i class="ni ni-cloud-upload-96 text-pink"></i>
                <span class="nav-link-text">Upload Training</span>
              </a>
            </li> 
            <li class="nav-item">
              <a class="nav-link <?php if($header == 'report'){ echo 'active text-dark'; }else{ echo 'text-white'; } ?>"" href="<?= base_url();?>admin/report_training">
                <i class="ni ni-single-copy-04 text-yellow"></i>
                <span class="nav-link-text">Report Training</span>
              </a>
            </li>                                           
            <li class="nav-item">
              <a class="nav-link <?php if($header == 'kelas'){ echo 'active text-dark'; }else{ echo 'text-white'; } ?>"" href="#navbar-laporan" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="navbar-dashboards">
              <i class="ni ni-settings-gear-65 text-info"></i>
                <span class="nav-link-text">Pengaturan Kelas</span>
              </a>
              <div class="collapse show" id="navbar-laporan">
                <ul class="nav nav-sm flex-column">
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>admin/bank_soal" class="nav-link">
                      <span class="sidenav-normal"> Bank Soal </span>
                    </a>
                  </li> 
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>admin/bank_assignment" class="nav-link">
                      <span class="sidenav-normal"> Bank Assignment </span>
                    </a>
                  </li>                  
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>admin/bank_materi" class="nav-link">
                      <span class="sidenav-normal"> Bank Materi </span>
                    </a>
                  </li>                     
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>admin/list_trainer" class="nav-link">
                      <span class="sidenav-normal"> Daftar Trainer </span>
                    </a>
                  </li>  
                  <li class="nav-item">
                    <a href="<?php echo base_url(); ?>admin/list_trainee" class="nav-link">
                      <span class="sidenav-normal"> Daftar Trainee </span>
                    </a>
                  </li>                                                                                                                             
                </ul>
              </div>
            </li>                       
          </ul>
          <!-- Divider -->
            <hr class="my-3">
            <ul class="navbar-nav">   
              <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url(); ?>auth/logout">
                  <i class="ni ni-send text-muted"></i>
                  <span class="nav-link-text">FAQ</span>
                </a>
              </li>                    
              <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url(); ?>auth/logout">
                  <i class="ni ni-button-power text-muted"></i>
                  <span class="nav-link-text">Logout</span>
                </a>
              </li> 
            </ul>
        </div>
      </div>
    </div>
  </nav>

  <!-- Main content -->
  <div class="main-content" id="panel">
    <!-- Topnav -->
    <nav class="navbar navbar-top navbar-expand navbar-dark bg-gradient-info border-bottom">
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
                  <h6 class="text-overflow m-0">PAKO PINTAR</h6>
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
    <div class="header bg-info pb-6">
      <div class="container-fluid">
        <div class="header-body">
          <div class="row align-items-center py-3">
            <div class="col-lg-6 col-7">
              <h6 class="h3 d-inline-block mb-0 text-white">PAKO PINTAR</h6>
              <nav aria-label="breadcrumb" class="d-none d-md-inline-block ml-md-4">
                <ol class="breadcrumb breadcrumb-links">
                  <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>app/dashboard"><i class="fas fa-home text-default"></i></a></li>
                  <!-- <li class="breadcrumb-item"><a href="# ">Survey</a></li> -->
                  <li class="breadcrumb-item" aria-current="page">Daftar Trainer</li>
                  <li class="breadcrumb-item active" aria-current="page">Trainer Baru</li>
                </ol>
              </nav>
            </div>          
            <div class="col-lg-6 col-5 text-right">
              <button class="btn btn-default">SIMPAN DATA</button>
            </div>
          </div>
        </div>
      </div>
    </div>
     
    <div class="container-fluid mt--6">  
      <div class="row">
        <div class="col-md-8">        
          <div class="card">
            <div class="card-header">
              <div class="row align-items-center">
                <div class="col-8">
                  <h3 class="mb-0">FORMULIR PENDAFTARAN TRAINER </h3>
                </div>
              </div>
            </div>
            <div class="card-body text-default" style="margin-bottom: 15px;">
              <form>
                <h6 class="heading-small text-muted mb-4">User information</h6>
                <div class="pl-lg-4">
                  <div class="row">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="form-control-label" for="input-username">Nama Lengkap</label>
                        <input type="text" name="txt_name" id="txt_name" class="form-control" placeholder="Ex. John">
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="form-control-label" for="input-email">Alamat Email </label>
                        <input type="email" name="txt_email" id="txt_email" class="form-control" placeholder="Ex : jesse@example.com">
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="form-control-label" for="input-first-name">NPK (Nomor Induk karyawan)</label>
                        <input type="number" name="txt_npk" id="txt_npk" class="form-control" placeholder="Ex. 180163">
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="form-control-label" for="input-last-name">No. Handphone</label>
                        <input type="number" name="txt_phone" id="txt_phone" class="form-control" placeholder="Ex. 087789XXXXXX">
                      </div>
                    </div>
                  </div>                               
                </div>
                <hr class="my-4" />
                <div class="pl-lg-4">
                  <div class="row">
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="form-control-label" for="input-first-name">Divisi</label>
                          <div class="input-group input-group-merge">                         
                          <select class="form-control selectpicker" data-live-search="true" required name="txt_div" id="txt_div">
                            <option selected disabled >Pilih</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label class="form-control-label" for="input-last-name">Departemen</label>
                          <select class="form-control selectpicker" data-live-search="true" required name="txt_dept" id="txt_dept">
                            <option selected disabled >Pilih</option>
                          </select>
                      </div>
                    </div>
                  </div> 
                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label class="form-control-label" for="input-address">Jabatan</label>
                        <input id="txt_jabatan" name="txt_jabatan" class="form-control" placeholder="Ex. Training" type="text">
                      </div>
                    </div>
                  </div>                                  
                </div>
              </form>
            </div>
          </div> 
        </div>
        <div class="col-md-4">   
          <div class="row">
            <div class="col-md-12">     
              <div class="card">
                <div class="card-body text-default">
                  <form>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="form-control-label" for="input-address">Kompetensi</label>
                          <input id="txt_jabatan" name="txt_kompetensi" id="txt_kompetensi" class="form-control" placeholder="Ex. QCC" type="text">
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="form-control-label" for="input-address">Training Hours</label>
                          <input id="txt_jabatan" name="txt_training" id="txt_training" class="form-control" placeholder="Ex. 1000" type="text">
                        </div>
                      </div>
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="form-control-label" for="input-address">Sertifikat</label>
                          <input id="txt_jabatan" name="txt_sertifikat" id="txt_sertifikat" class="form-control" placeholder="Sertifikat yang dimiliki" type="text">
                        </div>
                      </div>                                      
                    </div>                                 
                  </form>
                </div>
              </div>
            </div>
            <div class="col-md-12">     
              <div class="card">
                <div class="card-body text-default">
                  <form>
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="form-control-label" for="input-address">Upload CV</label>
                          <input id="txt_jabatan" name="txt_kompetensi" id="txt_kompetensi" class="form-control" placeholder="Ex. QCC" type="file">
                        </div>
                      </div>  
                      <div class="col-md-12">
                        <div class="form-group">
                          <label class="form-control-label" for="input-address">Upload Photo</label>
                          <input id="txt_jabatan" name="txt_kompetensi" id="txt_kompetensi" class="form-control" placeholder="Ex. QCC" type="file">
                        </div>
                      </div>                                                            
                    </div>                                 
                  </form>
                </div>
              </div>
            </div>            
          </div> 
        </div>             
      </div>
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
        // "aaSorting": [[ 1, "asc" ]]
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