<?php
$roles_id   = $_SESSION['sess_userdata_pakopintar']['roles_id'];
$roles_name  = $_SESSION['sess_userdata_pakopintar']['roles_name'];
?>

<?php $this->load->view('admin/base/header');  ?>
<!-- <style type="text/css">
  .child-class {
		display: block;
		width: 100%;
		height: 180px;
		overflow: hidden; 
		border-radius: 4px 4px 0px 0px;
		background-size: cover;
		background-position: center;
	}

	.child-class-title {
		padding: 10px;
		height: 35px;
		font-size: 15px;
		font-weight: bold;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-bottom: 0px !important;
	}

	.child-class-mini-desc {
		padding: 10px;
		height: 40px;
		font-size: 11px;
		overflow: hidden;
		text-overflow: ellipsis;
		padding-bottom: 0px !important;
	}

	.card-child-class {
		padding: 0px !important;
	}
</style> -->

<div class="main-panel">
  <div style="height:8%;"></div>
  <div class="bg-primary2 pt-4 pb-5">
    <div class="container-fluid ml-lg-3 text-white py-2">
      <div class="d-flex align-items-center">
        <div class="mr-3">
          <h1 class="mb-3 mt-3">Leaderboard</h1>
        </div>
        <div class="ml-auto mr-4">
          <a href="<?= base_url('admin/setting_class_leaderboard'); ?>" class="btn active btn-primary btn-round mr-2">Setting Class</a>
          <a href="<?= base_url('admin/leaderboard'); ?>" class="btn btn-white btn-round mr-2">Data Leaderboard</a>
          <a href="<?= base_url('admin/leaderboard_settings'); ?>" class="btn btn-white btn-round mr-2">Pengaturan Leaderboard</a>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="add_class_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-body">
          <form action="<?= base_url('admin/add_class_leaderboard') ?>" id="form_add_class" method="post">
            <div class="form-group">
              <label for="">CLASS</label>
              <select name="id_class" id="id_class" class="form-control selectpicker" required>
                <option value="" selected disabled>-</option>
                <?php foreach ($master_class as $value) { ?>
                  <option value="<?= $value['id'] ?>"><?= $value['class_name'] ?></option>
                <?php } ?>
              </select>
            </div>
            <div class="form-group">
              <label class="form-control-label">GOL / KJ</label>
              <select name="gol" id="gol" class="form-control selectpicker" required>
                <option value="" selected disabled> - </option>
                <option value="7">7</option>
                <option value="6">6</option>
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="12">1 & 2</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-control-label">START DATE</label>
              <input type="date" class="form-control" required name="start_date">
            </div>
            <div class="form-group">
              <label class="form-control-label">END DATE</label>
              <input type="date" class="form-control" required name="end_date">
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-rounded btn-outline-secondary" data-dismiss="modal">Close</button>
          <button type="submit" form="form_add_class" class="btn btn-rounded btn-primary">Save</button>
        </div>
      </div>
    </div>
  </div>

  <div class="container mt--2">
    <div class="page-inner">

      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-primary">
              <div class="row">
                <div class="col">
                  <h6 style="color: white;">Class active leaderboard</h6>
                </div>
                <div class="col text-right">
                  <button class="btn btn-success btn-md" id="add_class_modal" data-toggle="modal" data-target="#add_class_modal">Add Class</button>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-lg-2">
                  <div class="nav flex-column nav-pills nav-secondary nav-pills-no-bd" id="v-pills-tab-without-border" role="tablist" aria-orientation="vertical">
                    <a class="nav-link" id="v-pills-messages-tab-nobd" data-toggle="pill" href="#v-pills-messages-nobd" role="tab" aria-controls="v-pills-messages-nobd" aria-selected="false">Gol 1 & 2</a>
                    <a class="nav-link" id="v-pills-profile-tab-nobd" data-toggle="pill" href="#v-pills-profile-nobd" role="tab" aria-controls="v-pills-profile-nobd" aria-selected="false">Gol 3</a>
                    <a class="nav-link active" id="v-pills-home-tab-nobd" data-toggle="pill" href="#v-pills-home-nobd" role="tab" aria-controls="v-pills-home-nobd" aria-selected="true">Gol 4</a>
                    <a class="nav-link" id="v-pills-home2-tab-nobd" data-toggle="pill" href="#Gol5" role="tab" aria-controls="v-pills-home2-nobd" aria-selected="false">Gol 5</a>
                    <a class="nav-link" id="v-pills-home6-tab-nobd" data-toggle="pill" href="#Gol6" role="tab" aria-controls="v-pills-home6-nobd" aria-selected="false">Gol 6</a>
                    <a class="nav-link" id="v-pills-home7-tab-nobd" data-toggle="pill" href="#Gol7" role="tab" aria-controls="v-pills-home7-nobd" aria-selected="false">Gol 7</a>
                  </div>
                </div>
                <div class="col-7 col-md-8">
                  <div class="tab-content" id="v-pills-without-border-tabContent">
                    <div class="tab-pane fade show active" id="v-pills-home-nobd" role="tabpanel" aria-labelledby="v-pills-home-tab-nobd">
                      <div class="row">
                        <?php foreach ($list_class as $value) {
                          if ($value['gol'] == '4') { ?>
                            <div class="col-lg-4">
                              <div class="card">
                                <div class="card-body card-child-class">
                                  <!-- <div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/' . $value['img']) ?>');"></div> -->
                                  <img src="<?= base_url('uploads/class_cover/' . $value['img']) ?>" alt="" class="img-fluid">
                                  <div class="child-class-title"><?= $value['class_name'] ?></div>
                                  <hr>
                                  <div class="child-class-mini-desc text-muted"><?= $value['description'] ?></div>
                                  <div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">
                                  </div>
                                </div>
                                <div class="card-footer text-right">
                                  <a class="btn btn-sm btn-danger" href="<?= base_url('admin/delete_class_leaderboard/' . $value['id']); ?>">Delete</a>
                                </div>
                              </div>
                            </div>
                        <?php }
                        } ?>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-profile-nobd" role="tabpanel" aria-labelledby="v-pills-profile-tab-nobd">
                      <div class="row">
                        <?php foreach ($list_class as $value) {
                          if ($value['gol'] == '3') { ?>
                            <div class="col-lg-4">
                              <div class="card">
                                <div class="card-body card-child-class">
                                  <!-- <div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/' . $value['img']) ?>');"></div> -->
                                  <img src="<?= base_url('uploads/class_cover/' . $value['img']) ?>" alt="" class="img-fluid">
                                  <div class="child-class-title"><?= $value['class_name'] ?></div>
                                  <hr>
                                  <div class="child-class-mini-desc text-muted"><?= $value['description'] ?></div>
                                  <div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">
                                  </div>
                                </div>
                                <div class="card-footer text-right">
                                  <a class="btn btn-sm btn-danger" href="<?= base_url('admin/delete_class_leaderboard/' . $value['id']); ?>">Delete</a>
                                </div>
                              </div>
                            </div>
                        <?php }
                        } ?>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="v-pills-messages-nobd" role="tabpanel" aria-labelledby="v-pills-messages-tab-nobd">
                      <div class="row">
                        <?php foreach ($list_class as $value) {
                          if ($value['gol'] == '12') { ?>
                            <div class="col-lg-4">
                              <div class="card">
                                <div class="card-body card-child-class">
                                  <!-- <div class="child-class" style="background-image: url('<?= base_url('uploads/class_cover/' . $value['img']) ?>');"></div> -->
                                  <img src="<?= base_url('uploads/class_cover/' . $value['img']) ?>" alt="" class="img-fluid">
                                  <div class="child-class-title"><?= $value['class_name'] ?></div>
                                  <hr>
                                  <div class="child-class-mini-desc text-muted"><?= $value['description'] ?></div>
                                  <div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">
                                  </div>
                                </div>
                                <div class="card-footer text-right">
                                  <a class="btn btn-sm btn-danger" href="<?= base_url('admin/delete_class_leaderboard/' . $value['id']); ?>">Delete</a>
                                </div>
                              </div>
                            </div>
                        <?php }
                        } ?>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="Gol5" role="tabpanel" aria-labelledby="v-pills-home2-tab-nobd">
                      <div class="row">
                        <?php foreach ($list_class as $value) {
                          if ($value['gol'] == '5') { ?>
                            <div class="col-lg-4">
                              <div class="card">
                                <div class="card-body card-child-class">
                                  <!-- <div class="child-class" style="background-image: url('<? //= base_url('uploads/class_cover/' . $value['img']) 
                                                                                              ?>');"></div> -->
                                  <img src="<?= base_url('uploads/class_cover/' . $value['img']) ?>" alt="" class="img-fluid">
                                  <div class="child-class-title"><?= $value['class_name'] ?></div>
                                  <hr>
                                  <div class="child-class-mini-desc text-muted"><?= $value['description'] ?></div>
                                  <div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">
                                  </div>
                                </div>
                                <div class="card-footer text-right">
                                  <a class="btn btn-sm btn-danger" href="<?= base_url('admin/delete_class_leaderboard/' . $value['id']); ?>">Delete</a>
                                </div>
                              </div>
                            </div>
                        <?php }
                        } ?>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="Gol6" role="tabpanel" aria-labelledby="v-pills-home6-tab-nobd">
                      <div class="row">
                        <?php foreach ($list_class as $value) {
                          if ($value['gol'] == '6') { ?>
                            <div class="col-lg-4">
                              <div class="card">
                                <div class="card-body card-child-class">
                                  <!-- <div class="child-class" style="background-image: url('<? //= base_url('uploads/class_cover/' . $value['img']) 
                                                                                              ?>');"></div> -->
                                  <img src="<?= base_url('uploads/class_cover/' . $value['img']) ?>" alt="" class="img-fluid">
                                  <div class="child-class-title"><?= $value['class_name'] ?></div>
                                  <hr>
                                  <div class="child-class-mini-desc text-muted"><?= $value['description'] ?></div>
                                  <div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">
                                  </div>
                                </div>
                                <div class="card-footer text-right">
                                  <a class="btn btn-sm btn-danger" href="<?= base_url('admin/delete_class_leaderboard/' . $value['id']); ?>">Delete</a>
                                </div>
                              </div>
                            </div>
                        <?php }
                        } ?>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="Gol7" role="tabpanel" aria-labelledby="v-pills-home7-tab-nobd">
                      <div class="row">
                        <?php foreach ($list_class as $value) {
                          if ($value['gol'] == '7') { ?>
                            <div class="col-lg-4">
                              <div class="card">
                                <div class="card-body card-child-class">
                                  <!-- <div class="child-class" style="background-image: url('<? //= base_url('uploads/class_cover/' . $value['img']) 
                                                                                              ?>');"></div> -->
                                  <img src="<?= base_url('uploads/class_cover/' . $value['img']) ?>" alt="" class="img-fluid">
                                  <div class="child-class-title"><?= $value['class_name'] ?></div>
                                  <hr>
                                  <div class="child-class-mini-desc text-muted"><?= $value['description'] ?></div>
                                  <div class="row mb-3" style="padding: 10px; padding-bottom: 0px;">
                                  </div>
                                </div>
                                <div class="card-footer text-right">
                                  <a class="btn btn-sm btn-danger" href="<?= base_url('admin/delete_class_leaderboard/' . $value['id']); ?>">Delete</a>
                                </div>
                              </div>
                            </div>
                        <?php }
                        } ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <?php $this->load->view('admin/base/base_js');  ?>

  <script>
    // function showtrainer(){
    //     var id_class = $('#id_class option:selected').val();

    //     $.ajax({
    //         type : "POST",
    //         url  : "<?= base_url('admin/showtrainer'); ?>",
    //         dataType : "JSON",
    //         data : {id_class : id_class
    //             },  
    //         success: function(result){
    //             console.log(result);
    //             $('#trainer').val(result.npk);
    //         }
    //     });
    // }
  </script>

  <script>
    <?php if ($this->session->flashdata('success') != null) { ?>
      swal('success', '<?= $this->session->flashdata('success') ?>', 'success');
    <?php } elseif ($this->session->flashdata('error') != null) { ?>
      swal('error', '<?= $this->session->flashdata('error') ?>', 'error');
    <?php } ?>
  </script>

  </body>

  </html>