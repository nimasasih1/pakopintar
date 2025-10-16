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
          <h1 class="mb-3 mt-3">Laporan Aktivitas Training</h1>
          <!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
        </div>
        <div class="ml-auto mr-4"><!-- 
          <a href="<?= base_url('admin/tna_request'); ?>" class="btn btn-primary btn-round mr-2">Approval</a>
          <a href="<?= base_url('admin/tna_monitoring'); ?>" class="btn btn-white btn-round mr-2">Monitoring</a>
          <a href="<?= base_url('admin/tna_calendar'); ?>" class="btn btn-white btn-round">Calendar</a> -->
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
              <span class="badge badge-primary badge-pill"></span>
              <h1 class="mt-0"><b>Laporan Aktivitas Training</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">  

          <div class="table-responsive">
            <table id="basic-datatables" class="table table-striped table-hover" >
              <thead>
                <tr class="text-center">
                  <!-- <th>NPK</th> -->
                  <!-- <th>Pemohon</th>
                  <th>Departemen</th>
                  <th>Nama Peserta</th> -->
                  <th>Dibuat Oleh</th>
                  <th>Nama Training</th>
                  <th>Agenda</th>
                  <th style="width: 20%;">#</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($request_tna as $key => $value){ ?>
                  <tr>
                    <!-- <td><?= $value['requester_name']; ?></td>
                    <td><?= $value['requester_dept']; ?></td>
                    <td>
                      <?php  
                        $nama_temp = explode("<br>", $value['nama']);
                        for($i=0;$i<count($nama_temp);$i++){
                          echo ($i+1).". ".$nama_temp[$i]."<br>";
                        }
                      ?>
                    </td> -->
                    <td><?=$value['create_by']?></td>
                    <td><?=$value['nama_training']?></td>
                    <td><?=$value['tgl_training']?></td>
                    <td class="text-center">
                      <a href="<?=base_url('app/export_pdf_laporan_training_act/').$value['id']?>" title="Lihat Laporan" class="btn btn-primary btn-sm" target="_blank"><i class="fas fa-eye"></i></a>
                      <?php  
                        if($value['lampiran']!=''){
                      ?>
                      <a href="<?=base_url()."/uploads/report_attachment/".$value['lampiran']?>" title="Lihat Lampiran" class="btn btn-primary btn-sm" target="_blank"><i class="fas fa-eye"></i></a>
                      <?php
                        }
                      ?>
                      <a href="<?=base_url('app/tna_act_report_app_act/')."2/".$value['id']?>" title="Approve" class="btn btn-success btn-sm"><i class="fas fa-check"></i></a>
                      <a href="<?=base_url('app/tna_act_report_app_act/')."3/".$value['id']?>" title="Reject" class="btn btn-danger btn-sm"><i class="fas fa-times"></i></a>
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
</div>

<div class="modal fade" id="modal_na" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">TNA Report</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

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
                <form method="POST">
                  <h6 class="heading-small text-muted"><b>Rencana Manpower</b></h6>
                  <hr class="mt-2 mb-2">

                  <div class="pl-5">
                    <!-- <form method="GET"> -->
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">LIST EMPLOYEE</label>
                        <input type="hidden" name="txt_npk1" id="txt_npk1">
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <textarea class="form-control" id="nama" name="nama" rows="5" style="height: 100%;" disabled=""></textarea>
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">JENIS PENGEMBANGAN</label>
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <input type="text" name="jenis_pengembangan" id="jenis_pengembangan" class="form-control" disabled="">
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
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <input type="text" name="kategori" id="kategori" class="form-control" disabled="">
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Proses Pengembangan</label>
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <input type="text" name="proses_pengembangan" id="proses_pengembangan" class="form-control" disabled="">
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Judul Pengembangan</label>
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <input type="text" name="judulpengembangan" id="judulpengembangan" class="form-control" disabled="">
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Mulai</label>
                        <div class="col-lg-3 col-md-3 col-sm-3">
                          <input type="text" name="tglmulai" id="tglmulai" class="form-control" disabled="">
                        </div>
                        <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Selesai</label>
                        <div class="col-lg-3 col-md-3 col-sm-3">
                          <input type="text" name="tglselesai" id="tglselesai" class="form-control" disabled="">
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Lokasi</label>
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <input type="text" name="lokasi" id="lokasi" class="form-control" disabled="">
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar Belakang<br> Diadakannya Pelatihan</label>
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <textarea class="form-control" id="latbel" name="latbel" rows="5" style="height: 100%;" disabled=""></textarea>
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan Pelatihan</label>
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <textarea class="form-control" id="tujpel" name="tujpel" rows="5" style="height: 100%;" disabled=""></textarea>
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Materi Pelatihan</label>
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <textarea class="form-control" id="matpel" name="matpel" rows="5" style="height: 100%;" disabled=""></textarea>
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
                          <input type="text" name="penyelenggara" id="penyelenggara" class="form-control" disabled="">
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Instruktur</label>
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <input type="text" name="instruktur" id="instruktur" class="form-control" disabled="">
                        </div>
                      </div>
                      <div class="form-group form-show-validation row ">
                        <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Biaya Training</label>
                        <div class="col-lg-9 col-md-9 col-sm-8">
                          <input type="text" name="biaya" id="biaya" class="form-control" disabled="">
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

      </div>
    </div>
  </div>

<div class="modal fade" id="detail_na" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">ADD TNA</h5>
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
                    <!-- 
                    <div class="col-md-12">
                    <select id="select-trainer" class="form-control " name="opt-trainer" required>
                      <option selected disabled=""></option>
                    </select>                    
                  </div> -->
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="input-city">NPK</label>
                      <input type="number" name="npk" id="npk" class="form-control text-default" value="">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="input-country">NAMA</label>
                      <input type="text" name="nama" id="nama" class="form-control text-default" min="1" max="20">
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="input-country">JENIS PENGEMBANGAN</label>
                      <select class="form-control" name="classtipe">
                        <option value="">Pilih salah satu</option>
                        <option value="TRAINING">TRAINING</option>
                        <option value="REFRESHMENT">REFRESHMENT</option>
                        <option value="PROJECT">PROJECT</option>
                        <option value="MENTORING">MENTORING</option>
                        <option value="BENCHMARK">BENCHMARK</option>
                      </select>
                    </div>
                  </div>         



                  <!-- khusus untuk hrd  -->

                    <!-- <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="input-country">KOMPETENSI</label>
                        <input type="text" name="competence" class="form-control text-default" min="1" max="20">
                      </div>
                    </div>   -->

                  </div>
                </div>
              </div>

              <div class="col-md-10">
               <hr class="mt-2 mb-3">

               <div class="row">
                <div class="col-6"><h6 class="heading-small text-muted"><b>INFORMASI TAMBAHAN</b></h6></div>
                <div class="col-6 text-right"><a href="#" id="addrow"><i class="fa fa-plus"></i></a></div>
              </div>

              <hr class="mt-2 mb-2">

              <div class="pl-5">

                <div class="table-responsive">
                  <table id="myTable" class="order-list table-flush" width="100%">
                    <thead class="thead-light">
                      <tr>
                        <td>
                          <div class="row">
                            <div class="col-md-6">
                              <div class="form-group">
                                <label class="form-control-label text-default" for="input-country">KATEGORI</label>
                                <select class="form-control categoryclass" name="categoryclass" id="categoryclassmain">
                                  <option value="">Pilih salah satu</option>
                                  <option value="1">BASIC MENTALITY</option>
                                  <option value="2">LEADERSHIP</option>
                                  <option value="3">TECHNICAL SKILL</option>
                                </select>
                              </div>
                            </div>                     
                            <div class="col-md-6">
                              <div class="form-group">
                                <label class="form-control-label text-default" for="input-country">PROSES PENGEMBANGAN</label>
                                <select class="form-control" name="type_processmain">
                                  <option value="">Pilih salah satu</option>
                                  <option value="INTERNAL">INTERNAL</option>
                                  <option value="EKSTERNAL">EKSTERNAL</option>
                                </select>
                              </div>
                            </div>    
                            <div class="col-md-12">
                              <div class="form-group">
                                <label class="form-control-label text-default" for="input-address" >JUDUL PENGEMBANGAN</label>
                                <select class="form-control recomenclass" name="classname" id="recomenclassmain">
                                </select>         
                              </div>
                              <div id="lainnya" style="display:none">
                                <div class="form-group">
                                  <textarea class="form-control text-default" cols="30" rows="5" autocomplete="off" required name="otherclass"></textarea>
                                </div>
                              </div>
                            </div>  
                          </div>                            
                        </td>
                        <td></td>
                      </tr>
                      <tr>
                        <td></td>
                        <td class="text-center" width="10%">
                          <center><a class="deleteRow"></a></center>
                        </td>                    
                      </tr>
                    </thead>
                    <tbody>
                    </table>
                  </div>

                  <div class="row">    

                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="exampleDatepicker">TANGGAL MULAI</label>
                        <div class="input-group input-group-merge">
                          <input class="form-control datepicker text-default" data-date-format="yyyy-mm-dd" placeholder="Select date" name="start_date" autocomplete="off" required>
                          <div class="input-group-append">
                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="form-control-label text-default" for="exampleDatepicker">TANGGAL SELESAI</label>
                        <div class="input-group input-group-merge">
                          <input class="form-control datepicker text-default" data-date-format="yyyy-mm-dd" placeholder="Select date" name="end_date" autocomplete="off" required>
                          <div class="input-group-append">
                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                          </div>
                        </div>
                      </div>
                    </div>                                                                                   
                  </div>
                </div>
              </div>                
            </div>

          </div>
          <div class="modal-footer border-0">
            <button type="submit" id="addRowButton" class="btn btn-primary">Buat</button>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
          </div>
        </form>

      </div>
    </div>
  </div>

  
<?php $this->load->view('app/base/base_js');  ?>

  <script type="text/javascript">
    function showdetail(id){
      $('#modal_na').modal('toggle');
      $('#modal_na').modal('show');
      // $('#myModal').modal('hide');

      $('#nama').text('');
      $('#jenis_pengembangan').val('');
      $('#kategori').val('');
      $('#proses_pengembangan').val('');
      $('#judulpengembangan').val('');
      $('#tglmulai').val('');
      $('#tglselesai').val('');
      $('#lokasi').val('');
      $('#latbel').text('');
      $('#tujpel').text('');
      $('#matpel').text('');
      $('#penyelenggara').val('');
      $('#instruktur').val('');
      $('#biaya').val(0);

      $.ajax({
        type : "POST",
        url  : "<?= base_url('app/tna_form_detail'); ?>",
        dataType : "JSON",
        data : {id : id},  
        success: function(result){
          console.log(result);
          var text_nama = '';
          var text_nama_temp = result.nama_karyawan.split(",");
          if(text_nama_temp.length>1){
            for(i=0;i<text_nama_temp.length;i++){
              text_nama+=(i+1)+'. '+text_nama_temp[i]+'\n';
              // alert(text_nama_temp[i]);
            }
          }else{
            text_nama = '1. '+result.nama;
          }
          $('#nama').text(text_nama);
          $('#jenis_pengembangan').val(result.class_tipe);
          $('#kategori').val(result.class_category);
          $('#proses_pengembangan').val(result.type_process);
          $('#judulpengembangan').val(result.class_name);
          if(result.class_name=='lainnya'){
            $('#judulpengembangan').val(result.other_class);
          }
          $('#tglmulai').val(result.tglmulai);
          $('#tglselesai').val(result.tglselesai);
          $('#lokasi').val(result.lokasi);
          $('#latbel').text(result.latar_belakang);
          $('#tujpel').text(result.tujuan);
          $('#matpel').text(result.materi);
          $('#penyelenggara').val(result.penyelenggara);
          $('#instruktur').val(result.trainer);
          $('#biaya').val(result.biaya);
        }
      });  
    }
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
