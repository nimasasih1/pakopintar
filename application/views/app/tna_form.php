<?php
$roles_id   = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name  = $_SESSION['sess_userdata_pakopintar']['roles_name'];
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
          <h1 class="mb-3 mt-3">TNA Request</h1>
          <!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
        </div>
        <!-- <div class="ml-auto">
					<a href="#" class="btn btn-info btn-round">Manage</a>
				</div> -->
      </div>
    </div>
  </div>

  <div class="container mt--5">
    <div class="page-inner mt--3">

      <div class="card">
        <div class="card-header">
          <div class="col text-right">
            <button class="mt-2 btn btn-primary btn-icon-only btn-sm" id="add"><i class="fa fa-plus"></i></button>
          </div>
        </div>
        <div class="card-body">
          <div class="row mt-4">
            <div class="col-md-8 mx-auto text-center">
              <span class="badge badge-primary badge-pill">Pengajuan</span>
              <h1 class="mt-0"><b>TNA (Form Permintaan Training)</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">
          <div class="table-responsive">
            <table id="basic-datatables" class="display table table-hover">
              <thead class="thead-light">
                <tr class="text-center">
                  <th>NO</th>
                  <th>NPK</th>
                  <th>Nama</th>
                  <th>Judul Training</th>
                  <th>Agenda</th>
                  <th>Status</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php $no = 1;
                foreach ($request_tna as $key => $value) : ?>
                  <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $value['npk']; ?></td>
                    <td><?= $value['nama']; ?></td>
                    <td><?= $value['class_name']; ?></td>
                    <td><?= $value['start_date']; ?> s/d <?= $value['end_date']; ?></td>
                    <td class="text-center">
                      <span class="badge badge-success badge-pill mt-1" style="font-size:10px;">
                        <?= $value['step_status']; ?>
                      </span>
                    </td>
                    <td><button class="btn btn-primary btn-sm" onclick="showdetail();" title="Show Detail"><i class="fas fa-eye"></i></button></td>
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



<div class="modal fade" id="add-tna" tabindex="-1" role="dialog" aria-labelledby="addUsers" aria-hidden="true">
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
                  <!-- <div class="col-md-6">
                    <div class="form-group">
                      <label class="form-control-label text-default" for="exampleDatepicker">TANGGAL SELESAI</label>
                      <div class="input-group input-group-merge">
                        <input class="form-control datepicker text-default" data-date-format="yyyy-mm-dd" placeholder="Select date" name="end_date" autocomplete="off" required>
                        <div class="input-group-append">
                          <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                        </div>
                      </div>
                    </div>
                  </div> -->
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

<?php $this->load->view('app/base/base_js');  ?>

<script type="text/javascript">
  function showdetail() {
    $('#detail_na').modal();
    $('#detail_na').show();
  }
  $('#tb-kelas').DataTable({});
  $('#basic-datatables').DataTable();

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

  $(document).ready(function() {
    $('.recomenclass').on('change', function() {
      var key = $(this).val();
      console.log(key);

      if (key == "lainnya") {
        document.getElementById('lainnya').style.display = 'block';
      }

    });
  })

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


</body>

</html>