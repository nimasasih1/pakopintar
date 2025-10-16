<?php $this->load->view('admin/base/header'); ?>
<div class="main-panel">
    <div class="container">
        <div class="page-inner">
            <div id="loading-indicator" style="display: none;">Loading...</div>
            <!-- Header Page -->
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
                        <a href="#">Institusional Directory</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-right-arrow"></i>
                    </li>
                    <li class="nav-item active">
                        <a href="#">General Technical</a>
                    </li>
                </ul>
            </div>
            <!-- <iframe style="border-radius:12px" src="https://open.spotify.com/embed/album/6ZlXpA35FslDym9FIKaygk?utm_source=generator" width="100%" height="352" frameBorder="0" allowfullscreen="" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy"></iframe> -->
            <!-- Navigation Page -->
            <div class="card text-center">
                <div class="card-header">
                    <ul class="nav nav-pills card-header-pills">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" onclick="showContent('addModul')"><i class="fas fa-plus"></i> Add Modul</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="showContent('monitoring')">Monitoring</a>
                        </li>
                    </ul>
                </div>


                <div class="card-body">
                    <div id="addModul" class="tab-content">
                        <h5 class="card-title">Infografis Setting</h5>
                        <form id="formData" method="POST" enctype="multipart/form-data">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <input type="text" class="form-control" id="inputTitle" name="title" placeholder="Modul Title" required minlength="5" maxlength="255">
                                    <small id="titleHelp" class="form-text text-muted text-left">Masukkan judul modul minimal 5 karakter dan maksimal 255 karakter.</small>
                                </div>
                                <div class="form-group col-md-6">
                                    <select id="inputDept" name="dept" class="form-control" required>
                                        <option value="" selected>Choose Department...</option>
                                        <?php
                                        $departments = ['Produksi', 'Engineering', 'Quality', 'Maintenance & Utility', 'HRD', 'SHE', 'MI', 'PGA & IR', 'IT & 4.0', 'Dieshop', 'Purchasing', 'Marketing & SDD', 'Sustainability'];
                                        foreach ($departments as $d) : ?>
                                            <option value="<?= htmlspecialchars($d) ?>" <?= isset($dept) && $dept == $d ? 'selected' : '' ?>><?= htmlspecialchars($d) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small id="deptHelp" class="form-text text-muted text-left">Pilih departemen yang sesuai.</small>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <input type="text" class="form-control" id="inputCategory" name="category" placeholder="Modul Category" required minlength="3" maxlength="100">
                                    <small id="categoryHelp" class="form-text text-muted text-left">Masukkan kategori modul minimal 3 karakter dan maksimal 100 karakter.</small>
                                </div>
                                <div class="form-group col-md-6">
                                    <select id="inputUser" name="user" class="form-control" required>
                                        <option value="" selected>Choose User Targets</option>
                                        <?php
                                        $grade = ['KJ4', 'KJ5', 'KJ6'];
                                        foreach ($grade as $d) : ?>
                                            <option value="<?= htmlspecialchars($d) ?>" <?= isset($user) && $user == $d ? 'selected' : '' ?>><?= htmlspecialchars($d) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small id="userHelp" class="form-text text-muted text-left">Pilih target user yang sesuai.</small>
                                </div>
                            </div>
                            <div class="form-group form-row">
                                <label for="upload" class="col-sm-2 col-form-label font-weight-bold text-left">Upload Infografis</label>
                                <div class="col-sm-4">
                                    <input type="file" name="upload" id="upload" class="form-control-file" required accept="image/*,video/*">
                                    <small id="uploadHelp" class="form-text text-muted text-left">
                                        <b><i>Format yang didukung: JPG, JPEG, PNG, MP4, AVI.</i></b>
                                    </small>
                                    <div id="upload-error" class="text-danger"></div>
                                </div>
                                <label for="emailToggle1" class="col-sm-2 col-form-label font-weight-bold text-left">Publish Email</label>
                                <div class="col-sm-4 d-flex">
                                    <input type="checkbox" data-toggle="toggle" data-onstyle="primary" data-on="Ya" data-off="Tidak" name="email" id="emailToggle1">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm btn-block" style="font-size: 16.5px;">SUBMIT</button>
                        </form>
                        <div class="card-footer text-muted">
                            <h5 class="card-title text-info"><b>Glossarium List</b></h5>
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
                                    <?php foreach ($listing as $key => $value) { ?>
                                        <tr>
                                            <td><?= $key + 1 ?></td>
                                            <td><?= htmlspecialchars($value['j_modul']) ?></td>
                                            <td><?= htmlspecialchars($value['dept']) ?></td>
                                            <td><?= htmlspecialchars(date('Y-m-d', strtotime($value['creation_date']))) ?></td>
                                            <td><?= htmlspecialchars($value['valid_user']) ?></td>
                                            <td>
                                                <span class="badge <?= $value['is_publish'] == 'Y' ? 'badge-success' : 'badge-danger' ?>">
                                                    <?= $value['is_publish'] == 'Y' ? 'Published' : 'Not Published' ?>
                                                </span>
                                            </td>

                                            <!-- button detail -->
                                            <td class="text-center">
                                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#editdetail<?= $value['id'] ?>"> <i class="fas fa-edit"></i> </button>
                                                <a href="<?= base_url($value['file_path']) ?>" class="btn btn-warning btn-sm text-white" download>
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <button class="btn btn-danger btn-sm" onclick="deletedetail(<?= $value['id'] ?>);" title="Delete Detail"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>


                                        <!-- Start Modal -->
                                        <div class="modal fade" id="editdetail<?= $value['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $value['id'] ?>" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title text-primary align-items-center" id="editModalLabel<?= $value['id'] ?>">Edit Glossarium</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="<?= base_url('admin/update_general') ?>" method="POST">
                                                        <input type="hidden" name="id" value="<?= $value['id'] ?>">

                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="judul<?= $value['id'] ?>">Glossarium</label>
                                                                        <input type="text" class="form-control" id="judul<?= $value['id'] ?>" name="judul" value="<?= htmlspecialchars($value['j_modul']) ?>" required>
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
                                                                        <input type="text" class="form-control" id="user_gol<?= $value['id'] ?>" name="user_gol" value="<?= htmlspecialchars($value['valid_user']) ?>" required>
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
                                                                <input type="file" name="upload" id="upload<?= $value['id'] ?>" class="form-control-file mt-2">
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
                                                            <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> -->
                                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- End Modal -->

                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- start monitoring content -->
                    <div id="monitoring" class="tab-content" style="display: none;">
                        <h5 class="card-title">Monitoring Modul</h5>
                        <p>Ini adalah halaman untuk monitoring modul yang sudah ditambahkan.</p>
                        <form method="POST" action="#" id="filterForm">
                            <div class="container flex-wrap">
                                <div class="form-group d-inline-block">
                                    <label for="year">Year</label>
                                    <select class="form-control" id="year" name="year">
                                        <option selected value="">-</option>
                                        <?php
                                        $currentYear = date('Y');
                                        for ($i = 2020; $i <= $currentYear; $i++) : ?>
                                            <option value="<?= $i; ?>" <?= $currentYear == $i ? 'selected' : '' ?>><?= $i; ?></option>
                                        <?php endfor ?>
                                    </select>
                                </div>
                                <div class="form-group d-inline-block ">
                                    <label for="dept">Departments Terkait</label>
                                    <select class="form-control" id="dept" name="dept">
                                        <option selected value="">-</option>
                                        <?php
                                        $departments = ['Produksi', 'Engineering', 'Quality', 'Maintenance & Utility', 'HRD', 'SHE', 'MI', 'PGA & IR', 'IT& 4.0', 'Dieshop', 'Purchasing', 'Marketing & SDD', 'Sustainability'];
                                        foreach ($departments as $d) : ?>
                                            <option value="<?= $d ?>" <?= isset($dept) && $dept == $d ? 'selected' : '' ?>><?= $d ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group d-inline-block ml-2">
                                    <label for="materi">Materi Modul</label>
                                    <select class="form-control" id="materi" name="materi">
                                        <option selected value="">-</option>
                                        <?php foreach ($listing as $value) : ?>
                                            <option value="<?= $value['j_modul'] ?>" <?= isset($materi) && $materi == $value['j_modul'] ? 'selected' : '' ?>>
                                                <?= $value['j_modul'] ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group d-inline-block">
                                    <button type="button" class="btn btn-primary" id="showBtn">Show</button>
                                </div>
                            </div>
                        </form>
                        <div class="card-body mt-5">
                            <table id="dataTable1" class="table table-striped table-bordeless" style="table-layout: auto; width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Modul</th>
                                        <th>Department</th>
                                        <th>Kategori</th>
                                        <th>Jumlah View</th>
                                        <th>Note</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- end monitoring content -->
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('admin/base/base_js'); ?>
<script>
    function showContent(tabId) {
        document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
        document.getElementById(tabId).style.display = 'block';
        document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
        event.target.classList.add('active');
    }

    // Validasi sisi klien menggunakan JavaScript
    document.querySelector('form').addEventListener('submit', function(e) {
        let isValid = true;
        const title = document.getElementById('inputTitle').value;
        const dept = document.getElementById('inputDept').value;
        const category = document.getElementById('inputCategory').value;
        const user = document.getElementById('inputUser').value;
        const file = document.getElementById('upload').files[0];

        // Validasi Judul
        if (title.length < 5 || title.length > 255) {
            isValid = false;
            document.getElementById('titleHelp').classList.add('text-danger');
        } else {
            document.getElementById('titleHelp').classList.remove('text-danger');
        }

        // Validasi Departemen
        if (dept === "") {
            isValid = false;
            document.getElementById('deptHelp').classList.add('text-danger');
        } else {
            document.getElementById('deptHelp').classList.remove('text-danger');
        }

        // Validasi Kategori
        if (category.length < 3 || category.length > 100) {
            isValid = false;
            document.getElementById('categoryHelp').classList.add('text-danger');
        } else {
            document.getElementById('categoryHelp').classList.remove('text-danger');
        }

        // Validasi User
        if (user === "") {
            isValid = false;
            document.getElementById('userHelp').classList.add('text-danger');
        } else {
            document.getElementById('userHelp').classList.remove('text-danger');
        }

        // Validasi File
        // const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'video/avi', 'video/mkv'];
        // const maxSize = 10 * 1024 * 1024; // 10 MB

        // if (!file) {
        //     isValid = false;
        //     document.getElementById('upload-error').textContent = 'File harus diupload.';
        // } else if (!allowedTypes.includes(file.type)) {
        //     isValid = false;
        //     document.getElementById('upload-error').textContent = 'Format file tidak didukung.';
        // } else if (file.size > maxSize) {
        //     isValid = false;
        //     document.getElementById('upload-error').textContent = 'Ukuran file terlalu besar (maksimal 10MB).';
        // } else {
        //     document.getElementById('upload-error').textContent = '';
        // }

        // if (!isValid) {
        //     e.preventDefault(); // Mencegah form dikirim jika tidak valid
        // }
    });
</script>

<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "pageLength": 5,
        });
        $('#dataTable1').DataTable({
            "pageLength": 5,
        });
        $('#formData').submit(function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            // Tampilkan loading spinner atau indikator lain
            $('#loading-indicator').show();

            $.ajax({
                url: '<?= base_url('admin/insert_general') ?>',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    // Sembunyikan loading spinner
                    $('#loading-indicator').hide();

                    console.log(response);
                    try {
                        var result = JSON.parse(response);

                        if (result.status == 'success') {
                            swal("Good job!", result.message, "success");
                            $("#formData")[0].reset();
                            // Refresh halaman setelah berhasil
                            window.location.reload();
                        } else {
                            swal("Error!", result.message, "error");
                        }
                    } catch (error) {
                        console.error(response);
                        swal("Error!", "Terjadi kesalahan saat memproses data.", "error");
                    }
                },
                error: function(xhr, status, error) {
                    $('#loading-indicator').hide();

                    console.error(xhr.responseText);
                    swal("Error!", "Terjadi kesalahan saat mengirim data.", "error");
                }
            });
        });

        $('#upload').change(function() {
            var file = this.files[0];
            var allowedTypes = ['image/jpeg', 'image/png', 'video/mp4', 'video/avi', 'video/mkv'];

            if (!allowedTypes.includes(file.type)) {
                $('#upload-error').text('Format file tidak didukung.');
                $(this).val('');
            } else {
                $('#upload-error').text('');
            }
        });

        $('#showBtn').click(function() {
            var year = $('#year').val();
            var dept = $('#dept').val();
            var materi = $('#materi').val();

            $.ajax({
                url: "<?= base_url('admin/getGeneral') ?>", // Sesuaikan dengan URL controller
                type: "POST",
                data: {
                    year: year,
                    dept: dept,
                    materi: materi
                },
                dataType: "json",
                success: function(response) {
                    // Bersihkan tabel
                    $('#dataTable1 tbody').empty();

                    // Isi tabel dengan data baru
                    $.each(response, function(index, modul) {
                        console.log(modul);
                        var row = '<tr>' +
                            '<td>' + (index + 1) + '</td>' +
                            '<td>' + modul.j_modul + '</td>' +
                            '<td>' + modul.dept + '</td>' +
                            '<td>' + modul.kategori + '</td>' +
                            '<td>' + (index + 1) + '</td>' +
                            '<td>' + (index + 1) + '</td>' +
                            // '<td>' + modul.jumlah_view + '</td>' +
                            // '<td>' + modul.note + '</td>' +
                            '</tr>';
                        $('#dataTable1 tbody').append(row);
                    });
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    // Tampilkan pesan error jika ada
                }
            });
        });
    });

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
                    url: "<?= base_url('admin/delete_general/') ?>" + id, // Pastikan URL sesuai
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