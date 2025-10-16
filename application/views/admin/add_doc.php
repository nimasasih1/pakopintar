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
          <h1 class="mb-3 mt-3">Add Training Certificate</h1>
          <!-- <h5 class="op-7 mb-3">Temukan daftar kelas yang cocok sesuai dengan departemen dan kebutuhan kamu</h5> -->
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
              <h1 class="mt-0"><b>Add Training Certificate</b></h1>
              <h5 class="mt-0"><b>PAKO GROUP</b></h5>
            </div>
          </div>

          <hr style="width:30%">

          <div class="row justify-content-center m-0">
            <div class="col-md-10">
              <?php echo form_open_multipart('admin/submitnewdoc') ?>
              <hr class="mt-2 mb-2">
              <div class="pl-5">
                <!-- <div class="form-group form-show-validation row ">
                  <label for="name" class="col-lg-3 col-md-3 col-sm-3 mt-sm-2 text-left">Dibuat Oleh </label>
                  <div class="col-lg-9 col-md-9 col-sm-8">
                    <input value="<? echo $his_training[$i]['CREATE_BY'] ?>" type="text" class="form-control" name="create_by" id="create_by" readonly>
                  </div>
                </div> -->

                <?php foreach ($his_training as $value) {
                  $stat01 = 0; ?>
                  <div class="form-group form-show-validation row ">
                    <input type="hidden" class="form-control" name="npk[]" id="npk" value="<?php echo  $value['NPK'] ?>" readonly>
                    <input type="hidden" class="form-control" name="id[]" id="id" value="<?php echo $value['SEQ'] ?>" readonly>
                    <input type="hidden" class="form-control" name="title[]" id="title" value="<?php echo $value['TITLE'] ?>" readonly>
                    <input type="hidden" class="form-control" name="place[]" id="place" value="<?php echo $value['PLACE'] ?>" readonly>
                    <input type="hidden" class="form-control" name="end[]" id="end" value="<?php echo $value['END_DATE'] ?>" readonly>
                    <label for="text" class="col-lg-3 col-md-5 col-sm-3 mt-sm-2 text-left">
                      <? echo $value['TITLE'] ?>
                    </label>
                    <div class="row">
                      <div class=" col-md-4">
                        <input type="text" value="<?php echo $value['TITLE'] ?>" class="form-control" name="kadal" id="kadal" readonly>
                      </div>
                      <div class="col-md-3">
                        <input type="date" value="<?php echo date("Y-m-d", strtotime($value['START_DATE'])) ?>" class="form-control" name="date[]" id="date" readonly>
                      </div>
                      <div class="col-md-3">
                        <input type="file" class="form-control" name="softcopy[]" id="softcopy" readonly value="TEST">
                      </div>
                      <div class="col-md-2">

                        <?php foreach ($sertif as $key => $value1) {
                          if ($value1['title'] == $value['TITLE'] && $value1['place'] == $value['PLACE'] && $value1['end_date'] == $value['END_DATE']) {
                            $stat01 = 1;
                            $valtemp = $value1['client_name'];
                          }
                        } ?>
                        <?php if ($stat01 == 1) { ?>

                          <i class="fa fa-check text-success" aria-hidden="true"></i>
                          <input type="text" value="<?php echo base_url() . '/' . $value1['full_path']; ?>" class="form-control" name="file[]" id="file" readonly>
                          <img src="<?php echo $value1['full_path']; ?>">
                        <?php }  ?>
                      </div>
                    </div>
                  </div>
                <?php } ?>

                <div class="table-responsive mt-4">
                  <div class="col text-center mr-2">
                    <a href="<?= base_url('admin/tna_act_report') ?>" class="btn btn-danger btn-sm" title="Kembali">Kembali</a>
                    <button type="submit" class="btn btn-primary btn-sm" id="sub">Submit</button>
                  </div>
                </div>
                <?php echo form_close() ?>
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