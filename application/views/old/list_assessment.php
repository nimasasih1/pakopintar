<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Start your development with a Dashboard for Bootstrap 4.">
  <meta name="author" content="Creative Tim">
  <title>PAKOGROUP</title>
  <link rel="icon" href="<?php echo base_url(); ?>assets/img/logo.png" type="image/png">
  <!-- Fonts -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700">
  <!-- Icons -->
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/nucleo/css/nucleo.css" type="text/css">
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/@fortawesome/fontawesome-free/css/all.min.css" type="text/css">
  <!-- Page plugins -->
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
              <a class="nav-link" href="<?= base_url();?>app/dashboard">
                <i class="ni ni-shop text-primary"></i>
                <span class="nav-link-text">Beranda</span>
              </a>
            </li>
            <?php if($this->session->userdata('sesslvl')=='3'):?>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo base_url();?>app/profile">
                <i class="ni ni-single-02 text-green"></i>
                <span class="nav-link-text">Profil</span>
              </a>
            </li>
            <?php endif; ?>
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
            <?php if($this->session->userdata('sesslvl')=='3'):?>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo base_url();?>app/logbook">
                <i class="ni ni-single-copy-04 text-pink"></i>
                <span class="nav-link-text">Logbook Aktivitas</span>
              </a>
            </li>   
            <?php endif; ?>
            <?php if($this->session->userdata('sesslvl')=='1' || $this->session->userdata('sesslvl')=='2'):?>  
            <li class="nav-item">
              <a class="nav-link active text-default" href="<?php echo base_url();?>app/assessment">
                <i class="ni ni-trophy text-pink"></i>
                <span class="nav-link-text">Penilaian Magang</span>
              </a>
            </li>   
            <?php endif; ?>             
            <?php if($this->session->userdata('sesslvl')=='1'):?>
            <li class="nav-item">
              <a class="nav-link" href="#navbar-laporan" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="navbar-dashboards">
              <i class="ni ni-settings-gear-65"></i>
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
            <ul class="navbar-nav">          
              <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url(); ?>auth/logout">
                  <i class="ni ni-button-power text-white"></i>
                  <span class="nav-link-text">Logout</span>
                </a>
              </li> 
            </ul>          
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
                  <li class="breadcrumb-item" aria-current="page">Penilaian magang</li>
                  <li class="breadcrumb-item active" aria-current="page"><?= $data_profile->name; ?></li>
                </ol>
              </nav>
            </div>          
            <div class="col-lg-6 col-5 text-right">
            </div>
          </div>
        </div>
      </div>
    </div>
     
    <div class="container-fluid mt--6">
    <!-- start container  -->
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="col">
                  <h1 class="mb-2"><b>PENILAIAN MAGANG</b></h1>
                  <?= $data_profile->name; ?> | <?= $data_profile->dept; ?>    
                </div>              
              </div>
            </div>
              <div class="table-responsive">
                <table class="table table-flush data-table" id="datatable-basic">
                    <thead class="thead-light">
                        <tr class="text-center">
                            <th>No</th>
                            <th>TANGGAL</th>
                            <th>AKTIVITAS</th>
                            <th>YANG DI DAPAT</th>
                            <!-- <th>PENILAIAN</th> -->
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                      <?php if($this->session->userdata('sesslvl')=='2'){?>
                        <?php $i=1; foreach ($list_activity as $data) { ?>
                          <tr>
                              <td class="text-center"><?php echo $i++; ?></td>
                              <td><?php echo $data['activity_date']; ?></td>
                              <td><?php echo $data['activity']; ?></td>
                              <td><?php echo $data['experience']; ?></td>
                              <!-- <td><?php ?></td> -->
                              <td class="text-center">
                                <!-- <a href="<?php echo base_url();?>app/delusers?id=<?= $data['npk'];?>" > -->
                                  <a href="#" class="modal-assessment" id="<?= $data['id_act'] ?>">
                                    <!-- <a href="" class="modal-assessment" id="<?= $data['npk'] ?>" data-toggle="modal" data-target="#assessment"> -->
                                  <button type="button" class="btn btn-outline-primary">
                                    <span class="btn-inner--icon">BERI NILAI</span>
                                  </button>
                                </a>
                              </td>
                          </tr>
                        <?php } ?>  
                      <?php }else{?>
                        <?php $i=1; foreach ($list_activity2 as $data) { ?>
                          <tr>
                              <td class="text-center"><?php echo $i++; ?></td>
                              <td><?php echo $data['activity_date']; ?></td>
                              <td><?php echo $data['activity']; ?></td>
                              <td><?php echo $data['experience']; ?></td>
                              <!-- <td><?php ?></td> -->
                              <td class="text-center">
                                <!-- <a href="<?php echo base_url();?>app/delusers?id=<?= $data['npk'];?>" > -->
                                  <a href="#" class="modal-assessment" id="<?= $data['id_act'] ?>">
                                  <?php if($this->session->userdata('sesslvl')=='2'){?>
                                  <button type="button" class="btn btn-outline-primary btn-sm">
                                    <span class="btn-inner--icon">BERI NILAI</span>
                                  </button>
                                  <?php }else{?>
                                  <button type="button" class="btn btn-outline-primary btn-sm">
                                    <span class="btn-inner--icon">DETAIL</span>
                                  </button>    
                                  <?php } ?>                              
                                </a>
                              </td>
                          </tr>
                        <?php } ?>                         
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
 <!-- modal -->
    <div class="modal fade" id="assessment" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddLabel">FORM PENILAIAN</h5>  
            <button type="button" class="close close-modal"  aria-label="Close">
              <span aria-hidden="true" data-dismiss="modal">&times;</span>
            </button>
          </div>
          <div class="modal-body">
          <hr style="margin-top: -30px !important; margin-right: -25px !important; margin-left: -25px !important;">                 
          <form action="<?php echo base_url();?>app/submit_assessment" method="POST" style="margin-top: -10px !important;">
            <input type="hidden" class="form-control" name="txt_id" placeholder="Nama karyawan" id="id">
            <input type="hidden" class="form-control" name="txt_npk" placeholder="Nama karyawan" id="npk">
            <input type="hidden" class="form-control" name="txt_comp" placeholder="Nama karyawan" id="comp">
            <input type="hidden" class="form-control" name="txt_dept" placeholder="Nama karyawan" id="dept">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">NPK Karyawang</small> -->
                  <div class="input-group input-group-merge">                           
                    <input type="text" class="form-control" name="txt_name" placeholder="Nama karyawan" id="displayname" disabled>
                </div>
              </div>
            </div> 
            <div class="col-md-8">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">Nama Karyawan</small> -->
                  <div class="input-group input-group-merge">                           
                    <input type="text" class="form-control" name="txt_name" placeholder="Nama proses" id="process" disabled>
                </div>
              </div>
            </div>                                     
            <div class="col-md-4">
              <div class="form-group">
                <small class="text-uppercase text-default ">Aktivitas yang di lakukan</small>
                  <div class="input-group input-group-merge">                         
                    <textarea class="form-control" rows="3" id="activity" disabled></textarea>
                </div>
              </div>
            </div> 
            <div class="col-md-4">
              <div class="form-group">
                <small class="text-uppercase text-default ">Hal yang di dapatkan</small>
                  <div class="input-group input-group-merge">                         
                    <textarea class="form-control" rows="3" id="experience" disabled></textarea>
                </div>
              </div>
            </div>  
            <div class="col-md-4">
              <div class="form-group">
                <small class="text-uppercase text-default ">Komentar mentor</small>
                  <div class="input-group input-group-merge">                         
                    <textarea class="form-control" rows="3" name="txt_comment" required></textarea>
                </div>
              </div>
            </div>             
            <div class="col-md-3">
              <div class="form-group">
                <small class="text-uppercase text-default ">Disciplin</small>
                  <div class="input-group input-group-merge">                         
                  <select class="form-control" data-live-search="true" required name="txt_discipline" required>
                    <option selected disabled value="">Beri nilai</option>
                    <option value="1">1</option> 
                    <option value="2">2</option> 
                    <option value="3">3</option> 
                    <option value="4">4</option> 
                    <option value="5">5</option> 
                  </select>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <small class="text-uppercase text-default ">Cooperation</small>
                  <div class="input-group input-group-merge">                         
                  <select class="form-control" data-live-search="true" required name="txt_cooperation" required>
                    <option selected disabled value="">Beri nilai</option>
                    <option value="1">1</option> 
                    <option value="2">2</option> 
                    <option value="3">3</option> 
                    <option value="4">4</option> 
                    <option value="5">5</option> 
                  </select>
                </div>
              </div>
            </div>
            <div class="col-md-2">
              <div class="form-group">
                <small class="text-uppercase text-default ">Attitude</small>
                  <div class="input-group input-group-merge">                         
                  <select class="form-control" data-live-search="true" required name="txt_attitude" required>
                    <option selected disabled value="">Beri nilai</option>
                    <option value="1">1</option> 
                    <option value="2">2</option> 
                    <option value="3">3</option> 
                    <option value="4">4</option> 
                    <option value="5">5</option> 
                  </select>
                </div>
              </div>
            </div>  
            <div class="col-md-2">
              <div class="form-group">
                <small class="text-uppercase text-default ">Kualitas</small>
                  <div class="input-group input-group-merge">                         
                  <select class="form-control" data-live-search="true" required name="txt_kualitas" required>
                    <option selected disabled value="">Beri nilai</option>
                    <option value="1">1</option> 
                    <option value="2">2</option> 
                    <option value="3">3</option> 
                    <option value="4">4</option> 
                    <option value="5">5</option> 
                  </select>
                </div>
              </div>
            </div>  
            <div class="col-md-2">
              <div class="form-group">
                <small class="text-uppercase text-default  ">Kuantitas</small>
                  <div class="input-group input-group-merge">                         
                  <select class="form-control" data-live-search="true" required name="txt_kuantitas" required>
                    <option selected disabled value="">Beri nilai</option>
                    <option value="1">1</option> 
                    <option value="2">2</option> 
                    <option value="3">3</option> 
                    <option value="4">4</option> 
                    <option value="5">5</option> 
                  </select>
                </div>
              </div>
            </div>                                                                                                                                 
          </div>                  
          <button type="submit" class="btn btn-primary btn-block">Simpan</button>                       
          </form>           
        </div>
      </div>
    </div> 
  </div>

  <div class="modal fade" id="detail_assessment" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddLabel">DETAIL PENILAIAN</h5>  
            <button type="button" class="close close-modal"  aria-label="Close">
              <span aria-hidden="true" data-dismiss="modal">&times;</span>
            </button>
          </div>
          <div class="modal-body">
          <hr style="margin-top: -30px !important; margin-right: -25px !important; margin-left: -25px !important;">                 
          <form action="<?php echo base_url();?>app/submit_assessment" method="POST" style="margin-top: -10px !important;">
            <input type="hidden" class="form-control" name="txt_id" placeholder="Nama karyawan" id="id2">
            <input type="hidden" class="form-control" name="txt_npk" placeholder="Nama karyawan" id="npk2">
            <input type="hidden" class="form-control" name="txt_dept" placeholder="Nama karyawan" id="dept">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                  <div class="input-group input-group-merge">                           
                    <input type="text" class="form-control" name="txt_name" placeholder="Nama karyawan" id="displayname2" disabled>
                </div>
              </div>
            </div> 
            <div class="col-md-8">
              <div class="form-group">
                  <div class="input-group input-group-merge">                           
                    <input type="text" class="form-control" name="txt_name" placeholder="Nama proses" id="process2" disabled>
                </div>
              </div>
            </div>                                     
            <div class="col-md-6">
              <div class="form-group">
                <small class="text-uppercase text-muted ">Aktivitas yang di lakukan</small>
                  <div class="input-group input-group-merge">                         
                    <textarea class="form-control" rows="3" id="activity2" disabled></textarea>
                </div>
              </div>
            </div> 
            <div class="col-md-6">
              <div class="form-group">
                <small class="text-uppercase text-muted ">Hal yang di dapatkan</small>
                  <div class="input-group input-group-merge">                         
                    <textarea class="form-control" rows="3" id="experience2" disabled></textarea>
                </div>
              </div>
            </div>  
            <div class="col-md-4">
              <div class="form-group">
                <small class="text-uppercase text-muted ">Disciplin</small>
                  <div class="input-group input-group-merge">                         
                    <input type="text" class="form-control" name="txt_name" placeholder="Nama karyawan" id="discipline" disabled>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <small class="text-uppercase text-muted ">Cooperation</small>
                  <div class="input-group input-group-merge">                         
                    <input type="text" class="form-control" name="txt_name" placeholder="Nama karyawan" id="cooperation" disabled>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <small class="text-uppercase text-muted ">Attitude</small>
                  <div class="input-group input-group-merge">                         
                    <input type="text" class="form-control" name="txt_name" placeholder="Nama karyawan" id="attitude" disabled>
                </div>
              </div>
            </div>            
            <div class="col-md-12">
              <div class="form-group">
                <small class="text-uppercase text-muted ">Komentar mentor</small>
                  <div class="input-group input-group-merge">                         
                    <textarea class="form-control" name="txt_comment" id="comment" disabled></textarea>
                </div>
              </div>
            </div>                                                                                              
          </div>                  
          <button type="submit" class="btn btn-primary btn-block">Tutup</button>                       
          </form>           
        </div>
      </div>
    </div> 
  </div>
  <!-- end modal -->

  <!-- Argon Scripts -->
  <script src="<?php echo base_url(); ?>assets/vendor/jquery/dist/jquery.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/js-cookie/js.cookie.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/jquery.scrollbar/jquery.scrollbar.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/jquery-scroll-lock/dist/jquery-scrollLock.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/select2/dist/js/select2.min.js"></script>
  <script src="<?php echo base_url(); ?>assets/js/bootstrap-select.min.js"></script>
  <!-- Optional JS -->
  <!-- Argon JS -->
  <script src="<?php echo base_url(); ?>assets/js/argon.js?v=1.2.0"></script>
  <!-- DataTable -->
  <script src="<?php echo base_url(); ?>assets/vendor/datatables.net/js/jquery.dataTables.min.js?v=1.2"></script>
  <script src="<?php echo base_url(); ?>assets/vendor/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
  <!-- Sweet Alert JS -->
  <script src="<?php echo base_url(); ?>assets/js/sweetalert.min.js"></script>
  
  <script type="text/javascript">
    // $('.datepicker').datepicker().datepicker('setDate',new Date());  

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

$(document).ready(function(){
  // console.log('user_kerusakan.js loaded');

<?php if($this->session->userdata('sesslvl')=='2'){?>
  $(".modal-assessment").on("click", function(){
      $('#assessment').modal('show');
      $.ajax(
          {
              type:"POST",
              url: window.location.origin + "/hr_portal/app/getdataassessment",
              data:{ 
                id : $(this).attr('id'),
        },
        dataType: 'json', 
              success:function(response)
              {       
                var dt = response;
                console.log(dt); 
                $('#id').val(dt.id_act);
                $('#npk').val(dt.npk);
                $('#comp').val(dt.id_comp);
                $('#dept').val(dt.id_dept);
                $('#displayname').val(dt.name);
                $('#process').val(dt.competence);
                $('#activity').val(dt.activity);
                $('#experience').val(dt.experience);

              }
          }
      );
  });
<?php }else{?>
  $(".modal-assessment").on("click", function(){
  $('#detail_assessment').modal('show');
      $.ajax(
          {
              type:"POST",
              url: window.location.origin + "/hr_portal/app/getdataassessment",
              data:{ 
                id : $(this).attr('id'),
        },
        dataType: 'json', 
              success:function(response)
              {       
                var dt = response;
                console.log(dt); 
                $('#id2').val(dt.id_act2);
                $('#npk2').val(dt.npk2);
                $('#dept').val(dt.id_dept);
                $('#displayname2').val(dt.name);
                $('#process2').val(dt.competence);
                $('#activity2').val(dt.activity);
                $('#experience2').val(dt.experience);
                $('#discipline').val(dt.discipline);
                $('#cooperation').val(dt.cooperation);
                $('#attitude').val(dt.attitude);     
                $('#comment').val(dt.note);           

              }
          }
      );
  });  
<?php } ?>  
})   
  </script>
</body>

</html>