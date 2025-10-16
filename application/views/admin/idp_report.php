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
					<h1 class="mb-3 mt-3">Assessment Report</h1>
					<!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
				</div>
				<div class="ml-auto mr-4">
          <!-- <a href="<?= base_url('admin/tna_request'); ?>" class="btn btn-primary btn-round mr-2">Approval TNA</a>
					<a href="<?= base_url('admin/tna_monitoring'); ?>" class="btn btn-white btn-round mr-2">Monitoring TNA</a>
					<a href="<?= base_url('admin/tna_calendar'); ?>" class="btn btn-white btn-round">Calendar TNA</a> -->
				</div>
			</div>
		</div>
	</div>

	<div class="container mt--5">
		<div class="page-inner mt--3">

      <div class="card">
        <div class="card-body">

          <div class="row mt-4">
            <div class="col-md-8 mx-auto text-center">
              <span class="badge badge-primary badge-pill">Report</span>
              <h1 class="mt-0"><b>Competency Assessment Result</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">  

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
                <?php 
                  if(count($request_tna)>0){
                  foreach ($request_tna as $key => $value): ?>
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
                    <td class="text-center">
                      <button class="btn btn-success btn-sm" onclick="showresult(<?=$value['id']?>);" title="Show Result"><i class="fas fa-trophy"></i></button>
                    </td>
                  </tr>  
                <?php endforeach; } ?>
              </tbody>
            </table>
          </div>          

        </div>
      </div>
			
		</div>
	</div>
</div>

<div class="modal fade" id="modal_result" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel"></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

          <div class="modal-body">

            <div class="row mt-4">
              <div class="col-md-8 mx-auto text-center">
                <span class="badge badge-success badge-pill">Hasil Assignment</span>
                <h1 class="mt-0"><b>Individual Development Plan</b></h1>
                <h5 class="mt-0"><b>PAKO GROUP</b></h5>
              </div>
            </div>

            <!-- <hr style="width:30%"> -->

            <div class="row justify-content-center m-0">
              <div class="col-md-10">
                <h6 class="heading-small text-muted"><b></b></h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <div class="form-group form-show-validation row ">
                    <div class="col-md-12">
                      <table style="width: 100%;" id="tableresult">
                        <thead>
                          <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Materi</th>
                            <th>Score</th>
                            <th>Keterangan</th>
                          </tr>
                        </thead>
                        <tbody></tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <div class="modal-footer border-0">
            <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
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
    function showresult(id){
      $('#modal_result').modal('toggle');
      $('#modal_result').modal('show');
      // $('#myModal').modal('hide');

      $.ajax({
        type : "POST",
        url  : "<?= base_url('app/idp_form_detail2'); ?>",
        dataType : "JSON",
        data : {id : id},  
        success: function(result){
          console.log(result);
          $("#tableresult tbody").empty();
          for(i=0;i<result.length;i++){
            $("#tableresult tbody").append('<tr><td>'+(i+1)+'</td><td>'+result[i].nama+'</td><td>'+result[i].competency_name+'</td><td>'+result[i].scorenya+'</td><td>'+result[i].hasilnya+'</td></tr>');
            // $("#tableresult tbody").append('<tr><td>'+(i+1)+'</td><td>'+(i+1)+'</td><td>'+(i+1)+'</td><td>'+(i+1)+'</td><td>'+(i+1)+'</td></tr>');
          }

          // var text_nama = '';
          // var text_nama_temp = result.nama.split(",");
          // if(text_nama_temp.length>1){
          //   for(i=0;i<text_nama_temp.length;i++){
          //     text_nama+=(i+1)+'. '+text_nama_temp[i]+'\n';
          //     // alert(text_nama_temp[i]);
          //   }
          // }else{
          //   text_nama = '1. '+result.nama;
          // }

          // var text_competency = '';
          // var text_competency_temp = result.competency.split(",");
          // if(text_competency_temp.length>1){
          //   for(i=0;i<text_competency_temp.length;i++){
          //     text_competency+=(i+1)+'. '+text_competency_temp[i]+'\n';
          //     // alert(text_nama_temp[i]);
          //   }
          // }else{
          //   text_competency = '1. '+result.competency;
          // }
          // $('#list_employee').text(text_nama);
          // $('#list_competency').text(text_competency);
          // $('#start_date1').val(result.period);
        }
      });  
    }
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
