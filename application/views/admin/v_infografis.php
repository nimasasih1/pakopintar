<?php $this->load->view('admin/base/header'); ?>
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
                        <a href="#">Setting Infografis</a>
                    </li>
                </ul>
            </div>

            <div class="d-flex align-items-center">
                <div class="row">
                    <div class="col-12 text-left">
                        <a href="<?= base_url('admin/infografis') ?>" class="btn btn-primary ml-3">Add Infografis</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 text-left">
                        <a href="<?= base_url('admin/m_infografis') ?>" class="btn btn-secondary ml-3">Monitoring</a>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 text-left">
                        <a href="<?= base_url('admin/user_req') ?>" class="btn btn-secondary ml-3">User Request</a>
                    </div>
                </div>
            </div>
            <div class="page-inner mt5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title text-center" style="font-size: 20px; font-weight: bold;">Infografis Setting</h4>
                            </div>
                            <form method="POST" id="publishForm" enctype="multipart/form-data">
                                <div class="card-body">
                                    <!-- Nama Glossarium dan Dept Terkait -->
                                    <div class="form-group form-show-validation row" style="margin-bottom: 10px;">
                                        <label for="judul" class="col-sm-2 col-form-label font-weight-bold text-left">Judul Infografis</label>
                                        <div class="col-sm-4">
                                            <input type="text" name="judul" id="judul" class="form-control" style="padding: 6px; border: 1px solid #ddd; border-radius: 4px;">
                                        </div>

                                        <label for="dept" class="col-sm-2 col-form-label font-weight-bold text-left">Departmenss Terkait</label>
                                        <div class="col-sm-4 input-group">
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

                                    <!-- Kata Kunci dan User/Gol -->
                                    <div class="form-group form-show-validation row" style="margin-bottom: 10px;">
                                        <label for="upload" class="col-sm-2 col-form-label font-weight-bold text-left">Upload Infografis</label>
                                        <div class="col-sm-4">
                                            <input type="file" name="upload" id="upload" class="form-control" style="padding: 6px; border: 1px solid #ddd; border-radius: 4px;" accept="image/*,video/*">
                                        </div>

                                        <label for="user_gol" class="col-sm-2 col-form-label font-weight-bold text-left">User/Gol</label>
                                        <div class="col-sm-4">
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
                                    <div class="form-group form-show-validation row" style="margin-bottom: 10px;">
                                        <label for="publish" class="col-sm-2 col-form-label font-weight-bold text-left">Publish</label>
                                        <div class="col-sm-4">
                                            <input type="checkbox" data-toggle="toggle" data-onstyle="primary" data-on="Ya" data-off="Tidak" name="publish">
                                        </div>

                                        <label for="email" class="col-sm-2 col-form-label font-weight-bold text-left">Publish Email</label>
                                        <div class="col-sm-4">
                                            <input type="checkbox" data-toggle="toggle" data-onstyle="primary" data-on="Ya" data-off="Tidak" name="email">
                                        </div>
                                    </div>

                                    <!-- Tombol Simpan -->
                                    <div class="form-group form-show-validation row" style="justify-content: flex-end; margin-top: 10px;">
                                        <div class="col-sm-12 text-right">
                                            <button type="submit" id="submitBtn" class="btn" style="padding: 8px 16px; background-color: #8dc63f; color: white; border: none; border-radius: 4px; cursor: pointer;">
                                                Simpan
                                            </button>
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
                                    <h4 class="card-title text-primary" style="font-size: 20px; font-weight: bold;">Glossarium List</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="dataTable" class="table table-striped" style="table-layout: auto; width: 100%;">
                                    <thead class="text-center bg-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Glossarium</th>
                                            <th>Dept Terkait</th>
                                            <th>Created</th>
                                            <th>Valid User</th>
                                            <th>Publish</th>
                                            <th>Design</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Contoh data -->
                                        <?php foreach ($infografis as $key => $value) { ?>
                                            <tr>
                                                <td class="text-center"><?= $key + 1 ?></td>
                                                <td><?= htmlspecialchars($value['judul']) ?></td>
                                                <td><?= htmlspecialchars($value['dept']) ?></td>
                                                <td class="text-right"><?= htmlspecialchars(date('Y-m-d', strtotime($value['creation_date']))) ?></td>
                                                <td><?= htmlspecialchars($value['user_gol']) ?></td>
                                                <td>
                                                    <?php if ($value['is_publish'] == 'Y'): ?>
                                                        <span class="badge badge-success">Published</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger">Not Published</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#editdetail<?= $value['id'] ?>"> <i class="fas fa-edit"></i> </button>
                                                    <a href="<?= base_url($value['file_path']) ?>" class="btn btn-warning btn-sm text-white" download>
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                    <button class="btn btn-danger btn-sm" onclick="deletedetail(<?= $value['id'] ?>);" title="Delete Detail"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>

                                            <!-- Modal Edit -->
                                            <div class="modal fade" id="editdetail<?= $value['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $value['id'] ?>" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title text-primary align-items-center" id="editModalLabel<?= $value['id'] ?>">Edit Glossarium</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <form action="<?= base_url('admin/infografis') ?>" method="POST">
                                                            <input type="hidden" name="id" value="<?= $value['id'] ?>">

                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="judul<?= $value['id'] ?>">Glossarium</label>
                                                                            <input type="text" class="form-control" id="judul<?= $value['id'] ?>" name="judul" value="<?= htmlspecialchars($value['judul']) ?>" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="dept<?= $value['id'] ?>">Department</label>
                                                                            <input type="text" class="form-control" id="dept<?= $value['id'] ?>" name="dept" value="<?= htmlspecialchars($value['dept']) ?>" required>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="creation_date<?= $value['id'] ?>">Creation Date</label>
                                                                            <input type="text" class="form-control" id="creation_date<?= $value['id'] ?>" name="creation_date" value="<?= htmlspecialchars($value['creation_date']) ?>" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="user_gol<?= $value['id'] ?>">Valid User</label>
                                                                            <input type="text" class="form-control" id="user_gol<?= $value['id'] ?>" name="user_gol" value="<?= htmlspecialchars($value['user_gol']) ?>" required>
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <!-- Display Video or Photo -->
                                                                <div class="form-group">
                                                                    <label for="media<?= $value['id'] ?>">Media</label>
                                                                    <?php
                                                                    $file_path = $value['file_path'];
                                                                    $file_ext = pathinfo($file_path, PATHINFO_EXTENSION);

                                                                    // Jika ekstensi file adalah gambar
                                                                    if (in_array(strtolower($file_ext), ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'])):
                                                                    ?>
                                                                        <div>
                                                                            <img src="<?= base_url($file_path) ?>" class="img-fluid" alt="Image" />
                                                                        </div>
                                                                    <?php
                                                                    // Jika ekstensi file adalah video
                                                                    elseif (in_array(strtolower($file_ext), ['mp4', 'mov', 'avi', 'mkv'])):
                                                                    ?>
                                                                        <div>
                                                                            <video controls class="img-fluid">
                                                                                <source src="<?= base_url($file_path) ?>" type="video/mp4">
                                                                                Your browser does not support the video tag.
                                                                            </video>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    <!-- Download Button -->
                                                                    <a href="<?= base_url($file_path) ?>" class="btn btn-info mt-2" download>Download</a>
                                                                </div>


                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="form-group">
                                                                            <label for="is_publish<?= $value['id'] ?>">Publish</label>
                                                                            <select class="form-control" id="is_publish<?= $value['id'] ?>" name="is_publish">
                                                                                <option value="Y" <?= $value['is_publish'] == 'Y' ? 'selected' : '' ?>>Published</option>
                                                                                <option value="N" <?= $value['is_publish'] == 'N' ? 'selected' : '' ?>>Not Published</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                                            </div>
                                                        </form>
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
        $('#dataTable').DataTable({
            "pageLength": 5,
        });
    });

    // Handler untuk tombol hapus
    function deletedetail(id) {
        console.log(id);
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.value) {
                $.ajax({
                    url: "<?= base_url('admin/delete_infografis/') ?>" + id, // Pastikan URL sesuai
                    type: "POST", // Jika menggunakan POST
                    data: {
                        id: id
                    }, // Kirimkan id jika diperlukan
                    success: function(data) {
                        console.log(data);
                        var response = JSON.parse(data); // Parsing response JSON
                        if (response.status === 'success') {
                            Swal.fire(
                                'Deleted!',
                                'Your file has been deleted.',
                                'success'
                            ).then((result) => {
                                location.reload(); // Reload halaman setelah penghapusan berhasil
                            });
                        } else {
                            Swal.fire(
                                'Error!',
                                response.message,
                                'error'
                            );
                        }
                    }
                });
            }
        });
    }
</script>