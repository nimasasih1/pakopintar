<?php 
	$roles_id 	= $_SESSION['sess_userdata_pakopintar']['roles_id'];
	$roles_name	= $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>
<style type="text/css">

</style>

<div class="main-panel">
  <div style="height:8%;"></div>
  <div class="bg-primary2 pt-4 pb-5">
    <div class="container text-white py-2">
      <div class="d-flex align-items-center">
        <div class="mr-3">
          <h1 class="mb-3 mt-3">IDP Request</h1>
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
        <div class="card-header" style="display: none;">
          <div class="col text-right">
            <a href="<?= base_url('app/idp_form_entry'); ?>">
              <button class="mt-2 btn btn-primary btn-icon-only btn-sm" id="add"><i class="fa fa-plus"></i></button>
            </a>
          </div>
        </div>
        <div class="card-body">

          <div class="row mt-4">
            <div class="col-md-8 mx-auto text-center">
              <span class="badge badge-primary badge-pill">Request</span>
              <h1 class="mt-0"><b>IDP Request</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">
          <div class="row justify-content-center m-0">
            <div class="col-md-10">
              <!-- <form method="POST"> -->
                <h6 class="heading-small text-muted"><b>Data Manpower</b></h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <!-- <form method="GET"> -->
                    <div class="form-group row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">NPK</label>
                      <input type="hidden" name="txt_npk1" id="txt_npk1">
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left"><?=$request_tna[0]['npk']?></label>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">Nama</label>
                      <input type="hidden" name="txt_npk1" id="txt_npk1">
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left"><?=$request_tna[0]['nama']?></label>
                      </div>
                    </div>
                  <!-- </form> -->
                </div>
                <br>
                <h6 class="heading-small text-muted"><b>Informasi Assessment</b></h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <!-- <form method="GET"> -->
                    <div class="table-responsive">
                      <table class="display table table-striped table-hover basic-datatables" >
                        <thead>
                          <tr class="text-center">
                            <th>Competency</th>
                            <th>Periode</th>
                            <th>Min. Score</th>
                            <th>Actual Score</th>
                            <th>Keterangan</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php foreach ($request_tna as $key => $value): ?>
                            <tr>
                              <td><?= $value['competency_name']; ?></td>
                              <td><?= date("F Y",strtotime($value['assignment_taken_date'])); ?></td>
                              <td><?= number_format($value['min_score']); ?></td>
                              <td><?= number_format($value['score']); ?></td>
                              <td class="text-center">
                                <?php  
                                  if($value['status']=="FAIL"){
                                ?>
                                <span class="badge badge-danger badge-pill mt-1" style="font-size:10px;">
                                  <?= $value['status']; ?>
                                </span>
                                <?php
                                  }else{
                                ?>
                                <span class="badge badge-success badge-pill mt-1" style="font-size:10px;">
                                  <?= $value['status']; ?>
                                </span>
                                <?php
                                  }
                                ?>
                              </td>
                            </tr>  
                          <?php endforeach; ?>
                        </tbody>
                      </table>
                    </div>  
                  <!-- </form> -->
                </div>
                <br>
                <h6 class="heading-small text-muted"><b>Informasi IDP</b></h6>
                <hr class="mt-2 mb-2">
                <div class="table-responsive">
                  <div class="form-group row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">Strengths</label>
                    <input type="hidden" name="txt_npk1" id="txt_npk1">
                  </div>
                  <table class="display table table-striped table-hover basic-datatables" >
                    <thead>
                      <tr class="text-center">
                        <th>No. </th>
                        <th>Competency</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php  
                        $i=1;
                        foreach ($request_tna as $key => $value) {
                          if($value['status']!="FAIL"){
                      ?>
                      <tr>
                          <td><?=$i?></td>
                          <td><?= $value['competency_name']; ?></td>
                        </tr>  
                      <?php
                            $i++;
                          }
                        }
                      ?>
                    </tbody>
                  </table>
                </div> 
                <br>
                <hr class="mt-2 mb-2">
                <div class="table-responsive">
                  <div class="form-group row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">Area of Developments</label>
                    <input type="hidden" name="txt_npk1" id="txt_npk1">
                  </div>
                  <table class="display table table-striped table-hover basic-datatables" >
                    <thead>
                      <tr class="text-center">
                        <th>Area of Development</th>
                        <th>Metode Development</th>
                        <th>Detail Aktivitas</th>
                        <th>Due Date</th>
                        <th>Target Achievement</th>
                        <th>Review</th>
                        <th>Result</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php  
                        $counter = 0;
                        foreach ($request_tna_fail as $key => $value) {                          
                          $counter++;
                      ?>
                      <tr>
                          <td><?= $value['area_of_development']; ?></td>
                          <td><?= $value['metode_development']." ".$value['metode_development_others']; ?></td>
                          <td><?= $value['detail_aktivitas_development']; ?></td>
                          <td><?= $value['due_date']; ?></td>
                          <td><?= $value['target_achievement']; ?></td>
                          <td><?= $value['review']; ?></td>
                          <td><?= $value['result']; ?></td>
                        </tr>  
                      <?php
                        }
                      ?>
                    </tbody>
                  </table>
                </div>
                <div class="table-responsive mt-4">
                  <div class="col text-right mr-2">
                    <a href="<?=base_url('admin/progress_idp1')?>" class="btn btn-primary btn-sm">Kembali</a>
                    <?php  
                      if($counter==0){
                    ?>
                    <a href="<?=base_url('app/progress_idp1_req/').$request_tna[0]['kode_request']."/".$request_tna[0]['npk']?>" class="btn btn-success btn-sm">Ajukan IDP</a>
                    <?php
                      }
                    ?>
                  </div>
                </div>
              </form>
            </div>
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
                <h6 class="heading-small text-muted"><b>Rencana Manpower</b></h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <!-- <form method="GET"> -->
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">LIST EMPLOYEE</label>
                      <input type="hidden" name="txt_npk1" id="txt_npk1">
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <textarea readonly="" class="form-control" id="select-trainer" name="select-trainer" rows="5" style="height: 100%;"></textarea>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">JENIS PENGEMBANGAN</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <select class="form-control selectpicker" name="classtipe" id="classtipe" required disabled="">
                          <option value="">Pilih salah satu</option>
                          <option value="TRAINING">TRAINING</option>
                          <option value="REFRESHMENT">REFRESHMENT</option>
                          <option value="PROJECT">PROJECT</option>
                          <option value="MENTORING">MENTORING</option>
                          <option value="BENCHMARK">BENCHMARK</option>
                        </select>
                      </div>
                    </div>
                  <!-- </form> -->
                </div>

                <h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <!-- <form method="GET"> -->
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Kategori</label>
                      <div class="col-lg-3 col-md-3 col-sm-3">
                        <select class="form-control categoryclass" name="txt_categoryclass" id="categoryclassmain">
                          <option value="">Pilih salah satu</option>
                          <option value="1">BASIC MENTALITY</option>
                          <option value="2">LEADERSHIP</option>
                          <option value="3">TECHNICAL SKILL</option>
                        </select>
                      </div>
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Proses Pengembangan</label>
                      <div class="col-lg-3 col-md-3 col-sm-3">
                        <select class="form-control dev_process" name="txt_process" id="dev_process">
                          <option value="">Pilih salah satu</option>
                          <option value="INTERNAL">INTERNAL</option>
                          <option value="EKSTERNAL">EKSTERNAL</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Judul Pengembangan</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <select class="form-control recomenclass" name="txt_classname" id="recomenclassmain">
                        </select>
                        <div id="lainnya" style="display:none">
                          <div class="form-group">
                            <textarea class="form-control text-default" cols="30" rows="5" autocomplete="off" name="otherclass"></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Mulai</label>
                      <div class="col-lg-3 col-md-3 col-sm-3">
                        <input class="form-control datepicker text-default" placeholder="Select date" name="start_date" autocomplete="off">
                      </div>
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Selesai</label>
                      <div class="col-lg-3 col-md-3 col-sm-3">
                        <input class="form-control datepicker text-default" placeholder="Select date" name="end_date" autocomplete="off">                       
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Lokasi</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input class="form-control text-default"  placeholder="Lokasi" name="txt_lokasi" id="txt_lokasi" >
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar Belakang<br> Diadakannya Pelatihan</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <textarea class="form-control text-default" id="txt_latar_belakang" name="txt_latar_belakang" rows="5" style="height: 100%;" placeholder="Latar Belakang"></textarea>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan Pelatihan</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <textarea class="form-control text-default" id="txt_tujuan_pelatihan" name="txt_tujuan_pelatihan" rows="5" style="height: 100%;" placeholder="Tujuan Pelatihan"></textarea>
                      </div>
                    </div>
                  <!-- </form> -->
                </div>
                <h6 class="heading-small text-muted"><b>Data Trainer</b></h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <!-- <form method="GET"> -->
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Penyelenggara</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="text" name="txt_penyelenggara" id="txt_penyelenggara" class="form-control text-default">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Instruktur</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="text" name="txt_trainer" id="txt_trainer" class="form-control text-default">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Biaya Training</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="number" name="txt_biaya" id="txt_biaya" class="form-control text-default">
                      </div>
                    </div>
                  <!-- </form> -->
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

  
<?php $this->load->view('admin/base/base_js');  ?>

  <script type="text/javascript">
    $(document).ready(function() {
        $('#basic-datatables').DataTable();    
    });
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
