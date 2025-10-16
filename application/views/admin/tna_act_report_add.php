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
              <form enctype="multipart/form-data" id="submit" method="POST">
                <?php
                // echo "<pre>";
                // print_r($data_update);echo "</pre>";
                // echo "namanya ".$data_update->nama_karyawan;
                // print_r($nama_temp);

                if (count(explode(",", $data_update->nama_karyawan)) > 1) {
                  $nama_temp = explode(",", $data_update->nama_karyawan);
                  $npk_temp  = explode(",", $data_update->npk_karyawan);
                  $dept_temp = explode(",", $data_update->dept_old);
                } else {

                  $nama_temp[0] = $data_update->nama_karyawan;
                  // $nama_temp[1] = "-";
                  $npk_temp[0] = $data_update->npk_karyawan;
                  $dept_temp[0] = $data_update->dept_old;
                }


                // print_r($data_update);
                // die;

                $class_name = $data_update->class_name;

                if ($data_update->class_name == "lainnya") {
                  $class_name = $data_update->other_class;
                }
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
                        $max_count = max(count($npk_temp), count($nama_temp), count($dept_temp));
                        ?>

                        <table class="table table-bordered">
                          <thead>
                            <tr>
                              <th>NPK</th>
                              <th>Nama</th>
                              <th>Dept</th>
                              <th>Kehadiran</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php for ($i = 0; $i < $max_count; $i++): ?>
                              <?php
                              $npk  = isset($npk_temp[$i]) ? $npk_temp[$i] : '';
                              $nama = isset($nama_temp[$i]) ? $nama_temp[$i] : '';
                              $dept = isset($dept_temp[$i]) ? $dept_temp[$i] : '';

                              // Tampilkan meski cuma nama yang ada
                              if ($npk == '' && $nama == '' && $dept == '') continue;
                              ?>
                              <tr>
                                <td>
                                  <?= $npk ?>
                                  <input type="hidden" name="npk<?= $i ?>" value="<?= $npk ?>" class="form-control">
                                </td>
                                <td>
                                  <?= $nama ?>
                                  <input type="hidden" name="nama<?= $i ?>" value="<?= $nama ?>" class="form-control">
                                </td>
                                <td>
                                  <?= $dept ?>
                                  <input type="hidden" name="dept<?= $i ?>" value="<?= $dept ?>" class="form-control">
                                </td>
                                <td>
                                  <select name="attendance<?= $i ?>" class="form-control">
                                    <option value="hadir">Hadir</option>
                                    <option value="tidak hadir">Tidak Hadir</option>
                                  </select>
                                </td>
                              </tr>
                            <?php endfor; ?>
                          </tbody>
                        </table>

                        <input type="hidden" name="counter_npk" value="<?= $max_count ?>">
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
                      <input class="form-control text-default" placeholder="Nama Training" name="nama_training" id="nama_training" value="<?= $class_name ?>">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Lokasi</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Lokasi" value="<?= $data_update->lokasi ?>" name="lokasi" id="lokasi" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Hari / Tanggal</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Hari / Tanggal" value="<?= $data_update->start_date ?>" name="tgltraining" id="tgltraining" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Instruktur</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Instruktur" value="<?= $data_update->trainer ?>" name="trainer" id="trainer" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Durasi Training(hari)</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Durasi hari" name="durasi_hari" id="durasi_hari" autocomplete="off">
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
                          <th style="padding: 5px;">Level Skill</th>
                          <th style="padding: 5px;">Keterangan</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        // Pastikan variabel $id dan arrays ada
                        if (!isset($id)) $id = 0;
                        if (isset($nama_temp) && is_array($nama_temp)) {
                          for ($i = 0; $i < count($nama_temp); $i++) {
                            // Cek apakah index npk, nama, dept ada sebelum akses
                            $npk = isset($npk_temp[$i]) ? $npk_temp[$i] : '';
                            $nama = isset($nama_temp[$i]) ? $nama_temp[$i] : '';
                            $dept = isset($dept_temp[$i]) ? $dept_temp[$i] : '';

                            // Jika nama tidak kosong dan bukan tanda "-"
                            if ($nama != '' && $nama != '-') {
                        ?>
                              <tr>
                                <td class="tdborderbottom" style="padding: 5px;">
                                  <?= htmlspecialchars($npk) ?>
                                  <input type="hidden" name="npk<?= $i ?>" id="npk<?= $i ?>" value="<?= htmlspecialchars($npk) ?>" class="form-control tdborder">
                                </td>
                                <td class="tdborderbottom" style="padding: 5px;">
                                  <?= htmlspecialchars($nama) ?>
                                  <input type="hidden" name="nama<?= $i ?>" id="nama<?= $i ?>" value="<?= htmlspecialchars($nama) ?>" class="form-control tdborder">
                                </td>
                                <td class="tdborderbottom" style="padding: 5px;">
                                  <?= htmlspecialchars($dept) ?>
                                  <input type="hidden" name="dept<?= $i ?>" id="dept<?= $i ?>" value="<?= htmlspecialchars($dept) ?>" class="form-control tdborder">
                                </td>
                                <td class="tdborderbottom" style="padding: 5px;">
                                  <input type="number" value="0" name="pretest<?= $i ?>" id="pretest<?= $i ?>" class="form-control tdborder">
                                </td>
                                <td class="tdborderbottom" style="padding: 5px;">
                                  <input type="number" value="0" name="posttest<?= $i ?>" id="posttest<?= $i ?>" class="form-control tdborder">
                                </td>
                                <td class="tdborderbottom" style="padding: 5px;">
                                  <input type="text" placeholder="-" name="levelskill<?= $i ?>" id="levelskill<?= $i ?>" class="form-control tdborder">
                                </td>
                                <td class="tdborderbottom" style="padding: 5px;">
                                  <input type="text" placeholder="-" name="ket<?= $i ?>" id="ket<?= $i ?>" class="form-control tdborder">
                                </td>
                              </tr>
                        <?php
                            }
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
                  <div class="form-group form-show-validation row ">
                    <table style="width: 70%;">
                      <tbody>
                        <?php
                        $id = 1;
                        for ($i = 1; $i <= 6; $i++) {
                        ?>
                          <tr>
                            <td class="tdborderbottom">Dokumentasi <?= $i ?></td>
                            <td class="tdborderbottom">
                              <input type="file" class="form-control form-control-file" id="dok<?= $i ?>" name="dok<?= $i ?>" accept="image/*" capture>
                              <!-- <input type="file" name="dok<?= $i ?>" id="dok<?= $i ?>" vlass="form-control"> -->
                            </td>
                          </tr>
                        <?php
                        }
                        ?>
                      </tbody>
                    </table>
                  </div>
                </div>

                <h6 class="heading-small text-muted"><b>Step 4</b><br>Upload Lampiran Training</h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <div class="form-group form-show-validation row ">
                    <table style="width: 70%;">
                      <tbody>
                        <tr>
                          <td class="tdborderbottom">Lampiran</td>
                          <td class="tdborderbottom">
                            <input type="file" class="form-control form-control-file" id="lampiran" name="lampiran" accept="*">
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                <form method="post" action="<?= base_url('admin/tna_act_report_update') ?>">
                  <div class="table-responsive mt-4">
                    <div class="col text-right mr-2">
                      <a href="<?= base_url('admin/tna_act_report') ?>" class="btn btn-danger btn-sm" title="Kembali">Kembali</a>
                      <button type="submit" class="btn btn-primary btn-sm" id="sub">Submit</button>
                    </div>
                  </div>
                </form>
              </form>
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
    var param = $(".dev_process").val();
    var key = $(".categoryclass").val();
    var valtemp = $("#recomenclassmaintemp").val();
    console.log(param);
    console.log(key);
    $.ajax({
      type: "POST",
      url: "<?php echo base_url('app/get_class') ?>",
      dataType: "JSON",
      data: {
        key: key,
        param: param
      },
      cache: false,
      success: function(data) {
        var $recomenclass = $('.recomenclass');
        $recomenclass.empty();
        $recomenclass.append("<option value='-'>Pilih Salah satu</option>");
        for (var i = 0; i < data.length; i++) {
          console.log(data[i].class_name.toUpperCase());
          if (valtemp.toUpperCase() == data[i].class_name.toUpperCase()) {
            $recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "' selected>" +
              data[i].class_name + "</option>");
          } else {
            $recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
              data[i].class_name + "</option>");
          }
        }
        if (valtemp == "lainnya") {
          $recomenclass.append("<option id='100' value='lainnya' selected>Lainnya</option>");
        } else {
          $recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
        }
        $recomenclass.change();
      }
    });
    $('.dev_process').on('change', function() {
      var param = $(this).val();
      var key = $(".categoryclass").val();
      console.log(param);
      console.log(key);
      $.ajax({
        type: "POST",
        url: "<?php echo base_url('app/get_class') ?>",
        dataType: "JSON",
        data: {
          key: key,
          param: param
        },
        cache: false,
        success: function(data) {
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

    $('.recomenclass').on('change', function() {
      var key = $(this).val();
      console.log(key);
      // alert('woy');

      if (key == "lainnya") {
        document.getElementById('lainnya').style.display = 'block';
      } else {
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

  function savenpk() {
    $("#txt_npk1").val($('#select-trainer').val());
  }
  $(document).ready(function() {
    $('#basic-datatables').DataTable();
  });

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

  $(document).ready(function() {
    //   $('.datepicker').datepicker();
    // $("#add").click(function(){
    // 	$("#add-tna").modal();
    //     $('.datepicker').datepicker();
    // 	$('.select-modal').select2({
    // 		theme: "bootstrap",
    // 	});			
    // });
  });

  $('#submit').submit(function(e) {
    e.preventDefault();
    $.ajax({
      type: "POST",
      url: "<?php echo base_url('admin/tna_act_report_add_act') ?>",
      data: new FormData(this),
      processData: false,
      contentType: false,
      cache: false,
      async: false,
      success: function(data) {
        console.log(data);
        if (data == 'success') {
          var r = swal("Data Berhasil Disimpan", "Success", "success");
          window.location.href = "<?= base_url('admin/tna_act_report/lap') ?>";
          // var r = confirm("Data Berhasil Disimpan");
          // if (r == true) {
          //   // window.location.reload();
          //   window.location.href = "<?= base_url('admin/tna_act_report') ?>";
          // }
        } else {
          var r = swal("Data Gagal Disimpan", "Error", "error");
          window.location.reload();
        }
      }
    });
  });

  function savedata() {
    var kode_request = <?= $kode_request ?>;
    var createby = $('#createby').val();
    var nama_training = $('#nama_training').val();
    var lokasi = $('#lokasi').val();
    var tgltraining = $('#tgltraining').val();
    var trainer = $('#trainer').val();
    var durasi_training = $('#durasi_training').val();
    var pemahaman_peserta = $('#pemahaman_peserta').val();
    var catatan = $('#catatan').val();

    var counter_npk = $('#counter_npk').val();

    var data_emp = '';
    for (i = 0; i < counter_npk; i++) {
      data_emp += $('#npk' + i).val() + '&&&' + $('#nama' + i).val() + '&&&' + $('#dept' + i).val() + '&&&' + $('#pretest' + i).val() + '&&&' + $('#posttest' + i).val() + '&&&' + $('#levelskill' + i).val() + '&&&' + $('#ket' + i).val() + '|||';
    }

    var dok1 = $('#dok1').val();
    var dok2 = $('#dok2').val();
    var dok3 = $('#dok3').val();
    var dok4 = $('#dok4').val();
    var dok5 = $('#dok5').val();
    var dok6 = $('#dok6').val();

    $.ajax({
      type: "POST",
      url: "<?php echo base_url('admin/tna_act_report_add_act') ?>",
      // dataType: "JSON",
      data: {
        kode_request: kode_request,
        createby: createby,
        nama_training: nama_training,
        lokasi: lokasi,
        tgltraining: tgltraining,
        trainer: trainer,
        durasi_training: durasi_training,
        pemahaman_peserta: pemahaman_peserta,
        catatan: catatan,
        dok1: dok1,
        dok2: dok2,
        dok3: dok3,
        dok4: dok4,
        dok5: dok5,
        dok6: dok6,
        data_emp: data_emp
      },
      success: function(data) {
        alert('berhasil');
        console.log(data);
      }
    });

  }
</script>
</body>

</html>