<?php $this->load->view('admin/base/header');  ?>

<style>
.td-link {
    font-weight: bold;
    color: #0b0b0b;
}

.td-link:hover {
    color: #000;
}

.card-title {
    font-weight: bold;
}
</style>

<div class="main-panel">
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title text-primary">PAKO PINTAR</h4>
                <ul class="breadcrumbs">
                    <li class="nav-home">
                        <a href="<?= base_url() ?>">
                            <i class="flaticon-home"></i>
                        </a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">List Package</a>
                </ul>
            </div>
            <div class="row">

                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">LIST Package</h4>
                                <button class="btn btn-primary btn-round ml-auto btn-sm" data-toggle="modal"
                                    data-target="#addRowModal">
                                    <i class="fa fa-plus"></i>
                                    Buat Package Baru
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- Modal -->
                            <div class="modal fade" id="addRowModal" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title">
                                                BUAT PACKAGE BARU
                                            </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form method="POST"
                                            action="<?= base_url('admin/f_learning_class_buat_package') ?>">
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col-sm-12">
                                                        <div class="form-group form-group-default">
                                                            <label>Nama Package</label>
                                                            <input id="addName" name="nama_package" type="text"
                                                                class="form-control" placeholder="Tuliskan nama package"
                                                                required>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0">
                                                <button type="submit" id="addRowButton"
                                                    class="btn btn-primary">Buat</button>
                                                <button type="button" class="btn btn-danger"
                                                    data-dismiss="modal">Tutup</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="add-row" class="table table-striped">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>CLASS_ID</th>
                                            <th>PACKAGE NAME</th>
                                            <th>DEPT</th>
                                            <th>CLASS</th>
                                            <th>TRAINER</th>
                                            <th>CREATED DATE</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php foreach ($list_package as $key => $value) {
											//echo $value['private_emp']; 
										?>
                                        <tr>
                                            <td class="text-center"><span
                                                    class="badge btn-outline-primary"><?= $value['id'] ?></span></td>
                                            <td><a href="<?= base_url('admin/learning_package_setup/') . $value['id'] ?>"
                                                    class="td-link"><?= $value['package_name'] ?></a></td>
                                            <td><?= $value['dept'] ?></td>
                                            <td><?= $value['n_class'] ?></td>
                                            <td><?= $value['trainer_name'] ?></td>
                                            <td><?= $value['created_date'] ?></td>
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


</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
$(document).ready(function() {
    $('#basic-datatables').DataTable({
        "pageLength": 10
    });

    $('#multi-filter-select').DataTable({
        "pageLength": 10,
        initComplete: function() {
            this.api().columns().every(function() {
                var column = this;
                var select = $(
                        '<select class="form-control"><option value=""></option></select>')
                    .appendTo($(column.footer()).empty())
                    .on('change', function() {
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );

                        column
                            .search(val ? '^' + val + '$' : '', true, false)
                            .draw();
                    });

                column.data().unique().sort().each(function(d, j) {
                    select.append('<option value="' + d + '">' + d + '</option>')
                });
            });
        }
    });

    $('#add-row').DataTable({
        // "pageLength": 8,
    });

    $('#addRowModal').on('shown.bs.modal', function(e) {
        $('#addName').val('');
        $('#addName').focus();
    });
});
</script>

</body>

</html>