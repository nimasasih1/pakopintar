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
					<h1 class="mb-3 mt-3">Request IDP</h1>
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
              <h1 class="mt-0"><b>Request IDP</b></h1>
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
                      <input type="hidden" name="npk_emp" id="npk_emp" value="<?=$npk_emp?>">
                      <input type="hidden" name="kode_request" id="kode_request" value="<?=$kode_request?>">
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left"><?=$request_tna[0]['npk']?></label>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">Nama</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left"><?=$request_tna[0]['nama']?></label>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">Proyeksi Karir</label>
                      <div class="col-lg-4 col-md-4 col-sm-4">
                        <select class="form-control" id="spgr" name="spgr">
                          <option value="SPC">Spesialis</option>
                          <option value="GNR">Generalis</option>
                        </select>
                      </div>
                      <div class="col-lg-4 col-md-4 col-sm-4">
                        <select class="form-control" id="pos" name="pos">
                          <?php  
                            foreach ($list_proyeksi_karir as $key => $value) {
                              echo "<option value='".$value['kode_transaksi']."'>".$value['name']."</option>";
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">Promosi Terakhir</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="text" name="promosi_terakhir" id="promosi_terakhir" class="form-control" placeholder="Promosi Terakhir">
                      </div>
                    </div>
                  <!-- </form> -->
                </div>
                <br>
                <h6 class="heading-small text-muted"><b>Informasi Assessment</b></h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <?php  
                    $id_comp = 1;
                    $id_comp_all = "";
                    foreach ($request_tna as $key => $value) {
                      if($value['status']=="FAIL"){
                        // print_r($value);
                        $id_comp = $value['id'];
                        $id_comp_all .= $value['id']."|||";
                  ?>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">Area of Development : </label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left"><?=$value['competency_name']?></label>
                    </div>
                  </div>
                  <input type="hidden" id="active_<?=$id_comp?>" value="1">
                  <input type="hidden" id="counter_<?=$id_comp?>" value="1">
                  <input type="hidden" id="kode_competency_<?=$id_comp?>" value="<?=$value['kode_competency']?>">
                  <div id="form_<?=$id_comp?>_1">
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">Metode Development : </label>
                      <div class="col-lg-4 col-md-4 col-sm-4">
                        <select class="form-control" id="metode_development_<?=$id_comp?>_1" onchange="show_other(<?=$id_comp?>,1);">
                        <?php  
                          foreach ($list_metode_development as $key => $value1) {
                            echo "<option value='".$value1['kode_transaksi']."'>".$value1['name']."</option>";
                          }
                        ?>
                        </select>
                      </div>
                      <div class="col-lg-4 col-md-4 col-sm-4" id="othersdiv_<?=$id_comp?>_1" style="display: none;">
                        <input type="text" id="others_<?=$id_comp?>_1" class="form-control" placeholder="Other">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Detail Aktivitas Development : </label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <textarea class="form-control" id="detail_aktivitas_<?=$id_comp?>_1" rows="5" style="height: 100%;"></textarea>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Due Date : </label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="date" id="duedate<?=$id_comp?>_1" class="form-control" placeholder="Due Date">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Target Achievement : </label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="text" id="target_achievement_<?=$id_comp?>_1" class="form-control" placeholder="Target Achievement">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Review : </label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="text" id="review_<?=$id_comp?>_1" class="form-control" placeholder="Review">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Result : </label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="text" id="result_<?=$id_comp?>_1" class="form-control" placeholder="Result">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row " style="text-align: right;">
                      <div class="col-lg-12"><button class="btn btn-danger btn-sm" onclick="hapus_row(<?=$id_comp?>,1);">Hapus Data</button></div>
                    </div>
                  </div>
                  <hr>
                  <div class="form-group form-show-validation row " style="text-align: right;">
                    <div class="col-lg-12"><button class="btn btn-secondary btn-sm" onclick="tambah_data(<?=$id_comp?>)">Tambah Data</button></div>
                  </div>
                  <?php
                      }
                    }
                    $id_comp++;
                  ?>
                </div>
                <input type="hidden" name="id_comp_all" id="id_comp_all" value="<?=$id_comp_all?>">
                <br>
                <div class="table-responsive mt-4">
                  <div class="col text-right mr-2">
                    <a href="<?=base_url('app/progress_idp1')?>" class="btn btn-primary btn-sm">Kembali</a>
                    <!-- <a href="<?=base_url('app/progress_idp1_req/').$request_tna[0]['kode_request']."/".$request_tna[0]['npk']?>" class="btn btn-success btn-sm">Ajukan IDP</a> -->
                    <button class="btn btn-primary btn-sm" onclick="savedata();">Ajukan IDP</button>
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

    function show_other(competency,index){
      if($('#metode_development_'+competency+'_'+index+' option:selected').val()=='MD010'){
        $('#othersdiv_'+competency+'_'+index).show();
      }else{
        $('#othersdiv_'+competency+'_'+index).hide();
      }
    }

    function hapus_row(competency,index){
      var active = parseInt($('#active_'+competency).val());
      // alert($('#active_'+competency).val());

      if(active==1){
        alert('Minimal terdapat 1 data');
      }else{
        active = active - 1;
        $('#active_'+competency).val(active);
        $('#form_'+competency+'_'+index).empty();
      }

    }

    function tambah_data(competency){
      var counter = parseInt($('#counter_'+competency).val())+1;
      var active = parseInt($('#active_'+competency).val())+1;

      $('#active_'+competency).val(parseInt(active));
      $('#counter_'+competency).val(parseInt(counter));

      var content = '<div id="form_'+competency+'_'+counter+'">';
      content+='<div class="form-group form-show-validation row "><label for="name" class="col-lg-3 col-md-3 col-sm-4 text-left">Metode Development : </label><div class="col-lg-4 col-md-4 col-sm-4"><select class="form-control" id="metode_development_'+competency+'_'+counter+'" onchange="show_other('+competency+','+counter+');"></select></div><div class="col-lg-4 col-md-4 col-sm-4" id="othersdiv_'+competency+'_'+counter+'" style="display: none;"><input type="text" id="others_'+competency+'_'+counter+'" class="form-control" placeholder="Other"></div></div>'

      content+='<div class="form-group form-show-validation row "><label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Detail Aktivitas Development : </label><div class="col-lg-9 col-md-9 col-sm-8"><textarea class="form-control" id="detail_aktivitas_'+competency+'_'+counter+'" rows="5" style="height: 100%;"></textarea></div></div>';

      content+='<div class="form-group form-show-validation row "><label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Due Date : </label><div class="col-lg-9 col-md-9 col-sm-8"><input type="date" id="duedate'+competency+'_'+counter+'" class="form-control" placeholder="Due Date"></div></div><div class="form-group form-show-validation row "><label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Target Achievement : </label><div class="col-lg-9 col-md-9 col-sm-8"><input type="text" id="target_achievement_'+competency+'_'+counter+'" class="form-control" placeholder="Target Achievement"></div></div><div class="form-group form-show-validation row "><label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Review : </label><div class="col-lg-9 col-md-9 col-sm-8"><input type="text" id="review_'+competency+'_'+counter+'" class="form-control" placeholder="Review"></div></div><div class="form-group form-show-validation row "><label for="name" class="col-lg-3 col-md-3 col-sm-4 " style="text-align: justify-all;">Result : </label><div class="col-lg-9 col-md-9 col-sm-8"><input type="text" id="result_'+competency+'_'+counter+'" class="form-control" placeholder="Result"></div></div>';

      content+="<div class='form-group form-show-validation row ' style='text-align: right;'><div class='col-lg-12'><button class='btn btn-danger btn-sm' onclick='hapus_row("+competency+","+counter+");'>Hapus Data</button></div></div>"
      content+='<hr></div>';

      $('#form_'+competency+'_'+(counter-1)).after(content);
      // alert(content);

      $.ajax({
        type: "POST",
        url: "<?php echo base_url('app/get_metode_development')?>",
        dataType: "JSON",
        data: {
         
        },
        cache: false,
        success: function (data) {
          console.log(data);
          var $recomenclass = $('#metode_development_'+competency+'_'+counter);
          $recomenclass.empty();
          $recomenclass.append("<option value='-'>Pilih Salah satu</option>");
          for (var i = 0; i < data.length; i++) {
            $recomenclass.append("<option value='" + data[i].kode_transaksi + "'>" +
                data[i].name + "</option>");
          }
          $recomenclass.change();
        }
      });
    }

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
        }
      });  
    }

    $('#tb-kelas').DataTable({});
    $('#basic-datatables').DataTable();

    $(document).ready(function(){
      $("#add").click(function(){
        $("#add-tna").modal();
        $('.datepicker').datepicker();
        $('.select-modal').select2({
          theme: "bootstrap",
        });			
      });
    });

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

    $(document).ready(function(){
      $('.recomenclass').on('change',function(){
        var key = $(this).val();
        console.log(key);
        
        if(key == "lainnya"){
          document.getElementById('lainnya').style.display = 'block'; 
        }
        
      });
    })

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

    function savedata(){
      var temp_comp = $('#id_comp_all').val().split("|||");

      var data = '';
      var error = 0;
      for(i=0;i<(temp_comp.length)-1;i++){  
        // console.log(temp_comp[i]);
        var length_temp = $('#counter_'+temp_comp[i]).val();      
        for(j=1;j<=length_temp;j++){
          console.log('sini');
          data+=  $('#kode_competency_'+temp_comp[i]).val()+'||||'+
                  $('#metode_development_'+temp_comp[i]+'_'+j+' option:selected').val()+'||||'+
                  $('#others_'+temp_comp[i]+'_'+j+'').val()+'||||'+
                  $('#detail_aktivitas_'+temp_comp[i]+'_'+j+'').val()+'||||'+
                  $('#duedate'+temp_comp[i]+'_'+j+'').val()+'||||'+
                  $('#target_achievement_'+temp_comp[i]+'_'+j+'').val()+'||||'+
                  $('#review_'+temp_comp[i]+'_'+j+'').val()+'||||'+
                  $('#result_'+temp_comp[i]+'_'+j+'').val()+'&&&&';
        }
      }

      if(error>0){
        alert('masih terdapat data yang kosong');
      }else{
        $.ajax({
          type: "POST",
          url: "<?php echo base_url('app/progress_idp1_req_save')?>",
          data: {
           data:data,
           proyeksi: $('#spgr option:selected').val(),
           posisi: $('#pos option:selected').val(),
           promosi_terakhir: $('#promosi_terakhir').val(),
           npk_emp: $('#npk_emp').val(),
           kode_request: $('#kode_request').val(),
          },
          success: function (data) {
            console.log(data);
            location.reload();
            // window.location.href = "<?=base_url('app/progress_idp1')?>";
          }
        });
      }

      console.log(data);
    }
  </script>


</body>

</html>
