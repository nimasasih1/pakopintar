<?php
// Add CSRF protection
if (!isset($_SESSION)) {
    session_start();
}
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die('CSRF token validation failed');
    }
}

$this->load->view('admin/base/header');
?>

<style>
    .setting-sub-head {
        font-size: 1rem !important;
        font-weight: 600 !important;
        color: #6861CE !important;
    }

    .bg-class {
        position: relative;
        background-color: rgba(0, 170, 204, 0.8) !important;
        background-blend-mode: overlay;
        background-image: url('<?php echo base_url("uploads/class_cover/default.jpg"); ?>');
        background-size: cover;
        background-position: center;
    }

    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .card {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    .modal-content {
        border-radius: 8px;
    }

    /* Improve form styling */
    .form-control:focus {
        border-color: #6861CE;
        box-shadow: 0 0 0 0.2rem rgba(104, 97, 206, 0.25);
    }

    .btn-primary {
        background-color: #6861CE;
        border-color: #6861CE;
    }

    .btn-primary:hover {
        background-color: #5549c2;
        border-color: #5549c2;
    }
</style>

<div class="main-panel">
    <div class="container">
        <!-- Header Section -->
        <div class="panel-header bg-primary-gradient bg-class">
            <div class="page-inner py-5">
                <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                    <div>
                        <h2 class="text-light pb-2 fw-bold">SETTING CLASS</h2>
                    </div>
                    <div class="ml-md-auto py-2 py-md-0">
                        <a href="<?php echo htmlspecialchars(base_url('admin/monitoring_setting')); ?>"
                            class="btn btn-success btn-round">
                            <i class="fas fa-chart-line mr-2"></i>Monitoring
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- List Class Card -->
        <div class="page-inner mt--5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="d-flex align-items-center">
                                <h4 class="card-title">List Class</h4>
                                <div class="ml-auto">
                                    <button class="btn btn-outline-primary btn-round btn-sm" data-toggle="modal"
                                        data-target="#modalImport">
                                        <i class="fas fa-upload mr-2"></i>Upload Kelas
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">
                            <!-- Import Modal -->
                            <div class="modal fade" id="modalImport" tabindex="-1" role="dialog">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Upload Kelas</h5>
                                            <button type="button" class="close" data-dismiss="modal">
                                                <span>&times;</span>
                                            </button>
                                        </div>
                                        <form method="POST" enctype="multipart/form-data" id="uploadForm">
                                            <input type="hidden" name="csrf_token"
                                                value="<?php echo $_SESSION['csrf_token']; ?>">
                                            <div class="modal-body">
                                                <div class="alert alert-warning">
                                                    <b>Note:</b><br>
                                                    Upload akan mengganti semua data kelas yang sudah ada.
                                                </div>
                                                <div class="form-group">
                                                    <label>File Excel</label>
                                                    <input type="file" class="form-control" name="csv_file"
                                                        accept=".xls,.xlsx" required>
                                                </div>
                                                <a href="<?php echo htmlspecialchars(base_url('assets/files/template_upload.xlsx')); ?>"
                                                    class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-file-excel mr-1"></i>Download Template
                                                </a>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-upload mr-1"></i>Upload
                                                </button>
                                                <button type="button" class="btn btn-danger" data-dismiss="modal">
                                                    Tutup
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Data Table -->
                            <div class="table-responsive">
                                <table id="class-datatables" class="table table-striped">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>ID CLASS</th>
                                            <th>KURIKULUM</th>
                                            <th>JENIS TRAINING</th>
                                            <th>SUB TRAINING</th>
                                            <th>NAMA TRAINING</th>
                                            <th>TARGET</th>
                                            <th>AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($list_kelas as $kelas): ?>
                                            <tr>
                                                <td class="text-center">
                                                    <span class="badge badge-primary">
                                                        <?php echo htmlspecialchars($kelas['id_trainings']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <!-- <a href="<?php echo htmlspecialchars(base_url('admin/learning_class_setup/' . $kelas['id_trainings'])); ?>"
                                                    class="text-primary">
                                                    <?php echo htmlspecialchars($kelas['kurikulum']); ?>
                                                </a> -->
                                                    <?php echo htmlspecialchars($kelas['kurikulum']); ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($kelas['jenis_training']); ?></td>
                                                <td><?php echo htmlspecialchars($kelas['sub_training']); ?></td>
                                                <td><?php echo htmlspecialchars($kelas['nama_training']); ?></td>
                                                <td><?php echo htmlspecialchars($kelas['sub_gol']); ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-outline-danger btn-sm delete-btn"
                                                        data-id="<?php echo htmlspecialchars($kelas['id_trainings']); ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Setting Form -->
        <div class="page-inner mt--5">
            <div class="mt-2">
                <div class="col-md-6">
                    <div class="card row">
                        <div class="card-header">
                            <h4 class="card-title">Setting Class</h4>
                        </div>
                        <form method="POST" id="publishForm">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            <div class="card-body">
                                <!-- Semester Selection -->
                                <div class="form-group form-show-validation row">
                                    <label for="semester" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Semester
                                        <span class="text-danger">*</span></label>
                                    <div class="col-lg-5 col-md-9 col-sm-8">
                                        <div class="form-check form-check-inline">
                                            <label class="form-check-label mr-4">
                                                <input class="form-check-input" type="radio" name="semester" value="1"
                                                    required>
                                                <span class="form-check-sign">Semester 1</span>
                                            </label>
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="radio" name="semester" value="2"
                                                    required>
                                                <span class="form-check-sign">Semester 2</span>
                                            </label>
                                        </div>
                                        <small class="text-danger d-none" id="semester-error">Pilih minimal satu
                                            semester</small>
                                    </div>
                                </div>

                                <!-- Golongan Selection -->
                                <div class="form-group form-show-validation row">
                                    <label for="sub_gol" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Golongan
                                        <span class="text-danger">*</span></label>
                                    <div class="col-lg-4 col-md-9 col-sm-8">
                                        <select class="form-control select2" name="sub_gol" id="sub_gol" required>
                                            <option value="">Pilih Golongan</option>
                                            <?php foreach ($get_gol as $val) : ?>
                                                <option value="<?php echo htmlspecialchars($val['sub_gol']); ?>">
                                                    <?php echo htmlspecialchars($val['sub_gol']); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="text-danger d-none" id="golongan-error">Pilih golongan</small>
                                    </div>
                                </div>

                                <!-- MP list by grade -->
                                <div class="form-group form-shoe-validation row" id="mp-list-container">
                                    <label for=" list-mp" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">List MP
                                        <span class="text-danger">*</span></label>
                                    <div class="col-lg-8 col-md-9 col-sm-8">
                                        <select class="form-control select2" name="mp[]" id="list-mp" multiple>
                                        </select>
                                    </div>
                                    <small class="text-danger d-none" id="mp-error">Pilih minimal satu
                                        MP trainings</small>
                                </div>

                                <!-- Training List -->
                                <div class="form-group form-show-validation row" id="training-list-container">
                                    <label for="name" class="col-lg-3 col-md-3 col-sm-4 mt-sm-2 text-left">Nama
                                        Training</label>
                                    <div class="col-lg-8 col-md-9 col-sm-8">
                                        <div class="table-responsive" id="golongan-details">
                                            <table class="table table-bordered table-hover">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th class="col-md-9">Nama Training</th>
                                                        <th class="col-md-3 text-center">Target</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="no-data-row">
                                                        <td colspan="2" class="text-center text-muted">
                                                            Pilih golongan untuk melihat daftar training
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <small class="text-danger d-none" id="training-error">Pilih minimal satu
                                            training</small>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="form-group row">
                                    <div class="col-lg-3 col-md-3 col-sm-4"></div>
                                    <div class="col-lg-8 col-md-9 col-sm-8">
                                        <button type="submit" id="submitBtn" class="btn btn-primary">
                                            <i class="fas fa-save mr-1"></i>Publish
                                        </button>
                                        <button type="reset" class="btn btn-danger ml-2">
                                            <i class="fas fa-redo mr-1"></i>Reset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>



    </div>
</div>


<div class="modal fade" id="modal-delete">
	<div class="modal-dialog modal-md modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-header">Add</h4>
			</div>
			<div class="modal-body">
				<form method="POST" action="<?php echo base_url();?>/admin/delete_kelas" id="formDelete">
					<div class="form-group">
						<label class="form-control-label">Nama Dept</label>
						<input type="text" class="form-control" required name="id" id="id-delete">
						<input type="hidden" value="delete" name="type" id="type" class="form-control">
					</div>
					<div class="form-group text-right">
						<button class="btn btn-sm btn-primary" type="submit">Submit</button>
						<button class="btn btn-sm btn-link" data-dismiss="modal" type="button">Batal</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<!-- Scripts -->
<?php $this->load->view('admin/base/base_js'); ?>

<script>
    function escapeHtml(unsafe) {
        return unsafe
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    $(document).ready(function() {
        const BASE_URL = '<?php echo base_url(); ?>';
        const dataTable = $('#class-datatables').DataTable({
            pageLength: 7,
            ordering: true,
            searching: true,
            processing: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search Records"
            },
            dom: 'Bfrtip',
            buttons: [{
                    extend: 'copy',
                    className: 'btn btn-sm btn-primary'
                },
                {
                    extend: 'csv',
                    className: 'btn btn-sm btn-primary'
                },
                {
                    extend: 'excel',
                    className: 'btn btn-sm btn-primary'
                }
            ]
        });

        $('.select2').select2({
            width: '100%',
        });

        // validasi 
        function validateForm() {
            let isValid = true;

            const semesterChecked = $('input[name="semester"]:checked').length > 0;
            if (!semesterChecked) {
                $('#semester-error').removeClass('d-none');
                isValid = false;
            } else {
                $('#semester-error').addClass('d-none');
            }

            if (!$('#sub_gol').val()) {
                $('#golongan-error').removeClass('d-none');
                isValid = false;
            } else {
                $('#golongan-error').addClass('d-none');
            }

            const trainingChecked = $('.training-checkbox:checked').length > 0;
            if (!trainingChecked) {
                $('#training-error').removeClass('d-none');
                isValid = false;
            } else {
                $('#training-error').addClass('d-none');
            }

            const mpSelected = $('#list-mp').val();
            if (!mpSelected) {
                $('#mp-error').removeClass('d-none');
                isValid = false;
            } else {
                $('#mp-error').addClass('d-none');
            }

            return isValid;
        }

        //data by grade
        $('#sub_gol').on('change', function() {
            const golongan = $(this).val();
            if (!golongan) {
                $('#mp-list-container').hide();
                $('#training-list-container').hide();
                return;
            }

            //list-mp
            $.ajax({
                url: BASE_URL + 'admin/get_data_listMP',
                type: 'POST',
                data: {
                    sub_gol: golongan,
                    csrf_token: $('input[name="csrf_token"]').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#list-mp').html(
                        `
                <option></option> <div class="text-center"> <div class="spinner-border text-primary" role="status"> <span class="sr-only">Loading...</span> </div> </div> `
                    );
                    $('#mp-list-container').show();
                    $('#mp-error').addClass('d-none');
                },
                success: function(response) {
                    console.log('ini response:', response);
                    if (response.error) {
                        console.error(response.error);
                        $('#mp-error').removeClass('d-none').text(response
                            .error);
                        $('#list-mp').html('<option></option>');
                        $('#list-mp').select2({
                            placeholder: "Tidak ada data MP untuk golongan ini",
                            allowClear: true
                        });
                        return;
                    }

                    let options = '';
                    response.forEach(function(item) {
                        console.log('ini item per mp:', item);
                        options +=
                            `<option value="${item.NPK}">${item.NAME} - ${item.dept}</option>`;
                    });
                    $('#list-mp').html(options);
                    $('#list-mp').select2({
                        placeholder: "choose your participant",
                        allowClear: true
                    });
                    $('#mp-list-container').show();
                },
                error: function(xhr, status, error) {
                    console.error('Ajax Error:', error);
                    $('#mp-error').removeClass('d-none').text(
                        "Gagal memuat data. Silakan coba lagi.");
                    $('#list-mp').html('<option></option>');
                    $('#list-mp').select2({
                        placeholder: "Tidak ada data MP untuk golongan ini",
                        allowClear: true
                    });
                },
                complete: function() {
                    $('.spinner-border').remove();
                }

            });

            $.ajax({
                url: "<?php echo htmlspecialchars(base_url('admin/get_data_by_golongan')); ?>",
                type: 'POST',
                data: {
                    sub_gol: golongan,
                    csrf_token: $('input[name="csrf_token"]').val()
                },
                dataType: 'json',
                beforeSend: function() {
                    $('#golongan-details tbody').html(`
                <tr>
                    <td colspan="2" class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </td>
                </tr>
            `);
                    $('#training-list-container').show();
                },
                success: function(response) {
                    if (response.length > 0) {
                        let html = '';
                        response.forEach(function(item) {
                            html += `
                        <tr>
                            <td class="align-middle">${escapeHtml(item.nama_training)}</td>
                            <td class="text-center">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" 
                                           class="custom-control-input training-checkbox" 
                                           id="training_${item.id_trainings}" 
                                           name="target[]" 
                                           value="${escapeHtml(item.id_trainings)}">
                                    <label class="custom-control-label" 
                                           for="training_${item.id_trainings}"></label>
                                </div>
                            </td>
                        </tr>
                    `;
                        });
                        $('#golongan-details tbody').html(html);
                    } else {
                        $('#golongan-details tbody').html(`
                    <tr>
                        <td colspan="2" class="text-center text-muted">
                            Tidak ada data training untuk golongan ini
                        </td>
                    </tr>
                `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Ajax Error:', error);
                    $('#golongan-details tbody').html(`
                <tr>
                    <td colspan="2" class="text-center text-danger">
                        Gagal memuat data. Silakan coba lagi.
                    </td>
                </tr>
            `);
                }
            });
        });

        // reset 
        function escapeHtml(unsafe) {
            return unsafe
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }


        // input data
        $('#publishForm').on('submit', function(e) {
            e.preventDefault();

            if (!validateForm()) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    text: 'Mohon lengkapi semua field yang diperlukan'
                });
                return;
            }

            const formData = $(this).serialize();
            console.log(formData);
            $.ajax({
                url: BASE_URL + 'admin/input_data_publish',
                type: 'POST',
                data: formData,
                dataType: 'json',
                beforeSend: function() {
                    $('#submitBtn').prop('disabled', true).html(`
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Loading...
            `);
                },
                success: function(response) {
                    console.log('INI HASIL INPUT DATA:', response);
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Data berhasil disimpan',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: response.message || 'Terjadi kesalahan'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Ajax Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan pada server'
                    });
                },
                complete: function() {
                    $('#submitBtn').prop('disabled', false).html(`
                <i class="fas fa-save mr-1"></i>Publish
            `);
                }
            });
        });
    });
</script>

<script>
	$(document).on('click', '.delete-btn', function(){
		var id = $(this).data('id');
		$('#id-delete').val(id);
		swal({
			title: "Apa anda yakin?",
			text: "Data yang telah dihapus tidak bisa dikembalikan.",
			type: "warning",
			showCancelButton: true,
			confirmButtonColor: "#DD6B55",
			confirmButtonText: "Hapus",
			cancelButtonText: "Cancel",
			// closeOnConfirm: false,
			// closeOnCancel: false
			}).then((result) => {
				if(result.value){
					$('form#formDelete').submit();
				}
			}
		);
	});

	$(document).on('click', '.btn-edit', function(){
		var id = $(this).data('id');
		$('#id').val(id);
		$('#modal-edit').modal('show');
	});
</script>