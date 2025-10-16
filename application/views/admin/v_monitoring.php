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
                        <a href="#">Monitoring</a>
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
                        <div class="card">
                            <form method="POST" action="<?= base_url('admin/filterData') ?>" id="filterForm">
                                <div class="card-header">
                                    <div class="row">
                                        <div class="col-lg-2">
                                            <div class="form-group">
                                                <label for="tahun">Year</label>
                                                <div class="input-group">
                                                    <select class="form-control select" id="year" name="year">
                                                        <option selected value="">-</option>
                                                        <?php
                                                        $currentYear = date('Y');
                                                        for ($i = 2020; $i <= $currentYear; $i++) : ?>
                                                            <option value="<?= $i; ?>" <?= $currentYear == $i ? 'selected' : '' ?>><?= $i; ?></option>
                                                        <?php endfor ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="dept">Departments Terkait</label>
                                                <div class="input-group">
                                                    <select class="form-control select" id="dept" name="dept">
                                                        <option selected value="">-</option>
                                                        <?php
                                                        $departments = ['Produksi', 'Engineering', 'Quality', 'Maintenance & Utility', 'HRD', 'SHE', 'MI', 'PGA & IR', 'IT& 4.0', 'Dieshop', 'Purchasing', 'Marketing & SDD', 'Sustainability'];
                                                        foreach ($departments as $d) : ?>
                                                            <option value="<?= $d ?>" <?= isset($dept) && $dept == $d ? 'selected' : '' ?>><?= $d ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!--  <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="materi">Materi</label>
                                            <div class="input-group">
                                                <select class="form-control select" id="materi" name="materi">
                                                    <option selected value="">-</option>
                                                    <?php foreach ($list_glossarium as $value) : ?>
                                                        <option value="<?= $value['id'] ?>" <?= isset($materi) && $materi == $value['id'] ? 'selected' : '' ?>>
                                                            <?= $value['nama_glossarium'] ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>-->
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <div class="input-group mt-4">
                                                    <button type="button" class="btn btn-primary" id="showBtn">Show</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <div class="table-responsive mt-3" id="result-table" style="display: none;">
                                <table id="dataTable" class="table table-bordered">
                                    <thead class="text-center bg-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Glossarium</th>
                                            <th>Dept Terkait</th>
                                            <th>Jumlah View</th>
                                            <th>Note</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableBody">
                                        <tr>
                                            <td colspan="5" class="text-center">No data available in table</td>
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

<!--   Core JS Files   -->
<?php $this->load->view('admin/base/base_js');  ?>
<script>
    $('#showBtn').on('click', function() {
        const formData = $('#filterForm').serialize(); // Ambil semua data form

        $.ajax({
            url: '<?= base_url('admin/filterData') ?>',
            type: 'POST',
            data: formData,
            success: function(response) {
                const data = JSON.parse(response); // Parse JSON dari response
                let tableRows = '';
                if (data.length > 0) {
                    data.forEach((item, index) => {
                        tableRows += `<tr>
                        <td>${index + 1}</td>
                        <td>${item.nama_glossarium}</td>
                        <td>${item.dept}</td>
                        <td>${item.jumlah_view || '-'}</td>
                        <td>${item.note || '-'}</td>
                    </tr>`;
                    });
                } else {
                    tableRows = '<tr><td colspan="5" class="text-center">No data available in table</td></tr>';
                }

                $('#tableBody').html(tableRows); // Isi ulang tbody dengan data
                $('#result-table').show(); // Tampilkan table
            },
            error: function(xhr, status, error) {
                alert('Terjadi kesalahan saat memuat data.');
            }
        });
    });
</script>
</body>

</html>