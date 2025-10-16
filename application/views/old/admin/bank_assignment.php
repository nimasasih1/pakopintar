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
                  <li class="nav-item ">
                    <a href="<?php echo base_url(); ?>admin/bank_soal" class="nav-link">
                      <span class="sidenav-normal"> Bank Soal </span>
                    </a>
                  </li> 
                  <li class="nav-item active">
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
                  <li class="breadcrumb-item active" aria-current="page">Bank Assignment</li>
                </ol>
              </nav>
            </div>          
            <div class="col-lg-6 col-5 text-right">
<!--               <a href="<?php echo base_url();?>admin/add_trainer">
                <button class="btn btn-primary btn-icon-only" data-toggle="modal" data-target="#entry"><i class="fa fa-plus"></i></button>
              </a>   -->            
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
            <div class="card-body">
              <form method="GET" id="formCari">
                <div class="row">                       
<!--                   <div class="col-lg-3">
                    <div class="form-group">
                      <label for="exampleInputEmail1"><small>Divisi</small></label>
                        <div class="input-group input-group-merge">                         
                        <select class="form-control selectpicker" data-live-search="true" required name="txt_div">
                          <option selected disabled >Pilih</option>
                          <?php foreach ($dept as $data) {
                            echo "<option value='".$data['departement']."''>".$data['departement']."</option>";
                          } ?>                          
                        </select>
                      </div>
                    </div>
                  </div> --> 
                  <div class="col-lg-5">
                    <div class="form-group">
                      <label for="exampleInputEmail1"><small>Departement</small></label>
                        <div class="input-group input-group-merge">                         
                        <select class="form-control selectpicker" data-live-search="true" required name="txt_dept" id="dept">
                          <option value="" selected disabled >Pilih</option>
                          <?php foreach ($dept as $data) { ?>
                            <option value=<?= $data['id_dept']; ?> <?= $data['id_dept'] == $getdept ? 'selected' : ''  ?>><?= $data['departement']; ?></option>
                          <?php } ?>
                        </select>
                      </div>
                    </div>
                  </div>   
                  <div class="col-lg-5">
                    <div class="form-group">
                      <label for="exampleInputEmail1"><small>Skill</small></label>
                        <div class="input-group input-group-merge">   
                          <select class="form-control selectpicker1" data-live-search="true"  name="txt_skill" id="skill">
                            <option value='' disabled selected>Pilih Skill</option>
                              <!-- Merk motor akan diload menggunakan ajax, dan ditampilkan disini -->
                          </select>                          
<!--                           <select class="form-control selectpicker" data-live-search="true" required name="txt_skill" id="skill">
                          </select>      -->                 
<!--                         <select class="form-control selectpicker" data-live-search="true" required name="txt_skill" id="skill">
                          <option value="" selected disabled >Pilih</option>
                          <?php foreach ($skill as $dataskill) { ?>
                            <option value=<?= $dataskill['id_skill']; ?> <?= $dataskill['id_skill'] == $getskill ? 'selected' : ''  ?>><?= $dataskill['competence']; ?></option>                            
                          <?php } ?>                          
                        </select> -->
                      </div>
                    </div>
                  </div>                                                                                            
                  <div class="col-md-2">
                    <div class="form-group">
                      <button type="submit" class="btn btn-primary btn-block" style="margin-top: 32px;" id="cari">SUBMIT</button>
                    </div>
                  </div>                                     
                </div>
              </form>
            </div>
          </div>
        </div>   
        <?php if ($getdept != '' || $getskill != ''): ?>
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <div class="row align-items-center">
                <div class="col">
                  <h3 class="mb-0">BANK ASSIGNMENT PAKO PINTAR</h3>
                </div> 
                <div class="col text-right">
                  <a href="#">
                    <button class="btn btn-primary btn-icon-only" data-toggle="modal" data-target="#entry"><i class="fa fa-plus"></i></button>
                  </a>                  
                </div>              
              </div>
            </div>
            <div class="table-responsive py-4">
              <table class="table table-flush" id="datatable-basic">
                  <thead class="thead-light">
                      <tr>
                          <th class="text-center">No</th>
                          <th>Topic Assignment</th>
                          <th class="text-center">Creator</th>
                          <th class="text-center">Total</th>
                          <th class="text-center">Action</th>
                      </tr>
                  </thead>
                  <tbody>  
                  <?php $no=1; foreach ($list_topic as $data) { ?>
                    <tr>
                      <td width="5%" class="text-center"><?= $no++; ?></td>
                      <td width="65%"><?= strtoupper($data['topic_ass']); ?></td>
                      <td width="10"><?= strtoupper($data['create_by']); ?></td>
                      <td width="10%" class="text-center"><b><?= $data['total']; ?></b></td>
                      <td width="10%" class="text-center">
                        <a href="<?= base_url();?>admin/bank_assignment_input?txt_dept=<?= $getdept ?>&txt_skill=<?= $getskill ?>&txt_topic=<?= $data['id_topic_ass'];?>" class="btn btn-sm btn-primary">
                          CREATE
                        </a>
                      </td>
                    </tr>
                  <?php } ?>                                                
                  </tbody>
              </table>
            </div> 
          </div>
        </div> 
        <?php endif ?>

      </div>
    </div>  

  </div>

  <!-- start modal -->
  <div class="modal fade" id="entry" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddLabel">TOPIK ASSIGNMENT</h5>  
            <button type="button" class="close close-modal"  aria-label="Close">
              <span aria-hidden="true" data-dismiss="modal">&times;</span>
            </button>
          </div>
          <div class="modal-body">
          <hr style="margin-top: -30px !important; margin-right: -25px !important; margin-left: -25px !important;">
          <form action="<?php echo base_url();?>admin/submit_topic_ass?txt_dept=<?= $getdept; ?>&txt_skill=<?= $getskill; ?>" method="POST" style="margin-top: 0px !important;">               
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <input type="text" class="form-control" placeholder="Isi informasi topik soal" name="txt_topic" autocomplete="off">
                </div>
              </div>
            </div>                        
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">SUBMIT</button>
          </div>
        </form>  
      </div>
    </div> 
  </div>
  <!-- end modal -->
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
  <script>
    $(document).ready(function() {
      var dataTable = $('#datatable-basic').DataTable({

        "responsive": true,
        "bAutoWidth": true,
        "language": {
          paginate: {
            previous: "<i class='fas fa-angle-left'>",
            next: "<i class='fas fa-angle-right'>"
          }
        },
        "aaSorting": [
          [0, "asc"]
        ],
        "columnDefs": [{
          "targets": 'no-sort',
          "orderable": false,
        }],

        "iDisplayLength": 10,
        "aLengthMenu": [
          [5, 10, 15, 100],
          [5, 10, 15, 100]
        ],
      });
    });
  </script>

  <script type="text/javascript">
    // $('.datepicker').datepicker().datepicker('setDate',new Date());  
    $('.selectpicker').selectpicker();
    $("#dept").change(function(){
        // variabel dari nilai combo box kendaraan
        var id_dept = $("#dept").val();

        // Menggunakan ajax untuk mengirim dan dan menerima data dari server
        $.ajax({
            url : "<?php echo base_url();?>/admin/get_skill",
            method : "POST",
            data : {id_dept:id_dept},
            async : false,
            dataType : 'json',
            success: function(data){
                var html = '';
                var i;
                for(i=0; i<data.length; i++){
                    html += '<option value='+data[i].id_skill+'>'+data[i].competence+'</option>';
                }
                $("#skill").html(html);
                $('.selectpicker1').selectpicker();
            console.log(data);
            }
        });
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