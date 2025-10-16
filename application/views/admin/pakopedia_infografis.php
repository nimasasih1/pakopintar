<?php $this->load->view('admin/base/header'); ?>

<style>
    .panel-header {
        margin-bottom: 10px !important;
        padding-bottom: 10px !important;
    }

    .page-inner {
        margin-top: 10px !important;
        padding-top: 10px !important;
    }

    .table-responsive {
        margin-top: 10px !important;
    }

    .d-flex.align-items-left {
        margin-bottom: 10px !important;
    }

    /* ✅ Styling untuk cover */
    .cover-img {
        width: 70px;
        height: 90px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    /* ✅ Hover efek */
    .card.full-height {
        border-radius: 10px;
    }

    .btn-sm i {
        font-size: 14px;
    }

    .table thead th {
        vertical-align: middle !important;
    }

    .modal-content {
        border-radius: 10px;
    }

    /* Modal Preview Grid */
    .pdf-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        justify-content: center;
    }

    .pdf-item {
        width: 120px;
        text-align: center;
    }

    .pdf-item img {
        width: 100px;
        height: 130px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .pdf-item a {
        display: block;
        margin-top: 5px;
        text-decoration: none;
        color: #333;
    }
</style>

<div class="main-panel">
    <div class="container">
        <!-- ✅ Header -->
        <div class="panel-header bg-primary-gradient rounded-bottom shadow-sm">
            <div class="page-inner py-3">
                <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                    <div>
                        <h2 class="text-white pb-2 fw-bold">Daftar File Infografis (PDF)</h2>
                        <h5 class="text-white op-7 mb-2">Data semua file PDF yang sudah diunggah</h5>
                    </div>
                    <div class="ml-md-auto py-2 py-md-0">
                        <button class="btn btn-success btn-round" data-toggle="modal" data-target="#modalUploadPDF">
                            <i class="fa fa-plus"></i> Tambah File Baru
                        </button>
                        <button class="btn btn-info btn-round" onclick="window.location='<?= base_url('admin/pdf_preview'); ?>'">
                            <i class="fa fa-eye"></i> Preview Semua PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ✅ Konten -->
        <div class="page-inner mt-2">
            <div class="row">
                <div class="col-md-12">
                    <div class="card full-height shadow-sm">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">List File PDF</h4>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover align-middle">
                                    <thead class="thead-light text-center">
                                        <tr>
                                            <th>#</th>
                                            <th>Cover</th>
                                            <th>Judul</th>
                                            <th>Deskripsi</th>
                                            <th>File</th>
                                            <th>Upload By</th>
                                            <th>Kategori</th>
                                            <th>Tags</th>
                                            <th>Visibility</th>
                                            <th>Status</th>
                                            <th>Views</th>
                                            <th>Dibuat</th>
                                            <th>Diperbarui</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($pdf_files)): ?>
                                            <?php
                                            $no = 1;

                                            // Urutkan berdasarkan created_at ascending (lama → baru)
                                            usort($pdf_files, function ($a, $b) {
                                                return strtotime($a->created_at) - strtotime($b->created_at);
                                            });
                                            ?>
                                            <?php foreach ($pdf_files as $pdf): ?>
                                                <tr>
                                                    <td class="text-center"><?= $no++ ?></td>
                                                    <td class="text-center">
                                                        <?php if (!empty($pdf->cover)): ?>
                                                            <img src="<?= base_url($pdf->cover) ?>" class="cover-img" alt="Cover">
                                                        <?php else: ?>
                                                            <span class="text-muted">No Cover</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= htmlspecialchars($pdf->judul) ?></td>
                                                    <td>
                                                        <div style="max-width: 350px; max-height: 120px; overflow-y: auto; white-space: pre-wrap;">
                                                            <?= nl2br(htmlspecialchars($pdf->deskripsi)) ?>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="<?= base_url($pdf->file_path) ?>" target="_blank" class="btn btn-sm btn-primary">
                                                            <i class="fa fa-file-pdf"></i> Lihat
                                                        </a>
                                                    </td>
                                                    <td><?= htmlspecialchars($pdf->appload_by) ?></td>
                                                    <td><?= htmlspecialchars($pdf->categori_id) ?></td>
                                                    <td><?= htmlspecialchars($pdf->tags) ?></td>
                                                    <td><?= htmlspecialchars($pdf->visibility) ?></td>
                                                    <td><?= htmlspecialchars($pdf->status) ?></td>
                                                    <td><?= htmlspecialchars($pdf->views_count) ?></td>
                                                    <td><?= htmlspecialchars($pdf->created_at) ?></td>
                                                    <td><?= htmlspecialchars($pdf->updated_at) ?></td>
                                                    <td class="text-center">
                                                        <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?= $pdf->id ?>">
                                                            <i class="fa fa-edit"></i>
                                                        </button>
                                                        <a href="<?= base_url('admin/delete_pdf/' . $pdf->id) ?>"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Yakin ingin menghapus file ini?')">
                                                            <i class="fa fa-trash"></i>
                                                        </a>
                                                    </td>
                                                </tr>

                                                <!-- Modal Edit -->
                                                <div class="modal fade" id="editModal<?= $pdf->id ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-warning text-white">
                                                                <h5 class="modal-title">Edit File PDF</h5>
                                                                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form action="<?= base_url('admin/update_pdf_action/' . $pdf->id) ?>" method="post" enctype="multipart/form-data">
                                                                    <div class="form-group">
                                                                        <label>Judul:</label>
                                                                        <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($pdf->judul) ?>" required>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Deskripsi:</label>
                                                                        <textarea name="deskripsi" rows="3" class="form-control"><?= htmlspecialchars($pdf->deskripsi) ?></textarea>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Kategori ID:</label>
                                                                        <input type="number" name="categori_id" class="form-control" value="<?= $pdf->categori_id ?>">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Tags:</label>
                                                                        <input type="text" name="tags" class="form-control" value="<?= htmlspecialchars($pdf->tags) ?>">
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Visibility:</label>
                                                                        <select name="visibility" class="form-control">
                                                                            <option value="public" <?= $pdf->visibility == 'public' ? 'selected' : '' ?>>Public</option>
                                                                            <option value="private" <?= $pdf->visibility == 'private' ? 'selected' : '' ?>>Private</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Status:</label>
                                                                        <select name="status" class="form-control">
                                                                            <option value="active" <?= $pdf->status == 'active' ? 'selected' : '' ?>>Active</option>
                                                                            <option value="inactive" <?= $pdf->status == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Ganti Cover (opsional):</label><br>
                                                                        <?php if (!empty($pdf->cover)): ?>
                                                                            <img id="coverPreview<?= $pdf->id ?>" src="<?= base_url($pdf->cover) ?>" class="cover-img mb-2">
                                                                        <?php else: ?>
                                                                            <img id="coverPreview<?= $pdf->id ?>" src="" class="cover-img mb-2" style="display:none;">
                                                                        <?php endif; ?>
                                                                        <input type="file" name="cover" class="form-control" accept="image/*" onchange="previewCover(this, <?= $pdf->id ?>)">
                                                                        <small class="text-muted">Kosongkan jika tidak ingin mengubah cover.</small>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Ganti File PDF (opsional):</label>
                                                                        <input type="file" name="pdf_file" class="form-control" accept="application/pdf">
                                                                        <small class="text-muted">Kosongkan jika tidak ingin mengubah file.</small>
                                                                    </div>
                                                                    <div class="modal-footer border-0">
                                                                        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                                    </div>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="14" class="text-center text-muted">Belum ada file PDF.</td>
                                            </tr>
                                        <?php endif; ?>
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

<!-- ✅ Modal Upload PDF -->
<div class="modal fade" id="modalUploadPDF" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Upload File PDF</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('admin/upload_pdf_action') ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul:</label>
                        <input type="text" name="judul" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi:</label>
                        <textarea name="deskripsi" rows="4" class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Kategori ID:</label>
                        <input type="number" name="categori_id" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Tags:</label>
                        <input type="text" name="tags" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Visibility:</label>
                        <select name="visibility" class="form-control">
                            <option value="public">Public</option>
                            <option value="private">Private</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status:</label>
                        <select name="status" class="form-control">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Cover (Gambar):</label>
                        <input type="file" name="cover" class="form-control" accept="image/*" required>
                    </div>
                    <div class="form-group">
                        <label>Pilih File PDF:</label>
                        <input type="file" name="pdf_file" class="form-control" accept="application/pdf" required>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Tutup</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ✅ Modal Preview Semua PDF -->
<div class="modal fade" id="modalPreviewPDF" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Preview Semua PDF</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="pdf-grid">
                    <?php if (!empty($pdf_files)): ?>
                        <?php foreach ($pdf_files as $pdf): ?>
                            <div class="pdf-item">
                                <?php if (!empty($pdf->cover)): ?>
                                    <img src="<?= base_url($pdf->cover) ?>" alt="Cover">
                                <?php else: ?>
                                    <img src="<?= base_url('assets/img/no-cover.png') ?>" alt="No Cover">
                                <?php endif; ?>
                                <a href="<?= base_url($pdf->file_path) ?>" target="_blank"><?= htmlspecialchars($pdf->judul) ?></a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center text-muted w-100">Belum ada file PDF.</p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('admin/base/base_js'); ?>
</body>

<script>
    function previewCover(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                var img = document.getElementById('coverPreview' + id);
                img.src = e.target.result;
                img.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

</html>