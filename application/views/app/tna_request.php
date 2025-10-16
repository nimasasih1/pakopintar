<?php
$roles_id   = $_SESSION['sess_userdata_pakopintar']['roles_id'];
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
          <h1 class="mb-3 mt-3">Form Permintaan Training</h1>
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
              <span class="badge badge-primary badge-pill">Approval</span>
              <h1 class="mt-0"><b>Form Permintaan Training</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">
          <?php $role_id =  $sess_userdata_pakopintar['npk']; ?>
          <div class="table-responsive">
            <table id="basic-datatables" class="table table-striped table-hover">
              <thead>
                <tr class="text-center thead-light">
                  <th>No</th>
                  <th>Pemohon</th>
                  <th>Departemen</th>
                  <th>Nama</th>
                  <th>Nama Training</th>
                  <th>Agenda</th>
                  <th>#</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1;
                foreach ($request_tna as $key => $value) : ?>
                  <tr>
                    <td><?= $no++; ?></td>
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
                    <td>
                      <?php
                      if ($value['class_name'] == 'lainnya') {
                        echo $value['other_class'];
                      } else {
                        echo $value['class_name'];
                      }
                      ?>
                    </td>
                    <td><?= $value['start_date2']; ?></td>

                    <td width="15%" class="text-center">
                      <!-- <button class="btn btn-sm btn-outline-primary modal-show" data-id="<?= $value['id']; ?>"><b>Detail</b></button> -->
                      <button class="btn btn-primary btn-sm" onclick="showdetail(<?= $value['id'] ?>);" title="Show Detail"><i class="fas fa-eye"></i></button>
                      <!-- <a href="<?= base_url('app/app_tna/apv/' . $value['id'] . '') ?>">
                        <button class="btn btn-sm btn-success btn-icon-only"><i class="fas fa-check"></i></button>
                      </a> -->
                      <a href="<?= base_url('app/app_tna2/' . $value['id'] . '/' . $value['status'] . '/' . $value['type_process']) ?>">
                        <button class="btn btn-sm btn-success btn-icon-only"><i class="fas fa-check"></i></button>
                      </a>
                      <a href="<?= base_url('app/app_tna/re/' . $value['id'] . '') ?>">
                        <button class="btn btn-sm btn-danger btn-icon-only"><i class="fas fa-times"></i></button>
                      </a>
                    </td>

                    <!-- <?php if (($roles_id == 6 && $roles_type = 'HRD')) { ?>
                      
                      <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary modal-show" data-id="<?= $value['id']; ?>"><b>Detail</b></button>
                        <a href="<?= base_url('app/app_tna_hrd/apv/dic/' . $value['id'] . '') ?>">
                          <button class="btn btn-sm btn-success"><b>Approve</b></button>
                        </a>
                        <a href="<?= base_url('app/app_tna_hrd/re/dic/' . $value['id'] . '') ?>">
                          <button class="btn btn-sm btn-danger"><b>Reject</b></button>
                        </a>
                      </td>            

                    <?php } elseif (($roles_id == 3 && $roles_type = 'HRD')) { ?>
                      
                      <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary modal-show" data-id="<?= $value['id']; ?>"><b>Detail</b></button>
                        <a href="<?= base_url('app/app_tna_hrd/apv/mgr/' . $value['id'] . '') ?>">
                          <button class="btn btn-sm btn-success"><b>Approve</b></button>
                        </a>
                        <a href="<?= base_url('app/app_tna_hrd/re/mgr/' . $value['id'] . '') ?>">
                          <button class="btn btn-sm btn-danger"><b>Reject</b></button>
                        </a>
                      </td>    

                    <?php } else { ?>

                      <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary modal-show" data-id="<?= $value['id']; ?>"><b>Detail</b></button>
                        <a href="<?= base_url('app/app_tna/apv/' . $value['id'] . '') ?>">
                          <button class="btn btn-sm btn-success"><i class="fas fa-check"></i></button>
                        </a>
                        <a href="<?= base_url('app/app_tna/re/' . $value['id'] . '') ?>">
                          <button class="btn btn-sm btn-danger"><i class="fas fa-check"></i></button>
                        </a>
                      </td>        

                    <?php } ?> -->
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
              <h6 class="heading-small text-muted"><b>RENCANA MAN POWER</b></h6>
              <hr class="mt-2 mb-2">
              <div class="pl-5">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="input-city">NPK</label>
                      <input type="text" id="npk" class="form-control text-default" value="" readonly>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="input-country">NAMA</label>
                      <input type="text" id="nama" class="form-control text-default" readonly>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="input-country">JENIS PENGEMBANGAN</label>
                      <input type="text" id="classtipe" class="form-control text-default" readonly>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="input-country">KATEGORI</label>
                      <input type="text" id="categoryclass" class="form-control text-default" readonly>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-10">
              <h6 class="heading-small text-muted"><b>INFORMASI TAMBAHAN</b></h6>
              <hr class="mt-2 mb-2">
              <div class="pl-5">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="exampleDatepicker">JADWAL PENGEMBANGAN</label>
                      <div class="input-group input-group-merge">
                        <input type="text" id="start_date" class="form-control text-default" min="1" max="20" readonly>
                        <div class="input-group-append">
                          <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="input-country">PROSES PENGEMBANGAN</label>
                      <input type="text" id="type_process" class="form-control text-default" min="1" max="20" readonly>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="input-address">NAMA TRAINING</label>
                      <textarea class="form-control text-default" cols="30" rows="5" autocomplete="off" readonly id="caption"></textarea>
                    </div>
                  </div>
                </div>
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


<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
  function showdetail(id) {
    $('#modal_na').modal('toggle');
    $('#modal_na').modal('show');
    // $('#myModal').modal('hide');

    $('#nama').text('');
    $('#jenis_pengembangan').val('');
    $('#kategori').val('');
    $('#proses_pengembangan').val('');
    $('#judulpengembangan').val('');
    $('#tglmulai').val('');
    // $('#tglselesai').val('');
    // $('#lokasi').val('');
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
            // alert(text_nama_temp[i]);
          }
        } else {
          text_nama = '1. ' + result.nama;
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
        // $('#tglselesai').val(result.tglselesai);
        // $('#lokasi').val(result.lokasi);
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
  $(document).ready(function() {
    $('.table').dataTable();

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