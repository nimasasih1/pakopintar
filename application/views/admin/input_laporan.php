<?php
$roles_id   = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name  = $_SESSION['sess_userdata_pakopintar']['roles_name'];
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
          <h1 class="mb-3 mt-3">Laporan Training</h1>
          <!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
        </div>
        <!-- <div class="ml-auto mr-4">
          <a href="<?= base_url('admin/tna_act_report/lap'); ?>" class="btn btn-success btn-white btn-round mr-2">Laporan Training</a>
          <a href="<?= base_url('admin/tna_act_report/mon'); ?>" class="btn btn-success btn-white btn-round mr-2">Monitoring Laporan</a>
          <a href="<?= base_url('admin/tna_calender"'); ?>" class="btn btn-warning btn-round mr-2">Back To Calender</a>
        </div> -->
      </div>
    </div>
  </div>

  <div class="container mt--5">
    <div class="page-inner mt--3">

      <div class="card">
        <div class="card-header">
          <div class="" style="text-align: right;">
            <div class="row">
              <div class="col-md-12" style="text-align: right;">
                <a href="<?= base_url('admin/input_laporan_add') ?>" class="btn btn-primary btn-sm" title="Buat Laporan Baru"><i class="fa fa-plus"></i>Buat Laporan Baru</a>
              </div>
            </div>
          </div>
        </div>
        <div class="card-body">
          <div class="row mt-4">
            <div class="col-md-8 mx-auto text-center">
              <span class="badge badge-primary badge-pill"></span>
              <h1 class="mt-0"><b>Laporan Training</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">

          <div class="table-responsive">
            <table id="basic-datatables" class="table table-striped">
              <thead>
                <tr class="text-center thead-light">
                  <th>No</th> <!-- as id -->
                  <th>Kurikulum</th>
                  <th>Sub Training</th>
                  <th>Jenis Training</th>
                  <th>Nama Training</th>
                  <th>Nama Peserta</th>
                  <th>Agenda</th>
                  <th>Status</th>
                  <th class="text-center" style="width: 20%;">Action</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1;
                foreach ($laporan as $key => $value) {
                  if ($value['is_feedback'] == null) { ?>
                    <tr>
                      <td><span class="badge badge-primary"><?= $no++ ?></span></td>
                      <td><?= $value['kurikulum']; ?></td>
                      <td><?= $value['sub_training']; ?></td>
                      <td><?= $value['jenis_training']; ?></td>
                      <td><?= $value['nama_training']; ?></td>
                      <td>
                        <?php
                        $nama_temp = explode("<br>", $value['name_user']);
                        for ($i = 0; $i < count($nama_temp); $i++) {
                          echo ($i + 1) . ". " . $nama_temp[$i] . "<br>";
                        }
                        ?>
                      </td>
                      <td><?= date("F Y", strtotime($value['start_date'])) . ' s/d ' . date("j F Y", strtotime($value['end_date'])); ?></td>
                      <td><?php echo $value['status'] ?> </td>
                      <td class="text-center">
                          <button class="btn btn-primary btn-sm" onclick="showdetail(<?= $value['setup_id'] ?>);" title="Show Detail"><i class="fas fa-eye"></i></button>
                          <a href="<?= base_url('admin/input_laporan_add/') . $value['setup_id'] ?>" class="btn btn-sm btn-danger" title="Buat Laporan">
                            <i class="fas fa-file-alt"></i>
                          </a>
                      </td>
                    </tr>
                <?php }
                } ?>
              </tbody>
            </table>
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


<!-- detail modal  -->
<div class="modal fade" id="modal_na" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Laporan Training</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <div class="row mt-4">
          <div class="col-md-8 mx-auto text-center">
            <span class="badge badge-primary badge-pill">Pengajuan</span>
            <h1 class="mt-0"><b>Laporan Training</b></h1>
            <h5 class="mt-0"><b>PAKO GROUP</b></h5> <!-- ganti dengan nama training -->
          </div>
        </div>

        <hr style="width:30%">

        <div class="row justify-content-center m-0">
          <div class="col-md-10">
            <form method="POST">
              <h6 class="heading-small text-muted"><b>Peserta Training</b></h6>
              <hr class="mt-2 mb-2">

              <div class="pl-5">
                <!-- <form method="GET"> -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">List Peserta</label>
                  <input type="hidden" name="txt_npk1" id="txt_npk1">
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="username" name="username" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>
                <!-- <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Kurikulum</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="kurikulum" id="kurikulum" class="form-control" disabled="">
                  </div>
                </div> -->
                <!-- </form> -->
              </div>

              <h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
              <hr class="mt-2 mb-2">

              <div class="pl-5">
                <!-- <form method="GET"> -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Kurikulum</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="kurikulum" id="kurikulum" class="form-control" disabled="">
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Sub Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="sub_training" id="sub_training" class="form-control" disabled="">
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Jenis Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="jenis_training" id="jenis_training" class="form-control" disabled="">
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Nama Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="nama_training" id="nama_training" class="form-control" disabled="">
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
                <!-- <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Lokasi</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="lokasi" id="lokasi" class="form-control" disabled="">
                  </div>
                </div> -->
                <!-- <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar Belakang<br> Diadakannya Pelatihan</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="latbel" name="latbel" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div> -->
                <!-- <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan Pelatihan</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="tujpel" name="tujpel" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div> -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Silabus Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="silabus" name="silabus" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>
                <!-- </form> -->
              </div>
              <!-- <h6 class="heading-small text-muted"><b>Data Trainer</b></h6>
              <hr class="mt-2 mb-2"> -->

              <!-- <div class="pl-5">
                <form method="GET">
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
                </form>
              </div> -->

          </div>
        </div>

      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
      </div>

    </div>
  </div>
</div>
<div class="modal fade" id="modal_na1" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Laporan Training</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">

        <div class="row mt-4">
          <div class="col-md-8 mx-auto text-center">
            <span class="badge badge-primary badge-pill">Pengajuan</span>
            <h1 class="mt-0"><b>Laporan Training</b></h1>
            <h5 class="mt-0"><b>PAKO GROUP</b></h5> <!-- ganti dengan nama training -->
          </div>
        </div>

        <hr style="width:30%">

        <div class="row justify-content-center m-0">
          <div class="col-md-10">
            <form method="POST">
              <h6 class="heading-small text-muted"><b>Peserta Training</b></h6>
              <hr class="mt-2 mb-2">

              <div class="pl-5">
                <!-- <form method="GET"> -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">List Peserta</label>
                  <input type="hidden" name="txt_npk1" id="txt_npk1">
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="username" name="username" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>
                <!-- <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Kurikulum</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="kurikulum" id="kurikulum" class="form-control" disabled="">
                  </div>
                </div> -->
                <!-- </form> -->
              </div>

              <h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
              <hr class="mt-2 mb-2">

              <div class="pl-5">
                <!-- <form method="GET"> -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Kurikulum</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="kurikulum" id="kurikulum" class="form-control" disabled="">
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Sub Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="sub_training" id="sub_training" class="form-control" disabled="">
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Jenis Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="jenis_training" id="jenis_training" class="form-control" disabled="">
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Nama Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="nama_training" id="nama_training" class="form-control" disabled="">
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
                <!-- <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Lokasi</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="lokasi" id="lokasi" class="form-control" disabled="">
                  </div>
                </div> -->
                <!-- <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar Belakang<br> Diadakannya Pelatihan</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="latbel" name="latbel" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div> -->
                <!-- <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan Pelatihan</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="tujpel" name="tujpel" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div> -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Silabus Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="silabus" name="silabus" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>
                <!-- </form> -->
              </div>
              <!-- <h6 class="heading-small text-muted"><b>Data Trainer</b></h6>
              <hr class="mt-2 mb-2"> -->

              <!-- <div class="pl-5">
                <form method="GET">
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
                </form>
              </div> -->

          </div>
        </div>

      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
      </div>

    </div>
  </div>
</div>
<!-- tutup detail modal -->



<!-- belum di ketahui -->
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
            <h5 class="mt-0"><b>PAKO GROUP</b></h5> <!-- ganti ke nama training -->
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
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">List Peserta</label>
                  <input type="hidden" name="txt_npk1" id="txt_npk1">
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="username" name="username" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Kurikulum</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="kurikulum" id="kurikulum" class="form-control" disabled="">
                  </div>
                </div>
                <!-- </form> -->
              </div>

              <h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
              <hr class="mt-2 mb-2">

              <div class="pl-5">
                <!-- <form method="GET"> -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Sub Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="sub_training" id="sub_training" class="form-control" disabled="">
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Jenis Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="jenis_training" id="jenis_training" class="form-control" disabled="">
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Nama Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="nama_training" id="nama_training" class="form-control" disabled="">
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
                <div class="col-6">
                  <h6 class="heading-small text-muted"><b>INFORMASI TAMBAHAN</b></h6>
                </div>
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
                                <label class="form-control-label text-default" for="input-address">JUDUL PENGEMBANGAN</label>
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
<!-- tutup belum di ketahui -->


<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
  $(document).ready(function() {
    $('#basic-datatables').DataTable();
  });

  function show_modal_iframe(id) {
    // alert(id);
    document.getElementById("div-iframe").src = "<?= base_url() ?>/admin/export_pdf_laporan_training_act/" + id;
    $('#modal_iframe').modal('show');
  }

  function showdetail(id) {
    $('#username').text('');
    $('#kurikulum').val('');
    $('#sub_training').val('');
    $('#jenis_training').val('');
    $('#nama_training').val('');
    $('#tglmulai').val('');
    $('#tglselesai').val('');
    $('#silabus').text('');

    $.ajax({
      type: "POST",
      url: "<?= base_url('admin/input_laporan_detail'); ?>",
      dataType: "JSON",
      data: {
        id: id
      },
      success: function(result) {
        console.log(result);
        // console.log(result.name_user);

        var text_nama = '';

        var text_nama_temp = result.name_user.split(",");

        if (text_nama_temp.length > 1) {
          for (i = 0; i < text_nama_temp.length; i++) {
            text_nama += (i + 1) + '. ' + text_nama_temp[i] + '\n';
          }
        } else {
          text_nama = '1. ' + result.name;
        }

        console.log(text_nama);

        $('#username').text(text_nama);
        $('#kurikulum').val(result.kurikulum);
        $('#sub_training').val(result.sub_training);
        $('#jenis_training').val(result.jenis_training);
        $('#nama_training').val(result.nama_training);
        $('#tglmulai').val(result.start_date);
        $('#tglselesai').val(result.end_date);
        // $('#matpel').text(result.materi); // silabus

        $('#modal_na').modal('show');
      }
    });
  }
</script>

<script>
  $(document).ready(function() {
    $("#add").click(function() {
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
    $(".modal-show").on("click", function() {
      const get_id = $(this).data('id');
      $.ajax({
        type: "GET",
        url: "<?= base_url('app/fetch_detail_tna'); ?>",
        dataType: "JSON",
        data: {
          key: get_id
        },
        success: function(result) {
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