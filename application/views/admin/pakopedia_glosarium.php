<?php $this->load->view('admin/base/header'); ?>

<style>
    .glosa-card {
        margin-bottom: 10px;
        border-radius: 12px;
        padding: 14px 18px;
        transition: all 0.2s ease-in-out;
        cursor: pointer;
        z-index: 1;
        /* agar tidak menutupi sidebar */
    }

    .glosa-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .glosa-card h5 {
        margin-bottom: 4px;
        font-weight: 600;
    }

    .glosa-card p {
        margin-bottom: 0;
        font-size: 0.9rem;
    }

    .edit-icon {
        color: #007bff;
        cursor: pointer;
        transition: color 0.2s;
    }

    .edit-icon:hover {
        color: #0056b3;
    }

    /* Pastikan sidebar selalu di atas */
    .sidebar {
        z-index: 1030;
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
                    <li class="separator"><i class="flaticon-right-arrow"></i></li>
                    <li class="nav-item"><a href="#">Pako Library</a></li>
                    <li class="separator"><i class="flaticon-right-arrow"></i></li>
                    <li class="nav-item"><a href="<?= base_url('admin/pdf_new'); ?>">Pakopedia</a></li>
                    <li class="separator"><i class="flaticon-right-arrow"></i></li>
                    <li class="nav-item"><a href="#">Glosarium</a></li>
                </ul>
            </div>

            <div class="d-flex align-items-center justify-content-start mt-3 mb-4" style="gap: 16px;">
                <!-- Form Search -->
                <div class="card p-3 shadow-sm flex-grow-1" style="max-width: 600px; margin-bottom: 0;">
                    <form method="get" action="<?= base_url('admin/glo_new'); ?>" class="d-flex align-items-center mb-0">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari glosarium..."
                                value="<?= htmlspecialchars($this->input->get('search')) ?>">
                            <button class="btn btn-primary px-4" type="submit">
                                <i class="fa fa-search me-1"></i> Cari
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Filter Kata Kunci -->
                <div class="card p-3 shadow-sm flex-grow-1" style="max-width: 300px; margin-bottom: 0;">
                    <select id="filterKataKunci" class="form-control">
                        <option value="">Semua Kata Kunci</option>
                        <?php foreach ($kata_kunci_list as $kk): ?>
                            <option value="<?= htmlspecialchars($kk->kata_kunci); ?>">
                                <?= htmlspecialchars($kk->kata_kunci); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Button Tambah -->
                <button type="button" class="btn btn-primary btn-rounded d-flex align-items-center px-3 py-2 shadow-sm"
                    id="btnTambahGlosarium" style="height: fit-content; margin-top: 4px;">
                    <i class="fa fa-plus me-2"></i> Tambah Glosarium
                </button>
            </div>

            <!-- Daftar Glosarium -->
            <div class="row justify-content-start" id="glosaContainer">
                <?php if (!empty($glosa)): ?>
                    <?php foreach ($glosa as $g): ?>
                        <div class="col-md-6 col-lg-6 mb-3 glosa-wrapper">
                            <div class="card shadow-sm border-0 glosa-card position-relative p-3">

                                <!-- Header Card -->
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                        <i class="fa fa-edit text-primary edit-icon"
                                            title="Edit Glosarium"
                                            onclick="event.stopPropagation(); openEditModal(<?= htmlspecialchars(json_encode($g)); ?>)">
                                        </i>
                                        <h5 class="text-primary fw-bold mb-0" style="cursor:pointer;"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#detailGlosa<?= $g->id_glosa ?>"
                                            aria-expanded="false"
                                            aria-controls="detailGlosa<?= $g->id_glosa ?>">
                                            <?= htmlspecialchars($g->nama_glosarium) ?>
                                        </h5>
                                    </div>
                                    <div class="text-muted small d-flex align-items-center" style="gap: 4px;">
                                        <i class="fa fa-eye"></i>
                                        <span><?= isset($g->views) ? intval($g->views) : 0; ?></span>
                                    </div>
                                </div>

                                <!-- Kata Kunci & Delete -->
                                <div class="d-flex align-items-center justify-content-between mb-0">
                                    <p class="text-muted kata-kunci mb-0">
                                        <i class="fa fa-tag me-2"></i><?= htmlspecialchars($g->kata_kunci) ?>
                                    </p>
                                    <i class="fa fa-trash text-danger"
                                        title="Hapus Glosarium"
                                        style="cursor:pointer;"
                                        onclick="event.stopPropagation(); deleteGlosa(<?= $g->id_glosa ?>)">
                                    </i>
                                </div>

                                <!-- Collapse Detail -->
                                <!-- Collapse Detail -->
                                <div class="collapse mt-3" id="detailGlosa<?= $g->id_glosa ?>">
                                    <div class="border-top pt-3">
                                        <!-- Kontainer scrollable -->
                                        <div style="max-height:150px; overflow-y:auto; padding-right:5px;">
                                            <p class="mb-2">
                                                <strong>Deskripsi:</strong><br>
                                                <?= nl2br(htmlspecialchars($g->detail_informasi)) ?>
                                            </p>
                                            <p class="mb-1">
                                                <strong>Departemen Terkait:</strong>
                                                <?= htmlspecialchars($g->dept_terkait) ?>
                                            </p>
                                            <p class="mb-0">
                                                <strong>Username / Golongan:</strong>
                                                <?= htmlspecialchars($g->username_golongan) ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center mt-5">
                        <h6 class="text-muted">Belum ada data glosarium.</h6>
                    </div>
                <?php endif; ?>
            </div>

            <!-- MODAL TAMBAH -->
            <div class="modal fade" id="modalTambahGlosarium" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Tambah Glosarium</h5>
                            <button type="button" class="close text-white" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form method="post" action="<?= base_url('admin/add'); ?>">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Nama Glosarium</label>
                                    <input type="text" name="nama_glosarium" class="form-control" required>
                                </div>

                                <div class="form-group mt-2">
                                    <label>Kata Kunci</label>
                                    <input type="text" name="kata_kunci" class="form-control" required>
                                </div>

                                <div class="form-group mt-2">
                                    <label>Detail Informasi</label>
                                    <textarea name="detail_informasi" class="form-control" rows="3"></textarea>
                                </div>

                                <div class="form-group mt-2">
                                    <label>Departemen Terkait</label>
                                    <select name="dept_terkait" class="form-control" required>
                                        <option value="">-- Pilih Departemen --</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept->nama_dept; ?>"><?= $dept->nama_dept; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group mt-2">
                                    <label>Username / Golongan</label>
                                    <select name="username_golongan" class="form-control" required>
                                        <option value="">-- Pilih Golongan --</option>
                                        <?php foreach ($users_gol as $u): ?>
                                            <option value="<?= $u->grade; ?>"><?= $u->grade; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT -->
            <div class="modal fade" id="modalEditGlosarium" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header bg-warning text-dark">
                            <h5 class="modal-title">Edit Glosarium</h5>
                            <button type="button" class="close text-dark" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form method="post" action="<?= base_url('admin/update_glosarium'); ?>">
                            <input type="hidden" name="id_glosa" id="edit_id_glosa">
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Nama Glosarium</label>
                                    <input type="text" name="nama_glosarium" id="edit_nama_glosarium" class="form-control" required>
                                </div>

                                <div class="form-group mt-2">
                                    <label>Kata Kunci</label>
                                    <input type="text" name="kata_kunci" id="edit_kata_kunci" class="form-control" required>
                                </div>

                                <div class="form-group mt-2">
                                    <label>Detail Informasi</label>
                                    <textarea name="detail_informasi" id="edit_detail_informasi" class="form-control" rows="3"></textarea>
                                </div>

                                <div class="form-group mt-2">
                                    <label>Departemen Terkait</label>
                                    <select name="dept_terkait" id="edit_dept_terkait" class="form-control" required>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept->nama_dept; ?>"><?= $dept->nama_dept; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="form-group mt-2">
                                    <label>Username / Golongan</label>
                                    <select name="username_golongan" id="edit_username_golongan" class="form-control" required>
                                        <?php foreach ($users_gol as $u): ?>
                                            <option value="<?= $u->grade; ?>"><?= $u->grade; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const btnTambah = document.getElementById("btnTambahGlosarium");
        const modalTambah = document.getElementById("modalTambahGlosarium");

        btnTambah.addEventListener("click", function(e) {
            e.preventDefault();
            const modal = new bootstrap.Modal(modalTambah);
            modal.show();
        });
    });

    function openEditModal(data) {
        const modal = new bootstrap.Modal(document.getElementById("modalEditGlosarium"));
        document.getElementById("edit_id_glosa").value = data.id_glosa;
        document.getElementById("edit_nama_glosarium").value = data.nama_glosarium;
        document.getElementById("edit_kata_kunci").value = data.kata_kunci;
        document.getElementById("edit_detail_informasi").value = data.detail_informasi;
        document.getElementById("edit_dept_terkait").value = data.dept_terkait;
        document.getElementById("edit_username_golongan").value = data.username_golongan;
        modal.show();
    }

    function deleteGlosa(id) {
        event.stopPropagation();
        if (confirm("Apakah Anda yakin ingin menghapus glosarium ini?")) {
            window.location.href = "<?= base_url('admin/delete_glosarium/'); ?>" + id;
        }
    }

    // Filter Kata Kunci
    document.getElementById('filterKataKunci').addEventListener('change', function() {
        const filter = this.value.toLowerCase();
        const cards = document.querySelectorAll('.glosa-wrapper');

        cards.forEach(wrapper => {
            const kataKunci = wrapper.querySelector('.kata-kunci').innerText.toLowerCase();
            if (filter === '' || kataKunci.includes(filter)) {
                wrapper.style.display = 'block';
            } else {
                wrapper.style.display = 'none';
            }
        });
    });
</script>

<?php $this->load->view('admin/base/footer'); ?>