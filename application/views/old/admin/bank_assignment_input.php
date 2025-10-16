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
                  <li class="breadcrumb-item" aria-current="page">Bank Soal</li>
                  <li class="breadcrumb-item active" aria-current="page">Input soal</li>
                </ol>
              </nav>
            </div>          
            <div class="col-lg-6 col-5 text-right">
              <!-- <a href="<?php echo base_url();?>admin/add_trainer"> -->
                <button class="btn btn-white" data-toggle="modal" data-target="#entry"><i class="fa fa-plus"></i> Tambah Data</button>
              <!-- </a>               -->
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="container-fluid mt--6">
    <!-- start container  -->
    <!-- card soal -->

    <?php $no=1; foreach ($list_assignment as $data) { ?>
      <div class="card">
        <div class="card-body border-0">
          <div class="row align-items-center">
            <div class="col" style="text-align: justify;">
              <div class="row">
                <div class="col"><h3 class="mb-0"><b>KASUS <?= $no++; ?></b></h3></div>
                <div class="col text-right text-default">
                  <a class="modal-edit" id="<?= $data['id_ass']; ?>">
                    <button class="btn btn-primary btn-sm">EDIT</button>
                  </a>
                  <a class="modal-delete" id="<?= $data['id_ass']; ?>">
                    <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $data['id_ass']; ?>">HAPUS</button>
                  </a>
                </div>
              </div>
              <hr style="margin-top: 10px; margin-bottom: 10px;">
              <small><?= $data['kasus']; ?></small> 
            </div>            
          </div>
          <div style="margin-top: 10px;"> 
            <table width="100%" style="font-size: 13px;">
              <tr>
                <td width="5%"><b>Soal 1 :</b></td>
                <td width="90%"><?= $data['tugas_1']; ?></td>
              </tr>
              <tr>
                <td width="5%"><b>Soal 2 :</b></td>
                <td width="90%"><?= $data['tugas_2']; ?></td>
              </tr>              
              <tr>
            </table>            
          </div>
        </div>
      </div>   
  <?php } ?>

<!--       <table width="100%" style="font-size: 14px;">
        <tr>
          <td width="3%"><input type="radio" name="jawaban" value="A"></td>
          <td width="2%"><?php if ($data['jawaban'] == A) { }?><b>A.</td>
          <td width="95%"><?= $data['A']; ?></td>
        </tr>
        <tr>
          <td width="3%"><input type="radio" name="jawaban" value="B"></td>
          <td width="2%"><b>B.</b></td>
          <td width="95%"><?= $data['B']; ?></td>
        </tr> 
        <tr>
          <td width="3%"><input type="radio" name="jawaban" value="C"></td>
          <td width="2%"><b>C.</b></td>
          <td width="95%"><?= $data['C']; ?></td>
        </tr>
        <tr>
          <td width="3%"><input type="radio" name="jawaban" value="D"></td>
          <td width="2%"><b>D.</b></td>
          <td width="95%"><?= $data['D']; ?></td>
        </tr>                                    
      </table> -->
    <!-- end card soal -->
    <!-- end container -->
    </div>  

  </div>

  <!-- start modal -->
  <div class="modal fade" id="entry" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddLabel">TAMBAH ASSIGNMENT</h5>  
            <button type="button" class="close close-modal"  aria-label="Close">
              <span aria-hidden="true" data-dismiss="modal">&times;</span>
            </button>
          </div>
          <div class="modal-body">
          <hr style="margin-top: -30px !important; margin-right: -25px !important; margin-left: -25px !important;">
          <form action="<?php echo base_url();?>admin/submit_assignment" method="POST" style="margin: -15px 0px 0px 0px;"> 
          <input type="hidden" name="txt_dept" value="<?= $getdept; ?>">  
          <input type="hidden" name="txt_skill" value="<?= $getskill; ?>">  
          <input type="hidden" name="txt_topic" value="<?= $gettopic; ?>">     
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <label class="form-control-label">Kasus</label>
                  <textarea class="form-control" placeholder="Soal dalam topik ... " name="txt_kasus" autocomplete="off" rows="7" required autocomplete="offs"></textarea>
                </div>
              </div>
              <div class="col-lg-12">
                <table width="100%" style="font-size: 14px;">
                  <tr>
                    <td width="10%"><b>Soal 1.</b></td>
                    <td width="90%"><input type="text" class="form-control" name="tugas1" placeholder="Pilihan jawaban ..." required autocomplete="off"></td>
                  </tr>
                  <tr>
                    <td width="10%"><b>Soal 2.</b></td>
                    <td width="90%"><input type="text" class="form-control" name="tugas2" placeholder="Pilihan jawaban ..." required autocomplete="off"></td>
                  </tr>                                    
                </table> 
              </div>                
            </div>  
          </div>
          <div class="modal-footer">
              <div class="col-lg-4" style="margin-top: 10px;">
              </div>
            <button type="submit" class="btn btn-primary">SUBMIT</button>
          </div>
        </form>  
      </div>
    </div> 
  </div>

  <div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddLabel">EDIT ASSIGNMENT</h5>  
            <button type="button" class="close close-modal"  aria-label="Close">
              <span aria-hidden="true" data-dismiss="modal">&times;</span>
            </button>
          </div>
          <div class="modal-body">
          <hr style="margin-top: -30px !important; margin-right: -25px !important; margin-left: -25px !important;">
          <form action="<?php echo base_url();?>admin/update_assignment" method="POST" style="margin: -15px 0px 0px 0px;"> 
          <input type="hidden" name="txt_dept" value="<?= $getdept; ?>">  
          <input type="hidden" name="txt_skill" value="<?= $getskill; ?>">  
          <input type="hidden" name="txt_topic" value="<?= $gettopic; ?>">
          <input type="hidden" name="txt_id" id="txt_id">     
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <label class="form-control-label">Kasus</label>
                  <textarea class="form-control text-default" placeholder="Soal dalam topik ... " id="txt_kasus" name="txt_kasus" autocomplete="off" rows="7" required autocomplete="offs"></textarea>
                </div>
              </div>
              <div class="col-lg-12">
                <table width="100%" style="font-size: 14px;">
                  <tr>
                    <td width="10%"><b>Soal 1.</b></td>
                    <td width="90%"><input type="text" class="form-control text-default" id="tugas1" name="tugas1" placeholder="Pilihan jawaban ..." required autocomplete="off"></td>
                  </tr>
                  <tr>
                    <td width="10%"><b>Soal 2.</b></td>
                    <td width="90%"><input type="text" class="form-control text-default" id="tugas2" name="tugas2" placeholder="Pilihan jawaban ..." required autocomplete="off"></td>
                  </tr>                                    
                </table> 
              </div>                
            </div>  
          </div>
          <div class="modal-footer">
              <div class="col-lg-4" style="margin-top: 10px;">
              </div>
            <button type="submit" class="btn btn-primary">SUBMIT</button>
          </div>
        </form>  
      </div>
    </div> 
  </div>

  <div class="modal fade" id="delete" tabindex="-1" role="dialog" aria-labelledby="modalAddLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
      <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalAddLabel">KONFIRMASI DATA</h5>  
            <button type="button" class="close close-modal"  aria-label="Close">
              <span aria-hidden="true" data-dismiss="modal">&times;</span>
            </button>
          </div>
          <div class="modal-body">
          <hr style="margin-top: -30px !important; margin-right: -25px !important; margin-left: -25px !important;">  
          <form action="<?= base_url();?>admin/delete_assignment" method="POST">
          <input type="hidden" name="txt_dept" value="<?= $getdept; ?>">  
          <input type="hidden" name="txt_skill" value="<?= $getskill; ?>">  
          <input type="hidden" name="txt_topic" value="<?= $gettopic; ?>">            
          <!-- data dari ajax -->
          <input type="hidden" class="id" name="txt_id">
            Anda yakin ingin menghapus data ini ?
          </div>
          <div class="modal-footer">
            <button data-dismiss="modal" class="btn btn-secondary">CANCEL</button>
            <button type="submit" class="btn btn-primary btn-yes">SUBMIT</button>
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
          [0, "desc"]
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
        // variabel dari nilai combo box 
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
    // --------------------------------------------------------------------------------------------
    // modal edit show
    $(".modal-edit").on("click", function(){
    $('#edit').modal('show');
        $.ajax(
            {
                type:"POST",
                url: window.location.origin + "/pakopintar/admin/get_assignment",
                data:{ 
                  id : $(this).attr('id'),
          },
          dataType: 'json', 
                success:function(response)
                {       
                  var dt = response;
                  console.log(dt); 
                  $('#txt_id').val(dt.id_ass);
                  $('#txt_kasus').val(dt.kasus);
                  $('#tugas1').val(dt.tugas_1);
                  $('#tugas2').val(dt.tugas_2);                      

                }
            }
        );
        // $('.selectpicker2').selectpicker();
    });

    $(document).ready(function(){
      $('.btn-delete').on('click',function(){
          // get data from button edit
          const id      = $(this).data('id');
          $('.id').val(id);  
          $('#delete').modal('show');   
      });
    });       
    // modal delete -------------------------------------------------------------------------------
    $(".modal-delete").on("click", function(){
    $('#delete').modal('show');
    });


    // --------------------------------------------------------------------------------------------    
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