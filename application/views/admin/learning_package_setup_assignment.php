<?php $this->load->view('admin/base/header'); ?>
<!-- <link href="<?= base_url(); ?>/assets/vendor/summernote/summernote.min.css" rel="stylesheet"> -->
<!-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">  -->
<!-- <link rel="stylesheet" type="text/css" href="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/codemirror.css">
<link rel="stylesheet" type="text/css" href="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/theme/monokai.css"> -->

<div class="main-panel">
    <div class="container">
        <div class="panel-header bg-primary-gradient">
            <div class="page-inner py-5">
                <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                    <div>
                        <h2 class="text-white pb-2 fw-bold"><?= $detail_package['package_name'] ?></h2>
                        <!-- <h5 class="text-white op-7 mb-2">Created by <?= $detail_package['create_by_name'] ?></h5> -->
                    </div>
                    <div class="ml-md-auto py-2 py-md-0">
                        <!-- <a href="#" class="btn btn-white btn-border btn-round mr-2">Manage</a> -->
                        <a href="#" class="btn btn-success btn-round">Kelas Aktif</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-inner mt--5">


            <div class="row mt-2">

                <div class="col-md-9">

                    <div class="card full-height">

                        <div class="card-body">
                            <?php $this->load->view('admin/base/learning_package_setup_menu_nav'); ?>

                            <div class="col-md-12 mb-4 text-right">
                                <button class="btn btn-outline-primary" data-toggle="modal"
                                    data-target="#modalAssignment" data-toggle2="tooltip" data-placement="top"
                                    title="Tooltip on top"><i class="fas fa-plus"></i> Buat Assignment</button>
                            </div>

                            <div class="modal fade" id="modalAssignment" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-lg" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title">
                                                Buat Assignment
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form method="POST">
                                            <div class="modal-body">

                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group form-group-default">
                                                            <label>KASUS</label>
                                                            <textarea class="form-control" id="summernote" rows="10"
                                                                name="inp_kasus"></textarea>
                                                        </div>

                                                        <div class="form-group form-group-default">
                                                            <label>SOAL 1</label>
                                                            <input type="text" name="inp_soal_1" class="form-control">
                                                        </div>

                                                        <div class="form-group form-group-default">
                                                            <label>SOAL 2</label>
                                                            <input type="text" name="inp_soal_2" class="form-control">
                                                        </div>

                                                        <div class="form-group form-group-default">
                                                            <label>SOAL 3</label>
                                                            <input type="text" name="inp_soal_3" class="form-control">
                                                        </div>


                                                    </div>



                                                </div>

                                            </div>
                                            <div class="modal-footer border-0">
                                                <input type="submit" class="btn btn-primary" value="Tambahkan"
                                                    name="btn_add_assignment">
                                                <button type="button" class="btn btn-danger"
                                                    data-dismiss="modal">Tutup</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>


                            <?php $n = 1;
							foreach ($list_assignment as $key => $value) { ?>

                            <div class="card">
                                <div class="card-header bg-secondary text-light">
                                    <div class="row">
                                        <div class="col-8">
                                            Tugas #<?= $n++ ?>
                                        </div>
                                        <div class="col-4">
                                            <form method="POST">
                                                <input type="hidden" name="id_asgn" value="<?= $value['id'] ?>">
                                                <input type="submit" class="pull-right" name="DELETE" value="DELETE">
                                            </form>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-body">
                                    <span class="text-muted">KASUS</span>
                                    <p><?= $value['kasus'] ?></p>

                                    <hr>
                                    <?php if ($value['soal_1'] != '') { ?>
                                    <span class="text-muted">SOAL 1</span>
                                    <p><?= $value['soal_1'] ?></p>
                                    <?php } ?>

                                    <?php if ($value['soal_2'] != '') { ?>
                                    <span class="text-muted">SOAL 1</span>
                                    <p><?= $value['soal_2'] ?></p>
                                    <?php } ?>

                                    <?php if ($value['soal_3'] != '') { ?>
                                    <span class="text-muted">SOAL 1</span>
                                    <p><?= $value['soal_3'] ?></p>
                                    <?php } ?>
                                </div>
                            </div>

                            <?php } ?>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>




</div>







</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js'); ?>

<!-- <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>  -->

<!-- summernote -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<script src="<?= base_url(); ?>/assets/vendor/summernote/summernote.min.js"></script>

<!-- <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/codemirror.js"></script> -->
<!-- <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/codemirror/3.20.0/mode/xml/xml.js"></script> -->
<!-- <script type="text/javascript" src="//cdnjs.cloudflare.com/ajax/libs/codemirror/2.36.0/formatting.js"></script> -->


<script type="text/javascript">
$(document).ready(function() {
    $('.collapse').collapse();

    $('#basic-datatables').DataTable();

    // $('[data-toggle2="tooltip"]').tooltip()

});

$(document).ready(function() {
    $('#summernote').summernote();
});
</script>



</body>

</html>