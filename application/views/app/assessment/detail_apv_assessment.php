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
        <!-- <div>
          <h2 class="text-white pb-2 fw-bold">Assessment</h2>
          <h5 class="text-white op-7 mb-2">Manage Assessment Request</h5>
        </div> -->
        <div class="ml-md-auto py-2 py-md-0">
          <!-- <a href="<?= base_url('app/manage_assessment') ?>" class="btn btn-white btn-border btn-round mr-2">
            Manage
            <span class="badge badge-danger">12</span>
          </a> -->
          <!-- <a href="#" class="btn btn-secondary btn-round">Add Customer</a> -->
        </div>
      </div>
    </div>
  </div>

	<div class="container mt--5">
		<div class="page-inner mt--3">

            <div class="card" style="border-radius:15px !important;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 text-center">
                            <h1><b>APPROVAL ASSESSMENT REQUEST</b></h1>
                        </div>
                        <!-- <div class="col-12 text-center">
                            <span class="badge badge-primary">APPROVAL</span>
                        </div> -->
                        <hr width="70%">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-1">
                                    <img src="<?= base_url('assets/img/logo-form.png') ?>" class="img-fluid" alt="logo">  
                                </div>
                                <div class="col">
                                    <tr>
                                        <td>PT.INKOASKU - PT.PAKOAKUINA</td><br>
                                        <td>Jl. Gaya Motor Raya - Sunter II; Jakarta-Indonesia. Telp. 651-1228 Fax. 6507502</td><br>
                                        <td>Jl. Surya Madya III, Kav I-35, Kawasan Industri Suryacipta, Karawang Timur. Jawa Barat Telp : (0267) 440710   Fax : (0267) 440665</td>
                                    </tr>
                                </div>
                            </div>
                        </div>
                        <hr width="90%">
                        <div class="col-12 text-center mt-2">
                          <h2>Assessment <u><?= $data[0]['type'] ?></u></h2>
                        </div>
                        <hr width="90%">
                        <div class="col-12">
                            <table>
                                <tr>
                                    <td>Requester</td>
                                    <td>:</td>
                                    <td><?= $data[0]['requester'] ?></td>
                                </tr>
                                <tr>
                                    <td>Department</td>
                                    <td>:</td>
                                    <td><?= $data[0]['UNIT_NAME'] ?></td>
                                </tr>
                                <tr>
                                    <td>Period (Year)</td>
                                    <td>:</td>
                                    <td><?= $data[0]['period'] ?></td>
                                </tr>
                            </table>
                            <div class="font-weight-bold mt-3">
                                <td><u>PT PAKOAKUINA 2W/PT PAKOAKUINA 4W/INKOASKU</u>
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <form method="POST" action="<?= base_url('app/apv_ass_req/'.$data[0]['next_apv']) ?>">
                            <div class="table-responsive">
                                <table class="table text-center">
                                    <thead class="thead-light text-white">
                                        <tr>
                                            <th>NPK</th>
                                            <th>NAME</th>
                                            <th>JOB AREA</th>
                                            <th>LEVEL</th>
                                            <th>SUB GRADE</th>
                                            <th>POSITION</th>
                                            <th>REASON</th>
                                            <th>PLANNING LEVEL</th>
                                            <th>PLANNING POSITION</th>
                                            <th>BILLING ADDRES</th>
                                            <th>SUB AREA</th>
                                            <th>STATUS</th>
                                            <th>DESC</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=0; foreach($data as $value){ ?>
                                            <tr class="<?= $value['curr_status'] == 'N' ? 'text-danger' : null ?>">
                                                <td><?= $value['npk'] ?></td>
                                                <td><?= $value['name'] ?></td>
                                                <td><?= $value['job_area'] ?></td>
                                                <td><?= $value['level'] ?></td>
                                                <td><?= $value['grade'] ?></td>
                                                <td><?= $value['position'] ?></td>
                                                <td><?= $value['reason'] ?></td>
                                                <td><?= $value['planning_level'] ?></td>
                                                <td><?= $value['planning_position'] ?></td>
                                                <td><?= $value['billing'] ?></td>
                                                <td><?= $value['sub_area'] ?></td>

                                                <?php if($value['curr_status'] == 'N'){ ?>
                                                  <td>
                                                    <i class="fas fa-times text-danger"></i>
                                                    <p><?= $value['curr_status_type'] ?></p>

                                                    <?php if($value['status_hrd'] == 'N'){ ?>
                                                    <input type="hidden" name="status_hrd[]" value="N">
                                                    <?php }else{ ?>
                                                    <input type="hidden" name="status_hrd[]" value="">
                                                    <?php } ?>

                                                    <?php if($value['status_user'] == 'N'){ ?>
                                                    <input type="hidden" name="status_user[]" value="N">
                                                    <?php }else{ ?>
                                                      <input type="hidden" name="status_user[]" value="">
                                                    <?php } ?>
                                                  </td>
                                                <?php }elseif($value['curr_status'] == 'Y'){ ?>
                                                  <td>
                                                    <i class="fas fa-check text-success"></i>
                                                    <?php if($value['status_hrd'] == 'N'){ ?>
                                                    <input type="hidden" name="status_hrd[]" value="N">
                                                    <?php }else{ ?>
                                                    <input type="hidden" name="status_hrd[]" value="">
                                                    <?php } ?>

                                                    <?php if($value['status_user'] == 'Y'){ ?>
                                                    <input type="hidden" name="status_user[]" value="Y">
                                                    <?php }else{ ?>
                                                      <input type="hidden" name="status_user[]" value="">
                                                    <?php } ?>
                                                  </td>
                                                <?php }elseif($value['curr_status'] == ''){ ?>
                                                  <td>
                                                    <div class="custom-control custom-checkbox">
                                                      <input type="checkbox" class="custom-control-input" checked name="status_user[]" id="customCheck<?= $no ?>" onchange="apv(<?= $no ?>)" value="Y">
                                                      <label class="custom-control-label" for="customCheck<?= $no ?>">Approve</label>

                                                      <input type="hidden" name="status_hrd[]" value="">
                                                    </div>
                                                  </td>
                                                <?php } ?>

                                                <?php if($value['curr_desc'] == ''){ ?>
                                                  <td>
                                                    <input type="hidden" name="desc_user[]" id="desc<?= $no ?>" required class="form-control" value="<?= $value['desc_user'] ?>" style="min-width:180px !important;">
                                                    <input type="hidden" class="form-control" name="desc_hrd[]" value="<?= $value['desc_hrd'] ?>">
                                                  </td>
                                                <?php }else{ ?>
                                                  <td>
                                                    <?= $value['curr_desc'] ?>
                                                    <input type="hidden" class="form-control" name="desc_hrd[]" value="<?= $value['desc_hrd'] ?>">
                                                    <input type="hidden" class="form-control" name="desc_user[]" value="<?= $value['desc_user'] ?>">
                                                  </td>
                                                <?php } ?>

                                            </tr>
                                            <input type="hidden" value="<?= $value['id'] ?>" class="form-control" name="id[]">

                                            <?php $no++ ?>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-lg-5">
                        <table class="table text-center">
                          <thead class="thead-light">
                              <tr>
                                  <th><?= $data[0]['atasan1'] ?></th>
                                  
                                  <?php if($data[0]['KJ'] != 'KJ6' && $data[0]['KJ'] != 'KJ7'){ ?>
                                  <th><?= $data[0]['atasan2'] ?></th>
                                  <?php } ?>

                                  <?php if($data[0]['KJ'] != 'KJ5' && $data[0]['KJ'] != 'KJ6' && $data[0]['KJ'] != 'KJ7'){ ?>
                                  <th><?= $data[0]['atasan3'] ?></th>
                                  <?php } ?>
                                  
                                  <th>Ka.Dept HRD</th>
                                  <th>Ka.Div HRD</th>
                              </tr>
                          </thead>
                          <tbody>
                              <tr>
                                  <td>
                                      <?php if($data[0]['status_txn'] >= 2){ ?>
                                          <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                      <?php }elseif($data[0]['status_txn'] == 1){ ?>
                                          <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                      <?php } ?>
                                  </td>

                                  <?php if($data[0]['KJ'] != 'KJ6' && $data[0]['KJ'] != 'KJ7'){ ?>
                                  <td>
                                      <?php if($data[0]['status_txn'] >= 4){ ?> 
                                          <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                      <?php }elseif($data[0]['status_txn'] == 3){ ?>
                                          <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                      <?php } ?>
                                  </td>
                                  <?php } ?>

                                  <?php if($data[0]['KJ'] != 'KJ5' && $data[0]['KJ'] != 'KJ6' && $data[0]['KJ'] != 'KJ7'){ ?>
                                  <td>
                                      <?php if($data[0]['status_txn'] >= 6){ ?> 
                                          <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                      <?php }elseif($data[0]['status_txn'] == 5){ ?>
                                          <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                      <?php } ?>
                                  </td>
                                  <?php } ?>

                                  <td>
                                      <?php if($data[0]['status_txn'] >= 8){ ?> 
                                          <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                      <?php }elseif($data[0]['status_txn'] == 9){ ?>
                                          <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                      <?php } ?>
                                  </td>

                                  <td>
                                      <?php if($data[0]['status_txn'] >= 10){ ?> 
                                          <button disabled class='btn btn-sm btn-success'><i class='fas fa-check'></i></button>
                                      <?php }elseif($data[0]['status_txn'] == 11){ ?>
                                          <button disabled class='btn btn-sm btn-danger'><i class='fas fa-times'></i></button>
                                      <?php } ?>
                                  </td>

                              </tr>
                          </tbody>
                      </table>
                        </div>
                        <div class="col-lg-7 text-right">
                            <button class="btn btn-md btn-success" type="submit">Approve</button>
                            <button #onclick="location.href='<?= base_url('app/reject_ass_req/').($data[0]['status_txn']+1) ?>'"# id="btn-reject" type="button" class="btn btn-md btn-danger">Reject</button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
			
		</div>
	</div>

  <!-- <div class="modal fade" id="modal_detail" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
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
  </div> -->
</div>


<?php $this->load->view('app/base/base_js');  ?>

	<script>
    $(document).ready(function(){
      <?php if($this->session->flashdata('success') != null){ ?>
      swal('<?= $this->session->flashdata('success') ?>','','success');
      <?php }elseif($this->session->flashdata('error') != null){ ?>
      swal('<?= $this->session->flashdata('error') ?>','','error');
      <?php } ?>
    });
	</script>

    <script>
        function apv(no){
          if($('#customCheck'+no).is(":checked")){
            $('#desc'+no).attr('type','hidden');
          }else{
            $('#desc'+no).attr('type','text');
          }
        }

        $('#btn-reject').click(function(){
          location.href="<?= base_url('app/reject_ass_req/'.($data[0]['status_txn']+1).'/'.$data[0]['code_txn']) ?>";
        });
    </script>

</body>

</html>
