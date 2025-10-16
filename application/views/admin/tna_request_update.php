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
					<h1 class="mb-3 mt-3">TNA Request Update</h1>
					<!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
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
              <span class="badge badge-primary badge-pill">Pengajuan</span>
              <h1 class="mt-0"><b>TNA (Form Permintaan Training)</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">

          <div class="row justify-content-center m-0">
            <div class="col-md-10">
              <form method="POST">
                <?php  
                  $nama_temp = explode(",", $data_update->nama_karyawan);
                  $npk_temp = explode(",", $data_update->npk_karyawan);
                ?>
                <h6 class="heading-small text-muted"><b>Rencana Manpower</b></h6>
                <hr class="mt-2 mb-2">
                <div class="pl-5">
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">LIST EMPLOYEE</label>
                      <input type="hidden" name="txt_npk1" id="txt_npk1" value="<?=$data_update->npk_karyawan?>">
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <select id="select-trainer" class="form-control" name="select-trainer" required multiple="" onchange="savenpk();">
                          <?php  
                            for($i=0;$i<count($nama_temp);$i++){
                              // echo ($i+1).". ".$nama_temp[$i]."<br>";
                              echo "<option selected value='".$npk_temp[$i]."'>".$nama_temp[$i]."</option>";
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">JENIS PENGEMBANGAN</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <?php  
                          $jenis_pengembangan = array("TRAINING","REFRESHMENT","PROJECT","MENTORING","BENCHMARK");
                        ?>
                        <select class="form-control selectpicker" name="classtipe" id="classtipe">
                          <?php  
                            for($i=0;$i<count($jenis_pengembangan);$i++){
                              if($data_update->class_tipe==$jenis_pengembangan[$i]){
                                echo "<option value='".$jenis_pengembangan[$i]."' selected>".$jenis_pengembangan[$i]."</option>";
                              }else{
                                echo "<option value='".$jenis_pengembangan[$i]."'>".$jenis_pengembangan[$i]."</option>";
                              }
                            }
                          ?>
                        </select>
                      </div>
                    </div>
                </div>

                <h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <!-- <form method="GET"> -->
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Kategori</label>
                      <div class="col-lg-3 col-md-3 col-sm-3">
                        <?php 
                          $categoryclass = array("BASIC MENTALITY","MENTALITY","TECHNICAL SKILL","TECHNICIAL SKILL");
                        ?>
                        <select class="form-control categoryclass" name="txt_categoryclass" id="categoryclassmain">
                          <?php  
                            if($data_update->class_category==$categoryclass[0]){
                              echo "<option value='1' selected>".$categoryclass[0]."</option>";
                              echo "<option value='2'>".$categoryclass[1]."</option>";
                              echo "<option value='3'>".$categoryclass[2]."</option>";
                            }else if($data_update->class_category==$categoryclass[1]){
                              echo "<option value='2' selected>".$categoryclass[1]."</option>";
                              echo "<option value='3'>".$categoryclass[2]."</option>";
                              echo "<option value='1'>".$categoryclass[0]."</option>";
                            }else if($data_update->class_category==$categoryclass[2]||$data_update->class_category==$categoryclass[3]){
                              echo "<option value='3'>".$categoryclass[2]."</option>";
                              echo "<option value='2'>".$categoryclass[1]."</option>";
                              echo "<option value='1'>".$categoryclass[0]."</option>";
                            }
                          ?>
                        </select>
                      </div>
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Proses Pengembangan</label>
                      <div class="col-lg-3 col-md-3 col-sm-3">
                        <select class="form-control dev_process" name="txt_process" id="dev_process">
                          <option value="INTERNAL" <?php if($data_update->type_process=="INTERNAL"){echo "selected";} ?> >INTERNAL</option>
                          <option value="EKSTERNAL" <?php if($data_update->type_process=="INTERNAL"){echo "selected";} ?> >EKSTERNAL</option>
                        </select>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Judul Pengembangan</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="hidden" name="recomenclassmaintemp" id="recomenclassmaintemp" value="<?=$data_update->class_name?>">
                        <select class="form-control recomenclass" name="txt_classname" id="recomenclassmain">
                        </select>
                        <?php  
                          if($data_update->class_name=="lainnya"){
                        ?>
                        <div id="lainnya">
                          <div class="form-group">
                            <textarea class="form-control text-default" cols="30" rows="5" autocomplete="off" name="otherclass"><?php echo $data_update->other_class; ?></textarea>
                          </div>
                        </div>
                        <?php
                          }
                        ?>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Mulai</label>
                      <div class="col-lg-3 col-md-3 col-sm-3">
                        <input class="form-control datepicker text-default" placeholder="Select date" name="start_date" autocomplete="off" value="<?=$data_update->start_date?>">
                      </div>
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Selesai</label>
                      <div class="col-lg-3 col-md-3 col-sm-3">
                        <input class="form-control datepicker text-default" placeholder="Select date" name="end_date" autocomplete="off" value="<?=$data_update->end_date?>">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Lokasi</label>
                      <div class="col-lg-9 col-md-9 col-sm-8" >
                        <input class="form-control text-default"  placeholder="Lokasi" name="txt_lokasi" id="txt_lokasi" value="<?php echo $data_update->lokasi; ?>">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar Belakang<br> Diadakannya Pelatihan</label>
                      <div class="col-lg-9 col-md-9 col-sm-8" >
                        <textarea class="form-control text-default" id="txt_latar_belakang" name="txt_latar_belakang" rows="5" style="height: 100%;" placeholder="Latar Belakang" ><?php echo $data_update->latar_belakang; ?></textarea>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan Pelatihan</label>
                      <div class="col-lg-9 col-md-9 col-sm-8" >
                        <textarea class="form-control text-default" id="txt_tujuan_pelatihan" name="txt_tujuan_pelatihan" rows="5" style="height: 100%;" placeholder="Tujuan Pelatihan" ><?php echo $data_update->tujuan; ?></textarea>
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Materi Pelatihan</label>
                      <div class="col-lg-9 col-md-9 col-sm-8" >
                        <textarea class="form-control text-default" id="txt_materi" name="txt_materi" rows="5" style="height: 100%;" placeholder="Materi Pelatihan" ><?php echo $data_update->materi; ?></textarea>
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
                        <input type="text" name="txt_penyelenggara" id="txt_penyelenggara" class="form-control text-default" value="<?php echo $data_update->penyelenggara; ?>">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Instruktur</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="text" name="txt_trainer" id="txt_trainer" class="form-control text-default" value="<?php echo $data_update->trainer; ?>">
                      </div>
                    </div>
                    <div class="form-group form-show-validation row ">
                      <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Biaya Training</label>
                      <div class="col-lg-9 col-md-9 col-sm-8">
                        <input type="number" name="txt_biaya" id="txt_biaya" class="form-control text-default" value="<?php echo $data_update->biaya; ?>">
                      </div>
                    </div>
                  <!-- </form> -->
                </div>

                <div class="table-responsive mt-4">
                  <div class="col text-right mr-2">
                    <!-- <button class="btn btn-sm btn-primary "><i class="fa fa-plus"></i> <b>Tambah
                        Training</b></button> -->
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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

<div class="modal fade" id="modal_na" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">TNA Request</h5>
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

  
<?php $this->load->view('admin/base/base_js');  ?>

  <script type="text/javascript">
    $(document).ready(function () {
      var param = $(".dev_process").val();
      var key   = $(".categoryclass").val();
      var valtemp = $("#recomenclassmaintemp").val();
      console.log(param);
      console.log(key);
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('app/get_class')?>",
        dataType: "JSON",
        data: {
          key: key, 
          param: param
        },
        cache: false,
        success: function (data) {
          var $recomenclass = $('.recomenclass');
          $recomenclass.empty();
          $recomenclass.append("<option value='-'>Pilih Salah satu</option>");
          for (var i = 0; i < data.length; i++) {
            console.log(data[i].class_name.toUpperCase());
            if(valtemp.toUpperCase()==data[i].class_name.toUpperCase()){
              $recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "' selected>" +
                data[i].class_name + "</option>");
            }else{
              $recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
                data[i].class_name + "</option>");
            }
          }
          if(valtemp=="lainnya"){
            $recomenclass.append("<option id='100' value='lainnya' selected>Lainnya</option>");
          }else{
            $recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
          }
          $recomenclass.change();
        }
      });
      $('.dev_process').on('change', function () {
        var param = $(this).val();
        var key   = $(".categoryclass").val();
        console.log(param);
        console.log(key);
        $.ajax({
          type: "POST",
          url: "<?php echo base_url('app/get_class')?>",
          dataType: "JSON",
          data: {
            key: key, 
            param: param
          },
          cache: false,
          success: function (data) {
            console.log(data);
            var $recomenclass = $('.recomenclass');
            $recomenclass.empty();
            $recomenclass.append("<option value='-'>Pilih Salah satu</option>");
            for (var i = 0; i < data.length; i++) {
              $recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
                data[i].class_name + "</option>");
            }
            $recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
            $recomenclass.change();
          }
        });
      });

      $('.recomenclass').on('change', function () {
        var key = $(this).val();
        console.log(key);
        // alert('woy');

        if (key == "lainnya") {
          document.getElementById('lainnya').style.display = 'block';
        }else{
          document.getElementById('lainnya').style.display = 'none';
        }

      });
   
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
    function savenpk(){
      $("#txt_npk1").val($('#select-trainer').val());
    }
    $(document).ready(function() {
        $('#basic-datatables').DataTable();    
    });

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
