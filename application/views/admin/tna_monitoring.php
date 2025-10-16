<?php
$roles_id   = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name  = $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>

<div class="main-panel">
  <div style="height:8%;"></div>
  <div class="bg-primary2 pt-4 pb-5">
    <div class="container text-white py-2">
      <div class="d-flex align-items-center">
        <div class="mr-3">
          <h1 class="mb-3 mt-3">TNA Request</h1>
          <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5>
        </div>
        <div class="ml-auto mr-4">
          <a href="<?= base_url('admin/tna_request'); ?>" class="btn btn-white btn-round mr-2">Approval</a>
          <a href="<?= base_url('admin/tna_monitoring'); ?>" class="btn btn-primary btn-round mr-2">Monitoring</a>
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
              <h1 class="mt-0"><b>TRAINING NEED ANALYZES</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <form method="POST">
            <div class="row justify-content-end">

              <div class="col-md-3">
                <div class="form-group">
                  <label>Plant</label>
                  <div class="input-group">
                    <select class="form-control selectpicker" name="opt_plant">
                      <option value="">ALL</option>
                      <?php foreach ($list_plant as $key => $value) { ?>
                        <option value="<?= $value['value'] ?>" <?= $opt_plant == $value['value'] ? 'selected' : '' ?>><?= $value['listing'] ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-md-2">
                <div class="form-group">
                  <div class="input-group mt-4">
                    <input type="submit" name="btn_submit" class="btn btn-primary">
                  </div>
                </div>
              </div>

            </div>
          </form>
          <hr width="50%">

          <!-- table monitoring kelas -->
          <div class="table-responsive">
            <table id="basic-datatables" class="table table-striped">
              <thead class="text-center thead-light">
                <tr>
                  <th>No</th>
                  <th>Pemohon</th>
                  <th>Tgl Pengajuan</th>
                  <th>Departemen</th>
                  <th>Kategori</th>
                  <th>Npk</th>
                  <th>Nama Peserta</th>
                  <th>Nama Training</th>
                  <th>Agenda</th>
                  <th>Status</th>
                  <th>Detail</th>
                  <th>Atasan</th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1;
                foreach ($request_tna as $key => $value) : ?>
                  <tr>
                    <td><span class="badge badge-primary"><?= $no++; ?></span></td>
                    <td><?= $value['requester_name']; ?></td>
                    <td><?= $value['date_submit'] ?></td>
                    <td class="text-center"><?= $value['requester_dept']; ?></td>
                    <td class="text-center"><?= $value['type_process']; ?></td>
                    <td>
                      <?php
                      $npk_temp = explode("<br>", $value['npk']);
                      for ($i = 0; $i < count($npk_temp); $i++) {
                        echo ($i + 1) . ". " . $npk_temp[$i] . "<br>";
                      }
                      ?>
                    </td>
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
                    <td class="text-center">
                      <span class="badge <?php if ($value['step_status'] == 'Approved by HRD') {
                                            echo "badge-success";
                                          } else {
                                            echo "badge-primary";
                                          } ?> badge-pill mt-1" style="font-size:10px;">
                        <?= $value['step_status']; ?>
                      </span>
                    </td>
                    <td><button class="btn btn-primary btn-sm" onclick="showdetail(<?= $value['id'] ?>);" title="Show Detail"><i class="fas fa-eye"></i></button></td>
                    <td><?= $value['atasan'] ?></td>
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

<!-- open modal -->
<div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-labelledby="modal-detail" aria-hidden="true">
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
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">LIST EMPLOYEE</label>
                  <input type="hidden" name="txt_npk1" id="txt_npk1">
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="namesss" name="nama" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">JENIS PENGEMBANGAN</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="jenis_pengembangan" id="jenis_pengembangan" class="form-control" disabled="">
                  </div>
                </div>
              </div>

              <h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
              <hr class="mt-2 mb-2">

              <div class="pl-5">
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
              </div>
              <h6 class="heading-small text-muted"><b>Data Trainer</b></h6>
              <hr class="mt-2 mb-2">

              <div class="pl-5">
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
  $(document).ready(function() {
    $('#basic-datatables').DataTable({
      // dom: 'Bfrtip',
      // buttons: [{
      //     extend: 'copy',
      //     className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
      //   },
      //   {
      //     extend: 'excel',
      //     className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
      //   },
      //   {
      //     extend: 'pdf',
      //     className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
      //   },
      //   {
      //     extend: 'print',
      //     className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
      //   },
      //   {
      //     extend: 'csv',
      //     className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
      //   }
      // ]
    });
  });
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

  function showdetail(id) {
    $('#namesss').text('');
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

        $('#namesss').text(text_nama);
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
</body>

</html>