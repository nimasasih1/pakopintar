<?php $this->load->view('app/base/header'); ?>

<style type="text/css">
    .table tr td {
        font-size: 12px;
        height: 30px;
    }

    table.dataTable thead .sorting,
    table.dataTable thead .sorting_asc,
    table.dataTable thead .sorting_desc {
        background: none;
    }

    .href-menu,
    .href-menu:hover {
        text-decoration: none !important;
    }

    table {
        white-space: nowrap !important;
    }

    .card {
        box-shadow: rgb(38, 57, 77) 0px 20px 30px -10px;
    }

    input {
        border-radius: 30px !important;
    }

    .td {
        padding: 20px !important;
    }

    .w-20 {
        width: 20% !important;
    }

    .glosa-wrapper .card {
        cursor: pointer;
        transition: all 0.2s;
    }

    .glosa-wrapper .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    /* 👇 Tambahan agar jarak antar card lebih rapat */
    .glosa-wrapper {
        margin-bottom: 10px !important;
    }

    .glosa-card {
        margin-bottom: 0 !important;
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
                        <a href="#">Spesific Technical</a>
                    </li>
                </ul>
            </div>

            <!-- SEARCH & FILTER -->
            <div class="d-flex flex-wrap align-items-center justify-content-start mt-3 mb-4" style="gap: 16px;">
                <!-- Form Search -->
                <div class="card p-3 shadow-sm flex-grow-1" style="max-width: 600px;">
                    <form method="get" action="<?= base_url('app/pako_library'); ?>" class="d-flex align-items-center mb-0">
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
                <div class="card p-3 shadow-sm flex-grow-1" style="max-width: 300px;">
                    <select id="filterKataKunci" class="form-control">
                        <option value="">Semua Kata Kunci</option>
                        <?php foreach ($kata_kunci_list as $kk): ?>
                            <option value="<?= htmlspecialchars($kk->kata_kunci); ?>"
                                <?= ($this->input->get('search') == $kk->kata_kunci) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($kk->kata_kunci); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- DAFTAR GLOSARIUM -->
            <div class="row mt-4">
                <?php if (!empty($glosa)): ?>
                    <?php foreach ($glosa as $g): ?>
                        <div class="col-md-6 col-lg-6 mb-2 glosa-wrapper">
                            <div class="card shadow-sm border-0 glosa-card position-relative p-3">
                                <!-- Header Card -->
                                <div class="d-flex align-items-center justify-content-between mb-2">
                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                        <i class="fa fa-edit text-primary edit-icon"
                                            title="Edit Glosarium"
                                            onclick="event.stopPropagation(); openEditModal(<?= htmlspecialchars(json_encode($g)); ?>)">
                                        </i>
                                        <h5 class="text-primary fw-bold mb-0"
                                            style="cursor:pointer;"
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
                                </div>

                                <!-- Collapse Detail -->
                                <div class="collapse mt-3" id="detailGlosa<?= $g->id_glosa ?>">
                                    <div class="border-top pt-3">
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

        </div>
    </div>
</div>

<?php $this->load->view('app/base/base_js'); ?>

<script>
    $(document).ready(function() {
        <?php if ($this->session->flashdata('success') != null) { ?>
            swal('success', '<?= $this->session->flashdata('success') ?>', 'success');
        <?php } elseif ($this->session->flashdata('error') != null) { ?>
            swal('Warning', '<?= $this->session->flashdata('error') ?>', 'error');
        <?php } ?>

        // Filter kata kunci
        $('#filterKataKunci').change(function() {
            var keyword = $(this).val();
            // Jika kosong, tetap arahkan tanpa parameter
            if (keyword === "") {
                window.location.href = "<?= base_url('app/pako_library') ?>";
            } else {
                window.location.href = "<?= base_url('app/pako_library') ?>?search=" + encodeURIComponent(keyword);
            }
        });
    });
</script>