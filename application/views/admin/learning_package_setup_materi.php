<?php $this->load->view('admin/base/header'); ?>

<?php

function formatSizeUnits($bytes)
{
	if ($bytes >= 1073741824) {
		$bytes = number_format($bytes / 1073741824, 2) . ' TB';
	} elseif ($bytes >= 1048576) {
		$bytes = number_format($bytes / 1048576, 2) . ' GB';
	} elseif ($bytes >= 1024) {
		$bytes = number_format($bytes / 1024, 2) . ' MB';
	} elseif ($bytes > 1) {
		$bytes = $bytes . ' KB';
	} elseif ($bytes == 1) {
		$bytes = $bytes . ' byte';
	} else {
		$bytes = '0 bytes';
	}

	return $bytes;
}

?>

<style type="text/css">
.btn_del_vid {
    cursor: pointer;
}
</style>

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
                        <a href="#" class="btn btn-success btn-round">Package Aktif</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-inner mt--5">
            <div class="row mt--2">
                <div class="col-md-10 col-xs-12">
                    <div class="card full-height">
                        <div class="card-body">
                            <?php $this->load->view('admin/base/learning_package_setup_menu_nav'); ?>

                            <div class="card" style="border:1px solid #e3ebf6; box-shadow: none;">
                                <button class="btn btn-primary btn-round ml-auto btn-sm mb-2 mt-2 mr-2"
                                    data-toggle="modal" data-target="#addRowModal">
                                    <i class="fa fa-plus"></i>
                                    Mapping Kelas Baru
                                </button>
                                <div class="table-responsive">
                                    <table id="add-row" class="table table-striped">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>CLASS_ID</th>
                                                <th>CLASS NAME</th>
                                                <th>CATEGORY</th>
                                                <th>TRAINER</th>
                                                <th>CREATED</th>
                                                <th>PUBLISH</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php foreach ($list_materi as $key => $value) {
												//echo $value['private_emp']; 
												?>
                                            <tr>
                                                <td class="text-center"><span
                                                        class="badge btn-outline-primary"><?= $value['id'] ?></span>
                                                </td>
                                                <td><a href="<?= base_url('admin/learning_class_setup/') . $value['class_id'] ?>"
                                                        class="td-link"><?= $value['class_name'] ?></a></td>
                                                <td><?= $value['class_category'] ?></td>
                                                <td><?= $value['trainer'] ?></td>
                                                <td><?= $value['creation_date'] ?></td>
                                                <td>
                                                    <?php if ($value['is_publish'] == 'Y') {
															echo "<span class='badge badge-primary'>Dipublish</span>";
														} else {
															echo "<span class='badge badge-danger'>Tidak</span>";
														} ?>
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


    <!-- Modal -->

    <div class="modal fade" id="modal_tipe_materi" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false"
        data-backdrop="static">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        BUAT MATERI
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="form-group">
                                <label for="exampleInputEmail1 col-md-3">Jenis Materi</label>
                                <select class="form-control select" id="opt_jenis_materi" style="width: 100%;">
                                    <option value="MAT1">Video</option>
                                    <option value="MAT2">PDF</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-12">
                        <center>
                            <button type="button" onClick="add_materi()" class="btn btn-primary mb-4"
                                name="btn_jenis_materi" id="btn_jenis_materi">Pilih</button>
                        </center>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- modal upload video -->
    <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false"
        data-backdrop="static">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        Mapping class
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"
                        id="btn_close_modal_upload">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <!-- Upload Form -->
                <form method="POST" enctype="multipart/form-data" id="videoUploadForm"
                    action="<?= base_url('admin/add_mapping_kelas/' . html_escape($id_package)); ?>">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <select id="select-kelas" class="form-control" name="opt-kelas" required>
                                    <?php foreach ($list_kelas as $key => $vl) { ?>
                                    <option selected value="<?= $vl['id'] ?>"><?= $vl['class_name'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary" id="uploadBtn">Simpan</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>







</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js'); ?>


<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script>
$(document).ready(function() {

    <?php if (!empty($error)) { ?>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        html: '<?= $error ?>'
    });
    <?php } ?>


});
</script>

</body>

</html>