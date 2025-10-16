<?php $this->load->view('admin/base/header'); ?>
<div class="main-panel">
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title text-primary">PAKO PINTAR</h4>
                <ul class="breadcrumbs">
                    <li class="nav-home">
                        <a href="<?= base_url() ?>"><i class="flaticon-home"></i></a>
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
                        <a href="#">Glossarium Setting</a>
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
                            <div class="card-header">
                                <h4 class="card-title" style="font-size: 20px; font-weight: bold;">Glossarium Setting</h4>
                            </div>
                            <form method="POST" id="publishForm" enctype="multipart/form-data">
                                <div class="card-body">

                                    <!-- Nama Glossarium dan Dept Terkait -->
                                    <div class="form-group form-show-validation row" style="margin-bottom: 10px; display: flex; align-items: center;">
                                        <label for="nama" style="width: 20%; font-weight: bold; text-align: left;">Nama Glossarium</label>
                                        <div style="width: 20%; margin-right: 30px;">
                                            <input type="text" name="nama" id="nama" class="form-control text-default" style="width: 100%; padding: 6px; border: 1px solid #ddd; border-radius: 4px;">
                                        </div>
                                        <label for="dept" style="width: 20%; font-weight: bold; text-align: left;">Dept Terkait</label>
                                        <div style="width: 20%; margin-right: 30px;">
                                            <select class="form-control select" name="dept">
                                                <option selected value="">-</option>
                                                <?php
                                                $dept = ['Produksi', 'Engineering', 'Quality', 'Maintenance & Utility', 'HRD', 'SHE', 'MI', 'PGA & IR', 'IT& 4.0', 'Dieshop', 'Purchasing', 'Marketing & SDD', 'Sustainability'];
                                                foreach ($dept as $d) : ?>
                                                    <option value="<?= $d ?>" <?= $dept == $d ? 'selected' : '' ?>><?= $d ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Kata Kunci dan User/Gol -->
                                    <div class="form-group form-show-validation row" style="margin-bottom: 10px; display: flex; align-items: center;">
                                        <label for="keyword" style="width: 20%; font-weight: bold; text-align: left;">Kata Kunci</label>
                                        <div style="width: 20%; margin-right: 30px;">
                                            <input type="text" name="keyword" id="keyword" class="form-control text-default" style="width: 100%; padding: 6px; border: 1px solid #ddd; border-radius: 4px;">
                                        </div>
                                        <label for="user_gol" style="width: 20%; font-weight: bold; text-align: left;">User/Gol</label>
                                        <div style="width: 20%; margin-right: 30px;">
                                            <select class="form-control select" name="user_gol">
                                                <option selected value="">-</option>
                                                <?php
                                                $grade = ['KJ4', 'KJ5', 'KJ6'];
                                                foreach ($grade as $d) : ?>
                                                    <option value="<?= $d ?>" <?= $grade == $d ? 'selected' : '' ?>><?= $d ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Detail Informasi -->
                                    <div class="form-group form-show-validation row" style="margin-bottom: 10px; display: flex; align-items: center;">
                                        <label for="detail_informasi" style="width: 20%; font-weight: bold; text-align: left;">Detail Informasi</label>
                                        <div style="width: 20%; margin-right: 30px;">
                                            <textarea id="detail_informasi" name="detail_informasi" rows="3" class="form-control text-default" style="width: 100%; padding: 6px; border: 1px solid #ddd; border-radius: 4px;"></textarea>
                                        </div>
                                    </div>

                                    <!-- Tombol Simpan -->
                                    <div class="form-group form-show-validation row" style="justify-content: flex-start; margin-top: 10px;">
                                        <div style="width: 20%;"></div>
                                        <div style="width: 75%;">
                                            <button type="submit" id="submitBtn" class="btn btn-primary" style="padding: 8px 16px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Simpan</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>

            <div class="page-inner">
                <div class="row mt-2">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header text-white">
                                <div class="d-flex align-items-center">
                                    <h4 class="card-title mb-0" style="font-size: 20px; font-weight: bold;">
                                        Glossarium List
                                    </h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="basic-datatables" class="table table-striped table-bordered">
                                    <thead class="text-center bg-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Glossarium</th>
                                            <th>Dept Terkait</th>
                                            <th>Created</th>
                                            <th>Valid User</th>
                                            <th>Publish</th>
                                            <th>Ket</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Contoh data -->
                                        <?php foreach ($list_glossarium as $index => $val) { ?>
                                            <tr>
                                                <td class="text-center"><?= $index + 1 ?></td>
                                                <td><?= htmlspecialchars($val['nama_glossarium']) ?></td>
                                                <td class="text-center"><?= htmlspecialchars($val['dept']) ?></td>
                                                <td class="text-center"><?= htmlspecialchars($val['creation_date']) ?></td>
                                                <td class="text-center"><?= htmlspecialchars($val['user_kj']) ?></td>
                                                <td class="text-center">
                                                    <span class="badge <?= $val['is_publish'] == 'Y' ? 'badge-success' : 'badge-danger' ?>">
                                                        <?= $val['is_publish'] == 'Y' ? 'Published' : 'Not Published' ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#editModal<?= $val['id'] ?>"> Edit </button>
                                                    <a href="<?= base_url('admin/v_glossarium?delete_id=' . $val['id']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                                </td>
                                            </tr>

                                            <div class="modal fade" id="editModal<?= $val['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel<?= $val['id'] ?>" aria-hidden="true">
                                                <div class="modal-dialog" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="editModalLabel<?= $val['id'] ?>">Edit Glossarium</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form action="<?= base_url('admin/v_glossarium') ?>" method="POST">
                                                                <input type="hidden" name="id" value="<?= $val['id'] ?>">

                                                                <div class="form-group">
                                                                    <label for="nama_glossarium<?= $val['id'] ?>">Nama Glossarium</label>
                                                                    <input type="text" class="form-control" id="nama_glossarium<?= $val['id'] ?>" name="nama_glossarium" value="<?= htmlspecialchars($val['nama_glossarium']) ?>" required>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="dept<?= $val['id'] ?>">Department</label>
                                                                    <input type="text" class="form-control" id="dept<?= $val['id'] ?>" name="dept" value="<?= htmlspecialchars($val['dept']) ?>" required>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="creation_date<?= $val['id'] ?>">Creation Date</label>
                                                                    <input type="text" class="form-control" id="creation_date<?= $val['id'] ?>" name="creation_date" value="<?= htmlspecialchars($val['creation_date']) ?>" required>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="user_kj<?= $val['id'] ?>">User KJ</label>
                                                                    <input type="text" class="form-control" id="user_kj<?= $val['id'] ?>" name="user_kj" value="<?= htmlspecialchars($val['user_kj']) ?>" required>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="detail<?= $val['id'] ?>">Detail</label>
                                                                    <textarea class="form-control" id="detail<?= $val['id'] ?>" name="detail" rows="3" required><?= htmlspecialchars($val['detail']) ?></textarea>
                                                                </div>

                                                                <div class="form-group">
                                                                    <label for="is_publish<?= $val['id'] ?>">Publish</label>
                                                                    <select class="form-control" id="is_publish<?= $val['id'] ?>" name="is_publish">
                                                                        <option value="Y" <?= $val['is_publish'] == 'Y' ? 'selected' : '' ?>>Published</option>
                                                                        <option value="N" <?= $val['is_publish'] == 'N' ? 'selected' : '' ?>>Not Published</option>
                                                                    </select>
                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                    <button type="submit" class="btn btn-primary">Save changes</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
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
<?php $this->load->view('admin/base/base_js');  ?>
<script>
    $(document).ready(function() {
        $('#basic-datatables').DataTable({
            "pageLength": 5,
        });
    });
</script>