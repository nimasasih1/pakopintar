<?php 
	$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
	$roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
  #tableresult table{
    border: 1px solid;
    border-collapse: collapse;
  }
</style>

<div class="main-panel">
	<div style="height:8%;"></div>
	<div class="panel-header bg-primary-gradient">
    <div class="page-inner py-5">
      <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
        <div>
          <h2 class="text-white pb-2 fw-bold">Assessment</h2>
          <h5 class="text-white op-7 mb-2">Assessment Request Employee</h5>
        </div>
        <div class="ml-md-auto py-2 py-md-0">
          <!-- <?php if($sess_userdata_pakopintar['UNIT'] == 'STMO'){ ?>
          <a href="<?= base_url('app/manage_assessment') ?>" class="btn btn-white btn-border btn-round mr-2">
            Manage
            <?php if(count($list_manage) > 0) { ?>
            <span class="badge badge-danger"><?= count($list_manage) ?></span>
            <?php } ?>
          </a>
          <?php } ?> -->
        </div>
      </div>
    </div>
  </div>

	<div class="container mt--5">
		<div class="page-inner mt--3">

    <div class="card">
        <div class="card-header">
          <div class="row">
            <div class="col-lg-6">
              <ul class="nav nav-pills nav-secondary nav-pills-no-bd" id="pills-tab-without-border" role="tablist">
              <?php if($sess_userdata_pakopintar['UNIT'] != 'UTMO'){ ?>
                <li class="nav-item">
                  <a class="nav-link <?= ($sess_userdata_pakopintar['UNIT'] != 'UTMO') ? 'active' : null ?>" id="pills-home-tab-nobd" data-toggle="pill" href="#pills-home-nobd" role="tab" aria-controls="pills-home-nobd" aria-selected="true">Form</a>
                </li>
              <?php }
              if($sess_userdata_pakopintar['UNIT'] == 'STMO' || $sess_userdata_pakopintar['UNIT'] == 'UTMO'){ ?>
                <li class="nav-item">
                  <a class="nav-link <?= ($sess_userdata_pakopintar['UNIT'] == 'UTMO') ? 'active' : null ?>" id="pills-profile-tab-nobd" data-toggle="pill" href="#pills-profile-nobd" role="tab" aria-controls="pills-profile-nobd" aria-selected="false">
                    Manage
                    <?php if(count($list_manage) > 0) { ?>
                      <span class="badge badge-danger"><?= count($list_manage) ?></span>
                    <?php } ?>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" id="pills-contact-tab-nobd" data-toggle="pill" href="#pills-contact-nobd" role="tab" aria-controls="pills-contact-nobd" aria-selected="false">Monitoring</a>
                </li>
              <?php } ?>
              </ul>
            </div>
            <div class="col text-right">
              <?php if($sess_userdata_pakopintar['UNIT'] != 'UTMO'){ ?>
              <a href="<?= base_url('app/assessment_req_entry'); ?>" class="mt-2 btn btn-primary btn-icon-only btn-sm">
                <i class="fa fa-plus"></i>
              </a>
              <?php } ?>
            </div>
          </div>
        </div>

        <div class="card-body">
          <div class="tab-content mt-2 mb-3" id="pills-without-border-tabContent">
            <div class="tab-pane fade <?= ($sess_userdata_pakopintar['UNIT'] != 'UTMO') ? 'show active' : null ?>" id="pills-home-nobd" role="tabpanel" aria-labelledby="pills-home-tab-nobd">
              <div class="row">
                <div class="col-md-8 mx-auto text-center">
                  <span class="badge badge-primary badge-pill">PAKO GROUP</span>
                  <h1 class="mt-0"><b>Assessment Request</b></h1>
                  <!-- <h5 class="mt-0"><b>PAKO GROUP</b></h5> -->
                </div>
              </div>
    
              <hr style="width:30%">  
    
              <div class="table-responsive">
                <table class="display table table-striped text-center">
                  <thead class="thead-light">
                    <tr>
                      <th>NO</th> 
                      <th>NAME</th>
                      <th>DEPT</th>
                      <th>PESERTA</th>
                      <th>TGL PENGAJUAN</th>
                      <th>STATUS</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no=1; foreach($list_request as $value){ ?>
                    <tr>
                      <td><?= $no++ ?></td>
                      <td><?= $value['NAME'] ?></td>
                      <td><?= $value['UNIT_NAME'] ?></td>
                      <td><?= $value['employee'] ?></td>
                      <td><?= $value['create_date'] ?></td>
                      <td><span class="badge badge-info"><?= $value['desc_status'] ?></span></td>
                      <td>
                        <button class="btn btn-detail btn-sm btn-rounded btn-outline-primary" data-code="<?= $value['code_txn'] ?>" title="Lihat detail"><i class="fas fa-eye"></i></button>
                      </td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="tab-pane fade <?= ($sess_userdata_pakopintar['UNIT'] == 'UTMO') ? 'show active' : null ?>" id="pills-profile-nobd" role="tabpanel" aria-labelledby="pills-profile-tab-nobd">
              <div class="row">
                <div class="col-md-8 mx-auto text-center">
                    <span class="badge badge-primary badge-pill">APPROVAL</span>
                    <h1 class="mt-0"><b>Assessment Management</b></h1>
                    <h5 class="mt-0"><b>PAKO GROUP</b></h5>
                </div>
              </div>

              <hr style="width:30%">  

              <div class="table-responsive">
                  <table class="display table table-striped text-center">
                      <thead class="thead-light">
                        <tr>
                          <th>NO</th> 
                          <th>NAME</th>
                          <th>DEPT</th>
                          <th>PESERTA</th>
                          <th>TGL PENGAJUAN</th>
                          <th>STATUS</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php $no=1; foreach($list_manage as $value){ ?>
                        <tr>
                          <td><?= $no++ ?></td>
                          <td><?= $value['NAME'] ?></td>
                          <td><?= $value['UNIT_NAME'] ?></td>
                          <td><?= $value['employee'] ?></td>
                          <td><?= $value['create_date'] ?></td>
                          <td><span class="badge badge-info"><?= $value['desc_status'] ?></span></td>
                          <td>
                            <button class="btn btn-detail-manage btn-sm btn-rounded btn-outline-primary" data-code="<?= MD5($value['code_txn']) ?>" data-status="<?= $value['status_txn'] ?>" title="Lihat detail"><i class="fas fa-eye"></i></button>
                          </td>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                </div>
            </div>
            <div class="tab-pane fade" id="pills-contact-nobd" role="tabpanel" aria-labelledby="pills-contact-tab-nobd">
              <div class="row">
                <div class="col-md-8 mx-auto text-center">
                    <span class="badge badge-primary badge-pill">List</span>
                    <h1 class="mt-0"><b>Monitoring Assessment</b></h1>
                    <h5 class="mt-0"><b>PAKO GROUP</b></h5>
                </div>
              </div>

              <hr style="width:30%">  

              <div class="table-responsive">
                  <table class="table text-center" id="tb-monitoring">
                      <thead class="thead-light">
                        <tr>
                          <th>NO</th> 
                          <th>NAME</th>
                          <th>DEPT</th>
                          <th>PESERTA</th>
                          <th>TGL PENGAJUAN</th>
                          <th>STATUS</th>
                          <th>ATASAN</th>
                          <th>#</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php $no=1; foreach($list_monitoring as $value){ ?>
                        <tr>
                          <td><?= $no++ ?></td>
                          <td><?= $value['NAME'] ?></td>
                          <td><?= $value['UNIT_NAME'] ?></td>
                          <td><?= $value['employee'] ?></td>
                          <td><?= $value['create_date'] ?></td>
                          <td><span class="badge badge-info"><?= $value['desc_status'] ?></span></td>
                          <td>
                            <?= $value['apv'] ?>
                          </td>
                          <td>
                            <button class="btn btn-detail-hrd btn-sm btn-rounded btn-outline-primary" data-code="<?= $value['code_txn'] ?>" title="Lihat detail"><i class="fas fa-eye"></i></button>
                          </td>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                </div>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="modal_detail" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-body">
              <div class="row">
                <div class="col-md-8 mx-auto text-center">
                  <span class="badge badge-success badge-pill">List Employee</span>
                  <h1 class="mt-0"><b>Assessment</b></h1>
                  <h5 class="mt-0"><b>PAKO GROUP</b></h5>
                  <hr>
                </div>
                <div class="col-12">
                  <div class="table-responsive">
                    <table class="table table-striped text-center" style="width:100%;">
                      <thead class="thead-light">
                        <tr>
                          <th>NPK</th>
                          <th>NAME</th>
                          <th>TYPE</th>
                          <th>JOB AREA</th>
                          <th>LEVEL</th>
                          <th>SUB GRADE</th>
                          <th>POSITION</th>
                          <th>REASON</th>
                          <th>PLANNING LEVEL</th>
                          <th>PLANNING POSITION</th>
                          <th>BILLING ADDRES</th>
                          <th>NO WA</th>
                          <th>EMAIL</th>
                          <th>SUB AREA</th>
                          <th>STATUS</th>
                          <th>DESC</th>
                          <th>START DATE</th>
                          <th>END DATE</th>
                          <th>VENDOR</th>
                          <th>KETERANGAN</th>
                          <th>NILAI</th>
                        </tr>
                      </thead>
                      <tbody id="tb_detail"></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer border-0">
              <button type="button" class="btn btn-danger btn-sm btn-rounded" data-dismiss="modal">Tutup</button>
            </div>
      
          </div>
        </div>
      </div>

      <div class="modal fade" id="modal_detail_hrd" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-body">
              <div class="row">
                <div class="col-md-8 mx-auto text-center">
                  <span class="badge badge-success badge-pill">List Employee</span>
                  <h1 class="mt-0"><b>Assessment</b></h1>
                  <h5 class="mt-0"><b>PAKO GROUP</b></h5>
                  <hr>
                </div>
                <div class="col-12">
                  <div class="table-responsive">
                    <table class="table table-striped text-center" style="width:100%;">
                      <thead class="thead-light">
                        <tr>
                          <th>NPK</th>
                          <th>NAME</th>
                          <th>TYPE</th>
                          <th>JOB AREA</th>
                          <th>LEVEL</th>
                          <th>SUB GRADE</th>
                          <th>POSITION</th>
                          <th>REASON</th>
                          <th>PLANNING LEVEL</th>
                          <th>PLANNING POSITION</th>
                          <th>BILLING ADDRES</th>
                          <th>NO WA</th>
                          <th>EMAIL</th>
                          <th>SUB AREA</th>
                          <th>STATUS</th>
                          <th>DESC</th>
                          <th>START DATE</th>
                          <th>END DATE</th>
                          <th>VENDOR</th>
                          <th>KETERANGAN</th>
                          <th>NILAI</th>
                          <th>BUDGET</th>
                        </tr>
                      </thead>
                      <tbody id="tb_detail_hrd"></tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer border-0">
              <button type="button" class="btn btn-danger btn-sm btn-rounded" data-dismiss="modal">Tutup</button>
            </div>
      
          </div>
        </div>
      </div>

    </div>
  </div>


<?php $this->load->view('app/base/base_js');  ?>

	<script>
    $(document).ready(function(){

      <?php if($this->session->flashdata('success') != null){ ?>
      swal('<?= $this->session->flashdata('success') ?>','','success');
      <?php }elseif($this->session->flashdata('error') != null){ ?>
      swal('<?= $this->session->flashdata('error') ?>','','error');
      <?php } ?>

      $('#tb-monitoring').DataTable({})

      $('.btn-detail').click(function(){
        var code_txn = $(this).attr('data-code');
        $.ajax({
          url: "<?= base_url('app/get_detail_form_ass/') ?>"+code_txn,
          dataType: "JSON",
          success: function(result){
            // console.log(result);
            var content='';
            for(var i = 0; i < result.length; i++){
              var npk 			    = result[i]['npk'];
              var name 			    = result[i]['name'];
              var job_area 		  = result[i]['job_area'];
              var level 			  = result[i]['level'];
              var grade 			  = result[i]['grade'];
              var position 		  = result[i]['position'];
              var planning_level 	= result[i]['planning_level'];
              var billing_addres 	= result[i]['billing'];
              var sub_area 		  = result[i]['sub_area'];
              var reason			  = result[i]['reason'];
              var planning_position = result[i]['planning_position'];
              var no_wa         = result[i]['no_wa'];
              var email         = result[i]['email'];
              var desc          = result[i]['curr_desc'];
              var status_class  = result[i]['status_class'];
              var icon_class    = result[i]['icon_class'];
              var type_ass      = result[i]['type'];
              var start_date    = result[i]['start_date'];
              var end_date      = result[i]['end_date'];
              var nilai         = result[i]['nilai'];
              var status_form   = result[i]['curr_status_form'];
              var vendor        = result[i]['vendor'];
              var keterangan    = result[i]['keterangan'];

              if(result[i]['curr_status'] == 'Y'){
                if(result[i]['nilai'] != null){
                  content+="<tr class='"+status_class+"'> <td>"+npk+"</td> <td>"+name+"</td> <td>"+type_ass+"</td> <td>"+job_area+"</td> <td>"+level+"</td> <td>"+grade+"</td> <td>"+position+"</td> <td>"+reason+"</td> <td>"+planning_level+"</td> <td>"+planning_position+"</td> <td>"+billing_addres+"</td> <td>"+no_wa+"</td> <td>"+email+"</td> <td>"+sub_area+"</td> <td><i class='"+icon_class+"'></i></td> <td>"+desc+"</td> <td>"+start_date+"</td> <td>"+end_date+"</td> <td>"+vendor+"</td> <td>"+keterangan+"</td> <td><a class='btn btn-sm btn-outline-primary btn-rounded' target='_blank' href='<?= base_url('uploads/assessment/') ?>"+nilai+"'>Lihat</a></td> </tr>";
                }else{
                  content+="<tr class='"+status_class+"'> <td>"+npk+"</td> <td>"+name+"</td> <td>"+type_ass+"</td> <td>"+job_area+"</td> <td>"+level+"</td> <td>"+grade+"</td> <td>"+position+"</td> <td>"+reason+"</td> <td>"+planning_level+"</td> <td>"+planning_position+"</td> <td>"+billing_addres+"</td> <td>"+no_wa+"</td> <td>"+email+"</td> <td>"+sub_area+"</td> <td><i class='"+icon_class+"'></i></td> <td>"+desc+"</td> <td>"+start_date+"</td> <td>"+end_date+"</td> <td>"+vendor+"</td> <td>"+keterangan+"</td> <td><small>Waiting Upload</small></td> </tr>";
                }
              }else{
                content+="<tr class='"+status_class+"'> <td>"+npk+"</td> <td>"+name+"</td> <td>"+type_ass+"</td> <td>"+job_area+"</td> <td>"+level+"</td> <td>"+grade+"</td> <td>"+position+"</td> <td>"+reason+"</td> <td>"+planning_level+"</td> <td>"+planning_position+"</td> <td>"+billing_addres+"</td> <td>"+no_wa+"</td> <td>"+email+"</td> <td>"+sub_area+"</td> <td><i class='"+icon_class+"'></i><p>"+status_form+"</p></td> <td>"+desc+"</td> <td>-</td> <td>-</td> <td>-</td> <td>-</td> <td>-</td> </tr>";
              }
            }
            $('#tb_detail').html(content);
            $('#modal_detail').modal('show');
          }
        });
      });

      // HRD
      $('.btn-detail-hrd').click(function(){
        var code_txn = $(this).attr('data-code');
        $.ajax({
          url: "<?= base_url('app/get_detail_form_ass/') ?>"+code_txn,
          dataType: "JSON",
          success: function(result){
            console.log(result);
            var content='';
            for(var i = 0; i < result.length; i++){
              var npk 			    = result[i]['npk'];
              var name 			    = result[i]['name'];
              var job_area 		  = result[i]['job_area'];
              var level 			  = result[i]['level'];
              var grade 			  = result[i]['grade'];
              var position 		  = result[i]['position'];
              var planning_level 	= result[i]['planning_level'];
              var billing_addres 	= result[i]['billing'];
              var sub_area 		  = result[i]['sub_area'];
              var reason			  = result[i]['reason'];
              var planning_position = result[i]['planning_position'];
              var no_wa         = result[i]['no_wa'];
              var email         = result[i]['email'];
              var desc          = result[i]['curr_desc'];
              var status_class  = result[i]['status_class'];
              var icon_class    = result[i]['icon_class'];
              var type_ass      = result[i]['type'];
              var start_date    = result[i]['start_date'];
              var end_date      = result[i]['end_date'];
              var nilai         = result[i]['nilai'];
              var status_form   = result[i]['curr_status_form'];
              var vendor        = result[i]['vendor'];
              var keterangan    = result[i]['keterangan'];
              var budget        = result[i]['budget'];

              if(result[i]['curr_status'] == 'Y'){
                if(result[i]['nilai'] != null){
                  content+="<tr class='"+status_class+"'> <td>"+npk+"</td> <td>"+name+"</td> <td>"+type_ass+"</td> <td>"+job_area+"</td> <td>"+level+"</td> <td>"+grade+"</td> <td>"+position+"</td> <td>"+reason+"</td> <td>"+planning_level+"</td> <td>"+planning_position+"</td> <td>"+billing_addres+"</td> <td>"+no_wa+"</td> <td>"+email+"</td> <td>"+sub_area+"</td> <td><i class='"+icon_class+"'></i></td> <td>"+desc+"</td> <td>"+start_date+"</td> <td>"+end_date+"</td> <td>"+vendor+"</td> <td>"+keterangan+"</td> <td><a class='btn btn-sm btn-outline-primary btn-rounded' target='_blank' href='<?= base_url('uploads/assessment/') ?>"+nilai+"'>Lihat</a></td> <td>"+budget+"</td> </tr>";
                }else{
                  content+="<tr class='"+status_class+"'> <td>"+npk+"</td> <td>"+name+"</td> <td>"+type_ass+"</td> <td>"+job_area+"</td> <td>"+level+"</td> <td>"+grade+"</td> <td>"+position+"</td> <td>"+reason+"</td> <td>"+planning_level+"</td> <td>"+planning_position+"</td> <td>"+billing_addres+"</td> <td>"+no_wa+"</td> <td>"+email+"</td> <td>"+sub_area+"</td> <td><i class='"+icon_class+"'></i></td> <td>"+desc+"</td> <td>"+start_date+"</td> <td>"+end_date+"</td> <td>"+vendor+"</td> <td>"+keterangan+"</td> <td><small>Waiting Upload</small></td> <td>-</td> </tr>";
                }
              }else{
                content+="<tr class='"+status_class+"'> <td>"+npk+"</td> <td>"+name+"</td> <td>"+type_ass+"</td> <td>"+job_area+"</td> <td>"+level+"</td> <td>"+grade+"</td> <td>"+position+"</td> <td>"+reason+"</td> <td>"+planning_level+"</td> <td>"+planning_position+"</td> <td>"+billing_addres+"</td> <td>"+no_wa+"</td> <td>"+email+"</td> <td>"+sub_area+"</td> <td><i class='"+icon_class+"'></i><p>"+status_form+"</p></td> <td>"+desc+"</td> <td>-</td> <td>-</td> <td>-</td> <td>-</td> <td>-</td> <td>-</td> </tr>";
              }
            }
            $('#tb_detail_hrd').html(content);
            $('#modal_detail_hrd').modal('show');
          }
        });
      });

      $('.btn-detail-manage').click(function(){
        var code_txn = $(this).attr('data-code');
        var status_txn = $(this).attr('data-status');
        // alert(status_txn);
        if(status_txn == '12'){
          location.href="<?= base_url('app/achive_ass_req/') ?>"+code_txn;
        }else if(status_txn == ''){
          location.href="<?= base_url('app/get_detail_mng_ass/') ?>"+code_txn;
        }
      });
    });
	</script>

</body>

</html>
