<?php
$roles_id   = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name  = $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>
<style type="text/css">
  .basic-datatables {
    font-size: 10px;
  }

  .fas {
    font-size: 7px;
    font-weight: bold;
  }

  .fa-arrow-up {
    color: green;
  }

  .fa-arrow-down {
    color: red;
  }
</style>

<div class="main-panel">
  <div style="height:8%;"></div>
  <div class="bg-primary2 pt-4 pb-5">
    <div class="container-fluid ml-lg-4 text-white py-2">
      <div class="d-flex align-items-center">
        <div class="mr-3">
          <h1 class="mb-3 mt-3">Leaderboard</h1>
        </div>
        <div class="ml-auto mr-4">
          <a href="<?= base_url('admin/setting_class_leaderboard'); ?>" class="btn btn-white btn-round mr-2">Setting Class</a>
          <a href="<?= base_url('admin/leaderboard'); ?>" class="btn active btn-primary btn-round mr-2">Data Leaderboard</a>
          <a href="<?= base_url('admin/leaderboard_settings'); ?>" class="btn btn-white btn-round mr-2">Pengaturan Leaderboard</a>
        </div>
      </div>
    </div>
  </div>

  <div class="container mt-2">
    <div class="page-inner ">

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary2">
              <h6 style="color: white;">Leaderboard Grade / KJ 1 & 2</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="basic-datatables1" class="table basic-datatables1 table-striped table-hover">
                  <thead>
                    <tr class="text-center">
                      <th style="width: 15%;">Rank</th>
                      <th style="width: 40%;">Nama</th>
                      <th style="width: 40%;">Progress</th>
                      <th style="width: 5%;">Point</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 0;
                    foreach ($leaderboard_gol12 as $key => $data) {
                      $btn_bg = "#0e5bc1";
                      if ($no == 0) {
                        $btn_bg = "#ffdc6e";
                      } else if ($no == 1) {
                        $btn_bg = "#Dc9202";
                      } else if ($no <= 4) {
                        $btn_bg = "#A7A7AD";
                      }
                      $no++;

                      if ($data['my_point'] != 0) {
                    ?>
                        <tr>
                          <td>
                            <button class="btn btn-sm text-white" onclick="#" style="background: <?= $btn_bg ?>;font-weight: bold;"><?= $no ?></button>
                          </td>
                          <td><?= $data['nama']; ?><br><sub><?= $data['dept']; ?></sub></td>
                          <td>
                            <div class="progress" style="height: 25px;background-color: #e42d2d;">
                              <div class="progress-bar" role="progressbar" style="width: <?= $data['progress'] ?>%;background-color: #4ebe4e;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?= $data['progress'] ?>%</div>
                            </div>
                          </td>
                          <td>
                            <h4><?= $data['my_point'] ?></h4>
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

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary2">
              <h6 style="color: white;">Leaderboard Grade / KJ 3</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="basic-datatables1" class="table basic-datatables1 table-striped table-hover">
                  <thead>
                    <tr class="text-center">
                      <th style="width: 15%;">Rank</th>
                      <th style="width: 40%;">Nama</th>
                      <th style="width: 40%;">Progress</th>
                      <th style="width: 5%;">Point</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 0;
                    foreach ($leaderboard_gol3 as $key => $data) {
                      $btn_bg = "#0e5bc1";
                      if ($no == 0) {
                        $btn_bg = "#ffdc6e";
                      } else if ($no == 1) {
                        $btn_bg = "#Dc9202";
                      } else if ($no <= 4) {
                        $btn_bg = "#A7A7AD";
                      }
                      $no++;

                      if ($data['my_point'] != 0) {
                    ?>
                        <tr>
                          <td>
                            <button class="btn btn-sm text-white" onclick="#" style="background: <?= $btn_bg ?>;font-weight: bold;"><?= $no ?></button>
                          </td>
                          <td><?= $data['nama']; ?><br><sub><?= $data['dept']; ?></sub></td>
                          <td>
                            <div class="progress" style="height: 25px;background-color: #e42d2d;">
                              <div class="progress-bar" role="progressbar" style="width: <?= $data['progress'] ?>%;background-color: #4ebe4e;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?= $data['progress'] ?>%</div>
                            </div>
                          </td>
                          <td>
                            <h4><?= $data['my_point'] ?></h4>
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

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary2">
              <h6 style="color: white;">Leaderboard Grade / KJ 4 Up</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table id="basic-datatables1" class="table basic-datatables1 table-striped table-hover">
                  <thead>
                    <tr class="text-center">
                      <th style="width: 15%;">Rank</th>
                      <th style="width: 40%;">Nama</th>
                      <th style="width: 40%;">Progress</th>
                      <th style="width: 5%;">Point</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 0;
                    foreach ($leaderboard_gol4 as $key => $data) {
                      $btn_bg = "#0e5bc1";
                      if ($no == 0) {
                        $btn_bg = "#ffdc6e";
                      } else if ($no == 1) {
                        $btn_bg = "#Dc9202";
                      } else if ($no <= 4) {
                        $btn_bg = "#A7A7AD";
                      }
                      $no++;

                      if ($data['my_point'] != 0) {
                    ?>
                        <tr>
                          <td>
                            <button class="btn btn-sm text-white" onclick="#" style="background: <?= $btn_bg ?>;font-weight: bold;"><?= $no ?></button>
                          </td>
                          <td><?= $data['nama']; ?><br><sub><?= $data['dept']; ?></sub></td>
                          <td>
                            <div class="progress" style="height: 25px;background-color: #e42d2d;">
                              <div class="progress-bar" role="progressbar" style="width: <?= $data['progress'] ?>%;background-color: #4ebe4e;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?= $data['progress'] ?>%</div>
                            </div>
                          </td>
                          <td>
                            <h4><?= $data['my_point'] ?></h4>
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

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary2">
              <h6 style="color: white;">Leaderboard PMDP</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table basic-datatables1 table-striped table-hover">
                  <thead>
                    <tr class="text-center">
                      <th style="width: 15%;">Rank</th>
                      <th style="width: 40%;">Nama</th>
                      <th style="width: 40%;">Progress</th>
                      <th style="width: 5%;">Point</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 0;
                    foreach ($leaderboard_pmdp as $key => $value) {
                      $btn_bg = "#0e5bc1";
                      if ($no == 0) {
                        $btn_bg = "#ffdc6e";
                      } else if ($no == 1) {
                        $btn_bg = "#Dc9202";
                      } else if ($no <= 2) {
                        $btn_bg = "#A7A7AD";
                      }
                      $no++;
                    ?>
                      <tr>
                        <td>
                          <button class="btn btn-sm text-white" onclick="#" style="background: <?= $btn_bg ?>;font-weight: bold;"><?= $no ?></button>
                        </td>
                        <td><?= $value['nama']; ?><br><sub><?= isset($value['dept']) ? $value['dept'] : 'PMDP' ?></sub></td>
                        <td>
                          <div class="progress" style="height: 25px;background-color: #e42d2d;">
                            <div class="progress-bar" role="progressbar" style="width: <?= $value['progress'] ?>%;background-color: #4ebe4e;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?= $value['progress'] ?>%</div>
                          </div>
                        </td>
                        <td>
                          <h4><?= $value['my_point'] ?></h4>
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



      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary2">
              <h6 style="color: white;">Leaderboard MAGANG</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table basic-datatables1 table-striped table-hover">
                  <thead>
                    <tr class="text-center">
                      <th style="width: 15%;">Rank</th>
                      <th style="width: 40%;">Nama</th>
                      <th style="width: 40%;">Progress</th>
                      <th style="width: 5%;">Point</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 0;
                    foreach ($leaderboard_magang as $key => $value) {
                      $btn_bg = "#0e5bc1";
                      if ($no == 0) {
                        $btn_bg = "#ffdc6e";
                      } else if ($no == 1) {
                        $btn_bg = "#Dc9202";
                      } else if ($no <= 2) {
                        $btn_bg = "#A7A7AD";
                      }
                      $no++;
                    ?>
                      <tr>
                        <td>
                          <button class="btn btn-sm text-white" onclick="#" style="background: <?= $btn_bg ?>;font-weight: bold;"><?= $no ?></button>
                        </td>
                        <td><?= $value['nama']; ?><br><sub><?= isset($value['dept']) ? $value['dept'] : 'MAGANG' ?></sub></td>
                        <td>
                          <div class="progress" style="height: 25px;background-color: #e42d2d;">
                            <div class="progress-bar" role="progressbar" style="width: <?= $value['progress'] ?>%;background-color: #4ebe4e;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?= $value['progress'] ?>%</div>
                          </div>
                        </td>
                        <td>
                          <h4><?= $value['my_point'] ?></h4>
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


      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary2">
              <h6 style="color: white;">Leaderboard INTERNSHIP</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table basic-datatables1 table-striped table-hover">
                  <thead>
                    <tr class="text-center">
                      <th style="width: 15%;">Rank</th>
                      <th style="width: 40%;">Nama</th>
                      <th style="width: 40%;">Progress</th>
                      <th style="width: 5%;">Point</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 0;
                    foreach ($leaderboard_intern as $key => $value) {
                      $btn_bg = "#0e5bc1";
                      if ($no == 0) {
                        $btn_bg = "#ffdc6e";
                      } else if ($no == 1) {
                        $btn_bg = "#Dc9202";
                      } else if ($no <= 2) {
                        $btn_bg = "#A7A7AD";
                      }
                      $no++;
                    ?>
                      <tr>
                        <td>
                          <button class="btn btn-sm text-white" onclick="#" style="background: <?= $btn_bg ?>;font-weight: bold;"><?= $no ?></button>
                        </td>
                        <td><?= $value['nama']; ?><br><sub><?= isset($value['dept']) ? $value['dept'] : 'INTERNSHIP' ?></sub></td>
                        <td>
                          <div class="progress" style="height: 25px;background-color: #e42d2d;">
                            <div class="progress-bar" role="progressbar" style="width: <?= $value['progress'] ?>%;background-color: #4ebe4e;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?= $value['progress'] ?>%</div>
                          </div>
                        </td>
                        <td>
                          <h4><?= $value['my_point'] ?></h4>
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


      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary2">
              <h6 style="color: white;">Leaderboard PAKOCLASS</h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table basic-datatables1 table-striped table-hover">
                  <thead>
                    <tr class="text-center">
                      <th style="width: 15%;">Rank</th>
                      <th style="width: 40%;">Nama</th>
                      <th style="width: 40%;">Progress</th>
                      <th style="width: 5%;">Point</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php $no = 0;
                    foreach ($leaderboard_pclass as $key => $value) {
                      $btn_bg = "#0e5bc1";
                      if ($no == 0) {
                        $btn_bg = "#ffdc6e";
                      } else if ($no == 1) {
                        $btn_bg = "#Dc9202";
                      } else if ($no <= 2) {
                        $btn_bg = "#A7A7AD";
                      }
                      $no++;
                    ?>
                      <tr>
                        <td>
                          <button class="btn btn-sm text-white" onclick="#" style="background: <?= $btn_bg ?>;font-weight: bold;"><?= $no ?></button>
                        </td>
                        <td><?= $value['nama']; ?><br><sub><?= isset($value['dept']) ? $value['dept'] : 'PAKOCLASS' ?></sub></td>
                        <td>
                          <div class="progress" style="height: 25px;background-color: #e42d2d;">
                            <div class="progress-bar" role="progressbar" style="width: <?= $value['progress'] ?>%;background-color: #4ebe4e;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"><?= $value['progress'] ?>%</div>
                          </div>
                        </td>
                        <td>
                          <h4><?= $value['my_point'] ?></h4>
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
  </div>
</div>


<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
  $(document).ready(function() {
    var table = $('.basic-datatables1').DataTable({
      pageLength: 5,
      lengthMenu: [
        [5, 10, 20, -1],
        [5, 10, 20, 'all']
      ],
      "ordering": false
    });
    var table = $('#basic-datatables').DataTable({
      pageLength: 5,
      lengthMenu: [
        [5, 10, 20, -1],
        [5, 10, 20, 'all']
      ],
      "ordering": false
    });
    var table = $('#basic-datatables2').DataTable({
      pageLength: 5,
      lengthMenu: [
        [5, 10, 20, -1],
        [5, 10, 20, 'all']
      ],
      "ordering": false
    });
    var table = $('#basic-datatables3').DataTable({
      pageLength: 5,
      lengthMenu: [
        [5, 10, 20, -1],
        [5, 10, 20, 'all']
      ],
      "ordering": false
    });
  });

  // function show_modal_iframe(id){
  //   $('#modal_iframe').modal('toggle');
  //   $('#modal_iframe').modal('show');
  //   document.getElementById("div-iframe").src = <?= base_url('admin/export_pdf_laporan_training_act/') ?>+id;
  // }

  // function showdetail(id){
  //   $('#modal_na').modal('toggle');
  //   $('#modal_na').modal('show');

  //   $('#nama').text('');
  //   $('#jenis_pengembangan').val('');
  //   $('#kategori').val('');
  //   $('#proses_pengembangan').val('');
  //   $('#judulpengembangan').val('');
  //   $('#tglmulai').val('');
  //   $('#tglselesai').val('');
  //   $('#lokasi').val('');
  //   $('#latbel').text('');
  //   $('#tujpel').text('');
  //   $('#matpel').text('');
  //   $('#penyelenggara').val('');
  //   $('#instruktur').val('');
  //   $('#biaya').val(0);

  //   $.ajax({
  //     type : "POST",
  //     url  : "<?php echo base_url('app/tna_form_detail'); ?>",
  //     dataType : "JSON",
  //     data : {id : id},  
  //     success: function(result){
  //       console.log(result);
  //       var text_nama = '';
  //       var text_nama_temp = result.nama_karyawan.split(",");
  //       if(text_nama_temp.length>1){
  //         for(i=0;i<text_nama_temp.length;i++){
  //           text_nama+=(i+1)+'. '+text_nama_temp[i]+'\n';
  //           // alert(text_nama_temp[i]);
  //         }
  //       }else{
  //         text_nama = '1. '+result.nama;
  //       }
  //       $('#nama').text(text_nama);
  //       $('#jenis_pengembangan').val(result.class_tipe);
  //       $('#kategori').val(result.class_category);
  //       $('#proses_pengembangan').val(result.type_process);
  //       $('#judulpengembangan').val(result.class_name);
  //       if(result.class_name=='lainnya'){
  //         $('#judulpengembangan').val(result.other_class);
  //       }
  //       $('#tglmulai').val(result.tglmulai);
  //       $('#tglselesai').val(result.tglselesai);
  //       $('#lokasi').val(result.lokasi);
  //       $('#latbel').text(result.latar_belakang);
  //       $('#tujpel').text(result.tujuan);
  //       $('#matpel').text(result.materi);
  //       $('#penyelenggara').val(result.penyelenggara);
  //       $('#instruktur').val(result.trainer);
  //       $('#biaya').val(result.biaya);
  //     }
  //   });
  // }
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