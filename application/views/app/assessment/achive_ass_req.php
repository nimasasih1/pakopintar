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
          <h5 class="text-white op-7 mb-2">Entry Nilai Assessment Request</h5>
        </div>
        <div class="ml-md-auto py-2 py-md-0">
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
                            <h1 >ASSESSMENT REQUEST</h1>
                            <span class="badge badge-primary">PAKO GROUP</span>
                            <hr width="70%">
                        </div>
                        <div class="col-12 mt-3">
                            <form method="POST" enctype="multipart/form-data">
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
                                            <th>START DATE</th>
                                            <th>END DATE</th>
                                            <th>NILAI</th>
                                            <th>VENDOR</th>
                                            <th>KETERANGAN</th>
                                            <th>BUDGET</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=0; foreach($data as $value){ ?>
                                            <tr class="<?php if($value['curr_status'] == 'N'){ echo 'text-danger';} ?>">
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
                                                <?php if($value['curr_status'] == 'Y'){ ?>
                                                <td>
                                                    <?php if($value['start_date'] != ''){ ?>
                                                        <input type="text" name="start_date<?=$no?>" readonly class="text-center form-control" style="min-width: 150px !important;" value="<?= $value['start_date']?>">
                                                    <?php }else{ ?>
													    <input type="text" class="form-control datepicker" autocomplete="off" required name="start_date<?=$no?>" style="min-width: 150px !important;">
                                                    <?php } ?>
												</td>
												<td>
                                                    <?php if($value['end_date'] != ''){ ?>
                                                        <input type="text" readonly class="text-center form-control" name="end_date<?=$no?>" style="min-width: 150px !important;" value="<?= $value['end_date']?>">
                                                    <?php }else{ ?>
                                                        <input type="text" class="form-control datepicker" autocomplete="off" required name="end_date<?=$no?>" style="min-width: 150px !important;">
                                                    <?php } ?>
												</td>
												<td>
													<input type="file" accept=".pdf" class="form-control" name="nilai<?=$no?>" style="min-width: 200px !important;" <?php if($value['flag'] == '' && $value['start_date'] != ''){echo"required";} ?>>
												</td>
                                                <td>
                                                    <?php if($value['vendor'] != ''){ ?>
                                                        <input type="text" readonly name="vendor<?=$no?>" class="text-center form-control" style="min-width: 150px !important;" value="<?= $value['vendor']?>">
                                                    <?php }else{ ?>
                                                    <input type="text" name="vendor<?=$no?>" required class="form-control" autocomplete="off" style="min-width: 200px !important;">
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                    <select name="ket<?= $no ?>" class="form-control" style="min-width: 150px !important;" <?php if($value['flag'] == '' && $value['start_date'] != ''){echo"required";} ?>>
                                                        <option value="" selected>Pilih salah satu</option>
                                                        <option value="Disarankan">Disarankan</option>
                                                        <option value="Tidak Disarankan">Tidak Disarankan</option>
                                                    </select>
                                                </td>
                                                <td>
													<input type="number" class="form-control" autocomplete="off" name="budget<?=$no?>" style="min-width: 150px !important;" <?php if($value['flag'] == '' && $value['start_date'] != ''){echo"required";} ?>>
												</td>
                                                <?php }else{ ?>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <?php } ?>
												<input type="hidden" value="<?= $value['id'] ?>" class="form-control" name="id[]">
                                            </tr>

                                            <?php $no++ ?>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12 text-right">
                            <button class="btn btn-md btn-primary" type="submit">Upload</button>
                            <a href="<?= base_url('app/assessment_req') ?>" class="btn btn-md btn-danger">Kembali</a>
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

    <script type="text/javascript">
        $(function() {
            $('.datepicker').datepicker( {
            format: "yyyy-mm-dd",
            startView: "days", 
            // minViewMode: "months"
            });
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
    </script>

</body>

</html>
