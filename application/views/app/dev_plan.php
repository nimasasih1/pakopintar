<?php $this->load->view('app/base/header');  ?>

<style type="text/css">
.table tr td {
    font-size: 12px;
    height: 30px;
}
</style>

<div class="main-panel">
    <div style="height:5%;"></div>
    <div class="bg-primary2 pt-4 pb-5">
        <div class="container-fluid ml-4 text-white py-2">
            <div class="d-flex align-items-center">
                <div class="mr-3">
                    <h1 class="mb-3">DEVELOPMENT PLAN</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt--5">
        <div class="page-inner mt--3">

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-with-nav">
                        <div class="card-header">
                            <div class="row row-nav-line">
                                <ul class="nav nav-tabs nav-line nav-color-secondary w-100 pl-3" role="tablist">
                                    <li class="nav-item"> <a class="nav-link active show" data-toggle="tab"
                                            href="#nav-profile" role="tab" aria-selected="true">Profile</a></li>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#nav-mandatory"
                                            role="tab" aria-selected="true">Training Mandatory</a></li>
                                    <li class="nav-item"> <a class="nav-link" data-toggle="tab" href="#nav-additional"
                                            role="tab" aria-selected="true">Additional Training</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- <?php echo form_open_multipart('app/update_user') ?> -->
                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-profile" role="tabpanel"
                                    aria-labelledby="nav-home-tab">
                                    <div class="row no-gutters">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <img onerror="this.onerror=null; this.src='<?= base_url('uploads/avatar/account.png') ?>';"
                                                    src="http://<?= htmlspecialchars($_SERVER['HTTP_HOST']) ?>/foto_karyawan/<?= htmlspecialchars($sess_userdata_pakopintar['npk']) ?>.png"
                                                    class="avatar-img rounded-circle"
                                                    style="width: 100px; height: 100px;" alt="User Avatar">
                                            </div>
                                            <!-- <div class="col-md-3">
                                                            <img onerror="this.onerror=null;this.src='<?= base_url() ?>/uploads/avatar/account.png';" src="http://<?= $_SERVER['HTTP_HOST'] ?>/foto_karyawan/<?= $sess_userdata_pakopintar['npk'] ?>.png" class="avatar-img rounded bg-light">
                                                       </div> -->
                                            <div class="col-md-6">
                                                <div class="card-body">
                                                    <h5 class="card-title">Detail Profile</h5>
                                                    <div class="card-body user-profile">
                                                        <div class="name"><?= $detail_user['NAME'] ?></div>
                                                        <div class="job"><?= $detail_user['UNIT_NAME'] ?></div>
                                                        <div class="desc"><?= $detail_user['SUBAREA_NAME'] ?></div>
                                                    </div>
                                                    <p class="card-text">
                                                        <small class="text-muted">
                                                            <?php
                                                                           if (session_status() == PHP_SESSION_NONE) {
                                                                                session_start();
                                                                           }
                                                                           $is_login_successful = true;

                                                                           if ($is_login_successful) {
                                                                                $_SESSION['last_login_time'] = date('Y-m-d H:i:s');
                                                                           }
                                                                           $last_login_time = $_SESSION['last_login_time'];

                                                                           $diff_in_minutes = round((time() - strtotime($last_login_time)) / 60);

                                                                           echo "<p class=\"card-text\"><small class=\"text-muted\">Last updated {$diff_in_minutes} mins ago</small></p>";
                                                                           ?>
                                                        </small>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <!-- Identitas Personal -->
                                        <div class="col-md-6">
                                            <div class="card-body mb-3">
                                                <h4>IDENTITAS PERSONAL</h4>
                                                <hr style="border-color: green;">
                                                <div class="row mt-3">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default "
                                                            style="border-color: blue;">
                                                            <label>NAMA</label>
                                                            <strong><input type="" class="form-control" name="name"
                                                                    placeholder=""
                                                                    value="<?= $detail_user['NAME'] ?>"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default"
                                                            style="border-color: blue;">
                                                            <label>Tempat & tanggal Lahir</label>
                                                            <input class="form-control" name="email"
                                                                value="<?= $detail_user['BIRTH_PLACE'] . ' ' . date('d-m-Y', strtotime($detail_user['BIRTH_DATE'])) ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-6">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default"
                                                            style="border-color: blue;">
                                                            <label>Pendidikan / Jurusan</label>
                                                            <input class="form-control" id="datepicker" name=""
                                                                value="<?= $detail_user['EDUCATION'] ?>" placeholder="">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default"
                                                            style="border-color: blue;">
                                                            <label>Sekolah / Universitas</label>
                                                            <input class="form-control" value="--" name="golongan"
                                                                placeholder="">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default"
                                                            style="border-color: blue;">
                                                            <label>Status</label>
                                                            <input class="form-control"
                                                                value="<?= $detail_user['EMP_GROUP'] ?>" name="HAV"
                                                                placeholder="">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="card-body">
                                                <h4>IDENTITAS KARYAWAN</h4>
                                                <hr style="border-color: green;">
                                                <div class="row mt-3">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default"
                                                            style="border-color: blue;">
                                                            <label>Start Date Work</label>
                                                            <input class="form-control" name="name" placeholder=""
                                                                value="<?= date('Y-m-d', strtotime($detail_user['ENTERPRISE_BEGIN'])) ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default"
                                                            style="border-color: blue;">
                                                            <label>Start Promotion</label>
                                                            <input class="form-control" name="email" placeholder=""
                                                                value="--">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row mt-6">
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default"
                                                            style="border-color: blue;">
                                                            <label>Sub Gol/KJ</label>
                                                            <input class="form-control" id="datepicker" name=""
                                                                value="<?= $detail_user['KJ'] ?>" placeholder="">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default"
                                                            style="border-color: blue;">
                                                            <label>Position</label>
                                                            <input class="form-control"
                                                                value="<?= $detail_user['POSITION_NAME'] ?>"
                                                                name="golongan" placeholder="">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group form-group-default"
                                                            style="border-color: blue;">
                                                            <label>HAV</label>
                                                            <input class="form-control" value="--" name="HAV"
                                                                placeholder="">
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php echo form_close() ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h4>History Kelas</h4>
                                            <div class="table-responsive">
                                                <table class="table table-condensed">
                                                    <thead>
                                                        <tr>
                                                            <th>CATEGORY</th>
                                                            <th>TRAINING</th>
                                                            <th>POSTTEST</th>
                                                            <th>ASSIGNMENT</th>
                                                            <th>CERTIFICATE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($history_class as $key => $value) { ?>
                                                        <tr>
                                                            <td><?= $value['category_name'] ?></td>
                                                            <td><?= $value['class_name'] ?></td>
                                                            <td><?= $value['posttest_score'] ?></td>
                                                            <td><?= $value['assignment_score'] ?></td>
                                                            <td><a href="<?= base_url('app/sertif') . "/" . $value['id'] ?>"
                                                                    class="btn btn-sm btn-secondary btn-primary-outline"
                                                                    target="_blank">Download</a></td>
                                                        </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h4>History Training</h4>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>TRAINING</th>
                                                            <th class="text-center">LOCATION</th>
                                                            <th class="text-center">DATE</th>
                                                            <th class="text-center">CERTIFICATE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($his_training as $key => $value1) { ?>
                                                        <tr>
                                                            <td><?= $value1['TITLE'] ?></td>
                                                            <td class="text-center"><?= $value1['PLACE'] ?></td>
                                                            <td class="text-center"><?= $value1['END_DATE'] ?></td>
                                                            <td class="text-center">
                                                                <?php foreach ($sertif as $key => $value) { ?>
                                                                <?php if ($value['title'] == $value1['TITLE'] && $value['place'] == $value1['PLACE'] && $value['end_date'] == $value1['END_DATE']) { ?>
                                                                <a href="<?php echo base_url('uploads/sertifikat/' . $value['file_name']) ?>"
                                                                    class="btn btn-sm btn-secondary btn-primary-outline"
                                                                    target="_blank">Download</a>
                                                                <?php } ?>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>


                                </div>



                                <div class="tab-pane fade" id="nav-mandatory" role="tabpanel"
                                    aria-labelledby="nav-home-tab">
                                    <!-- <h3><strong>SEMESTER 1</strong></h3>
                                             <div class="table-responsive">
                                                  <table class="display table table-striped table-hover">
                                                       <thead class="thead-light">
                                                            <tr>
                                                                 <th style="width: 15%;">KURIKULUM</th>
                                                                 <th style="width: 55%;">JENIS TRAINING</th>
                                                                 <th style="width: 10%;">SUB TRAINING</th>
                                                                 <th style="width: 10%;">NAMA TRAINING</th>
                                                                 <th style="width: 20%;">AVAILABLE (WAKTU)</th>
                                                                 <th style="width: 20%;">PENYELESAIAN</th>
                                                            </tr>
                                                       </thead>
                                                       <tbody>
                                                            <?php foreach ($smt as $row) : ?>
                                                                 <?php
                                                                 if ($row['sub_training'] != 'Pako Pintar' || ($row['sub_training'] == 'Pako Pintar' && !empty($row['enroll_id']))) :
                                                                 ?>
                                                                      <?php if ($row['semester'] == '1') : ?>
                                                                           <tr>
                                                                                <td><?php echo $row['id_publish'] ?></td>
                                                                                <td><?php echo $row['kurikulum']; ?></td>
                                                                                <td><?php echo $row['jenis_training']; ?></td>
                                                                                <td><?php echo $row['sub_training']; ?></td>
                                                                                <td><?php echo $row['nama_training']; ?> <span class="badge badge-warning ml-1"><?php echo $row['sub_gol']; ?></span></td>
                                                                                <td>
                                                                                     <?php
                                                                                     if (empty($row['start_date'])) {
                                                                                          echo 'To Be Confirm';
                                                                                     } else {
                                                                                          echo '<span class="badge badge-pill badge-primary">' . date("j F Y", strtotime($row['start_date'])) . ' s/d ' . date("j F Y", strtotime($row['end_date'])) . '</span>';
                                                                                     }
                                                                                     ?>
                                                                                </td>
                                                                                <td>
                                                                                     <form action="<?php echo base_url('app/submit_training'); ?>" method="POST" id="form-<?php echo $row['id_publish']; ?>">
                                                                                          <input type="hidden" name="id_publish" value="<?php echo $row['id_publish']; ?>">
                                                                                          <input type="hidden" name="enroll_id" value="<?php echo $row['enroll_id']; ?>">
                                                                                          <input type="hidden" name="kurikulum" value="<?php echo $row['kurikulum']; ?>">
                                                                                          <input type="hidden" name="jenis_training" value="<?php echo $row['jenis_training']; ?>">
                                                                                          <input type="hidden" name="sub_training" value="<?php echo $row['sub_training']; ?>">
                                                                                          <input type="hidden" name="nama_training" value="<?php echo $row['nama_training']; ?>">
                                                                                          <?php if ($row['sub_training'] == 'Pako Pintar') : ?>
                                                                                               <?php if ($row['status'] == '1') : ?>
                                                                                                    <button type="button" id="statusButton2-<?php echo $row['id_publish']; ?>" class="btn btn-success btn-round btn-sm">On Progress</button>
                                                                                               <?php else : ?>
                                                                                                    <button type="submit" name="btn_enroll" id="enrollButton-<?php echo $row['enroll_id']; ?>" class="btn btn-primary btn-round btn-sm" value="<?php echo $row['enroll_id'] ?>">Enroll Class</button>
                                                                                               <?php endif; ?>
                                                                                          <?php else : ?>
                                                                                               <?php if ($row['status'] == '1') : ?>
                                                                                                    <button type="button" id="statusButton2-<?php echo $row['id_publish']; ?>" class="btn btn-success btn-round btn-sm">OnProgress</button>
                                                                                               <?php else : ?>
                                                                                                    <button type="button" id="statusButton-<?php echo $row['id_publish']; ?>" class="btn btn-warning btn-round btn-sm" onclick="changeStatus(<?php echo $row['id_publish']; ?>)">Ambil Kelas</button>
                                                                                               <?php endif; ?>
                                                                                          <?php endif; ?>
                                                                                     </form>
                                                                                </td>
                                                                           </tr>
                                                                      <?php endif; ?>
                                                                 <?php endif; ?>
                                                            <?php endforeach; ?>

                                                       </tbody>
                                                  </table>
                                             </div> -->
                                    <h3>List Training - <?php echo $nama_user; ?></h3>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="thead-warning">
                                                <tr>
                                                    <th>KURIKULUM</th>
                                                    <th>SUB TRAINING</th>
                                                    <th>NAMA TRAINING</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($training as $row) : ?>
                                                <tr>
                                                    <td><?php echo $row['kurikulum']; ?></td>
                                                    <td><?php echo $row['sub_training']; ?></td>
                                                    <td><?php echo $row['nama_training']; ?> </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                    <hr>
                                    <h3><strong>Training yang harus diselesaikan</strong></h3>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead class="thead-warning">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>KURIKULUM</th>
                                                    <th>JENIS TRAINING</th>
                                                    <th>SUB TRAINING</th>
                                                    <th>NAMA TRAINING</th>
                                                    <th>AVAILABLE (WAKTU)</th>
                                                    <th>PENYELESAIAN</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php foreach ($list_smt as $row) : ?>


                                                <?php
                                                                 if ($row['sub_training'] != 'Pako Pintar' || ($row['sub_training'] == 'Pako Pintar' && !empty($row['enroll_id'])) || $row['sub_training'] == 'Dojo') :
                                                                 ?>
                                                <? //php if ($row['semester'] == '2') : 
                                                                      ?>
                                                <tr>
                                                    <td><?php echo $row['id_publish']
                                                                                ?></td>
                                                    <td><?php echo $row['kurikulum']; ?></td>
                                                    <td><?php echo $row['jenis_training']; ?></td>
                                                    <td><?php echo $row['sub_training']; ?></td>
                                                    <td><?php echo $row['nama_training']; ?> <span
                                                            class="badge badge-warning ml-1"></span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                                                if (empty($row['start_date'])) {
                                                                                     if ($row['sub_training'] == 'Pako Pintar') {
                                                                                          echo 'To Be Confirm';
                                                                                     } else {
                                                                                          echo 'To Be Confirm';
                                                                                     }
                                                                                } else {
                                                                                     if ($row['sub_training'] == 'Pako Pintar') {
                                                                                          echo 'Tanggal Mulai : <span class="badge badge-pill badge-secondary">' . '' . date("j F Y", strtotime($row['start_date'])) . '</span></br>';
                                                                                          echo 'Tanggal Berakhir : <span class="badge badge-pill badge-secondary">' . '' . date("j F Y", strtotime($row['end_date'])) . '</span>';
                                                                                     } else {
                                                                                          echo '<span class="badge badge-pill badge-primary">' . date("j F Y", strtotime($row['start_date'])) . ' s/d ' . date("j F Y", strtotime($row['end_date'])) . '</span>';
                                                                                     }
                                                                                }
                                                                                ?>
                                                    </td>
                                                    <td>
                                                        <form action="<?php echo base_url('app/submit_training'); ?>"
                                                            method="POST" id="form-<?php echo $row['id_publish']; ?>">
                                                            <input type="hidden" name="id_publish"
                                                                value="<?php echo $row['id_publish']; ?>">
                                                            <input type="hidden" name="enroll_id"
                                                                value="<?php echo $row['enroll_id']; ?>">
                                                            <input type="hidden" name="kurikulum"
                                                                value="<?php echo $row['kurikulum']; ?>">
                                                            <input type="hidden" name="jenis_training"
                                                                value="<?php echo $row['jenis_training']; ?>">
                                                            <input type="hidden" name="sub_training"
                                                                value="<?php echo $row['sub_training']; ?>">
                                                            <input type="hidden" name="nama_training"
                                                                value="<?php echo $row['nama_training']; ?>">

                                                            <?php
                                                                                     $isLocked = $row['is_hold'] == 'locked';
                                                                                     $buttonClass = $isLocked ? 'btn-danger' : 'btn-primary';
                                                                                     $iconClass = $isLocked ? 'fa-lock' : 'fa-check';
                                                                                     $isDone = $row['status'] > 1;
                                                                                     ?>

                                                            <?php if ($row['sub_training'] == 'Pako Pintar' || $row['sub_training'] == 'Dojo') : ?>
                                                            <?php if ($isDone) : ?>
                                                            <button type="button"
                                                                id="statusButton2-<?php echo $row['id_publish']; ?>"
                                                                class="btn btn-success btn-round btn-sm">DONE</button>
                                                            <?php elseif ($row['status'] >= '1') : ?>
                                                            <button type="button"
                                                                id="statusButton2-<?php echo $row['id_publish']; ?>"
                                                                class="btn btn-success btn-round btn-sm">On
                                                                Progress</button>
                                                            <?php else : ?>
                                                            <button type="submit" name="btn_enroll"
                                                                id="enrollButton-<?php echo $row['enroll_id']; ?>"
                                                                class="btn <?php echo $buttonClass; ?> btn-round btn-sm"
                                                                value="<?php echo $row['enroll_id']; ?>"
                                                                <?php echo $isLocked ? 'disabled' : ''; ?>>
                                                                <i class="fa <?php echo $iconClass; ?>"></i> Enroll
                                                                Class
                                                            </button>
                                                            <?php endif; ?>
                                                            <?php else : ?>
                                                            <?php if ($isDone) : ?>
                                                            <button type="button"
                                                                id="statusButton2-<?php echo $row['id_publish']; ?>"
                                                                class="btn btn-success btn-round btn-sm">DONE</button>
                                                            <?php elseif ($row['status'] == '1') : ?>
                                                            <button type="button"
                                                                id="statusButton2-<?php echo $row['id_publish']; ?>"
                                                                class="btn btn-success btn-round btn-sm">On
                                                                Progress</button>
                                                            <?php else : ?>
                                                            <button type="button"
                                                                id="statusButton-<?php echo $row['id_publish']; ?>"
                                                                class="btn <?php echo $isLocked ? 'btn-danger' : 'btn-warning'; ?> btn-round btn-sm"
                                                                onclick="changeStatus(<?php echo $row['id_publish']; ?>)"
                                                                <?php echo $isLocked ? 'disabled' : ''; ?>>
                                                                <i
                                                                    class="fa <?php echo $isLocked ? 'fa-lock' : 'fa-check'; ?>"></i>
                                                                Ambil Kelas
                                                            </button>
                                                            <?php endif; ?>
                                                            <?php endif; ?>
                                                        </form>
                                                    </td>
                                                </tr>
                                                <? //php endif; 
                                                                      ?>
                                                <?php endif; ?>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="nav-additional" role="tabpanel"
                                    aria-labelledby="nav-home-tab">
                                    <h4><strong>ADDITIONAL TRAINING</strong></h4>
                                    <hr>
                                    <div class="card-header">
                                        <div class="col text-right">
                                            <a href="<?= base_url('app/tna_form_entry_m'); ?>">
                                                <button class="mt-2 btn btn-primary btn-icon-only btn-sm"
                                                    id="add">AJUKAN TRAINING</button>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-8 mx-auto text-center">
                                            <span class="badge badge-primary badge-pill">Pengajuan</span>
                                            <h1 class="mt-0"><b>Form Permintaan Training</b></h1>
                                            <h5 class="mt-0"><b>PAKO GROUP</b></h5>
                                        </div>
                                    </div>

                                    <hr style="width:30%">
                                    <div class="table-responsive">
                                        <table id="basic-datatables" class="display table table-hover">
                                            <thead class="thead-light">
                                                <tr class="text-center">
                                                    <th>No</th>
                                                    <th>Tanggal Pengajuan</th>
                                                    <th>Pemohon</th>
                                                    <th>Department</th>
                                                    <th>Peserta Training</th>
                                                    <th>Jenis Training</th>
                                                    <th>Nama Training</th>
                                                    <th>Pelaksanaan</th>
                                                    <th>Status</th>
                                                    <th>Approval</th>
                                                    <th>Detail</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $no = 1;
                                                            foreach ($request_tna as $key => $value) : ?>
                                                <tr>
                                                    <td><?= $no++; ?></td>
                                                    <td><?= $value['time_submit']; ?></td>
                                                    <td><?= $value['requester_name']; ?></td>
                                                    <td><?= $value['requester_dept']; ?></td>
                                                    <td>
                                                        <?php
                                                                           $nama_temp = explode("<br>", $value['nama']);
                                                                           for ($i = 0; $i < count($nama_temp); $i++) {
                                                                                echo ($i + 1) . ". " . $nama_temp[$i] . "<br>";
                                                                           }
                                                                           ?>
                                                    </td>
                                                    <td><?= $value['type_process']; ?></td>
                                                    <td>
                                                        <?php
                                                                           if ($value['class_name'] == 'lainnya') {
                                                                                echo $value['other_class'];
                                                                           } else {
                                                                                echo $value['class_name'];
                                                                           }
                                                                           ?>
                                                    </td>
                                                    <td><?= $value['start_date']; ?></td>
                                                    <td class="text-center">
                                                        <span class="badge badge-pill badge-info"
                                                            style="font-size:10px;">
                                                            <?= $value['step_status']; ?>
                                                        </span>
                                                    </td>
                                                    <td><?= $value['current_apv'] ?></td>
                                                    <td><button class="btn btn-outline-primary btn-rounded btn-sm"
                                                            onclick="showdetail(<?= $value['id'] ?>);"
                                                            title="Show Detail"><i class="fas fa-eye"></i></button></td>
                                                    <td>
                                                        <?php if ($value['status'] < '10') { ?>
                                                        <a href="<?= base_url('app/tna_form_edit/' . md5($value['kode_request'])) ?>"
                                                            class="btn btn-sm btn-warning"><i
                                                                class="fas fa-pen"></i></a>
                                                        <a href="<?= base_url('app/tna_form_delete/' . md5($value['kode_request'])) ?>"
                                                            class="btn btn-sm btn-danger"><i
                                                                class="fas fa-trash"></i></a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="modal fade" id="modal_na" tabindex="-1" role="dialog" aria-labelledby="addUsers"
                aria-hidden="true">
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
                                    <h1 class="mt-0"><b>Form Permintaan Training</b></h1>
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
                                            <div class="form-group form-show-validation row ">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">LIST
                                                    EMPLOYEE</label>
                                                <input type="hidden" name="txt_npk1" id="txt_npk1">
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <textarea class="form-control" id="nama" name="nama" rows="5"
                                                        style="height: 100%;" disabled=""></textarea>
                                                </div>
                                            </div>

                                            <div class="form-group form-show-validation row ">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">KATEGORI
                                                    TRAINING</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <input type="text" name="jenis_pengembangan" id="jenis_pengembangan"
                                                        class="form-control" disabled="">
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
                                        <hr class="mt-2 mb-2">
                                        <!-- Kurikulum -->
                                        <div class="pl-5">
                                            <div class="form-group form-show-validation row ">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Kurikulum
                                                    Training</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8" style="border-color: blue;">
                                                    <input type="text" name="kategori" id="kategori"
                                                        class="form-control" disabled="">
                                                </div>
                                            </div>
                                            <!-- Jenis Training -->
                                            <div class="form-group form-show-validation row ">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Jenis
                                                    Training</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <input type="text" name="proses_pengembangan"
                                                        id="proses_pengembangan" class="form-control" disabled="">
                                                </div>
                                            </div>
                                            <!-- Judul Training -->
                                            <div class="form-group form-show-validation row ">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Judul
                                                    Training</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <input type="text" name="judulpengembangan" id="judulpengembangan"
                                                        class="form-control" disabled="">
                                                </div>
                                            </div>
                                            <!-- start date -->
                                            <div class="form-group form-show-validation row ">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal
                                                    Mulai</label>
                                                <div class="col-lg-3 col-md-3 col-sm-3">
                                                    <input type="text" name="tglmulai" id="tglmulai"
                                                        class="form-control" disabled="">
                                                </div>

                                                <!-- level target -->
                                                <label for="name" class="col-md-2 mt-sm-2 text-left">level
                                                    target</label>
                                                <div class="col-lg-4 col-md-3 col-sm-4">
                                                    <input type="text" name="leveltarget" id="leveltarget"
                                                        class="form-control" disabled="">
                                                </div>
                                            </div>
                                            <!-- latar belakang -->
                                            <div class="form-group form-show-validation row" id="extern"
                                                name="external">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar
                                                    Belakang<br> Training</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <textarea class="form-control" id="latbel" name="latbel" rows="5"
                                                        style="height: 100%;" disabled=""></textarea>
                                                </div>
                                            </div>
                                            <!-- tujuan Pelatihan -->
                                            <div class="form-group form-show-validation row ">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan
                                                    Pelatihan</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <textarea class="form-control" id="tujpel" name="tujpel" rows="5"
                                                        style="height: 100%;" disabled=""></textarea>
                                                </div>
                                            </div>
                                            <!-- materi pelatihan -->
                                            <div class="form-group form-show-validation row " id="materi" name="materi">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Materi
                                                    Pelatihan</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <textarea class="form-control" id="matpel" name="matpel" rows="5"
                                                        style="height: 100%;" disabled=""></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <h6 class="heading-small text-muted"><b>Data Trainer</b></h6>
                                        <hr class="mt-2 mb-2">
                                        <div class="pl-5">
                                            <!-- penyelengara -->
                                            <div class="form-group form-show-validation row ">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Penyelenggara</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <input type="text" name="penyelenggara" id="penyelenggara"
                                                        class="form-control" disabled="">
                                                </div>
                                            </div>
                                            <!-- instruktur -->
                                            <div class="form-group form-show-validation row ">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Instruktur</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <input type="text" name="instruktur" id="instruktur"
                                                        class="form-control" disabled="">
                                                </div>
                                            </div>
                                            <!-- biaya training -->
                                            <div class="form-group form-show-validation row" id="cost" name="cost">
                                                <label for="name"
                                                    class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Biaya
                                                    Training</label>
                                                <div class="col-lg-9 col-md-9 col-sm-8">
                                                    <input type="text" name="biaya" id="biaya" class="form-control"
                                                        disabled="">
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>

                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
$('.table').DataTable();
</script>

<script type="text/javascript">
<?php if ($this->session->flashdata('success') != null) { ?>
swal('<?= $this->session->flashdata('success') ?>', '', 'success');
<?php } elseif ($this->session->flashdata('error') != null) { ?>
swal('<?= $this->session->flashdata('error') ?>', '', 'error');
<?php } ?>

function showdetail(id) {
    $('#nama').text('');
    $('#jenis_pengembangan').val('');
    $('#kategori').val('');
    $('#proses_pengembangan').val('');
    $('#judulpengembangan').val('');
    $('#tglmulai').val('');
    $('#leveltarget').val('');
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
            console.log(result);
            var text_nama = '';
            var text_nama_temp = result.nama_karyawan.split(",");
            if (text_nama_temp.length > 1) {
                for (i = 0; i < text_nama_temp.length; i++) {
                    text_nama += (i + 1) + '. ' + text_nama_temp[i] + '\n';
                }
            } else {
                text_nama = '1. ' + result.nama_karyawan;
            }
            $('#nama').text(text_nama);
            $('#jenis_pengembangan').val(result.class_tipe);
            $('#kategori').val(result.class_category);
            $('#proses_pengembangan').val(result.type_process);
            $('#judulpengembangan').val(result.class_name);
            if (result.class_name == 'lainnya') {
                $('#judulpengembangan').val(result.other_class);
            }
            $('#tglmulai').val(result.tglmulai);
            $('#leveltarget').val(result.level_target);
            if (result.type_process == 'INTERNAL') {
                $('#extern').hide();
            } else {
                $('#extern').show();
                $('#latbel').text(result.latar_belakang);
            }
            $('#tujpel').text(result.tujuan);
            if (result.type_process == 'INTERNAL') {
                $('#materi').hide();
            } else {
                $('#materi').show();
                $('#matpel').text(result.materi);
            }
            $('#penyelenggara').val(result.penyelenggara);
            $('#instruktur').val(result.trainer);
            if (result.type_process == 'INTERNAL') {
                $('#cost').hide();
            } else {
                $('#cost').show();
                $('#biaya').val(result.biaya);
            }
            $('#modal_na').modal('show');
        }
    });
}
$('.table').DataTable();
</script>


<script>
function changeStatus(id) {
    var button = document.getElementById('statusButton-' + id);
    var form = document.getElementById('form-' + id);

    // Optional: Disable the button to prevent multiple clicks
    button.disabled = true;
    $.ajax({
        url: form.action,
        type: 'POST',
        data: $(form).serialize(), // Serialize the form data
        success: function(response) {
            // Handle successful response from the server
            button.innerHTML = 'OnProgress';
            button.classList.remove('btn-warning');
            button.classList.add('btn-success');
            button.type = 'button';
            swal('Training Sudah Diambil ! <br>',
                'Silahkan ke Menu Progress Kelas untuk mulai mengerjakan <br> ',
                '(Waktu pengerjaan selama 30 hari setelah Enroll / Ambil Kelas) <br > ',
                'success ');

        },
        error: function(error) {
            // Handle error response from the server
            console.error('Error updating status:', error);
            button.disabled = false; // Re-enable the button if there was an error
        }
    });
}


function changeStatus1(id) {
    var button = document.getElementById('enrollButton-' + id);
    var form = document.getElementById('form-' + id);
    button.disabled = true;

    // Send AJAX request to server to update
    $.ajax({
        url: form.action,
        type: 'POST',
        data: $(form).serialize(), // Serialize the form data
        success: function(response) {
            // Handle successful response from the server
            button.innerHTML = 'OnProgress';
            button.classList.remove('btn-warning');
            button.classList.add('btn-success');
            button.type = 'button';
            swal('Training Sudah Diambil ! <br>',
                'Silahkan ke Menu Progress Kelas untuk mulai mengerjakan <br> ',
                '(Waktu pengerjaan selama 30 hari setelah Enroll / Ambil Kelas) <br > ',
                'success ');

        },
        error: function(error) {
            // Handle error response from the server
            console.error('Error updating status:', error);
            button.disabled = false; // Re-enable the button if there was an error
        }
    });
}
</script>

</body>

</html>