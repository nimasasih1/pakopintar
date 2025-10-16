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
                    <a href="<?=base_url('app/progress_idp1')?>" class="btn btn-primary btn-sm">Kembali</a>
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
  <div class="modal fade" id="modal_na" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">IDP Request</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

          <div class="modal-body">

            <div class="row mt-4">
              <div class="col-md-8 mx-auto text-center">
                <span class="badge badge-primary badge-pill">Pengajuan</span>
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
                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">LIST EMPLOYEE</label>
                    <input type="hidden" name="txt_npk1" id="txt_npk1">
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <textarea disabled="" class="form-control" id="list_employee" rows="5" style="height: 100%;"></textarea>
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">List Kompetensi</label>
                    <input type="hidden" name="txt_competency1" id="txt_competency1">
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <textarea disabled="" class="form-control" id="list_competency" rows="5" style="height: 100%;"></textarea>
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 text-left">Periode</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input disabled="" class="form-control text-default" placeholder="Select date" id="start_date1" name="start_date1" autocomplete="off">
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

<?php $this->load->view('app/base/base_js');  ?>

  <script type="text/javascript">

    function showdetail(id){
      $('#modal_na').modal('toggle');
      $('#modal_na').modal('show');
      // $('#myModal').modal('hide');

      $.ajax({
        type : "POST",
        url  : "<?= base_url('app/idp_form_detail'); ?>",
        dataType : "JSON",
        data : {id : id},  
        success: function(result){
          console.log(result);
          var text_nama = '';
          var text_nama_temp = result.nama.split(",");
          if(text_nama_temp.length>1){
            for(i=0;i<text_nama_temp.length;i++){
              text_nama+=(i+1)+'. '+text_nama_temp[i]+'\n';
              // alert(text_nama_temp[i]);
            }
          }else{
            text_nama = '1. '+result.nama;
          }

          var text_competency = '';
          var text_competency_temp = result.competency.split(",");
          if(text_competency_temp.length>1){
            for(i=0;i<text_competency_temp.length;i++){
              text_competency+=(i+1)+'. '+text_competency_temp[i]+'\n';
              // alert(text_nama_temp[i]);
            }
          }else{
            text_competency = '1. '+result.competency;
          }
          $('#list_employee').text(text_nama);
          $('#list_competency').text(text_competency);
          $('#start_date1').val(result.period);
          // $('#kategori').val(result.class_category);
          // $('#proses_pengembangan').val(result.type_process);
          // $('#judulpengembangan').val(result.class_name);
          // if(result.class_name=='lainnya'){
          //   $('#judulpengembangan').val(result.other_class);
          // }
          // $('#tglmulai').val(result.tglmulai);
          // $('#tglselesai').val(result.tglselesai);
          // $('#lokasi').val(result.lokasi);
          // $('#latbel').text(result.latar_belakang);
          // $('#tujpel').text(result.tujuan);
          // $('#matpel').text(result.materi);
          // $('#penyelenggara').val(result.penyelenggara);
          // $('#instruktur').val(result.trainer);
          // $('#biaya').val(result.biaya);
        }
      });  
    }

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


    $('#tb-kelas').DataTable({});
    $('.basic-datatables').DataTable();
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
      $('#npk').on('input',function(){
          var npk = $(this).val();
          $.ajax({
            type : "GET",
            url  : "<?= base_url('app/fetch_employee_data'); ?>",
            dataType : "JSON",
            data : {key : npk},  
              success: function(result){
                $('#nama').val(result.nama);
                $('#nama').attr('readonly', true);
              }
          });          
      });
    });    
  </script>   

  <script type="text/javascript">
    $(document).ready(function(){
      $('.categoryclass').on('change',function(){
        var key=$(this).val();
        console.log(key);
        $.ajax({
          type : "POST",
          url  : "<?php echo base_url('app/get_class')?>",
          dataType : "JSON",
          data : {key : key},
          cache:false,
          success: function(data){
            console.log(data);

            var $recomenclass = $('.recomenclass');
            $recomenclass.empty();
            for (var i = 0; i < data.length; i++) {
              $recomenclass.append("<option id='"+data[i].id+"' value='"+data[i].class_name+"'>"+data[i].class_name+"</option>");
            }
            $recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
            $recomenclass.change();

          }
        });
      });
    })
  </script>

  <script type="text/javascript">
    $(document).ready(function(){
      $('.recomenclass').on('change',function(){
        var key = $(this).val();
        console.log(key);
        
        if(key == "lainnya"){
          document.getElementById('lainnya').style.display = 'block'; 
        }
        
      });
    })
  </script>  


  <script>
    $(document).ready(function () {
      $("#addrow").on("click", function () {
          var newRow = $("<tr>");
          var cols = "";
          cols += '<td><hr><div class="row"><div class="col-md-6"><div class="form-group"><label class="form-control-label text-default" for="input-country">KATEGORI</label><select class="form-control categoryclass" name="categoryclass[]" id="categoryclass"><option value="">Pilih salah satu</option><option value="1">BASIC MENTALITY</option><option value="2">LEADERSHIP</option><option value="3">TECHNICAL SKILL</option></select></div></div><div class="col-md-6"><div class="form-group"><label class="form-control-label text-default" for="input-country">PROSES PENGEMBANGAN</label><select class="form-control" name="type_process[]"><option value="">Pilih salah satu</option><option value="INTERNAL">INTERNAL</option><option value="EKSTERNAL">EKSTERNAL</option></select></div></div><div class="col-md-12"><div class="form-group"><label class="form-control-label text-default" for="input-address" >JUDUL PENGEMBANGAN</label><select class="form-control recomenclass" name="classname[]" id="recomenclass"></select></div><div id="lainnya" style="display:none"><div class="form-group"><textarea class="form-control text-default" cols="30" rows="5" autocomplete="off" required name="otherclass"></textarea></div></div></div></td>';
          cols += '<td class="text-center"><input type="button" class="ibtnDel btn btn-sm btn-icon-only btn-danger"  value="&times;"></td>';
          newRow.append(cols);
          $("table.order-list").append(newRow);
          counter++;
          //============= Setelah di append, di initialiasasi lagi
          $('.selectpicker1').selectpicker();
      });

      $("table.order-list").on("click", ".ibtnDel", function (event) {
          $(this).closest("tr").remove();       
          counter -= 1
      });
    });        
  </script>

  <script>
    $(document).ready(function(){
			// TRAINER
			$("#select-trainer").select2({
			    tags: [],
			    // multiple: true,
			    // tokenSeparators: [',', ' '],
			    minimumInputLength: 2,
			    minimumResultsForSearch: 10,
			    ajax: {
			        url: "<?= base_url('admin/get_request_list_employee') ?>",
			        dataType: "json",
			        type: "GET",
			        data: function (params) {

			            var queryParameters = {
			                nama: params.term
			            }
			            console.log(queryParameters);
			            return queryParameters;
			        },
			        processResults: function (data) {
			            return {
			                results: $.map(data, function (item) {
			                    return {
			                        text: item.nama,
			                        // slug: item.nama,
			                        id: item.npk
			                    }
			                })
			            };
			        }
			    }
			});      
    })
  </script>


</body>

</html>
