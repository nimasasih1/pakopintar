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

      <div class="card">
        <div class="card-body">

          <div class="row">
            <div class="col-md-8 mx-auto text-center">
              <span class="badge badge-primary badge-pill">List</span>
              <h1 class="mt-0"><b>Manage Assessment</b></h1>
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
                  <th>ATASAN</th>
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
                  <td><?= $value['apv'] ?></td>
                  <td>
                    <button class="btn btn-detail btn-sm btn-rounded btn-outline-primary" data-code="<?= MD5($value['code_txn']) ?>" title="Lihat detail"><i class="fas fa-eye"></i></button>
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

      $('.btn-detail').click(function(){
        var code_txn = $(this).attr('data-code');

        location.href="<?= base_url('app/get_detail_mng_ass/') ?>"+code_txn;
        // $.ajax({
        //   url: "<?= base_url('app/get_detail_form_ass/') ?>"+code_txn,
        //   dataType: "JSON",
        //   success: function(result){
        //     // console.log(result);
        //     var content='';
        //     for(var i = 0; i < result.length; i++){
        //       var npk 			    = result[i]['npk'];
        //       var name 			    = result[i]['name'];
        //       var job_area 		  = result[i]['job_area'];
        //       var level 			  = result[i]['level'];
        //       var grade 			  = result[i]['grade'];
        //       var position 		  = result[i]['position'];
        //       var planning_level 	= result[i]['planning_level'];
        //       var billing_addres 	= result[i]['billing'];
        //       var sub_area 		  = result[i]['sub_area'];
        //       var reason			  = result[i]['reason'];
        //       var planning_position = result[i]['planning_position'];
        //       var no_wa         = result[i]['no_wa'];
        //       var email         = result[i]['email'];

        //       content+="<tr> <td>"+npk+"</td> <td>"+name+"</td> <td>"+job_area+"</td> <td>"+level+"</td> <td>"+grade+"</td> <td>"+position+"</td> <td>"+reason+"</td> <td>"+planning_level+"</td> <td>"+planning_position+"</td> <td>"+billing_addres+"</td> <td>"+no_wa+"</td> <td>"+email+"</td> <td>"+sub_area+"</td> <td></td> </tr>";
        //     }
        //     $('#tb_detail').html(content);
        //   }
        // });

        $('#modal_detail').modal('show');
      });
    });
	</script>

</body>

</html>
