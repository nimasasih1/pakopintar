<?php
$roles_id   = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name  = $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>
<style type="text/css">
  .tdborder {
    border: 1px solid;
    margin: 10px;
  }

  .tdborderbottom {
    border-bottom: 1px solid;
  }
</style>

<div class="main-panel">
  <div style="height:8%;"></div>
  <div class="bg-primary2 pt-4 pb-5">
    <div class="container text-white py-2">
      <div class="d-flex align-items-center">
        <div class="mr-3">
          <h1 class="mb-3 mt-3">Add Report Activity Training</h1>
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
              <h1 class="mt-0"><b>Report Activity Training</b></h1>
            </div>
          </div>

          <hr style="width:30%">

          <div class="row justify-content-center m-0">
            <div class="col-md-10">
              <!-- <form method="POST"> -->
              <form enctype="multipart/form-data" method="POST" action="<?php echo base_url('admin/submit_input_laporan') ?>">
                <?php
                if (count(explode(",", $data_update['name_user'])) > 1) {
                  $nama_temp = explode(",", $data_update['name_user']);
                  $npk_temp  = explode(",", $data_update['npk']);
                  $dept_temp = explode(",", $data_update['dept_old']);
                  $confirm = explode(",", $data_update1['confirm']);
                } else {
                  $nama_temp[0] = $data_update['name_user'];
                  $npk_temp[0] = $data_update['npk'];
                  $dept_temp[0] = $data_update['dept_old'];
                }
                $durasi = $data_update['date_diff'];
                $setup_id = $data_update['setup_id'];

                $start_date = strtotime($data_update['start_date']);
                $end_date = strtotime($data_update['end_date']);
                $nama_hari = array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu");
                $nama_bulan = array("", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

                // Format start_date
                $hari_start = date('N', $start_date);
                $tanggal_start = date('j', $start_date);
                $bulan_start = date('n', $start_date);
                $tahun_start = date('Y', $start_date);

                // Format end_date
                $hari_end = date('N', $end_date);
                $tanggal_end = date('j', $end_date);
                $bulan_end = date('n', $end_date);
                $tahun_end = date('Y', $end_date);

                $tanggal_formatted_start = $nama_hari[$hari_start] . ', ' . $tanggal_start . ' ' . $nama_bulan[$bulan_start] . ' ' . $tahun_start;
                $tanggal_formatted_end = $nama_hari[$hari_end] . ', ' . $tanggal_end . ' ' . $nama_bulan[$bulan_end] . ' ' . $tahun_end;
                $tanggal = $tanggal_formatted_start . ' - ' . $tanggal_formatted_end;
                ?>

                <h6 class="heading-small text-muted"><b>Step 1</b><br>Absensi Peserta</h6>
                <hr class="mt-2 mb\-2">
                <div class="pl-5">
                  <div class="form-group form-show-validation row ">
                    <table style="width: 100%;border-collapse: collapse;">
                      <thead>
                        <tr>
                          <th style="padding: 5px;">NPK</th>
                          <th style="padding: 5px;">Nama</th>
                          <th style="padding: 5px;">Dept</th>
                          <th style="padding: 5px;">Kehadiran</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $id = 0;
                        for ($i = 0; $i < count($nama_temp); $i++) {
                          if ($nama_temp[$i] != '-') {
                        ?>
                            <tr>
                              <td class="tdborderbottom" style="padding: 5px;"><?= $npk_temp[$i] ?><input type="hidden" value="<?= $npk_temp[$i] ?>" name="npk<?= $i ?>" id="npk<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;"><?= $nama_temp[$i] ?><input type="hidden" value="<?= $nama_temp[$i] ?>" name="nama<?= $i ?>" id="nama<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;"><?= $dept_temp[$i] ?><input type="hidden" value="<?= $dept_temp[$i] ?>" name="dept<?= $i ?>" id="dept<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;">
                                <!-- <?php if ($confirm[$i] == 'Y') {
                                        echo 'HADIR';
                                      } else {
                                        echo 'TIDAK HADIR';
                                      } ?>
                                <input type="hidden" value="<?= $confirm[$i] ?>" name="absen<?= $i ?>" id="absen<?= $i ?>" class="form-control tdborder"> -->
                              </td>
                            </tr>
                            <hr>
                        <?php
                            $id++;
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                    <input type="hidden" value="<?= $id ?>" name="counter_npk" id="counter_npk">
                  </div>
                </div>

                <h6 class="heading-small text-muted"><b>Step 2</b><br>Informasi Laporan Training</h6>
                <hr class="mt-2 mb\-2">
                <div class="pl-5">
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Dibuat Oleh</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control text-default" placeholder="Dibuat Oleh" name="createby" id="createby" value="">
                      <input type="hidden" class="form-control text-default" placeholder="Dibuat Oleh" name="idtrx" id="idtrx" value="<?= $kode_request ?>">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Nama Training</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control text-default" placeholder="Nama Training" name="nama_training" id="nama_training" value="<?= $data_update['nama_training'] ?>">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Lokasi</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Lokasi" value="<?= $data_update['lokasi'] ?>" name="lokasi" id="lokasi" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Hari / Tanggal</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Hari / Tanggal" value="<?= $tanggal ?>" name="tgltraining" id="tgltraining" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Instruktur</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Instruktur" value="<?= isset($data_update['trainer']) ? $data_update['trainer'] : '' ?>" name="trainer" id="trainer" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Durasi Training(hari)</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Durasi hari" value="<?= $durasi ?> Hari " name="durasi_hari" id="durasi_hari" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Durasi Training(Jam)</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Durasi jam" name="durasi_jam" id="durasi_jam" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Total Jam Training</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Durasi total" name="durasi_total" id="durasi_total" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tingkat Pemahaman Peserta</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Tingkat Pemahaman Peserta" name="pemahaman_peserta" id="pemahaman_peserta" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Catatan</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <textarea class="form-control text-default" cols="30" rows="5" placeholder="Catatan" autocomplete="off" name="catatan" id="catatan"></textarea>
                    </div>
                  </div>
                </div>

                <h6 class="heading-small text-muted"><b>Step 3</b><br>Nilai Peserta Training</h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <div class="form-group form-show-validation row ">
                    <table style="width: 100%;border-collapse: collapse;">
                      <thead>
                        <tr>
                          <th style="padding: 5px;">NPK</th>
                          <th style="padding: 5px;">Nama</th>
                          <th style="padding: 5px;">Dept</th>
                          <th style="padding: 5px;">Nilai Pretest</th>
                          <th style="padding: 5px;">Nilai Posttest</th>
                          <th style="padding: 5px;">Nilai Skill</th>
                          <th style="padding: 5px;">Nilai Attitude</th>
                          <th style="padding: 5px;">Keterangan</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $id = 0;
                        for ($i = 0; $i < count($nama_temp); $i++) {
                          if ($nama_temp[$i] != '-') {
                        ?>
                            <tr>
                              <td class="tdborderbottom" style="padding: 5px;"><?= $npk_temp[$i] ?><input type="hidden" value="<?= $npk_temp[$i] ?>" name="npk<?= $i ?>" id="npk<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;"><?= $nama_temp[$i] ?><input type="hidden" value="<?= $nama_temp[$i] ?>" name="nama<?= $i ?>" id="nama<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;"><?= $dept_temp[$i] ?><input type="hidden" value="<?= $dept_temp[$i] ?>" name="dept<?= $i ?>" id="dept<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;"><input type="number" value="0" name="pretest<?= $i ?>" id="pretest<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;"><input type="number" value="0" name="posttest<?= $i ?>" id="posttest<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;"><input type="number" value="0" name="levelskill<?= $i ?>" id="levelskill<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;"><input type="number" value="0" name="attitude<?= $i ?>" id="attitude<?= $i ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom" style="padding: 5px;"><input type="text" placeholder="-" name="ket<?= $i ?>" id="ket<?= $i ?>" class="form-control tdborder"></td>
                            </tr>
                            <hr>
                        <?php
                            $id++;
                          }
                        }
                        ?>
                      </tbody>
                    </table>
                    <input type="hidden" value="<?= $id ?>" name="counter_npk" id="counter_npk">
                  </div>
                </div>

                <h6 class="heading-small text-muted"><b>Step 4</b><br>Upload Dokumentasi Training</h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <div class="form-group form-show-validation row">
                    <table style="width: 80%;">
                      <tbody>
                        <?php if ($data_update['jenis_training'] == 'Internal') { ?>
                          <?php
                          $id = 1;
                          foreach ($attachment as $data) { ?>
                            <tr>
                              <td class="text-center">
                                <img src="<?= base_url('uploads/attachment_dokuments/' . $data['file_path']) ?>" class="img-fluid" style="max-height: 150px !important;">
                              </td>
                              <td class="tdborderbottom">Dokumentasi <?= $id ?></td>
                              <td class="tdborderbottom">
                                <input type="hidden" class="form-control" value="<?= $data['id'] ?>" name="id_dok<?= $id ?>">
                                <input type="file" class="form-control" id="dok<?= $id ?>" name="dok<?= $id ?>" ? capture>
                              </td>
                            </tr>
                          <?php
                            $id++;
                          } ?>
                        <?php } else { ?>
                          <?php echo '<span class="badge bg-warning text-dark">TIDAK ADA DATA</span>'; ?>
                        <?php } ?>
                        <input type="hidden" value="<?= count($attachment); ?>" class="form-control" name="counter_dok">
                      </tbody>
                    </table>
                  </div>
                </div>

                <h6 class="heading-small text-muted"><b>Step 5</b><br>Upload Lampiran Training</h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <div class="form-group form-show-validation row ">

                    <!-- <div class="col-lg-3">
                      <div class="card">
                        <img src="<?= base_url('assets/img/cover-file.jpg') ?>" class="card-img-top">
                        <div class="card-body text-right">
                          <a class="btn btn-rounded btn-sm btn-outline-primary" href="<?= base_url('uploads/laporan_attachment/' . $lampiran[0]['file_path']) ?>" target="_blank">Lihat file</a>
                        </div>
                      </div>
                    </div> -->

                    <table style="width: 70%;">
                      <tbody>
                        <?php if ($data_update['jenis_training'] == 'Internal') { ?>
                          <?php
                          $id = 1;
                          for ($i = 1; $i <= 3; $i++) {
                          ?>
                            <tr>
                              <td class="tdborderbottom">Lampiran <?= $i ?></td>
                              <td class="tdborderbottom">
                                <input type="file" class="form-control form-control-file" id="lampiran<?= $i ?>" name="lampiran<?= $i ?>" accept="*">
                              </td>
                            </tr>
                          <?php
                          }
                          ?>
                        <?php } else { ?>
                          <a href="<?= base_url('admin/data_lampiran/') . $setup_id ?>" class="btn btn-primary btn-sm"> Data Lampiran </a>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
                <div class="table-responsive mt-4">
                  <div class="col text-right mr-2">
                    <a href="<?= base_url('admin/tna_act_report') ?>" class="btn btn-danger btn-sm" title="Kembali">Kembali</a>
                    <button type="submit" class="btn btn-primary btn-sm" id="submit">Submit</button>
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

<?php $this->load->view('admin/base/base_js');  ?>
</body>

</html>