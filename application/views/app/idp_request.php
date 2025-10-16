<?php 
	$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
	$roles_type = $_SESSION['sess_userdata_pakopintar']['roles_type'];
?>

<?php $this->load->view('app/base/header');  ?>

<style type="text/css">

</style>

<div class="main-panel">
	<div style="height:8%;"></div>
	<div class="bg-primary2 pt-4 pb-5">
		<div class="container text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3 mt-3">Assessment Request</h1>
					<!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
				</div>
				<!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">

      <div class="card">
        <div class="card-body">

          <div class="row mt-4">
            <div class="col-md-8 mx-auto text-center">
              <span class="badge badge-primary badge-pill">Approval</span>
              <h1 class="mt-0"><b>Competency Assessment</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">  
          <?php $role_id =  $sess_userdata_pakopintar['npk']; ?>
          <div class="table-responsive">
            <table id="basic-datatables" class="table table-striped table-hover" >
              <thead>
                <tr class="text-center">
                  <th>NPK</th> 
                  <th>Nama</th>
                  <th>Comptency</th>
                  <th>Periode</th>
                  <th>Status</th>
                  <td></td>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($request_tna as $key => $value): ?>
                  <tr>
                    <td><?= str_replace(",", "<br><br>", $value['npk']); ?></td>
                    <td><?= str_replace(",", "<br><br>", $value['nama']); ?></td>
                    <td><?= str_replace(",", "<br>", $value['competency']); ?></td>
                    <!-- <td><?= $value['start_date']; ?> s/d <?= $value['end_date']; ?></td> -->
                    <td><?= $value['period']; ?></td>
                    <td class="text-center">
                      <span class="badge badge-success badge-pill mt-1" style="font-size:10px;">
                        <?= $value['status']; ?>
                      </span>
                    </td>
                    <td width="15%" class="text-center">
                      <!-- <button class="btn btn-sm btn-outline-primary modal-show" data-id="<?= $value['id']; ?>"><b>Detail</b></button> -->
                      <a href="<?= base_url('app/app_idp/apv/'.$value['id'].'') ?>">
                        <button class="btn btn-sm btn-success btn-icon-only"><i class="fas fa-check"></i></button>
                      </a>
                      <a href="<?= base_url('app/app_idp/re/'.$value['id'].'') ?>">
                        <button class="btn btn-sm btn-danger btn-icon-only"><i class="fas fa-times"></i></button>
                      </a>
                    </td>
                  </tr>  
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>          

        </div>
      </div>
			
		</div>
	</div>
</div>

  <div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-labelledby="modal-detail" aria-hidden="true">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLabel">Request TNA</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<form method="POST">
					<div class="modal-body">

            <div class="row mt-4">
              <div class="col-md-8 mx-auto text-center">
                <span class="badge badge-primary badge-pill">Pengajuan</span>
                <h1 class="mt-0"><b>TRAINING NEED ANALYZES</b></h1>
                <h5 class="mt-0"><b>PAKO GROUP</b></h5>
              </div>
            </div>         
            
            <hr style="width:30%">  
							
            <div class="row justify-content-center m-0">
              <div class="col-md-10">
                <h6 class="heading-small text-muted"><b>RENCANA MAN POWER</b></h6>
                <hr class="mt-2 mb-2">
                <div class="pl-5">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="input-city">NPK</label>
                        <input type="text" id="npk" class="form-control text-default" value="" readonly>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="input-country">NAMA</label>
                        <input type="text" id="nama" class="form-control text-default" readonly>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="input-country">JENIS PENGEMBANGAN</label>
                        <input type="text" id="classtipe" class="form-control text-default" readonly>
                      </div>
                    </div> 
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="input-country">KATEGORI</label>
                        <input type="text" id="categoryclass" class="form-control text-default" readonly>
                      </div>
                    </div>                                                            
                  </div>
                </div>
              </div>

              <div class="col-md-10">
                <h6 class="heading-small text-muted"><b>INFORMASI TAMBAHAN</b></h6>
                <hr class="mt-2 mb-2">
                <div class="pl-5">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="exampleDatepicker">JADWAL PENGEMBANGAN</label>
                        <div class="input-group input-group-merge">
                        <input type="text" id="start_date" class="form-control text-default" min="1" max="20" readonly>
                          <div class="input-group-append">
                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="input-country">PROSES PENGEMBANGAN</label>
                        <input type="text" id="type_process" class="form-control text-default" min="1" max="20" readonly>
                      </div>
                    </div> 
                    <div class="col-md-12">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="input-address" >NAMA TRAINING</label>
                        <textarea class="form-control text-default" cols="30" rows="5" autocomplete="off" readonly id="caption"></textarea>
                      </div>
                    </div>                                                                  
                  </div>
                </div>
              </div>                
            </div>

					</div>
					<div class="modal-footer border-0">
						<button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
					</div>
				</form>

			</div>
		</div>
	</div>

  
<?php $this->load->view('app/base/base_js');  ?>

  <script type="text/javascript">
    $('#tb-kelas').DataTable({});
    $('#basic-datatables').DataTable();
  </script>

	<script>
	$(document).ready(function(){
		$("#add").click(function(){
			$("#add-tna").modal();
      $('.datepicker').datepicker();
			$('.select-modal').select2({
				theme: "bootstrap",
			});			
		});
	});
	</script>

  <script>
    $(document).ready(function() {
      $(".modal-show").on("click", function(){
          const get_id      = $(this).data('id');  
          $.ajax({
            type : "GET",
            url  : "<?= base_url('app/fetch_detail_tna'); ?>",
            dataType : "JSON",
            data : {key : get_id},  
              success: function(result){
                console.log(result);

                $('#npk').val(result.npk);
                $('#nama').val(result.nama);
                $('#classtipe').val(result.class_tipe);
                $('#categoryclass').val(result.class_category);
                $('#start_date').val(result.start_date);
                $('#type_process').val(result.type_process);
                $('#caption').html(result.class_name);
              }
          });          
          $('#modal-detail').modal('show');
      });
    });    
  </script>  

</body>

</html>
