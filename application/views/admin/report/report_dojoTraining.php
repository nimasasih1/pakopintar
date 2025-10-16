<?php $this->load->view('admin/base/header');  ?>

<style>
    .td-link {
        font-weight: bold;
        color: #0b0b0b;
    }

    .td-link:hover {
        color: #000;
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
                        <a href="#">Report</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Report Dojo Training</a>
                    </li>
                </ul>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <form method="GET">
                            <div class="card-header">
                                <div class="row">

                                    <div class="col-lg-2">
                                        <div class="form-group">
                                            <label>Year</label>
                                            <div class="input-group">
                                                <input class="form-control" type="month" name="opt_month">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Plant</label>
                                            <div class="input-group">
                                                <select class="form-control select" name="opt_plant">
                                                    <option selected value="">-</option>
                                                    <?php foreach ($list_plant as $key => $value) { ?>
                                                        <option value="<?= $value['plant'] ?>" <?= $list_plant == $value['plant'] ? 'selected' : null ?>><?= $value['plant'] ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Class <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <select class="form-control select" name="opt_training">
                                                    <option selected value="">-</option>
                                                    <?php foreach ($list_namaTraining as $key => $value) { ?>
                                                        <option value="<?= $value['nama_training'] ?>" <?= $list_plant == $value['nama_training'] ? 'selected' : null ?>><?= $value['nama_training'] ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <div class="input-group mt-4">
                                                <button type="submit" class="btn btn-rounded btn-primary">Show</button>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <?php echo form_close(); ?>
                        </form>

                        <div class="card-body">
                            <div class="table-responsive bordered">
                                <table id="basic-datatables" class="table table-striped">
                                    <thead class="thead-light">
                                        <tr>
                                            <th class="font-weight-bold">NPK</th>
                                            <th class="font-weight-bold">Nama Peserta</th>
                                            <th class="font-weight-bold">Plant</th>
                                            <th class="font-weight-bold">Dept</th>
                                            <th class="font-weight-bold">Nama Training</th>
                                            <th class="font-weight-bold">Pretest</th>
                                            <th class="font-weight-bold">Knowledge</th>
                                            <th class="font-weight-bold">Skill</th>
                                            <th class="font-weight-bold">Attitude</th>
                                            <th class="font-weight-bold">Materi STEP</th>
                                            <th class="font-weight-bold">Enroll Status</th>
                                            <th class="font-weight-bold">FeedBack</th>
                                            <th class="font-weight-bold">Date & Time Enroll</th>
                                            <th class="font-weight-bold">Date & Time Pengayaan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($dojoHistory as $key => $value) { ?>
                                            <tr>
                                                <td><?= $value['NPK'] ?></td>
                                                <td><?= $value['NAMA_PESERTA'] ?></td>
                                                <td><?= $value['PLANT'] ?></td>
                                                <td><?= $value['DEPT'] ?></td>
                                                <td><?= $value['NAMA_TRAINING'] ?></td>
                                                <td><?= $value['PRETEST'] ?></td>
                                                <td><?= $value['KNOWLEDGE'] ?></td>
                                                <td><?= $value['SKILL'] ?></td>
                                                <td><?= $value['ATTITUDE'] ?></td>
                                                <td><?= $value['MATERI_STEP'] ?></td>
                                                <td><?= $value['ENROLL_STATUS'] ?></td>
                                                <td><?= $value['FEEDBACK'] ?></td>
                                                <td><?= $value['DATE_TIME_ENROLL'] ?></td>
                                                <td><?= $value['DATE_TIME_PENGAYAAN'] ?></td>
                                            </tr>
                                        <?php }; ?>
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
            // dom: 'Bfrtip',
            // buttons: {
            //     buttons: [{
            //             extend: 'copy',
            //             className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
            //         },
            //         {
            //             extend: 'excel',
            //             className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
            //         },
            //         {
            //             extend: 'pdf',
            //             className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
            //         },
            //         {
            //             extend: 'print',
            //             className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
            //         },
            //         {
            //             extend: 'csv',
            //             className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
            //         }
            //     ]
            // }
        });

        // $('#multi-filter-select').DataTable({
        // 	"pageLength": 5,
        // 	initComplete: function() {
        // 		this.api().columns().every(function() {
        // 			var column = this;
        // 			var select = $('<select class="form-control"><option value=""></option></select>')
        // 				.appendTo($(column.footer()).empty())
        // 				.on('change', function() {
        // 					var val = $.fn.dataTable.util.escapeRegex(
        // 						$(this).val()
        // 					);

        // 					column
        // 						.search(val ? '^' + val + '$' : '', true, false)
        // 						.draw();
        // 				});

        // 			column.data().unique().sort().each(function(d, j) {
        // 				select.append('<option value="' + d + '">' + d + '</option>')
        // 			});
        // 		});
        // 	}
        // });

        $('#add-row').DataTable({
            "pageLength": 5,
        });

        $('.datepicker').datetimepicker({
            format: 'YYYY-MM-DD',
        });

        $('.select').select2({
            theme: 'bootstrap'
        });

    });
</script>

</body>

</html>