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
  <link rel="stylesheet" href="<?php echo base_url();?>assets/css/argon.min.css?v=1.2.0" type="text/css">
</head>

<body>
  <!-- Sidenav -->
  <nav class="sidenav navbar navbar-vertical fixed-left  navbar-expand-xs navbar-dark bg-default" id="sidenav-main">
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
              <a class="nav-link active text-default" href="<?php echo base_url();?>app/comp_employee">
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
            <ul class="navbar-nav">          
              <li class="nav-item">
                <a class="nav-link" href="<?php echo base_url(); ?>auth/logout">
                  <i class="ni ni-button-power text-white"></i>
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
                  <li class="breadcrumb-item active" aria-current="page">Kompetensi</li>
                </ol>
              </nav>
            </div>          
            <div class="col-lg-6 col-5 text-right">
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php if($this->session->userdata('sesslvl')=='3'): ?>
    <div class="container-fluid mt--6">
      <div class="row">
        <?php foreach ($competence as $a) { ?>
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header bg-default">
              <h5 class="h3 mb-1 mt-1 text-white">DEPARTEMENT <?php echo $a['dept']; ?></h5>
            </div>
            <!-- Card body -->
            <div class="card-body p-1">    
<!--               <button type="button" class="btn btn-info" data-toggle="collapse" data-target="#demo">Simple collapsible</button>
              <div id="demo" class="collapse">
                Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
              </div>  -->   
              <ul class="list-group list-group-flush" data-toggle="checklist">
                <?php $no=1; foreach ($listcomp as $b) { if ($b['id_dept'] == $a['id_dept']) { ?>
                <li class="checklist-entry list-group-item flex-column align-items-start py-4 px-4 text-justify">
                  <div class="checklist-item checklist-item-success">
                    <div class="checklist-info">
                      <h3 class="checklist-title " data-toggle="collapse" data-target="#demo<?= $b['id_comp']; ?>"><?php echo "<b>".strtoupper($b['competence']); ?></b><button class="btn btn-default btn-sm" style="float: right;">show</button></h3>
                      <?php foreach ($listassess as $c) { 
                        if ($c['id_comp'] == $b['id_comp']) { 
                          if (!empty($c['total_act'])) {
                            $discipline  = $c['discipline']/$c['total_act']*0.35."<br>";
                            $cooperation = $c['cooperation']/$c['total_act']*0.35."<br>";
                            $attitude    = $c['attitude']/$c['total_act']*0.3."<br>";
                            $quality     = $c['quality']/$c['total_act']*0.5."<br>";
                            $quantity    = $c['quantity']/$c['total_act']*0.5."<br>";
                            $hasilkerja  = $discipline+$cooperation+$attitude."<br>";
                            $proseskerja = $quality+$quantity."<br>";
                            // $absen       = 5;
                            $hasil       = number_format($proseskerja*0.45+$hasilkerja*0.3,2);
                          }else{
                            $hasil       = "-";
                          }
                            $percent_discipline = intval($c['discipline']/5*100);
                      ?>
                      <div id="demo<?= $b['id_comp']; ?>" class="collapse">
                        <hr>
                        <div class="row">
                          <div class="col-lg-10">
                          <small class="mr-2"><b>Discipline <?php echo $percent_discipline; ?></b></small><small class="mt-1" style="float: right;">(<b><?php echo intval($c['discipline']/5*100)."%"; ?></b>)</small>
                          <div class="progress progress-xs mb-0">
                              <div class="progress-bar bg-success " role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo intval($c['discipline']/5*100)."%"; ?>"></div>
                          </div>  
                          <small class="mr-2"><b>Cooperation</b></small><small class="mt-1" style="float: right;">(<b><?php echo intval($c['cooperation']/5*100)."%"; ?></b>)</small>
                          <div class="progress progress-xs mb-0">
                              <div class="progress-bar bg-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo intval($c['cooperation']/5*100)."%"; ?>"></div>
                          </div> 
                          <small class="mr-2"><b>Attitude</b></small><small class="mt-1" style="float: right;">(<b><?php echo intval($c['attitude']/5*100)."%"; ?></b>)</small>
                          <div class="progress progress-xs mb-0">
                              <div class="progress-bar bg-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo intval($c['attitude']/5*100)."%"; ?>"></div>
                          </div> 
                          <small class="mr-2"><b>Quality</b></small><small class="mt-1" style="float: right;">(<b><?php echo intval($c['quality']/5*100)."%"; ?></b>)</small>
                          <div class="progress progress-xs mb-0">
                              <div class="progress-bar bg-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo intval($c['quality']/5*100)."%"; ?>"></div>
                          </div> 
                          <small class="mr-2"><b>Quantity</b></small><small class="mt-1" style="float: right;">(<b><?php echo intval($c['quantity']/5*100)."%"; ?></b>)</small>
                          <div class="progress progress-xs mb-0">
                              <div class="progress-bar bg-success" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width:<?php echo intval($c['quantity']/5*100)."%"; ?>"></div>
                          </div>                                                                                       
                          </div>
                          <div class="col-lg-2 text-center">
                            score
                            <h1 class="text-default" style="font-size: 50px;"><b><?= $hasil; ?> </b></h1>
                          </div>
                        </div> 
                      </div>  
                      <?php }} ?>            
                    </div>
                  </div>
                </li>     
                <?php }} ?>                         
              </ul>
            </div>
          </div>                          
        </div>
      <?php } ?>
      </div>
    </div> 
    <?php endif; ?>
    <?php if($this->session->userdata('sesslvl')=='2'): ?>
    <div class="container-fluid mt--6">
    <!-- start container  -->
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="col">
                  <h3 class="mb-0">KOMPETENSI KARYAWAN MAGANG</h3>
                </div>                
              </div>
            </div>
            <div class="table-responsive py-4">
              <table class="table table-flush" id="datatable-basic">
                  <thead class="thead-light">
                      <tr class="text-center">
                          <th>NPK</th>
                          <th>NAMA LENGKAP</th>
                          <th>DISCIPLINE</th>
                          <th>COOPERATION</th>
                          <th>ATTITUDE</th>
                          <th>QUALITY</th>
                          <th>QUANTITY</th>
                          <!-- <th>ABSENCE</th> -->
                          <th>ACTION</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php $i=1; foreach ($dataemp as $data) { ?>
                      <tr>
<!--                           <td class="text-center"><?php echo $i++; ?></td> -->
                          <td class="text-center"><?php echo $data['npk']; ?></td>
                          <td><?php echo $data['name']; ?></td>
                          <?php foreach ($datasses as $asess) { 
                            if ($asess['npk'] == $data['npk']) { ?>
                              <td class="h2 text-center">
                                <b>
                                <?php if (!empty($asess['activity'])) { echo number_format($asess['discipline']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>
                              <td class="h2 text-center">
                                <b>
                                  <?php if (!empty($asess['activity'])) { echo number_format($asess['cooperation']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>
                              <td class="h2 text-center">
                                <b>
                                  <?php if (!empty($asess['activity'])) { echo number_format($asess['attitude']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>
                              <td class="h2 text-center">
                                <b>
                                  <?php if (!empty($asess['activity'])) { echo number_format($asess['quality']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>
                              <td class="h2 text-center">
                                <b>
                                  <?php if (!empty($asess['activity'])) { echo number_format($asess['quantity']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>                                                                                          
                          <?php }} ?>
                          <!-- <td class="h2 text-center"><b>-</b></td> -->
                          <td class="text-center">
                            <a href="<?php echo base_url();?>app/detail_aseesment?id=<?= $data['npk'];?>">
                              <button type="button" class="btn btn-primary btn-sm">
                                <span class="btn-inner--icon">View</span>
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
  <?php endif; ?>
      <?php if($this->session->userdata('sesslvl')=='1'): ?>
    <div class="container-fluid mt--6">
    <!-- start container  -->
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="col">
                  <h3 class="mb-0">KOMPETENSI KARYAWAN MAGANG</h3>
                </div>                
              </div>
            </div>
            <div class="table-responsive py-0">
              <table class="table table-flush" id="datatable-basic" width="100%">
                  <thead class="thead-light">
                      <tr class="text-center" style="font-size: 8px !important;">
                          <th>NPK</th>
                          <th>NAMA LENGKAP</th>
                          <th>DISCIPLINE</th>
                          <th>COOPERATION</th>
                          <th>ATTITUDE</th>
                          <th>QUALITY</th>
                          <th>QUANTITY</th>
                          <!-- <th>ABSENCE</th> -->
                          <th>ACTION</th>
                      </tr>
                  </thead>
                  <tbody>
                    <?php $i=1; foreach ($dataemp as $data) { ?>
                      <tr>
                          <td class="text-center"><?php echo $data['npk']; ?></td>
                          <td><?php echo $data['name']; ?></td>
                          <?php foreach ($datasses as $asess) { 
                            if ($asess['npk'] == $data['npk']) { ?>
                              <td class="h2 text-center">
                                <b>
                                <?php if (!empty($asess['activity'])) { echo number_format($asess['discipline']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>
                              <td class="h2 text-center">
                                <b>
                                  <?php if (!empty($asess['activity'])) { echo number_format($asess['cooperation']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>
                              <td class="h2 text-center">
                                <b>
                                  <?php if (!empty($asess['activity'])) { echo number_format($asess['attitude']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>
                              <td class="h2 text-center">
                                <b>
                                  <?php if (!empty($asess['activity'])) { echo number_format($asess['quality']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>
                              <td class="h2 text-center">
                                <b>
                                  <?php if (!empty($asess['activity'])) { echo number_format($asess['quantity']/$asess['activity'],2); }else{ echo "-"; } ?>
                                </b>
                              </td>                                                                                          
                          <?php }} ?>
                          <!-- <td class="h2 text-center"><b>-</b></td> -->
                          <td class="text-center">
                            <a href="<?php echo base_url();?>app/detail_aseesment?id=<?= $data['npk'];?>">
                              <button type="button" class="btn btn-primary btn-sm">
                                <span class="btn-inner--icon">View</span>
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
  <?php endif; ?>
  <!-- end container -->
  </div>
  <!-- Argon Scripts -->
  <!-- Core -->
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
    // $('.datepicker').datepicker().datepicker('setDate',new Date());  

    $(document).ready(function() {
      $('#datatable-basic').DataTable( {
        "aaSorting": [[ 2, "desc" ]]
        } );
    });

     $('#id_comp').on('input',function(){
      $.ajax(
          {
              type:"POST",
              url: window.location.origin + "/hr_portal/app/samplegetdata",
              data:{ 
                id : $(this).attr('id'),
        },
        dataType: 'json', 
              success:function(response)
              {       
                var dt = response;
                console.log(dt); 
                // $('#id').val(dt.id_act);
                // $('#npk').val(dt.npk);
                // $('#displayname').val(dt.name);
                // $('#process').val(dt.competence);
                // $('#activity').val(dt.activity);
                // $('#experience').val(dt.experience);

              }
          }
      );
  }); 
  </script>

</body>

</html>