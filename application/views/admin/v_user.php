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
                        <a href="#">Pako Library</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">Pakopedia</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item">
                        <a href="#">User Input Request</a>
                    </li>
                </ul>
            </div>
            <div class="d-flex align-items-center">
                <div class="row">
                    <div class="col-12 text-left">
                        <a href="<?= base_url('admin/v_glossarium') ?>" class="btn btn-primary ml-3">Add Glossarium</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 text-left">
                        <a href="<?= base_url('admin/v_monitoring') ?>" class="btn btn-secondary ml-3">Monitoring</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 text-left">
                        <a href="<?= base_url('admin/v_user') ?>" class="btn btn-secondary ml-3">User Input Request</a>
                    </div>
                </div>
            </div>
            <div class="page-inner mt5">
                <div class="row">

                    <div class="col-md-12">
                        <div class="page-inner">
                            <div class="row mt-2">
                                <div class="col-md-12">
                                    <div class="card">
                                        <!-- <div class="card-header text-white">
                                        <div class="d-flex align-items-center">
                                            <h4 class="card-title mb-0" style="font-size: 20px; font-weight: bold;">
                                                Glossarium List
                                            </h4>
                                        </div>
                                    </div> -->
                                        <div class="card-body">
                                            <table id="basic-datatables" class="table table-striped table-bordered">
                                                <thead class="text-center bg-light">
                                                    <tr>
                                                        <th>No</th>
                                                        <th>NPK</th>
                                                        <th>Plant</th>
                                                        <th>Dept</th>
                                                        <th>Nama</th>
                                                        <th>Item Input</th>
                                                        <th>Note</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Contoh data -->
                                                    <tr>
                                                        <td class="text-center">1</td>
                                                        <td>210083</td>
                                                        <td class="text-center">PAKOAKUINA CAR-WHEELS</td>
                                                        <td class="text-center">
                                                            <span class="badge badge-sm badge-success">Published</span>
                                                        </td>
                                                        <td>HRD - LND</td>
                                                        <td>Genba</td>
                                                        <td class="text-center">
                                                            <button class="btn btn-primary btn-sm btn-view"><i class="fas fa-eye"></i></button>
                                                            <button class="btn btn-success btn-sm btn-approve"><i class="fas fa-check"></i></button>
                                                            <button class="btn btn-danger btn-sm btn-reject"><i class="fas fa-times"></i></button>
                                                        </td>
                                                    </tr>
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
    </div>
</div>


</div>

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>

<script type="text/javascript">
    $(document).ready(function() {
        $('#basic-datatables').DataTable({
            dom: 'Bfrtip',
            buttons: {
                buttons: [{
                        extend: 'copy',
                        className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                    },
                    {
                        extend: 'excel',
                        className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                    },
                    {
                        extend: 'pdf',
                        className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                    },
                    {
                        extend: 'print',
                        className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                    },
                    {
                        extend: 'csv',
                        className: 'btn-outline-primary ml-1 btn-rounded btn-sm btn'
                    }
                ]
            }
        });;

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