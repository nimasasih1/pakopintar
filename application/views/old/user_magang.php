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
              <a class="nav-link" href="<?php echo base_url();?>app/assessment">
                <i class="ni ni-trophy text-pink"></i>
                <span class="nav-link-text">Penilaian Magang</span>
              </a>
            </li>   
            <?php endif; ?>             
            <?php if($this->session->userdata('sesslvl')=='1'):?>
            <li class="nav-item">
              <a class="nav-link active text-default" href="#navbar-laporan" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="navbar-dashboards">
              <i class="ni ni-settings-gear-65 text-default"></i>
                <span class="nav-link-text">Kelola Aplikasi</span>
              </a>
              <div class="collapse show" id="navbar-laporan">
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
                  <li class="breadcrumb-item active" aria-current="page">Kelola karyawan magang</li>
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
                  <h3 class="mb-0">KARYAWAN MAGANG</h3>
                </div>
                <div class="col text-right"> 
                <button class="btn btn-primary btn-icon-only" data-toggle="modal" data-target="#entry"><i class="fa fa-plus"></i></button>   </div>                 
              </div>
            </div>
                  <div class="table-responsive py-4">
                    <table class="table table-flush" id="datatable-basic">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th>No</th>
                                <th>NPK</th>
                                <th>NAMA LENGKAP</th>
                                <th>PENEMPATAN</th>
                                <th>MENTOR</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                          <?php $i=1; foreach ($list_magang as $data) { ?>
                            <tr>
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $data['npk_magang']; ?></td>
                                <td><?php echo $data['name']; ?></td>
                                <td><?php echo $data['dept']; ?></td>
                                <td><?php echo $data['karyawan']; ?></td>
                                <td class="text-center">
                                  <a data-toggle="modal" data-target="#update<?= $data['npk'];?>">
                                    <button type="button" class="btn btn-sm btn-primary">
                                      <span class="btn-inner--icon">UBAH</span>
                                    </button>     
                                  </a>                            
                                  <a href="<?php echo base_url();?>app/delmagang?id=<?= $data['npk'];?>">
                                    <button type="button" class="btn btn-sm btn-danger">
                                      <span class="btn-inner--icon">HAPUS</span>
                                    </button>
                                  </a>
                                </td>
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
 <!-- modal -->
  <div class="modal fade" id="entry" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddLabel">Tambah Karyawan Magang</h5>  
            <button type="button" class="close close-modal"  aria-label="Close">
              <span aria-hidden="true" data-dismiss="modal">&times;</span>
            </button>
          </div>
          <div class="modal-body">
          <hr style="margin-top: -30px !important; margin-right: -25px !important; margin-left: -25px !important;">
          <form action="<?php echo base_url();?>app/submit_users1" method="POST" style="margin-top: -20px !important;">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">Karyawan Pendamping</small> -->
                  <div class="input-group input-group-merge">                           
                    <input type="number" class="form-control" name="txt_npk" placeholder="Isikan NPK" required>
                </div>
              </div>
            </div> 
            <div class="col-md-8">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">Karyawan Pendamping</small> -->
                  <div class="input-group input-group-merge">                           
                    <input type="text" class="form-control" name="txt_name" placeholder="Isikan Nama karyawan" required>
                </div>
              </div>
            </div>                                     
            <div class="col-md-12">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">Karyawan Pendamping</small> -->
                  <div class="input-group input-group-merge">                         
                  <select class="form-control selectpicker" data-live-search="true" required name="txt_mentor">
                    <option selected disabled >Tentukan mentor (karyawan)</option>
                    <?php foreach ($list_mp as $listmp) { ?>
                    <option value="<?php echo $listmp['npk']; ?>"><?php echo $listmp['npk']." - ".$listmp['karyawan']; ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>  
            <div class="col-md-12">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">AREA PENEMPATAN</small> -->
                  <div class="input-group input-group-merge">                         
                  <select class="form-control selectpicker" data-live-search="true" required name="txt_area">
                    <option selected disabled >Pilih area</option>
                    <?php foreach ($list_area as $listarea) { ?>
                    <option value="<?php echo $listarea['id_area']; ?>"><?php echo $listarea['area']; ?></option>                            
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">DEPARTEMENT</small> -->
                  <div class="input-group input-group-merge">                         
                  <select class="form-control selectpicker" data-live-search="true" required name="txt_dept">
                    <option selected disabled >Pilih departement</option>
                    <?php foreach ($list_dept as $listdept) { ?>
                    <option value="<?php echo $listdept['id_dept']; ?>"><?php echo $listdept['dept']; ?></option>                            
                    <?php } ?>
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

<?php $i=1; foreach ($list_magang as $data) { ?>
  <div class="modal fade" id="update<?= $data['npk'];?>" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddLabel">Ubah Karyawan Magang</h5>  
            <button type="button" class="close close-modal"  aria-label="Close">
              <span aria-hidden="true" data-dismiss="modal">&times;</span>
            </button>
          </div>
          <div class="modal-body">
          <hr style="margin-top: -30px !important; margin-right: -25px !important; margin-left: -25px !important;">
          <form action="<?php echo base_url();?>app/update_magang" method="POST" style="margin-top: -20px !important;">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">Karyawan Pendamping</small> -->
                  <div class="input-group input-group-merge">                           
                    <input type="number" class="form-control" name="txt_npk" placeholder="Isikan NPK" readonly value="<?= $data['npk']; ?>">
                </div>
              </div>
            </div> 
            <div class="col-md-8">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">Karyawan Pendamping</small> -->
                  <div class="input-group input-group-merge">                           
                    <input type="text" class="form-control " name="txt_name" placeholder="Isikan Nama karyawan" value="<?= $data['name']; ?>" required>
                </div>
              </div>
            </div>                                     
            <div class="col-md-12">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">Karyawan Pendamping</small> -->
                  <div class="input-group input-group-merge">                         
                  <select class="form-control selectpicker mentor" data-live-search="true" required name="txt_mentor">
                    <option selected disabled >Tentukan mentor (karyawan)</option>
                    <?php foreach ($list_mp as $listmp) { ?>
                    <option value="<?php echo $listmp['npk']; ?>" <?php echo $listmp['npk'] == $data['npk_mentor'] ? 'selected' : ''  ?>><?php echo $listmp['npk']." - ".$listmp['karyawan']; ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>  
            <div class="col-md-12">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">AREA PENEMPATAN</small> -->
                  <div class="input-group input-group-merge">                         
                  <select class="form-control selectpicker" data-live-search="true" required name="txt_area">
                    <option selected disabled >Pilih area</option>
                    <?php foreach ($list_area as $listarea) { ?>
                    <option value="<?php echo $listarea['id_area']; ?>" <?php echo $listarea['id_area'] == $data['id_area'] ? 'selected' : ''  ?>><?php echo $listarea['area']; ?></option>                            
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group">
                <!-- <small class="text-uppercase text-muted ">DEPARTEMENT</small> -->
                  <div class="input-group input-group-merge">                         
                  <select class="form-control selectpicker" data-live-search="true" required name="txt_dept">
                    <option selected disabled >Pilih departement</option>
                    <?php foreach ($list_dept as $listdept) { ?>
                    <option value="<?php echo $listdept['id_dept']; ?>" <?php echo $listdept['id_dept'] == $data['id_dept'] ? 'selected' : ''  ?>><?php echo $listdept['dept']; ?></option>                            
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>                                                 
          </div>                  
          <button type="submit" class="btn btn-primary btn-block">UBAH DATA</button>                       
          </form>           
        </div>
      </div>
    </div> 
  </div>
<?php } ?>
  <!-- end modal -->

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

    // $(document).ready(function(){

    //     $('.btn-edit').on('click',function(){
    //         // get data from button edit
    //         const npk     = $(this).data('npk');
    //         const name    = $(this).data('name');
    //         const mentor  = $(this).data('mentor');
    //         $('.npk').val(npk);
    //         $('.name_magang').val(name);       
    //         $('.mentor').val(mentor);
    //         $('#update').modal('show');
    //     });  
    // });    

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