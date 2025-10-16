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
              <form enctype="multipart/form-data" id="submit" method="POST">
                <?php
                // $nama_temp = explode(",", $data_update->nama_karyawan);
                $npk_temp = explode(",", $data_update->npk_karyawan);
                $dept_temp = explode(",", $data_update->dept_old);
                $pretest_temp = explode(",", $data_update->pretest);
                $postest_temp = explode(",", $data_update->postest);
                $skill_temp = explode(",", $data_update->level_skill);
                $ket_temp = explode(",", $data_update->keterangan);
                $lampir_temp = explode(",", $data_update->dokumentasi);
                ?>

                <h6 class="heading-small text-muted"><b>Step 1</b><br>Informasi Laporan Training</h6>
                <hr class="mt-2 mb\-2">

                <input class="form-control text-default" placeholder="status" name="status" id="status" hidden value="<?= $data_update->status ?>" required>
                <input class="form-control text-default" placeholder="kode_trx" name="kode_trx" id="kode_trx" hidden value="<?= $data_update->kode_transaksi ?>" required>
                <input class="form-control text-default" placeholder="id" hidden name="id" id="id" value="<?= $data_update->id ?>" required>
                <div class="pl-5">
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Dibuat Oleh</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control" placeholder="Dibuat Oleh" name="createby" id="createby" value="<?= $data_update->create_by ?>" required>
                      <input type="hidden" class="form-control text-default" placeholder="Dibuat Oleh" name="idtrx" id="idtrx" value="0">
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Nama Training</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control text-default" placeholder="Nama Training" name="nama_training" id="nama_training" value="<?= $data_update->nama_training ?>" required>
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Lokasi</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Lokasi" name="lokasi" id="lokasi" autocomplete="off" value="<?= $data_update->lokasi ?>" required>
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Hari / Tanggal</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Hari / Tanggal" name="tgltraining" id="tgltraining" autocomplete="off" value="<?= $data_update->tgl_training ?>" required>
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Instruktur</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Instruktur" name="trainer" id="trainer" autocomplete="off" value="<?= $data_update->instruktur ?>" required>
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Durasi Training</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Durasi Training" name="durasi_training" id="durasi_training" autocomplete="off" value="<?= $data_update->durasi_training ?>" required>
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Tingkat Pemahaman Peserta</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control datepicker text-default" placeholder="Tingkat Pemahaman Peserta" name="pemahaman_peserta" id="pemahaman_peserta" autocomplete="off" value="<?= $data_update->tingkat_pemahaman ?>" required>
                    </div>
                  </div>
                  <div class="form-group form-show-validation row ">
                    <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Catatan</label>
                    <div class="col-lg-9 col-md-9 col-sm-8">
                      <input class="form-control text-default" cols="30" rows="5" placeholder="Catatan" autocomplete="off" name="catatan" id="catatan" value="<?= $data_update->catatan ?>" required></input>
                    </div>
                  </div>
                </div>

                <h6 class="heading-small text-muted"><b>Step 2</b><br>Nilai Peserta Training</h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <div class="form-group form-show-validation row ">
                    <table style="width: 100%;border-collapse: collapse;" class="text-center">
                      <thead>
                        <tr>
                          <th></th>
                          <th style="padding: 5px;">NPK</th>
                          <th style="padding: 5px;">Nama</th>
                          <th style="padding: 5px;">Dept</th>
                          <th style="padding: 5px;">Nilai Pretest</th>
                          <th style="padding: 5px;">Nilai Posttest</th>
                          <th style="padding: 5px;">Level Skill</th>
                          <th style="padding: 5px;">Keterangan</th>
                        </tr>
                      </thead>
                      <tbody id="tb-employee">
                        <?php $id = 0;
                        foreach ($employee as $value) {
                          if ($value['nama'] != '-') { ?>
                            <tr id="row<?= $id ?>">
                              <td><button class="btn btn-xs btn-danger btn-remove" onclick="removeRow(<?= $id ?>)" type="button">-</button></td>
                              <td class="tdborderbottom p-2"><input type="number" onkeyup="getDetailEmployee(<?= $id ?>)" value="<?= $value['npk'] ?>" name="npk[]" id="npk<?= $id ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom p-2"><input type="text" readonly value="<?= $value['nama'] ?>" name="nama[]" id="nama<?= $id ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom p-2"><input type="text" readonly value="<?= $value['dept'] ?>" name="dept[]" id="dept<?= $id ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom p-2"><input step="0.1" type="number" value="<?= $value['nilai_pretest'] ?>" name="pretest[]" id="pretest<?= $id ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom p-2"><input step="0.1" type="number" value="<?= $value['nilai_posttest'] ?>" name="posttest[]" id="posttest<?= $id ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom p-2"><input type="text" placeholder="-" value="<?= $value['level_skill'] ?>" name="levelskill[]" id="levelskill<?= $id ?>" class="form-control tdborder"></td>
                              <td class="tdborderbottom p-2"><input type="text" placeholder="-" value="<?= $value['keterangan'] ?>" name="ket[]" id="ket<?= $id ?>" class="form-control tdborder"></td>
                            </tr>
                            <hr>
                        <?php $id++;
                          }
                        } ?>
                      </tbody>
                    </table>
                    <input type="hidden" value="<?= count($employee) ?>" class="form-control" readonly name="counter_npk" id="counter_npk">
                    <div class="col-12 text-right mt-3">
                      <button class="btn btn-primary btn-sm btn-add-row" type="button">+</button>
                    </div>
                  </div>

                </div>
                <h6 class="heading-small text-muted"><b>Step 3</b><br>Upload Dokumentasi Training</h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <div class="form-group form-show-validation row">
                    <table style="width: 80%;">
                      <tbody>
                        <?php $id = 1;
                        foreach ($attachment as $data) { ?>
                          <tr>
                            <td class="text-center">
                              <img src="<?= base_url('uploads/report_attachment/' . $data['file']) ?>" class="img-fluid" style="max-height: 150px !important;">
                            </td>
                            <td class="tdborderbottom">Dokumentasi <?= $id ?></td>
                            <td class="tdborderbottom">
                              <input type="hidden" class="form-control" value="<?= $data['id'] ?>" name="id_dok<?= $id ?>">
                              <input type="file" class="form-control" id="dok<?= $id ?>" name="dok<?= $id ?>" ? capture>
                            </td>
                          </tr>
                        <?php $id++;
                        } ?>
                        <input type="hidden" value="<?= count($attachment); ?>" class="form-control" name="counter_dok">
                      </tbody>
                    </table>
                  </div>
                </div>

                <h6 class="heading-small text-muted"><b>Step 4</b><br>Upload Lampiran Training</h6>
                <hr class="mt-2 mb-2">

                <div class="pl-5">
                  <div class="form-group form-show-validation row">
                    <?php if ($data_update->lampiran != '') { ?>
                      <div class="col-lg-3">
                        <div class="card">
                          <img src="<?= base_url('assets/img/cover-file.jpg') ?>" class="card-img-top">
                          <div class="card-body text-right">
                            <a class="btn btn-rounded btn-sm btn-outline-primary" href="<?= base_url('uploads/report_attachment/' . $data_update->lampiran) ?>" target="_blank">Lihat file</a>
                          </div>
                        </div>
                      </div>
                      <div class="col-lg-9">
                      <?php } ?>

                      <table style="width: 70%;">
                        <tbody>
                          <tr>
                            <td class="tdborderbottom">Lampiran</td>
                            <td class="tdborderbottom">
                              <input type="file" class="form-control form-control-file" id="lampiran" name="lampiran">
                            </td>
                          </tr>
                        </tbody>
                      </table>
                      <?php if ($data_update->lampiran != '') { ?>
                      </div>
                    <?php } ?>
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

<script>
  function removeRow(counter) {
    $('#row' + counter).remove();
  }

  $('.btn-add-row').click(function() {
    var last_counter = $('#counter_npk').val();
    $('#tb-employee').append('<tr id="row' + last_counter + '"> <td><button class="btn btn-xs btn-danger btn-remove" type="button" onclick="removeRow(' + last_counter + ')">-</button></td> <td class="tdborderbottom p-2"><input type="number" onkeyup="getDetailEmployee(' + last_counter + ')" name="npk[]" id="npk' + last_counter + '" class="form-control tdborder"></td> <td class="tdborderbottom p-2"><input type="text" readonly name="nama[]" id="nama' + last_counter + '" class="form-control tdborder"></td> <td class="tdborderbottom p-2"><input type="text" readonly name="dept[]" id="dept' + last_counter + '" class="form-control tdborder"></td> <td class="tdborderbottom p-2"><input step="0.1" type="number" name="pretest[]" id="pretest' + last_counter + '" class="form-control tdborder"></td> <td class="tdborderbottom p-2"><input step="0.1" type="number" name="posttest[]" id="posttest' + last_counter + '" class="form-control tdborder"></td> <td class="tdborderbottom p-2"><input type="text" placeholder="-" name="levelskill[]" id="levelskill' + last_counter + '" class="form-control tdborder"></td> <td class="tdborderbottom p-2"><input type="text" placeholder="-" name="ket[]" id="ket' + last_counter + '" class="form-control tdborder"></td> </tr>');
    $('#counter_npk').val(parseInt(last_counter) + 1);
  });
</script>

<script>
  function getDetailEmployee(counter) {
    var npk = $('#npk' + counter).val();
    // alert(npk);
    $.ajax({
      type: "POST",
      url: "<?= base_url('admin/getDetailEmployee/') ?>" + npk,
      data: {},
      dataType: "JSON",
      cache: false,
      success: function(result) {
        console.log(result);
        $('#nama' + counter).val(result.NAME);
        $('#dept' + counter).val(result.UNIT_NAME);
      },
      error: function(req, err) {
        // console.log(req);
        // swal(err,req,'error');
      }
    });

  }
</script>


<script type="text/javascript">
  // $(document).ready(function() {
  //   $('.js-example-basic-single').select2();
  // });

  // append_emp(1);

  // function append_emp(index) {
  //   $.ajax({
  //     type: "POST",
  //     url: "<?php echo base_url('admin/list_employee_ajax') ?>",
  //     dataType: "JSON",
  //     data: {},
  //     cache: false,
  //     success: function(data) {
  //       for (i = 0; i < data.length; i++) {
  //         var o = new Option(data[i].NAME, data[i].NPK);
  //         /// jquerify the DOM object 'o' so we can use the html method
  //         $(o).html(data[i].NAME);
  //         $("#nama" + index + 's').append(o);
  //       }
  //     }
  //   });
  // }

  // function update_data(index) {
  //   $.ajax({
  //     type: "POST",
  //     url: "<?php echo base_url('admin/list_employee_ajax') ?>/" + $('#nama' + index + 's option:selected').val(),
  //     dataType: "JSON",
  //     data: {},
  //     cache: false,
  //     success: function(data) {
  //       $('#npk' + index + 't').text(data[0].NPK);
  //       $('#dept' + index + 't').text(data[0].nama_dept);
  //       $('#npk' + index + 'v').val(data[0].NPK);
  //       $('#npk' + index).val(data[0].NPK);
  //       $('#nama' + index).val(data[0].NAME);
  //       $('#dept' + index).val(data[0].nama_dept);
  //     }
  //   });
  // }


  // function addrow() {
  //   var tablebody = $('#emp_table tbody');
  //   var counter = parseInt($('#counter_npk').val()) + 1;
  //   var counter_all = parseInt($('#counter_all').val()) + 1;
  //   var content = "<tr id='row_employee" + counter_all + "'><td class='tdborderbottom' style='padding: 5px;'><input type='hidden' value='' name='npk" + counter_all + "' id='npk" + counter_all + "' class='form-control tdborder'><p id='npk" + counter_all + "t' style='text-align:center;'>-</p></td><td class='tdborderbottom' style='padding: 5px;'><select class='js-example-basic-single form-control' name='nama" + counter_all + "s' id='nama" + counter_all + "s' onchange='update_data(" + counter_all + ");'><option value='-' selected='' disabled=''>-</option></select><input type='hidden' name='nama" + counter_all + "' id='nama" + counter_all + "'></td><td class='tdborderbottom' style='padding: 5px;'><input type='hidden' value='' name='dept" + counter_all + "' id='dept" + counter_all + "' class='form-control tdborder'><p id='dept" + counter_all + "t' style='text-align:center;'>-</p></td><td class='tdborderbottom' style='padding: 5px;'><input type='number' value='0' name='pretest" + counter_all + "' id='pretest" + counter_all + "' class='form-control tdborder'></td><td  class='tdborderbottom'style='padding: 5px;'><input type='number' value='0' name='posttest" + counter_all + "' id='posttest" + counter_all + "' class='form-control tdborder'></td><td  class='tdborderbottom'style='padding: 5px;'><input type='text' placeholder='-' name='levelskill" + counter_all + "' id='levelskill" + counter_all + "' class='form-control tdborder'></td><td class='tdborderbottom' style='padding: 5px;'><input type='text' placeholder='-' name='ket" + counter_all + "' id='ket" + counter_all + "' class='form-control tdborder'></td><td class='tdborderbottom' style='padding: 5px; margin: 5px;'><button class='btn btn-danger btn-sm' title='Delete' onclick='delrow(" + counter_all + ")'> - </button></td></tr>";
  //   tablebody.append(content);

  //   append_emp(counter_all);

  //   $('#counter_npk').val(counter);
  //   $('#counter_all').val(counter_all);
  //   $('.js-example-basic-single').select2();
  // }

  // function delrow(index) {
  //   var counter = parseInt($('#counter_npk').val());
  //   if (counter > 1) {
  //     $('#row_employee' + index).remove();

  //     $('#counter_npk').val(counter - 1);
  //   } else {
  //     alert('Minimal Terdapat 1 Nama Karyawan')
  //   }
  // }

  // $(document).ready(function() {
  // var param = $(".dev_process").val();
  // var key = $(".categoryclass").val();
  // var valtemp = $("#recomenclassmaintemp").val();

  // $.ajax({
  //   type: "POST",
  //   url: "<?php echo base_url('app/get_class') ?>",
  //   dataType: "JSON",
  //   data: {
  //     key: key,
  //     param: param
  //   },
  //   cache: false,
  //   success: function(data) {
  //     var $recomenclass = $('.recomenclass');
  //     $recomenclass.empty();
  //     $recomenclass.append("<option value='-'>Pilih Salah satu</option>");
  //     for (var i = 0; i < data.length; i++) {
  //       // console.log(data[i].class_name.toUpperCase());
  //       if (valtemp.toUpperCase() == data[i].class_name.toUpperCase()) {
  //         $recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "' selected>" +
  //           data[i].class_name + "</option>");
  //       } else {
  //         $recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
  //           data[i].class_name + "</option>");
  //       }
  //     }
  //     if (valtemp == "lainnya") {
  //       $recomenclass.append("<option id='100' value='lainnya' selected>Lainnya</option>");
  //     } else {
  //       $recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
  //     }
  //     $recomenclass.change();
  //   }
  // });

  // $('.dev_process').on('change', function() {
  //   var param = $(this).val();
  //   var key = $(".categoryclass").val();

  //   $.ajax({
  //     type: "POST",
  //     url: "<?php echo base_url('app/get_class') ?>",
  //     dataType: "JSON",
  //     data: {
  //       key: key,
  //       param: param
  //     },
  //     cache: false,
  //     success: function(data) {
  //       var $recomenclass = $('.recomenclass');
  //       $recomenclass.empty();
  //       $recomenclass.append("<option value='-'>Pilih Salah satu</option>");
  //       for (var i = 0; i < data.length; i++) {
  //         $recomenclass.append("<option id='" + data[i].id + "' value='" + data[i].class_name + "'>" +
  //           data[i].class_name + "</option>");
  //       }
  //       $recomenclass.append("<option id='100' value='lainnya'>Lainnya</option>");
  //       $recomenclass.change();
  //     }
  //   });
  // });

  $('#submit').submit(function(e) {
    e.preventDefault();
    $.ajax({
      type: "POST",
      url: "<?php echo base_url('admin/tna_act_report_edit_act_m') ?>",
      data: new FormData(this),
      processData: false,
      contentType: false,
      cache: false,
      async: false,
      success: function(data) {
        // console.log(data);
        if (data == 'success') {
          var r = swal("Data Berhasil Disimpan", "Success", "success");
          window.location.href = "<?= base_url('admin/tna_act_report/mon') ?>";
        } else {
          var r = swal("Data Gagal Disimpan", "Error", "error");
          // window.location.reload();
        }
      },
      error: function(request, status, error) {
        // alert(request.responseText);
        swal(request.responseText, '', 'error');
      }
    });
  });

  // });

  // $('.recomenclass').on('change', function() {
  //   var key = $(this).val();

  //   if (key == "lainnya") {
  //     document.getElementById('lainnya').style.display = 'block';
  //   } else {
  //     document.getElementById('lainnya').style.display = 'none';
  //   }
  // });

  // TRAINER
  //   $("#select-trainer").select2({
  //     tags: [],
  //     minimumInputLength: 2,
  //     minimumResultsForSearch: 10,
  //     ajax: {
  //       url: "<?= base_url('admin/get_request_list_employee') ?>",
  //       dataType: "json",
  //       type: "GET",
  //       data: function(params) {

  //         var queryParameters = {
  //           nama: params.term
  //         }

  //         return queryParameters;
  //       },
  //       processResults: function(data) {
  //         return {
  //           results: $.map(data, function(item) {
  //             return {
  //               text: item.nama,
  //               // slug: item.nama,
  //               id: item.npk
  //             }
  //           })
  //         };
  //       }
  //     }
  //   });
  // })

  // function savenpk() {
  //   $("#txt_npk1").val($('#select-trainer').val());
  // }
  // $(document).ready(function() {
  //   $('#basic-datatables').DataTable();
  // });

  // function showdetail(id) {
  //   $('#modal_na').modal('toggle');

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
  //     type: "POST",
  //     url: "<?= base_url('app/tna_form_detail'); ?>",
  //     dataType: "JSON",
  //     data: {
  //       id: id
  //     },
  //     success: function(result) {
  //       // console.log(result);
  //       var text_nama = '';
  //       var text_nama_temp = result.nama_karyawan.split(",");
  //       if (text_nama_temp.length > 1) {
  //         for (i = 0; i < text_nama_temp.length; i++) {
  //           text_nama += (i + 1) + '. ' + text_nama_temp[i] + '\n';
  //           // alert(text_nama_temp[i]);
  //         }
  //       } else {
  //         text_nama = '1. ' + result.nama;
  //       }
  //       $('#nama').text(text_nama);
  //       $('#jenis_pengembangan').val(result.class_tipe);
  //       $('#kategori').val(result.class_category);
  //       $('#proses_pengembangan').val(result.type_process);
  //       $('#judulpengembangan').val(result.class_name);
  //       if (result.class_name == 'lainnya') {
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

  // $(document).ready(function() {
  //   $('.datepicker').datepicker();
  // $("#add").click(function(){
  // 	$("#add-tna").modal();
  //     $('.datepicker').datepicker();
  // 	$('.select-modal').select2({
  // 		theme: "bootstrap",
  // 	});
  // });
  // });



  // function savedata() {
  //   var kode_request = '';
  //   var createby = $('#createby').val();
  //   var nama_training = $('#nama_training').val();
  //   var lokasi = $('#lokasi').val();
  //   var tgltraining = $('#tgltraining').val();
  //   var trainer = $('#trainer').val();
  //   var durasi_training = $('#durasi_training').val();
  //   var pemahaman_peserta = $('#pemahaman_peserta').val();
  //   var catatan = $('#catatan').val();

  //   var counter_npk = $('#counter_all').val();

  //   var data_emp = '';
  //   for (i = 0; i < counter_npk; i++) {
  //     data_emp += $('#npk' + i + 'v').val() + '&&&' + $('#nama' + i + 'v').val() + '&&&' + $('#dept' + i + 'v').val() + '&&&' + $('#pretest' + i).val() + '&&&' + $('#posttest' + i).val() + '&&&' + $('#levelskill' + i).val() + '&&&' + $('#ket' + i).val() + '|||';
  //   }

  //   var dok1 = $('#dok1').val();
  //   var dok2 = $('#dok2').val();
  //   var dok3 = $('#dok3').val();
  //   var dok4 = $('#dok4').val();
  //   var dok5 = $('#dok5').val();
  //   var dok6 = $('#dok6').val();

  // $.ajax({
  //   type: "POST",
  //   url: "<?php echo base_url('admin/tna_act_report_add_act') ?>",
  //   // dataType: "JSON",
  //   data: {
  //     kode_request:kode_request,
  //     createby: createby, 
  //     nama_training:nama_training,
  //     lokasi:lokasi,
  //     tgltraining:tgltraining,
  //     trainer:trainer,
  //     durasi_training:durasi_training,
  //     pemahaman_peserta:pemahaman_peserta,
  //     catatan:catatan,
  //     dok1:dok1,
  //     dok2:dok2,
  //     dok3:dok3,
  //     dok4:dok4,
  //     dok5:dok5,
  //     dok6:dok6,
  //     data_emp:data_emp
  //   },
  //   success: function (data) {
  //     alert('berhasil');
  //     console.log(data);
  //   }
  // });

  // }
</script>

</body>

</html>