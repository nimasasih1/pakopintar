<?php
$roles_id   = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name  = $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('app/base/header');  ?>

<div class="main-panel">
  <div style="height:8%;"></div>
  <div class="bg-primary2 pt-4 pb-5">
    <div class="container-fluid text-white py-2">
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
        <div class="card-header">
          <div class="col text-right">
            <a href="<?= base_url('app/tna_form_entry_m'); ?>">
              <button class="mt-2 btn btn-primary btn-icon-only btn-sm" id="add"><i class="fa fa-plus"></i></button>
            </a>
          </div>
        </div>
        <div class="card-body">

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
                      <span class="badge badge-pill badge-info" style="font-size:10px;">
                        <?= $value['step_status']; ?>
                      </span>
                    </td>
                    <td><?= $value['current_apv'] ?></td>
                    <td><button class="btn btn-outline-primary btn-rounded btn-sm" onclick="showdetail(<?= $value['id'] ?>);" title="Show Detail"><i class="fas fa-eye"></i></button></td>
                    <td>
                      <?php if ($value['status'] < '10') { ?>
                        <a href="<?= base_url('app/tna_form_edit/' . md5($value['kode_request'])) ?>" class="btn btn-sm btn-warning"><i class="fas fa-pen"></i></a>
                        <a href="<?= base_url('app/tna_form_delete/' . md5($value['kode_request'])) ?>" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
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
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">LIST EMPLOYEE</label>
                  <input type="hidden" name="txt_npk1" id="txt_npk1">
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="nama" name="nama" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>

                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">KATEGORI TRAINING</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="jenis_pengembangan" id="jenis_pengembangan" class="form-control" disabled="">
                  </div>
                </div>
              </div>

              <h6 class="heading-small text-muted"><b>Informasi Training</b></h6>
              <hr class="mt-2 mb-2">
              <!-- Kurikulum -->
              <div class="pl-5">
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Kurikulum Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8" style="border-color: blue;">
                    <input type="text" name="kategori" id="kategori" class="form-control" disabled="">
                  </div>
                </div>
                <!-- Jenis Training -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Jenis Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="proses_pengembangan" id="proses_pengembangan" class="form-control" disabled="">
                  </div>
                </div>
                <!-- Judul Training -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Judul Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="judulpengembangan" id="judulpengembangan" class="form-control" disabled="">
                  </div>
                </div>
                <!-- start date -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tanggal Mulai</label>
                  <div class="col-lg-3 col-md-3 col-sm-3">
                    <input type="text" name="tglmulai" id="tglmulai" class="form-control" disabled="">
                  </div>

                  <!-- level target -->
                  <label for="name" class="col-md-2 mt-sm-2 text-left">level target</label>
                  <div class="col-lg-4 col-md-3 col-sm-4">
                    <input type="text" name="leveltarget" id="leveltarget" class="form-control" disabled="">
                  </div>
                </div>
                <!-- latar belakang -->
                <div class="form-group form-show-validation row" <?php if ($_POST['proses_pengembangan'] == 'INTERNAL') {
                                                                    echo 'style="display:none"';
                                                                  } ?> id="extern" name="external">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Latar Belakang<br> Training</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="latbel" name="latbel" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>
                <!-- tujuan Pelatihan -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tujuan Pelatihan</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="tujpel" name="tujpel" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>
                <!-- materi pelatihan -->
                <div class="form-group form-show-validation row " id="materi" name="materi">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Materi Pelatihan</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <textarea class="form-control" id="matpel" name="matpel" rows="5" style="height: 100%;" disabled=""></textarea>
                  </div>
                </div>
              </div>

              <h6 class="heading-small text-muted"><b>Data Trainer</b></h6>
              <hr class="mt-2 mb-2">
              <div class="pl-5">
                <!-- penyelengara -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Penyelenggara</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="penyelenggara" id="penyelenggara" class="form-control" disabled="">
                  </div>
                </div>
                <!-- instruktur -->
                <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Instruktur</label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input type="text" name="instruktur" id="instruktur" class="form-control" disabled="">
                  </div>
                </div>
                <!-- biaya training -->
                <div class="form-group form-show-validation row" id="cost" name="cost">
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

<?php $this->load->view('app/base/base_js');  ?>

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
    $('#npk').on('input', function() {
      var npk = $(this).val();
      $.ajax({
        type: "GET",
        url: "<?= base_url('app/fetch_employee_data'); ?>",
        dataType: "JSON",
        data: {
          key: npk
        },
        success: function(result) {
          $('#nama').val(result.nama);
          $('#nama').attr('readonly', true);
        }
      });
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function() {
    $('.categoryclass').on('change', function() {
      var key = $(this).val();
      console.log(key);
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('app/get_class') ?>",
        dataType: "JSON",
        data: {
          key: key
        },
        cache: false,
        success: function(data) {
          console.log(data);

          var $recomenclass = $('.recomenclass');
          $recomenclass.empty();
          for (var i = 0; i < data.length; i++) {
            $recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" + data[i].class_name + "</option>");
          }
          $recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
          $recomenclass.change();

        }
      });
    });
  })
</script>

<script type="text/javascript">
  $(document).ready(function() {
    $('.recomenclass').on('change', function() {
      var key = $(this).val();
      console.log(key);

      if (key == "lainnya") {
        document.getElementById('lainnya').style.display = 'block';
      }

    });
  })
</script>


<script>
  $(document).ready(function() {
    $("#addrow").on("click", function() {
      var newRow = $("<tr>");
      var cols = "";
      cols += '<td><hr><div class="row"><div class="col-md-6"><div class="form-group"><label class="form-control-label text-default" for="input-country">KATEGORI</label><select class="form-control categoryclass" name="categoryclass[]" id="categoryclass"><option value="">Pilih salah satu</option><option value="1">BASIC MENTALITY</option><option value="2">LEADERSHIP</option><option value="3">TECHNICAL SKILL</option></select></div></div><div class="col-md-6"><div class="form-group"><label class="form-control-label text-default" for="input-country">PROSES PENGEMBANGAN</label><select class="form-control" name="type_process[]"><option value="">Pilih salah satu</option><option value="INTERNAL">INTERNAL</option><option value="EKSTERNAL">EKSTERNAL</option></select></div></div><div class="col-md-12"><div class="form-group"><label class="form-control-label text-default" for="input-address" >JUDUL PENGEMBANGAN</label><select class="form-control recomenclass" name="classname[]" id="recomenclass"></select></div><div id="lainnya" style="display:none"><div class="form-group"><textarea class="form-control text-default" cols="30" rows="5" autocomplete="off" required name="otherclass"></textarea></div></div></div></td>';
      cols += '<td class="text-center"><input type="button" class="ibtnDel btn btn-sm btn-icon-only btn-danger"  value="&times;"></td>';
      newRow.append(cols);
      $("table.order-list").append(newRow);
      counter++;
      //============= Setelah di append, di initialiasasi lagi
      $('.selectpicker1').selectpicker();
    });

    $("table.order-list").on("click", ".ibtnDel", function(event) {
      $(this).closest("tr").remove();
      counter -= 1
    });
  });
</script>

<script>
  $(document).ready(function() {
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
        data: function(params) {

          var queryParameters = {
            nama: params.term
          }
          console.log(queryParameters);
          return queryParameters;
        },
        processResults: function(data) {
          return {
            results: $.map(data, function(item) {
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
</script>


</body>

</html>