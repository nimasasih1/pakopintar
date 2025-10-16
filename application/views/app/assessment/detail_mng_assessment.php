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
          <h5 class="text-white op-7 mb-2">Manage Assessment Request</h5>
        </div>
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
                            <h1>ASSESSMENT REQUEST</h1>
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
                            <h2><b>APPROVAL</b></h2>
                        </div>
                        <hr width="90%">
                        <div class="col-12">
                            <table>
                                <tr>
                                    <td>Pemohon</td>
                                    <td>:</td>
                                    <td><?= $data[0]['requester'] ?></td>
                                </tr>
                                <tr>
                                    <td>Departement</td>
                                    <td>:</td>
                                    <td><?= $data[0]['UNIT_NAME'] ?></td>
                                </tr>
                                <tr>
                                    <td>Periode (Tahun)</td>
                                    <td>:</td>
                                    <td><?= $data[0]['period'] ?></td>
                                </tr>
                            </table>
                            <div class="font-weight-bold mt-3">
                                <td><u>PT PAKOAKUINA 2W/PT PAKOAKUINA 4W/INKOASKU</u>
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <form method="POST">
                            <div class="table-responsive">
                                <table class="table text-center">
                                    <thead class="thead-light text-white">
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
                                            <th>SUB AREA</th>
                                            <th>STATUS</th>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no=0; foreach($data as $value){ ?>
                                            <tr>
                                                <td><?= $value['npk'] ?></td>
                                                <td><?= $value['name'] ?></td>
                                                <td><?= $value['type'] ?></td>
                                                <td><?= $value['job_area'] ?></td>
                                                <td><?= $value['level'] ?></td>
                                                <td>
                                                  <?= $value['grade'] ?>
                                                  <!-- <select name="grade<?= $no ?>" required class="text-center form-control" id="grade">
                                                    <?php foreach($list_grade as $grade){ ?>
                                                      <option <?= ($value['grade'] == $grade['GRADE']) ? 'selected' : null ?> value="<?= $grade['GRADE'] ?>"><?= $grade['GRADE'] ?></option>
                                                    <?php } ?>
                                                  </select> -->
                                                </td>
                                                <td><?= $value['position'] ?></td>
                                                <td><?= $value['reason'] ?></td>
                                                <td>
                                                  <select name="kj<?= $no ?>" required class="text-center form-control" id="kj">
                                                    <?php foreach($list_kj as $kj){ ?>
                                                      <option <?= ($value['planning_level'] == $kj['KJ']) ? 'selected' : null ?> value="<?= $kj['KJ'] ?>"><?= $kj['KJ'] ?></option>
                                                    <?php } ?>
                                                  </select>
                                                  <!-- <?= $value['planning_level'] ?> -->
                                                </td>
                                                <td><?= $value['planning_position'] ?></td>
                                                <td><?= $value['billing'] ?></td>
                                                <td><?= $value['sub_area'] ?></td>
                                                <td id="td_apv<?= $no ?>">
                                                  <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input" name="status<?=$no?>" id="customCheck<?= $no ?>" onchange="apv(<?= $no ?>)" value="Y">
                                                    <label class="custom-control-label" for="customCheck<?= $no ?>">Approve</label>
                                                  </div>
                                                  <!-- <button type="button" class="btn btn-sm btn-rounded btn-outline-success" onclick="apv('apv',<?= $no ?>)" title="approve"><i class="fas fa-check"></i></button>
                                                  <button type="button" class="btn btn-sm btn-rounded btn-outline-danger" onclick="apv('reject',<?= $no ?>)" title="reject"><i class="fas fa-times"></i></button> -->
                                                </td>
                                                <td id="td_desc<?=$no?>">
                                                    <input type="text" name="desc<?=$no?>" id="desc<?= $no ?>" required class="form-control" style="min-width:180px !important;">
                                                </td>
                                            </tr>
                                            <!-- <input type="text" class="form-control" id="status<?= $no ?>" name="status[]"> -->
                                            <input type="hidden" value="<?= $value['id'] ?>" class="form-control" name="id[]">

                                            <?php $no++ ?>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12 text-right">
                            <button class="btn btn-md btn-success" type="submit">Selesai</button>
                            <a href="<?= base_url('app/manage_assessment') ?>" class="btn btn-md btn-danger">Kembali</a>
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
    </script>

</body>

</html>
