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
		<div class="container-fluid ml-lg-3 text-white py-2">
			<div class="d-flex align-items-center">
				<div class="mr-3">
					<h1 class="mb-3 mt-3">Pengaturan Leaderboard</h1>
					<!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
				</div>
				<div class="ml-auto mr-4">
          <a href="<?= base_url('admin/setting_class_leaderboard'); ?>" class="btn active btn-white btn-round mr-2">Setting Class</a>
          <a href="<?= base_url('admin/leaderboard'); ?>" class="btn btn-white btn-round mr-2">Data Leaderboard</a>
          <a href="<?= base_url('admin/leaderboard_settings'); ?>" class="btn btn-primary btn-round mr-2">Pengaturan Leaderboard</a>
				</div>
			</div>
		</div>
	</div>

	<div class="container mt-2">
		<div class="page-inner ">
      <div class="row">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header bg-primary2">
              <h6 style="color: white;">Leaderboard Gol. 1-3</h6>
            </div>
            <div class="card-body">
              <style type="text/css">
                .basic-datatables {
                  font-size: 10px;
                }
                .fas{
                  font-size: 7px;
                  font-weight: bold;
                }

                .fa-arrow-up{
                  color: green;
                }
                .fa-arrow-down{
                  color: red;
                }
              </style>
              <div class="table-responsive">
                <table id="basic-datatables" class="table table-striped table-hover" >
                  <thead>
                    <tr class="text-center">
                      <th>Rank</th>
                      <th>Nama</th>
                      <th>Progress</th>
                      <th>Point</th>
                    </tr>
                  </thead>
                  <tbody>   
                    <?php 
                      foreach ($data_leaderboard as $key => $value){
                        $btn_bg = "#0e5bc1";
                        if($value['pos']==1){
                          $btn_bg = "#ffdc6e";
                        }else if($value['pos']==2){
                          $btn_bg = "#Dc9202";
                        }else if($value['pos']<=5){
                          $btn_bg = "#A7A7AD";
                        }
                        if($value['gol']==1){
                    ?>
                      <tr>
                        <td><button class="btn btn-sm" onclick="#" style="background: <?=$btn_bg?>;font-weight: bold;"><?=$value['pos']?></button></td>
                        <td><?= $value['nama']; ?><br><sub><?= $value['dept']; ?></sub></td>
                        <td>
                          <div class="progress" style="height: 25px;background-color: #e42d2d;">
                            <div class="progress-bar" role="progressbar" style="width: <?=$value['progress_point']?>%;background-color: #4ebe4e;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?=$value['progress_point']?>%</div>
                          </div>
                        </td>
                        <td>
                          <?php
                            if($value['pos']==$value['last_pos']){
                          ?>
                          <h4><?=$value['point']?></h4>
                          <?php
                            }else if($value['pos']<$value['last_pos']){
                          ?>
                          <h4><?=$value['point']?><sub><i class="fas fa-arrow-up"><?=abs($value['pos']-$value['last_pos'])?></i></sub></h4>
                          <?php
                            }else if($value['pos']>$value['last_pos']){
                          ?>
                          <h4><?=$value['point']?><sub><i class="fas fa-arrow-down"><?=abs($value['last_pos']-$value['pos'])?></i></sub></h4>
                          <?php
                            }  
                          ?>
                        </td>
                      </tr>  
                    <?php }} ?>
                  </tbody>
                </table>
              </div>          

            </div>
          </div>
        </div>
      </div>
		</div>
	</div>
</div>

<div class="modal fade" id="modal_iframe">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-12">
            <iframe id="div-iframe" src="" style="width: 100%;height: 600px;"></iframe>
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

<div class="modal fade" id="modal_na_report" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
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
                <span class="badge badge-primary badge-pill"></span>
                <h1 class="mt-0"><b>Laporan Aktivitas Training</b></h1>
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

  
<?php $this->load->view('admin/base/base_js');  ?>

  <script type="text/javascript">
    $(document).ready(function() {
        $('#basic-datatables').DataTable();    
        $('#basic-datatables1').DataTable();    
    });

    function show_modal_iframe(id){
      // alert(id);
      $('#modal_iframe').modal('toggle');
      $('#modal_iframe').modal('show');
      document.getElementById("div-iframe").src = "http://192.168.10.49/pakopintar2/admin/export_pdf_laporan_training_act/"+id;
    }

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
