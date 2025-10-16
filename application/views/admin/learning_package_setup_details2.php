<?php $this->load->view('admin/base/header');  ?>

<style type="text/css">
.setting-sub-head {
    font-size: 14px !important;
    font-weight: bold !important;
    color: #6861CE !important;
}

ul.select2-results__options li:first-child {
    display: none;
}

.bg-class {
    background-color: #0ac !important;
    background-image: url('http://192.168.10.49/pakopintar2/uploads/class_cover/707172ed2c8add2284546bf5645csb975.jpg');
    background-size: cover;
}
</style>

<div class="main-panel">
    <div class="container">
        <div class="panel-header bg-primary-gradient bg-class">
            <div class="page-inner py-5">
                <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row ">
                    <div>
                        <h2 class="text-light pb-2 fw-bold"><?= $detail_package['package_name'] ?></h2>
                        <!-- <h5 class="text-light op-7 mb-2">Created by <?= $detail_package['create_by_name'] ?></h5> -->
                    </div>
                    <div class="ml-md-auto py-2 py-md-0">
                        <a href="#" class="btn btn-success btn-round">Package Aktif</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="page-inner mt--5">
            <form method="POST" enctype="multipart/form-data">
                <div class="row mt-2">
                    <div class="col-md-9">
                        <div class="card full-height">
                            <div class="card-body">

                                <?php $this->load->view('admin/base/learning_package_setup_menu_nav');  ?>


                                <div class="form-group form-show-validation row">
                                    <label for="name"
                                        class="col-lg-12 col-md-12 col-sm-12 mt-sm-2 text-left setting-sub-head">Informasi
                                        Package</label>
                                    <label class="col-lg-12 text-muted">Pengaturan tentang informasi package, berikan
                                        deskripsi jelas dan singkat agar user mengetahui isi konten package</label>
                                </div>

                                <div class="form-group form-show-validation row">
                                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Nama
                                        Package</label>
                                    <div class="col-lg-6 col-md-9 col-sm-8">
                                        <input type="text" class="form-control" id="txt_nama_kelas"
                                            name="txt_nama_kelas" required
                                            value="<?= $detail_package['package_name'] ?>">
                                        <input type="hidden" name='setup_id' value="<?= $detail_package['id'] ?>">
                                    </div>
                                </div>

                                <div class="form-group form-show-validation row">
                                    <label for="name"
                                        class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Deskripsi</label>
                                    <div class="col-lg-6 col-md-9 col-sm-8">
                                        <textarea class="form-control" required="" rows="5" required=""
                                            name="txt_deskripsi"><?= $detail_package['description'] ?></textarea>
                                    </div>
                                </div>

                                <div class="form-group form-show-validation row">
                                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Departemen
                                    </label>
                                    <div class="col-lg-4 col-md-9 col-sm-8">
                                        <select class="form-control select" name="opt_dept">
                                            <option selected disabled>-</option>
                                            <?php foreach ($list_dept as $key => $value) { ?>
                                            <option value="<?= $value['id'] ?>"
                                                <?= $detail_package['dept'] == $value['id'] ? 'selected' : '' ?>>
                                                <?= $value['nama_dept'] ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group form-show-validation row ">
                                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Trainer
                                    </label>
                                    <div class="col-lg-5 col-md-9 col-sm-8">
                                        <select class="form-control select" name="opt_trainer">
                                            <option selected disabled>-</option>
                                            <?php foreach ($list_trainer as $key => $value) { ?>
                                            <option value="<?= $value['npk'] ?>"
                                                <?= $detail_package['trainer'] == $value['npk'] ? 'selected' : '' ?>>
                                                <?= $value['trainer_name'] ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>


                                <div class="form-group form-show-validation row">
                                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Nilai minimum
                                    </label>
                                    <div class="col-lg-2 col-md-9 col-sm-8">
                                        <input type="number" min="1" max="100" class="form-control" id="txt_min_nilai"
                                            name="txt_min_nilai" value="<?= $detail_package['minimum_score'] ?>"
                                            required>
                                    </div>
                                </div>

                            </div>
                            <div class="card-footer">
                                <div class="form-group form-show-validation row">
                                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left"></label>
                                    <div class="col-lg-3 col-md-9 col-sm-8">
                                        <input type="submit" class="btn btn-success btn-lg" value="Simpan"
                                            name="btn_simpan">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>



</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>
<script type="text/javascript">
$(document).ready(function() {
    // TRAINER
    $("#select-trainer").select2({
        tags: [],
        multiple: true,
        // tokenSeparators: [',', ' '],
        minimumInputLength: 2,
        minimumResultsForSearch: 10,
        ajax: {
            url: "<?= base_url('admin/get_request_list_employee2') ?>",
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



});
</script>

</body>

</html>