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
          <h1 class="mb-3 mt-3">Laporan Aktivitas Training</h1>
          <!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
        </div>
        <div class="ml-auto mr-4">
          <a href="<?= base_url('admin/tna_act_report/lap'); ?>" class="btn <?= $type == 'lap' ? 'btn-success' : 'btn-white' ?> btn-round mr-2">Laporan Training</a>
          <a href="<?= base_url('admin/tna_act_report/mon'); ?>" class="btn <?= $type == 'mon' ? 'btn-success' : 'btn-white' ?> btn-round mr-2">Monitoring Laporan</a>
          <a href="<?= base_url('admin/tna_calender"'); ?>" class="btn btn-warning btn-round mr-2">Back To Calender</a>
        </div>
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
                <a href="<?= base_url('admin/tna_act_report_add_m') ?>" class="btn btn-primary btn-sm" title="Buat Laporan Baru"><i class="fa fa-plus"></i>Buat Laporan Baru</a>
                <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#filterModal" title="excel"><i class="fa fa-excel"></i> Export Data Laporan</a>
              </div>
            </div>
          </div>
        </div>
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
            <table id="basic-datatables" class="table table-striped">
              <thead>
                <tr class="text-center thead-light">
                  <th>No</th>
                  <th>Pemohon</th>
                  <th>Departemen</th>
                  <th>Kategori</th>
                  <th>Nama Peserta</th>
                  <th>Nama Training</th>
                  <th>Agenda</th>
                  <th>Status</th>
                  <th style="width: 20%;">#</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1;
                foreach ($request_tna as $key => $value) {
                  if ($type == 'lap') {
                    if ($value['status_id'] == 0) { ?>
                      <tr>
                        <td><span class="badge badge-primary"><?= $no++ ?></span></td>
                        <td><?= $value['requester_name']; ?></td>
                        <td><?= $value['requester_dept']; ?></td>
                        <td></td>
                        <!-- <td><?= $value['nama']; ?></td> -->
                        <td>
                          <?php
                          $nama_temp = explode("<br>", $value['nama']);
                          for ($i = 0; $i < count($nama_temp); $i++) {
                            echo ($i + 1) . ". " . $nama_temp[$i] . "<br>";
                          }
                          ?>
                        </td>
                        <td>
                          <?php
                          if ($value['class_name'] == 'lainnya') {
                            echo $value['other_class'];
                          } else {
                            echo $value['class_name'];
                          }
                          ?>
                        </td>
                        <td><?= date("F Y", strtotime($value['start_date'])); ?></td>
                        <td><?= $value['statusnya']; ?></td>
                        <td class="text-center">
                          <!-- <button class="btn btn-primary btn-sm" onclick="show_modal_iframe(<?php echo $value['id']; ?>);" title="Show Detail"><i class="fas fa-eye"></i></button> -->
                          <?php if ($value['status_id'] == 0 && $value['id_tna'] != 0) { ?>
                            <button class="btn btn-primary btn-sm" onclick="showdetail(<?= $value['id'] ?>);" title="Show Detail"><i class="fas fa-eye"></i></button>
                            <a href="<?= base_url('admin/tna_act_report_add/') . $value['id_tna'] ?>" class="btn btn-sm btn-danger" title="Buat Laporan">
                              <i class="fas fa-file-alt"></i>
                            </a>
                          <?php
                          } else if ($value['status_id'] == 2) {
                          ?>

                            <a href="<?= base_url('admin/export_pdf_laporan_training_act_exp/') . $value['id'] ?>" class="btn btn-sm btn-success" title="Download Laporan" target="_blank">
                              <i class="fas fa-download"></i>
                            </a>
                            <?php if ($value['lampiran'] != '') { ?>
                              <a href="<?= base_url() . "uploads/report_attachment/" . $value['lampiran'] ?>" class="btn btn-sm btn-success" title="Download Lampiran" target="_blank">
                                <i class="fas fa-download"></i>
                              </a>
                            <?php } ?>
                          <?php } ?>

                        </td>
                      </tr>

                    <?php }
                  } else if ($type == 'mon') {
                    if ($value['status_id'] != 'a') { ?>
                      <tr>
                        <td><span class="badge badge-primary"><?= $no++ ?></span></td>
                        <td><?= $value['requester_name']; ?></td>
                        <td><?= $value['requester_dept']; ?></td>
                        <td><?= $value['type_process']; ?></td>
                        <td>
                          <?php
                          $nama_temp = explode("<br>", $value['nama']);
                          for ($i = 0; $i < count($nama_temp); $i++) {
                            echo ($i + 1) . ". " . $nama_temp[$i] . "<br>";
                          } ?>
                        </td>
                        <td>
                          <?php
                          if ($value['class_name'] == 'lainnya') {
                            echo $value['other_class'];
                          } else {
                            echo $value['class_name'];
                          }
                          ?>
                        </td>
                        <td><?php echo $value['tgl_training']; ?></td>
                        <td><?= $value['statusnya']; ?></td>
                        <td class="text-center">
                          <button class="btn btn-primary btn-sm" onclick="show_modal_iframe(<?= $value['id'] ?>);" title="Show Detail"><i class="fas fa-eye"></i></button>
                          <a href="<?= base_url('admin/tna_act_report_edit/') . $value['id'] ?>" class="btn btn-sm btn-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                          </a>
                          <?php if ($value['status_id'] == 0 && $value['id_tna'] != 0) { ?>
                            <button class="btn btn-primary btn-sm" onclick="showdetail(<?= $value['id'] ?>);" title="Show Detail"><i class="fas fa-eye"></i></button>
                            <a href="<?= base_url('admin/tna_act_report_add/') . $value['id_tna'] ?>" class="btn btn-sm btn-danger" title="Buat Laporan">
                              <i class="fas fa-file-alt"></i>
                            </a>
                          <?php } elseif ($value['status_id'] == 2) { ?>
                            <a href="<?= base_url('admin/export_pdf_laporan_training_act_exp/') . $value['id'] ?>" class="btn btn-sm btn-success" title="Download Laporan" target="_blank">
                              <i class="fas fa-download"></i>
                            </a>
                          <?php } ?>

                          <?php if ($value['lampiran'] != '') { ?>
                            <a href="<?= base_url('uploads/report_attachment/') . $value['lampiran'] ?>" class="btn btn-sm btn-outline-success" title="Download Lampiran" target="_blank">
                              <i class="fas fa-file"></i>
                            </a>
                          <?php } ?>
                        </td>
                      </tr>
                <?php }
                  }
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

<div class="modal fade" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="filterModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="<?= base_url('admin/export_excel') ?>" method="GET">
        <div class="modal-header">
          <h5 class="modal-title" id="filterModalLabel">Filter Data untuk Export</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <!-- Filter Tanggal -->
          <div class="form-group">
            <label for="filterTanggal">Tanggal</label>
            <!-- <input type="date" class="form-control" id="filterTanggal" name="tanggal" required> -->
            <select class="form-control select" name="opt_tahun">
              <option selected disabled value="">-</option>
              <?php $year = date('Y');
              for ($i = 2020; $i <= $year; $i++) : ?>
                <option value="<?= $i; ?>" <?php if ($year == $i) {
                                              echo 'selected';
                                            } ?>><?= $i; ?></option>
              <?php endfor ?>
            </select>
          </div>
          <!-- Filter Plant -->
          <div class="form-group">
            <label for="filterPlant">Plant</label>
            <select class="form-control select" name="opt_plant" id="opt_plant">
              <option selected value="">-</option>
              <?php
              foreach ($list_plant as $key => $value) { ?>
                <option value="<?= $value['SUBAREA_NAME'] ?>">
                  <?= $value['AREA'] . ' - (' . $value['SUBAREA_NAME'] . ')' ?>
                </option>
              <?php } ?>
            </select>
          </div>
          <!-- Filter Department -->
          <div class="form-group">
            <label for="filterDept">Department</label>
            <select class="form-control select" name="opt_dept" id="opt_dept">
              <option selected value="">-</option>
              <!-- Opsi unit akan diperbarui di sini -->
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Export Data</button>
        </div>
      </form>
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


<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
  $(document).ready(function() {
    $('#basic-datatables').DataTable();
  });

  function show_modal_iframe(id) {
    // alert(id);
    console.log(id);
    document.getElementById("div-iframe").src = "<?= base_url() ?>/admin/export_pdf_laporan_training_act/" + id;
    $('#modal_iframe').modal('show');
  }

  function showdetail(id) {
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
      type: "POST",
      url: "<?= base_url('app/tna_form_detail'); ?>",
      dataType: "JSON",
      data: {
        id: id
      },
      success: function(result) {
        // console.log(result);
        var text_nama = '';
        var text_nama_temp = result.nama_karyawan.split(",");
        if (text_nama_temp.length > 1) {
          for (i = 0; i < text_nama_temp.length; i++) {
            text_nama += (i + 1) + '. ' + text_nama_temp[i] + '\n';
            // alert(text_nama_temp[i]);
          }
        } else {
          text_nama = '1. ' + result.nama;
        }
        console.log(text_nama);

        $('#nama').text(text_nama);
        $('#jenis_pengembangan').val(result.class_tipe);
        $('#kategori').val(result.class_category);
        $('#proses_pengembangan').val(result.type_process);
        $('#judulpengembangan').val(result.class_name);
        if (result.class_name == 'lainnya') {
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

  $(document).ready(function() {
    $('#opt_plant').change(function() {
      var subarea = $(this).val();
      console.log('subarea : ', subarea);

      $.ajax({
        url: '<?= base_url('admin/get_unit') ?>',
        type: 'GET',
        data: {
          subarea: subarea
        },
        success: function(response) {
          console.log('ini data nya : ', response);
          var units = JSON.parse(response);
          var $opt_dept = $('#opt_dept');
          $opt_dept.empty();
          $opt_dept.append('<option selected value="">-</option>');

          units.forEach(function(unit) {
            // console.log('unit : ', unit);
            $opt_dept.append('<option value="' + unit.UNIT_NAME + '">' + unit.UNIT_NAME + '</option>');
          });
        }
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